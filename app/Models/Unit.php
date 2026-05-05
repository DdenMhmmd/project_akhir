<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Unit extends Model
{
    protected $table = 'units';

    protected $fillable = [
        'kode',
        'nama',
        'jenis',
        'status',
        'kapasitas',
        'lokasi',
        'petugas',
        'kontak'
    ];

    protected $casts = [
        'kapasitas' => 'integer',
        'created_at' => 'datetime',
        'updated_at' => 'datetime'
    ];


    // In app/Models/Unit.php
    public function ratings()
    {
        return $this->hasMany(Rating::class);
    }
    public function scopeSearch($query, $search)
    {
        if (!empty($search)) {
            return $query->where(function ($q) use ($search) {
                $q->where('nama', 'like', "%{$search}%")
                    ->orWhere('kode', 'like', "%{$search}%")
                    ->orWhere('lokasi', 'like', "%{$search}%")
                    ->orWhere('petugas', 'like', "%{$search}%");
            });
        }
        return $query;
    }

    public function scopeByJenis($query, $jenis)
    {
        if (!empty($jenis)) {
            return $query->where('jenis', $jenis);
        }
        return $query;
    }

    public function scopeByStatus($query, $status)
    {
        if (!empty($status)) {
            return $query->where('status', $status);
        }
        return $query;
    }
}
