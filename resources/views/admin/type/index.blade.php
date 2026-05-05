@extends('layouts.admin.app')

@section('title', 'Type Units')

@section('content')
<div class="type-wrapper">
    <div class="type-container">
        <!-- Header Section -->
        <div class="header-section">
            <div class="header-left">
                <h1 class="page-title">Type Units</h1>
                <p class="page-subtitle">Manage and organize unit types</p>
            </div>
            <div class="header-right">
                <a href="{{ route('admin.type.create') }}" class="btn-create">
                    <span class="material-icons">add</span>
                    Create New Type
                </a>
            </div>
        </div>

        <!-- Stats Cards -->
        <div class="stats-grid">
            <div class="stat-card">
                <div class="stat-icon orange-light">
                    <span class="material-icons orange">category</span>
                </div>
                <div class="stat-content">
                    <span class="stat-label">Total Types</span>
                    <span class="stat-value">{{ $types->total() }}</span>
                </div>
            </div>

            <div class="stat-card">
                <div class="stat-icon green-light">
                    <span class="material-icons green">check_circle</span>
                </div>
                <div class="stat-content">
                    <span class="stat-label">Active Types</span>
                    <span class="stat-value text-green">{{ $types->where('is_active', true)->count() }}</span>
                </div>
            </div>

            <div class="stat-card">
                <div class="stat-icon purple-light">
                    <span class="material-icons purple">layers</span>
                </div>
                <div class="stat-content">
                    <span class="stat-label">Total Units</span>
                    <span class="stat-value">{{ $totalUnits ?? 0 }}</span>
                </div>
            </div>

            <div class="stat-card">
                <div class="stat-icon orange-light">
                    <span class="material-icons orange">schedule</span>
                </div>
                <div class="stat-content">
                    <span class="stat-label">Last Updated</span>
                    <span class="stat-value small">{{ $lastUpdated ?? 'Today' }}</span>
                </div>
            </div>
        </div>

        <!-- Filter Section -->
        <div class="filter-section">
            <form method="GET" action="{{ route('admin.type.index') }}" class="filter-form">
                <div class="filter-left">
                    <div class="search-box">
                        <span class="material-icons search-icon">search</span>
                        <input type="text"
                               name="search"
                               class="search-input"
                               placeholder="Search by name, code or description..."
                               value="{{ request('search') }}">
                    </div>
                </div>
                <div class="filter-right">
                    <select name="status" class="filter-select">
                        <option value="">All Status</option>
                        <option value="active" {{ request('status') == 'active' ? 'selected' : '' }}>Active</option>
                        <option value="inactive" {{ request('status') == 'inactive' ? 'selected' : '' }}>Inactive</option>
                    </select>
                    <button type="submit" class="btn-filter">
                        <span class="material-icons">filter_alt</span>
                        Apply
                    </button>
                    <a href="{{ route('admin.type.index') }}" class="btn-reset">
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
                        <th>Type Info</th>
                        <th>Code</th>
                        <th>Description</th>
                        <th>Units Count</th>
                        <th>Status</th>
                        <th>Last Updated</th>
                        <th class="text-right">Actions</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($types as $type)
                    <tr>
                        <td>
                            <div class="type-info">
                                <div class="type-icon orange-light">
                                    @if($type->icon)
                                        <span class="material-icons orange">{{ $type->icon }}</span>
                                    @else
                                        <span class="material-icons orange">category</span>
                                    @endif
                                </div>
                                <div class="type-details">
                                    <span class="type-name">{{ $type->nama }}</span>
                                </div>
                            </div>
                        </td>
                        <td>
                            <span class="type-code">{{ $type->kode }}</span>
                        </td>
                        <td>
                            <span class="type-description">{{ Str::limit($type->deskripsi, 50) ?: '-' }}</span>
                        </td>
                        <td>
                            <span class="units-count">{{ $type->units_count ?? 0 }} units</span>
                        </td>
                        <td>
                            @if($type->is_active)
                                <span class="status-badge status-active">Active</span>
                            @else
                                <span class="status-badge status-inactive">Inactive</span>
                            @endif
                        </td>
                        <td>
                            <span class="date-info">{{ $type->updated_at->format('d M Y') }}</span>
                        </td>
                        <td class="text-right">
                            <div class="action-group">
                                <a href="{{ route('admin.type.edit', $type->id) }}" class="action-btn edit-btn" title="Edit">
                                    <span class="material-icons">edit</span>
                                </a>
                                <form action="{{ route('admin.type.destroy', $type->id) }}"
                                      method="POST"
                                      class="d-inline"
                                      onsubmit="return confirm('Are you sure you want to delete this type?')">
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
                                <span class="material-icons empty-icon">category</span>
                                <h3>No Types Found</h3>
                                <p>Try adjusting your search or filter to find what you're looking for.</p>
                                <a href="{{ route('admin.type.create') }}" class="btn-create">
                                    <span class="material-icons">add</span>
                                    Add New Type
                                </a>
                            </div>
                        </td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        <!-- Pagination -->
        @if($types->hasPages())
        <div class="pagination-wrapper">
            <div class="pagination-info">
                Showing {{ $types->firstItem() ?? 0 }} to {{ $types->lastItem() ?? 0 }} of {{ $types->total() }} entries
            </div>
            <div class="pagination-links">
                {{ $types->links() }}
            </div>
        </div>
        @endif
    </div>
