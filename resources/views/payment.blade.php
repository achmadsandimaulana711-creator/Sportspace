@extends('layouts.app')

@section('title', 'Pembayaran Lapangan - SportSpace')

@section('content')
<section class="py-12 bg-slate-950 min-h-screen flex items-center">
    <div class="max-w-3xl mx-auto px-4 sm:px-6 lg:px-8 w-full">
        
        <!-- Payment Container -->
        <div class="bg-slate-900 border border-slate-800 rounded-3xl overflow-hidden shadow-2xl">
            
            <!-- Payment Header -->
            <div class="p-6 sm:p-8 bg-slate-900 border-b border-slate-800 flex flex-col sm:flex-row items-start sm:items-center justify-between gap-4">
                <div>
                    <div class="text-[10px] text-emerald-400 font-extrabold uppercase tracking-widest">Transaksi Pending</div>
                    <h1 class="text-xl sm:text-2xl font-black text-white mt-1">Pembayaran Digital</h1>
                </div>
                <div class="bg-slate-950 border border-slate-800 px-4 py-2 rounded-2xl flex items-center gap-3">
                    <span class="w-2.5 h-2.5 rounded-full bg-amber-500 animate-ping"></span>
                    <div class="text-xs">
                        <span class="text-slate-500">Sisa Waktu:</span>
                        <span id="countdown_timer" class="font-extrabold text-white ml-1">15:00</span>
                    </div>
                </div>
            </div>

            <!-- Booking Summary Card -->
            <div class="p-6 sm:p-8 bg-slate-950/40 border-b border-slate-800 space-y-4">
                <div class="flex justify-between items-center">
                    <div>
                        <div class="text-[10px] text-slate-500 uppercase font-bold tracking-wider">Kode Booking</div>
                        <div class="text-base font-extrabold text-white mt-0.5">#{{ $booking->booking_code }}</div>
                    </div>
                    <div class="text-right">
                        <div class="text-[10px] text-slate-500 uppercase font-bold tracking-wider">Total Tagihan</div>
                        <div class="text-lg font-black text-emerald-400 mt-0.5">Rp {{ number_format($booking->total_price, 0, ',', '.') }}</div>
                    </div>
                </div>

                <div class="grid grid-cols-1 sm:grid-cols-2 gap-4 pt-2 text-xs text-slate-300">
                    <div class="space-y-1.5">
                        <div class="text-slate-500">Nama Pemesan:</div>
                        <div class="font-bold text-white">{{ $booking->customer_name }}</div>
                        <div class="text-slate-500">Venue & Lapangan:</div>
                        <div class="font-bold text-white">{{ $booking->court->venue->name }} - {{ $booking->court->name }}</div>
                    </div>
                    <div class="space-y-1.5">
                        <div class="text-slate-500">Waktu Jadwal:</div>
                        <div class="font-bold text-white">
                            📅 {{ \Carbon\Carbon::parse($booking->booking_date)->translatedFormat('l, d F Y') }} <br>
                            ⏰ {{ substr($booking->start_time, 0, 5) }} - {{ substr($booking->end_time, 0, 5) }} WIB
                        </div>
                    </div>
                </div>
            </div>

            <!-- Payment Form -->
            <form action="{{ route('payment.confirm', $booking->booking_code) }}" method="POST" class="p-6 sm:p-8 space-y-6">
                @csrf
                
                <div class="space-y-4">
                    <label class="text-xs text-slate-400 uppercase tracking-wider font-bold block">Pilih Metode Pembayaran</label>
                    
                    <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                        <!-- GoPay -->
                        <label class="relative flex items-center justify-between p-4 bg-slate-950 border border-slate-800 rounded-2xl cursor-pointer hover:border-emerald-500/50 transition-colors">
                            <input type="radio" name="payment_method" value="GoPay" checked onclick="showChannelDetails('gopay')" class="peer absolute right-4 top-4 text-emerald-500 focus:ring-emerald-500">
                            <div class="flex items-center gap-3">
                                <span class="w-10 h-10 rounded-xl bg-emerald-500/10 flex items-center justify-center text-xl">📱</span>
                                <div>
                                    <div class="font-extrabold text-sm text-white">GoPay / QRIS</div>
                                    <div class="text-[10px] text-slate-500 font-semibold mt-0.5">Otomatis Terverifikasi</div>
                                </div>
                            </div>
                        </label>

                        <!-- OVO / DANA -->
                        <label class="relative flex items-center justify-between p-4 bg-slate-950 border border-slate-800 rounded-2xl cursor-pointer hover:border-emerald-500/50 transition-colors">
                            <input type="radio" name="payment_method" value="DANA" onclick="showChannelDetails('dana')" class="peer absolute right-4 top-4 text-emerald-500 focus:ring-emerald-500">
                            <div class="flex items-center gap-3">
                                <span class="w-10 h-10 rounded-xl bg-emerald-500/10 flex items-center justify-center text-xl">💸</span>
                                <div>
                                    <div class="font-extrabold text-sm text-white">DANA / OVO</div>
                                    <div class="text-[10px] text-slate-500 font-semibold mt-0.5">E-Wallet Instant</div>
                                </div>
                            </div>
                        </label>

                        <!-- BCA Virtual Account -->
                        <label class="relative flex items-center justify-between p-4 bg-slate-950 border border-slate-800 rounded-2xl cursor-pointer hover:border-emerald-500/50 transition-colors">
                            <input type="radio" name="payment_method" value="BCA Virtual Account" onclick="showChannelDetails('bca')" class="peer absolute right-4 top-4 text-emerald-500 focus:ring-emerald-500">
                            <div class="flex items-center gap-3">
                                <span class="w-10 h-10 rounded-xl bg-emerald-500/10 flex items-center justify-center text-xl">🏦</span>
                                <div>
                                    <div class="font-extrabold text-sm text-white">BCA Virtual Account</div>
                                    <div class="text-[10px] text-slate-500 font-semibold mt-0.5">Konfirmasi Otomatis</div>
                                </div>
                            </div>
                        </label>

                        <!-- Mandiri VA -->
                        <label class="relative flex items-center justify-between p-4 bg-slate-950 border border-slate-800 rounded-2xl cursor-pointer hover:border-emerald-500/50 transition-colors">
                            <input type="radio" name="payment_method" value="Mandiri Virtual Account" onclick="showChannelDetails('mandiri')" class="peer absolute right-4 top-4 text-emerald-500 focus:ring-emerald-500">
                            <div class="flex items-center gap-3">
                                <span class="w-10 h-10 rounded-xl bg-emerald-500/10 flex items-center justify-center text-xl">🏛️</span>
                                <div>
                                    <div class="font-extrabold text-sm text-white">Mandiri Transfer</div>
                                    <div class="text-[10px] text-slate-500 font-semibold mt-0.5">Konfirmasi Manual / Auto</div>
                                </div>
                            </div>
                        </label>
                    </div>
                </div>

                <!-- Dynamic Payment Instructions Area -->
                <div class="bg-slate-950 rounded-2xl border border-slate-800 p-6">
                    
                    <!-- GoPay Channel (Selected by default) -->
                    <div id="channel_gopay" class="flex flex-col sm:flex-row items-center gap-6 justify-center">
                        <div class="bg-white p-2.5 rounded-xl">
                            <!-- Simulated QR Code SVG -->
                            <svg class="w-32 h-32 text-slate-950" viewBox="0 0 100 100" fill="currentColor">
                                <rect x="0" y="0" width="30" height="30" />
                                <rect x="3" y="3" width="24" height="24" fill="white" />
                                <rect x="8" y="8" width="14" height="14" />
                                <rect x="70" y="0" width="30" height="30" />
                                <rect x="73" y="3" width="24" height="24" fill="white" />
                                <rect x="78" y="78" width="14" height="14" fill="white" />
                                <rect x="0" y="70" width="30" height="30" />
                                <rect x="3" y="73" width="24" height="24" fill="white" />
                                <rect x="8" y="78" width="14" height="14" />
                                <rect x="40" y="20" width="15" height="15" />
                                <rect x="55" y="45" width="10" height="10" />
                                <rect x="30" y="60" width="20" height="10" />
                                <rect x="60" y="70" width="10" height="15" />
                            </svg>
                        </div>
                        <div class="space-y-2 text-center sm:text-left max-w-sm">
                            <h4 class="font-extrabold text-sm text-white">Pembayaran via GoPay / QRIS</h4>
                            <p class="text-xs text-slate-400 leading-relaxed">
                                Silakan buka aplikasi GoPay, OVO, DANA, LinkAja, atau aplikasi M-Banking Anda, pilih scan QR code, lalu scan gambar QRIS di atas untuk melakukan transfer.
                            </p>
                        </div>
                    </div>

                    <!-- DANA / OVO Channel -->
                    <div id="channel_dana" class="hidden flex-col items-center space-y-4 justify-center py-4">
                        <div class="space-y-1.5 w-full max-w-xs">
                            <label class="text-[10px] text-slate-400 font-bold uppercase tracking-wider">Masukkan Nomor HP DANA / OVO</label>
                            <input type="text" placeholder="Contoh: 081234567890" value="{{ $booking->customer_phone }}" class="w-full bg-slate-900 border border-slate-800 rounded-xl px-4 py-2.5 text-xs text-slate-200 focus:border-emerald-500 focus:ring-1 focus:ring-emerald-500 outline-none">
                        </div>
                        <p class="text-xs text-slate-400 text-center max-w-sm">
                            Setelah klik bayar, kami akan mengirimkan push notification tagihan pembayaran langsung ke aplikasi DANA/OVO di handphone Anda.
                        </p>
                    </div>

                    <!-- BCA Virtual Account Channel -->
                    <div id="channel_bca" class="hidden flex-col items-center space-y-4 justify-center py-4 text-center">
                        <div class="space-y-1">
                            <div class="text-[10px] text-slate-500 uppercase tracking-widest font-bold">Nomor Virtual Account</div>
                            <div class="text-xl font-black text-emerald-400 tracking-wider">80777{{ $booking->customer_phone }}</div>
                        </div>
                        <p class="text-xs text-slate-400 max-w-sm leading-relaxed">
                            Salin nomor Virtual Account BCA di atas. Lakukan pembayaran melalui m-BCA, KlikBCA, atau ATM BCA terdekat dengan nominal tagihan yang sesuai.
                        </p>
                    </div>

                    <!-- Mandiri VA Channel -->
                    <div id="channel_mandiri" class="hidden flex-col items-center space-y-4 justify-center py-4 text-center">
                        <div class="space-y-1">
                            <div class="text-[10px] text-slate-500 uppercase tracking-widest font-bold">Nomor Rekening Mandiri</div>
                            <div class="text-xl font-black text-emerald-400 tracking-wider">123-00-9876543-1</div>
                        </div>
                        <p class="text-xs text-slate-400 max-w-sm leading-relaxed">
                            Transfer bank secara manual ke rekening Mandiri atas nama **SportSpace Indonesia**. Lampirkan bukti transfer saat check-in di lokasi lapangan.
                        </p>
                    </div>

                </div>

                <!-- Submit Button -->
                <button type="submit" class="w-full py-4 rounded-xl bg-emerald-500 text-slate-950 font-extrabold text-sm tracking-wider uppercase hover:bg-emerald-400 transition-colors shadow-lg shadow-emerald-500/10">
                    Bayar Sekarang
                </button>
            </form>

        </div>

    </div>
