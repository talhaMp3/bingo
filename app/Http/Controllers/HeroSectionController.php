<?php

namespace App\Http\Controllers;

use App\Http\Controllers\Controller;
use App\Models\HeroSlide;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;

class HeroSectionController extends Controller
{
    public function index()
    {
        $slides = HeroSlide::orderBy('sort_order', 'asc')
            ->orderBy('created_at', 'desc')
            ->get();

        return view('admin.hero-section.index', compact('slides'));
    }

    // ... existing create, store, edit, update methods ...

    public function updateSort(Request $request)
    {
        $request->validate([
            'order' => 'required|array',
            'order.*.id' => 'required|integer|exists:hero_slides,id',
            'order.*.position' => 'required|integer'
        ]);

        foreach ($request->order as $item) {
            HeroSlide::where('id', $item['id'])
                ->update(['sort_order' => $item['position']]);
        }

        return response()->json([
            'success' => true,
            'message' => 'Sort order updated successfully'
        ]);
    }

    public function destroy($id)
    {
        $slide = HeroSlide::findOrFail($id);

        // Delete associated image
        if ($slide->image) {
            $this->deleteImage($slide->image);
        }

        $slide->delete();

        return response()->json([
            'success' => true,
            'message' => 'Hero slide deleted successfully!'
        ]);
    }

    public function updateStatus(Request $request, $id)
    {
        $slide = HeroSlide::findOrFail($id);

        $validated = $request->validate([
            'status' => 'required|in:active,inactive'
        ]);

        $slide->update(['status' => $validated['status']]);

        return response()->json([
            'success' => true,
            'message' => 'Slide status updated successfully!'
        ]);
    }

    private function uploadImage($file): string
    {
        $filename = uniqid() . '_' . time();
        $filename .= '.' . $file->getClientOriginalExtension();

        $file->storeAs('hero_slide', $filename, 'public');

        return $filename;
    }



    private function deleteImage($fileName)
    {
        $filePath = public_path('assets/uploads/hero_slide/' . $fileName);
        if (file_exists($filePath)) {
            unlink($filePath);
        }
    }

    public function create()
    {
        $slide = null;
        return view('admin.hero-section.create', compact('slide'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'title' => 'required|string|max:255',
            'subtitle' => 'nullable|string',
            'btn1_text' => 'nullable|string|max:100',
            'btn1_link' => 'nullable|string|max:255',
            'btn2_text' => 'nullable|string|max:100',
            'btn2_link' => 'nullable|string|max:255',
            'badge_text' => 'nullable|string|max:50',
            'price_text' => 'nullable|string|max:50',
            'sort_order' => 'nullable|integer|min:0',
            'status' => 'required|in:active,inactive',
            'image' => 'required|image|mimes:jpeg,png,jpg,gif,webp|max:5120', // 5MB
        ], [
            'title.required' => 'Title is required.',
            'title.max' => 'Title must be less than 255 characters.',
            'status.required' => 'Status is required.',
            'status.in' => 'Invalid status selected.',
            'image.required' => 'Image is required for new slides.',
            'image.image' => 'The file must be an image.',
            'image.mimes' => 'Invalid image type. Please upload JPEG, PNG, GIF, or WebP.',
            'image.max' => 'Image size must be less than 5MB.',
            'btn1_text.max' => 'Button 1 text must be less than 100 characters.',
            'btn2_text.max' => 'Button 2 text must be less than 100 characters.',
            'badge_text.max' => 'Badge text must be less than 50 characters.',
            'price_text.max' => 'Price text must be less than 50 characters.',
            'sort_order.integer' => 'Sort order must be a number.',
        ]);

        // Handle image upload
        if ($request->hasFile('image')) {
            $validated['image'] = $this->uploadImage($request->file('image'));
        }

        // Set default sort order if not provided
        $validated['sort_order'] = $validated['sort_order'] ?? 0;

        HeroSlide::create($validated);

        return redirect()->route('admin.hero-section.index')
            ->with('success', 'Slide added successfully!');
    }

    public function edit($id)
    {
        $slide = HeroSlide::findOrFail($id);
        return view('admin.hero-section.create', compact('slide'));
    }

    public function update(Request $request, $id)
    {
        $slide = HeroSlide::findOrFail($id);

        $validated = $request->validate([
            'title' => 'required|string|max:255',
            'subtitle' => 'nullable|string',
            'btn1_text' => 'nullable|string|max:100',
            'btn1_link' => 'nullable|string|max:255',
            'btn2_text' => 'nullable|string|max:100',
            'btn2_link' => 'nullable|string|max:255',
            'badge_text' => 'nullable|string|max:50',
            'price_text' => 'nullable|string|max:50',
            'sort_order' => 'nullable|integer|min:0',
            'status' => 'required|in:active,inactive',
            'image' => 'nullable|image|mimes:jpeg,png,jpg,gif,webp|max:5120', // 5MB
        ], [
            'title.required' => 'Title is required.',
            'title.max' => 'Title must be less than 255 characters.',
            'status.required' => 'Status is required.',
            'status.in' => 'Invalid status selected.',
            'image.image' => 'The file must be an image.',
            'image.mimes' => 'Invalid image type. Please upload JPEG, PNG, GIF, or WebP.',
            'image.max' => 'Image size must be less than 5MB.',
            'btn1_text.max' => 'Button 1 text must be less than 100 characters.',
            'btn2_text.max' => 'Button 2 text must be less than 100 characters.',
            'badge_text.max' => 'Badge text must be less than 50 characters.',
            'price_text.max' => 'Price text must be less than 50 characters.',
            'sort_order.integer' => 'Sort order must be a number.',
        ]);

        // Handle image upload
        if ($request->hasFile('image')) {
            // Delete old image
            if ($slide->image) {
                $this->deleteImage($slide->image);
            }
            $validated['image'] = $this->uploadImage($request->file('image'));
        } else {
            $validated['image'] = $slide->image;
        }

        // Set default sort order if not provided
        $validated['sort_order'] = $validated['sort_order'] ?? $slide->sort_order ?? 0;

        $slide->update($validated);

        return redirect()->route('admin.hero-section.index')
            ->with('success', 'Slide updated successfully!');
    }
}
