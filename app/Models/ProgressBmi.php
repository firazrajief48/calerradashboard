<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class ProgressBmi extends Model
{
 use HasFactory;

    protected $fillable = [
        'user_id',
        'usia',
        'berat_badan',
        'tinggi_badan',
        'jenis_kelamin',
        'tujuan_diet',
        'tingkat_aktivitas',
        'bmi',
        'kategori'
    ];

    protected $casts = [
        'bmi' => 'decimal:2'
    ];

    // Relasi ke User
    public function user()
    {
        return $this->belongsTo(User::class);
    }

    // Scope untuk data user tertentu
    public function scopeForUser($query, $userId)
    {
        return $query->where('user_id', $userId);
    }

    // Scope untuk rentang tanggal
    public function scopeDateRange($query, $startDate, $endDate)
    {
        return $query->whereBetween('created_at', [$startDate, $endDate]);
    }
}