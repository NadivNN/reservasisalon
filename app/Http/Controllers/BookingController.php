<?php

namespace App\Http\Controllers;

use App\Models\Booking;
use App\Models\Service;
use Illuminate\Http\Request;

class BookingController extends Controller
{
    /**
     * Menampilkan halaman depan dengan data jam yang sudah di-book
     */
    public function index(Request $request)
{
    $services = Service::all();
    $selectedDate = $request->get('date', date('Y-m-d'));

    // Ambil jam, lalu paksa formatnya jadi H:i (00:00)
    $bookedTimes = Booking::where('booking_date', $selectedDate)
        ->pluck('booking_time')
        ->map(function($time) {
            return date('H:i', strtotime($time));
        })
        ->toArray();

    return view('welcome', compact('services', 'bookedTimes', 'selectedDate'));
}

    /**
     * Menyimpan data booking dan redirect ke WhatsApp
     */
    public function store(Request $request)
    {
        $request->validate([
            'customer_name' => 'required|string|max:255',
            'customer_whatsapp' => 'required',
            'service_id' => 'required|exists:services,id',
            'booking_date' => 'required|date',
            'booking_time' => 'required',
        ]);

        // Simpan data ke database
        $booking = Booking::create($request->all());

        // Load relasi service biar dapet nama layanannya
        $booking->load('service');

        // Ambil nomor WA owner dari .env
        $ownerNumber = env('OWNER_WA_NUMBER', '6281217963526');

        // Template pesan WhatsApp
        $message =
    "Halo Ulan Salon, saya ingin reservasi.%0A%0A" .
    "Nama: {$booking->customer_name}%0A" .
    "WhatsApp: +62{$booking->customer_whatsapp}%0A" .
    "Layanan: {$booking->service->name} — Rp" . number_format($booking->service->price/1000) . "k%0A" .
    "Tanggal: {$booking->booking_date}%0A" .
    "Jam: {$booking->booking_time}%0A%0A" .
    "Mohon konfirmasinya, terima kasih!";

        return redirect()->away("https://wa.me/" . $ownerNumber . "?text=" . $message);
    }

    public function bookedTimes(Request $request)
{
    $times = Booking::where('booking_date', $request->query('date'))
                ->pluck('booking_time')
                ->map(fn($t) => date('H:i', strtotime($t)))
                ->toArray();

    return response()->json($times);
}
}