</section>

<!-- Countdown & Interaction script -->
<script>
    // Timer Count Down
    let minutes = 15;
    let seconds = 0;
    const timerDisplay = document.getElementById('countdown_timer');

    const countdown = setInterval(() => {
        if (seconds === 0) {
            if (minutes === 0) {
                clearInterval(countdown);
                alert("Waktu pemesanan Anda telah habis. Silakan buat pemesanan baru.");
                window.location.href = "{{ route('booking') }}";
                return;
            }
            minutes--;
            seconds = 59;
        } else {
            seconds--;
        }

        const minStr = minutes < 10 ? '0' + minutes : minutes;
        const secStr = seconds < 10 ? '0' + seconds : seconds;
        timerDisplay.innerText = `${minStr}:${secStr}`;
    }, 1000);

    // Switch Payment Channel Info
    function showChannelDetails(channel) {
        // Hide all
        document.getElementById('channel_gopay').classList.add('hidden');
        document.getElementById('channel_dana').classList.add('hidden');
        document.getElementById('channel_bca').classList.add('hidden');
        document.getElementById('channel_mandiri').classList.add('hidden');

        // Show selected
        document.getElementById('channel_' + channel).classList.remove('hidden');
        document.getElementById('channel_' + channel).classList.add('flex');
    }
</script>
@endsection
