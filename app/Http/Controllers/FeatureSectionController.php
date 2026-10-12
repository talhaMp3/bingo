<?php

namespace App\Http\Controllers;

use App\Models\Feature;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\File;

class FeatureSectionController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $leftItems = Feature::where('position', 'left')
            ->orderBy('sort_order')
            ->get();

        $centerItems = Feature::where('position', 'center')
            ->orderBy('sort_order')
            ->get();

        $rightItems = Feature::where('position', 'right')
            ->orderBy('sort_order')
            ->get();

        return view('admin.feature.index', compact('leftItems', 'centerItems', 'rightItems'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        return view('admin.feature.create');
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $rules = [
            'type'      => 'required|in:feature,center',
            'position'  => 'required|in:left,right,center',
            'is_active' => 'boolean',
        ];

        if ($request->type === 'feature') {
            $rules['title']       = 'required|string|max:255';
            $rules['description'] = 'nullable|string';
            $rules['icon']        = 'nullable|image|mimes:jpeg,png,jpg,gif,svg,webp|max:2048';
        }

        if ($request->type === 'center') {
            $rules['main_image'] = 'nullable|image|mimes:jpeg,png,jpg,gif,svg,webp|max:4096';
        }

        $validated = $request->validate($rules);

        // Get next sort order for this position
        $nextSortOrder = Feature::where('position', $request->position)
            ->max('sort_order') + 1;

        $data = [
            'type'       => $request->type,
            'position'   => $request->position,
            'is_active'  => $request->has('is_active') ? 1 : 0,
            'sort_order' => $nextSortOrder,
        ];

        if ($request->type === 'feature') {
            $data['title']       = $request->title;
            $data['description'] = $request->description;

            if ($request->hasFile('icon')) {
                $data['icon_path'] = $this->handleImageUpload(
                    $request->file('icon'),
                    'feature'
                );
            }
        }

        if ($request->type === 'center') {
            if ($request->hasFile('main_image')) {
                $data['main_image_path'] = $this->handleImageUpload(
                    $request->file('main_image'),
                    'cyclecity-images'
                );
            }
        }

        Feature::create($data);

        return redirect()->route('admin.feature-section.index')
            ->with('success', 'Item created successfully!');
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit($id)
    {
        $item = Feature::findOrFail($id);
        return view('admin.feature.edit', compact('item'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, $id)
    {
        $item = Feature::findOrFail($id);

        $rules = [
            'type'      => 'required|in:feature,center',
            'position'  => 'required|in:left,right,center',
            'is_active' => 'boolean',
        ];

        if ($request->type === 'feature') {
            $rules['title']       = 'required|string|max:255';
            $rules['description'] = 'nullable|string';
            $rules['icon']        = 'nullable|image|mimes:jpeg,png,jpg,gif,svg,webp|max:2048';
        }

        if ($request->type === 'center') {
            $rules['main_image'] = 'nullable|image|mimes:jpeg,png,jpg,gif,svg,webp|max:4096';
        }

        $validated = $request->validate($rules);

        $data = [
            'type'      => $request->type,
            'position'  => $request->position,
            'is_active' => $request->has('is_active') ? 1 : 0,
        ];

        if ($request->type === 'feature') {
            $data['title']       = $request->title;
            $data['description'] = $request->description;

            if ($request->hasFile('icon')) {
                if ($item->icon_path) {
                    $oldPath = public_path('storage/feature/' . $item->icon_path);
                    if (File::exists($oldPath)) {
                        File::delete($oldPath);
                    }
                }

                $data['icon_path'] = $this->handleImageUpload(
                    $request->file('icon'),
                    'feature'
                );
            }
        }

        if ($request->type === 'center') {
            if ($request->hasFile('main_image')) {
                if ($item->main_image_path) {
                    $oldPath = public_path('storage/cyclecity-images/' . $item->main_image_path);
                    if (File::exists($oldPath)) {
                        File::delete($oldPath);
                    }
                }

                $data['main_image_path'] = $this->handleImageUpload(
                    $request->file('main_image'),
                    'cyclecity-images'
                );
            }
        }

        $item->update($data);

        return redirect()->route('admin.feature-section.index')
            ->with('success', 'Item updated successfully!');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy($id)
    {
        try {
            $item = Feature::findOrFail($id);

            if ($item->icon_path) {
                $iconPath = public_path('storage/feature/' . $item->icon_path);
                if (File::exists($iconPath)) {
                    File::delete($iconPath);
                }
            }

            if ($item->main_image_path) {
                $imagePath = public_path('storage/cyclecity-images/' . $item->main_image_path);
                if (File::exists($imagePath)) {
                    File::delete($imagePath);
                }
            }

            $item->delete();

            return response()->json([
                'success' => true,
                'message' => 'Item deleted successfully!'
            ]);
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Failed to delete item: ' . $e->getMessage()
            ], 500);
        }
    }

    /**
     * Update sort order
     */
    public function updateSort(Request $request)
    {
        try {
            $order = $request->input('order');

            foreach ($order as $item) {
                Feature::where('id', $item['id'])
                    ->update(['sort_order' => $item['position']]);
            }

            return response()->json([
                'success' => true,
                'message' => 'Sort order updated successfully!'
            ]);
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Failed to update sort order: ' . $e->getMessage()
            ], 500);
        }
    }

    /**
     * Update status
     */
    public function updateStatus(Request $request, $id)
    {
        try {
            $item = Feature::findOrFail($id);
            $item->is_active = $request->input('is_active');
            $item->save();

            return response()->json([
                'success' => true,
                'message' => 'Status updated successfully!'
            ]);
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Failed to update status: ' . $e->getMessage()
            ], 500);
        }
    }

    /**
     * Centralized image upload handler
     * Stores file in public/storage/{folder}
     * and returns only the filename
     */
    private function handleImageUpload($file, string $folder = 'feature'): string
    {
        $uploadPath = public_path('storage/' . $folder);
        
        if (!File::exists($uploadPath)) {
            File::makeDirectory($uploadPath, 0755, true);
        }

        $filename = uniqid() . '_' . time() . '.' . $file->getClientOriginalExtension();
        $file->move($uploadPath, $filename);

        return $filename;
    }
}