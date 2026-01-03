<?php

namespace App\Http\Controllers;

use App\Http\Controllers\Controller;
use App\Models\HeroBanner;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class HeroBannerController extends Controller
{
    public function index()
    {
        $banners = HeroBanner::orderBy('sort_order', 'asc')
            ->orderBy('created_at', 'desc')
            ->get();

        return view('admin.hero-banner.index', compact('banners'));
    }

    public function create()
    {
        $banner = null;
        return view('admin.hero-banner.create', compact('banner'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'link' => 'required|string|max:255',
            'alt_text' => 'nullable|string|max:150',
            'status' => 'required|in:active,inactive',
            'image' => 'required|image|mimes:jpeg,png,jpg,gif,webp|max:5120', // 5MB
        ], [
            'link.required' => 'Link is required.',
            'link.max' => 'Link must be less than 255 characters.',
            'status.required' => 'Status is required.',
            'status.in' => 'Invalid status selected.',
            'image.required' => 'Banner image is required.',
            'image.image' => 'The file must be an image.',
            'image.mimes' => 'Invalid image type. Please upload JPEG, PNG, GIF, or WebP.',
            'image.max' => 'Image size must be less than 5MB.',
            'alt_text.max' => 'Alt text must be less than 150 characters.',
        ]);

        // Handle image upload
        if ($request->hasFile('image')) {
            $validated['image'] = $this->uploadImage($request->file('image'));
        }

        // Get next sort order
        $maxOrder = HeroBanner::max('sort_order');
        $validated['sort_order'] = $maxOrder ? $maxOrder + 1 : 1;

        HeroBanner::create($validated);

        return redirect()->route('admin.hero-banners.index')
            ->with('success', 'Hero banner created successfully!');
    }

    public function edit($id)
    {
        $banner = HeroBanner::findOrFail($id);
        return view('admin.hero-banner.create', compact('banner'));
    }

    public function update(Request $request, $id)
    {
        $banner = HeroBanner::findOrFail($id);

        $validated = $request->validate([
            'link' => 'required|string|max:255',
            'alt_text' => 'nullable|string|max:150',
            'status' => 'required|in:active,inactive',
            'image' => 'nullable|image|mimes:jpeg,png,jpg,gif,webp|max:5120', // 5MB
        ], [
            'link.required' => 'Link is required.',
            'link.max' => 'Link must be less than 255 characters.',
            'status.required' => 'Status is required.',
            'status.in' => 'Invalid status selected.',
            'image.image' => 'The file must be an image.',
            'image.mimes' => 'Invalid image type. Please upload JPEG, PNG, GIF, or WebP.',
            'image.max' => 'Image size must be less than 5MB.',
            'alt_text.max' => 'Alt text must be less than 150 characters.',
        ]);

        // Handle image upload
        if ($request->hasFile('image')) {
            // Delete old image
            if ($banner->image) {
                $this->deleteImage($banner->image);
            }
            $validated['image'] = $this->uploadImage($request->file('image'));
        } else {
            $validated['image'] = $banner->image;
        }

        $banner->update($validated);

        return redirect()->route('admin.hero-banners.index')
            ->with('success', 'Hero banner updated successfully!');
    }

    public function destroy($id)
    {
        $banner = HeroBanner::findOrFail($id);

        // Delete associated image
        if ($banner->image) {
            $this->deleteImage($banner->image);
        }

        $banner->delete();

        return response()->json([
            'success' => true,
            'message' => 'Hero banner deleted successfully!'
        ]);
    }

    public function updateSort(Request $request)
    {
        $request->validate([
            'order' => 'required|array',
            'order.*.id' => 'required|integer|exists:hero_banners,id',
            'order.*.position' => 'required|integer'
        ]);

        foreach ($request->order as $item) {
            HeroBanner::where('id', $item['id'])
                ->update(['sort_order' => $item['position']]);
        }

        return response()->json([
            'success' => true,
            'message' => 'Sort order updated successfully'
        ]);
    }

    public function updateStatus(Request $request, $id)
    {
        $banner = HeroBanner::findOrFail($id);

        $validated = $request->validate([
            'status' => 'required|in:active,inactive'
        ]);

        $banner->update(['status' => $validated['status']]);

        return response()->json([
            'success' => true,
            'message' => 'Banner status updated successfully!'
        ]);
    }

    private function uploadImage($file)
    {
        $fileName = time() . '_' . $file->getClientOriginalName();
        $file->move(public_path('assets/uploads/banners'), $fileName);
        return $fileName;
    }

    private function deleteImage($fileName)
    {
        $filePath = public_path('assets/uploads/banners/' . $fileName);
        if (file_exists($filePath)) {
            unlink($filePath);
        }
    }
}
