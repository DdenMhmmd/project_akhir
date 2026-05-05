@extends('layouts.admin.app')

@section('title', 'User Reports')

@section('content')
<div class="content-wrapper">
    <div class="row">
        <div class="col-12">
            <div class="header-section">
                <div class="header-left">
                    <h1 class="page-title">User Reports</h1>
                    <p class="page-subtitle">Manage and respond to unit issue reports from users</p>
                </div>
            </div>

            <div class="stats-grid">
                <div class="stat-card">
                    <div class="stat-icon bg-primary-light">
                        <span class="material-icons">report</span>
                    </div>
                    <div class="stat-content">
                        <span class="stat-label">Total Reports</span>
                        <span class="stat-value">{{ number_format($stats['total'] ?? 0) }}</span>
                    </div>
                </div>
                <div class="stat-card">
                    <div class="stat-icon bg-warning-light">
                        <span class="material-icons">schedule</span>
                    </div>
                    <div class="stat-content">
                        <span class="stat-label">Pending</span>
                        <span class="stat-value">{{ number_format($stats['pending'] ?? 0) }}</span>
                    </div>
                </div>
                <div class="stat-card">
                    <div class="stat-icon bg-info-light">
                        <span class="material-icons">chat</span>
                    </div>
                    <div class="stat-content">
                        <span class="stat-label">Replied</span>
                        <span class="stat-value">{{ number_format($stats['replied'] ?? 0) }}</span>
                    </div>
                </div>
                <div class="stat-card">
                    <div class="stat-icon bg-success-light">
                        <span class="material-icons">check_circle</span>
                    </div>
                    <div class="stat-content">
                        <span class="stat-label">Resolved</span>
                        <span class="stat-value">{{ number_format($stats['resolved'] ?? 0) }}</span>
                    </div>
                </div>
            </div>

            <div class="filter-section">
                <form method="GET" action="{{ route('admin.report.index') }}" class="filter-form">
                    <div class="filter-left">
                        <div class="search-box">
                            <span class="material-icons search-icon">search</span>
                            <input type="text" name="search" class="search-input" placeholder="Search by user, reason, or description..." value="{{ request('search') }}">
                        </div>
                    </div>
                    <div class="filter-right">
                        <select name="status" class="filter-select">
                            <option value="">All Status</option>
                            <option value="pending" {{ request('status') == 'pending' ? 'selected' : '' }}>Pending</option>
                            <option value="replied" {{ request('status') == 'replied' ? 'selected' : '' }}>Replied</option>
                            <option value="resolved" {{ request('status') == 'resolved' ? 'selected' : '' }}>Resolved</option>
                        </select>
                        <button type="submit" class="btn-filter"><span class="material-icons">filter_alt</span> Apply</button>
                        <a href="{{ route('admin.report.index') }}" class="btn-reset"><span class="material-icons">refresh</span> Reset</a>
                    </div>
                </form>
            </div>

            <div class="table-container">
                <table class="modern-table">
                    <thead>
                        <tr>
                            <th>ID</th>
                            <th>User / IP</th>
                            <th>Unit</th>
                            <th>Issue Type</th>
                            <th>Description</th>
                            <th>Status</th>
                            <th>Admin Reply</th>
                            <th>Created</th>
                            <th class="text-right">Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($userReports as $report)
                        <tr>
                            <td><span class="font-mono fw-semibold">#{{ $report->id }}</span></td>
                            <td>
                                <div class="user-info">
                                    <span class="material-icons">person</span>
                                    <span>{{ $report->user->name ?? $report->ip_address ?? 'Anonymous' }}</span>
                                </div>
                            </td>
                            <td>
                                @php
                                    $reportable = $report->reportable;
                                    $unitName = ($reportable && $report->reportable_type == 'App\Models\Unit') ? $reportable->nama : 'Unknown';
                                @endphp
                                <div class="unit-info">
                                    <div class="unit-icon small">
                                        <span class="material-icons">apartment</span>
                                    </div>
                                    <div class="unit-details">
                                        <span class="unit-name">{{ $unitName }}</span>
                                    </div>
                                </div>
                            </td>
                            <td>
                                <span class="type-badge" style="background:#fef2f2; color:#ef4444;">
                                    <span class="material-icons" style="font-size: 14px;">flag</span>
                                    {{ ucfirst($report->reason) }}
                                </span>
                            </td>
                            <td>
                                <div class="description-text">{{ Str::limit($report->description, 60) ?: '-' }}</div>
                            </td>
                            <td>
                                @php
                                    $statusConfig = [
                                        'pending' => ['color' => '#f59e0b', 'bg' => '#fffbeb', 'icon' => 'schedule', 'label' => 'Pending'],
                                        'replied' => ['color' => '#38bdf8', 'bg' => '#e0f2fe', 'icon' => 'chat', 'label' => 'Replied'],
                                        'resolved' => ['color' => '#10b981', 'bg' => '#f0fdf4', 'icon' => 'check_circle', 'label' => 'Resolved'],
                                    ];
                                    $conf = $statusConfig[$report->status] ?? $statusConfig['pending'];
                                @endphp
                                <span class="status-badge" style="background: {{ $conf['bg'] }}; color: {{ $conf['color'] }};">
                                    <span class="material-icons" style="font-size: 14px;">{{ $conf['icon'] }}</span>
                                    {{ $conf['label'] }}
                                </span>
                            </td>
                            <td>
                                @if($report->admin_reply)
                                    {{ Str::limit($report->admin_reply, 40) }}
                                @else
                                    <span class="text-muted">-</span>
                                @endif
                            </td>
                            <td class="text-muted small">{{ $report->created_at->format('d M Y') }}</td>
                            <td class="text-right">
                                <div class="action-group">
                                    <button class="action-btn view-btn" onclick="openReplyModal({{ $report->id }}, '{{ addslashes($report->admin_reply) }}')" title="Reply">
                                        <span class="material-icons">chat</span>
                                    </button>
                                    <form action="{{ route('admin.user-reports.destroy', $report->id) }}" method="POST" class="d-inline" onsubmit="return confirm('Delete this report?')">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="action-btn delete-btn" title="Delete">
                                            <span class="material-icons">delete</span>
                                        </button>
                                    </form>
                                </div>
                            </td>
                        </tr>
                        @empty
                        <tr>
                            <td colspan="9">
                                <div class="empty-state">
                                    <span class="material-icons empty-icon">feedback</span>
                                    <h3>No user reports</h3>
                                    <p>No complaints or issues reported by users yet.</p>
                                </div>
                            </td>
                        </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>

            @if($userReports->hasPages())
            <div class="custom-pagination">
                <div class="pagination-info">
                    Showing {{ $userReports->firstItem() }} to {{ $userReports->lastItem() }} of {{ $userReports->total() }} entries
                </div>
                <div class="pagination-controls">
                    {{ $userReports->links() }}
                </div>
            </div>
            @endif
        </div>
    </div>
