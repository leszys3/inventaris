<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Item;
use App\Models\ItemRequest;

class RequestController extends Controller
{
    public function create()
    {
        $items = Item::where('is_deleted', false)->get();
        return view('user.permohonan', compact('items'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'nama' => 'required',
            'nrp' => 'required',
            'jabatan' => 'required',
            'no_telp' => 'required',
            'email' => 'required|email',
            'item_id' => 'required',
            'jumlah' => 'required|numeric|min:1',
            'lama_pinjam' => 'required',
            'alasan' => 'required'
        ]);

        $item = Item::find($request->item_id);

        if(!$item || $item->stock < $request->jumlah){
            return back()->with('success','Stok tidak mencukupi!');
        }

        ItemRequest::create([
            'nama' => $request->nama,
            'nrp' => $request->nrp,
            'jabatan' => $request->jabatan,
            'no_telp' => $request->no_telp,
            'email' => $request->email,
            'item_id' => $request->item_id,
            'jumlah' => $request->jumlah,
            'alasan' => $request->alasan,
            'lama_pinjam' => $request->lama_pinjam,
            'status' => 'pending'
        ]);

        return back()->with('success','Permohonan berhasil dikirim dan menunggu persetujuan.');
    }

    public function cekStatus(Request $request)
    {
        $data = ItemRequest::where('nrp',$request->nrp)->get();
        return view('user.cek_status', compact('data'));
    }
}
