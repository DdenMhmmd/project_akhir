@extends('layouts.admin.app')

@section('title', 'Dashboard')

@section('content')
<div class="dashboard-wrapper">
    <div class="dashboard-container">
        <!-- Welcome Section -->
        <div class="welcome-section">
            <div class="welcome-content">
                <h1 class="welcome-title">Welcome back, Admin</h1>
                <p class="welcome-subtitle">Here's what's happening with your dashboard today.</p>
            </div>
            <div class="welcome-actions">
                <button class="btn-outline" id="printDashboardBtn">
                    <span class="material-icons">print</span>
                    Print
                </button>
                <a href="{{ route('admin.type.create') }}" class="btn-primary">
                    <span class="material-icons">add</span>
                    Add Type
                </a>
            </div>
        </div>

        <!-- Stats Cards Row -->
        <div class="stats-row">
            <a href="{{ route('admin.type.index') }}" class="stat-card-wrapper">
                <div class="stat-card">
                    <div class="stat-card-header">
                        <div class="stat-icon orange-light">
                            <span class="material-icons orange">category</span>
                        </div>
                    </div>
                    <div class="stat-card-body">
                        <h2 class="stat-value">Type Units</h2>
                        <span class="stat-label">{{ $typeCount ?? 1 }}</span>
                    </div>
                </div>
            </a>

            <a href="{{ route('admin.unit.index') }}" class="stat-card-wrapper">
                <div class="stat-card">
                    <div class="stat-card-header">
                        <div class="stat-icon orange-light">
                            <span class="material-icons orange">business</span>
                        </div>
                    </div>
                    <div class="stat-card-body">
                        <h2 class="stat-value">Units</h2>
                        <span class="stat-label">{{ $unitCount ?? 2 }}</span>
                    </div>
                </div>
            </a>

            <a href="{{ route('admin.rating.index') }}" class="stat-card-wrapper">
                <div class="stat-card">
                    <div class="stat-card-header">
                        <div class="stat-icon orange-light">
                            <span class="material-icons orange">star</span>
                        </div>
                    </div>
                    <div class="stat-card-body">
                        <h2 class="stat-value">Ratings</h2>
                        <span class="stat-label">{{ $ratingCount ?? 3 }}</span>
                    </div>
                </div>
            </a>

            <a href="{{ route('admin.report.index') }}" class="stat-card-wrapper">
                <div class="stat-card">
                    <div class="stat-card-header">
                        <div class="stat-icon orange-light">
                            <span class="material-icons orange">flag</span>
                        </div>
                    </div>
                    <div class="stat-card-body">
                        <h2 class="stat-value">Reports</h2>
                        <span class="stat-label">{{ $reportCount ?? 4 }}</span>
                    </div>
                </div>
            </a>
        </div>

        <!-- Recent Ratings Table -->
        <div class="table-section">
            <div class="table-header">
                <h3 class="section-title">Recent Ratings & Feedback</h3>
                <a href="{{ route('admin.rating.index') }}" class="view-all-link">
                    View All Ratings
                    <span class="material-icons">arrow_forward</span>
                </a>
            </div>
            <div class="table-container">
                <table class="modern-table">
                    <thead>
                        <tr>
                            <th>Unit</th>
                            <th>Reviewer</th>
                            <th>Rating</th>
                            <th>Comment</th>
                            <th>Date</th>
                            <th>Status</th>
                            <th class="text-right">Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($recentRatings as $item)
                        <tr>
                            <td>
                                <div class="unit-info">
                                    <div class="unit-icon small orange-light">
                                        <span class="material-icons orange">apartment</span>
                                    </div>
                                    <div class="unit-details">
                                        <span class="unit-name">{{ $item->unit->nama ?? '-' }}</span>
                                        <span class="unit-code">{{ $item->unit->kode ?? '-' }}</span>
                                    </div>
                                </div>
                            </td>
                            <td>
                                <div class="reviewer-info">
                                    <div class="reviewer-avatar">
                                        <span class="material-icons">person</span>
                                    </div>
                                    <span>{{ $item->display_name ?? ($item->reviewer_name ?? 'Anonymous') }}</span>
                                </div>
                            </td>
                            <td>
                                <div class="rating-stars-only">
                                    @php
                                        $rating = (float) $item->rating;
                                        $full = floor($rating);
                                        $half = ($rating - $full) >= 0.25;
                                        if ($rating >= 4.95) { $full = 5; $half = false; }
                                    @endphp
                                    @for($i = 1; $i <= 5; $i++)
                                        @if($i <= $full)
                                            <i class="fas fa-star" style="color: #fbbf24; font-size: 1.1rem;"></i>
                                        @elseif($i == $full + 1 && $half)
                                            <i class="fas fa-star-half-alt" style="color: #fbbf24; font-size: 1.1rem;"></i>
                                        @else
                                            <i class="far fa-star" style="color: #d1d5db; font-size: 1.1rem;"></i>
                                        @endif
                                    @endfor
                                    @if($rating > 0)
                                        <span class="rating-number-helper" style="font-size: 0.7rem; color: #64748b; margin-left: 6px;">({{ number_format($rating, 1) }})</span>
                                    @endif
                                </div>
                            </td>
                            <td>
                                <div class="comment-preview" title="{{ $item->comment }}">
                                    {{ Str::limit($item->comment, 60) }}
                                </div>
                            </td>
                            <td>
                                <span class="text-muted small">{{ $item->created_at->format('d M Y') }}</span>
                            </td>
                            <td>
                                @php
                                    $statusClass = match ($item->status) {
                                        'Pending' => 'status-pending',
                                        'Responded' => 'status-responded',
                                        'Archived' => 'status-archived',
                                        default => 'status-default'
                                    };
                                @endphp
                                <span class="status-badge {{ $statusClass }}">{{ $item->status }}</span>
                            </td>
                            <td class="text-right">
                                <div class="action-group">
                                    <a href="{{ route('admin.rating.show', $item->id) }}" class="action-btn view-btn" title="View">
                                        <span class="material-icons">visibility</span>
                                    </a>
                                    <a href="{{ route('admin.rating.edit', $item->id) }}" class="action-btn edit-btn" title="Edit">
                                        <span class="material-icons">edit</span>
                                    </a>
                                    <form action="{{ route('admin.rating.destroy', $item->id) }}" method="POST" class="d-inline" onsubmit="return confirm('Delete this feedback?')">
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
                            <td colspan="7">
                                <div class="empty-state">
                                    <span class="material-icons empty-icon">rate_review</span>
                                    <h3>No ratings found</h3>
                                    <p>Be the first to give feedback.</p>
                                </div>
                            </td>
                        </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>

