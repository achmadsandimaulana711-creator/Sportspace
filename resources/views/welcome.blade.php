@extends('layouts.app')

@section('title', 'SportSpace - Booking Lapangan Jadi Lebih Mudah!')

@section('content')
<!-- Hero Section -->
<section class="relative overflow-hidden bg-slate-950 pt-16 pb-20 lg:pt-24 lg:pb-28 border-b border-slate-900">
    <div class="absolute inset-0 bg-[radial-gradient(ellipse_at_top_right,_var(--tw-gradient-stops))] from-emerald-950/40 via-slate-950 to-slate-950 -z-10"></div>
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="lg:grid lg:grid-cols-12 lg:gap-8 items-center">
            <!-- Hero Text -->
            <div class="sm:text-center md:max-w-2xl md:mx-auto lg:col-span-7 lg:text-left space-y-6">
                <div class="inline-flex items-center gap-2 px-3 py-1 rounded-full bg-emerald-500/10 border border-emerald-500/20 text-emerald-400 text-xs font-semibold tracking-wider uppercase">
                    <span class="w-1.5 h-1.5 rounded-full bg-emerald-400 animate-pulse"></span>
                    SPORTSPACE: KEMUDAHAN BEROLAHRAGA
                </div>
                
                <h1 class="text-4xl sm:text-5xl lg:text-6xl font-extrabold tracking-tight text-white leading-none">
                    Booking Lapangan <br>
                    <span class="text-transparent bg-clip-text bg-gradient-to-r from-emerald-400 via-teal-400 to-emerald-500">
                        JADI LEBIH MUDAH!
                    </span>
                </h1>
                
                <p class="text-lg text-slate-300 leading-relaxed max-w-xl">
                    Aplikasi booking online yang memudahkan Anda berolahraga kapan saja dan di mana saja. Temukan dan sewa lapangan terdekatmu dalam hitungan detik.
                </p>
                
                <div class="flex flex-col sm:flex-row gap-4 pt-4 sm:justify-center lg:justify-start">
                    <a href="{{ route('booking') }}" class="inline-flex items-center justify-center px-8 py-4 rounded-xl bg-emerald-500 text-slate-950 font-bold hover:bg-emerald-400 transition-all hover:shadow-lg hover:shadow-emerald-500/20 active:scale-95 group">
                        Pesan Lapangan Sekarang
                        <svg class="w-5 h-5 ml-2 group-hover:translate-x-1 transition-transform" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M14 5l7 7m0 0l-7 7m7-7H3"></path></svg>
                    </a>
                    <a href="#fitur" class="inline-flex items-center justify-center px-8 py-4 rounded-xl bg-slate-900 border border-slate-800 text-white font-semibold hover:bg-slate-800 transition-colors">
                        Pelajari Fitur
                    </a>
                </div>
            </div>

            <!-- Hero Phone Mockup (Visualizing the mobile interface shown in the banner) -->
            <div class="mt-12 sm:mt-16 lg:mt-0 lg:col-span-5 flex justify-center">
                <div class="relative w-[280px] h-[560px] bg-slate-900 border-8 border-slate-800 rounded-[40px] shadow-2xl shadow-emerald-500/10 overflow-hidden flex flex-col">
                    <!-- Notch / Speaker -->
                    <div class="absolute top-0 inset-x-0 h-6 bg-slate-800 flex justify-center items-center z-20">
                        <div class="w-16 h-4 bg-slate-950 rounded-b-xl"></div>
                    </div>
                    
                    <!-- App Interface Container -->
                    <div class="flex-grow flex flex-col pt-6 bg-slate-950 text-slate-100 overflow-y-auto hide-scrollbar text-xs">
                        <!-- App Header -->
                        <div class="p-3 flex items-center justify-between border-b border-slate-800 bg-slate-900/60 sticky top-0 backdrop-blur-sm z-10">
                            <span class="font-extrabold text-white tracking-tight">SPORT<span class="text-emerald-400">SPACE</span></span>
                            <div class="flex items-center gap-1 bg-emerald-500/10 border border-emerald-500/30 rounded px-1.5 py-0.5 text-[10px] text-emerald-400 font-medium">
                                <span class="w-1 h-1 rounded-full bg-emerald-400"></span>
                                Online
                            </div>
                        </div>

                        <!-- App Main Area -->
                        <div class="p-3 space-y-4">
                            <!-- Hero inside mobile screen -->
                            <div class="bg-gradient-to-br from-slate-900 to-slate-800 p-3 rounded-2xl border border-slate-800 space-y-2 relative overflow-hidden">
                                <div class="absolute -right-6 -bottom-6 w-20 h-20 bg-emerald-500/10 rounded-full blur-xl"></div>
                                <h3 class="font-extrabold text-sm text-white leading-tight">Cari lapangan olahraga terdekat</h3>
                                <p class="text-[10px] text-slate-400">Sewa lapangan dengan mudah & cepat.</p>
                                <div class="bg-slate-950/80 border border-slate-800 rounded-lg p-2 flex items-center gap-2 mt-1">
                                    <svg class="w-3.5 h-3.5 text-slate-500" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"></path></svg>
                                    <span class="text-slate-500 text-[10px]">Cari lapangan futsal, badminton...</span>
                                </div>
                            </div>

                            <!-- Sports Category Filter in Mobile Screen -->
                            <div>
                                <h4 class="font-bold text-[10px] text-slate-400 uppercase tracking-wider mb-2">Pilih Olahraga</h4>
                                <div class="grid grid-cols-5 gap-1 text-[9px] text-center font-medium">
                                    <div class="bg-slate-900 p-1.5 rounded-lg border border-slate-800 hover:border-emerald-500 transition-colors">
                                        <div class="w-6 h-6 mx-auto rounded-full bg-emerald-500/10 flex items-center justify-center text-emerald-400 mb-1">⚽</div>
                                        <span>Futsal</span>
                                    </div>
                                    <div class="bg-slate-900 p-1.5 rounded-lg border border-slate-800 hover:border-emerald-500 transition-colors">
                                        <div class="w-6 h-6 mx-auto rounded-full bg-blue-500/10 flex items-center justify-center text-blue-400 mb-1">🏸</div>
                                        <span>Badmtn</span>
                                    </div>
                                    <div class="bg-slate-900 p-1.5 rounded-lg border border-slate-800 hover:border-emerald-500 transition-colors">
                                        <div class="w-6 h-6 mx-auto rounded-full bg-amber-500/10 flex items-center justify-center text-amber-400 mb-1">🏀</div>
                                        <span>Basket</span>
                                    </div>
                                    <div class="bg-slate-900 p-1.5 rounded-lg border border-slate-800 hover:border-emerald-500 transition-colors">
                                        <div class="w-6 h-6 mx-auto rounded-full bg-green-500/10 flex items-center justify-center text-green-400 mb-1">🏋️</div>
                                        <span>Gym</span>
                                    </div>
                                    <div class="bg-slate-900 p-1.5 rounded-lg border border-slate-800 hover:border-emerald-500 transition-colors">
                                        <div class="w-6 h-6 mx-auto rounded-full bg-teal-500/10 flex items-center justify-center text-teal-400 mb-1">🎾</div>
                                        <span>Tenis</span>
                                    </div>
                                </div>
                            </div>

                            <!-- Featured Court Card inside Mobile Screen -->
                            <div>
                                <h4 class="font-bold text-[10px] text-slate-400 uppercase tracking-wider mb-2">Rekomendasi Terdekat</h4>
                                <div class="bg-slate-900 border border-slate-800 rounded-xl overflow-hidden">
                                    <div class="h-24 bg-gradient-to-tr from-slate-950 to-slate-800 flex items-center justify-center text-slate-700 relative">
                                        <span class="text-xl">🏟️</span>
                                        <div class="absolute bottom-2 left-2 bg-emerald-500 text-slate-950 font-bold px-1.5 py-0.5 rounded text-[8px]">Mulai Rp 60k/jam</div>
                                    </div>
                                    <div class="p-2 space-y-1">
                                        <div class="font-bold text-white">Sport Center A</div>
                                        <div class="text-[10px] text-slate-400 flex items-center gap-1">
                                            <span>📍</span> Jakarta Timur
                                        </div>
                                        <div class="flex gap-1 pt-1">
                                            <span class="bg-emerald-500/10 text-emerald-400 px-1 py-0.5 rounded text-[8px]">Futsal</span>
                                            <span class="bg-emerald-500/10 text-emerald-400 px-1 py-0.5 rounded text-[8px]">Badminton</span>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- Stats band -->
