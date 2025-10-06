<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class HotelController extends Controller
{
    // Data statis sementara (belum dari database)
    private $hotels = [
        [
            "id" => 1,
            "nama" => "Hotel Bahari",
            "alamat" => "Jl. Pantai Sigempol No.12, Brebes",
            "harga" => 350000,
            "rating" => "⭐ 4.3",
            "deskripsi" => "Hotel dengan pemandangan laut dan suasana yang tenang, cocok untuk liburan keluarga.",
            "fasilitas" => ["Wi-Fi", "AC", "Kolam Renang", "Restoran"],
            "gambar" => "images/hotel-default.jpg"
        ],
        [
            "id" => 2,
            "nama" => "Hotel Angkasa",
            "alamat" => "Jl. MT Haryono No.45, Brebes",
            "harga" => 420000,
            "rating" => "⭐ 4.6",
            "deskripsi" => "Hotel modern dengan fasilitas lengkap dan lokasi strategis di pusat kota Brebes.",
            "fasilitas" => ["Wi-Fi", "Gym", "Sarapan Gratis", "TV Kabel"],
            "gambar" => "images/hotel-default.jpg"
        ],
        [
            "id" => 3,
            "nama" => "Hotel Damai",
            "alamat" => "Jl. Pangeran Diponegoro No.77, Brebes",
            "harga" => 280000,
            "rating" => "⭐ 4.1",
            "deskripsi" => "Akomodasi nyaman dengan harga terjangkau, cocok untuk perjalanan bisnis maupun liburan.",
            "fasilitas" => ["Wi-Fi", "AC", "Parkir Luas", "Layanan Kamar"],
            "gambar" => "images/hotel-default.jpg"
        ],
    ];

    public function index()
    {
        $hotels = $this->hotels;
        return view('hotel', compact('hotels'));
    }

    public function show($id)
    {
        $hotel = collect($this->hotels)->firstWhere('id', $id);

        if (!$hotel) {
            abort(404);
        }

        return view('hotel.hotel-detail', compact('hotel'));
    }
}
