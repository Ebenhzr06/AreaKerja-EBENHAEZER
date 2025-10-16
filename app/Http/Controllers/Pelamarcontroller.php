<?php

namespace App\Http\Controllers;

use App\Models\calonkandidat;
use App\Models\kandidat;
use Illuminate\Http\Request;
use App\Models\nonkandidat;

class Pelamarcontroller extends Controller
{


    public function kandidat(Request $request)
    {

        $query = kandidat::query();

        if ($request->has('search'))
        {
            $search = $request->get('search');
            $query->where('username','like',"%{$search}%")
                //   ->orWhereHas('skill',function($q) use ($search)
                  ->orWhere('skill','like', "%{$search}%")
                  ->orWhere('pendidikan','like', "%{$search}%");
                    // {$q->where('pendidikan','like',"%{$search}%");
                    // });
        }

        $kandidat = $query->get();

        return view('admin.content.Kadidat.kandidat',compact('kandidat'));
    }


    public function calonkandidat(Request $request)
    {

         $query = calonkandidat::query();

        if ($request->has('search'))
        {
            $search = $request->get('search');
            $query->where('username','like',"%{$search}%")
                //   ->orWhereHas('skill',function($q) use ($search)
                  ->orWhere('skill','like', "%{$search}%")
                  ->orWhere('pendidikan','like', "%{$search}%");
                    // {$q->where('pendidikan','like',"%{$search}%");
                    // });
        }

        $calon = $query->get();

        return view('admin.content.Kadidat.calonkandidat',compact('calon'));
    }



    public function nonkandidat(Request $request)
    {
         $query = nonkandidat::query();

        if ($request->has('search'))
        {
            $search = $request->get('search');
            $query->where('username','like',"%{$search}%")
                //   ->orWhereHas('skill',function($q) use ($search)
                  ->orWhere('skill','like', "%{$search}%")
                  ->orWhere('pendidikan','like', "%{$search}%");
                    // {$q->where('pendidikan','like',"%{$search}%");
                    // });
        }
        $non = $query->get();

        return view('admin.content.Kadidat.nonkandidat',compact('non'));
    }


    public function kandidatdetail($id) {
        $kandidat = kandidat::findOrFail($id);

        return view('admin.content.Kadidat.detail',[
            'tipe' => 'Kandidat',
            'data' => $kandidat
        ] );
    }

    public function calonkandidatdetail($id) {
        $calon = calonkandidat::findOrFail($id);

        return view('admin.content.Kadidat.detailcalon',compact('calon'));
    }

    public function nonkandidatdetail($id) {
       $non = nonkandidat::findOrFail($id);

        return view('admin.content.Kadidat.detail',[
            'tipe' => 'Non Kandidat',
            'data' => $non
        ] );
    }



    public function hapuskandidat($id) {
        kandidat::find($id)->delete();

        return redirect()->back();
    }

    public function hapuscalonkandidat($id) {
        calonkandidat::find($id)->delete();

        return redirect()->back();
    }

    public function hapusnonkandidat($id) {
        nonkandidat::find($id)->delete();

        return redirect()->back();
    }
}
