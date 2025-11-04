<?php

namespace App\Http\Controllers\Frontend;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;

class Peta3DController extends Controller
{
    public function index()
    {
        return view('frontend.peta3d.index');
    }
}
