@extends('layouts.app')

@section('title', 'Admin Dashboard - SportSpace')

@section('content')
<section class="py-10 bg-slate-950 min-h-screen">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 space-y-8">
        
        <!-- Dashboard Header -->
        <div class="flex flex-col sm:flex-row justify-between items-start sm:items-center gap-4">
            <div>
                <h1 class="text-3xl font-black text-white">Admin Dashboard</h1>
                <p class="text-slate-400 text-sm">Kelola pesanan lapangan, pantau statistik finansial, dan pantau status real-time.</p>
            </div>
            
            <a href="{{ route('booking') }}" class="inline-flex items-center gap-2 bg-emerald-500 hover:bg-emerald-400 text-slate-950 px-4 py-2.5 rounded-xl font-bold text-xs shadow-lg shadow-emerald-500/10">
                ➕ Tambah Booking Offline
            </a>
        </div>

        @if(session('success'))
        <div class="bg-emerald-500/10 border border-emerald-500/30 rounded-2xl p-4 text-emerald-400 text-sm">
            🎉 {{ session('success') }}
        </div>
        @endif

        <!-- Stats Cards Grid -->
        <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-5 gap-6">
            <!-- Stat 1: Total Revenue -->
            <div class="bg-slate-900 border border-slate-800 rounded-2xl p-6 space-y-2">
                <div class="text-xs text-slate-500 font-bold uppercase tracking-wider">Total Pendapatan</div>
                <div class="text-2xl font-black text-emerald-400">Rp {{ number_format($totalRevenue, 0, ',', '.') }}</div>
                <div class="text-[10px] text-slate-400">Pemesanan status lunas</div>
            </div>

            <!-- Stat 2: Total Bookings -->
            <div class="bg-slate-900 border border-slate-800 rounded-2xl p-6 space-y-2">
                <div class="text-xs text-slate-500 font-bold uppercase tracking-wider">Total Booking</div>
                <div class="text-2xl font-black text-white">{{ $totalBookings }}</div>
                <div class="text-[10px] text-slate-400">Semua reservasi masuk</div>
            </div>

            <!-- Stat 3: Paid Bookings -->
            <div class="bg-slate-900 border border-slate-800 rounded-2xl p-6 space-y-2">
                <div class="text-xs text-slate-500 font-bold uppercase tracking-wider">Sudah Bayar (Lunas)</div>
                <div class="text-2xl font-black text-blue-400">{{ $paidCount }}</div>
                <div class="text-[10px] text-slate-400">Check-in pass aktif</div>
            </div>

            <!-- Stat 4: Pending Bookings -->
            <div class="bg-slate-900 border border-slate-800 rounded-2xl p-6 space-y-2">
                <div class="text-xs text-slate-500 font-bold uppercase tracking-wider">Pending (Belum Bayar)</div>
                <div class="text-2xl font-black text-amber-500">{{ $pendingCount }}</div>
                <div class="text-[10px] text-slate-400">Menunggu pembayaran</div>
            </div>

            <!-- Stat 5: Cancelled Bookings -->
            <div class="bg-slate-900 border border-slate-800 rounded-2xl p-6 space-y-2">
                <div class="text-xs text-slate-500 font-bold uppercase tracking-wider">Dibatalkan</div>
                <div class="text-2xl font-black text-red-500">{{ $cancelledCount }}</div>
                <div class="text-[10px] text-slate-400">Kadaluarsa / dibatalkan</div>
            </div>
        </div>

        <!-- Metrics Charts & Visual Insights -->
        <div class="grid grid-cols-1 lg:grid-cols-3 gap-8">
            
            <!-- Sport Distribution Bar Chart (SVG-based) -->
            <div class="bg-slate-900 border border-slate-800 rounded-3xl p-6 space-y-6 lg:col-span-2">
                <div>
                    <h2 class="text-lg font-black text-white leading-tight">Distribusi Pemesanan Per Olahraga</h2>
                    <p class="text-xs text-slate-500 mt-1">Perbandingan jumlah booking untuk masing-masing cabang olahraga.</p>
                </div>
                
                @php
                    $maxCount = max($sportsStats) > 0 ? max($sportsStats) : 1;
                @endphp
                <div class="space-y-4">
                    @foreach($sportsStats as $sport => $count)
                        @php
                            $percentage = ($count / $maxCount) * 100;
                        @endphp
                        <div class="space-y-1.5">
                            <div class="flex justify-between items-center text-xs font-semibold">
                                <span class="uppercase tracking-wider text-slate-300">
                                    @if($sport === 'futsal') ⚽ Futsal
                                    @elseif($sport === 'badminton') 🏸 Badminton
                                    @elseif($sport === 'basket') 🏀 Basket
                                    @elseif($sport === 'gym') 🏋️ Gym
                                    @else 🎾 Tenis @endif
                                </span>
                                <span class="text-slate-400">{{ $count }} Pesanan</span>
                            </div>
                            
                            <!-- Pure HTML/CSS custom progress bar -->
                            <div class="w-full h-3 bg-slate-950 rounded-full overflow-hidden border border-slate-800 flex">
                                <div class="bg-emerald-500 rounded-full transition-all duration-500" style="width: {{ $percentage }}%"></div>
                            </div>
                        </div>
                    @endforeach
                </div>
            </div>

            <!-- Quick Action Shortcuts -->
            <div class="bg-slate-900 border border-slate-800 rounded-3xl p-6 space-y-4">
                <h2 class="text-lg font-black text-white">Panduan Operasional</h2>
                <div class="text-xs text-slate-400 space-y-3 leading-relaxed">
                    <p>Sebagai administrator, Anda dapat mengontrol status pemesanan secara manual jika pelanggan membayar secara offline (cash di loket) atau meminta pembatalan sewa.</p>
                    <div class="p-3 bg-slate-950 rounded-xl border border-slate-800/80 space-y-2">
                        <div class="font-bold text-white flex items-center gap-1.5">
                            <span class="w-2 h-2 rounded-full bg-emerald-500"></span>
                            Konfirmasi Lunas (Paid)
                        </div>
                        <p>Mengaktifkan e-ticket pelanggan dan menandai slot waktu lapangan sebagai terisi penuh di kalender online secara permanen.</p>
                    </div>
                    <div class="p-3 bg-slate-950 rounded-xl border border-slate-800/80 space-y-2">
                        <div class="font-bold text-white flex items-center gap-1.5">
                            <span class="w-2 h-2 rounded-full bg-red-500"></span>
                            Batalkan Sewa (Cancelled)
                        </div>
                        <p>Membebaskan kembali slot waktu bermain yang telah dipesan agar dapat disewa oleh member/pelanggan lain.</p>
                    </div>
                </div>
            </div>
        </div>

        <!-- Bookings Log Database Table -->
        <div class="bg-slate-900 border border-slate-800 rounded-3xl overflow-hidden shadow-xl">
            <div class="px-6 py-5 border-b border-slate-800 flex justify-between items-center flex-wrap gap-4">
                <div>
                    <h2 class="text-lg font-black text-white">Database Transaksi Booking</h2>
                    <p class="text-xs text-slate-500 mt-1">Daftar transaksi masuk diurutkan berdasarkan tanggal terbaru.</p>
                </div>
            </div>

            <!-- Table Container -->
            <div class="overflow-x-auto">
                <table class="w-full text-left border-collapse text-xs">
                    <thead>
                        <tr class="bg-slate-950 border-b border-slate-800 uppercase tracking-wider text-slate-500 font-bold">
                            <th class="py-4 px-6">Kode / Pemesan</th>
                            <th class="py-4 px-6">Venue & Lapangan</th>
                            <th class="py-4 px-6">Tanggal & Jam</th>
                            <th class="py-4 px-6">Total Harga</th>
                            <th class="py-4 px-6">Metode</th>
                            <th class="py-4 px-6">Status</th>
                            <th class="py-4 px-6 text-center">Aksi Kontrol</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-slate-800/60">
                        @forelse($bookings as $booking)
                        <tr class="hover:bg-slate-850 transition-colors">
                            <!-- Code / Client -->
                            <td class="py-4 px-6 space-y-1">
                                <div class="font-extrabold text-white">#{{ $booking->booking_code }}</div>
                                <div class="font-medium text-slate-300">{{ $booking->customer_name }}</div>
                                <div class="text-[10px] text-slate-500">{{ $booking->customer_phone }}</div>
                            </td>
                            <!-- Venue / Court -->
                            <td class="py-4 px-6 space-y-0.5">
                                <div class="font-semibold text-slate-200">{{ $booking->court->venue->name }}</div>
                                <div class="text-[10px] text-emerald-400 font-semibold">{{ $booking->court->name }} ({{ strtoupper($booking->court->sport_type) }})</div>
                            </td>
                            <!-- Date / Time -->
                            <td class="py-4 px-6 space-y-0.5">
                                <div class="font-semibold text-slate-200">{{ \Carbon\Carbon::parse($booking->booking_date)->translatedFormat('d F Y') }}</div>
                                <div class="text-[10px] text-slate-400">{{ substr($booking->start_time, 0, 5) }} - {{ substr($booking->end_time, 0, 5) }} WIB</div>
                            </td>
                            <!-- Price -->
                            <td class="py-4 px-6 font-bold text-slate-200">
                                Rp {{ number_format($booking->total_price, 0, ',', '.') }}
                            </td>
                            <!-- Method -->
                            <td class="py-4 px-6 text-slate-400">
                                {{ $booking->payment_method ?? 'Belum memilih' }}
                            </td>
                            <!-- Status Badge -->
                            <td class="py-4 px-6">
                                @if($booking->payment_status === 'paid')
                                    <span class="inline-flex px-2 py-0.5 rounded-full bg-emerald-500/10 text-emerald-400 font-bold border border-emerald-500/20 text-[9px] uppercase">Lunas</span>
                                @elseif($booking->payment_status === 'pending')
                                    <span class="inline-flex px-2 py-0.5 rounded-full bg-amber-500/10 text-amber-500 font-bold border border-amber-500/20 text-[9px] uppercase">Pending</span>
                                @else
                                    <span class="inline-flex px-2 py-0.5 rounded-full bg-red-500/10 text-red-500 font-bold border border-red-500/20 text-[9px] uppercase">Batal</span>
                                @endif
                            </td>
                            <!-- Actions -->
                            <td class="py-4 px-6">
                                <div class="flex items-center justify-center gap-1.5">
                                    <!-- Confirm Payment Button -->
                                    @if($booking->payment_status !== 'paid')
                                    <form action="{{ route('admin.booking.status', $booking->id) }}" method="POST" class="inline">
                                        @csrf
                                        <input type="hidden" name="status" value="paid">
                                        <button type="submit" class="bg-emerald-500/10 hover:bg-emerald-500 text-emerald-400 hover:text-slate-950 border border-emerald-500/20 hover:border-emerald-500 px-2 py-1 rounded font-bold text-[10px] transition-all">
                                            Lunas
                                        </button>
                                    </form>
                                    @endif

                                    <!-- Cancel Booking Button -->
                                    @if($booking->payment_status !== 'cancelled')
                                    <form action="{{ route('admin.booking.status', $booking->id) }}" method="POST" class="inline">
                                        @csrf
                                        <input type="hidden" name="status" value="cancelled">
                                        <button type="submit" class="bg-red-500/10 hover:bg-red-500 text-red-500 hover:text-white border border-red-500/20 hover:border-red-500 px-2 py-1 rounded font-bold text-[10px] transition-all">
                                            Batalkan
                                        </button>
                                    </form>
                                    @endif

                                    <!-- View Ticket Link -->
                                    @if($booking->payment_status === 'paid')
                                    <a href="{{ route('ticket', $booking->booking_code) }}" target="_blank" class="bg-slate-950 border border-slate-800 hover:border-slate-700 text-slate-300 px-2 py-1 rounded font-bold text-[10px] text-center inline-block">
                                        Tiket 🎫
                                    </a>
                                    @endif
                                </div>
                            </td>
                        </tr>
                        @empty
                        <tr>
                            <td colspan="7" class="py-8 text-center text-slate-500 italic">
                                Belum ada riwayat transaksi booking yang tersimpan.
                            </td>
                        </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>

    </div>
</section>
@endsection
