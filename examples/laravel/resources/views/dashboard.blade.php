<x-layout title="Dashboard">
    @auth
        <p>Halo, {{ auth()->user()->name }}</p>
    @endauth

    @if (auth()->user()->role === 'admin')
        <a href="{{ route('users.index') }}">Kelola pengguna</a>
    @endif

    <form method="POST" action="{{ route('logout') }}">
        @csrf
        <button>Keluar</button>
    </form>
</x-layout>
