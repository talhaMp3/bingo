<?php

namespace App\Providers;

use Illuminate\Support\ServiceProvider;
use Illuminate\Support\Facades\View;
use App\Models\Category;

class ViewServiceProvider extends ServiceProvider
{
    public function boot()
    {
        // Share categories with navigation view 
        View::composer('frontend.layouts.app', function ($view) {
            $categories = Category::with('children')
                ->parents()
                ->orderBy('name', 'asc')
                ->get();

            $view->with('categories', $categories);
        });

        // If you want categories available globally
        View::composer('*', function ($view) {
            $view->with('globalCategories', Category::parents()->get());
        });
    }

    public function register()
    {
        //
    }
}
