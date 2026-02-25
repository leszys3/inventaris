<?php

namespace App\Http\Controllers;

use App\Models\Item;
use App\Models\ItemRequest;

class DashboardController extends Controller
{
    public function index()
    {
        $totalBarang = Item::count();
        $totalPermohonan = ItemRequest::count();
        $pending = ItemRequest::where('status','pending')->count();

        return view('admin.dashboard', compact(
            'totalBarang',
            'totalPermohonan',
            'pending'
        ));
    }
}
