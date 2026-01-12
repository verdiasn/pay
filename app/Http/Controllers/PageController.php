<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class PageController extends Controller
{
    // Pastikan nama fungsi ini sama persis dengan yang ada di routes/web.php
    public function beranda()
    {
        return view('beranda');
    }

    public function proFeatures()
    {
        return view('pro-fitur');
    }
}