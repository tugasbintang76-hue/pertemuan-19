<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Anggota extends Model
{
    protected $fillable = [
        'kode_anggota',
        'nama',
        'email',
        'status',
    ];
}