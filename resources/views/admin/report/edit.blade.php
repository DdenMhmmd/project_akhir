@extends('layouts.admin.app')

@section('title', 'Edit Report')

@section('content')
<div class="content-wrapper">
    <div class="row">
        <div class="col-12">
            <!-- Header -->
            <div class="header-section">
                <div class="header-left">
                    <h1 class="page-title">Edit Report</h1>
                    <p class="page-subtitle">Update report configuration</p>
                </div>
                <div class="header-right">
                    <a href="{{ route('admin.report.index') }}" class="btn-back">
                        <span class="material-icons">arrow_back</span>
                        Back to Reports
                    </a>
                </div>
            </div>

            <!-- Form Card -->
            <div class="form-card">
                <form action="{{ route('admin.report.update', $report->id) }}" method="POST" id="editReportForm">
                    @csrf
                    @method('PUT')

                    <div class="form-grid">
                        <!-- Left Column -->
                        <div class="form-column">
                            <div class="form-group">
                                <label for="report_id">Report ID</label>
                                <input type="text" class="form-control" value="{{ $report->report_id }}" disabled>
                                <small class="form-text text-muted">Auto-generated, cannot be changed.</small>
                            </div>

                            <div class="form-group">
                                <label for="title">Title <span class="text-danger">*</span></label>
                                <input type="text" name="title" id="title" class="form-control @error('title') is-invalid @enderror"
                                       value="{{ old('title', $report->title) }}" required>
                                @error('title') <div class="invalid-feedback">{{ $message }}</div> @enderror
                            </div>

                            <div class="form-group">
                                <label for="unit_id">Unit (Optional)</label>
                                <select name="unit_id" id="unit_id" class="form-select @error('unit_id') is-invalid @enderror">
                                    <option value="">All Units</option>
                                    @foreach($units as $unit)
                                        <option value="{{ $unit->id }}" {{ old('unit_id', $report->unit_id) == $unit->id ? 'selected' : '' }}>
                                            {{ $unit->nama }} ({{ $unit->kode }})
                                        </option>
                                    @endforeach
                                </select>
                                @error('unit_id') <div class="invalid-feedback">{{ $message }}</div> @enderror
                            </div>

                            <div class="form-group">
                                <label for="type">Report Type <span class="text-danger">*</span></label>
                                <select name="type" id="type" class="form-select @error('type') is-invalid @enderror" required>
                                    <option value="ratings" {{ old('type', $report->type) == 'ratings' ? 'selected' : '' }}>Ratings Report</option>
                                    <option value="feedback" {{ old('type', $report->type) == 'feedback' ? 'selected' : '' }}>Feedback Report</option>
                                    <option value="unit_analysis" {{ old('type', $report->type) == 'unit_analysis' ? 'selected' : '' }}>Unit Analysis</option>
                                    <option value="monthly_summary" {{ old('type', $report->type) == 'monthly_summary' ? 'selected' : '' }}>Monthly Summary</option>
                                    <option value="custom" {{ old('type', $report->type) == 'custom' ? 'selected' : '' }}>Custom Report</option>
                                </select>
                                @error('type') <div class="invalid-feedback">{{ $message }}</div> @enderror
                            </div>

                            <div class="form-row">
                                <div class="form-group half">
                                    <label for="date_range_start">Date Range Start</label>
                                    <input type="date" name="date_range_start" id="date_range_start" class="form-control @error('date_range_start') is-invalid @enderror"
                                           value="{{ old('date_range_start', $report->date_range_start ? \Carbon\Carbon::parse($report->date_range_start)->format('Y-m-d') : '') }}">
                                    @error('date_range_start') <div class="invalid-feedback">{{ $message }}</div> @enderror
                                </div>
                                <div class="form-group half">
                                    <label for="date_range_end">Date Range End</label>
                                    <input type="date" name="date_range_end" id="date_range_end" class="form-control @error('date_range_end') is-invalid @enderror"
                                           value="{{ old('date_range_end', $report->date_range_end ? \Carbon\Carbon::parse($report->date_range_end)->format('Y-m-d') : '') }}">
                                    @error('date_range_end') <div class="invalid-feedback">{{ $message }}</div> @enderror
                                </div>
                            </div>

                            <div class="form-group">
                                <label for="format">Export Format <span class="text-danger">*</span></label>
                                <div class="format-options">
                                    <label class="format-option">
                                        <input type="radio" name="format" value="pdf" {{ old('format', $report->format) == 'pdf' ? 'checked' : '' }}>
                                        <span class="format-badge pdf">PDF</span>
                                    </label>
                                    <label class="format-option">
                                        <input type="radio" name="format" value="excel" {{ old('format', $report->format) == 'excel' ? 'checked' : '' }}>
                                        <span class="format-badge excel">Excel</span>
                                    </label>
                                    <label class="format-option">
                                        <input type="radio" name="format" value="csv" {{ old('format', $report->format) == 'csv' ? 'checked' : '' }}>
                                        <span class="format-badge csv">CSV</span>
                                    </label>
                                </div>
                                @error('format') <div class="invalid-feedback">{{ $message }}</div> @enderror
                            </div>
                        </div>

                        <!-- Right Column -->
                        <div class="form-column">
                            <div class="form-group">
                                <label class="section-label">Include Options</label>
                                <div class="checkbox-group">
                                    @php
                                        $config = json_decode($report->config, true) ?? [];
                                    @endphp
                                    <label class="checkbox-option">
                                        <input type="checkbox" name="include_charts" value="1" {{ old('include_charts', $config['include_charts'] ?? false) ? 'checked' : '' }}>
                                        <span class="checkmark"></span>
                                        <span class="checkbox-label">Include Charts & Graphs</span>
                                    </label>
                                    <label class="checkbox-option">
                                        <input type="checkbox" name="include_tables" value="1" {{ old('include_tables', $config['include_tables'] ?? false) ? 'checked' : '' }}>
                                        <span class="checkmark"></span>
                                        <span class="checkbox-label">Include Data Tables</span>
                                    </label>
                                    <label class="checkbox-option">
                                        <input type="checkbox" name="include_summary" value="1" {{ old('include_summary', $config['include_summary'] ?? false) ? 'checked' : '' }}>
                                        <span class="checkmark"></span>
                                        <span class="checkbox-label">Include Executive Summary</span>
                                    </label>
                                </div>
                            </div>

                            <div class="info-box">
                                <div class="info-icon">
                                    <span class="material-icons">info</span>
                                </div>
                                <div class="info-content">
                                    <strong>Status:</strong>
                                    <span class="status-badge" style="background: {{ $report->status == 'generated' ? '#f0fdf4' : ($report->status == 'pending' ? '#fffbeb' : '#fef2f2') }}; color: {{ $report->status == 'generated' ? '#10b981' : ($report->status == 'pending' ? '#f59e0b' : '#ef4444') }};">
                                        {{ ucfirst($report->status) }}
                                    </span>
                                    <br>
                                    <small>Last updated: {{ $report->updated_at->format('d M Y H:i') }}</small>
                                </div>
                            </div>
                        </div>
                    </div>

                    <div class="form-actions">
                        <a href="{{ route('admin.report.index') }}" class="btn-cancel">Cancel</a>
                        <button type="submit" class="btn-save">
                            <span class="material-icons">save</span>
                            Update Report
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>
@endsection

