<x-layout title="Notifikasi">
    <form method="POST" action="{{ route('notifications.read-all') }}">
        @csrf
        <button>Tandai semua sudah dibaca</button>
    </form>

    @forelse ($notifications as $notification)
        <form method="POST" action="{{ route('notifications.update', $notification->id) }}">
            @csrf
            @method('PUT')
            <button>{{ $notification->read_at ? '' : '● ' }}{{ $notification->data['message'] }}</button>
            <small>{{ $notification->created_at->diffForHumans() }}</small>
        </form>
    @empty
        <p>Belum ada notifikasi.</p>
    @endforelse
    {{ $notifications->links() }}
</x-layout>
