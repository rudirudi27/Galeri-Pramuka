<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class Galery extends Model
{
    use HasFactory;

    protected $fillable = ['status', 'post_id']; // Tambahkan post_id jika perlu

    /**
     * Relasi ke Model Post
     */
    public function post()
    { 
        // Laravel perlu tahu Post itu ada di mana, 
        // jadi kita panggil lengkap dengan Namespacenya
        return $this->belongsTo(\App\Models\Post::class);
    }

    /**
     * Relasi ke Model Foto
     */
    public function fotos()
    {
        return $this->hasMany(\App\Models\Foto::class);
    }
}