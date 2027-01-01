<x-layout title="Lupa password">
    <form method="POST" action="{{ route('password.email') }}">
        @csrf
        <x-input name="email" label="Email" type="email" autocomplete="username" />
        <button>Kirim tautan</button>
    </form>
</x-layout>
