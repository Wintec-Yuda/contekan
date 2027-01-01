<?php

namespace App\Http\Controllers;

use App\Models\Booking;
use App\Models\Room;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\ValidationException;

class BookingController extends Controller
{
    public function index()
    {
        return view('bookings.index', [
            'rooms' => Room::orderBy('name')->get(),
            'bookings' => Booking::with(['room', 'user'])->where('ends_at', '>', now())->orderBy('starts_at')->paginate(20),
        ]);
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'room_id' => ['required', 'exists:rooms,id'],
            'starts_at' => ['required', 'date', 'after:now'],
            'ends_at' => ['required', 'date', 'after:starts_at'],
            'purpose' => ['required', 'string', 'max:255'],
        ]);
        $start = $request->date('starts_at');
        $end = $request->date('ends_at');

        DB::transaction(function () use ($request, $data, $start, $end) {
            $room = Room::lockForUpdate()->find($data['room_id']); // pemesan lain menunggu

            if ($room->bookings()->overlapping($start, $end)->exists()) {
                throw ValidationException::withMessages(['starts_at' => 'Ruangan sudah dipesan di jam itu.']);
            }

            $room->bookings()->create([
                'user_id' => $request->user()->id,
                'starts_at' => $start,
                'ends_at' => $end,
                'purpose' => $data['purpose'],
            ]);
        });

        return redirect()->route('bookings.index')->with('success', 'Ruangan dipesan.');
    }

    public function destroy(Request $request, Booking $booking)
    {
        abort_if($booking->user_id !== $request->user()->id, 403); // hanya pemesannya

        $booking->delete();

        return back()->with('success', 'Pesanan dibatalkan.');
    }
}
