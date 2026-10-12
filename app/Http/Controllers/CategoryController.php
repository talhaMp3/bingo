<?php

namespace App\Http\Controllers;

use App\Models\Category;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\File;
use Illuminate\Support\Str;
use Illuminate\Validation\Rule;

class CategoryController extends Controller
{
    public function index(Request $request)
    {
        // ---------------- BULK ACTIONS ----------------
        if ($request->isMethod('post') && $request->filled('bulk_action')) {
            $request->validate([
                'bulk_action' => ['required', 'in:activate,deactivate'],
                'selected_categories' => ['required', 'string'],
            ]);

            $idsString = $request->input('selected_categories');
            $ids = array_filter(array_map('intval', explode(',', $idsString)));

            if (!empty($ids)) {
                $status = $request->input('bulk_action') === 'activate' ? 'active' : 'inactive';

                Category::whereIn('id', $ids)->update(['status' => $status]);

                return redirect()
                    ->route('admin.categories.index')
                    ->with('success', 'Selected categories updated successfully.');
            }

            return redirect()
                ->route('admin.categories.index')
                ->with('error', 'No valid categories selected.');
        }

        // ---------------- FILTERS & SEARCH ----------------
        $search = $request->input('search');
        $statusFilter = $request->input('status');
        $perPage = (int) $request->input('view_perpage', 10);

        if (!in_array($perPage, [10, 25, 50, 100], true)) {
            $perPage = 10;
        }

        $query = Category::query()
            ->with('parent')
            ->withCount(['products', 'children as subcategories_count']);

        if ($search) {
            $query->where(function ($q) use ($search) {
                $q->where('name', 'like', '%' . $search . '%')
                    ->orWhere('description', 'like', '%' . $search . '%')
                    ->orWhere('slug', 'like', '%' . $search . '%');
            });
        }

        if ($statusFilter) {
            $query->where('status', $statusFilter);
        }

        // Order: parent categories first, then by name
        $query->orderByRaw('CASE WHEN parent_id IS NULL THEN 0 ELSE 1 END')
            ->orderBy('parent_id')
            ->orderBy('name');

        $categories = $query->paginate($perPage)->withQueryString();

        // ---------------- QUICK STATS ----------------
        $stats = [
            'total' => Category::count(),
            'active' => Category::where('status', 'active')->count(),
            'inactive' => Category::where('status', 'inactive')->count(),
            'parents' => Category::whereNull('parent_id')->count(),
        ];

        return view('admin.category.index', compact('categories', 'stats', 'search', 'statusFilter', 'perPage'));
    }

