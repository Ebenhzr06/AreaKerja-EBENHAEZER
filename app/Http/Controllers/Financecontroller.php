<?php

namespace App\Http\Controllers;

use App\Models\tunai;
use App\Models\koin;

use Illuminate\Http\Request;

class Financecontroller extends Controller
{
    public function koin()
    {
        $koin = koin::all();

        return view('admin.content.Finance.koin', compact('koin'));
    }
    public function tunai()
    {
        $tunai = tunai::all();

        return view('admin.content.Finance.tunai', compact('tunai'));
    }


}
