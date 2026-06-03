<?php

namespace App\Models;

use Illuminate\Foundation\Auth\User as Authenticatable;

class User extends Authenticatable
{
    protected $fillable = [
        'nama',
        'email',
        'password',
        'role',
        'sector_id',
    ];

    protected $hidden = [
        'password',
    ];

    protected $casts = [
        'password' => 'hashed',
    ];

    public function sector()
    {
        return $this->belongsTo(Sector::class);
    }

    public function tamu()
    {
        return $this->hasMany(Tamu::class);
    }

    public function agenda()
    {
        return $this->hasMany(Agenda::class);
    }

    public function approvalLogs()
    {
        return $this->hasMany(ApprovalLog::class);
    }

    public function isAdmin()
    {
        return $this->role === 'admin';
    }

    public function isSectorHead()
    {
        return $this->role === 'sector_head';
    }

    public function isBranchManager()
    {
        return $this->role === 'branch_manager';
    }
}