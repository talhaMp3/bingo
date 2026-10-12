<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Blog;
use App\Models\Blogs;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;
use Carbon\Carbon;
use Illuminate\Support\Facades\File;

class BlogController extends Controller
{
    /**
     * Display a listing of blogs
     */
    public function index(Request $request)
    {
        $query = Blogs::with('author');

        // Search
        if ($request->filled('search')) {
            $search = $request->search;
            $query->where(function ($q) use ($search) {
                $q->where('title', 'like', "%{$search}%")
                    ->orWhere('excerpt', 'like', "%{$search}%")
                    ->orWhere('slug', 'like', "%{$search}%");
            });
        }

        // Filter by category
        if ($request->filled('category')) {
            $query->where('category', $request->category);
        }

        // Filter by status
        if ($request->filled('status')) {
            $query->where('is_published', $request->status);
        }

        // Filter by author
        if ($request->filled('author')) {
            $query->where('author_id', $request->author);
        }

        // Get existing categories for filter
        $categories = Blogs::whereNotNull('category')
            ->distinct()
            ->pluck('category');

        // Get all authors
        $authors = User::all();

        // Paginate results
        $blogs = $query->latest()->paginate(15);

        return view('admin.blogs.index', compact('blogs', 'categories', 'authors'));
    }

    /**
     * Show the form for creating a new blog
     */
    public function create()
    {
        $authors = User::all();
        $existingCategories = Blogs::whereNotNull('category')
            ->distinct()
            ->pluck('category');

        return view('admin.blogs.form', compact('authors', 'existingCategories'));
    }

    /**
     * Store a newly created blog
     */
    public function store(Request $request)
    {
        $validated = $this->validateBlog($request);

        // Handle published status based on action button
        if ($request->action === 'publish') {
            $validated['is_published'] = 1;
            $validated['published_at'] = $validated['published_at'] ?? now();
        } else {
            $validated['is_published'] = 0;
        }

        // Create blog
        $blog = new Blogs();
        $blog->fill($validated);

        // Set author to current user if not specified
        if (!isset($validated['author_id'])) {
            $blog->author_id = auth()->id();
        }

        // Handle banner image upload
        if ($request->hasFile('banner_image')) {
            $blog->banner_image = $this->uploadImage($request->file('banner_image'), 'banner');
        }

        // Handle additional images
        if ($request->hasFile('image_one')) {
            $blog->image_one = $this->uploadImage($request->file('image_one'), 'image_one');
        }

        if ($request->hasFile('image_two')) {
            $blog->image_two = $this->uploadImage($request->file('image_two'), 'image_two');
        }

        $blog->save();

        return redirect()->route('admin.blogs.index')
            ->with('success', 'Blog created successfully!');
    }

    /**
     * Show the form for editing a blog
     */
    public function edit($id)
    {
        $blog = Blogs::findOrFail($id);
        $authors = User::all();
        $existingCategories = Blogs::whereNotNull('category')
            ->distinct()
            ->pluck('category');

        return view('admin.blogs.form', compact('blog', 'authors', 'existingCategories'));
    }

    /**
     * Update the specified blog
     */
    public function update(Request $request, $id)
    {
        $blog = Blogs::findOrFail($id);

        $validated = $this->validateBlog($request, $id);

        // Handle published status based on action button
        if ($request->action === 'publish') {
            $validated['is_published'] = 1;
            if (!$blog->published_at) {
                $validated['published_at'] = now();
            }
        } elseif ($request->action === 'draft') {
            $validated['is_published'] = 0;
        }

        // Update blog fields
        $blog->fill($validated);

        // Handle banner image upload
        if ($request->hasFile('banner_image')) {
            // Delete old image
            if ($blog->banner_image) {
                $this->deleteImage($blog->banner_image);
            }
            $blog->banner_image = $this->uploadImage($request->file('banner_image'), 'banner');
        }

        // Handle additional images
        if ($request->hasFile('image_one')) {
            if ($blog->image_one) {
                $this->deleteImage($blog->image_one);
            }
            $blog->image_one = $this->uploadImage($request->file('image_one'), 'image_one');
        }

        if ($request->hasFile('image_two')) {
            if ($blog->image_two) {
                $this->deleteImage($blog->image_two);
            }
            $blog->image_two = $this->uploadImage($request->file('image_two'), 'image_two');
        }

        $blog->save();

        return redirect()->route('admin.blogs.index')
            ->with('success', 'Blog updated successfully!');
    }

    /**
     * Remove the specified blog
     */
    public function destroy($id)
    {
        $blog = Blogs::findOrFail($id);

        // Delete all associated images
        if ($blog->banner_image) {
            $this->deleteImage($blog->banner_image);
        }
        if ($blog->image_one) {
            $this->deleteImage($blog->image_one);
        }
        if ($blog->image_two) {
            $this->deleteImage($blog->image_two);
        }

        $blog->delete();

        return redirect()->route('admin.blogs.index')
            ->with('success', 'Blog deleted successfully!');
    }

