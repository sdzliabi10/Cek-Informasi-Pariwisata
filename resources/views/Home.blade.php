@extends('layouts.app')

@section('content')
<div class="bg-gray-50 min-h-screen py-10">
    <div class="max-w-7xl mx-auto px-6 lg:px-12">

        <!-- Hero Section -->
        <div class="grid md:grid-cols-2 gap-10 items-center">
            <!-- Left: Welcome -->
            <div class="space-y-6">
                <h2 class="text-4xl font-extrabold text-[#004A99] leading-snug">
                    Selamat Datang di <br>
                    <span class="text-[#00ADEF]">Cek Informasi Pariwisata</span>
                </h2>
                <p class="text-gray-600 text-lg">
                    Sistem Informasi Untuk Pengecekan Pariwisata Di Kabupaten Brebes.
                </p>
                <div class="flex space-x-4">
                    <!-- Tombol Lihat Indikator -->
                    <a href="#indikator" class="flex items-center gap-2 px-6 py-3 bg-[#00ADEF] text-white font-semibold rounded-lg shadow-lg hover:bg-[#008bb3] transition transform hover:scale-105">
                        <i class="fa-solid fa-chart-column"></i>
                        Lihat Indikator
                    </a>

                    <!-- Tombol Jelajahi Berita -->
                    <a href="#berita" class="flex items-center gap-2 px-6 py-3 bg-orange-500 text-white font-semibold rounded-lg shadow-lg hover:bg-orange-600 transition transform hover:scale-105">
                        <i class="fa-solid fa-newspaper"></i>
                        Jelajahi Berita
                    </a>
                </div>
            </div>

            <!-- Right: Illustration / Logo -->
            <div class="flex justify-center">
                <img src="{{ asset('images/logo-bps.png') }}" alt="Logo" class="w-60 h-60 object-contain rounded-full shadow-lg">
            </div>
        </div>

        <!-- Statistik Section -->
        <div id="indikator" class="mt-16">
            <div class="bg-white shadow-lg rounded-2xl p-8 border-t-4 border-orange-500">
                <h3 class="text-2xl font-bold text-orange-600 mb-8 text-center">Kabupaten Brebes</h3>
                <div class="grid grid-cols-2 md:grid-cols-4 gap-6 text-center">

                    <!-- Tingkat Hunian -->
                    <div class="p-6 bg-orange-50 rounded-xl shadow-sm hover:shadow-lg transition transform hover:scale-105">
                        <p class="text-3xl font-extrabold text-orange-600">26,26%</p>
                        <p class="text-sm text-gray-600">Tingkat Hunian</p>
                        <span class="block text-xs text-orange-500 mt-1">Juni 2025</span>
                    </div>

                    <!-- Lama Menginap -->
                    <div class="p-6 bg-orange-50 rounded-xl shadow-sm hover:shadow-lg transition transform hover:scale-105">
                        <p class="text-3xl font-extrabold text-orange-600">1,19</p>
                        <p class="text-sm italic text-gray-600">Malam</p>
                        <span class="block text-xs text-orange-500 mt-1">Juni 2025</span>
                    </div>

                    <!-- Wisata Asal -->
                    <div class="p-6 bg-orange-50 rounded-xl shadow-sm hover:shadow-lg transition transform hover:scale-105">
                        <p class="text-3xl font-extrabold text-orange-600">363.033</p>
                        <p class="text-sm text-gray-600">Wisata Asal</p>
                        <span class="block text-xs text-orange-500 mt-1">Juni 2025</span>
                    </div>

                    <!-- Wisata Tujuan -->
                    <div class="p-6 bg-orange-50 rounded-xl shadow-sm hover:shadow-lg transition transform hover:scale-105">
                        <p class="text-3xl font-extrabold text-orange-600">450.754</p>
                        <p class="text-sm text-gray-600">Wisata Tujuan</p>
                        <span class="block text-xs text-orange-500 mt-1">Juni 2025</span>
                    </div>

                </div>
            </div>
        </div>

                <!-- Panggil indikator -->
                @include('partials.indikator')
                @include('partials.berita')

    </div>
</div>
@endsection
