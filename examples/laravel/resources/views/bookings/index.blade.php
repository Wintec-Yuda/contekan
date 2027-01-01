<x-layout title="Pesan ruangan">
    <form method="POST" action="{{ route('bookings.store') }}">
        @csrf
        <label>Ruangan
            <select name="room_id" required>
                @foreach ($rooms as $room)
                    <option value="{{ $room->id }}" @selected(old('room_id') == $room->id)>{{ $room->name }}</option>
                @endforeach
            </select>
        </label>
        <x-input name="starts_at" label="Mulai" type="datetime-local" />
        <x-input name="ends_at" label="Selesai" type="datetime-local" />
        <x-input name="purpose" label="Keperluan" />
        <button>Pesan</button>
    </form>

    <table>
        <tr><th>Ruangan</th><th>Waktu</th><th>Keperluan</th><th>Pemesan</th><th></th></tr>
        @forelse ($bookings as $booking)
            <tr>
                <td>{{ $booking->room->name }}</td>
                <td>{{ $booking->starts_at->format('d-m-Y H:i') }} sampai {{ $booking->ends_at->format('d-m-Y H:i') }}</td>
                <td>{{ $booking->purpose }}</td>
                <td>{{ $booking->user->name }}</td>
                <td>
                    @if ($booking->user_id === auth()->id())
                        <form method="POST" action="{{ route('bookings.destroy', $booking) }}">
                            @csrf
                            @method('DELETE')
                            <button>Batalkan</button>
                        </form>
                    @endif
                </td>
            </tr>
        @empty
            <tr><td colspan="5">Belum ada pesanan.</td></tr>
        @endforelse
    </table>
    {{ $bookings->links() }}
</x-layout>
