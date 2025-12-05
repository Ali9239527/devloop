<?php

namespace App\Http\Controllers;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;

class DashboardController extends Controller
{
    public function index()
    {
        if(auth()->user()->hasRole('user'))
        {
            return view('user.module.dashboard.index');
        }else
        {
            return view('main.dashboard.index');
        }

    }
}