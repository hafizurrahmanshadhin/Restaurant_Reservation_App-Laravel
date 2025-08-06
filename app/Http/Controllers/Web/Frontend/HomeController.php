<?php

namespace App\Http\Controllers\Web\Frontend;

use App\Http\Controllers\Controller;

class HomeController extends Controller
{
   /**
    * Landing Page
    */
    public function index()
    {
        return view('frontend.home');
    }
}
