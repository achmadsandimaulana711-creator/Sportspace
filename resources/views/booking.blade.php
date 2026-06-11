@extends('layouts.app')

@section('title', 'Pesan Lapangan - SportSpace')

@section('content')
<section class="py-12 bg-slate-950 min-h-screen">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 space-y-8">
        
        <!-- Page Title -->
        <div class="space-y-2 text-center md:text-left">
            <h1 class="text-3xl font-extrabold text-white">Sewa Lapangan Olahraga</h1>
            <p class="text-slate-400 text-sm">Pilih lokasi, tentukan jadwal, lakukan pembayaran, dan lapangan siap digunakan.</p>
        </div>

        @if ($errors->any())
        <div class="bg-red-500/10 border border-red-500/30 rounded-2xl p-4 text-red-400 text-sm max-w-4xl mx-auto space-y-1">
            <div class="font-bold">Terjadi Kesalahan:</div>
            <ul class="list-disc list-inside">
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
        @endif

        <div class="grid grid-cols-1 lg:grid-cols-12 gap-8 items-start">
            
            <!-- Step Selection Panel (Left Column) -->
            <div class="lg:col-span-8 space-y-6">
                
                <!-- STEP 1: Pilih Lokasi & Cabang Olahraga -->
                <div class="bg-slate-900 border border-slate-800 rounded-2xl p-6 space-y-6">
                    <div class="flex items-center gap-3 border-b border-slate-800 pb-4">
                        <span class="w-8 h-8 rounded-lg bg-emerald-500 text-slate-950 flex items-center justify-center font-bold">1</span>
                        <h2 class="text-lg font-bold text-white">Pilih Lokasi & Olahraga</h2>
                    </div>

                    <div class="grid grid-cols-1 sm:grid-cols-2 gap-6">
                        <!-- Venue Selector -->
                        <div class="space-y-2">
                            <label for="venue_selector" class="text-xs text-slate-400 uppercase tracking-wider font-bold">Pilih Venue / Lokasi</label>
                            <select id="venue_selector" onchange="onVenueChange()" class="w-full bg-slate-950 border border-slate-800 rounded-xl px-4 py-3 text-sm text-slate-200 focus:border-emerald-500 focus:ring-1 focus:ring-emerald-500 outline-none">
                                <option value="">-- Pilih Lokasi --</option>
                                @foreach($venues as $venue)
                                    <option value="{{ $venue->id }}" {{ (isset($selectedVenueId) && $selectedVenueId == $venue->id) ? 'selected' : '' }}>
                                        {{ $venue->name }} ({{ $venue->city }})
                                    </option>
                                @endforeach
                            </select>
                        </div>

                        <!-- Sport Selector -->
                        <div class="space-y-2">
                            <label for="sport_selector" class="text-xs text-slate-400 uppercase tracking-wider font-bold">Kategori Olahraga</label>
                            <select id="sport_selector" onchange="onSportChange()" class="w-full bg-slate-950 border border-slate-800 rounded-xl px-4 py-3 text-sm text-slate-200 focus:border-emerald-500 focus:ring-1 focus:ring-emerald-500 outline-none">
                                <option value="">-- Semua Olahraga --</option>
                                <option value="futsal" {{ (isset($selectedSport) && $selectedSport === 'futsal') ? 'selected' : '' }}>Futsal</option>
                                <option value="badminton" {{ (isset($selectedSport) && $selectedSport === 'badminton') ? 'selected' : '' }}>Badminton</option>
                                <option value="basket" {{ (isset($selectedSport) && $selectedSport === 'basket') ? 'selected' : '' }}>Basket</option>
                                <option value="gym" {{ (isset($selectedSport) && $selectedSport === 'gym') ? 'selected' : '' }}>Gym</option>
                                <option value="tenis" {{ (isset($selectedSport) && $selectedSport === 'tenis') ? 'selected' : '' }}>Tenis</option>
                            </select>
                        </div>
                    </div>
                </div>

                <!-- STEP 2: Pilih Lapangan & Tanggal -->
                <div class="bg-slate-900 border border-slate-800 rounded-2xl p-6 space-y-6" id="step_2_container">
                    <div class="flex items-center gap-3 border-b border-slate-800 pb-4">
                        <span class="w-8 h-8 rounded-lg bg-emerald-500 text-slate-950 flex items-center justify-center font-bold">2</span>
                        <h2 class="text-lg font-bold text-white">Pilih Lapangan & Tanggal</h2>
                    </div>

                    <div class="grid grid-cols-1 sm:grid-cols-2 gap-6">
                        <!-- Court Selector -->
                        <div class="space-y-2">
                            <label for="court_selector" class="text-xs text-slate-400 uppercase tracking-wider font-bold">Pilih Lapangan</label>
                            <select id="court_selector" onchange="onCourtChange()" class="w-full bg-slate-950 border border-slate-800 rounded-xl px-4 py-3 text-sm text-slate-200 focus:border-emerald-500 focus:ring-1 focus:ring-emerald-500 outline-none">
                                <option value="">-- Pilih Lapangan --</option>
                            </select>
                        </div>

                        <!-- Date Picker -->
                        <div class="space-y-2">
                            <label for="date_picker" class="text-xs text-slate-400 uppercase tracking-wider font-bold">Tanggal Main</label>
                            <input type="date" id="date_picker" min="{{ date('Y-m-d') }}" value="{{ date('Y-m-d') }}" onchange="onDateChange()" class="w-full bg-slate-950 border border-slate-800 rounded-xl px-4 py-3 text-sm text-slate-200 focus:border-emerald-500 focus:ring-1 focus:ring-emerald-500 outline-none">
                        </div>
                    </div>
                </div>

                <!-- STEP 3: Pilih Jam Main (Realtime Slots Grid) -->
                <div class="bg-slate-900 border border-slate-800 rounded-2xl p-6 space-y-6 hidden" id="slots_container">
                    <div class="flex items-center justify-between border-b border-slate-800 pb-4">
                        <div class="flex items-center gap-3">
                            <span class="w-8 h-8 rounded-lg bg-emerald-500 text-slate-950 flex items-center justify-center font-bold">3</span>
                            <h2 class="text-lg font-bold text-white">Pilih Slot Waktu (1 Jam / Slot)</h2>
                        </div>
                        <div class="flex items-center gap-4 text-xs font-semibold">
                            <div class="flex items-center gap-1.5">
                                <span class="w-3.5 h-3.5 rounded bg-slate-800 border border-slate-700"></span>
                                <span class="text-slate-400">Tersedia</span>
                            </div>
                            <div class="flex items-center gap-1.5">
                                <span class="w-3.5 h-3.5 rounded bg-red-500/10 border border-red-500/30"></span>
                                <span class="text-red-400">Dipesan</span>
                            </div>
                            <div class="flex items-center gap-1.5">
                                <span class="w-3.5 h-3.5 rounded bg-emerald-500"></span>
                                <span class="text-emerald-400">Pilihanmu</span>
                            </div>
                        </div>
                    </div>

                    <!-- Loader -->
                    <div id="slots_loader" class="py-12 flex flex-col items-center justify-center space-y-4">
                        <div class="w-8 h-8 border-4 border-emerald-500 border-t-transparent rounded-full animate-spin"></div>
                        <p class="text-xs text-slate-500 font-semibold tracking-wider uppercase">Memuat Jadwal Realtime...</p>
                    </div>

                    <!-- Slots Grid -->
                    <div id="slots_grid" class="grid grid-cols-2 sm:grid-cols-4 lg:grid-cols-7 gap-3 hidden">
                        <!-- Filled by JS -->
                    </div>
                </div>

            </div>

            <!-- Booking Summary & Client Details (Right Column) -->
            <div class="lg:col-span-4 bg-slate-900 border border-slate-800 rounded-2xl p-6 space-y-6 sticky top-24 shadow-xl">
                <h2 class="text-lg font-bold text-white border-b border-slate-800 pb-4">Ringkasan Pemesanan</h2>
                
                <!-- Info Summary -->
                <div class="space-y-3 text-sm text-slate-300">
                    <div class="flex justify-between">
                        <span class="text-slate-500">Lokasi:</span>
                        <span class="font-semibold text-white text-right" id="summary_venue">-</span>
                    </div>
                    <div class="flex justify-between">
                        <span class="text-slate-500">Lapangan:</span>
                        <span class="font-semibold text-white text-right" id="summary_court">-</span>
                    </div>
                    <div class="flex justify-between">
                        <span class="text-slate-500">Tanggal:</span>
                        <span class="font-semibold text-white" id="summary_date">-</span>
                    </div>
                    <div class="flex justify-between">
                        <span class="text-slate-500">Durasi:</span>
                        <span class="font-semibold text-white" id="summary_duration">0 Jam</span>
                    </div>
                    <div class="flex flex-col pt-2 border-t border-slate-800">
                        <span class="text-slate-500">Jam Terpilih:</span>
                        <div class="flex flex-wrap gap-1 mt-1.5" id="summary_slots">
                            <span class="text-xs text-slate-500 italic">Belum ada jam dipilih</span>
                        </div>
                    </div>
                </div>

                <!-- Price Band -->
                <div class="bg-slate-950 rounded-xl p-4 border border-slate-800 flex justify-between items-center">
                    <div>
                        <div class="text-[10px] text-slate-500 uppercase tracking-widest font-bold">Total Harga</div>
                        <div class="text-emerald-400 font-black text-xl mt-0.5" id="summary_price">Rp 0</div>
                    </div>
                    <div class="text-right text-[10px] text-slate-500" id="summary_rate">
                        -
                    </div>
                </div>

                <!-- Client Form (Submits to Controller) -->
                <form action="{{ route('booking.store') }}" method="POST" id="booking_form" onsubmit="return validateForm(event)" class="space-y-4">
                    @csrf
                    <!-- Hidden fields filled by JS -->
                    <input type="hidden" name="court_id" id="form_court_id">
                    <input type="hidden" name="booking_date" id="form_booking_date">
                    <div id="form_slots_container"></div>

                    <div class="space-y-1.5">
                        <label for="customer_name" class="text-[10px] text-slate-400 uppercase tracking-wider font-bold">Nama Lengkap</label>
                        <input type="text" name="customer_name" id="customer_name" required placeholder="Contoh: Ahmad Fauzi" class="w-full bg-slate-950 border border-slate-800 rounded-xl px-4 py-2.5 text-xs text-slate-200 focus:border-emerald-500 focus:ring-1 focus:ring-emerald-500 outline-none">
                    </div>

                    <div class="space-y-1.5">
                        <label for="customer_phone" class="text-[10px] text-slate-400 uppercase tracking-wider font-bold">No. WhatsApp</label>
                        <input type="text" name="customer_phone" id="customer_phone" required placeholder="Contoh: 081234567890" class="w-full bg-slate-950 border border-slate-800 rounded-xl px-4 py-2.5 text-xs text-slate-200 focus:border-emerald-500 focus:ring-1 focus:ring-emerald-500 outline-none">
                    </div>

                    <div class="space-y-1.5">
                        <label for="customer_email" class="text-[10px] text-slate-400 uppercase tracking-wider font-bold">Alamat Email</label>
                        <input type="email" name="customer_email" id="customer_email" required placeholder="Contoh: ahmad@gmail.com" class="w-full bg-slate-950 border border-slate-800 rounded-xl px-4 py-2.5 text-xs text-slate-200 focus:border-emerald-500 focus:ring-1 focus:ring-emerald-500 outline-none">
                    </div>

                    <div class="space-y-1.5">
                        <label for="team_name" class="text-[10px] text-slate-400 uppercase tracking-wider font-bold">Nama Tim / Klub <span class="text-slate-600 font-normal">(Opsional)</span></label>
                        <input type="text" name="team_name" id="team_name" placeholder="Contoh: T-Rex FC" class="w-full bg-slate-950 border border-slate-800 rounded-xl px-4 py-2.5 text-xs text-slate-200 focus:border-emerald-500 focus:ring-1 focus:ring-emerald-500 outline-none">
                 
                      <div class="space-y-1.5">
                        <label for="customer_jenis_kelamin" class="text-[10px] text-slate-400 uppercase tracking-wider font-bold">Jenis kelamin</label>
                        <input type="text" name="customer_jenis_kelamin" id="customer_jenis_kelamin" placeholder="Contoh: Pria / Wanita" class="w-full bg-slate-950 border border-slate-800 rounded-xl px-4 py-2.5 text-xs text-slate-200 focus:border-emerald-500 focus:ring-1 focus:ring-emerald-500 outline-none">
                    </div>

                    <!-- Submit Button -->
                    <button type="submit" id="submit_btn" disabled class="w-full py-3.5 rounded-xl bg-slate-800 text-slate-500 font-bold text-sm tracking-wider uppercase cursor-not-allowed transition-all">
                        Lanjut Pembayaran
                    </button>
                </form>
            </div>

        </div>

    </div>