<!-- Modal untuk Email Report (sederhana) -->
<div id="emailModal" class="email-modal" style="display: none;">
    <div class="email-modal-content">
        <div class="email-modal-header">
            <h3>Send Dashboard Report via Email</h3>
            <span class="email-modal-close">&times;</span>
        </div>
        <div class="email-modal-body">
            <form id="emailForm" method="POST" action="{{ route('admin.dashboard.email') }}">
                @csrf
                <div class="form-group">
                    <label for="recipient_email">Recipient Email</label>
                    <input type="email" id="recipient_email" name="email" class="form-control" placeholder="admin@example.com" required>
                </div>
                <div class="form-group">
                    <label for="email_subject">Subject</label>
                    <input type="text" id="email_subject" name="subject" class="form-control" value="Dashboard Report - Sympus" required>
                </div>
                <div class="form-group">
                    <label for="email_message">Message (optional)</label>
                    <textarea id="email_message" name="message" rows="3" class="form-control" placeholder="Add a note..."></textarea>
                </div>
                <div class="form-actions">
                    <button type="submit" class="btn-submit">Send Email</button>
                    <button type="button" class="btn-cancel email-modal-close-btn">Cancel</button>
                </div>
            </form>
        </div>
    </div>
</div>

<style>
/* ========== GAYA DENGAN TEMA ORANGE ========== */
.dashboard-wrapper {
    padding: 24px;
    background: #f8fafc;
    min-height: 100vh;
}
.dashboard-container {
    max-width: 1600px;
    margin: 0 auto;
}
.welcome-section {
    display: flex;
    justify-content: space-between;
    align-items: center;
    margin-bottom: 32px;
    flex-wrap: wrap;
    gap: 20px;
}
.welcome-title {
    font-size: 1.8rem;
    font-weight: 600;
    color: #0f172a;
    margin: 0 0 4px 0;
    letter-spacing: -0.02em;
}
.welcome-subtitle {
    color: #64748b;
    margin: 0;
    font-size: 0.95rem;
}
.welcome-actions {
    display: flex;
    gap: 12px;
}
.btn-outline {
    display: inline-flex;
    align-items: center;
    gap: 8px;
    padding: 10px 20px;
    background: white;
    border: 1px solid #e2e8f0;
    border-radius: 10px;
    color: #475569;
    font-weight: 500;
    font-size: 0.95rem;
    cursor: pointer;
    transition: all 0.2s ease;
}
.btn-outline:hover {
    background: #fff0e6;
    border-color: #a04100;
    color: #a04100;
    transform: translateY(-1px);
}
.btn-primary {
    display: inline-flex;
    align-items: center;
    gap: 8px;
    padding: 10px 20px;
    background: #a04100;
    border: none;
    border-radius: 10px;
    color: white;
    font-weight: 500;
    font-size: 0.95rem;
    text-decoration: none;
    transition: all 0.2s ease;
}
.btn-primary:hover {
    background: #ff6b00;
    transform: translateY(-1px);
    box-shadow: 0 4px 12px rgba(160,65,0,0.3);
}
.btn-outline .material-icons,
.btn-primary .material-icons {
    font-size: 18px;
}
.stats-row {
    display: grid;
    grid-template-columns: repeat(4, 1fr);
    gap: 20px;
    margin-bottom: 32px;
}
.stat-card-wrapper {
    width: 100%;
    text-decoration: none;
}
.stat-card {
    background: white;
    border-radius: 16px;
    padding: 20px;
    border: 1px solid #e2e8f0;
    transition: all 0.2s ease;
}
.stat-card:hover {
    transform: translateY(-2px);
    box-shadow: 0 8px 24px rgba(0, 0, 0, 0.04);
    border-color: #a04100;
}
.stat-card-header {
    display: flex;
    justify-content: space-between;
    align-items: center;
    margin-bottom: 16px;
}
.stat-icon {
    width: 48px;
    height: 48px;
    border-radius: 14px;
    display: flex;
    align-items: center;
    justify-content: center;
}
.stat-icon .material-icons {
    font-size: 24px;
}
.orange-light {
    background: #fff0e6;
}
.orange {
    color: #a04100;
}
.stat-card-body {
    display: flex;
    flex-direction: column;
}
.stat-label {
    color: #64748b;
    font-size: 0.85rem;
    margin-bottom: 4px;
}
.stat-value {
    font-size: 1.8rem;
    font-weight: 600;
    color: #0f172a;
    margin: 0;
    line-height: 1.2;
}
/* Table section */
.table-section {
    background: white;
    border-radius: 16px;
    border: 1px solid #e2e8f0;
    overflow: hidden;
}
.table-header {
    display: flex;
    justify-content: space-between;
    align-items: center;
    padding: 20px 24px;
    border-bottom: 1px solid #e2e8f0;
}
.section-title {
    font-size: 1.2rem;
    font-weight: 600;
    color: #0f172a;
    margin: 0;
}
.view-all-link {
    display: inline-flex;
    align-items: center;
    gap: 4px;
    color: #a04100;
    text-decoration: none;
    font-weight: 500;
    font-size: 0.9rem;
    transition: all 0.2s ease;
}
.view-all-link:hover {
    gap: 8px;
    color: #ff6b00;
}
.view-all-link .material-icons {
    font-size: 16px;
}
.table-container {
    overflow-x: auto;
}
.modern-table {
    width: 100%;
    border-collapse: collapse;
    min-width: 900px;
}
.modern-table thead tr {
    background: #f8fafc;
}
.modern-table thead th {
    padding: 16px 20px;
    font-size: 0.85rem;
    font-weight: 600;
    color: #64748b;
    text-transform: uppercase;
    letter-spacing: 0.5px;
    text-align: left;
    border-bottom: 1px solid #e2e8f0;
}
.modern-table tbody tr {
    border-bottom: 1px solid #f1f5f9;
    transition: background 0.2s ease;
}
.modern-table tbody tr:hover {
    background: #fafafa;
}
.modern-table tbody td {
    padding: 16px 20px;
    font-size: 0.95rem;
    color: #0f172a;
    vertical-align: middle;
}
/* Unit info */
.unit-info {
    display: flex;
    align-items: center;
    gap: 12px;
}
.unit-icon {
    width: 44px;
    height: 44px;
    background: #fff0e6;
    border-radius: 12px;
    display: flex;
    align-items: center;
    justify-content: center;
}
.unit-icon.small {
    width: 40px;
    height: 40px;
}
.unit-icon .material-icons {
    color: #a04100;
    font-size: 22px;
}
.unit-details {
    display: flex;
    flex-direction: column;
}
.unit-name {
    font-weight: 600;
    color: #0f172a;
    margin-bottom: 2px;
}
.unit-code {
    font-size: 0.85rem;
    color: #94a3b8;
}
/* Reviewer info */
.reviewer-info {
    display: flex;
    align-items: center;
    gap: 8px;
}
.reviewer-avatar {
    width: 32px;
    height: 32px;
    background: #f1f5f9;
    border-radius: 50%;
    display: flex;
    align-items: center;
    justify-content: center;
}
.reviewer-avatar .material-icons {
    font-size: 18px;
    color: #64748b;
}
/* Rating stars */
.rating-stars-only {
    display: flex;
    align-items: center;
    gap: 3px;
    width: fit-content;
}
.comment-preview {
    max-width: 250px;
    color: #475569;
    font-size: 0.85rem;
    overflow: hidden;
    text-overflow: ellipsis;
    white-space: nowrap;
}
/* Status badges */
.status-badge {
    display: inline-block;
    padding: 6px 14px;
    border-radius: 30px;
    font-size: 0.85rem;
    font-weight: 500;
    min-width: 100px;
    text-align: center;
}
.status-pending {
    background: #fff0e6;
    color: #a04100;
}
.status-responded {
    background: #f0fdf4;
    color: #10b981;
}
.status-archived {
    background: #f1f5f9;
    color: #64748b;
}
.status-default {
    background: #f1f5f9;
    color: #64748b;
}
/* Action buttons */
.text-right {
    text-align: right;
}
.action-group {
    display: flex;
    gap: 8px;
    justify-content: flex-end;
}
.action-btn {
    width: 36px;
    height: 36px;
    border-radius: 10px;
    display: inline-flex;
    align-items: center;
    justify-content: center;
    transition: all 0.2s ease;
    border: none;
    cursor: pointer;
    text-decoration: none;
}
.action-btn .material-icons {
    font-size: 18px;
}
.view-btn {
    background: #fff0e6;
    color: #a04100;
}
.view-btn:hover {
    background: #a04100;
    color: white;
    transform: translateY(-2px);
}
.edit-btn {
    background: #fff0e6;
    color: #a04100;
}
.edit-btn:hover {
    background: #a04100;
    color: white;
    transform: translateY(-2px);
    box-shadow: 0 4px 12px rgba(160,65,0,0.3);
}
.delete-btn {
    background: #fef2f2;
    color: #ef4444;
}
.delete-btn:hover {
    background: #ef4444;
    color: white;
    transform: translateY(-2px);
    box-shadow: 0 4px 12px rgba(239, 68, 68, 0.3);
}
.empty-state {
    padding: 60px 24px;
    text-align: center;
}
.empty-icon {
    font-size: 64px;
    color: #cbd5e1;
    margin-bottom: 16px;
}
.empty-state h3 {
    font-size: 1.25rem;
    font-weight: 600;
    color: #0f172a;
    margin: 0 0 8px 0;
}
.empty-state p {
    color: #64748b;
    margin-bottom: 20px;
}
/* Modal style */
.email-modal {
    position: fixed;
    z-index: 1000;
    left: 0;
    top: 0;
    width: 100%;
    height: 100%;
    background-color: rgba(0,0,0,0.5);
    display: flex;
    align-items: center;
    justify-content: center;
}
.email-modal-content {
    background: white;
    border-radius: 20px;
    width: 500px;
    max-width: 90%;
    box-shadow: 0 20px 35px rgba(0,0,0,0.2);
}
.email-modal-header {
    display: flex;
    justify-content: space-between;
    align-items: center;
    padding: 20px 24px;
    border-bottom: 1px solid #e2e8f0;
}
.email-modal-header h3 {
    margin: 0;
    font-size: 1.2rem;
    font-weight: 600;
}
.email-modal-close {
    font-size: 28px;
    cursor: pointer;
    color: #94a3b8;
}
.email-modal-close:hover {
    color: #a04100;
}
.email-modal-body {
    padding: 24px;
}
.email-modal-body .form-group {
    margin-bottom: 20px;
}
.email-modal-body label {
    display: block;
    font-weight: 500;
    margin-bottom: 8px;
    color: #0f172a;
}
.email-modal-body .form-control {
    width: 100%;
    padding: 10px 14px;
    border: 1px solid #e2e8f0;
    border-radius: 10px;
    font-size: 0.9rem;
}
.email-modal-body .form-control:focus {
    outline: none;
    border-color: #a04100;
    box-shadow: 0 0 0 3px rgba(160,65,0,0.1);
}
.email-modal-body .form-actions {
    display: flex;
    gap: 12px;
    justify-content: flex-end;
    margin-top: 24px;
}
.btn-submit {
    background: #a04100;
    color: white;
    border: none;
    padding: 10px 20px;
    border-radius: 10px;
    cursor: pointer;
}
.btn-submit:hover {
    background: #ff6b00;
}
.btn-cancel {
    background: white;
    border: 1px solid #e2e8f0;
    padding: 10px 20px;
    border-radius: 10px;
    cursor: pointer;
}
/* Responsive */
@media (max-width: 1200px) {
    .stats-row {
        grid-template-columns: repeat(2, 1fr);
    }
}
@media (max-width: 768px) {
    .dashboard-wrapper {
        padding: 16px;
    }
    .stats-row {
        grid-template-columns: 1fr;
    }
    .welcome-section {
        flex-direction: column;
        align-items: flex-start;
    }
    .welcome-actions {
        width: 100%;
    }
    .btn-outline,
    .btn-primary {
        flex: 1;
        justify-content: center;
    }
    .table-header {
        flex-direction: column;
        align-items: flex-start;
        gap: 12px;
    }
    .modern-table {
        min-width: 700px;
    }
}
</style>

