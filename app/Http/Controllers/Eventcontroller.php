<?php

namespace App\Http\Controllers;

use App\models\event;
use Illuminate\Http\Request;

class Eventcontroller extends Controller
{
    public function index(Request $request)
    {
    //    $event = event::all();

    //     return view('admin.content.Event.index', compact('event'));




        $query = event::query();

        if ($request->has('search'))
        {
            $search = $request->get('search');
            $query->where('judul','like',"%{$search}%");

        }
        $event = $query->get();

        return view('admin.content.Event.index',compact('event'));
    }



    public function tambah()
    {
        $event = null;
        return view('admin.content.Event.tambah', compact('event'));
    }

    public function simpan(Request $request)
    {
        event::create([

            'judul'       => $request->judul,
            'image'       => $request->file('image')->store('uploads', 'public'),
            'status' => $request->status
                ? (is_array($request->status) ? json_encode($request->status) : $request->status)
                : 'tutup',

            'pendaftaran' => $request->pendaftaran,
            'quota'       => $request->quota,
            'mulai'       => $request->mulai,
            'selesai'     => $request->selesai,
            'tanggal'     => $request->tanggal,
            'isi'         => $request->isi,
            'lokasi'      => $request->lokasi,
            'daftar_kegiatan'       => $request->daftar_kegiatan,

        ]);

        return redirect()->route('event')->with('success', 'Data berhasil disimpan!');
    }



    public function detail($id)
    {
        $event = event::findOrFail($id);

        return view('admin.content.Event.detail', compact('event'));
    }

    public function edit($id)
    {

        $event = event::findOrFail($id);



        return view('admin.content.Event.tambah', compact('event'));
    }

    public function update(Request $request, $id)
    {

        $event = event::findOrFail($id);
        $event->update([
            'judul'       => $request->judul,
            'image' => $request->hasFile('image')
                ? $request->file('image')->store('uploads', 'public')
                : $event->image,
            // 'status'      => is_array($request->status) ? json_encode($request->status) : $request->status,
            'pendaftaran' => $request->pendaftaran,
            'quota'       => $request->quota,
            'mulai'       => $request->mulai,
            'selesai'     => $request->selesai,
            'tanggal'     => $request->tanggal,
            'isi'         => $request->isi,
            'lokasi'      => $request->lokasi,
            'daftar_kegiatan' => $request->daftar_kegiatan,


        ]);

        return redirect()->route('event')->with('success', 'Data berhasil diupdate!');
    }

    public function hapus($id)
    {
        event::find($id)->delete();
        return redirect()->route('event')->with('success', 'Data berhasil dihapus!');
    }
    // public function hapus($id)
    // {
    //     event::find($id)->delete();

    //     return redirect()->back();
    // }



    public function toggleStatus($id)
    {
        $event = Event::findOrFail($id);
        $event->status = $event->status === 'buka' ? 'tutup' : 'buka';
        $event->save();

        return redirect()->back(); // kembali ke halaman detail
    }
}