</section>

<!-- Frontend Logic -->
<script>
    // Injected venues database
    const venues = @json($venues);
    let selectedVenue = null;
    let selectedCourt = null;
    let selectedSlots = [];

    // On Load
    document.addEventListener("DOMContentLoaded", () => {
        // Pre-handle inputs from URL query if existing
        const venueSelector = document.getElementById('venue_selector');
        if (venueSelector.value) {
            onVenueChange();
        }
    });

    // Handle Venue Selector Change
    function onVenueChange() {
        const venueId = document.getElementById('venue_selector').value;
        const courtSelector = document.getElementById('court_selector');
        
        // Reset selections
        selectedVenue = null;
        selectedCourt = null;
        selectedSlots = [];
        updateSummary();
        
        courtSelector.innerHTML = '<option value="">-- Pilih Lapangan --</option>';
        document.getElementById('slots_container').classList.add('hidden');

        if (!venueId) return;

        selectedVenue = venues.find(v => v.id == venueId);
        
        // Filter courts by sport if sport is chosen
        const sport = document.getElementById('sport_selector').value;
        let courts = selectedVenue.courts;
        if (sport) {
            courts = courts.filter(c => c.sport_type === sport);
        }

        courts.forEach(court => {
            const option = document.createElement('option');
            option.value = court.id;
            option.text = `${court.name} (${court.sport_type.toUpperCase()} - Rp ${court.price_per_hour.toLocaleString('id-ID')}/jam)`;
            courtSelector.appendChild(option);
        });

        // Trigger preselection if any query
        const urlParams = new URLSearchParams(window.location.search);
        const preSelectedSport = urlParams.get('sport');
        if (preSelectedSport && !document.getElementById('sport_selector').value) {
            document.getElementById('sport_selector').value = preSelectedSport;
            onSportChange();
        }
    }

    // Handle Sport Selector Change
    function onSportChange() {
        onVenueChange();
    }

    // Handle Court Selector Change
    function onCourtChange() {
        const courtId = document.getElementById('court_selector').value;
        selectedSlots = [];
        selectedCourt = null;
        updateSummary();

        if (!courtId) {
            document.getElementById('slots_container').classList.add('hidden');
            return;
        }

        selectedCourt = selectedVenue.courts.find(c => c.id == courtId);
        document.getElementById('slots_container').classList.remove('hidden');
        
        fetchTimeSlots();
    }

    // Handle Date Change
    function onDateChange() {
        if (selectedCourt) {
            selectedSlots = [];
            updateSummary();
            fetchTimeSlots();
        }
    }

    // Fetch Realtime Slots via AJAX
    function fetchTimeSlots() {
        const courtId = selectedCourt.id;
        const dateStr = document.getElementById('date_picker').value;
        
        const loader = document.getElementById('slots_loader');
        const grid = document.getElementById('slots_grid');
        
        loader.classList.remove('hidden');
        grid.classList.add('hidden');

        fetch(`{{ route('booking.slots') }}?court_id=${courtId}&date=${dateStr}`)
            .then(res => res.json())
            .then(data => {
                loader.classList.add('hidden');
                grid.classList.remove('hidden');
                
                renderSlots(data);
            })
            .catch(err => {
                console.error("Gagal memuat slot jadwal: ", err);
                alert("Gagal memuat jadwal realtime. Silakan muat ulang halaman.");
            });
    }

    // Render Slots Grid
    function renderSlots(slots) {
        const grid = document.getElementById('slots_grid');
        grid.innerHTML = '';

        slots.forEach(slot => {
            const btn = document.createElement('button');
            btn.type = 'button';
            btn.className = 'flex flex-col items-center justify-center p-3 rounded-xl border text-center transition-all duration-200 ';
            
            const timeLabel = document.createElement('span');
            timeLabel.className = 'font-bold text-sm';
            timeLabel.innerText = slot.time;
            btn.appendChild(timeLabel);

            if (slot.available) {
                btn.classList.add('bg-slate-950', 'border-slate-800', 'hover:border-emerald-500', 'text-slate-200', 'hover:text-emerald-400', 'cursor-pointer');
                
                const statusLabel = document.createElement('span');
                statusLabel.className = 'text-[9px] text-slate-500 font-semibold mt-1 uppercase tracking-wider';
                statusLabel.innerText = 'Buka';
                btn.appendChild(statusLabel);

                // Add Click Handler
                btn.onclick = () => toggleSlot(slot.time, btn);
            } else {
                btn.classList.add('bg-red-500/5', 'border-red-500/20', 'text-red-400/70', 'cursor-not-allowed');
                btn.disabled = true;
                
                const statusLabel = document.createElement('span');
                statusLabel.className = 'text-[8px] text-red-400 font-semibold mt-1 uppercase tracking-wider';
                statusLabel.innerText = slot.booked_by ? slot.booked_by.substring(0, 8) + '..' : 'Booked';
                btn.appendChild(statusLabel);
            }

            grid.appendChild(btn);
        });
    }

    // Toggle Slot Selection
    function toggleSlot(time, element) {
        const index = selectedSlots.indexOf(time);
        
        if (index > -1) {
            // Remove
            selectedSlots.splice(index, 1);
            element.classList.remove('bg-emerald-500', 'text-slate-950', 'border-emerald-500');
            element.classList.add('bg-slate-950', 'text-slate-200', 'border-slate-800');
            element.querySelector('span:last-child').innerText = 'Buka';
            element.querySelector('span:last-child').classList.remove('text-slate-950');
            element.querySelector('span:last-child').classList.add('text-slate-500');
        } else {
            // Add
            selectedSlots.push(time);
            element.classList.remove('bg-slate-950', 'text-slate-200', 'border-slate-800');
            element.classList.add('bg-emerald-500', 'text-slate-950', 'border-emerald-500');
            element.querySelector('span:last-child').innerText = 'Dipilih';
            element.querySelector('span:last-child').classList.remove('text-slate-500');
            element.querySelector('span:last-child').classList.add('text-slate-950');
        }

        selectedSlots.sort();
        updateSummary();
    }

    // Update Summary Sidebar
    function updateSummary() {
        const summaryVenue = document.getElementById('summary_venue');
        const summaryCourt = document.getElementById('summary_court');
        const summaryDate = document.getElementById('summary_date');
        const summaryDuration = document.getElementById('summary_duration');
        const summarySlots = document.getElementById('summary_slots');
        const summaryPrice = document.getElementById('summary_price');
        const summaryRate = document.getElementById('summary_rate');
        const submitBtn = document.getElementById('submit_btn');

        if (selectedVenue && selectedCourt) {
            summaryVenue.innerText = selectedVenue.name;
            summaryCourt.innerText = selectedCourt.name;
            summaryDate.innerText = document.getElementById('date_picker').value;
            summaryRate.innerText = `Rp ${selectedCourt.price_per_hour.toLocaleString('id-ID')}/jam`;

            if (selectedSlots.length > 0) {
                summaryDuration.innerText = `${selectedSlots.length} Jam`;
                
                // Render chosen hours badges
                summarySlots.innerHTML = '';
                selectedSlots.forEach(slot => {
                    const badge = document.createElement('span');
                    badge.className = 'bg-emerald-500/10 border border-emerald-500/30 text-emerald-400 font-bold px-2 py-0.5 rounded-lg text-xs';
                    badge.innerText = slot;
                    summarySlots.appendChild(badge);
                });

                // Calculate price
                const total = selectedSlots.length * selectedCourt.price_per_hour;
                summaryPrice.innerText = `Rp ${total.toLocaleString('id-ID')}`;

                // Enable Submit
                submitBtn.disabled = false;
                submitBtn.classList.remove('bg-slate-800', 'text-slate-500', 'cursor-not-allowed');
                submitBtn.classList.add('bg-emerald-500', 'text-slate-950', 'hover:bg-emerald-400');
            } else {
                summaryDuration.innerText = '0 Jam';
                summarySlots.innerHTML = '<span class="text-xs text-slate-500 italic">Belum ada jam dipilih</span>';
                summaryPrice.innerText = 'Rp 0';
                
                submitBtn.disabled = true;
                submitBtn.classList.add('bg-slate-800', 'text-slate-500', 'cursor-not-allowed');
                submitBtn.classList.remove('bg-emerald-500', 'text-slate-950', 'hover:bg-emerald-400');
            }
        } else {
            summaryVenue.innerText = '-';
            summaryCourt.innerText = '-';
            summaryDate.innerText = '-';
            summaryDuration.innerText = '0 Jam';
            summarySlots.innerHTML = '<span class="text-xs text-slate-500 italic">Belum ada jam dipilih</span>';
            summaryPrice.innerText = 'Rp 0';
            summaryRate.innerText = '-';

            submitBtn.disabled = true;
            submitBtn.classList.add('bg-slate-800', 'text-slate-500', 'cursor-not-allowed');
            submitBtn.classList.remove('bg-emerald-500', 'text-slate-950', 'hover:bg-emerald-400');
        }
    }

    // Validate Form submission
    function validateForm(event) {
        if (!selectedCourt || selectedSlots.length === 0) {
            alert("Harap pilih lapangan dan minimal satu slot waktu bermain.");
            event.preventDefault();
            return false;
        }

        // Fill hidden inputs
        document.getElementById('form_court_id').value = selectedCourt.id;
        document.getElementById('form_booking_date').value = document.getElementById('date_picker').value;

        // Clean and fill slots inputs
        const slotsContainer = document.getElementById('form_slots_container');
        slotsContainer.innerHTML = '';
        selectedSlots.forEach(slot => {
            const input = document.createElement('input');
            input.type = 'hidden';
            input.name = 'slots[]';
            input.value = slot;
            slotsContainer.appendChild(input);
        });

        return true;
    }
</script>
@endsection
