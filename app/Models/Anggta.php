<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class Anggta extends Model
{
    use HasFactory;
    protected $fillable = [
        'nomor_anggota',
        'nama',
        'email',
        'telepon',
        'alamat',
        'tanggal_daftar',
        'status',
    ];
    protected function cast(): array
    {
        return [
            'tanggal_daftar' => 'date',
        ];
    }
    public function peminjamans()
    {
        return $this->hasMany(Peminjaman::class);
    }  
}
