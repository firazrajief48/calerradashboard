<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class NutrisiData extends Model
{
    protected $table = 'nutrisi_data';

    protected $fillable = [
        'usia',
        'berat_badan',
        'tinggi_badan',
        'jenis_kelamin',
        'tujuan_diet',
        'tingkat_aktivitas',
    ];
}

