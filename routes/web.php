<?php

use App\Http\Controllers\SportSpaceController;
use Illuminate\Support\Facades\Route;

// Landing Page
Route::get('/', [SportSpaceController::class, 'index'])->name('home');

// Booking Process
Route::get('/booking', [SportSpaceController::class, 'bookingPage'])->name('booking');
Route::get('/booking/slots', [SportSpaceController::class, 'checkSlots'])->name('booking.slots');
Route::post('/booking', [SportSpaceController::class, 'storeBooking'])->name('booking.store');

// Payment Gateway Simulation
Route::get('/payment/{code}', [SportSpaceController::class, 'paymentPage'])->name('payment');
Route::post('/payment/{code}/confirm', [SportSpaceController::class, 'confirmPayment'])->name('payment.confirm');

// Ticket Confirmation
Route::get('/ticket/{code}', [SportSpaceController::class, 'ticketPage'])->name('ticket');

// Admin Panel / Dashboard
Route::get('/admin', [SportSpaceController::class, 'adminDashboard'])->name('admin.dashboard');
Route::post('/admin/booking/{id}/status', [SportSpaceController::class, 'updateBookingStatus'])->name('admin.booking.status');