</div>

<div id="replyModal" class="modal" style="display:none;">
    <div class="modal-overlay"></div>
    <div class="modal-container">
        <div class="modal-header">
            <h3>Reply to Report</h3>
            <button class="modal-close" onclick="closeReplyModal()"><span class="material-icons">close</span></button>
        </div>
        <form id="replyForm" method="POST">
            @csrf
            <input type="hidden" name="_method" id="replyMethod" value="POST">
            <div class="modal-body">
                <textarea name="reply" id="replyText" rows="5" class="form-control" placeholder="Write your reply..." required></textarea>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn-reset" onclick="closeReplyModal()">Cancel</button>
                <button type="submit" class="btn-create">Send Reply</button>
            </div>
        </form>
    </div>
</div>
@endsection

@push('styles')
<style>
    .user-info, .unit-info {
        display: flex;
        align-items: center;
        gap: 8px;
    }
    .unit-icon.small {
        width: 32px;
        height: 32px;
        background: #e0f2fe;
        border-radius: 8px;
        display: flex;
        align-items: center;
        justify-content: center;
    }
    .unit-icon.small .material-icons {
        font-size: 18px;
        color: #38bdf8;
    }
    .unit-details .unit-name {
        font-weight: 500;
        font-size: 0.9rem;
    }
    .type-badge {
        display: inline-flex;
        align-items: center;
        gap: 4px;
        padding: 4px 12px;
        border-radius: 30px;
        font-size: 0.75rem;
        font-weight: 500;
    }
    .status-badge {
        display: inline-flex;
        align-items: center;
        gap: 4px;
        padding: 4px 12px;
        border-radius: 30px;
        font-size: 0.75rem;
        font-weight: 500;
        min-width: 90px;
    }
    .bg-info-light {
        background: #e0f2fe;
        color: #38bdf8;
    }
    .description-text {
        max-width: 200px;
        white-space: nowrap;
        overflow: hidden;
        text-overflow: ellipsis;
    }
    .modal {
        position: fixed;
        top: 0; left: 0; right: 0; bottom: 0;
        display: flex;
        align-items: center;
        justify-content: center;
        z-index: 1000;
    }
    .modal-overlay {
        position: absolute;
        width: 100%;
        height: 100%;
        background: rgba(0,0,0,0.5);
    }
    .modal-container {
        background: white;
        border-radius: 20px;
        width: 500px;
        max-width: 90%;
        z-index: 1001;
        box-shadow: 0 20px 35px rgba(0,0,0,0.2);
    }
    .modal-header {
        display: flex;
        justify-content: space-between;
        padding: 16px 20px;
        border-bottom: 1px solid #e2e8f0;
    }
    .modal-header h3 {
        margin: 0;
        font-size: 1.2rem;
        font-weight: 600;
    }
    .modal-close {
        background: none;
        border: none;
        cursor: pointer;
        color: #94a3b8;
    }
    .modal-body {
        padding: 20px;
    }
    .modal-footer {
        padding: 16px 20px;
        border-top: 1px solid #e2e8f0;
        display: flex;
        justify-content: flex-end;
        gap: 12px;
    }
    .form-control {
        width: 100%;
        border: 1px solid #e2e8f0;
        border-radius: 12px;
        padding: 10px 14px;
        font-family: inherit;
        font-size: 0.9rem;
    }
    .form-control:focus {
        outline: none;
        border-color: #ff6b00;
        box-shadow: 0 0 0 3px rgba(255,107,0,0.1);
    }
    .btn-create {
        background: linear-gradient(135deg, #a04100 0%, #ff6b00 100%);
        color: white;
        border: none;
        padding: 8px 20px;
        border-radius: 10px;
        font-weight: 500;
        cursor: pointer;
    }
    .btn-create:hover {
        background: #ff6b00;
    }
</style>
@endpush

@push('scripts')
<script>
    function openReplyModal(id, existingReply) {
        const modal = document.getElementById('replyModal');
        const form = document.getElementById('replyForm');
        const textarea = document.getElementById('replyText');
        const methodInput = document.getElementById('replyMethod');
        if (existingReply && existingReply !== 'null') {
            textarea.value = existingReply;
            methodInput.value = 'PUT';
            form.action = '/admin/user-reports/' + id + '/reply';
        } else {
            textarea.value = '';
            methodInput.value = 'POST';
            form.action = '/admin/user-reports/' + id + '/reply';
        }
        modal.style.display = 'flex';
    }
    function closeReplyModal() {
        document.getElementById('replyModal').style.display = 'none';
    }
    window.onclick = function(e) {
        const modal = document.getElementById('replyModal');
        if (e.target === modal || e.target.classList.contains('modal-overlay')) {
            closeReplyModal();
        }
    }
</script>
@endpush
