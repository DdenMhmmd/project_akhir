@extends('layouts.admin.app')

@section('title', 'Unit Inventory')

@section('content')
    <div class="content-wrapper">
        <div class="row">
            <div class="col-12">
                <div class="header-section">
                    <div class="header-left">
                        <h1 class="page-title">Unit Inventory</h1>
                        <p class="page-subtitle">Manage and monitor all unit inventories</p>
                    </div>
                    <div class="header-right">
                        <a href="{{ route('admin.unit.create') }}" class="btn-create">
                            <span class="material-icons">add</span>
                            Create New Unit
                        </a>
                    </div>
                </div>

                <div class="filter-section">
                    <form method="GET" action="{{ route('admin.unit.index') }}" class="filter-form">
                        <div class="filter-left">
                            <div class="search-box">
                                <span class="material-icons search-icon">search</span>
                                <input type="text" name="search" class="search-input"
                                    placeholder="Search by name, officer, location..." value="{{ request('search') }}">
                            </div>
                        </div>
                        <div class="filter-right">
                            <select name="jenis" class="filter-select">
                                <option value="">All Types</option>
                                @foreach($jenisList as $j)
                                    <option value="{{ $j }}" {{ request('jenis') == $j ? 'selected' : '' }}>{{ $j }}</option>
                                @endforeach
                            </select>
                            <select name="status" class="filter-select">
                                <option value="">All Status</option>
                                <option value="Open" {{ request('status') == 'Open' ? 'selected' : '' }}>Open</option>
                                <option value="Closed" {{ request('status') == 'Closed' ? 'selected' : '' }}>Closed</option>
                                <option value="Maintenance" {{ request('status') == 'Maintenance' ? 'selected' : '' }}>
                                    Maintenance</option>
                            </select>
                            <button type="submit" class="btn-filter">
                                <span class="material-icons">filter_alt</span>
                                Apply
                            </button>
                            <a href="{{ route('admin.unit.index') }}" class="btn-reset">
                                <span class="material-icons">refresh</span>
                                Reset
                            </a>
                        </div>
                    </form>
                </div>

                <div class="table-container">
                    <table class="modern-table">
                        <thead>
                            <tr>
                                <th>Unit Info</th>
                                <th>Jenis</th>
                                <th>Status</th>
                                <th>Kapasitas</th>
                                <th class="text-right">Actions</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse($units as $item)
                                <tr>
                                    <td>
                                        <div class="unit-info">
                                            <div class="unit-icon orange-light">
                                                <span class="material-icons orange">apartment</span>
                                            </div>
                                            <div class="unit-details">
                                                <span class="unit-name">{{ $item->nama }}</span>
                                                <span class="unit-code">{{ $item->kode }}</span>
                                            </div>
                                        </div>
                                    </td>
                                    <td>
                                        <span class="jenis-badge">{{ $item->jenis }}</span>
                                    </td>
                                    <td>
                                        @php
                                            $statusClasses = [
                                                'Open' => 'status-open',
                                                'Closed' => 'status-closed',
                                                'Maintenance' => 'status-maintenance'
                                            ];
                                            $statusClass = $statusClasses[$item->status] ?? 'status-default';
                                        @endphp
                                        <span class="status-badge {{ $statusClass }}">
                                            {{ $item->status }}
                                        </span>
                                    </td>
                                    <td>
                                        <span class="info-text">
                                            <span class="material-icons">group</span>
                                            {{ $item->kapasitas }} orang
                                        </span>
                                    </td>
                                    <td class="text-right">
                                        <div class="action-group">
                                            <a href="{{ route('admin.unit.show', $item->id) }}" class="action-btn view-btn"
                                                title="View">
                                                <span class="material-icons">visibility</span>
                                            </a>
                                            <a href="{{ route('admin.unit.edit', $item->id) }}" class="action-btn edit-btn"
                                                title="Edit">
                                                <span class="material-icons">edit</span>
                                            </a>
                                            <form action="{{ route('admin.unit.destroy', $item->id) }}" method="POST"
                                                class="d-inline"
                                                onsubmit="return confirm('Are you sure you want to delete this unit?')">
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
                                    <td colspan="5">
                                        <div class="empty-state">
                                            <span class="material-icons empty-icon">inventory</span>
                                            <h3>No unit Found</h3>
                                            <p>Try adjusting your search or filter to find what you're looking for.</p>
                                            <a href="{{ route('admin.unit.create') }}" class="btn-create">
                                                <span class="material-icons">add</span>
                                                Add New Unit
                                            </a>
                                        </div>
                                    </td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>

                <!-- Custom Pagination -->
                @if($units->hasPages())
                    <div class="custom-pagination">
                        <div class="pagination-info">
                            Showing {{ $units->firstItem() }} to {{ $units->lastItem() }} of {{ $units->total() }} entries
                        </div>

                        <div class="pagination-controls">
                            @if ($units->onFirstPage())
                                <button class="pagination-btn disabled" disabled>
                                    <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor"
                                        stroke-width="2">
                                        <polyline points="15 18 9 12 15 6"></polyline>
                                    </svg>
                                </button>
                            @else
                                <a href="{{ $units->previousPageUrl() }}" class="pagination-btn">
                                    <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor"
                                        stroke-width="2">
                                        <polyline points="15 18 9 12 15 6"></polyline>
                                    </svg>
                                </a>
                            @endif

                            <div class="pagination-numbers">
                                @php
                                    $current = $units->currentPage();
                                    $last = $units->lastPage();
                                    $start = max(1, $current - 2);
                                    $end = min($last, $current + 2);
                                @endphp

                                @if($start > 1)
                                    <a href="{{ $units->url(1) }}" class="page-num">1</a>
                                    @if($start > 2)
                                        <span class="page-dots">...</span>
                                    @endif
                                @endif

                                @for($i = $start; $i <= $end; $i++)
                                    @if($i == $current)
                                        <span class="page-num active">{{ $i }}</span>
                                    @else
                                        <a href="{{ $units->url($i) }}" class="page-num">{{ $i }}</a>
                                    @endif
                                @endfor

                                @if($end < $last)
                                    @if($end < $last - 1)
                                        <span class="page-dots">...</span>
                                    @endif
                                    <a href="{{ $units->url($last) }}" class="page-num">{{ $last }}</a>
                                @endif
                            </div>

                            @if ($units->hasMorePages())
                                <a href="{{ $units->nextPageUrl() }}" class="pagination-btn">
                                    <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor"
                                        stroke-width="2">
                                        <polyline points="9 18 15 12 9 6"></polyline>
                                    </svg>
                                </a>
                            @else
                                <button class="pagination-btn disabled" disabled>
                                    <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor"
                                        stroke-width="2">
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

        .btn-reset,
        .btn-export {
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

        .btn-reset:hover,
        .btn-export:hover {
            background: #f8fafc;
            border-color: #a04100;
            color: #a04100;
            transform: translateY(-1px);
        }

        .btn-filter .material-icons,
        .btn-reset .material-icons,
        .btn-export .material-icons {
            font-size: 18px;
        }

        .table-container {
            background: white;
            border-radius: 16px;
            border: 1px solid #e2e8f0;
            overflow: hidden;
        }

        .modern-table {
            width: 100%;
            border-collapse: collapse;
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
            white-space: nowrap;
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
        }

        .unit-info {
            display: flex;
            align-items: center;
            gap: 12px;
        }

        .unit-icon {
            width: 44px;
            height: 44px;
            border-radius: 12px;
            display: flex;
            align-items: center;
            justify-content: center;
        }

        .unit-icon .material-icons {
            font-size: 22px;
        }

        .orange-light {
            background: #fff0e6;
        }

        .orange {
            color: #a04100;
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

        .jenis-badge {
            display: inline-block;
            padding: 6px 14px;
            background: #fff0e6;
            border: 1px solid #ffe0cc;
            border-radius: 30px;
            font-size: 0.85rem;
            color: #a04100;
        }

        .status-badge {
            display: inline-block;
            padding: 6px 14px;
            border-radius: 30px;
            font-size: 0.85rem;
            font-weight: 500;
            min-width: 100px;
            text-align: center;
        }

        .status-open {
            background: #f0fdf4;
            color: #10b981;
        }

        .status-closed {
            background: #fef2f2;
            color: #ef4444;
        }

        .status-maintenance {
            background: #fffbeb;
            color: #f59e0b;
        }

        .status-default {
            background: #f1f5f9;
            color: #64748b;
        }

        .info-text {
            display: inline-flex;
            align-items: center;
            gap: 6px;
            color: #475569;
        }

        .info-text .material-icons {
            font-size: 16px;
            color: #94a3b8;
        }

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

        @media (max-width: 768px) {
            .custom-pagination {
                flex-direction: column;
                gap: 12px;
                align-items: flex-start;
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

            .filter-right {
                flex-direction: column;
                width: 100%;
            }

            .filter-select,
            .btn-filter,
            .btn-reset,
            .btn-export {
                width: 100%;
            }

            .pagination-wrapper {
                flex-direction: column;
                align-items: flex-start;
                gap: 12px;
            }

            .pagination-links .pagination {
                gap: 4px;
                flex-wrap: wrap;
            }

            .pagination-links .page-item .page-link {
                min-width: 32px;
                height: 32px;
                font-size: 0.75rem;
                padding: 0 6px;
            }

        }
    </style>
@endsection
