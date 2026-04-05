<!DOCTYPE html>
<html lang="id" class="scroll-smooth">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Portal Resmi Radio Sebayu FM Tegal</title>
    @vite('resources/css/app.css')
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;600;700&display=swap" rel="stylesheet">
    <style>
        body { font-family: 'Inter', sans-serif; }
    </style>
</head>
<body class="bg-gray-50 text-gray-800 antialiased">

    <nav class="bg-white shadow-md fixed w-full z-50 top-0">
        <div class="max-w-6xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="flex justify-between h-16 items-center">
                <div class="flex-shrink-0 flex items-center gap-2">
                    <img src="{{ asset('images/logosebayu.jpeg') }}" alt="Logo Sebayu FM" class="h-10 w-auto drop-shadow-sm">
                    <span class="font-bold text-xl text-gray-900">Sebayu FM</span>
                </div>
                <div class="hidden md:flex space-x-8">
                    <a href="#beranda" class="text-gray-600 hover:text-blue-600 font-medium transition">Beranda</a>
                    <a href="#tentang" class="text-gray-600 hover:text-blue-600 font-medium transition">Tentang Kami</a>
                    <a href="#program" class="text-gray-600 hover:text-blue-600 font-medium transition">Program</a>
                    <a href="#kontak" class="text-gray-600 hover:text-blue-600 font-medium transition">Kontak</a>
                </div>
            </div>
        </div>
    </nav>

    <section id="beranda" class="pt-24 pb-12 md:pt-32 md:pb-24 bg-gradient-to-br from-blue-50 to-blue-100">
        <div class="max-w-6xl mx-auto px-4 sm:px-6 lg:px-8 text-center">
            <h1 class="text-4xl md:text-6xl font-extrabold text-gray-900 tracking-tight mb-4">
                Suara Pembangunan <span class="text-blue-600">Kota Tegal</span>
            </h1>
            <p class="mt-4 text-xl text-gray-600 max-w-2xl mx-auto mb-8">
                Dengarkan informasi terkini, layanan masyarakat, dan hiburan edukatif langsung dari udara ke telinga Anda.
            </p>
            
            <div class="flex justify-center">
                <a href="https://radio.garden/visit/tegal/XXRII5d8?hl=id" target="_blank" 
                   class="relative inline-flex items-center justify-center px-8 py-4 text-lg font-bold text-white transition-all duration-200 bg-red-600 border border-transparent rounded-full shadow-xl hover:bg-red-700 hover:scale-105 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-red-600">
                    <svg class="w-6 h-6 mr-2 animate-pulse" fill="currentColor" viewBox="0 0 20 20" xmlns="http://www.w3.org/2000/svg">
                        <path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zM9.555 7.168A1 1 0 008 8v4a1 1 0 001.555.832l3-2a1 1 0 000-1.664l-3-2z" clip-rule="evenodd"></path>
                    </svg>
                    Dengarkan Live Radio
                </a>
            </div>
            <p class="mt-3 text-sm text-gray-500">*Membuka tab baru menuju pemutar radio</p>
        </div>
    </section>

    <section id="tentang" class="py-16 bg-white">
        <div class="max-w-6xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="text-center mb-12">
                <h2 class="text-3xl font-bold text-gray-900">Tentang Sebayu FM</h2>
                <div class="w-16 h-1 bg-blue-600 mx-auto mt-4 rounded"></div>
            </div>
            <div class="max-w-3xl mx-auto text-lg text-gray-600 leading-relaxed text-center">
                <p>
                    Lembaga Penyiaran Publik Lokal (LPPL) Sebayu FM hadir sebagai media komunikasi strategis Pemerintah Kota Tegal. Kami berkomitmen menyajikan informasi pembangunan yang akurat, hiburan yang sehat, serta menjadi jembatan aspirasi antara pemerintah dan masyarakat.
                </p>
            </div>
        </div>
    </section>

    <section id="program" class="py-16 bg-gray-50">
        <div class="max-w-6xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="text-center mb-12">
                <h2 class="text-3xl font-bold text-gray-900">Program Unggulan</h2>
                <div class="w-16 h-1 bg-blue-600 mx-auto mt-4 rounded"></div>
            </div>
            <div class="grid grid-cols-1 md:grid-cols-3 gap-8">
                <div class="bg-white rounded-xl shadow-sm border border-gray-100 overflow-hidden hover:shadow-md transition">
                    <div class="h-48 bg-blue-500 flex items-center justify-center">
                        <span class="text-white text-4xl font-bold">Warta Pagi</span>
                    </div>
                    <div class="p-6">
                        <h3 class="text-xl font-bold text-gray-900 mb-2">Warta Pagi Tegal</h3>
                        <p class="text-gray-600 text-sm">Update berita dan info lalu lintas terkini setiap pagi menemani aktivitas Anda.</p>
                        <p class="mt-4 text-sm font-semibold text-blue-600">Senin - Jumat | 06:00 - 08:00 WIB</p>
                    </div>
                </div>
                <div class="bg-white rounded-xl shadow-sm border border-gray-100 overflow-hidden hover:shadow-md transition">
                    <div class="h-48 bg-teal-500 flex items-center justify-center">
                        <span class="text-white text-4xl font-bold">Talkshow</span>
                    </div>
                    <div class="p-6">
                        <h3 class="text-xl font-bold text-gray-900 mb-2">Bincang Pembangunan</h3>
                        <p class="text-gray-600 text-sm">Dialog interaktif bersama jajaran SKPD dan tokoh masyarakat Kota Tegal.</p>
                        <p class="mt-4 text-sm font-semibold text-blue-600">Rabu | 10:00 - 11:30 WIB</p>
                    </div>
                </div>
                <div class="bg-white rounded-xl shadow-sm border border-gray-100 overflow-hidden hover:shadow-md transition">
                    <div class="h-48 bg-indigo-500 flex items-center justify-center">
                        <span class="text-white text-4xl font-bold">Musik</span>
                    </div>
                    <div class="p-6">
                        <h3 class="text-xl font-bold text-gray-900 mb-2">Harmoni Sore</h3>
                        <p class="text-gray-600 text-sm">Request lagu favorit dan titip salam untuk orang terkasih sambil bersantai.</p>
                        <p class="mt-4 text-sm font-semibold text-blue-600">Setiap Hari | 15:00 - 17:00 WIB</p>
                    </div>
                </div>
            </div>
        </div>
    </section>
    <section id="penyiar" class="py-16 bg-gray-50">
        <div class="max-w-6xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="text-center mb-12">
                <h2 class="text-3xl font-bold text-gray-900">Penyiar Favoritmu</h2>
                <div class="w-16 h-1 bg-blue-600 mx-auto mt-4 rounded"></div>
                <p class="mt-4 text-gray-600">Suara-suara akrab yang selalu menemani hari-harimu di Kota Tegal.</p>
            </div>
            
            <div class="flex flex-wrap justify-center gap-8">
                <div class="text-center group cursor-pointer">
                    <div class="w-32 h-32 mx-auto rounded-full bg-gray-300 overflow-hidden ring-4 ring-white shadow-lg group-hover:ring-blue-400 transition-all duration-300">
                        <img src="https://ui-avatars.com/api/?name=Budi+Santoso&background=random&size=200" alt="Penyiar 1" class="w-full h-full object-cover group-hover:scale-110 transition-transform">
                    </div>
                    <h3 class="mt-4 text-lg font-bold text-gray-900">Budi Santoso</h3>
                    <p class="text-sm text-blue-600 font-medium">Warta Pagi</p>
                </div>

                <div class="text-center group cursor-pointer">
                    <div class="w-32 h-32 mx-auto rounded-full bg-gray-300 overflow-hidden ring-4 ring-white shadow-lg group-hover:ring-teal-400 transition-all duration-300">
                        <img src="https://ui-avatars.com/api/?name=Siti+Amina&background=random&size=200" alt="Penyiar 2" class="w-full h-full object-cover group-hover:scale-110 transition-transform">
                    </div>
                    <h3 class="mt-4 text-lg font-bold text-gray-900">Siti Amina</h3>
                    <p class="text-sm text-teal-600 font-medium">Harmoni Sore</p>
                </div>

                <div class="text-center group cursor-pointer">
                    <div class="w-32 h-32 mx-auto rounded-full bg-gray-300 overflow-hidden ring-4 ring-white shadow-lg group-hover:ring-red-400 transition-all duration-300">
                        <img src="https://ui-avatars.com/api/?name=Andi+Pratama&background=random&size=200" alt="Penyiar 3" class="w-full h-full object-cover group-hover:scale-110 transition-transform">
                    </div>
                    <h3 class="mt-4 text-lg font-bold text-gray-900">Andi Pratama</h3>
                    <p class="text-sm text-red-600 font-medium">Bincang Malam</p>
                </div>
            </div>
        </div>
    </section>

    <section id="request" class="py-16 bg-blue-600">
        <div class="max-w-4xl mx-auto px-4 sm:px-6 lg:px-8 text-center">
            <h2 class="text-3xl font-bold text-white mb-2">Mau Request Lagu atau Titip Salam?</h2>
            <p class="text-blue-100 mb-8">Pesanmu akan langsung masuk ke meja penyiar kami yang sedang on-air!</p>
            
           @if(session('success'))
    <div class="mb-6 p-4 bg-green-100 border border-green-400 text-green-700 rounded-lg">
        {{ session('success') }}
    </div>
