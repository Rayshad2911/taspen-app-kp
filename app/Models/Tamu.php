<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Tamu extends Model
{
    protected $table = 'tamu';

    protected $fillable = [
        'nomor_urut',
        'nama_tamu',
        'instansi',
        'jabatan',
        'alamat',
        'no_hp',
        'keperluan',
        'sector_id',
        'user_id',
        'waktu_masuk',
        'waktu_keluar',
        'status',
        'foto',
        'jumlah_tamu',
    ];

    protected $casts = [
        'waktu_masuk'  => 'datetime',
        'waktu_keluar' => 'datetime',
    ];

    public function sector()
    {
        return $this->belongsTo(Sector::class);
    }

    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function agenda()
    {
        return $this->hasMany(Agenda::class);
    }

    public function dokumens()
    {
        return $this->hasMany(Dokumen::class);
    }

    public function statusLabel(): string
    {
        return match ($this->status) {
            'menunggu'       => 'Menunggu',
            'sedang_bertemu' => 'Sedang Bertemu',
            'selesai'        => 'Selesai',
            default          => $this->status,
        };
    }

    public function statusClass(): string
    {
        return match ($this->status) {
            'menunggu'       => 'badge-warning',
            'sedang_bertemu' => 'badge-info',
            'selesai'        => 'badge-success',
            default          => 'badge-secondary',
        };
    }
}