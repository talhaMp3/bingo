<?php

namespace App\Http\Controllers;

use App\Models\LandingPage;
use Illuminate\Http\Request;
use Illuminate\Http\UploadedFile;
use App\Http\Controllers\Controller;
use Illuminate\Support\Facades\Storage;


class LandingPageController extends Controller
{
    public function index()
    {
        $landingPages = LandingPage::orderBy('created_at', 'desc')->paginate(10);
        return view('admin.landing-page.index', compact('landingPages'));
    }

    public function create()
    {
        $landingPage = null;
        return view('admin.landing-page.create', compact('landingPage'));
    }

    public function edit($id)
    {
        $landingPage = LandingPage::findOrFail($id);
        return view('admin.landing-page.create', compact('landingPage'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'heading' => 'required|string|max:500',
            'description' => 'nullable|string',
            'banner_image' => 'required|image|mimes:jpeg,png,jpg,gif|max:2048',
            'circle_image' => 'nullable|image|mimes:jpeg,png,jpg,gif|max:2048',
            'primary_btn_text' => 'nullable|string|max:100',
            'primary_btn_link' => 'nullable|string|max:255',
            'secondary_btn_text' => 'nullable|string|max:100',
            'secondary_btn_link' => 'nullable|string|max:255',
            'status' => 'required|in:active,inactive',
            'features' => 'nullable|array',
            'features.*.text' => 'nullable|string',
            'feature_images.*' => 'nullable|image|mimes:jpeg,png,jpg,gif|max:2048'
        ]);

        // Handle banner image upload
        if ($request->hasFile('banner_image')) {
            $validated['banner_image'] = $this->uploadImage($request->file('banner_image'), 'banner');
        }

        // Handle circle image upload
        if ($request->hasFile('circle_image')) {
            $validated['circle_image'] = $this->uploadImage($request->file('circle_image'), 'circle');
        }

        // Handle features with images
        $featuresArray = [];
        if ($request->has('features') && is_array($request->features)) {
            foreach ($request->features as $index => $feature) {
                $featureIcon = '';

                // Check if new image uploaded for this feature
                if ($request->hasFile("feature_images.{$index}")) {
                    $featureIcon = $this->uploadImage($request->file("feature_images.{$index}"), "feature_{$index}");
                }

                if (!empty($feature['text']) || !empty($featureIcon)) {
                    $featuresArray[] = [
                        'icon' => $featureIcon,
                        'text' => $feature['text'] ?? ''
                    ];
                }
            }
        }

        $validated['features'] = json_encode($featuresArray);

        LandingPage::create($validated);

        return redirect()->route('admin.landing-page.index')
            ->with('success', 'Landing Page created successfully!');
    }

    public function update(Request $request, $id)
    {
        $landingPage = LandingPage::findOrFail($id);

        $validated = $request->validate([
            'heading' => 'required|string|max:500',
            'description' => 'nullable|string',
            'banner_image' => 'nullable|image|mimes:jpeg,png,jpg,gif|max:2048',
            'circle_image' => 'nullable|image|mimes:jpeg,png,jpg,gif|max:2048',
            'primary_btn_text' => 'nullable|string|max:100',
            'primary_btn_link' => 'nullable|string|max:255',
            'secondary_btn_text' => 'nullable|string|max:100',
            'secondary_btn_link' => 'nullable|string|max:255',
            'status' => 'required|in:active,inactive',
            'features' => 'nullable|array',
            'features.*.text' => 'nullable|string',
            'features.*.icon' => 'nullable|string',
            'feature_images.*' => 'nullable|image|mimes:jpeg,png,jpg,gif|max:2048'
        ]);

        // Handle banner image upload
        if ($request->hasFile('banner_image')) {
            // Delete old image
            if ($landingPage->banner_image) {
                $this->deleteImage($landingPage->banner_image);
            }
            $validated['banner_image'] = $this->uploadImage($request->file('banner_image'), 'banner');
        } else {
            $validated['banner_image'] = $landingPage->banner_image;
        }

        // Handle circle image upload
        if ($request->hasFile('circle_image')) {
            // Delete old image
            if ($landingPage->circle_image) {
                $this->deleteImage($landingPage->circle_image);
            }
            $validated['circle_image'] = $this->uploadImage($request->file('circle_image'), 'circle');
        } else {
            $validated['circle_image'] = $landingPage->circle_image;
        }

        // Handle features with images
        $featuresArray = [];
        if ($request->has('features') && is_array($request->features)) {
            foreach ($request->features as $index => $feature) {
                $featureIcon = $feature['icon'] ?? ''; // existing icon

                // Check if new image uploaded for this feature
                if ($request->hasFile("feature_images.{$index}")) {
                    // Delete old feature icon if exists
                    if (!empty($featureIcon)) {
                        $this->deleteImage($featureIcon);
                    }
                    $featureIcon = $this->uploadImage($request->file("feature_images.{$index}"), "feature_{$index}");
                }

                if (!empty($feature['text']) || !empty($featureIcon)) {
                    $featuresArray[] = [
                        'icon' => $featureIcon,
                        'text' => $feature['text'] ?? ''
                    ];
                }
            }
        }

        $validated['features'] = json_encode($featuresArray);

        $landingPage->update($validated);

        return redirect()->route('admin.landing-page.index')
            ->with('success', 'Landing Page updated successfully!');
    }

    public function destroy($id)
    {
        $landingPage = LandingPage::findOrFail($id);

        // Delete associated images
        if ($landingPage->banner_image) {
            $this->deleteImage($landingPage->banner_image);
        }
        if ($landingPage->circle_image) {
            $this->deleteImage($landingPage->circle_image);
        }

        // Delete feature images
        if ($landingPage->features) {
            $features = json_decode($landingPage->features, true);
            if (is_array($features)) {
                foreach ($features as $feature) {
                    if (!empty($feature['icon'])) {
                        $this->deleteImage($feature['icon']);
                    }
                }
            }
        }

        $landingPage->delete();

        return redirect()->route('admin.landing-page.index')
            ->with('success', 'Landing Page deleted successfully!');
    }


    private function uploadImage($file, string $folder = 'landing'): string
    {
        $filename = uniqid() . '_' . time() . '.' . $file->getClientOriginalExtension();

        // storage/app/public/{folder}/{filename}
        $file->storeAs($folder, $filename, 'public');

        return $filename; // DB stores only the filename
    }


    private function deleteImage(?string $filename, string $folder = 'landing'): void
    {
        if (!$filename) {
            return;
        }

        Storage::disk('public')->delete($folder . '/' . $filename);
    }
}
