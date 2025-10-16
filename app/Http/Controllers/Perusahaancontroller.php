<?php

namespace App\Http\Controllers;

use App\Models\recruitment;
use App\Models\talenthunter;
use Illuminate\Http\Request;
use App\Models\perusahaan;

class Perusahaancontroller extends Controller
{
    public function recruitment()
    {
        $recruitment = recruitment::all();

        return view('admin.content.Perusahaan.recruitment',compact('recruitment'));
    }
    public function recruitmentdetail($id)
    {
        $recruitment = recruitment::findOrFail($id);

        return view('admin.content.Perusahaan.detailrecruitment',compact('recruitment'));
    }
    public function talenthunter()
    {
        $talenthunter = talenthunter::all();

        return view('admin.content.Perusahaan.talenthunter',compact('talenthunter'));
    }
    public function talenthunterdetail($id)
    {
        $talenthunter = talenthunter::findOrFail($id);

        return view('admin.content.Perusahaan.detailtalenthunter',compact('talenthunter'));
    }
    public function perusahaan()
    {
        $perusahaan = perusahaan::all();

        return view('admin.content.Perusahaan.perusahaan',compact('perusahaan'));
    }
    public function perusahaandetail($id)
    {
        $perusahaan = perusahaan::findOrFail($id);

        return view('admin.content.Perusahaan.detailperusahaan',compact('perusahaan'));
    }

    // public function hapustalenthunter($id) {
    //     talenthunter::find($id)->delete();

    //     return redirect()->back();
    // }

    public function hapusrecruitment($id) {
        recruitment::find($id)->delete();

        return redirect()->back();
    }

    public function hapusperusahaan($id) {
        perusahaan::find($id)->delete();

        return redirect()->back();
    }
}
