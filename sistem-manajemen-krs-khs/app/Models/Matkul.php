<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use App\Models\Krs;
use App\Models\User;

class Matkul extends Model
{
    protected $fillable = [
        'kode_mk',
        'nama_mk',
        'sks',
        'semester',
        'dosen_id'
    ];

    public function dosen()
    {
        return $this->belongsTo(User::class, 'dosen_id');
    }

    // krs yang ambil matkul 
        public function krs()
    {
        return $this->hasMany(Krs::class, 'matkul_id');
    }
   
}