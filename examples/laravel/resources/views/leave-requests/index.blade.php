<x-layout title="Pengajuan cuti">
    <form method="POST" action="{{ route('leave-requests.store') }}">
        @csrf
        <x-input name="start_date" label="Mulai" type="date" />
        <x-input name="end_date" label="Selesai" type="date" />
        <x-input name="reason" label="Alasan" />
        <button>Ajukan</button>
    </form>

    <table>
        <thead>
            <tr><th>Nama</th><th>Tanggal</th><th>Lama</th><th>Status</th><th>Aksi</th></tr>
        </thead>
        <tbody>
            @forelse ($leaveRequests as $leaveRequest)
                <tr>
                    <td>{{ $leaveRequest->user->name }}</td>
                    <td>{{ $leaveRequest->start_date->format('d-m-Y') }} sampai {{ $leaveRequest->end_date->format('d-m-Y') }}</td>
                    <td>{{ $leaveRequest->days }} hari</td>
                    <td>{{ $leaveRequest->status->label() }}</td>
                    <td>
                        <a href="{{ route('leave-requests.show', $leaveRequest) }}">Lihat</a>
                        @can('delete', $leaveRequest)
                            <form method="POST" action="{{ route('leave-requests.destroy', $leaveRequest) }}">
                                @csrf
                                @method('DELETE')
                                <button>Batalkan</button>
                            </form>
                        @endcan
                    </td>
                </tr>
            @empty
                <tr><td colspan="5">Belum ada pengajuan.</td></tr>
            @endforelse
        </tbody>
    </table>

    {{ $leaveRequests->links() }}
</x-layout>
