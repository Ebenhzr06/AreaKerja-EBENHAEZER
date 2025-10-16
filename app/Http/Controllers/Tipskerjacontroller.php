<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\tipskerja;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Storage;

class Tipskerjacontroller extends Controller
{
    public function index(Request $request)
    {

        $query = tipskerja::query();

        if ($request->has('search')) {
            $search = $request->get('search');
            $query->where('judul', 'like', "%{$search}%")
                //   ->orWhereHas('skill',function($q) use ($search)
                ->orWhereHas('user', function ($q) use ($search) {
                    $q->where('name', 'like', "%{$search}%");
                });
            // {$q->where('pendidikan','like',"%{$search}%");
            // });
        }


        $tipskerja = $query->get();
        $totaltipskerja  =  tipskerja::count();

        return view('admin.content.TipsKerja.index', compact('tipskerja', 'totaltipskerja'));


        // $query = tipskerja::with('user');

        // if ($request->has('sort_by'))
        // {
        //     switch ($request->get('sort_by'))
        //     {
        //         case 'tanggal':
        //             $query->orderBy('created_at','desc');
        //             break;
        //         case 'judul':
        //             $query->orderBy('judul','asc');
        //             break;
        //         case 'penulis':
        //             $query->join('users','tipskerjas.user_id', '=', 'users.id')
        //                     ->orderBy('users.name','asc')
        //                     ->select('tipskerjas`.*');
        //                     break;
        //         default:
        //         $query->orderBy('created_at','desc');
        //         break;
        //     }
        // }
        // else
        // {
        //     $query->orderBy('created_at','desc');
        // }

        // if ($request->has('search'))
        // {
        //     $search = $request->get('search');
        //     $query->where('judul','like',"%{$search}%")
        //           ->orWhereHas('user',function($q) use ($search)
        //             {$q->where('name','like',"%{$search}%");
        //             });
        // }



        // $tipskerja = $query->get();
        // $totaltipskerja  =  tipskerja::count();

        // return view('admin.content.TipsKerja.index', compact('tipskerja', 'totaltipskerja'));
    }

    public function tambah()
    {
        $tipskerja = null;
        return view('admin.content.TipsKerja.tambah', ['tipskerja' => null]);
    }

    public function simpan(Request $request)
    {
        $path = null;
        if ($request->hasFile('image')) {
            $path = $request->file('image')->store('uploads', 'public');
        }

        tipskerja::create([
            'judul'   => $request->judul,
            'user_id' => Auth::id(),
            'image'   => $path,
            'isi'     => $request->isi,
            'deskripsi'     => $request->deskripsi,
        ]);

        return redirect()->route('tipskerja')->with('success', 'Data berhasil disimpan!');
    }

    public function edit($id)
    {
        $tipskerja = tipskerja::findOrFail($id);
        return view('admin.content.TipsKerja.tambah', compact('tipskerja'));
    }

    public function update($id, Request $request)
    {
        $tipskerja = tipskerja::findOrFail($id);

        $path = $tipskerja->image;
        if ($request->hasFile('image')) {
            // hapus file lama kalau ada
            if ($tipskerja->image && Storage::disk('public')->exists($tipskerja->image)) {
                Storage::disk('public')->delete($tipskerja->image);
            }

            // upload baru
            $path = $request->file('image')->store('uploads', 'public');
        }

        $tipskerja->update([
            'judul'   => $request->judul,
            'user_id' => Auth::id(),
            'image'   => $path,
            'isi'     => $request->isi,
            'deskripsi'     => $request->deskripsi,
        ]);

        return redirect()->route('tipskerja')->with('success', 'Data berhasil diupdate!');
    }

    public function hapus(Request $request)
    {
        if ($request->has('ids') && is_array($request->ids)) {
            tipskerja::destroy($request->ids);
            return redirect()->route('tipskerja')->with('success', 'Data berhasil dihapus!');
        }

        return redirect()->route('tipskerja')->with('error', 'Tidak ada data yang dipilih.');
    }
}
