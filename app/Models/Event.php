<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Event extends Model
{
    use HasFactory;

    // 1. Membuka gembok mass assignment untuk kolom-kolom ini
    protected $fillable = [
        'category_id',
        'title',
        'description',
        'date',
        'location',
        'price',
        'stock',
        'poster_path',
    ];

    // 2. Relasi ke tabel Category (Wajib untuk menampilkan nama kategori di homepage/detail)
    public function category()
    {
        return $this->belongsTo(Category::class);
    }
}