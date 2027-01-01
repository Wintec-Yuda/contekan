<x-layout title="Daftar">
    <form method="POST" action="{{ route('register') }}">
        @csrf
        <x-input name="name" label="Nama" autocomplete="name" />
        <x-input name="email" label="Email" type="email" autocomplete="username" />
        <x-input name="password" label="Password" type="password" autocomplete="new-password" />
        <x-input name="password_confirmation" label="Ulangi password" type="password" autocomplete="new-password" />
        <button>Daftar</button>
    </form>
</x-layout>
