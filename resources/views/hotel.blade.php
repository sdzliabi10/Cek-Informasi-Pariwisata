@extends('layouts.app')

@section('content')
<div class="bg-gray-50 min-h-screen py-10">
    <div class="max-w-7xl mx-auto px-6 lg:px-12 space-y-10">

        <!-- 🔵 Header -->
        <div class="bg-gradient-to-r from-[#004A99] to-[#00ADEF] p-6 rounded-2xl shadow-lg text-white flex flex-col gap-2 md:flex-row md:items-center md:justify-between">
            <div class="flex items-center space-x-3">
                <i class="fa-solid fa-hotel text-3xl"></i>
                <div>
                    <h2 class="text-2xl font-bold">Daftar Hotel di Kabupaten Brebes</h2>
                    <p class="text-white/80 text-sm">Temukan informasi hotel terbaik di Kabupaten Brebes dengan mudah.</p>
                </div>
            </div>
            
            <!-- 🔢 Jumlah Hotel -->
            <div id="total-hotel" class="bg-white/20 backdrop-blur-sm px-5 py-2 rounded-xl flex items-center space-x-2 shadow-md border border-white/30">
                <i class="fa-solid fa-building text-white text-lg"></i>
                <span class="text-white font-semibold text-lg">Total: <span id="total-count" class="text-yellow-300">0 Hotel</span></span>
            </div>
        </div>

        <!-- 🔍 Fitur Pencarian -->
        <div class="bg-white p-6 rounded-xl shadow-md border border-gray-100 flex items-center gap-3">
            <i class="fa-solid fa-magnifying-glass text-gray-400 text-lg"></i>
            <input 
                id="searchInput"
                type="text" 
                placeholder="Ketik untuk mencari nama hotel atau lokasi..."
                class="w-full bg-transparent focus:outline-none text-gray-700 placeholder-gray-400">
        </div>

        <!-- 🏨 Grid Hotel -->
        <div id="hotelContainer" class="grid sm:grid-cols-2 md:grid-cols-3 lg:grid-cols-4 gap-6"></div>

        <!-- 🔸 Pagination -->
        <div class="flex flex-col md:flex-row justify-between items-center mt-8 text-gray-600 text-sm">
            <div id="paginationInfo"></div>
            <div class="mt-4 md:mt-0 flex gap-2" id="paginationButtons"></div>
        </div>

    </div>
</div>

