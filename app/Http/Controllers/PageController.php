<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class PageController extends Controller
{
    public function welcome()
    {
        return view('welcome');
    }

    public function portfolio()
    {
        return view('portfolio');
    }

    public function hobby()
    {
        return view('hobby');
    }

    public function journey()
    {
        return view('journey');
    }
}
