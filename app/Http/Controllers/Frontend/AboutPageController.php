<?php

namespace App\Http\Controllers\Frontend;

use App\Models\Category;
use Illuminate\Http\Request;
use App\Http\Controllers\Controller;
use App\Models\Feature;

class AboutPageController extends Controller
{
    function index()
    {
        // Left column features
        $left = Feature::where('type', 'feature')
            ->where('position', 'left')
            ->where('is_active', 1)
            ->orderBy('sort_order')
            ->get();

        // Right column features
        $right = Feature::where('type', 'feature')
            ->where('position', 'right')
            ->where('is_active', 1)
            ->orderBy('sort_order')
            ->get();

        // Center image block
        $center = Feature::where('type', 'center')
            ->where('position', 'center')
            ->where('is_active', 1)
            ->first();

        $categorys = Category::active()->whereNull('parent_id')->get();
        return view('frontend.about', compact('categorys', 'left', 'right', 'center'));
    }
}
