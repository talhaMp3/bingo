<?php

namespace App\Http\Controllers\Frontend;

use App\Models\Tags;
use App\Models\Blogs;
use App\Models\BlogComments;
use Illuminate\Http\Request;
use App\Http\Controllers\Controller;
use Illuminate\Support\Facades\Validator;

class BlogController extends Controller
{
    /**
     * Display blog listing page
     */
    public function index(Request $request)
    {
        $query = Blogs::with('author')->where('is_published', 1);

        // Search
        if ($request->filled('search')) {
            $search = $request->search;
            $query->where(function ($q) use ($search) {
                $q->where('title', 'like', "%{$search}%")
                    ->orWhere('excerpt', 'like', "%{$search}%")
                    ->orWhere('content_top', 'like', "%{$search}%");
            });
        }

        // Filter by category
        if ($request->filled('category')) {
            $query->where('category', $request->category);
        }

        // Get blogs with pagination
        $blogs = $query->latest('published_at')->paginate(12);

        // Get recent blogs for sidebar
        $recentBlogs = Blogs::where('is_published', 1)
            ->latest('published_at')
            ->take(5)
            ->get();

        // Get all categories
        $categories = Blogs::where('is_published', 1)
            ->whereNotNull('category')
            ->distinct()
            ->pluck('category');

        return view('frontend.blogs.index', compact('blogs', 'recentBlogs', 'categories'));
    }

    /**
     * Display single blog post
     */
    public function show($slug)
    {
        // Fetch single blog with relations
        $blog = Blogs::with(['author', 'tags', 'approvedComments' => function ($query) {
            $query->with('replies')->latest();
        }])
            ->where('slug', $slug)
            ->where('is_published', 1)
            ->firstOrFail();

        // Get related blogs (same category, excluding current)
        $relatedBlogs = Blogs::where('is_published', 1)
            ->where('category', $blog->category)
            ->where('id', '!=', $blog->id)
            ->latest('published_at')
            ->take(3)
            ->get();

        // Get recent blogs for sidebar
        $recentBlogs = Blogs::where('is_published', 1)
            ->latest('published_at')
            ->take(5)
            ->get();

        return view('frontend.blogs.details', compact('blog', 'relatedBlogs', 'recentBlogs'));
    }

    /**
     * Display blogs by category
     */
    public function category($category)
    {
        $blogs = Blogs::with('author')
            ->where('is_published', 1)
            ->where('category', $category)
            ->latest('published_at')
            ->paginate(12);

        // Get recent blogs for sidebar
        $recentBlogs = Blogs::where('is_published', 1)
            ->latest('published_at')
            ->take(5)
            ->get();

        // Get all categories
        $categories = Blogs::where('is_published', 1)
            ->whereNotNull('category')
            ->distinct()
            ->pluck('category');

        return view('frontend.blogs.category', compact('blogs', 'category', 'recentBlogs', 'categories'));
    }

    /**
     * Display blogs by tag
     */
    public function tag($slug)
    {
        $tag = Tags::where('slug', $slug)->firstOrFail();

        $blogs = $tag->blogs()
            ->with('author')
            ->where('is_published', 1)
            ->latest('published_at')
            ->paginate(12);

        // Get recent blogs for sidebar
        $recentBlogs = Blogs::where('is_published', 1)
            ->latest('published_at')
            ->take(5)
            ->get();

        // Get all categories
        $categories = Blogs::where('is_published', 1)
            ->whereNotNull('category')
            ->distinct()
            ->pluck('category');

        return view('frontend.blogs.tag', compact('blogs', 'tag', 'recentBlogs', 'categories'));
    }

    /**
     * Search blogs
     */
    public function search(Request $request)
    {
        $search = $request->get('q', '');

        $blogs = Blogs::with('author')
            ->where('is_published', 1)
            ->where(function ($query) use ($search) {
                $query->where('title', 'like', "%{$search}%")
                    ->orWhere('excerpt', 'like', "%{$search}%")
                    ->orWhere('content_top', 'like', "%{$search}%");
            })
            ->latest('published_at')
            ->paginate(12);

        // Get recent blogs for sidebar
        $recentBlogs = Blogs::where('is_published', 1)
            ->latest('published_at')
            ->take(5)
            ->get();

        // Get all categories
        $categories = Blogs::where('is_published', 1)
            ->whereNotNull('category')
            ->distinct()
            ->pluck('category');

        return view('frontend.blogs.search', compact('blogs', 'search', 'recentBlogs', 'categories'));
    }

    /**
     * Store a comment
     */
    public function storeComment(Request $request, $blogId)
    {
        // Validate the request
        $validator = Validator::make($request->all(), [
            'name' => 'required|string|max:255',
            'email' => 'required|email|max:255',
            'comment' => 'required|string|max:1000',
            'parent_id' => 'nullable|exists:blog_comments,id'
        ]);

        if ($validator->fails()) {
            return redirect()->back()
                ->withErrors($validator)
                ->withInput()
                ->with('comment_error', 'Please check your input and try again.');
        }

        // Find the blog
        $blog = Blogs::where('id', $blogId)
            ->where('is_published', 1)
            ->firstOrFail();

        // Create the comment
        $comment = new BlogComments();
        $comment->blog_id = $blog->id;
        $comment->name = $request->name;
        $comment->email = $request->email;
        $comment->comment = $request->comment;
        $comment->parent_id = $request->parent_id ?? null;
        $comment->is_approved = 1; // Auto-approve (change to 0 for moderation)
        $comment->save();

        // If it's a reply, scroll to the parent comment
        if ($request->parent_id) {
            return redirect()
                ->route('blog.show', $blog->slug)
                ->with('comment_success', 'Your reply has been posted successfully!')
                ->withFragment('comment-' . $request->parent_id);
        }

        return redirect()
            ->route('blog.show', $blog->slug)
            ->with('comment_success', 'Your comment has been posted successfully!');
    }

    /**
     * Like a blog (optional feature)
     */
    public function like($blogId)
    {
        $blog = Blogs::findOrFail($blogId);

        // Here you can implement like functionality
        // For example, increment a 'likes' column or store in a separate table

        return response()->json([
            'success' => true,
            'message' => 'Blog liked successfully!'
        ]);
    }
}
