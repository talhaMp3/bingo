<?php

namespace App\Http\Controllers\Frontend;

use App\Http\Controllers\Controller;

class FaqController extends Controller
{
    /**
     * Display the Frequently Asked Questions page.
     */
    public function index()
    {
        return view('frontend.faq');
    }
}
