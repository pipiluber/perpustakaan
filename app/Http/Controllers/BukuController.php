<?php

namespace App\Http\Controllers;

use App\Models\Buku;
use Illuminate\Http\Request;
use App\Models\Kategori;

class BukuController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index(Request $request)
    {
        $search = trim((string) $request->query('q', ''));

        $bukus = Buku::with('kategori')
            ->when($search !== '', function ($query) use ($search) {
                $query->where(function ($q) use ($search) {
                    $q->where('judul', 'like', '%' . $search . '%')
                        ->orWhere('kode_buku', 'like', '%' . $search . '%')
                        ->orWhere('penulis', 'like', '%' . $search . '%')
                        ->orWhereHas('kategori', function ($katQuery) use ($search) {
                            $katQuery->where('nama_kategori', 'like', '%' . $search . '%');
                        });
                });
            })
            ->latest()
            ->paginate(10)
            ->withQueryString();

        return view('buku.index', compact('bukus', 'search'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        $kategoris = Kategori::all();
        return view('buku.create', compact('kategoris'));
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
    // dd($request->all());  
    $validated = $request->validate([
            'kategori_id' => 'required|exists:kategoris,id',
            'kode_buku' => 'required|string|max:50|unique:bukus,kode_buku',
            'judul' => 'required|string|max:255',
            'penerbit' => 'required|string|max:255',
            'penulis' => 'required|string|max:255',
            'tahun_terbit' => 'required|numeric|digits:4',
            'stok' => 'required|numeric|min:0',
        ]);
        Buku::create($validated);
        
        return redirect()->route('buku.index')
            ->with('success', 'Buku created successfully.');
    }
    /**
     * Display the specified resource.
     */


    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Buku $buku)
    {

        $kategoris = Kategori::all();
        return view('buku.edit', compact('buku', 'kategoris'));
    }
    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, Buku $buku)
    {
        $validated = $request->validate([
            'kategori_id' => 'required|exists:kategoris,id',
            'kode_buku' => 'required|string|max:50|unique:bukus,kode_buku,' . $buku->id,
            'judul' => 'required|string|max:255',
            'penerbit' => 'required|string|max:255',
            'tahun_terbit' => 'required|numeric|digits:4',
            'stok' => 'required|numeric|min:0',
        ]);
        $buku->update($validated);

        return redirect()->route('buku.index')
            ->with('success', 'Buku updated successfully.');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Buku $buku)
    {
        $buku->delete();

        return redirect()->route('buku.index')
            ->with('success', 'Buku deleted successfully.');
    }
}
