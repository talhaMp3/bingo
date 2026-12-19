<?php

namespace App\Http\Controllers\Frontend;

use App\Http\Controllers\Controller;
use App\Models\Blogs;
use App\Models\Category;
use App\Models\Product;

class SitemapController extends Controller
{
    /**
     * Dynamic XML sitemap: static pages, categories, products and blogs.
     * Read-only; referenced from public/robots.txt.
     */
    public function index()
    {
        $urls = collect([
            ['loc' => url('/'), 'changefreq' => 'daily', 'priority' => '1.0'],
            ['loc' => route('shop.index'), 'changefreq' => 'daily', 'priority' => '0.9'],
            ['loc' => route('about'), 'changefreq' => 'monthly', 'priority' => '0.7'],
            ['loc' => route('contact'), 'changefreq' => 'monthly', 'priority' => '0.7'],
            ['loc' => route('faq'), 'changefreq' => 'monthly', 'priority' => '0.6'],
            ['loc' => route('return-policy'), 'changefreq' => 'monthly', 'priority' => '0.5'],
            ['loc' => route('blog.index'), 'changefreq' => 'weekly', 'priority' => '0.7'],
            ['loc' => route('orderTracking.index'), 'changefreq' => 'monthly', 'priority' => '0.4'],
        ]);

        Category::active()->whereNotNull('slug')->get(['slug', 'updated_at'])
            ->each(function ($category) use ($urls) {
                $urls->push([
                    'loc' => route('shop.category', $category->slug),
                    'lastmod' => optional($category->updated_at)->toAtomString(),
                    'changefreq' => 'weekly',
                    'priority' => '0.8',
                ]);
            });

        Product::active()->whereNotNull('slug')->get(['slug', 'updated_at'])
            ->each(function ($product) use ($urls) {
                $urls->push([
                    'loc' => route('shop.product', $product->slug),
                    'lastmod' => optional($product->updated_at)->toAtomString(),
                    'changefreq' => 'weekly',
                    'priority' => '0.8',
                ]);
            });

        Blogs::where('is_published', 1)->whereNotNull('slug')->get(['slug', 'updated_at'])
            ->each(function ($blog) use ($urls) {
                $urls->push([
                    'loc' => route('blog.show', $blog->slug),
                    'lastmod' => optional($blog->updated_at)->toAtomString(),
                    'changefreq' => 'monthly',
                    'priority' => '0.6',
                ]);
            });

        return response()
            ->view('frontend.sitemap', ['urls' => $urls])
            ->header('Content-Type', 'application/xml');
    }
}
