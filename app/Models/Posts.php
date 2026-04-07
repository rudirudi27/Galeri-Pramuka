<?php

namespace App\Models; // WAJIB: Harus pakai 's' di belakang Model

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class Posts extends Model // WAJIB: Namanya 'Post', bukan 'Posts'
{
    use HasFactory;

    protected $table = 'posts'; // Pastikan nama tabel di DB kamu 'posts'

    protected $fillable = [
        'title', 'content', 'status', 'kategori_id', 'user_id'
    ];

    public function galeries()
    {
        return $this->hasMany(Galery::class);
    }
}