@endif

<form action="{{ route('request.store') }}" method="POST" class="bg-white rounded-2xl shadow-2xl p-8 text-left">
    @csrf
    <div class="grid grid-cols-1 md:grid-cols-2 gap-6 mb-6">
        <div>
            <label class="block text-sm font-medium text-gray-700 mb-2">Nama Kamu</label>
            <input type="text" name="nama" required placeholder="Misal: Dimas dari Margadana" class="w-full px-4 py-3 rounded-lg border border-gray-300 focus:ring-2 focus:ring-blue-500 outline-none transition">
        </div>
        <div>
            <label class="block text-sm font-medium text-gray-700 mb-2">Penyanyi & Judul Lagu</label>
            <input type="text" name="lagu" required placeholder="Misal: Tulus - Hati-Hati di Jalan" class="w-full px-4 py-3 rounded-lg border border-gray-300 focus:ring-2 focus:ring-blue-500 outline-none transition">
        </div>
    </div>
    <div class="mb-6">
        <label class="block text-sm font-medium text-gray-700 mb-2">Pesan / Titip Salam</label>
        <textarea name="pesan" rows="3" required placeholder="Tulis pesan salam-salam..." class="w-full px-4 py-3 rounded-lg border border-gray-300 focus:ring-2 focus:ring-blue-500 outline-none transition"></textarea>
    </div>
    <button type="submit" class="w-full bg-blue-600 text-white font-bold py-4 rounded-lg hover:bg-blue-700 transition shadow-lg">
        Kirim Pesan Sekarang
    </button>
