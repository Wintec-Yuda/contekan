<x-layout title="Riwayat perubahan">
    <table>
        <tr><th>Waktu</th><th>Oleh</th><th>Kejadian</th><th>Perubahan</th></tr>
        @forelse ($logs as $log)
            <tr>
                <td>{{ $log->created_at->format('d-m-Y H:i') }}</td>
                <td>{{ $log->user?->name ?? 'Sistem' }}</td>
                <td>{{ ['created' => 'Menambah', 'updated' => 'Mengubah', 'deleted' => 'Menghapus'][$log->action] }} {{ class_basename($log->subject_type) }} #{{ $log->subject_id }}</td>
                <td>
                    @foreach ($log->changes ?? [] as $column => $change)
                        <div>{{ $column }}: {{ $change['old'] ?? 'kosong' }} → {{ $change['new'] ?? 'kosong' }}</div>
                    @endforeach
                </td>
            </tr>
        @empty
            <tr><td colspan="4">Belum ada riwayat.</td></tr>
        @endforelse
    </table>
    {{ $logs->links() }}
</x-layout>