<script>
// Print functionality
document.getElementById('printDashboardBtn').addEventListener('click', function() {
    window.print();
});

// Email modal functionality
const emailModal = document.getElementById('emailModal');
const emailBtn = document.getElementById('emailReportBtn');
const closeModal = document.querySelector('.email-modal-close');
const closeModalBtn = document.querySelector('.email-modal-close-btn');

emailBtn.addEventListener('click', function() {
    emailModal.style.display = 'flex';
});

function closeModalFunc() {
    emailModal.style.display = 'none';
}
closeModal.addEventListener('click', closeModalFunc);
if (closeModalBtn) closeModalBtn.addEventListener('click', closeModalFunc);

// Close modal when clicking outside content
window.addEventListener('click', function(e) {
    if (e.target === emailModal) {
        closeModalFunc();
    }
});

// Handle form submission via AJAX (optional, fallback to normal POST)
document.getElementById('emailForm').addEventListener('submit', function(e) {
    // Biarkan form submit normal ke route admin.dashboard.email
    // Pastikan route tersebut sudah dibuat di web.php
    // Jika belum, Anda bisa mengganti action dengan mailto: atau hanya alert
    // Untuk sementara, kita bisa override dengan alert jika route belum ada
    e.preventDefault();
    alert('Fungsi email sedang dalam pengembangan. Rencana: mengirim laporan dashboard ke ' + document.getElementById('recipient_email').value);
    closeModalFunc();
});
</script>
@endsection
