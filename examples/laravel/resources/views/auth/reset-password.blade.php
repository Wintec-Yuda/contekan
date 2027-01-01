<x-layout title="Password baru">
    <form method="POST" action="{{ route('password.store') }}">
        @csrf
        <input type="hidden" name="token" value="{{ $token }}">
        <x-input name="email" label="Email" type="email" :value="$email" autocomplete="username" />
        <x-input name="password" label="Password baru" type="password" autocomplete="new-password" />
        <x-input name="password_confirmation" label="Ulangi password" type="password" autocomplete="new-password" />
        <button>Simpan</button>
    </form>
</x-layout>
