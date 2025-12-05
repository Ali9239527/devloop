<?php

namespace App\Http\Controllers\FrontEnd\Landing;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Resume;

class HomeController extends Controller
{
    public function index()
    {
        $portfolios = Resume::latest()->take(30)->get();
        return view('front-end.landing.home.index', compact('portfolios'));
    }
}
