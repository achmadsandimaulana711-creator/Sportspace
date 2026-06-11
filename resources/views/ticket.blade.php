@extends('layouts.app')

@section('title', 'Tiket Booking #' . $booking->booking_code . ' - SportSpace')

@section('content')
<!-- Custom print styling -->
<style>
    @media print {
        header, footer, .no-print {
            display: none !important;
        }
        body {
            background: white !important;
            color: black !important;
        }
        .print-card {
            border: 2px solid #71a7eeff !important;
            background: white !important;
            box-shadow: none !important;
            color: black !important;
            max-width: 100% !important;
            margin: 0 !important;
        }
        .print-text {
            color: black !important;
        }
        .print-label {
            color: #4a5568 !important;
        }
    }
</style>

<section class="py-12 bg-slate-950 min-h-screen flex items-center no-print">
    <div class="max-w-2xl mx-auto px-4 sm:px-6 lg:px-8 w-full space-y-6">
        
        <!-- Toast Success Notification -->
        @if(session('success'))
        <div class="bg-emerald-500/10 border border-emerald-500/30 rounded-2xl p-4 flex items-center gap-3 text-emerald-400 text-sm">
            <span class="w-6 h-6 rounded-full bg-emerald-500 text-slate-950 flex items-center justify-center font-bold">✓</span>
            <div>
                <span class="font-bold">Pembayaran Berhasil!</span> Tiket check-in Anda siap digunakan.
            </div>
        </div>
        @endif

        <!-- Ticket Card -->
        <div class="bg-slate-900 border border-slate-800 rounded-3xl overflow-hidden shadow-2xl print-card">
            
            <!-- Ticket Top Badge -->
            <div class="bg-emerald-500 text-slate-950 p-6 text-center space-y-1 relative">
                <div class="absolute -left-3 top-1/2 -translate-y-1/2 w-6 h-6 rounded-full bg-slate-950 no-print"></div>
                <div class="absolute -right-3 top-1/2 -translate-y-1/2 w-6 h-6 rounded-full bg-slate-950 no-print"></div>
                <div class="text-[10px] uppercase tracking-widest font-black opacity-80">E-TICKET CHECK-IN PASS</div>
                <h1 class="text-2xl font-black">SPORTSPACE BOOKING</h1>
            </div>

            <!-- Main Ticket Body -->
            <div class="p-8 space-y-8 relative">
                <!-- Ticket details grid -->
                <div class="grid grid-cols-1 sm:grid-cols-2 gap-6 pb-6 border-b border-slate-800/80 border-dashed relative">
                    <div class="space-y-4">
                        <div>
                            <div class="text-[10px] text-slate-500 uppercase font-bold tracking-wider print-label">Kode Booking</div>
                            <div class="text-lg font-black text-white print-text">#{{ $booking->booking_code }}</div>
                        </div>
                        <div>
                            <div class="text-[10px] text-slate-500 uppercase font-bold tracking-wider print-label">Nama Pemesan</div>
                            <div class="text-sm font-bold text-white print-text">{{ $booking->customer_name }}</div>
                        </div>
                        <div>
                            <div class="text-[10px] text-slate-500 uppercase font-bold tracking-wider print-label">Kontak Pemesan</div>
                            <div class="text-xs text-slate-300 print-text">{{ $booking->customer_phone }} | {{ $booking->customer_email }}</div>
                        </div>
                        @if($booking->team_name)
                        <div>
                            <div class="text-[10px] text-slate-500 uppercase font-bold tracking-wider print-label">Tim / Klub</div>
                            <div class="text-xs font-bold text-emerald-400 print-text">{{ $booking->team_name }}</div>
                        </div>
                        @endif
                    </div>

                    <div class="space-y-4 sm:border-l sm:border-slate-850 sm:pl-6">
                        <div>
                            <div class="text-[10px] text-slate-500 uppercase font-bold tracking-wider print-label">Venue & Lapangan</div>
                            <div class="text-sm font-black text-white print-text">{{ $booking->court->venue->name }}</div>
                            <div class="text-xs text-emerald-400 font-semibold print-text mt-0.5">{{ $booking->court->name }} ({{ strtoupper($booking->court->sport_type) }})</div>
                        </div>
                        <div>
                            <div class="text-[10px] text-slate-500 uppercase font-bold tracking-wider print-label">Tanggal Bermain</div>
                            <div class="text-xs font-bold text-white print-text">{{ \Carbon\Carbon::parse($booking->booking_date)->translatedFormat('l, d F Y') }}</div>
                        </div>
                        <div>
                            <div class="text-[10px] text-slate-500 uppercase font-bold tracking-wider print-label">Jam Bermain</div>
                            <div class="text-sm font-extrabold text-emerald-400 print-text">{{ substr($booking->start_time, 0, 5) }} - {{ substr($booking->end_time, 0, 5) }} WIB</div>
                        </div>
                        <div>
                            <div class="text-[10px] text-slate-500 uppercase font-bold tracking-wider print-label">Metode Pembayaran</div>
                            <div class="text-xs font-bold text-slate-300 print-text">{{ $booking->payment_method }} - PAID</div>
                        </div>
                    </div>
                </div>

                <!-- QR Check-in & Notes -->
                <div class="flex flex-col sm:flex-row items-center gap-8 justify-center pt-2">
                    <div class="bg-white p-3 rounded-2xl">
                        <!-- Simulated QR Code SVG containing booking details -->
                        <svg class="w-32 h-32 text-slate-950" viewBox="0 0 100 100" fill="currentColor">
                            <rect x="0" y="0" width="30" height="30" />
                            <rect x="3" y="3" width="24" height="24" fill="white" />
                            <rect x="8" y="8" width="14" height="14" />
                            
                            <rect x="70" y="0" width="30" height="30" />
                            <rect x="73" y="3" width="24" height="24" fill="white" />
                            <rect x="78" y="78" width="14" height="14" />
                            
                            <rect x="0" y="70" width="30" height="30" />
                            <rect x="3" y="73" width="24" height="24" fill="white" />
                            <rect x="8" y="78" width="14" height="14" />

                            <rect x="45" y="10" width="5" height="10" />
                            <rect x="35" y="45" width="15" height="10" />
                            <rect x="55" y="60" width="10" height="15" />
                            <rect x="15" y="40" width="10" height="10" />
                            <rect x="80" y="45" width="10" height="10" />
                            <rect x="65" y="35" width="5" height="15" />
                        </svg>
                    </div>
                    
                    <div class="space-y-2 text-center sm:text-left max-w-xs">
                        <h4 class="font-extrabold text-sm text-white print-text">Panduan Check-in:</h4>
                        <ul class="text-xs text-slate-400 space-y-1 list-disc list-inside print-text">
                            <li class="print-text">Tunjukkan QR Code ini kepada petugas lapangan saat Anda tiba.</li>
                            <li class="print-text">Harap datang 10 menit sebelum waktu sewa dimulai.</li>
                            <li class="print-text">Gunakan sepatu olahraga yang sesuai dengan tipe lapangan.</li>
                        </ul>
                    </div>
                </div>

            </div>

            <!-- Footer Details -->
            <div class="bg-slate-950/60 p-4 border-t border-slate-800/50 flex items-center justify-between text-[10px] text-slate-500 font-semibold uppercase tracking-wider px-8 print-card">
                <span>SPORT CENTER OFFICIAL PASS</span>
                <span class="text-emerald-500">TERVERIFIKASI DIGITAL</span>
            </div>
        </div>

        <!-- Call-to-action buttons -->
        <div class="flex gap-4 no-print justify-center">
            <button onclick="window.print()" class="inline-flex items-center gap-2 px-6 py-3 rounded-xl bg-slate-900 border border-slate-800 text-white font-bold text-sm hover:bg-slate-800 transition-colors">
                🖨️ Cetak Tiket
            </button>
            <a href="{{ route('home') }}" class="inline-flex items-center gap-2 px-6 py-3 rounded-xl bg-emerald-500 text-slate-950 font-bold text-sm hover:bg-emerald-400 transition-colors">
                🏠 Kembali ke Home
            </a>
        </div>

    </div>