@push('styles')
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
        margin-bottom: 28px;
    }

    .page-title {
        font-size: 1.8rem;
        font-weight: 600;
        color: #0f172a;
        margin: 0 0 4px 0;
    }

    .page-subtitle {
        color: #64748b;
        margin: 0;
    }

    .btn-back {
        display: inline-flex;
        align-items: center;
        gap: 8px;
        padding: 10px 20px;
        background: white;
        border: 1px solid #e2e8f0;
        border-radius: 10px;
        color: #475569;
        text-decoration: none;
        font-weight: 500;
        transition: all 0.2s;
    }

    .btn-back:hover {
        background: #f8fafc;
        border-color: #cbd5e1;
    }

    .form-card {
        background: white;
        border-radius: 20px;
        border: 1px solid #e2e8f0;
        padding: 32px;
        box-shadow: 0 1px 3px rgba(0,0,0,0.02);
    }

    .form-grid {
        display: grid;
        grid-template-columns: 1fr 1fr;
        gap: 32px;
    }

    .form-group {
        margin-bottom: 24px;
    }

    .form-group label {
        display: block;
        font-weight: 500;
        margin-bottom: 8px;
        color: #0f172a;
        font-size: 0.9rem;
    }

    .form-control, .form-select {
        width: 100%;
        padding: 10px 14px;
        border: 1px solid #e2e8f0;
        border-radius: 12px;
        font-size: 0.95rem;
        transition: all 0.2s;
    }

    .form-control:focus, .form-select:focus {
        outline: none;
        border-color: #38bdf8;
        box-shadow: 0 0 0 3px rgba(56,189,248,0.1);
    }

    .form-control[disabled] {
        background: #f1f5f9;
        color: #64748b;
    }

    .form-row {
        display: flex;
        gap: 16px;
    }

    .form-row .half {
        flex: 1;
    }

    .format-options {
        display: flex;
        gap: 16px;
        flex-wrap: wrap;
    }

    .format-option {
        display: inline-flex;
        align-items: center;
        gap: 8px;
        cursor: pointer;
    }

    .format-option input {
        margin: 0;
    }

    .format-badge {
        padding: 6px 16px;
        border-radius: 30px;
        font-size: 0.85rem;
        font-weight: 500;
    }

    .format-badge.pdf {
        background: #fef2f2;
        color: #ef4444;
        border: 1px solid #fee2e2;
    }
    .format-badge.excel {
        background: #f0fdf4;
        color: #10b981;
        border: 1px solid #dcfce7;
    }
    .format-badge.csv {
        background: #e0f2fe;
        color: #38bdf8;
        border: 1px solid #d9f0ff;
    }

    .checkbox-group {
        background: #f8fafc;
        border-radius: 16px;
        padding: 16px;
        border: 1px solid #e2e8f0;
    }

    .checkbox-option {
        display: flex;
        align-items: center;
        gap: 12px;
        padding: 8px 0;
        cursor: pointer;
    }

    .checkbox-option input {
        width: 18px;
        height: 18px;
        margin: 0;
        accent-color: #38bdf8;
    }

    .checkbox-label {
        font-size: 0.95rem;
        color: #0f172a;
    }

    .info-box {
        background: #f0f9ff;
        border-radius: 16px;
        padding: 16px;
        display: flex;
        gap: 12px;
        border: 1px solid #d9f0ff;
        margin-top: 24px;
    }

    .info-icon .material-icons {
        color: #38bdf8;
        font-size: 24px;
    }

    .info-content {
        flex: 1;
        font-size: 0.9rem;
        color: #0f172a;
    }

    .form-actions {
        display: flex;
        justify-content: flex-end;
        gap: 16px;
        margin-top: 32px;
        padding-top: 24px;
        border-top: 1px solid #e2e8f0;
    }

    .btn-cancel {
        padding: 10px 24px;
        background: white;
        border: 1px solid #e2e8f0;
        border-radius: 10px;
        color: #64748b;
        text-decoration: none;
        font-weight: 500;
        transition: all 0.2s;
    }

    .btn-cancel:hover {
        background: #f8fafc;
        border-color: #cbd5e1;
    }

    .btn-save {
        display: inline-flex;
        align-items: center;
        gap: 8px;
        padding: 10px 28px;
        background: #38bdf8;
        border: none;
        border-radius: 10px;
        color: white;
        font-weight: 500;
        cursor: pointer;
        transition: all 0.2s;
    }

    .btn-save:hover {
        background: #0284c7;
        transform: translateY(-1px);
        box-shadow: 0 4px 12px rgba(56,189,248,0.3);
    }

    .text-danger {
        color: #ef4444;
    }

    .invalid-feedback {
        color: #ef4444;
        font-size: 0.8rem;
        margin-top: 4px;
    }

    .is-invalid {
        border-color: #ef4444;
    }

    @media (max-width: 768px) {
        .form-grid {
            grid-template-columns: 1fr;
        }
        .form-row {
            flex-direction: column;
        }
    }
</style>
@endpush