<section class="bg-white text-slate-950 py-6 font-bold shadow-inner">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 flex flex-wrap justify-around items-center gap-4 text-center">
        <div>
            <div class="text-3xl font-extrabold sm:text-4xl">10+</div>
            <div class="text-xs uppercase tracking-wider opacity-80 mt-1">LOKASI AKTIF TERVERIFIKASI</div>
        </div>
        <div class="hidden sm:block h-8 w-px bg-slate-950/20"></div>
        <div>
            <div class="text-3xl font-extrabold sm:text-4xl">1000+</div>
            <div class="text-xs uppercase tracking-wider opacity-80 mt-1">MEMBER AKTIF BULANAN</div>
        </div>
        <div class="hidden sm:block h-8 w-px bg-slate-950/20"></div>
        <div>
            <div class="text-3xl font-extrabold sm:text-4xl">100%</div>
            <div class="text-xs uppercase tracking-wider opacity-80 mt-1">JAMINAN JADWAL REALTIME</div>
        </div>
    </div>
</section>

<!-- Fitur Utama Section -->
<section id="fitur" class="py-20 bg-slate-900 border-b border-slate-950">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 space-y-12">
        <div class="text-center max-w-3xl mx-auto space-y-4">
            <h2 class="text-xs uppercase tracking-widest text-emerald-400 font-bold">Kenapa Memilih Kami</h2>
            <p class="text-3xl sm:text-4xl font-extrabold text-white">FITUR UTAMA KAMI</p>
            <p class="text-slate-400 text-sm sm:text-base">Kami menyajikan kemudahan pemesanan lapangan olahraga terintegrasi dengan teknologi digital terkini.</p>
        </div>

        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-5 gap-6">
            <!-- Feature 1: Booking Online -->
            <div class="bg-slate-950/50 border border-slate-800 rounded-2xl p-6 space-y-4 hover:border-emerald-500/50 hover:bg-slate-950 transition-all hover:-translate-y-1">
                <div class="w-12 h-12 rounded-xl bg-emerald-500/10 flex items-center justify-center text-emerald-400 text-2xl font-bold">📲</div>
                <h3 class="font-extrabold text-lg text-white">Booking Online</h3>
                <p class="text-xs text-slate-400 leading-relaxed">Sewa lapangan olahraga favorit Anda kapan saja dan di mana saja tanpa repot.</p>
            </div>

            <!-- Feature 2: Jadwal Realtime -->
            <div class="bg-slate-950/50 border border-slate-800 rounded-2xl p-6 space-y-4 hover:border-emerald-500/50 hover:bg-slate-950 transition-all hover:-translate-y-1">
                <div class="w-12 h-12 rounded-xl bg-emerald-500/10 flex items-center justify-center text-emerald-400 text-2xl font-bold">🕒</div>
                <h3 class="font-extrabold text-lg text-white">Jadwal Realtime</h3>
                <p class="text-xs text-slate-400 leading-relaxed">Cek ketersediaan lapangan secara langsung dan pastikan slot latihan Anda aman.</p>
            </div>

            <!-- Feature 3: Pembayaran Digital -->
            <div class="bg-slate-950/50 border border-slate-800 rounded-2xl p-6 space-y-4 hover:border-emerald-500/50 hover:bg-slate-950 transition-all hover:-translate-y-1">
                <div class="w-12 h-12 rounded-xl bg-emerald-500/10 flex items-center justify-center text-emerald-400 text-2xl font-bold">💳</div>
                <h3 class="font-extrabold text-lg text-white">Pembayaran Digital</h3>
                <p class="text-xs text-slate-400 leading-relaxed">Berbagai opsi pembayaran digital QRIS & Bank Transfer yang aman dan otomatis terverifikasi.</p>
            </div>

            <!-- Feature 4: Kelola Jadwal -->
            <div class="bg-slate-950/50 border border-slate-800 rounded-2xl p-6 space-y-4 hover:border-emerald-500/50 hover:bg-slate-950 transition-all hover:-translate-y-1">
                <div class="w-12 h-12 rounded-xl bg-emerald-500/10 flex items-center justify-center text-emerald-400 text-2xl font-bold">👥</div>
                <h3 class="font-extrabold text-lg text-white">Kelola Jadwal</h3>
                <p class="text-xs text-slate-400 leading-relaxed">Jadwalkan latihan bersama teman Anda dengan mudah dan atur waktu tanding.</p>
            </div>

            <!-- Feature 5: Notifikasi Pengingat -->
            <div class="bg-slate-950/50 border border-slate-800 rounded-2xl p-6 space-y-4 hover:border-emerald-500/50 hover:bg-slate-950 transition-all hover:-translate-y-1">
                <div class="w-12 h-12 rounded-xl bg-emerald-500/10 flex items-center justify-center text-emerald-400 text-2xl font-bold">🔔</div>
                <h3 class="font-extrabold text-lg text-white">Notifikasi Pengingat</h3>
                <p class="text-xs text-slate-400 leading-relaxed">Dapatkan pengingat jadwal latihan Anda secara berkala agar tidak terlewat.</p>
            </div>
        </div>
    </div>
