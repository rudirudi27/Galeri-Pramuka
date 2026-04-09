<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Posts extends Model
{
    // Hubungan ke tabel Kategori (Many-to-One)
    public function kategori(): BelongsTo
    {
        // Sesuaikan 'kategori_id' dengan nama kolom foreign key di tabel posts Anda
        return $this->belongsTo(Kategori::class, 'kategori_id');
    }

    // Hubungan ke tabel User/Penulis (Many-to-One)
    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class, 'user_id');
    }

    // Hubungan ke tabel Galery (One-to-Many)
    public function galeries(): HasMany
    {
        return $this->hasMany(Galery::class, 'post_id');
    }
}