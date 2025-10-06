@extends('layouts.app')

@section('content')
<div class="bg-[#F1F8FF] min-h-screen py-10">
    <div class="max-w-6xl mx-auto px-6">

        <!-- Header -->
        <div class="bg-gradient-to-r from-[#0077C0] to-[#00ADEF] text-white rounded-2xl p-6 shadow-lg flex justify-between items-center mb-8">
            <div>
                <h1 class="text-3xl font-bold mb-1">{{ $wisata['nama'] }}</h1>
                <p class="text-white/90"><i class="fa-solid fa-location-dot mr-2"></i>{{ $wisata['lokasi'] }}</p>
            </div>
            <a href="{{ route('wisata') }}" class="bg-white text-[#0077C0] font-semibold px-5 py-2 rounded-lg shadow hover:bg-gray-100">
                <i class="fa-solid fa-arrow-left mr-1"></i> Kembali
            </a>
        </div>

        <div class="grid md:grid-cols-3 gap-6">
            <!-- Kiri -->
            <div class="md:col-span-2 flex flex-col gap-6">

                <!-- Deskripsi -->
                <div class="bg-white rounded-xl shadow p-5 border border-gray-100">
                    <h2 class="text-lg font-semibold text-[#004A99] mb-3"><i class="fa-solid fa-info-circle mr-2 text-[#00ADEF]"></i>Deskripsi</h2>
                    <p class="text-gray-700 leading-relaxed">{{ $wisata['deskripsi'] }}</p>
                </div>

                <!-- Galeri -->
                <div class="bg-white rounded-xl shadow p-5 border border-gray-100">
                    <h2 class="text-lg font-semibold text-[#004A99] mb-4"><i class="fa-solid fa-images mr-2 text-[#00ADEF]"></i>Galeri</h2>
                    <div class="grid grid-cols-2 md:grid-cols-3 gap-3">
                        @for ($i = 0; $i < 6; $i++)
                            <img src="{{ asset($wisata['gambar']) }}" class="rounded-lg object-cover h-32 w-full" alt="Foto wisata">
                        @endfor
                    </div>
                </div>

                <!-- Harga / Tiket Masuk -->
                <div class="bg-white rounded-xl shadow p-5 border border-gray-100">
                    <h2 class="text-lg font-semibold text-[#004A99] mb-3"><i class="fa-solid fa-ticket mr-2 text-[#00ADEF]"></i>Harga Tiket Masuk</h2>
                    <p class="text-2xl font-bold text-[#00ADEF]">Rp {{ number_format($wisata['tiket'], 0, ',', '.') }}/orang</p>
                    <p class="text-yellow-500 mt-1 font-semibold">{{ $wisata['rating'] }}</p>
                </div>

                <!-- Fasilitas -->
                <div class="bg-white rounded-xl shadow p-5 border border-gray-100">
                    <h2 class="text-lg font-semibold text-[#004A99] mb-4"><i class="fa-solid fa-couch mr-2 text-[#00ADEF]"></i>Fasilitas</h2>
                    <div class="flex flex-wrap gap-2">
                        @foreach ($wisata['fasilitas'] as $fasilitas)
                            <span class="bg-[#00ADEF]/10 text-[#004A99] px-3 py-1 rounded-full text-sm font-medium">{{ $fasilitas }}</span>
                        @endforeach
                    </div>
                </div>

                <!-- Ulasan -->
                <div class="bg-white rounded-xl shadow p-5 border border-gray-100">
                    <h2 class="text-lg font-semibold text-[#004A99] mb-3"><i class="fa-solid fa-star mr-2 text-[#FFD700]"></i>Penilaian & Ulasan</h2>
                    <p class="text-gray-500 italic mb-4">Belum ada ulasan untuk objek wisata ini.</p>
                    <button class="px-5 py-2 bg-[#00ADEF] text-white rounded-lg shadow hover:bg-[#0093d3]">
                        <i class="fa-solid fa-pen-to-square mr-1"></i> Tulis Ulasan
                    </button>
                </div>

            </div>

            <!-- Kanan -->
            <div class="flex flex-col gap-6">
                <!-- Lokasi -->
                <div class="bg-white rounded-xl shadow p-5 border border-gray-100">
                    <h2 class="text-lg font-semibold text-[#004A99] mb-3"><i class="fa-solid fa-map-location-dot mr-2 text-[#00ADEF]"></i>Lokasi</h2>
                    <div class="rounded-lg overflow-hidden mb-3">
                        <iframe 
                            src="https://www.google.com/maps?q={{ urlencode($wisata['lokasi']) }}&output=embed"
                            class="w-full h-48 border-none"
                            allowfullscreen=""
                            loading="lazy">
                        </iframe>
                    </div>
                    <p class="text-gray-600 text-sm">{{ $wisata['lokasi'] }}</p>
                </div>

                <!-- Kontak -->
                <div class="bg-white rounded-xl shadow p-5 border border-gray-100">
                    <h2 class="text-lg font-semibold text-[#004A99] mb-3"><i class="fa-solid fa-phone mr-2 text-[#00ADEF]"></i>Kontak</h2>
                    <ul class="text-gray-600 text-sm space-y-1">
                        <li><i class="fa-solid fa-phone text-[#00ADEF] mr-2"></i> (0283) 765432</li>
                        <li><i class="fa-solid fa-envelope text-[#00ADEF] mr-2"></i> info@{{ Str::slug($wisata['nama']) }}.com</li>
                        <li><i class="fa-solid fa-globe text-[#00ADEF] mr-2"></i> www.{{ Str::slug($wisata['nama']) }}.com</li>
                    </ul>
                    <div class="flex gap-3 mt-3 text-[#00ADEF] text-lg">
                        <i class="fa-brands fa-facebook cursor-pointer hover:text-[#0077C0]"></i>
                        <i class="fa-brands fa-instagram cursor-pointer hover:text-[#0077C0]"></i>
                        <i class="fa-brands fa-x-twitter cursor-pointer hover:text-[#0077C0]"></i>
                    </div>
                </div>
            </div>
        </div>

    </div>
</div>
@endsection
