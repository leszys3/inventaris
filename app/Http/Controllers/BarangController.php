<?php

namespace App\Http\Controllers;

use App\Models\Barang;
use App\Models\ActivityLog;
use Illuminate\Http\Request;

class BarangController extends Controller
{
    /*
    |--------------------------------------------------------------------------
    | PUBLIC AREA
    |--------------------------------------------------------------------------
    */

    public function publicIndex()
    {
        $barang = Barang::latest()->get();
        return view('public.barang.index', compact('barang'));
    }


    /*
    |--------------------------------------------------------------------------
    | ADMIN AREA
    |--------------------------------------------------------------------------
    */

    public function index()
    {
        $barang = Barang::latest()->get();
        return view('admin.barang.index', compact('barang'));
    }


    public function create()
    {
        return view('admin.barang.create');
    }


    public function store(Request $request)
    {
        $request->validate([
            'nama' => 'required',
            'kode' => 'required|unique:barangs',
            'kategori' => 'required',
            'pemilik' => 'required',
            'jabatan' => 'required',
            'status' => 'required'
        ]);

        $barang = Barang::create($request->all());

        // LOG ACTIVITY
        ActivityLog::create([
            'user_id' => auth()->id(),
            'activity' => 'Menambahkan barang: '.$barang->nama
        ]);

        return redirect()->route('admin.barang')
            ->with('success','Barang berhasil ditambahkan');
    }


    public function edit(Barang $barang)
    {
        return view('admin.barang.edit', compact('barang'));
    }


    public function update(Request $request, Barang $barang)
    {
        $barang->update($request->all());

        ActivityLog::create([
            'user_id' => auth()->id(),
            'activity' => 'Mengupdate barang: '.$barang->nama
        ]);

        return redirect()->route('admin.barang')
            ->with('success','Barang berhasil diupdate');
    }


    public function destroy(Barang $barang)
    {
        $nama = $barang->nama;
        $barang->delete();

        ActivityLog::create([
            'user_id' => auth()->id(),
            'activity' => 'Menghapus barang: '.$nama
        ]);

        return back()->with('success','Barang berhasil dihapus');
    }
}