</div>

<style>
.type-wrapper {
    padding: 24px;
    background: #f8fafc;
    min-height: 100vh;
}

.type-container {
    max-width: 1400px;
    margin: 0 auto;
}

/* Header Section */
.header-section {
    display: flex;
    justify-content: space-between;
    align-items: center;
    margin-bottom: 32px;
    flex-wrap: wrap;
    gap: 20px;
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

/* Stats Grid */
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
    border-color: #a04100;
}

.stat-icon {
    width: 52px;
    height: 52px;
    border-radius: 14px;
    display: flex;
    align-items: center;
    justify-content: center;
}

.stat-icon .material-icons {
    font-size: 26px;
}

.orange-light {
    background: #fff0e6;
}

.green-light {
    background: #f0fdf4;
}

.purple-light {
    background: #f3e8ff;
}

.orange {
    color: #a04100;
}

.green {
    color: #10b981;
}

.purple {
    color: #a78bfa;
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
    line-height: 1.2;
}

.stat-value.small {
    font-size: 1rem;
}

.text-green {
    color: #10b981;
}

/* Filter Section */
.filter-section {
    background: white;
    border-radius: 16px;
    border: 1px solid #e2e8f0;
    padding: 20px;
    margin-bottom: 24px;
}

.filter-form {
    display: flex;
    justify-content: space-between;
    align-items: center;
    gap: 20px;
    flex-wrap: wrap;
}

.filter-left {
    flex: 1;
    min-width: 300px;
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
    flex-wrap: wrap;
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
    min-width: 140px;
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

/* Table Container */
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

/* Type Info */
.type-info {
    display: flex;
    align-items: center;
    gap: 12px;
}

.type-icon {
    width: 44px;
    height: 44px;
    border-radius: 12px;
    display: flex;
    align-items: center;
    justify-content: center;
}

.type-icon .material-icons {
    font-size: 22px;
}

.type-details {
    display: flex;
    flex-direction: column;
}

.type-name {
    font-weight: 600;
    color: #0f172a;
}

.type-code {
    font-family: monospace;
    font-size: 0.9rem;
    color: #64748b;
    background: #f8fafc;
    padding: 4px 8px;
    border-radius: 6px;
}

.type-description {
    color: #475569;
    font-size: 0.9rem;
    line-height: 1.4;
}

.units-count {
    font-weight: 500;
    color: #0f172a;
}

/* Status Badges */
.status-badge {
    display: inline-block;
    padding: 6px 12px;
    border-radius: 30px;
    font-size: 0.8rem;
    font-weight: 500;
    min-width: 80px;
    text-align: center;
}

.status-active {
    background: #f0fdf4;
    color: #10b981;
}

.status-inactive {
    background: #fef2f2;
    color: #ef4444;
}

.date-info {
    color: #64748b;
    font-size: 0.9rem;
}

/* Action Group */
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

/* Pagination */
.pagination-wrapper {
    display: flex;
    justify-content: space-between;
    align-items: center;
    margin-top: 24px;
    padding: 16px 0;
    flex-wrap: wrap;
    gap: 12px;
}

.pagination-info {
    color: #64748b;
    font-size: 0.9rem;
}

.pagination-links .pagination {
    display: flex;
    gap: 5px;
    list-style: none;
    padding: 0;
    margin: 0;
}

.pagination-links .page-item .page-link {
    width: 38px;
    height: 38px;
    display: flex;
    align-items: center;
    justify-content: center;
    border-radius: 10px;
    border: 1px solid #e2e8f0;
    color: #64748b;
    font-weight: 500;
    text-decoration: none;
    transition: all 0.2s ease;
}

.pagination-links .page-item.active .page-link {
    background: #a04100;
    border-color: #a04100;
    color: white;
}

.pagination-links .page-item .page-link:hover {
    background: #f8fafc;
    border-color: #a04100;
    color: #a04100;
}

.text-right {
    text-align: right;
}

.d-inline {
    display: inline;
}

/* Responsive */
@media (max-width: 1200px) {
    .stats-grid {
        grid-template-columns: repeat(2, 1fr);
    }
}

@media (max-width: 768px) {
    .type-wrapper {
        padding: 16px;
    }

    .header-section {
        flex-direction: column;
        align-items: flex-start;
    }

    .stats-grid {
        grid-template-columns: 1fr;
    }

    .filter-left {
        min-width: 100%;
    }

    .filter-right {
        width: 100%;
    }

    .filter-select,
    .btn-filter,
    .btn-reset {
        flex: 1;
    }

    .pagination-wrapper {
        flex-direction: column;
        align-items: flex-start;
    }
}
</style>
@endsection
