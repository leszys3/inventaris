@extends('super_admin.layout')
@section('title','Activity Log')

@section('content')
<h4 class="fw-bold mb-3">Activity Log</h4>

<div class="stat-card">
    @forelse($logs as $log)
        <div class="border-bottom pb-2 mb-2">
            <div class="fw-semibold">{{ $log->description }}</div>
            <small class="text-muted">
                {{ $log->created_at->format('d M Y H:i') }}
            </small>
        </div>
    @empty
        <small class="text-muted">Belum ada aktivitas.</small>
    @endforelse

    <div class="mt-3">
        {{ $logs->links() }}
    </div>
</div>
@endsection