<script>
    // ====== DATA STATIS ======
    const hotels = [
        { 
            id: 1,
            nama: "Hotel Bahari", 
            alamat: "Jl. Pantai Sigempol No.12, Brebes", 
            harga: 350000,
            rating: "⭐ 4.3",
            deskripsi: "Hotel dengan pemandangan laut dan suasana yang tenang, cocok untuk liburan keluarga.",
            fasilitas: ["Wi-Fi", "AC", "Kolam Renang", "Restoran"],
            gambar: "{{ asset('images/hotel-default.jpg') }}"
        },
        { 
            id: 2,
            nama: "Hotel Angkasa", 
            alamat: "Jl. MT Haryono No.45, Brebes", 
            harga: 420000,
            rating: "⭐ 4.6",
            deskripsi: "Hotel modern dengan fasilitas lengkap dan lokasi strategis di pusat kota Brebes.",
            fasilitas: ["Wi-Fi", "Gym", "Sarapan Gratis", "TV Kabel"],
            gambar: "{{ asset('images/hotel-default.jpg') }}"
        },
        { 
            id: 3,
            nama: "Hotel Damai", 
            alamat: "Jl. Pangeran Diponegoro No.77, Brebes", 
            harga: 280000,
            rating: "⭐ 4.1",
            deskripsi: "Akomodasi nyaman dengan harga terjangkau, cocok untuk perjalanan bisnis maupun liburan.",
            fasilitas: ["Wi-Fi", "AC", "Parkir Luas", "Layanan Kamar"],
            gambar: "{{ asset('images/hotel-default.jpg') }}"
        },
        { 
            id: 4,
            nama: "Hotel Grand Brebes", 
            alamat: "Jl. KH Ahmad Dahlan No.8", 
            harga: 460000,
            rating: "⭐ 4.8",
            deskripsi: "Hotel bintang 4 dengan desain elegan dan pelayanan premium untuk tamu istimewa.",
            fasilitas: ["Kolam Renang", "Restoran", "Wi-Fi", "Meeting Room"],
            gambar: "{{ asset('images/hotel-default.jpg') }}"
        },
        { 
            id: 5,
            nama: "Hotel Kenanga", 
            alamat: "Jl. Letjen Suprapto No.23", 
            harga: 330000,
            rating: "⭐ 4.0",
            deskripsi: "Hotel sederhana dengan suasana hangat dan pelayanan ramah khas Brebes.",
            fasilitas: ["Wi-Fi", "AC", "Restoran", "Parkir Gratis"],
            gambar: "{{ asset('images/hotel-default.jpg') }}"
        },
    ];

    const perPage = 10;
    let currentPage = 1;
    let filteredHotels = hotels;

    const hotelContainer = document.getElementById("hotelContainer");
    const paginationButtons = document.getElementById("paginationButtons");
    const paginationInfo = document.getElementById("paginationInfo");
    const totalCount = document.getElementById("total-count");
    const searchInput = document.getElementById("searchInput");

    // 🏨 Render semua hotel
    function renderHotels() {
        const start = (currentPage - 1) * perPage;
        const end = start + perPage;
        const currentHotels = filteredHotels.slice(start, end);

        hotelContainer.innerHTML = "";

        if (currentHotels.length === 0) {
            hotelContainer.innerHTML = `
                <div class="col-span-full text-center py-10 text-gray-500">
                    <i class="fa-solid fa-circle-exclamation text-3xl mb-2 text-gray-400"></i>
                    <p>Tidak ada hotel yang cocok dengan pencarian Anda.</p>
                </div>
            `;
        }

        currentHotels.forEach((hotel) => {
            const card = document.createElement("div");
            card.className = "bg-white rounded-xl shadow-md hover:shadow-xl transition transform hover:scale-105 overflow-hidden border border-gray-100";
            card.innerHTML = `
                <img src="${hotel.gambar}" alt="${hotel.nama}" class="w-full h-40 object-cover">
                <div class="p-5">
                    <h3 class="text-lg font-semibold text-gray-800 flex items-center gap-2">
                        <i class="fa-solid fa-bed text-[#00ADEF]"></i> ${hotel.nama}
                    </h3>
                    <p class="text-gray-500 text-sm mt-1">${hotel.alamat}</p>
                    <div class="flex justify-between items-center mt-4">
                        <span class="text-[#00ADEF] font-bold">Rp ${hotel.harga.toLocaleString('id-ID')}/malam</span>
                        <a href="/hotel/${hotel.id}" 
                           class="text-sm text-orange-500 font-semibold hover:underline">
                           <i class="fa-solid fa-circle-info"></i> Detail
                        </a>
                    </div>
                </div>
            `;
            hotelContainer.appendChild(card);
        });

        totalCount.innerText = `${filteredHotels.length} Hotel`;

        const showingStart = start + 1;
        const showingEnd = Math.min(end, filteredHotels.length);
        paginationInfo.innerText = `Menampilkan ${showingStart}–${showingEnd} dari ${filteredHotels.length} data`;

        renderPaginationButtons();
    }

    // 🔢 Pagination Buttons
    function renderPaginationButtons() {
        const totalPages = Math.ceil(filteredHotels.length / perPage);
        paginationButtons.innerHTML = "";

        for (let i = 1; i <= totalPages; i++) {
            const btn = document.createElement("button");
            btn.innerText = i;
            btn.className = `px-3 py-1 rounded-lg font-semibold ${i === currentPage ? 'bg-[#00ADEF] text-white' : 'bg-gray-200 hover:bg-gray-300'}`;
            btn.addEventListener("click", () => {
                currentPage = i;
                renderHotels();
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
        filteredHotels = hotels.filter(h => 
            h.nama.toLowerCase().includes(keyword) || 
            h.alamat.toLowerCase().includes(keyword)
        );
        currentPage = 1;
        renderHotels();
    }, 300);

    searchInput.addEventListener("input", liveSearch);

    // 🔄 Render pertama kali
    renderHotels();
</script>
@endsection
