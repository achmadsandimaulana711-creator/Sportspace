<?php

namespace Database\Seeders;

use App\Models\User;
use App\Models\Venue;
use App\Models\Court;
use App\Models\Booking;
use Illuminate\Database\Seeder;
use Illuminate\Support\Carbon;

class DatabaseSeeder extends Seeder
{
    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        // Admin User
        User::factory()->create([
            'name' => 'Admin SportSpace',
            'email' => 'admin@sportspace.com',
            'password' => bcrypt('password123'),
        ]);

        // Seed Venues
        $venues = [
            [
                'name' => 'Sport Center A',
                'address' => 'Jl. Pemuda No. 12, Rawamangun',
                'city' => 'Jakarta Timur',
                'description' => 'Sport center modern dengan fasilitas lapangan futsal vinyl premium dan lapangan badminton berstandar internasional.'
            ],
            [
                'name' => 'Sport Center B',
                'address' => 'Jl. Asia Afrika No. 8, Senayan',
                'city' => 'Jakarta Pusat',
                'description' => 'Terletak di jantung kota, menyediakan lapangan basket indoor ber-AC dan futsal rumput sintetis berkualitas tinggi.'
            ],
            [
                'name' => 'Sport Center C',
                'address' => 'Jl. Boulevard Raya Blok WA2, Kelapa Gading',
                'city' => 'Jakarta Utara',
                'description' => 'Spesialis lapangan badminton dengan karpet standar BWF dan pencahayaan anti-silau.'
            ],
            [
                'name' => 'Sport Center D',
                'address' => 'Jl. Metro Pondok Indah No. 5, Pondok Indah',
                'city' => 'Jakarta Selatan',
                'description' => 'Menyediakan lapangan tenis outdoor berlantai beton halus dan area gym dengan alat terlengkap.'
            ],
            [
                'name' => 'Sport Center E',
                'address' => 'Jl. Letjen S. Parman No. 28, Slipi',
                'city' => 'Jakarta Barat',
                'description' => 'Fasilitas premium dengan tribun penonton, shower room air panas, dan kantin olahraga yang nyaman.'
            ]
        ];

        $venueModels = [];
        foreach ($venues as $v) {
            $venueModels[] = Venue::create($v);
        }

        // Seed Courts for Venues
        // Sport Center A
        $c1 = Court::create([
            'venue_id' => $venueModels[0]->id,
            'name' => 'Futsal Vinyl 1',
            'sport_type' => 'futsal',
            'price_per_hour' => 120000,
        ]);
        $c2 = Court::create([
            'venue_id' => $venueModels[0]->id,
            'name' => 'Badminton Karpet A',
            'sport_type' => 'badminton',
            'price_per_hour' => 60000,
        ]);

        // Sport Center B
        $c3 = Court::create([
            'venue_id' => $venueModels[1]->id,
            'name' => 'Futsal Rumput B1',
            'sport_type' => 'futsal',
            'price_per_hour' => 110000,
        ]);
        $c4 = Court::create([
            'venue_id' => $venueModels[1]->id,
            'name' => 'Basketball Indoor',
            'sport_type' => 'basket',
            'price_per_hour' => 90000,
        ]);

        // Sport Center C
        $c5 = Court::create([
            'venue_id' => $venueModels[2]->id,
            'name' => 'Badminton BWF 1',
            'sport_type' => 'badminton',
            'price_per_hour' => 55000,
        ]);
        $c6 = Court::create([
            'venue_id' => $venueModels[2]->id,
            'name' => 'Badminton BWF 2',
            'sport_type' => 'badminton',
            'price_per_hour' => 55000,
        ]);

        // Sport Center D
        $c7 = Court::create([
            'venue_id' => $venueModels[3]->id,
            'name' => 'Tennis Hardcourt 1',
            'sport_type' => 'tenis',
            'price_per_hour' => 80000,
        ]);
        $c8 = Court::create([
            'venue_id' => $venueModels[3]->id,
            'name' => 'Gym Fitness Pass',
            'sport_type' => 'gym',
            'price_per_hour' => 40000,
        ]);

        // Sport Center E
        $c9 = Court::create([
            'venue_id' => $venueModels[4]->id,
            'name' => 'Futsal Interlock Premium',
            'sport_type' => 'futsal',
            'price_per_hour' => 150000,
        ]);
        $c10 = Court::create([
            'venue_id' => $venueModels[4]->id,
            'name' => 'Tennis Premium',
            'sport_type' => 'tenis',
            'price_per_hour' => 100000,
        ]);

        // Seed some Bookings for visual demonstration of scheduled slots
        $today = Carbon::today()->toDateString();
        $tomorrow = Carbon::tomorrow()->toDateString();

        // Today Bookings
        Booking::create([
            'court_id' => $c1->id,
            'booking_code' => 'SS' . rand(100000, 999999),
            'customer_name' => 'Ahmad Fauzi',
            'customer_phone' => '081234567891',
            'customer_email' => 'ahmad@example.com',
            'booking_date' => $today,
            'start_time' => '18:00:00',
            'end_time' => '20:00:00',
            'total_price' => 240000,
            'payment_method' => 'Gopay',
            'payment_status' => 'paid',
            'team_name' => 'T-Rex Futsal Club'
        ]);

        Booking::create([
            'court_id' => $c2->id,
            'booking_code' => 'SS' . rand(100000, 999999),
            'customer_name' => 'Rina Wijaya',
            'customer_phone' => '089876543210',
            'customer_email' => 'rina@example.com',
            'booking_date' => $today,
            'start_time' => '09:00:00',
            'end_time' => '11:00:00',
            'total_price' => 120000,
            'payment_method' => 'OVO',
            'payment_status' => 'paid',
            'team_name' => ''
        ]);

        Booking::create([
            'court_id' => $c4->id,
            'booking_code' => 'SS' . rand(100000, 999999),
            'customer_name' => 'Budi Santoso',
            'customer_phone' => '082345678901',
            'customer_email' => 'budi@example.com',
            'booking_date' => $today,
            'start_time' => '15:00:00',
            'end_time' => '17:00:00',
            'total_price' => 180000,
            'payment_method' => 'BCA Virtual Account',
            'payment_status' => 'paid',
            'team_name' => 'Shark Basketball'
        ]);

        // Tomorrow Booking
        Booking::create([
            'court_id' => $c5->id,
            'booking_code' => 'SS' . rand(100000, 999999),
            'customer_name' => 'Dicky Chandra',
            'customer_phone' => '087766554433',
            'customer_email' => 'dicky@example.com',
            'booking_date' => $tomorrow,
            'start_time' => '19:00:00',
            'end_time' => '21:00:00',
            'total_price' => 110000,
            'payment_method' => 'DANA',
            'payment_status' => 'pending',
            'team_name' => 'Leo Smashers'
        ]);
    }
}