</form>
        </div>
    </section>
    <section id="kontak" class="py-16 bg-white">
        <div class="max-w-6xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="text-center mb-12">
                <h2 class="text-3xl font-bold text-gray-900">Kontak & Lokasi</h2>
                <div class="w-16 h-1 bg-blue-600 mx-auto mt-4 rounded"></div>
            </div>
            
            <div class="grid grid-cols-1 lg:grid-cols-2 gap-12 items-start">
                <div class="space-y-6">
                    <h3 class="text-2xl font-semibold text-gray-900 mb-4">Kunjungi Studio Kami</h3>
                    <div class="flex items-start space-x-4">
                        <div class="bg-blue-100 p-3 rounded-full text-blue-600 shrink-0">
                            <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.244-4.243a8 8 0 1111.314 0z"></path><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 11a3 3 0 11-6 0 3 3 0 016 0z"></path></svg>
                        </div>
                        <div>
                            <h4 class="font-bold text-gray-900">Alamat</h4>
                            <p class="text-gray-600 mt-1">Jl. Ki.Gede Sebayu No.12, Mangkukusuman, Kec. Tegal Tim., Kota Tegal, Jawa Tengah 52131</p>
                        </div>
                    </div>
                    
                    <div class="flex items-start space-x-4">
                        <div class="bg-teal-100 p-3 rounded-full text-teal-600 shrink-0">
                            <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 5a2 2 0 012-2h3.28a1 1 0 01.948.684l1.498 4.493a1 1 0 01-.502 1.21l-2.257 1.13a11.042 11.042 0 005.516 5.516l1.13-2.257a1 1 0 011.21-.502l4.493 1.498a1 1 0 01.684.949V19a2 2 0 01-2 2h-1C9.716 21 3 14.284 3 6V5z"></path></svg>
                        </div>
                        <div>
                            <h4 class="font-bold text-gray-900">Telepon Studio</h4>
                            <p class="text-gray-600 mt-1">(0283) 353608</p>
                        </div>
                    </div>

                    <div class="flex items-start space-x-4">
                        <div class="bg-red-100 p-3 rounded-full text-red-600 shrink-0">
                            <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 8l7.89 5.26a2 2 0 002.22 0L21 8M5 19h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z"></path></svg>
                        </div>
                        <div>
                            <h4 class="font-bold text-gray-900">Email</h4>
                            <p class="text-gray-600 mt-1">sebayufm@tegalkota.go.id</p>
                        </div>
                    </div>
                </div>

                <div class="h-80 w-full rounded-2xl overflow-hidden shadow-lg border border-gray-100">
                    <iframe 
                        src="https://www.google.com/maps/embed?pb=!1m18!1m12!1m3!1d3961.1687002046526!2d109.13457967499602!3d-6.869980693128456!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x2e6fb7b08d5eef21%3A0xbcaff55a7d1afc60!2sRadio%20Sebayu%20FM!5e0!3m2!1sid!2sid!4v1712330000000!5m2!1sid!2sid" 
                        width="100%" 
                        height="100%" 
                        style="border:0;" 
                        allowfullscreen="" 
                        loading="lazy" 
                        referrerpolicy="no-referrer-when-downgrade">
                    </iframe>
                </div>
            </div>
        </div>
    </section>

    <footer class="bg-gray-900 text-white py-12">
        <div class="max-w-6xl mx-auto px-4 sm:px-6 lg:px-8 text-center">
            <h3 class="text-2xl font-bold mb-4">Sebayu FM Kota Tegal</h3>
            <p class="text-gray-400 mb-6">Kompleks Balai Kota Tegal, Jawa Tengah</p>
            <div class="border-t border-gray-800 pt-8 mt-8">
                <p class="text-gray-500 text-sm">&copy; 2026 LPPL Sebayu FM. All rights reserved.</p>
            </div>
        </div>
    </footer>

</body>
</html>