<?php

namespace App\Http\Controllers;

use App\Models\Permohonan;
use Illuminate\Http\Request;

class PermohonanController extends Controller
{
    public function index()
    {
        $permohonan = Permohonan::latest()->get();
        return view('super_admin.permohonan.index', compact('permohonan'));
    }

    public function create()
    {
        return view('permohonan.create');
    }

    public function store(Request $request)
    {
        Permohonan::create($request->all());

        return redirect()->back()->with('success','Permohonan berhasil dikirim');
    }

    public function cekForm()
    {
        return view('permohonan.cek');
    }

    public function cekStatus(Request $request)
    {
        $data = Permohonan::where('kode', $request->kode)->first();

        return view('permohonan.hasil', compact('data'));
    }
}
