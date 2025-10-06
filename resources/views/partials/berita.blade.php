<div id="berita" class="mt-20 space-y-10">
    <!-- Header -->
    <div class="flex items-center justify-between bg-gradient-to-r from-[#004A99] to-[#00ADEF] p-6 rounded-2xl shadow-lg text-white">
        <div class="flex items-center gap-3">
            <i class="fa-solid fa-newspaper text-3xl"></i>
            <h2 class="text-2xl font-bold">Berita Resmi Statistik Pariwisata</h2>
        </div>
        <a href="#" class="flex items-center gap-2 text-white font-medium hover:underline">
            Selengkapnya <i class="fa-solid fa-arrow-right"></i>
        </a>
    </div>

    <!-- Filter lebih rapi -->
    <div class="bg-white p-5 rounded-xl shadow-md flex flex-col md:flex-row md:items-center md:justify-between gap-4">
        <div class="flex gap-4 w-full md:w-auto">
            <select class="flex-1 md:w-48 rounded-lg border-gray-300 shadow-sm focus:ring-[#00ADEF] focus:border-[#00ADEF]">
                <option>Pilih Periode</option>
                <option>April</option>
                <option>Mei</option>
                <option>Juni</option>
            </select>
            <select class="flex-1 md:w-48 rounded-lg border-gray-300 shadow-sm focus:ring-[#00ADEF] focus:border-[#00ADEF]">
                <option>Pilih Tahun</option>
                <option>2024</option>
                <option>2025</option>
            </select>
        </div>
        <button class="px-6 py-2 bg-[#00ADEF] text-white rounded-lg shadow-md font-semibold hover:bg-[#008bb3] transition">
            <i class="fa-solid fa-magnifying-glass"></i> Tampilkan
        </button>
    </div>

    <!-- Grid Cards -->
    <div class="grid sm:grid-cols-2 lg:grid-cols-3 gap-8">
        <!-- Card -->
        <div class="bg-white rounded-xl shadow-md hover:shadow-lg transition transform hover:-translate-y-1">
            <div class="p-6 flex flex-col h-full">
                <div class="mb-4">
                    <h3 class="font-bold text-lg text-[#004A99]">Kabupaten Brebes</h3>
                    <p class="text-sm text-gray-500">Periode: Juni 2025</p>
                </div>
                <p class="text-gray-600 text-sm flex-1 leading-relaxed">
                    Tingkat Penghunian Kamar Hotel (TPK) tercatat <span class="font-semibold text-[#00ADEF]">26,26%</span>. 
                    Rata-rata lama menginap <span class="font-semibold">1,19 malam</span> dengan 
                    <span class="font-semibold">450.754 kunjungan wisatawan</span>.
                </p>
                <button class="mt-5 w-full flex items-center justify-center gap-2 py-2 bg-orange-500 text-white rounded-lg font-semibold hover:bg-orange-600 transition">
                    <i class="fa-solid fa-download"></i> Unduh Laporan
                </button>
            </div>
        </div>

        <!-- Card -->
        <div class="bg-white rounded-xl shadow-md hover:shadow-lg transition transform hover:-translate-y-1">
            <div class="p-6 flex flex-col h-full">
                <div class="mb-4">
                    <h3 class="font-bold text-lg text-[#004A99]">Kabupaten Brebes</h3>
                    <p class="text-sm text-gray-500">Periode: Mei 2025</p>
                </div>
                <p class="text-gray-600 text-sm flex-1 leading-relaxed">
                    TPK sebesar <span class="font-semibold text-[#00ADEF]">21,74%</span>. 
                    Wisatawan Nusantara tercatat <span class="font-semibold">363.033 kunjungan</span>.
                </p>
                <button class="mt-5 w-full flex items-center justify-center gap-2 py-2 bg-orange-500 text-white rounded-lg font-semibold hover:bg-orange-600 transition">
                    <i class="fa-solid fa-download"></i> Unduh Laporan
                </button>
            </div>
        </div>

        <!-- Card -->
        <div class="bg-white rounded-xl shadow-md hover:shadow-lg transition transform hover:-translate-y-1">
            <div class="p-6 flex flex-col h-full">
                <div class="mb-4">
                    <h3 class="font-bold text-lg text-[#004A99]">Kabupaten Brebes</h3>
                    <p class="text-sm text-gray-500">Periode: April 2025</p>
                </div>
                <p class="text-gray-600 text-sm flex-1 leading-relaxed">
                    TPK mencapai <span class="font-semibold text-[#00ADEF]">29,26%</span>. 
                    Rata-rata lama menginap <span class="font-semibold">1,25 malam</span>.
                </p>
                <button class="mt-5 w-full flex items-center justify-center gap-2 py-2 bg-orange-500 text-white rounded-lg font-semibold hover:bg-orange-600 transition">
                    <i class="fa-solid fa-download"></i> Unduh Laporan
                </button>
            </div>
        </div>
    </div>
</div>

