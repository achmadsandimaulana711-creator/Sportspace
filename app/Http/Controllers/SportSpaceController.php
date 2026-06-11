<?php

namespace App\Http\Controllers;

use App\Models\Venue;
use App\Models\Court;
use App\Models\Booking;
use Illuminate\Http\Request;
use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\DB;

class SportSpaceController extends Controller
{
    /**
     * Display the landing page.
     */
    public function index()
    {
        $venues = Venue::with('courts')->get();
        return view('welcome', compact('venues'));
    }

    /**
     * Display the booking portal.
     */
    public function bookingPage(Request $request)
    {
        $venues = Venue::with('courts')->get();
        $selectedVenueId = $request->query('venue_id');
        $selectedSport = $request->query('sport');

        return view('booking', compact('venues', 'selectedVenueId', 'selectedSport'));
    }

    /**
     * AJAX endpoint to check available slots for a court on a date.
     */
    public function checkSlots(Request $request)
    {
        $request->validate([
            'court_id' => 'required|exists:courts,id',
            'date' => 'required|date',
        ]);

        $courtId = $request->court_id;
        $date = $request->date;

        // Retrieve existing bookings for this court and date (excluding cancelled ones)
        $bookings = Booking::where('court_id', $courtId)
            ->where('booking_date', $date)
            ->where('payment_status', '!=', 'cancelled')
            ->get();

        // Standard hourly slots from 08:00 to 22:00 (14 slots total)
        $allSlots = [
            '08:00', '09:00', '10:00', '11:00', '12:00', '13:00', '14:00',
            '15:00', '16:00', '17:00', '18:00', '19:00', '20:00', '21:00'
        ];

        $slotsData = [];
        foreach ($allSlots as $slot) {
            $isBooked = false;
            $bookedBy = '';
            
            // Convert slot time to Carbon for comparison
            $slotTime = Carbon::createFromFormat('H:i', $slot);

            foreach ($bookings as $booking) {
                $startTime = Carbon::createFromFormat('H:i:s', $booking->start_time);
                $endTime = Carbon::createFromFormat('H:i:s', $booking->end_time);

                // A slot is booked if the slotTime falls within [start_time, end_time)
                if ($slotTime->equalTo($startTime) || ($slotTime->greaterThan($startTime) && $slotTime->lessThan($endTime))) {
                    $isBooked = true;
                    $bookedBy = $booking->customer_name;
                    break;
                }
            }

            $slotsData[] = [
                'time' => $slot,
                'available' => !$isBooked,
                'booked_by' => $bookedBy
            ];
        }

        return response()->json($slotsData);
    }

    /**
     * Store a new booking in the database.
     */
    public function storeBooking(Request $request)
    {
        $request->validate([
            'court_id' => 'required|exists:courts,id',
            'customer_name' => 'required|string|min:3|max:100',
            'customer_phone' => 'required|string|min:8|max:20',
            'customer_email' => 'required|email|max:100',
            'booking_date' => 'required|date|after_or_equal:today',
            'slots' => 'required|array|min:1',
            'slots.*' => 'string',
            'team_name' => 'nullable|string|max:100',
        ]);

        $court = Court::findOrFail($request->court_id);
        $date = $request->booking_date;
        $selectedSlots = $request->slots;

        // Sort slots chronologically to determine start and end times
        sort($selectedSlots);

        // Check availability for each selected slot
        $existingBookings = Booking::where('court_id', $court->id)
            ->where('booking_date', $date)
            ->where('payment_status', '!=', 'cancelled')
            ->get();

        foreach ($selectedSlots as $slot) {
            $slotTime = Carbon::createFromFormat('H:i', $slot);

            foreach ($existingBookings as $booking) {
                $startTime = Carbon::createFromFormat('H:i:s', $booking->start_time);
                $endTime = Carbon::createFromFormat('H:i:s', $booking->end_time);

                if ($slotTime->equalTo($startTime) || ($slotTime->greaterThan($startTime) && $slotTime->lessThan($endTime))) {
                    return back()->withErrors(['slots' => "Slot waktu $slot sudah dipesan oleh orang lain. Silakan pilih slot lain."])->withInput();
                }
            }
        }

        // Calculate total hours and price
        $hoursCount = count($selectedSlots);
        $totalPrice = $hoursCount * $court->price_per_hour;

        // Set start time and end time
        // E.g., if slots are ["18:00", "19:00"], start is 18:00, end is 20:00 (19:00 + 1 hour)
        $startStr = $selectedSlots[0];
        $endStr = Carbon::createFromFormat('H:i', end($selectedSlots))->addHour()->format('H:i');

        // Create booking code (e.g., SS482910)
        $bookingCode = 'SS' . strtoupper(substr(uniqid(), -6));

        $booking = Booking::create([
            'court_id' => $court->id,
            'booking_code' => $bookingCode,
            'customer_name' => $request->customer_name,
            'customer_phone' => $request->customer_phone,
            'customer_email' => $request->customer_email,
            'booking_date' => $date,
            'start_time' => $startStr . ':00',
            'end_time' => $endStr . ':00',
            'total_price' => $totalPrice,
            'payment_status' => 'pending',
            'team_name' => $request->team_name,
        ]);

        return redirect()->route('payment', $bookingCode);
    }

