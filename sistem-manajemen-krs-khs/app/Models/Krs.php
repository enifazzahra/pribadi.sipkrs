<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use App\Models\User; // 🔥 WAJIB INI

class Krs extends Model
{
    protected $fillable = ['user_id','matkul_id', 'nilai'];

    public function matkul()
    {
        return $this->belongsTo(\App\Models\Matkul::class);
    }

    public function mahasiswa()
    {
        return $this->belongsTo(User::class, 'user_id');
    }
}