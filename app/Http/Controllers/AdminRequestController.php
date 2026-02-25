<?php

namespace App\Http\Controllers;

use App\Models\ItemRequest;
use App\Models\Item;

class AdminRequestController extends Controller
{
    public function index()
    {
        $data = ItemRequest::with('item')->get();
        return view('admin.permohonan.index', compact('data'));
    }

    public function approve($id)
    {
        $req = ItemRequest::find($id);

        if($req->status != 'pending'){
            return back();
        }

        $item = Item::find($req->item_id);

        if($item->stock >= $req->jumlah){

            $item->stock -= $req->jumlah;
            $item->save();

            $req->status = 'approved';
            $req->save();
        }

        return back();
    }

    public function reject($id)
    {
        $req = ItemRequest::find($id);

        if($req->status == 'pending'){
            $req->status = 'rejected';
            $req->save();
        }

        return back();
    }
}
