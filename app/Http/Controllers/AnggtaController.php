<?php

namespace App\Http\Controllers;

use App\Models\Anggta;
use Illuminate\Http\Request;

class AnggtaController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index(Request $request)
    {
        $query = Anggta::latest();

        if ($request->filled('search')) {
            $search = $request->input('search');
            $query->where('nama', 'like', "%{$search}%")
                ->orWhere('email', 'like', "%{$search}%")
                ->orWhere('nomor_anggota', 'like', "%{$search}%");
        }
        $anggota = $query->paginate(10);
        return view('anggota.index', compact('anggota'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        return view('anggtas.create');
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $validatedData = $request->validate([
            'nomor_anggota' => 'required|string|max:50|unique:anggtas,nomor_anggota',
            'nama' => 'required|string|max:255',
            'email' => 'required|email|unique:anggtas,email',
            'telepon' => 'required|string|max:20',
            'alamat' => 'nullable|string|max:255',
            'tanggal_daftar' => 'nullable|date',
            'status' => 'nullable|string|max:50',
        ]);

        Anggta::create($validatedData);

        return redirect()->route('anggtas.index')->with('success', 'Anggota berhasil ditambahkan.');
    }

    /**
     * Display the specified resource.
     */
    public function show(Anggta $anggta)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Anggta $anggta)
    {
        return view('anggtas.edit', compact('anggta'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, Anggta $anggta)
    {
        $validatedData = $request->validate([
            'nomor_anggota' => 'required|string|max:50|unique:anggtas,nomor_anggota,' . $anggta->id,
            'nama' => 'required|string|max:255',
            'email' => 'required|email|unique:anggtas,email,' . $anggta->id,
            'telepon' => 'required|string|max:20',
            'alamat' => 'nullable|string|max:255',
            'tanggal_daftar' => 'nullable|date',
            'status' => 'nullable|string|max:50',
        ]);

        $anggta->update($validatedData);

        return redirect()->route('anggtas.index')->with('success', 'Anggota berhasil diperbarui.');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Anggta $anggta)
    {
        $anggta->delete();

        return redirect()->route('anggtas.index')->with('success', 'Anggota berhasil dihapus.');
    }
}
