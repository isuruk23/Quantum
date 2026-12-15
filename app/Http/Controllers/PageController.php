<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class PageController extends Controller
{
    public function index()
    {
        return view('index');
    }
    public function about()
    {
        return view('about');
    }
    public function courses()
    {
        return view('courses');
    }
    public function facilities()
    {
        return view('facilities');
    }
    public function Verify()
    {
        return view('verify');
    }
    public function contact()
    {
        return view('contact');
    }
}
