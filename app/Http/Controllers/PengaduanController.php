<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Pengaduan;
use Illuminate\Support\Facades\Auth;

class PengaduanController extends Controller
{
    // ✅ LIST PENGADUAN USER
    public function index()
    {
        $pengaduans = Pengaduan::where('user_id', Auth::id())
                        ->latest()
                        ->get();

        return view('pengaduan.index', compact('pengaduans'));
    }

    // tampil form
    public function create()
    {
        return view('pengaduan.create');
    }

    // simpan pengaduan
    public function store(Request $request)
    {
        $request->validate([
            'judul' => 'required',
            'deskripsi' => 'required',
            'lokasi' => 'required',
            'foto' => 'image|mimes:jpg,png,jpeg|max:2048'
        ]);

        $fotoPath = null;

        if ($request->hasFile('foto')) {
            $fotoPath = $request->file('foto')->store('pengaduan', 'public');
        }

        Pengaduan::create([
            'user_id' => Auth::id(),
            'judul' => $request->judul,
            'deskripsi' => $request->deskripsi,
            'lokasi' => $request->lokasi,
            'foto' => $fotoPath,
            'status' => 'menunggu'
        ]);

        return redirect()->back()->with('success', 'Pengaduan berhasil dikirim!');
    }
}
