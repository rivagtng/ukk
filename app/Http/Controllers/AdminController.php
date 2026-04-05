<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Pengaduan;

class AdminController extends Controller
{
    public function dashboard()
    {
        $total = Pengaduan::count();
        $pending = Pengaduan::where('status','pending')->count();
        $proses = Pengaduan::where('status','proses')->count();
        $selesai = Pengaduan::where('status','selesai')->count();

        return view('admin.dashboard', compact(
            'total',
            'pending',
            'proses',
            'selesai'
        ));
    }
}
