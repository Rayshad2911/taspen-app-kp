<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Dokumen extends Model
{
    protected $fillable = [
        'tamu_id',
        'agenda_id',
        'user_id',
        'jenis_dokumen',
        'nomor_surat',
        'judul_dokumen',
        'file_path',
        'keterangan',
    ];

    public function tamu()
    {
        return $this->belongsTo(Tamu::class);
    }

    public function agenda()
    {
        return $this->belongsTo(Agenda::class);
    }

    public function user()
    {
        return $this->belongsTo(User::class);
    }
}
