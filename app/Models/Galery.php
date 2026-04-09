<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Galery extends Model
{
    // Gunakan hasOne jika satu galeri hanya milik satu post
public function post(): BelongsTo
{
    // Pastikan 'post_id' ada di tabel 'galeries'
    return $this->belongsTo(Posts::class, 'post_id');
}

    // Hubungan ke tabel Foto
    public function fotos(): HasMany
    {
        return $this->hasMany(Foto::class, 'galery_id');
    }
}