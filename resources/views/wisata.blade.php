@extends('layouts.app')

@section('content')
<div class="bg-gray-50 min-h-screen py-10">
    <div class="max-w-7xl mx-auto px-6 lg:px-12 space-y-10">

        <!-- 🔵 Header -->
        <div class="bg-gradient-to-r from-[#004A99] to-[#00ADEF] p-6 rounded-2xl shadow-lg text-white flex flex-col gap-2 md:flex-row md:items-center md:justify-between">
            <div class="flex items-center space-x-3">
                <i class="fa-solid fa-umbrella-beach text-3xl"></i>
                <div>
                    <h2 class="text-2xl font-bold">Daftar Objek Wisata di Kabupaten Brebes</h2>
                    <p class="text-white/80 text-sm">Temukan tempat wisata terbaik untuk berlibur bersama keluarga.</p>
                </div>
            </div>

            <!-- 🔢 Jumlah Wisata -->
            <div id="total-wisata" class="bg-white/20 backdrop-blur-sm px-5 py-2 rounded-xl flex items-center space-x-2 shadow-md border border-white/30">
                <i class="fa-solid fa-map-location-dot text-white text-lg"></i>
                <span class="text-white font-semibold text-lg">Total: <span id="total-count" class="text-yellow-300">0 Tempat</span></span>
            </div>
        </div>

        <!-- 🔍 Fitur Pencarian -->
        <div class="bg-white p-6 rounded-xl shadow-md border border-gray-100 flex items-center gap-3">
            <i class="fa-solid fa-magnifying-glass text-gray-400 text-lg"></i>
            <input 
                id="searchInput"
                type="text" 
                placeholder="Ketik untuk mencari nama wisata atau lokasi..."
                class="w-full bg-transparent focus:outline-none text-gray-700 placeholder-gray-400">
        </div>

        <!-- 🏖️ Grid Wisata -->
        <div id="wisataContainer" class="grid sm:grid-cols-2 md:grid-cols-3 lg:grid-cols-4 gap-6"></div>

        <!-- 🔸 Pagination -->
        <div class="flex flex-col md:flex-row justify-between items-center mt-8 text-gray-600 text-sm">
            <div id="paginationInfo"></div>
            <div class="mt-4 md:mt-0 flex gap-2" id="paginationButtons"></div>
        </div>

    </div>
</div>

