@auth
    @php($count = auth()->user()->unreadNotifications()->count())
    <a href="{{ route('notifications.index') }}">Notifikasi @if ($count) ({{ $count }}) @endif</a>
@endauth
