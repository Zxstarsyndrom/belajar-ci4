<?php

namespace App\Controllers;

class Galeri extends BaseController
{
    public function index(): string
    {
        $items = [
            [
                'judul' => 'Senja di Pantai',
                'url_gambar' => 'https://picsum.photos/seed/pantai/900/600',
                'deskripsi' => 'Pemandangan matahari terbenam di pantai yang tenang dengan warna oranye lembut, deburan ombak, dan siluet perahu nelayan.',
                'kategori' => 'alam',
            ],
            [
                'judul' => 'Hutan Rimba',
                'url_gambar' => 'https://picsum.photos/seed/hutan/900/600',
                'deskripsi' => 'Di dalam hutan rimba yang lebat, udara sejuk dan cahaya temaram dari celah dedaunan menciptakan suasana misterius.',
                'kategori' => 'alam',
            ],
            [
                'judul' => 'Kota di Malam Hari',
                'url_gambar' => 'https://picsum.photos/seed/kota/900/600',
                'deskripsi' => 'Gemerlap lampu kota yang memantul di jalan basah, menjadikan malam kota terasa hidup dan penuh energi.',
                'kategori' => 'kota',
            ],
            [
                'judul' => 'Arsitektur Modern',
                'url_gambar' => 'https://picsum.photos/seed/arsitektur/900/600',
                'deskripsi' => 'Bangunan modern dengan garis tegas dan elemen kaca yang memantulkan langit biru, menunjukkan estetika kontemporer.',
                'kategori' => 'arsitektur',
            ],
            [
                'judul' => 'Jalan Setapak di Desa',
                'url_gambar' => 'https://picsum.photos/seed/desa/900/600',
                'deskripsi' => 'Jalan setapak di desa yang dikelilingi sawah hijau dan pepohonan, membawa ketenangan jauh dari hiruk pikuk kota.',
                'kategori' => 'alam',
            ],
            [
                'judul' => 'Kafe Minimalis',
                'url_gambar' => 'https://picsum.photos/seed/kafe/900/600',
                'deskripsi' => 'Interior kafe minimalis dengan dekorasi hangat dan pencahayaan lembut, cocok untuk berkumpul atau bekerja.',
                'kategori' => 'interior',
            ],
        ];

        $kategoriTerpilih = $this->request->getGet('kategori');
        $filteredItems = $items;

        if (!empty($kategoriTerpilih)) {
            $selected = strtolower(trim($kategoriTerpilih));
            $filteredItems = array_filter($items, function ($item) use ($selected) {
                return strtolower($item['kategori']) === $selected;
            });
        }

        $categories = array_unique(array_map(fn($item) => $item['kategori'], $items));
        sort($categories);

        $data = [
            'title' => 'Galeri',
            'items' => $filteredItems,
            'kategoriTerpilih' => $kategoriTerpilih,
            'categories' => $categories,
        ];

        return view('galeri/index', $data);
    }
}