</section>

<!-- Kategori Olahraga Section -->
<section class="py-20 bg-slate-950 border-b border-slate-900">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 space-y-10">
        <div class="text-center space-y-2">
            <h2 class="text-xs uppercase tracking-widest text-emerald-400 font-bold">Kategori Olahraga</h2>
            <p class="text-3xl font-extrabold text-white">MEMILIH JENIS OLAHRAGA</p>
        </div>

        <div class="grid grid-cols-2 sm:grid-cols-3 lg:grid-cols-5 gap-6 max-w-4xl mx-auto">
            <!-- Futsal -->
            <a href="{{ route('booking', ['sport' => 'futsal']) }}" class="flex flex-col items-center justify-center p-6 bg-slate-900 border border-slate-800 rounded-2xl hover:border-emerald-500 hover:bg-emerald-500/5 group transition-all">
                <div class="w-16 h-16 rounded-full bg-emerald-500/10 text-emerald-400 text-3xl flex items-center justify-center group-hover:scale-110 transition-transform mb-4">⚽</div>
                <span class="font-bold text-white tracking-wider group-hover:text-emerald-400 transition-colors">FUTSAL</span>
            </a>

            <!-- Badminton -->
            <a href="{{ route('booking', ['sport' => 'badminton']) }}" class="flex flex-col items-center justify-center p-6 bg-slate-900 border border-slate-800 rounded-2xl hover:border-emerald-500 hover:bg-emerald-500/5 group transition-all">
                <div class="w-16 h-16 rounded-full bg-emerald-500/10 text-emerald-400 text-3xl flex items-center justify-center group-hover:scale-110 transition-transform mb-4">🏸</div>
                <span class="font-bold text-white tracking-wider group-hover:text-emerald-400 transition-colors">BADMINTON</span>
            </a>

            <!-- Basket -->
            <a href="{{ route('booking', ['sport' => 'basket']) }}" class="flex flex-col items-center justify-center p-6 bg-slate-900 border border-slate-800 rounded-2xl hover:border-emerald-500 hover:bg-emerald-500/5 group transition-all">
                <div class="w-16 h-16 rounded-full bg-emerald-500/10 text-emerald-400 text-3xl flex items-center justify-center group-hover:scale-110 transition-transform mb-4">🏀</div>
                <span class="font-bold text-white tracking-wider group-hover:text-emerald-400 transition-colors">BASKET</span>
            </a>

            <!-- Gym -->
            <a href="{{ route('booking', ['sport' => 'gym']) }}" class="flex flex-col items-center justify-center p-6 bg-slate-900 border border-slate-800 rounded-2xl hover:border-emerald-500 hover:bg-emerald-500/5 group transition-all">
                <div class="w-16 h-16 rounded-full bg-emerald-500/10 text-emerald-400 text-3xl flex items-center justify-center group-hover:scale-110 transition-transform mb-4">🏋️</div>
                <span class="font-bold text-white tracking-wider group-hover:text-emerald-400 transition-colors">GYM</span>
            </a>

            <!-- Tenis -->
            <a href="{{ route('booking', ['sport' => 'tenis']) }}" class="flex flex-col items-center justify-center p-6 bg-slate-900 border border-slate-800 rounded-2xl hover:border-emerald-500 hover:bg-emerald-500/5 group transition-all">
                <div class="w-16 h-16 rounded-full bg-emerald-500/10 text-emerald-400 text-3xl flex items-center justify-center group-hover:scale-110 transition-transform mb-4">🎾</div>
                <span class="font-bold text-white tracking-wider group-hover:text-emerald-400 transition-colors">TENIS</span>
            </a>
        </div>
    </div>
