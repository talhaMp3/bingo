<?php

namespace App\Http\Controllers;

use App\Models\TextSlider;
use Illuminate\Http\Request;

class TextSliderController extends Controller
{
    public function index()
    {
        $banners = TextSlider::orderBy('sort_order', 'asc')
            ->orderBy('created_at', 'desc')
            ->get();

        return view('admin.text_sliders.index', compact('banners'));
    }

    public function create()
    {
        $banner = null; // for reuse of create/edit view
        return view('admin.text_sliders.create', compact('banner'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'message' => 'required|string|max:255',
            'status'  => 'required|in:active,inactive,draft',
        ], [
            'message.required' => 'Message is required.',
            'message.max'      => 'Message must be less than 255 characters.',
            'status.required'  => 'Status is required.',
            'status.in'        => 'Invalid status selected.',
        ]);

        // next sort_order
        $maxOrder                = TextSlider::max('sort_order');
        $validated['sort_order'] = $maxOrder ? $maxOrder + 1 : 1;

        TextSlider::create($validated);

        return redirect()
            ->route('admin.text-sliders.index')
            ->with('success', 'Text slider created successfully!');
    }

    public function edit($id)
    {
        $banner = TextSlider::findOrFail($id);
        return view('admin.text_sliders.create', compact('banner'));
    }

    public function update(Request $request, $id)
    {
        $banner = TextSlider::findOrFail($id);

        $validated = $request->validate([
            'message' => 'required|string|max:255',
            'status'  => 'required|in:active,inactive,draft',
        ], [
            'message.required' => 'Message is required.',
            'message.max'      => 'Message must be less than 255 characters.',
            'status.required'  => 'Status is required.',
            'status.in'        => 'Invalid status selected.',
        ]);

        $banner->update($validated);

        return redirect()
            ->route('admin.text-sliders.index')
            ->with('success', 'Text slider updated successfully!');
    }

    public function destroy($id)
    {
        $banner = TextSlider::findOrFail($id);
        $banner->delete();

        return response()->json([
            'success' => true,
            'message' => 'Text slider deleted successfully!',
        ]);
    }

    public function updateSort(Request $request)
    {
        $request->validate([
            'order'              => 'required|array',
            'order.*.id'         => 'required|integer|exists:text_sliders,id',
            'order.*.position'   => 'required|integer',
        ]);

        foreach ($request->order as $item) {
            TextSlider::where('id', $item['id'])
                ->update(['sort_order' => $item['position']]);
        }

        return response()->json([
            'success' => true,
            'message' => 'Sort order updated successfully',
        ]);
    }

    public function updateStatus(Request $request, $id)
    {
        $banner = TextSlider::findOrFail($id);

        $validated = $request->validate([
            'status' => 'required|in:active,inactive,draft',
        ]);

        $banner->update(['status' => $validated['status']]);

        return response()->json([
            'success' => true,
            'message' => 'Status updated successfully!',
        ]);
    }
}
