<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class PageController extends Controller
{
    public function home()
    {
        $names = ['home', 'Jane', 'Bob'];
        return view('home')->with(compact('names'));
    }

    public function about()
    {
        $names = ['about', 'Jane', 'Bob'];
        return view('about')->with(compact('names'));
    }

    public function contact()
    {
        $names = ['contact', 'Jane', 'Bob'];
        return view('contact')->with(compact('names'));
    }
}