    /**
     * Toggle publish status
     */
    public function togglePublish($id)
    {
        $blog = Blogs::findOrFail($id);

        $blog->is_published = !$blog->is_published;

        // Set published date if publishing for first time
        if ($blog->is_published && !$blog->published_at) {
            $blog->published_at = now();
        }

        $blog->save();

        return response()->json([
            'success' => true,
            'message' => $blog->is_published ? 'Blog published successfully!' : 'Blog unpublished successfully!'
        ]);
    }

    /**
     * Handle bulk actions
     */
    public function bulkAction(Request $request)
    {
        $request->validate([
            'action' => 'required|in:publish,unpublish,delete',
            'ids' => 'required|array',
            'ids.*' => 'exists:blogs,id'
        ]);

        $ids = $request->ids;
        $action = $request->action;

        switch ($action) {
            case 'publish':
                Blogs::whereIn('id', $ids)->update([
                    'is_published' => 1,
                    'published_at' => now()
                ]);
                $message = count($ids) . ' blog(s) published successfully!';
                break;

            case 'unpublish':
                Blogs::whereIn('id', $ids)->update(['is_published' => 0]);
                $message = count($ids) . ' blog(s) unpublished successfully!';
                break;

            case 'delete':
                $blogs = Blogs::whereIn('id', $ids)->get();
                foreach ($blogs as $blog) {
                    // Delete images
                    if ($blog->banner_image) $this->deleteImage($blog->banner_image);
                    if ($blog->image_one) $this->deleteImage($blog->image_one);
                    if ($blog->image_two) $this->deleteImage($blog->image_two);

                    $blog->delete();
                }
                $message = count($ids) . ' blog(s) deleted successfully!';
                break;

            default:
                return response()->json([
                    'success' => false,
                    'message' => 'Invalid action'
                ], 400);
        }

        return response()->json([
            'success' => true,
            'message' => $message
        ]);
    }

    /**
     * Validate blog data
     */
    private function validateBlog(Request $request, $id = null)
    {
        $rules = [
            'title' => 'required|string|max:255',
            'slug' => 'required|string|max:255|unique:blogs,slug,' . $id,
            'category' => 'nullable|string|max:255',
            'sub_category' => 'nullable|string|max:255',
            'excerpt' => 'nullable|string',
            'content_top' => 'required|string',
            'content_middle' => 'nullable|string',
            'content_bottom' => 'nullable|string',
            'quote_text' => 'nullable|string',
            'quote_author' => 'nullable|string|max:255',
            'published_at' => 'nullable|date',
            'author_id' => 'nullable|exists:users,id',
            'meta_title' => 'nullable|string|max:255',
            'meta_description' => 'nullable|string',
        ];

        // Add image validation rules
        if ($id) {
            // For update, images are optional
            $rules['banner_image'] = 'nullable|image|mimes:jpeg,png,jpg,gif,webp|max:5120';
            $rules['image_one'] = 'nullable|image|mimes:jpeg,png,jpg,gif,webp|max:5120';
            $rules['image_two'] = 'nullable|image|mimes:jpeg,png,jpg,gif,webp|max:5120';
        } else {
            // For create, banner image is required
            $rules['banner_image'] = 'required|image|mimes:jpeg,png,jpg,gif,webp|max:5120';
            $rules['image_one'] = 'nullable|image|mimes:jpeg,png,jpg,gif,webp|max:5120';
            $rules['image_two'] = 'nullable|image|mimes:jpeg,png,jpg,gif,webp|max:5120';
        }

        return $request->validate($rules);
    }

    /**
     * Upload image
     */
    private function uploadImage($file): string
    {
        // $filename = uniqid() . '_' . time();
        // $filename .= '.' . $file->getClientOriginalExtension();

        // $file->storeAs('blog', $filename, 'public');

        // return $filename;
        
        
        $uploadPath = public_path('storage/blog');
        
        if (!File::exists($uploadPath)) {
            File::makeDirectory($uploadPath, 0755, true);
        }

        $filename = uniqid() . '_' . time() . '.' . $file->getClientOriginalExtension();
        $file->move($uploadPath, $filename);

        return $filename;
        
    }
    // private function uploadImage($file, $prefix = 'blog')
    // {
    //     $filename = time() . '_' . $prefix . '_' . Str::random(10) . '.' . $file->getClientOriginalExtension();

    //     // Create directory if it doesn't exist
    //     $path = public_path('assets/uploads/blogs');
    //     if (!file_exists($path)) {
    //         mkdir($path, 0777, true);
    //     }

    //     // Move file
    //     $file->move($path, $filename);

    //     return $filename;
    // }

    /**
     * Delete image
     */
    private function deleteImage($filename): void
    {
        Storage::disk('public')->delete('blog/' . $filename);
    }
}
