<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Agenda extends Model
{
    protected $table = 'agenda';

    protected $fillable = [
        'judul',
        'deskripsi',
        'jenis_agenda',
        'sector_id',
        'user_id',
        'tamu_id',
        'tanggal_mulai',
        'tanggal_selesai',
        'lokasi',
        'status_approval',
        'approved_by',
    ];

    protected $casts = [
        'tanggal_mulai'   => 'datetime',
        'tanggal_selesai' => 'datetime',
    ];

    public function sector()
    {
        return $this->belongsTo(Sector::class);
    }

    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function tamu()
    {
        return $this->belongsTo(Tamu::class);
    }

    public function approvedBy()
    {
        return $this->belongsTo(User::class, 'approved_by');
    }

    public function approvalLogs()
    {
        return $this->hasMany(ApprovalLog::class)->latest();
    }

    public function dokumens()
    {
        return $this->hasMany(Dokumen::class);
    }

    public function scopeMenunggu($query)
    {
        return $query->where('status_approval', 'menunggu');
    }

    public function scopeDisetujui($query)
    {
        return $query->where('status_approval', 'disetujui');
    }
}