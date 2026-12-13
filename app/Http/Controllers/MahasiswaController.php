<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class MahasiswaController extends Controller
{
    public function index()
    {
        return view('form');
    }

    public function store(Request $request)
    {
        $request->validate([
            'nama' => 'required|string|max:100',
            'nim'  => 'required|string|max:30',
        ]);

        session([
            'nama' => $request->nama,
            'nim'  => $request->nim,
        ]);

        return redirect('/tampil');
    }

    public function tampil()
    {
        return view('hasil', [
            'nama' => session('nama'),
            'nim'  => session('nim'),
        ]);
    }
}