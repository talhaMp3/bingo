<?php

namespace App\Http\Controllers;

use App\Models\BrandLogo;
use Illuminate\Http\Request;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;

class BrandLogoController extends Controller
{
    public function index()
    {
        $brands = BrandLogo::orderBy('sort_order', 'asc')
            ->orderBy('created_at', 'desc')
            ->get();

        return view('admin.brand-logos.index', compact('brands'));
    }

    public function create()
    {
        $brand = null;

        return view('admin.brand-logos.create', compact('brand'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'brand_name' => 'required|string|max:255',
            'link'       => 'nullable|string|max:255', // use 'url' if you want strict URL
            'status'     => 'required|in:active,inactive',
            'logo'       => 'required|image|mimes:jpeg,png,jpg,gif,webp|max:5120',
        ]);

        if ($request->hasFile('logo')) {
            $validated['logo'] = $this->uploadLogo($request->file('logo'));
        }

        $maxOrder = BrandLogo::max('sort_order');
        $validated['sort_order'] = $maxOrder ? $maxOrder + 1 : 1;

        BrandLogo::create($validated);

        return redirect()
            ->route('admin.brand-logos.index')
            ->with('success', 'Brand created successfully!');
    }

    public function edit(BrandLogo $brand)
    {
        return view('admin.brand-logos.create', compact('brand'));
    }

    public function update(Request $request, BrandLogo $brand)
    {
        $validated = $request->validate([
            'brand_name' => 'required|string|max:255',
            'link'       => 'nullable|string|max:255',
            'status'     => 'required|in:active,inactive',
            'logo'       => 'nullable|image|mimes:jpeg,png,jpg,gif,webp|max:5120',
        ]);

        if ($request->hasFile('logo')) {
            if ($brand->logo) {
                $this->deleteLogo($brand->logo);
            }
            $validated['logo'] = $this->uploadLogo($request->file('logo'));
        } else {
            // keep existing logo
            $validated['logo'] = $brand->logo;
        }

        $brand->update($validated);

        return redirect()
            ->route('admin.brand-logos.index')
            ->with('success', 'Brand updated successfully!');
    }


    public function destroy($id)
    {
        $brand = BrandLogo::findOrFail($id);

        // Delete associated image
        if ($brand->image) {
            $this->deleteImage($brand->image);
        }

        $brand->delete();

        return response()->json([
            'success' => true,
            'message' => 'Brand deleted successfully!'
        ]);
    }

    private function uploadLogo(UploadedFile $file): string
    {
        $filename = uniqid() . '_' . time() . '.' . $file->getClientOriginalExtension();

        $file->storeAs('brands', $filename, 'public');

        return $filename;
    }

    private function deleteLogo(string $fileName): void
    {
        $path = 'brands/' . $fileName;

        if (Storage::disk('public')->exists($path)) {
            Storage::disk('public')->delete($path);
        }
    }



    public function updateStatus_old(Request $request, BrandLogo $brand)
    {
        $validated = $request->validate([
            'status' => 'required|in:active,inactive',
        ]);

        $brand->update(['status' => $validated['status']]);

        return response()->json([
            'success' => true,
            'message' => 'Brand status updated successfully!',
        ]);
    }

    public function updateStatus(Request $request, $id)
    {
        $brand = BrandLogo::findOrFail($id);

        $validated = $request->validate([
            'status' => 'required|in:active,inactive'
        ]);

        $brand->update(['status' => $validated['status']]);

        return response()->json([
            'success' => true,
            'message' => 'Brand status updated successfully!'
        ]);
    }
}
