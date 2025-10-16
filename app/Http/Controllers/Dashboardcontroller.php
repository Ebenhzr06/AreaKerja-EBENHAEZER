<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

use App\Models\perusahaan;
use App\Models\kandidat;
use App\Models\nonkandidat;
use App\Models\recruitment;

class Dashboardcontroller extends Controller
{
    public function index()
    {
        $totalperusahaan  =  perusahaan::count();
        $totalkandidat    =  kandidat::count();
        $totalnonkandidat =  nonkandidat::count();
        $totalrecruitment =  recruitment::count();

        return view('admin.content.dashboard.index', compact('totalperusahaan','totalkandidat','totalnonkandidat','totalrecruitment'));
    }
}