</section>

<!-- Joined Clubs / Teams -->
<section class="py-16 bg-slate-900 border-b border-slate-950">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 space-y-10">
        <div class="text-center space-y-2">
            <h2 class="text-xs uppercase tracking-widest text-emerald-400 font-bold">Komunitas Olahraga</h2>
            <p class="text-3xl font-extrabold text-white">TIM / KLUB YANG BERGABUNG</p>
        </div>

        <div class="flex flex-wrap justify-center items-center gap-8 max-w-4xl mx-auto">
            <!-- T-Rex -->
            <div class="flex items-center gap-3 bg-slate-950 border border-slate-800 px-6 py-3 rounded-2xl hover:border-emerald-500/30 transition-all cursor-default">
                <div class="w-10 h-10 rounded-full bg-red-500/20 text-red-500 flex items-center justify-center font-bold text-lg">🦖</div>
                <div>
                    <div class="font-extrabold text-white leading-none">T-REX</div>
                    <div class="text-[10px] text-slate-500 font-semibold tracking-wider mt-1">FUTSAL CLUB</div>
                </div>
            </div>

            <!-- Shark -->
            <div class="flex items-center gap-3 bg-slate-950 border border-slate-800 px-6 py-3 rounded-2xl hover:border-emerald-500/30 transition-all cursor-default">
                <div class="w-10 h-10 rounded-full bg-blue-500/20 text-blue-400 flex items-center justify-center font-bold text-lg">🦈</div>
                <div>
                    <div class="font-extrabold text-white leading-none">SHARK</div>
                    <div class="text-[10px] text-slate-500 font-semibold tracking-wider mt-1">BASKETBALL</div>
                </div>
            </div>

            <!-- Leo -->
            <div class="flex items-center gap-3 bg-slate-950 border border-slate-800 px-6 py-3 rounded-2xl hover:border-emerald-500/30 transition-all cursor-default">
                <div class="w-10 h-10 rounded-full bg-amber-500/20 text-amber-400 flex items-center justify-center font-bold text-lg">🦁</div>
                <div>
                    <div class="font-extrabold text-white leading-none">LEO</div>
                    <div class="text-[10px] text-slate-500 font-semibold tracking-wider mt-1">BADMINTON</div>
                </div>
            </div>

            <!-- Deer -->
            <div class="flex items-center gap-3 bg-slate-950 border border-slate-800 px-6 py-3 rounded-2xl hover:border-emerald-500/30 transition-all cursor-default">
                <div class="w-10 h-10 rounded-full bg-emerald-500/20 text-emerald-400 flex items-center justify-center font-bold text-lg">🦌</div>
                <div>
                    <div class="font-extrabold text-white leading-none">DEER</div>
                    <div class="text-[10px] text-slate-500 font-semibold tracking-wider mt-1">TENIS TEAM</div>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- Lokasi Populer Section -->
