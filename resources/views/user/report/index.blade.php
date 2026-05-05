@extends('layouts.admin.app') <!-- sesuaikan dengan layout user Anda -->

@section('title', 'My Reports')

@section('content')
<div class="container py-4">
    <h1 class="mb-4">My Reports</h1>
    @if(session('success'))
        <div class="alert alert-success">{{ session('success') }}</div>
    @endif
    @if(session('error'))
        <div class="alert alert-danger">{{ session('error') }}</div>
    @endif

    <div class="reports-list">
        @forelse($reports as $report)
        <div class="card mb-3">
            <div class="card-body">
                <div class="d-flex justify-content-between">
                    <strong>#{{ $report->id }}</strong>
                    <span class="badge bg-{{ $report->status == 'pending' ? 'warning' : ($report->status == 'replied' ? 'info' : 'success') }}">
                        {{ ucfirst($report->status) }}
                    </span>
                </div>
                <p><strong>Reason:</strong> {{ ucfirst($report->reason) }}</p>
                <p><strong>Description:</strong> {{ $report->description ?: '-' }}</p>
                @if($report->admin_reply)
                    <div class="alert alert-light mt-2">
                        <strong>Admin Reply:</strong> {{ $report->admin_reply }}<br>
                        <small>{{ $report->replied_at ? $report->replied_at->format('d M Y H:i') : '' }}</small>
                    </div>
                @endif
                <small class="text-muted">Submitted: {{ $report->created_at->format('d M Y H:i') }}</small>
            </div>
        </div>
        @empty
        <div class="alert alert-info">You haven't submitted any reports yet.</div>
        @endforelse
    </div>
    {{ $reports->links() }}
</div>
@endsection
