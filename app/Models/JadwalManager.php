<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class JadwalManager extends Model
{
    use HasFactory;

    protected $fillable = [
        'judul',
        'deskripsi',
        'waktu_mulai',
        'waktu_selesai',
        'lokasi',
        'status',
        'created_by'
    ];

    protected $casts = [
        'waktu_mulai' => 'datetime',
        'waktu_selesai' => 'datetime',
    ];

    public function creator()
    {
        return $this->belongsTo(User::class, 'created_by');
    }

    public function getStatusColorAttribute()
    {
        return match($this->status) {
            'akan_datang' => 'badge-info',
            'selesai' => 'badge-success',
            'dibatalkan' => 'badge-danger',
            default => 'badge-secondary',
        };
    }
    
    public function getStatusLabelAttribute()
    {
        return match($this->status) {
            'akan_datang' => 'Akan Datang',
            'selesai' => 'Selesai',
            'dibatalkan' => 'Dibatalkan',
            default => 'Tidak Diketahui',
        };
    }
}
