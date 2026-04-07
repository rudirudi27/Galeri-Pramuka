<?php

namespace App\Http\Controllers;

use App\Models\Posts;
use App\Models\Galery;

class HomeController extends Controller
{
    public function beranda()
    {
        // Ambil post yang published, beserta relasi kategori, user, dan foto (via galeries) 
        // Diurutkan dari yang terbaru, maksimal 6 post

        $posts = Posts::where('status', 'published')
            ->with(['kategori', 'user', 'galeries.fotos'])
            ->latest()
            ->take(6)
            ->get();

        // Ambil semua galeri yang punya foto, beserta relasi post dan fotos
        // Digunakan untuk slider/carousel di halaman utama

        $galeries = Galery::whereHas('fotos')
            ->with(['fotos', 'post.user', 'post.kategori'])
            ->where('status', true)
            ->latest()
            ->take(5)
            ->get();

        // Peta Sekolah: ambil galeri yang post-nya "Peta Sekolah"

        $petaSekolah = Galery::whereHas('post.kategori', function ($query) 
        {
            $query->where('judul', 'Peta Sekolah'); })
                  ->with('fotos', 'post')
                  ->latest()
                  ->first();

        return view('beranda', compact('posts', 'galeries', 'petaSekolah'));
    }

    public function show(Posts $post)
    {
        // Pastikan post published
        if ($post->status !== 'published') {
            abort(404);
        }

        // Load relasi yang dibutuhkan 
        $post->load(['kategori', 'user', 'galeries.fotos']);

        // Ambill semua foto dari semua galeri post ini
        $allPhotos = collect();
        foreach ($post->galeries as $galery) {
            $allPhotos = $allPhotos->merge($galery->fotos);
        }

        // Ambil foto pertama untuk hero image
        $heroImage = $allPhotos->first()?->file;

        // Ambil post terkait dari kategori yang sama, kecuali Peta Sekolah
        $relatedPosts = Posts::where('status', 'published')
        ->where('id', '!=', $post->id)
        ->whereHas('kategori', function ($query) {
            $query->where('judul', '!=', 'Peta Sekolah');
        })
        ->when($post->kategori_id, function ($query) use ($post) {
             $query->where('kategori_id', $post->kategori_id);
        })
        ->with(['kategori', 'user', 'galeries.fotos'])
        ->latest()
        ->take(4)
        ->get();

        return view('post-detail', compact('post', 'allPhotos', 'heroImage', 'relatedPosts')); 
    }
}