    public function create(Request $request)
    {
        $parentId = $request->input('parent_id');
        $parents = Category::whereNull('parent_id')
            ->orWhere('id', $parentId)
            ->orderBy('name')
            ->get();

        return view('admin.category.create', compact('parents', 'parentId'));
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'name' => ['required', 'string', 'max:100'],
            'parent_id' => ['nullable', 'exists:categories,id'],
            'description' => ['nullable', 'string', 'max:500'],
            'status' => ['required', 'in:active,inactive'],
            'meta_title' => ['nullable', 'string', 'max:255'],
            'meta_description' => ['nullable', 'string', 'max:160'],
            'slug' => ['nullable', 'regex:/^[a-z0-9-]+$/', 'max:255', 'unique:categories,slug'],
            'image' => ['nullable', 'image', 'mimes:jpeg,jpg,png,gif', 'max:5120'],
            'banner_image' => ['nullable', 'image', 'mimes:jpeg,jpg,png,gif', 'max:5120'],
        ]);

        // Auto-generate slug if empty
        if (empty($data['slug'])) {
            $data['slug'] = $this->generateUniqueSlug($data['name']);
        }

        // Handle image upload
        if ($request->hasFile('image')) {
            $data['image'] = $this->handleImageUpload($request->file('image'));
        }

        // Handle meta image upload
        if ($request->hasFile('banner_image')) {
            $data['banner_image'] = $this->handleImageUpload($request->file('banner_image'));
        }

        Category::create($data);

        return redirect()
            ->route('admin.categories.index')
            ->with('success', 'Category created successfully.');
    }

    public function edit(Category $category)
    {
        // Exclude current category and its descendants to prevent circular references
        $excludeIds = $this->getDescendantIds($category);
        $excludeIds[] = $category->id;

        $parents = Category::whereNotIn('id', $excludeIds)
            ->orderBy('name')
            ->get();

        return view('admin.category.create', compact('category', 'parents'));
    }

    public function update(Request $request, Category $category)
    {
        
        $data = $request->validate([
            'name' => ['required', 'string', 'max:100'],
            'parent_id' => [
                'nullable',
                'exists:categories,id',
                function ($attribute, $value, $fail) use ($category) {
                    if ($value == $category->id) {
                        $fail('A category cannot be its own parent.');
                    }
                    // Check for circular reference
                    if ($value && $this->wouldCreateCircularReference($category->id, $value)) {
                        $fail('This would create a circular reference.');
                    }
                },
            ],
            'description' => ['nullable', 'string', 'max:500'],
            'status' => ['required', 'in:active,inactive'],
            'meta_title' => ['nullable', 'string', 'max:255'],
            'meta_description' => ['nullable', 'string', 'max:160'],
            'slug' => ['nullable', 'regex:/^[a-z0-9-]+$/', 'max:255', Rule::unique('categories')->ignore($category->id)],
            'image' => ['nullable', 'image', 'mimes:jpeg,jpg,png,gif', 'max:5120'],
            'banner_image' => ['nullable', 'image', 'mimes:jpeg,jpg,png,gif', 'max:5120'],
        ]);

        // Auto-generate slug if empty
        if (empty($data['slug'])) {
            $data['slug'] = $this->generateUniqueSlug($data['name'], $category->id);
        }

        // Handle image upload
        if ($request->hasFile('image')) {
            // Delete old image
            if ($category->image) {
                $oldImagePath = public_path('storage/categories/' . $category->image);
                if (File::exists($oldImagePath)) {
                    File::delete($oldImagePath);
                }
            }
            $data['image'] = $this->handleImageUpload($request->file('image'));
        }

        // Handle meta image upload
        if ($request->hasFile('banner_image')) {
            // Delete old meta image
            if ($category->banner_image) {
                $oldMetaImagePath = public_path('storage/categories/' . $category->banner_image);
                if (File::exists($oldMetaImagePath)) {
                    File::delete($oldMetaImagePath);
                }
            }
            $data['banner_image'] = $this->handleImageUpload($request->file('banner_image'));
        }

        $category->update($data);

        return redirect()
            ->route('admin.categories.index')
            ->with('success', 'Category updated successfully.');
    }

    public function destroy(Category $category)
    {
        // Check if category has children
        if ($category->children()->count() > 0) {
            return redirect()
                ->route('admin.categories.index')
                ->with('error', 'Cannot delete category with subcategories. Delete subcategories first.');
        }

        // Check if category has products
        if ($category->products()->count() > 0) {
            return redirect()
                ->route('admin.categories.index')
                ->with('error', 'Cannot delete category with products. Move or delete products first.');
        }

        // Delete image if exists
        if ($category->image) {
            $imagePath = public_path('storage/categories/' . $category->image);
            if (File::exists($imagePath)) {
                File::delete($imagePath);
            }
        }
        if ($category->banner_image) {
            $imagePath = public_path('storage/categories/' . $category->banner_image);
            if (File::exists($imagePath)) {
                File::delete($imagePath);
            }
        }

        $category->delete();

        return redirect()
            ->route('admin.categories.index')
            ->with('success', 'Category deleted successfully.');
    }

    // ---------------- HELPER METHODS ----------------

    private function handleImageUpload($file): string
    {
        $uploadPath = public_path('storage/categories');
        
        if (!File::exists($uploadPath)) {
            File::makeDirectory($uploadPath, 0755, true);
        }

        $filename = uniqid() . '_' . time() . '.' . $file->getClientOriginalExtension();
        $file->move($uploadPath, $filename);

        return $filename;
    }

    private function generateUniqueSlug(string $name, ?int $excludeId = null): string
    {
        $slug = Str::slug($name);
        $originalSlug = $slug;
        $counter = 1;

        $query = Category::where('slug', $slug);
        if ($excludeId) {
            $query->where('id', '!=', $excludeId);
        }

        while ($query->exists()) {
            $slug = $originalSlug . '-' . $counter++;
            $query = Category::where('slug', $slug);
            if ($excludeId) {
                $query->where('id', '!=', $excludeId);
            }
        }

        return $slug;
    }

    private function getDescendantIds(Category $category): array
    {
        $descendants = [];
        $children = Category::where('parent_id', $category->id)->get();

        foreach ($children as $child) {
            $descendants[] = $child->id;
            $descendants = array_merge($descendants, $this->getDescendantIds($child));
        }

        return $descendants;
    }

    private function wouldCreateCircularReference(int $categoryId, int $newParentId): bool
    {
        $current = Category::find($newParentId);

        while ($current) {
            if ($current->id === $categoryId) {
                return true;
            }
            $current = $current->parent;
        }

        return false;
    }
}