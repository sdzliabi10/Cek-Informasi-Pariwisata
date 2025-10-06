<div id="indikator" class="space-y-10">

    <!-- Header -->
    <div class="bg-gradient-to-r from-[#004A99] to-[#00ADEF] p-6 rounded-2xl shadow-lg text-white mt-5">
        <div class="flex items-center space-x-3">
            <i class="fa-solid fa-chart-column text-3xl"></i>
            <h2 class="text-2xl font-bold">Indikator Pariwisata</h2>
        </div>
        <p class="text-white/80 mt-1">Pantau perkembangan pariwisata di daerah Anda dengan data interaktif.</p>
    </div>

    <!-- Filter -->
    <div class="bg-white p-6 rounded-xl shadow-md border border-gray-100">
        <div class="grid md:grid-cols-4 gap-4">
            <select class="w-full rounded-lg border-gray-300 shadow-sm focus:ring-[#00ADEF] focus:border-[#00ADEF]">
                <option>Pilih Wilayah</option>
                <option>Kabupaten Tegal</option>
                <option>Kabupaten Brebes</option>
            </select>
            <select class="w-full rounded-lg border-gray-300 shadow-sm focus:ring-[#00ADEF] focus:border-[#00ADEF]">
                <option>Pilih Periode</option>
                <option>April</option>
                <option>Mei</option>
                <option>Juni</option>
            </select>
            <select class="w-full rounded-lg border-gray-300 shadow-sm focus:ring-[#00ADEF] focus:border-[#00ADEF]">
                <option>Pilih Tahun</option>
                <option>2024</option>
                <option>2025</option>
            </select>
            <button class="w-full bg-[#00ADEF] text-white py-2 rounded-lg shadow-md font-semibold hover:bg-[#008bb3] transition">
                <i class="fa-solid fa-magnifying-glass"></i> Tampilkan
            </button>
        </div>

        <!-- Checkbox indikator -->
        <div class="flex flex-wrap gap-4 mt-4">
            <label class="flex items-center space-x-2">
                <input type="checkbox" checked class="text-[#00ADEF] focus:ring-[#00ADEF]">
                <span>TPK</span>
            </label>
            <label class="flex items-center space-x-2">
                <input type="checkbox" checked class="text-[#00ADEF] focus:ring-[#00ADEF]">
                <span>RLM</span>
            </label>
            <label class="flex items-center space-x-2">
                <input type="checkbox" checked class="text-[#00ADEF] focus:ring-[#00ADEF]">
                <span>Wisnus Asal</span>
            </label>
            <label class="flex items-center space-x-2">
                <input type="checkbox" checked class="text-[#00ADEF] focus:ring-[#00ADEF]">
                <span>Wisnus Tujuan</span>
            </label>
        </div>
    </div>

    <!-- Content: Card + Chart -->
    <div class="grid md:grid-cols-2 gap-6">
        <!-- Keterangan Indikator -->
        <div class="bg-white rounded-xl shadow-md p-6 border border-gray-100">
            <div class="flex items-start space-x-3">
                <div class="bg-[#00ADEF]/10 p-3 rounded-full">
                    <i class="fa-solid fa-hotel text-[#00ADEF] text-2xl"></i>
                </div>
                <div>
                    <h3 class="font-bold text-lg text-gray-800">Tingkat Penghunian Kamar Hotel (TPK)</h3>
                    <p class="text-gray-600 mt-1 text-sm">
                        Jumlah kamar yang telah disewakan/dihuni dibandingkan dengan jumlah kamar yang tersedia di hotel.
                    </p>
                    <p class="text-xs text-gray-400 mt-2"><i class="fa-solid fa-database"></i> Sumber: Survei TPK BPS, diolah</p>
                </div>
            </div>
        </div>

        <!-- Grafik -->
        <div class="bg-white rounded-xl shadow-md p-6 border border-gray-100">
            <canvas id="chartTPK"></canvas>
        </div>
    </div>
</div>
