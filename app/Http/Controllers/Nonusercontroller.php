<?php

namespace App\Http\Controllers;

use App\Models\tipskerja;
use App\Models\talenthunter;
use Illuminate\Http\Request;

class Nonusercontroller extends Controller
{
    public function dashboard() {
        return view('nonuser.content.landingpage.dashboard');
    }

    public function tipskerja() {

        $latestips = tipskerja::orderBy('id','desc')->first();
        $tipskerja = tipskerja::all();
        return view('nonuser.content.landingpage.tipskerja',compact('tipskerja','latestips'));
    }
    public function tipskerjaall() {

        $latestips = tipskerja::orderBy('id','desc')->first();
        $tipskerja = tipskerja::all();
        return view('nonuser.content.landingpage.tipskerjaall',compact('tipskerja','latestips'));
    }

    public function tipskerjadetail($id) {
        $tipskerja = tipskerja::findOrFail($id);

        return view('nonuser.content.landingpage.tipskerjadetail',compact('tipskerja'));
    }

    public function talenthunter() {

        return view('nonuser.content.landingpage.talenthunter');
    }

    public function daftarkandidat() {

        return view('nonuser.content.landingpage.daftarkandidat');
    }

    public function pasanglowongan() {

        return view('nonuser.content.landingpage.pasanglowongan');
    }


    // public function alamat() {

    //     return view('nonuser.content.landingpage.alamat');
    // }

    // public function daftaralamat() {

    //     return view('nonuser.content.landingpage.daftaralamat');
    // }

    public function lowongantersimpan() {

        return view('nonuser.content.landingpage.lowongantersimpan');
    }

    public function lowongantersimpandetail() {

        return view('nonuser.content.landingpage.lowongantersimpandetail');
    }

    public function bantuan() {

        return view('nonuser.content.landingpage.bantuan');
    }
}
