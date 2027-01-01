<x-layout title="Masuk">
    <form method="POST" action="{{ route('login') }}">
        @csrf
        <x-input name="email" label="Email" type="email" autocomplete="username" />
        <x-input name="password" label="Password" type="password" autocomplete="current-password" />
        <label><input type="checkbox" name="remember" value="1"> Ingat saya</label>
        <button>Masuk</button>
    </form>
</x-layout>
