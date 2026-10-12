<?php

namespace App\Http\Controllers\Frontend;

use App\Models\Feature;
use App\Models\Product;
use App\Models\Category;
use App\Models\BrandLogo;
use App\Models\HeroSlide;
use App\Models\HeroBanner;
use App\Models\TextSlider;
use App\Models\LandingPage;
use App\Http\Controllers\Controller;
use App\Models\Blogs; // <-- add this

class HomeController extends Controller
{
    public function index()
    {
        $userId = auth('customer')->id() ?? null;

        $featuredProducts = Product::active()
            ->where('is_featured', 1)
            ->with(['category', 'brand', 'variants'])
            ->when($userId, function ($q) use ($userId) {
                $q->withExists([
                    'wishlists as is_in_wishlist' => function ($qq) use ($userId) {
                        $qq->where('user_id', $userId);
                    },
                    'carts as is_in_cart' => function ($qq) use ($userId) {
                        $qq->where('user_id', $userId);
                    },
                ]);
            })
            ->latest()
            ->take(9)
            ->get();

        $heroSlides  = HeroSlide::active()->orderBy('sort_order', 'ASC')->get();
        $heroBanner  = HeroBanner::active()->orderBy('sort_order', 'ASC')->take(2)->get();
        $textSliders = TextSlider::active()->orderBy('sort_order', 'ASC')->latest()->get();
        $brands      = BrandLogo::active()->orderBy('sort_order', 'ASC')->get();
        $categorys   = Category::active()->whereNull('parent_id')->get();
        $landingPage = LandingPage::active()->latest()->first();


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

        // latest 3 published blogs
        $latestBlogs = Blogs::where('is_published', 1)
            ->orderByDesc('published_at')
            ->orderByDesc('created_at')
            ->take(3)
            ->get();

        return view('frontend.index', compact(
            'featuredProducts',
            'landingPage',
            'heroSlides',
            'heroBanner',
            'textSliders',
            'brands',
            'categorys',
            'latestBlogs',
            'left',
            'right',
            'center'
        ));
    }
}
