<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class WisataController extends Controller
{
    public function index()
    {
        $wisata = [
            [
                'id' => 1,
                'nama' => 'Pantai Randusanga Indah',
                'alamat' => 'Brebes, Jawa Tengah',
                'harga' => 10000,
                'rating' => '⭐ 4.5',
                'deskripsi' => 'Pantai indah dengan suasana santai dan spot foto cantik, cocok untuk keluarga.',
                'fasilitas' => ['Parkir', 'Toilet', 'Warung Makan', 'Gazebo'],
                'gambar' => asset('images/wisata1.jpg')
            ],
            [
                'id' => 2,
                'nama' => 'Agrowisata Kaligua',
                'alamat' => 'Paguyangan, Brebes',
                'harga' => 15000,
                'rating' => '⭐ 4.7',
                'deskripsi' => 'Perkebunan teh dengan udara sejuk, panorama hijau, dan fasilitas lengkap.',
                'fasilitas' => ['Parkir', 'Toilet', 'Pemandu Wisata', 'Kafe'],
                'gambar' => asset('images/wisata2.jpg')
            ],
            [
                'id' => 3,
                'nama' => 'Curug Putri',
                'alamat' => 'Bumiayu, Brebes',
                'harga' => 8000,
                'rating' => '⭐ 4.3',
                'deskripsi' => 'Air terjun alami di tengah hutan dengan air jernih dan udara segar.',
                'fasilitas' => ['Parkir', 'Toilet', 'Tempat Istirahat', 'Warung'],
                'gambar' => asset('images/wisata3.jpg')
            ],
        ];

        return view('wisata', compact('wisata'));
    }

    public function show($id)
    {
        $data = [
            1 => [
                'nama' => 'Pantai Randusanga Indah',
                'alamat' => 'Brebes, Jawa Tengah',
                'harga' => 10000,
                'rating' => '⭐ 4.5',
                'deskripsi' => 'Pantai indah dengan pasir lembut dan angin laut yang sejuk.',
                'fasilitas' => ['Parkir', 'Toilet', 'Warung Makan', 'Gazebo'],
                'gambar' => asset('images/wisata1.jpg')
            ],
            2 => [
                'nama' => 'Agrowisata Kaligua',
                'alamat' => 'Paguyangan, Brebes',
                'harga' => 15000,
                'rating' => '⭐ 4.7',
                'deskripsi' => 'Kebun teh luas dengan panorama menakjubkan dan udara segar.',
                'fasilitas' => ['Parkir', 'Toilet', 'Pemandu Wisata', 'Kafe'],
                'gambar' => asset('images/wisata2.jpg')
            ],
            3 => [
                'nama' => 'Curug Putri',
                'alamat' => 'Bumiayu, Brebes',
                'harga' => 8000,
                'rating' => '⭐ 4.3',
                'deskripsi' => 'Air terjun alami di tengah hutan dengan suasana tenang.',
                'fasilitas' => ['Parkir', 'Toilet', 'Tempat Istirahat', 'Warung'],
                'gambar' => asset('images/wisata3.jpg')
            ],
        ];

        if (!isset($data[$id])) abort(404);
        return view('wisata.wisata-detail', ['wisata' => $data[$id]]);
    }
}
