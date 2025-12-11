<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Recipe extends Model
{
    use HasFactory;

    protected $fillable = [
        'nama_masakan',
        'kategori',
        'bahan_bahan',
        'cara_membuat',
        'foto',
    ];
}