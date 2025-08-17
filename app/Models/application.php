<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class application extends Model
{
    use HasFactory;

    protected $fillable = [
        'ad_soyad',
        'email',
        'telefon',
        'program',
        'notlar',
        'durum',
    ];
}

