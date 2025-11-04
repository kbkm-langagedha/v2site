<?php

namespace App\Http\Controllers\Frontend;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;

class ObjekKebudayaanController extends Controller
{
    public function objekBudaya()
    {
        return view('frontend.objek-budaya.index');
    }

    public function tradisiLisan()
    {
        return view('frontend.objek-budaya.tradisi-lisan');
    }

    public function pengetahuanTradisional()
    {
        return view('frontend.objek-budaya.pengetahuan-tradisional');
    }

    public function manuskrip()
    {
        return view('frontend.objek-budaya.manuskrip');
    }

    public function permainanTradisional()
    {
        return view('frontend.objek-budaya.permainan-tradisional');
    }

    public function ritus()
    {
        return view('frontend.objek-budaya.ritus');
    }

    public function adatIstiadat()
    {
        return view('frontend.objek-budaya.adat-istiadat');
    }

    public function olahragaTradisional()
    {
        return view('frontend.objek-budaya.olahraga-tradisional');
    }

    public function bahasa()
    {
        return view('frontend.objek-budaya.bahasa');
    }

    public function teknologiTradisional()
    {
        return view('frontend.objek-budaya.teknologi-tradisional');
    }

    public function seni()
    {
        return view('frontend.objek-budaya.seni');
    }
    
}
