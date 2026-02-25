<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\ActivityLog;

class DashboardController extends Controller
{
    public function index()
    {
        return view('admin.dashboard');
    }

    // 🔥 Tambahan Activity Log untuk Admin
    public function activity()
    {
        $logs = ActivityLog::latest()->paginate(15);

        return view('admin.activity', compact('logs'));
    }
}