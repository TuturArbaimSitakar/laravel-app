<?php

namespace App\Http\Controllers;

use App\Models\mahasiswa;
use Illuminate\Http\Request;

class mahasiswaController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $rows = mahasiswa::all();
        return view('mahasiswa.index', compact('rows'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        return view('mahasiswa.create');
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        mahasiswa::create([
            'mahasiswa_nim' => $request->mahasiswa_nim,
            'mahasiswa_nama' => $request->mahasiswa_nama,
            'mahasiswa_alamat' => $request->mahasiswa_alamat,
        ]);
        return redirect('/mahasiswa');
    }

    /**
     * Display the specified resource.
     */
    public function show(string $id)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(string $id)
    {
        $row = mahasiswa::findOrFail($id);
        return view('mahasiswa.edit', compact('row'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, string $id)
    {
        $row = mahasiswa::findOrFail($id);
        $row->update([
            'mahasiswa_nim' => $request->mahasiswa_nim,
            'mahasiswa_nama' => $request->mahasiswa_nama,
            'mahasiswa_alamat' => $request->mahasiswa_alamat,
        ]);
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        $row = mahasiswa::findOrFail($id);
        $row->delete();

        return redirect('mahasiswa');
    }
}
