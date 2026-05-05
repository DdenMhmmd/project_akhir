@extends('layouts.admin.app')

@section('title', 'Ratings & Feedback')

@section('content')
    <div class="content-wrapper">
        <div class="row">
            <div class="col-12">
                <!-- Header Section -->
                <div class="header-section">
                    <div class="header-left">
                        <h1 class="page-title">Ratings & Feedback</h1>
                        <p class="page-subtitle">Monitor and manage user feedback across all campus units</p>
                    </div>
                    <div class="header-right">
                        <a href="{{ route('admin.rating.create') }}" class="btn-create">
                            <span class="material-icons">add</span>
                            Create New Feedback
                        </a>
                    </div>
                </div>

                <!-- Stats Cards -->
                <div class="stats-grid">
                    <div class="stat-card">
                        <div class="stat-icon bg-primary-light">
                            <span class="material-icons">star</span>
                        </div>
                        <div class="stat-content">
                            <span class="stat-label">Total Ratings</span>
                            <span class="stat-value">{{ number_format($stats['total_ratings']) }}</span>
                        </div>
                    </div>
                    <div class="stat-card">
                        <div class="stat-icon bg-warning-light">
                            <span class="material-icons">trending_up</span>
                        </div>
                        <div class="stat-content">
                            <span class="stat-label">Average Rating</span>
                            <span class="stat-value">{{ $stats['average_rating'] }} / 5.0</span>
                            <div class="rating-stars">
                                @php
                                    $avg = (float) $stats['average_rating'];
                                    $full = floor($avg);
                                    $half = ($avg - $full) >= 0.5;
                                @endphp
                                @for($i = 1; $i <= 5; $i++)
                                    @if($i <= $full)
                                        <i class="fas fa-star text-warning"></i>
                                    @elseif($i == $full + 1 && $half)
                                        <i class="fas fa-star-half-alt text-warning"></i>
                                    @else
                                        <i class="far fa-star text-warning"></i>
                                    @endif
                                @endfor
                            </div>
                        </div>
                    </div>
                    <div class="stat-card">
                        <div class="stat-icon bg-danger-light">
                            <span class="material-icons">notifications</span>
                        </div>
                        <div class="stat-content">
                            <span class="stat-label">Pending Feedback</span>
                            <span class="stat-value">{{ number_format($stats['user_feedback']) }}</span>
                        </div>
                    </div>
                    <div class="stat-card">
                        <div class="stat-icon bg-success-light">
                            <span class="material-icons">emoji_events</span>
                        </div>
                        <div class="stat-content">
                            <span class="stat-label">Top Rated Unit</span>
                            <span class="stat-value">{{ $stats['top_rated_unit'] }}</span>
                            <small class="text-success">{{ $stats['top_rated_value'] }} ★</small>
                        </div>
                    </div>
                </div>

                <!-- Filter Section -->
                <div class="filter-section">
                    <form method="GET" action="{{ route('admin.rating.index') }}" class="filter-form">
                        <div class="filter-left">
                            <div class="search-box">
                                <span class="material-icons search-icon">search</span>
                                <input type="text" name="search" class="search-input"
                                    placeholder="Search by unit, reviewer, or comment..." value="{{ request('search') }}">
                            </div>
                        </div>
                        <div class="filter-right">
                            <select name="unit_id" class="filter-select">
                                <option value="">All Units</option>
                                @foreach($units as $unit)
                                    <option value="{{ $unit->id }}" {{ request('unit_id') == $unit->id ? 'selected' : '' }}>
                                        {{ $unit->nama }} ({{ $unit->kode }})
                                    </option>
                                @endforeach
                            </select>
                            <select name="status" class="filter-select">
                                <option value="">All Status</option>
                                <option value="Pending" {{ request('status') == 'Pending' ? 'selected' : '' }}>Pending</option>
                                <option value="Responded" {{ request('status') == 'Responded' ? 'selected' : '' }}>Responded</option>
                                <option value="Archived" {{ request('status') == 'Archived' ? 'selected' : '' }}>Archived</option>
                            </select>
                            <select name="rating_filter" class="filter-select">
                                <option value="">All Ratings</option>
                                <option value="5" {{ request('rating_filter') == '5' ? 'selected' : '' }}>5 Star</option>
                                <option value="4" {{ request('rating_filter') == '4' ? 'selected' : '' }}>4 Star</option>
                                <option value="3" {{ request('rating_filter') == '3' ? 'selected' : '' }}>3 Star</option>
                                <option value="2" {{ request('rating_filter') == '2' ? 'selected' : '' }}>2 Star</option>
                                <option value="1" {{ request('rating_filter') == '1' ? 'selected' : '' }}>1 Star</option>
                            </select>
                            <button type="submit" class="btn-filter">
                                <span class="material-icons">filter_alt</span>
                                Apply
                            </button>
                            <a href="{{ route('admin.rating.index') }}" class="btn-reset">
                                <span class="material-icons">refresh</span>
                                Reset
                            </a>
                        </div>
                    </form>
                </div>

                <!-- Table Section -->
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
                           @forelse($feedbacks as $item)
                            <tr>
                                <!-- Unit -->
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
                                <!-- Reviewer -->
                                <td>
                                    <div class="reviewer-info">
                                        <div class="reviewer-avatar">
                                            <span class="material-icons">person</span>
                                        </div>
                                        <span>{{ $item->display_name }}</span>
                                    </div>
                                </td>
                                <!-- Rating -->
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
                                <!-- Comment -->
                                <td>
                                    <div class="comment-preview" title="{{ $item->comment }}">
                                        {{ Str::limit($item->comment, 60) }}
                                    </div>
                                </td>
                                <!-- Date -->
                                <td>
                                    <span class="text-muted small">{{ $item->created_at->format('d M Y') }}</span>
                                </td>
                                <!-- Status -->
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
                                <!-- Actions -->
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
                                        <h3>No feedback found</h3>
                                        <p>Try adjusting your search or filter.</p>
                                        <a href="{{ route('admin.rating.create') }}" class="btn-create">Create New Feedback</a>
                                    </div>
                                </td>
                            </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>

                <!-- Custom Pagination -->
                @if($feedbacks->hasPages())
                    <div class="custom-pagination">
                        <div class="pagination-info">
                            Showing {{ $feedbacks->firstItem() }} to {{ $feedbacks->lastItem() }} of {{ $feedbacks->total() }} entries
                        </div>
                        <div class="pagination-controls">
                            @if ($feedbacks->onFirstPage())
                                <button class="pagination-btn disabled" disabled>
                                    <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                                        <polyline points="15 18 9 12 15 6"></polyline>
                                    </svg>
                                </button>
                            @else
                                <a href="{{ $feedbacks->previousPageUrl() }}" class="pagination-btn">
                                    <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                                        <polyline points="15 18 9 12 15 6"></polyline>
                                    </svg>
                                </a>
                            @endif

                            <div class="pagination-numbers">
                                @php
                                    $current = $feedbacks->currentPage();
                                    $last = $feedbacks->lastPage();
                                    $start = max(1, $current - 2);
                                    $end = min($last, $current + 2);
                                @endphp

                                @if($start > 1)
                                    <a href="{{ $feedbacks->url(1) }}" class="page-num">1</a>
                                    @if($start > 2)
                                        <span class="page-dots">...</span>
                                    @endif
                                @endif

                                @for($i = $start; $i <= $end; $i++)
                                    @if($i == $current)
                                        <span class="page-num active">{{ $i }}</span>
                                    @else
                                        <a href="{{ $feedbacks->url($i) }}" class="page-num">{{ $i }}</a>
                                    @endif
                                @endfor

                                @if($end < $last)
                                    @if($end < $last - 1)
                                        <span class="page-dots">...</span>
                                    @endif
                                    <a href="{{ $feedbacks->url($last) }}" class="page-num">{{ $last }}</a>
                                @endif
                            </div>

                            @if ($feedbacks->hasMorePages())
                                <a href="{{ $feedbacks->nextPageUrl() }}" class="pagination-btn">
                                    <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                                        <polyline points="9 18 15 12 9 6"></polyline>
                                    </svg>
                                </a>
                            @else
                                <button class="pagination-btn disabled" disabled>
                                    <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                                        <polyline points="9 18 15 12 9 6"></polyline>
                                    </svg>
                                </button>
                            @endif
                        </div>
                    </div>
                @endif
            </div>
        </div>
        </div>