<section id="lokasi" class="py-20 bg-slate-950">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 space-y-12">
        <div class="text-center space-y-2">
            <h2 class="text-xs uppercase tracking-widest text-emerald-400 font-bold">Lokasi Kami</h2>
            <p class="text-3xl font-extrabold text-white">LOKASI POPULER</p>
            <p class="text-slate-400 text-sm max-w-lg mx-auto">Kami hadir di 5 lokasi strategis Jakarta dengan jaminan fasilitas olahraga terbaik.</p>
        </div>

        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-8">
            @foreach($venues as $venue)
            <div class="bg-slate-900 border border-slate-800 rounded-2xl overflow-hidden shadow-xl hover:border-emerald-500/40 transition-all hover:-translate-y-1 flex flex-col justify-between">
                <!-- Cover Image (Gradient + SVG Sport Icons matching theme) -->
                <div class="h-44 bg-gradient-to-tr from-slate-950 via-slate-900 to-emerald-950/20 relative flex items-center justify-center p-6 border-b border-slate-800/80">
                    <div class="absolute inset-0 bg-grid-white/[0.02] -z-10"></div>
                    <div class="text-6xl select-none">🏟️</div>
                    <div class="absolute top-4 right-4 bg-emerald-500/15 border border-emerald-500/30 rounded-lg px-2.5 py-1 text-xs text-emerald-400 font-semibold">
                        📍 {{ $venue->city }}
                    </div>
                </div>
                
                <!-- Description -->
                <div class="p-6 space-y-4 flex-grow">
                    <h3 class="text-xl font-extrabold text-white leading-snug">{{ $venue->name }}</h3>
                    <p class="text-xs text-slate-400">{{ $venue->address }}</p>
                    <p class="text-xs text-slate-300 leading-relaxed">{{ $venue->description }}</p>
                    
                    <!-- Courts Included -->
                    <div class="pt-4 border-t border-slate-800 space-y-2">
                        <span class="text-[10px] text-slate-500 uppercase tracking-widest font-bold">Lapangan Tersedia:</span>
                        <div class="flex flex-wrap gap-2 pt-1">
                            @foreach($venue->courts as $court)
                            <span class="inline-flex items-center gap-1 bg-slate-950 border border-slate-800 text-slate-300 text-[10px] px-2.5 py-1 rounded-lg">
                                <span>
                                    @if($court->sport_type === 'futsal') ⚽
                                    @elseif($court->sport_type === 'badminton') 🏸
                                    @elseif($court->sport_type === 'basket') 🏀
                                    @elseif($court->sport_type === 'gym') 🏋️
                                    @else 🎾 @endif
                                </span>
                                {{ $court->name }}
                            </span>
                            @endforeach
                        </div>
                    </div>
                </div>

                <!-- Footer / CTA -->
                <div class="p-6 bg-slate-900/60 border-t border-slate-800/50 flex items-center justify-between">
                    <div>
                        <div class="text-[10px] text-slate-500 leading-none">Mulai dari</div>
                        <div class="text-emerald-400 font-black text-lg mt-1">
                            Rp {{ number_format($venue->courts->min('price_per_hour'), 0, ',', '.') }}<span class="text-xs font-normal text-slate-500">/jam</span>
                        </div>
                    </div>
                    <a href="{{ route('booking', ['venue_id' => $venue->id]) }}" class="inline-flex items-center justify-center px-4 py-2 bg-emerald-500 text-slate-950 font-bold text-xs rounded-xl hover:bg-emerald-400 transition-colors">
                        Pesan Lapangan
                    </a>
                </div>
            </div>
            @endforeach
        </div>
    </div>
