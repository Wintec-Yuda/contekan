<x-layout title="Ganti password">
    <form method="POST" action="{{ route('password.update') }}">
        @csrf
        @method('PUT')
        <x-input name="current_password" label="Password sekarang" type="password" autocomplete="current-password" />
        <x-input name="password" label="Password baru" type="password" autocomplete="new-password" />
        <x-input name="password_confirmation" label="Ulangi password baru" type="password" autocomplete="new-password" />
        <button>Simpan</button>
    </form>
</x-layout>