<style>
        /* ===== TEMA ORANGE ===== */
        .content-wrapper {
            padding: 24px;
            background: #f8fafc;
            min-height: 100vh;
        }

        .header-section {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 32px;
        }

        .page-title {
            font-size: 1.8rem;
            font-weight: 600;
            color: #0f172a;
            margin: 0 0 4px 0;
            letter-spacing: -0.02em;
        }

        .page-subtitle {
            color: #64748b;
            margin: 0;
            font-size: 0.95rem;
        }

        .btn-create {
            display: inline-flex;
            align-items: center;
            gap: 8px;
            padding: 10px 20px;
            background: #a04100;
            color: white;
            border-radius: 10px;
            font-weight: 500;
            font-size: 0.95rem;
            text-decoration: none;
            transition: all 0.2s ease;
            border: none;
            cursor: pointer;
        }

        .btn-create:hover {
            background: #ff6b00;
            transform: translateY(-1px);
            box-shadow: 0 4px 12px rgba(160,65,0,0.3);
        }

        .btn-create .material-icons {
            font-size: 18px;
        }

        /* Stats Cards */
        .stats-grid {
            display: grid;
            grid-template-columns: repeat(4, 1fr);
            gap: 20px;
            margin-bottom: 32px;
        }

        .stat-card {
            background: white;
            border-radius: 16px;
            padding: 20px;
            display: flex;
            align-items: center;
            gap: 16px;
            border: 1px solid #e2e8f0;
            transition: all 0.2s ease;
        }

        .stat-card:hover {
            transform: translateY(-2px);
            box-shadow: 0 8px 24px rgba(0, 0, 0, 0.04);
        }

        .stat-icon {
            width: 52px;
            height: 52px;
            border-radius: 14px;
            display: flex;
            align-items: center;
            justify-content: center;
        }

        .bg-primary-light {
            background: #fff0e6;
            color: #a04100;
        }

        .bg-warning-light {
            background: #fffbeb;
            color: #f59e0b;
        }

        .bg-danger-light {
            background: #fef2f2;
            color: #ef4444;
        }

        .bg-success-light {
            background: #f0fdf4;
            color: #10b981;
        }

        .stat-content {
            display: flex;
            flex-direction: column;
        }

        .stat-label {
            color: #64748b;
            font-size: 0.85rem;
            margin-bottom: 4px;
        }

        .stat-value {
            font-size: 1.5rem;
            font-weight: 600;
            color: #0f172a;
        }

        .rating-stars {
            display: flex;
            gap: 2px;
            margin-top: 4px;
        }

        /* Filter Section */
        .filter-section {
            border-radius: 16px;
            padding: 20px;
            margin-bottom: 24px;
        }

        .filter-form {
            display: flex;
            justify-content: space-between;
            align-items: center;
            gap: 20px;
        }

        .filter-left {
            flex: 1;
            max-width: 400px;
        }

        .search-box {
            position: relative;
            width: 100%;
        }

        .search-icon {
            position: absolute;
            left: 14px;
            top: 50%;
            transform: translateY(-50%);
            color: #94a3b8;
            font-size: 18px;
        }

        .search-input {
            width: 100%;
            height: 44px;
            padding: 0 16px 0 44px;
            border: 1px solid #e2e8f0;
            border-radius: 10px;
            font-size: 0.95rem;
            transition: all 0.2s ease;
            background: white;
        }

        .search-input:focus {
            outline: none;
            border-color: #ff6b00;
            box-shadow: 0 0 0 3px rgba(255,107,0,0.1);
        }

        .filter-right {
            display: flex;
            align-items: center;
            gap: 10px;
        }

        .filter-select {
            height: 44px;
            padding: 0 14px;
            border: 1px solid #e2e8f0;
            border-radius: 10px;
            font-size: 0.95rem;
            color: #0f172a;
            background: white;
            cursor: pointer;
            min-width: 150px;
        }

        .filter-select:focus {
            outline: none;
            border-color: #ff6b00;
            box-shadow: 0 0 0 3px rgba(255,107,0,0.1);
        }

        .btn-filter {
            display: inline-flex;
            align-items: center;
            gap: 6px;
            padding: 0 16px;
            height: 44px;
            background: #a04100;
            color: white;
            border: none;
            border-radius: 10px;
            font-weight: 500;
            font-size: 0.95rem;
            cursor: pointer;
            transition: all 0.2s ease;
        }

        .btn-filter:hover {
            background: #ff6b00;
            transform: translateY(-1px);
            box-shadow: 0 4px 12px rgba(160,65,0,0.3);
        }

        .btn-reset {
            display: inline-flex;
            align-items: center;
            gap: 6px;
            padding: 0 16px;
            height: 44px;
            background: white;
            color: #64748b;
            border: 1px solid #e2e8f0;
            border-radius: 10px;
            font-weight: 500;
            font-size: 0.95rem;
            text-decoration: none;
            transition: all 0.2s ease;
        }

        .btn-reset:hover {
            background: #f8fafc;
            border-color: #a04100;
            color: #a04100;
            transform: translateY(-1px);
        }

        .btn-filter .material-icons,
        .btn-reset .material-icons {
            font-size: 18px;
        }

        /* Table */
        .table-container {
            background: white;
            border-radius: 16px;
            border: 1px solid #e2e8f0;
            overflow-x: auto;
        }

        .modern-table {
            width: 100%;
            border-collapse: collapse;
            min-width: 800px;
        }

        .modern-table thead tr {
            background: #f8fafc;
            border-bottom: 1px solid #e2e8f0;
        }

        .modern-table thead th {
            padding: 16px 20px;
            font-size: 0.85rem;
            font-weight: 600;
            color: #64748b;
            text-transform: uppercase;
            letter-spacing: 0.5px;
            text-align: left;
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

        /* Unit Info */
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

        /* Reviewer Info */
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

        .comment-preview {
            max-width: 250px;
            color: #475569;
            font-size: 0.85rem;
            overflow: hidden;
            text-overflow: ellipsis;
            white-space: nowrap;
            vertical-align: middle;
            line-height: normal;
        }

        /* Status Badges */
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

        /* Action Buttons */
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

        /* Empty State */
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

        /* Custom Pagination */
        .custom-pagination {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-top: 24px;
            padding: 20px 0;
            border-top: 1px solid #e2e8f0;
        }

        .pagination-info {
            font-size: 0.85rem;
            color: #64748b;
        }

        .pagination-controls {
            display: flex;
            align-items: center;
            gap: 10px;
        }

        .pagination-btn {
            display: inline-flex;
            align-items: center;
            gap: 6px;
            padding: 6px 14px;
            background: white;
            border: 1px solid #e2e8f0;
            border-radius: 8px;
            color: #475569;
            font-size: 0.8rem;
            font-weight: 500;
            text-decoration: none;
            cursor: pointer;
            transition: all 0.2s ease;
        }

        .pagination-btn:hover {
            background: #f8fafc;
            border-color: #a04100;
            color: #a04100;
        }

        .pagination-btn.disabled {
            opacity: 0.5;
            cursor: not-allowed;
        }

        .pagination-numbers {
            display: flex;
            align-items: center;
            gap: 6px;
        }

        .page-num {
            display: flex;
            align-items: center;
            justify-content: center;
            min-width: 34px;
            height: 34px;
            padding: 0 8px;
            background: white;
            border: 1px solid #e2e8f0;
            border-radius: 8px;
            color: #475569;
            font-size: 0.8rem;
            font-weight: 500;
            text-decoration: none;
            transition: all 0.2s ease;
        }

        .page-num:hover {
            background: #f8fafc;
            border-color: #a04100;
            color: #a04100;
        }

        .page-num.active {
            background: #a04100;
            border-color: #a04100;
            color: white;
        }

        .page-dots {
            color: #94a3b8;
            font-size: 0.8rem;
            padding: 0 4px;
        }

        /* Responsive */
        @media (max-width: 1200px) {
            .stats-grid {
                grid-template-columns: repeat(2, 1fr);
            }
        }

        @media (max-width: 992px) {
            .filter-form {
                flex-direction: column;
                align-items: stretch;
            }

            .filter-left {
                max-width: 100%;
            }

            .filter-right {
                flex-wrap: wrap;
            }

            .filter-select {
                flex: 1;
                min-width: 0;
            }
        }

        @media (max-width: 768px) {
            .content-wrapper {
                padding: 16px;
            }

            .header-section {
                flex-direction: column;
                align-items: flex-start;
                gap: 16px;
            }

            .stats-grid {
                grid-template-columns: 1fr;
            }

            .filter-right {
                flex-direction: column;
                width: 100%;
            }

            .filter-select,
            .btn-filter,
            .btn-reset {
                width: 100%;
            }

            .custom-pagination {
                flex-direction: column;
                align-items: flex-start;
                gap: 12px;
            }

            .pagination-controls {
                flex-wrap: wrap;
            }

            .page-num {
                min-width: 30px;
                height: 30px;
                font-size: 0.75rem;
            }

            .pagination-btn {
                padding: 5px 12px;
                font-size: 0.75rem;
            }

            .pagination-btn svg {
                width: 12px;
                height: 12px;
            }
        }
        .rating-stars-only {
        display: flex;
        align-items: center;
        gap: 3px;
        width: fit-content;
        }
            .rating-stars-only .star-full { color: #fbbf24; font-size: 1.1rem; }
            .rating-stars-only .star-half { color: #fbbf24; font-size: 1.1rem; }
            .rating-stars-only .star-empty { color: #d1d5db; font-size: 1.1rem; }
            .rating-stars-only .rating-number-helper { font-size: 0.7rem; color: #64748b; margin-left: 6px; }
    </style>
        @endsection