</section>

<!-- Promo & QR Code Section (Visual layout similar to the bottom QR in the banner) -->
<section class="py-16 bg-slate-900 border-t border-slate-950">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 bg-gradient-to-br from-slate-950 to-slate-900 border border-slate-800 rounded-3xl p-8 sm:p-12 relative overflow-hidden shadow-2xl">
        <div class="absolute -right-20 -bottom-20 w-80 h-80 bg-emerald-500/10 rounded-full blur-3xl -z-10"></div>
        <div class="lg:grid lg:grid-cols-12 lg:gap-8 items-center">
            <div class="lg:col-span-8 space-y-6">
                <h2 class="text-2xl sm:text-3xl font-extrabold text-white">Butuh bantuan cepat atau mau pesan offline?</h2>
                <p class="text-slate-300 text-sm sm:text-base leading-relaxed">
                    Hubungi Customer Service kami yang aktif 24 jam untuk melayani pertanyaan Anda mengenai penyewaan lapangan, refund, atau manajemen jadwal tanding klub Anda.
                </p>
                <div class="flex flex-wrap items-center gap-6 pt-2">
                    <a href="https://wa.me/6281234567890" target="_blank" class="inline-flex items-center gap-2 bg-emerald-500 text-slate-950 font-bold px-6 py-3 rounded-xl hover:bg-emerald-400 transition-all hover:scale-102">
                        WhatsApp CS: 0812-3456-7890
                    </a>
                    <div class="text-slate-400 text-sm">
                        Instagram: <span class="text-emerald-400 font-semibold">@sportspace</span>
                    </div>
                </div>
            </div>
            
            <div class="mt-8 lg:mt-0 lg:col-span-4 flex flex-col items-center lg:items-end justify-center">
                <!-- QR Code Block matching banner style -->
                <div class="bg-slate-900 border border-slate-800 p-4 rounded-2xl flex flex-col items-center space-y-3 shadow-lg max-w-[200px]">
                    <div class="w-36 h-36 bg-white rounded-xl p-2 flex items-center justify-center">
                        <!-- Simulated QR Code SVG -->
                        <svg class="w-full h-full text-slate-950" viewBox="0 0 100 100" fill="currentColor">
                            <!-- Outers -->
                            <rect x="0" y="0" width="30" height="30" />
                            <rect x="3" y="3" width="24" height="24" fill="white" />
                            <rect x="8" y="8" width="14" height="14" />
                            
                            <rect x="70" y="0" width="30" height="30" />
                            <rect x="73" y="3" width="24" height="24" fill="white" />
                            <rect x="78" y="78" width="14" height="14" />
                            
                            <rect x="0" y="70" width="30" height="30" />
                            <rect x="3" y="73" width="24" height="24" fill="white" />
                            <rect x="8" y="78" width="14" height="14" />

                            <rect x="70" y="70" width="30" height="30" />
                            <rect x="73" y="73" width="24" height="24" fill="white" />
                            <rect x="78" y="78" width="14" height="14" fill="white" />

                            <!-- Random matrix points for look -->
                            <rect x="40" y="10" width="10" height="10" />
                            <rect x="55" y="15" width="5" height="10" />
                            <rect x="45" y="35" width="10" height="5" />
                            <rect x="10" y="45" width="20" height="5" />
                            <rect x="25" y="55" width="5" height="10" />
                            <rect x="40" y="50" width="15" height="15" />
                            <rect x="60" y="45" width="10" height="10" />
                            <rect x="75" y="40" width="15" height="5" />
                            <rect x="80" y="55" width="10" height="10" />
                            <rect x="90" y="30" width="10" height="10" />
                            <rect x="50" y="80" width="10" height="15" />
                        </svg>
                    </div>
                    <div class="text-center">
                        <span class="text-[10px] text-slate-400 font-semibold tracking-wider uppercase">Scan untuk Booking</span>
                        <div class="text-[11px] text-white font-extrabold mt-0.5">SPORTSPACE APP</div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>
@endsection
