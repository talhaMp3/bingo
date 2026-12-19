<?php

namespace App\Http\Controllers\Frontend;

use App\Http\Controllers\Controller;

class ReturnPolicyController extends Controller
{
    /**
     * Display the Returns & Replacements Policy page.
     */
    public function index()
    {
        return view('frontend.return-policy');
    }
}
