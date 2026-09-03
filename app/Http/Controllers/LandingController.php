<?php

namespace App\Http\Controllers;

class LandingController extends Controller
{
    public function index()
    {
        return view('pages.landing.index');
    }

    public function about()
    {
        return view('pages.landing.about');
    }

    public function crafts()
    {
        return view('pages.landing.crafts');
    }

    public function howItWorks()
    {
        return view('pages.landing.how-it-works');
    }

    public function stories()
    {
        return view('pages.landing.stories');
    }
}