</section>

<!-- Standard Print Layout container visible during window.print() -->
<div class="hidden print:block max-w-2xl mx-auto p-4">
    <!-- Duplicate view just for clean printing on some browsers -->
    <div class="border-2 border-slate-200 rounded-3xl p-8 space-y-6">
        <div class="text-center pb-4 border-b-2 border-slate-200">
            <h1 class="text-xl font-bold">TIKET BOOKING SPORTSPACE</h1>
            <p class="text-xs text-slate-500">Official Check-in Pass</p>
        </div>
        
        <div class="grid grid-cols-2 gap-6 text-sm text-slate-700">
            <div>
                <p class="text-xs text-slate-400 font-semibold uppercase">Kode Booking</p>
                <p class="font-bold text-black text-lg">#{{ $booking->booking_code }}</p>
                
                <p class="text-xs text-slate-400 font-semibold uppercase mt-4">Nama Pemesan</p>
                <p class="font-bold text-black">{{ $booking->customer_name }}</p>
                
                <p class="text-xs text-slate-400 font-semibold uppercase mt-4">Waktu Main</p>
                <p class="font-bold text-black">{{ \Carbon\Carbon::parse($booking->booking_date)->translatedFormat('l, d F Y') }}</p>
                <p class="font-bold text-emerald-600">{{ substr($booking->start_time, 0, 5) }} - {{ substr($booking->end_time, 0, 5) }} WIB</p>
            </div>
            
            <div class="border-l border-slate-200 pl-6">
                <p class="text-xs text-slate-400 font-semibold uppercase">Lokasi & Lapangan</p>
                <p class="font-bold text-black">{{ $booking->court->venue->name }}</p>
                <p class="font-semibold text-emerald-600">{{ $booking->court->name }} ({{ strtoupper($booking->court->sport_type) }})</p>
                
                <p class="text-xs text-slate-400 font-semibold uppercase mt-4">Kontak Pemesan</p>
                <p class="text-black">{{ $booking->customer_phone }} | {{ $booking->customer_email }}</p>
                
                <p class="text-xs text-slate-400 font-semibold uppercase mt-4">Status</p>
                <p class="font-bold text-emerald-600">LUNAS / PAID</p>
            </div>
        </div>
        
        <div class="pt-6 border-t-2 border-slate-200 flex flex-col items-center space-y-2">
            <p class="text-xs text-slate-400">Scan QR Code ini di loket masuk lapangan:</p>
            <div class="bg-white p-2 border border-slate-200 rounded-xl">
                <!-- QR Code representation in print -->
                <svg class="w-24 h-24 text-black" viewBox="0 0 100 100" fill="currentColor">
                    <rect x="0" y="0" width="30" height="30" />
                    <rect x="3" y="3" width="24" height="24" fill="white" />
                    <rect x="8" y="8" width="14" height="14" />
                    <rect x="70" y="0" width="30" height="30" />
                    <rect x="73" y="3" width="24" height="24" fill="white" />
                    <rect x="78" y="78" width="14" height="14" />
                    <rect x="0" y="70" width="30" height="30" />
                    <rect x="3" y="73" width="24" height="24" fill="white" />
                    <rect x="8" y="78" width="14" height="14" />
                    <rect x="45" y="10" width="5" height="10" />
                    <rect x="35" y="45" width="15" height="10" />
                    <rect x="55" y="60" width="10" height="15" />
                    <rect x="15" y="40" width="10" height="10" />
                    <rect x="80" y="45" width="10" height="10" />
                </svg>
            </div>
        </div>
    </div>
</div>
@endsection