<script>
    // ====== DATA STATIS ======
    const wisataList = [
        { 
            id: 1,
            nama: "Pantai Randusanga Indah", 
            alamat: "Brebes, Jawa Tengah", 
            harga: 10000,
            rating: "⭐ 4.5",
            deskripsi: "Pantai dengan suasana santai dan pemandangan laut yang menakjubkan.",
            fasilitas: ["Parkir", "Toilet", "Warung Makan", "Gazebo"],
            gambar: "{{ asset('images/wisata1.jpg') }}"
        },
        { 
            id: 2,
            nama: "Agrowisata Kaligua", 
            alamat: "Paguyangan, Brebes", 
            harga: 15000,
            rating: "⭐ 4.7",
            deskripsi: "Perkebunan teh yang asri dan udara sejuk di dataran tinggi.",
            fasilitas: ["Parkir", "Toilet", "Pemandu Wisata", "Kafe"],
            gambar: "{{ asset('images/wisata2.jpg') }}"
        },
        { 
            id: 3,
            nama: "Curug Putri", 
            alamat: "Bumiayu, Brebes", 
            harga: 8000,
            rating: "⭐ 4.3",
            deskripsi: "Air terjun alami di tengah hutan dengan suasana yang damai.",
            fasilitas: ["Parkir", "Toilet", "Tempat Istirahat", "Warung"],
            gambar: "{{ asset('images/wisata3.jpg') }}"
        },
        { 
            id: 4,
            nama: "Waduk Penjalin", 
            alamat: "Paguyangan, Brebes", 
            harga: 7000,
            rating: "⭐ 4.2",
            deskripsi: "Tempat wisata air dengan panorama waduk dan spot foto menarik.",
            fasilitas: ["Parkir", "Warung", "Penyewaan Perahu"],
            gambar: "{{ asset('images/wisata4.jpg') }}"
        },
        { 
            id: 5,
            nama: "Bukit Baper", 
            alamat: "Sirampog, Brebes", 
            harga: 12000,
            rating: "⭐ 4.6",
            deskripsi: "Wisata alam dengan pemandangan perbukitan dan udara segar.",
            fasilitas: ["Parkir", "Spot Foto", "Warung Kopi"],
            gambar: "{{ asset('images/wisata5.jpg') }}"
        },
    ];

    const perPage = 10;
    let currentPage = 1;
    let filteredWisata = wisataList;

    const wisataContainer = document.getElementById("wisataContainer");
    const paginationButtons = document.getElementById("paginationButtons");
    const paginationInfo = document.getElementById("paginationInfo");
    const totalCount = document.getElementById("total-count");
    const searchInput = document.getElementById("searchInput");

    // 🏖️ Render semua wisata
    function renderWisata() {
        const start = (currentPage - 1) * perPage;
        const end = start + perPage;
        const currentWisata = filteredWisata.slice(start, end);

        wisataContainer.innerHTML = "";

        if (currentWisata.length === 0) {
            wisataContainer.innerHTML = `
                <div class="col-span-full text-center py-10 text-gray-500">
                    <i class="fa-solid fa-circle-exclamation text-3xl mb-2 text-gray-400"></i>
                    <p>Tidak ada wisata yang cocok dengan pencarian Anda.</p>
                </div>
            `;
        }

        currentWisata.forEach((wisata) => {
            const card = document.createElement("div");
            card.className = "bg-white rounded-xl shadow-md hover:shadow-xl transition transform hover:scale-105 overflow-hidden border border-gray-100";
            card.innerHTML = `
                <img src="${wisata.gambar}" alt="${wisata.nama}" class="w-full h-40 object-cover">
                <div class="p-5">
                    <h3 class="text-lg font-semibold text-gray-800 flex items-center gap-2">
                        <i class="fa-solid fa-tree text-[#00ADEF]"></i> ${wisata.nama}
                    </h3>
                    <p class="text-gray-500 text-sm mt-1">${wisata.alamat}</p>
                    <div class="flex justify-between items-center mt-4">
                        <span class="text-[#00ADEF] font-bold">Rp ${wisata.harga.toLocaleString('id-ID')}</span>
                        <a href="/wisata/${wisata.id}" 
                           class="text-sm text-orange-500 font-semibold hover:underline">
                           <i class="fa-solid fa-circle-info"></i> Detail
                        </a>
                    </div>
                </div>
            `;
            wisataContainer.appendChild(card);
        });

        totalCount.innerText = `${filteredWisata.length} Tempat`;

        const showingStart = start + 1;
        const showingEnd = Math.min(end, filteredWisata.length);
        paginationInfo.innerText = `Menampilkan ${showingStart}–${showingEnd} dari ${filteredWisata.length} data`;

        renderPaginationButtons();
    }

    // 🔢 Pagination Buttons
    function renderPaginationButtons() {
        const totalPages = Math.ceil(filteredWisata.length / perPage);
        paginationButtons.innerHTML = "";

        for (let i = 1; i <= totalPages; i++) {
            const btn = document.createElement("button");
            btn.innerText = i;
            btn.className = `px-3 py-1 rounded-lg font-semibold ${i === currentPage ? 'bg-[#00ADEF] text-white' : 'bg-gray-200 hover:bg-gray-300'}`;
            btn.addEventListener("click", () => {
                currentPage = i;
                renderWisata();
            });
            paginationButtons.appendChild(btn);
        }
    }

    // 🔍 Debounce Search
    function debounce(func, delay) {
        let timeout;
        return (...args) => {
            clearTimeout(timeout);
            timeout = setTimeout(() => func(...args), delay);
        };
    }

    // 🔍 Live Search otomatis
    const liveSearch = debounce(() => {
        const keyword = searchInput.value.toLowerCase();
        filteredWisata = wisataList.filter(w => 
            w.nama.toLowerCase().includes(keyword) || 
            w.alamat.toLowerCase().includes(keyword)
        );
        currentPage = 1;
        renderWisata();
    }, 300);

    searchInput.addEventListener("input", liveSearch);

    // 🔄 Render pertama kali
    renderWisata();
</script>
@endsection