    /**
     * Display the payment page.
     */
    public function paymentPage($code)
    {
        $booking = Booking::with('court.venue')->where('booking_code', $code)->firstOrFail();
        
        // If already paid, redirect straight to the ticket
        if ($booking->payment_status === 'paid') {
            return redirect()->route('ticket', $code);
        }

        return view('payment', compact('booking'));
    }

    /**
     * Process payment simulation.
     */
    public function confirmPayment(Request $request, $code)
    {
        $request->validate([
            'payment_method' => 'required|string',
        ]);

        $booking = Booking::where('booking_code', $code)->firstOrFail();
        $booking->update([
            'payment_method' => $request->payment_method,
            'payment_status' => 'paid',
        ]);

        return redirect()->route('ticket', $code)->with('success', 'Pembayaran berhasil dilakukan!');
    }

    /**
     * Display the printable ticket.
     */
    public function ticketPage($code)
    {
        $booking = Booking::with('court.venue')->where('booking_code', $code)->firstOrFail();
        return view('ticket', compact('booking'));
    }

    /**
     * Admin Dashboard.
     */
    public function adminDashboard()
    {
        $bookings = Booking::with('court.venue')
            ->orderBy('booking_date', 'desc')
            ->orderBy('start_time', 'desc')
            ->get();

        $totalRevenue = Booking::where('payment_status', 'paid')->sum('total_price');
        $totalBookings = Booking::count();
        $paidCount = Booking::where('payment_status', 'paid')->count();
        $pendingCount = Booking::where('payment_status', 'pending')->count();
        $cancelledCount = Booking::where('payment_status', 'cancelled')->count();

        // Calculate booking metrics per sport
        $sportsStats = Booking::join('courts', 'bookings.court_id', '=', 'courts.id')
            ->select('courts.sport_type', DB::raw('count(bookings.id) as count'))
            ->groupBy('courts.sport_type')
            ->get()
            ->pluck('count', 'sport_type')
            ->toArray();

        // Normalize sports stats to include all types
        $allSports = ['futsal', 'badminton', 'basket', 'gym', 'tenis'];
        foreach ($allSports as $sport) {
            if (!isset($sportsStats[$sport])) {
                $sportsStats[$sport] = 0;
            }
        }

        return view('admin', compact(
            'bookings',
            'totalRevenue',
            'totalBookings',
            'paidCount',
            'pendingCount',
            'cancelledCount',
            'sportsStats'
        ));
    }

    /**
     * Update booking status from admin panel.
     */
    public function updateBookingStatus(Request $request, $id)
    {
        $request->validate([
            'status' => 'required|in:pending,paid,cancelled',
        ]);

        $booking = Booking::findOrFail($id);
        $booking->update([
            'payment_status' => $request->status,
        ]);

        return back()->with('success', 'Status booking #' . $booking->booking_code . ' berhasil diupdate.');
    }
}
