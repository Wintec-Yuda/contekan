<x-layout title="Pengguna">
    <ul>
        @foreach ($users as $user)
            <li>{{ $user->name }} ({{ $user->role }})</li>
        @endforeach
    </ul>
</x-layout>
