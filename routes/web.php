<?php

use App\Http\Controllers\ProfileController;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\KategoriController;
use App\Http\Controllers\BukuController;
use App\Http\Controllers\AnggtaController;
use App\Models\Buku;
use App\Models\Kategori;
use App\Models\Anggta;

Route::get('/', function () {
    $stats = [
        'buku' => 0,
        'kategori' => 0,
        'anggota' => 0,
    ];
    $bukus = collect();
    $kategoris = collect();

    try {
        $stats = [
            'buku' => Buku::count(),
            'kategori' => Kategori::count(),
            'anggota' => Anggta::count(),
        ];
        $bukus = Buku::with('kategori')->latest()->take(6)->get();
        $kategoris = Kategori::withCount('bukus')->take(8)->get();
    } catch (\Throwable $e) {
        // Fallback when database is not yet migrated or unreachable
    }

    return view('welcome', compact('stats', 'bukus', 'kategoris'));
});

route::middleware(['auth', 'verified'])->group(function () {
    Route::get('/dashboard', function () {
        $stats = [
            'buku' => 0,
            'kategori' => 0,
            'anggota' => 0,
        ];
        $recentBukus = collect();

        try {
            $stats = [
                'buku' => Buku::count(),
                'kategori' => Kategori::count(),
                'anggota' => Anggta::count(),
            ];
            $recentBukus = Buku::with('kategori')->latest()->take(4)->get();
        } catch (\Throwable $e) {
            // Fallback when database is unreachable
        }

        return view('dashboard', compact('stats', 'recentBukus'));
    })->name('dashboard');


    route::resource('kategori', KategoriController::class);
    route::resource('buku', BukuController::class);
    route::resource('anggota', AnggtaController::class);
});

Route::middleware('auth')->group(function () {
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
});

require __DIR__ . '/auth.php';
