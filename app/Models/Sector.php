<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Sector extends Model
{
    protected $fillable = [
        'nama_sector',
        'keterangan',
    ];

    public function users()
    {
        return $this->hasMany(User::class);
    }

    public function tamu()
    {
        return $this->hasMany(Tamu::class);
    }

    public function agenda()
    {
        return $this->hasMany(Agenda::class);
    }
}