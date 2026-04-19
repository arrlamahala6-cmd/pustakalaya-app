<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Book extends Model
{
    use HasFactory;

    protected $fillable = [
        'judul',
        'penulis',
        'penerbit',
        'tahun',
        'stok',
        'cover',
        'file_pdf',
    ];

    // URL cover — fallback ke placeholder jika kosong
    public function getCoverUrlAttribute(): string
    {
        return $this->cover
            ? asset('storage/' . $this->cover)
            : asset('images/no-cover.png');
    }

    // URL PDF
    public function getFilePdfUrlAttribute(): ?string
    {
        return $this->file_pdf
            ? asset('storage/' . $this->file_pdf)
            : null;
    }

    public function transactions()
    {
        return $this->hasMany(Transaction::class);
    }
}