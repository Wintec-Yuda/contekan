<x-layout :title="'Cuti '.$leaveRequest->user->name">
    <p>{{ $leaveRequest->reason }} ({{ $leaveRequest->days }} hari)</p>
    <p>Status: {{ $leaveRequest->status->label() }}</p>

    @if ($leaveRequest->reviewer)
        <p>Diputuskan {{ $leaveRequest->reviewer->name }}, {{ $leaveRequest->reviewed_at->format('d-m-Y H:i') }}</p>
        <p>{{ $leaveRequest->review_note }}</p>
    @endif

    @error('status')
        <p role="alert">{{ $message }}</p>
    @enderror

    @can('review', $leaveRequest)
        @if ($leaveRequest->status === App\Enums\LeaveStatus::Pending)
            <form method="POST" action="{{ route('leave-requests.review', $leaveRequest) }}">
                @csrf
                @method('PUT')
                <x-input name="review_note" label="Catatan, wajib kalau ditolak" />
                <button name="status" value="approved">Setujui</button>
                <button name="status" value="rejected">Tolak</button>
            </form>
        @endif
    @endcan
</x-layout>
