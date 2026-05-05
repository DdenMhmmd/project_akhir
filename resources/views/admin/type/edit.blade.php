@extends('layouts.admin.app')

@section('title', 'Edit Type Unit')

@section('content')
<div class="type-wrapper">
    <div class="type-container">
        <!-- Header Section -->
        <div class="header-section">
            <div class="header-left">
                <h1 class="page-title">Edit Type Unit</h1>
                <p class="page-subtitle">Update type information</p>
            </div>
            <div class="header-right">
                <a href="{{ route('admin.type.index') }}" class="btn-back">
                    <span class="material-icons">arrow_back</span>
                    Back to List
                </a>
            </div>
        </div>

        <!-- Form Card -->
        <div class="form-card">
            <form method="POST" action="{{ route('admin.type.update', $type->id) }}" class="type-form">
                @csrf
                @method('PUT')

                @if($errors->any())
                    <div class="alert alert-danger">
                        <span class="material-icons">error</span>
                        <div>
                            <strong>Please fix the following errors:</strong>
                            <ul class="mt-2 mb-0">
                                @foreach($errors->all() as $error)
                                    <li>{{ $error }}</li>
                                @endforeach
                            </ul>
                        </div>
                    </div>
                @endif

                <div class="form-grid">
                    <!-- Left Column -->
                    <div class="form-left">
                        <div class="form-group">
                            <label for="kode" class="form-label">
                                Type Code <span class="text-danger">*</span>
                            </label>
                            <div class="input-wrapper">
                                <span class="input-icon">
                                    <span class="material-icons">qr_code</span>
                                </span>
                                <input type="text"
                                       id="kode"
                                       name="kode"
                                       value="{{ old('kode', $type->kode) }}"
                                       class="form-control @error('kode') is-invalid @enderror"
                                       placeholder="e.g., TYP001"
                                       required>
                            </div>
                            @error('kode')
                                <span class="error-message">{{ $message }}</span>
                            @enderror
                        </div>

                        <div class="form-group">
                            <label for="nama" class="form-label">
                                Type Name <span class="text-danger">*</span>
                            </label>
                            <div class="input-wrapper">
                                <span class="input-icon">
                                    <span class="material-icons">label</span>
                                </span>
                                <input type="text"
                                       id="nama"
                                       name="nama"
                                       value="{{ old('nama', $type->nama) }}"
                                       class="form-control @error('nama') is-invalid @enderror"
                                       placeholder="e.g., Academic"
                                       required>
                            </div>
                            @error('nama')
                                <span class="error-message">{{ $message }}</span>
                            @enderror
                        </div>

                        <div class="form-group">
                            <label for="deskripsi" class="form-label">Description</label>
                            <div class="input-wrapper">
                                <span class="input-icon">
                                    <span class="material-icons">description</span>
                                </span>
                                <textarea id="deskripsi"
                                          name="deskripsi"
                                          class="form-control @error('deskripsi') is-invalid @enderror"
                                          rows="4"
                                          placeholder="Enter type description">{{ old('deskripsi', $type->deskripsi) }}</textarea>
                            </div>
                            @error('deskripsi')
                                <span class="error-message">{{ $message }}</span>
                            @enderror
                        </div>
                    </div>

                    <!-- Right Column -->
                    <div class="form-right">
                        <div class="form-group">
                            <label for="icon" class="form-label">Icon</label>
                            <div class="icon-selector">
                                <input type="text"
                                       id="icon"
                                       name="icon"
                                       value="{{ old('icon', $type->icon ?? 'category') }}"
                                       class="form-control @error('icon') is-invalid @enderror"
                                       placeholder="material icon name">
                                <div class="icon-preview">
                                    <span class="material-icons">{{ old('icon', $type->icon ?? 'category') }}</span>
                                </div>
                            </div>
                            <small class="form-text">Material icon name (e.g., category, school, business)</small>
                            @error('icon')
                                <span class="error-message">{{ $message }}</span>
                            @enderror
                        </div>

                        <div class="form-group">
                            <label for="warna" class="form-label">Color</label>
                            <div class="color-selector">
                                <input type="color"
                                       id="warna"
                                       name="warna"
                                       value="{{ old('warna', $type->warna ?? '#38bdf8') }}"
                                       class="color-input">
                                <input type="text"
                                       class="color-value"
                                       value="{{ old('warna', $type->warna ?? '#38bdf8') }}"
                                       readonly>
                            </div>
                            <small class="form-text">Choose a color for the icon background</small>
                            @error('warna')
                                <span class="error-message">{{ $message }}</span>
                            @enderror
                        </div>

                        <div class="form-group">
                            <label class="form-label">Status</label>
                            <div class="status-options">
                                <label class="status-option">
                                    <input type="radio"
                                           name="is_active"
                                           value="1"
                                           {{ old('is_active', $type->is_active) == '1' ? 'checked' : '' }}>
                                    <span class="status-indicator active"></span>
                                    <span class="status-label">Active</span>
                                </label>
                                <label class="status-option">
                                    <input type="radio"
                                           name="is_active"
                                           value="0"
                                           {{ old('is_active', $type->is_active) == '0' ? 'checked' : '' }}>
                                    <span class="status-indicator inactive"></span>
                                    <span class="status-label">Inactive</span>
                                </label>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="form-actions">
                    <button type="submit" class="btn-submit">
                        <span class="material-icons">update</span>
                        Update Type
                    </button>
                    <a href="{{ route('admin.type.index') }}" class="btn-cancel">
                        <span class="material-icons">cancel</span>
                        Cancel
                    </a>
                </div>
            </form>
        </div>
    </div>
</div>

<style>
.type-wrapper {
    padding: 24px;
    background: #f8fafc;
    min-height: 100vh;
}

.type-container {
    max-width: 1000px;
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

.btn-back {
    display: inline-flex;
    align-items: center;
    gap: 8px;
    padding: 10px 20px;
    background: white;
    color: #64748b;
    border: 1px solid #e2e8f0;
    border-radius: 10px;
    font-weight: 500;
    font-size: 0.95rem;
    text-decoration: none;
    transition: all 0.2s ease;
}

.btn-back:hover {
    background: #f8fafc;
    border-color: #cbd5e1;
    color: #0f172a;
}

.btn-back .material-icons {
    font-size: 18px;
}

/* Form Card */
.form-card {
    background: white;
    border-radius: 16px;
    border: 1px solid #e2e8f0;
    padding: 32px;
}

.alert {
    display: flex;
    align-items: flex-start;
    gap: 12px;
    padding: 16px 20px;
    border-radius: 10px;
    margin-bottom: 24px;
}

.alert-danger {
    background: #fef2f2;
    border: 1px solid #fecaca;
    color: #991b1b;
}

.alert .material-icons {
    font-size: 20px;
    flex-shrink: 0;
}

.alert ul {
    padding-left: 20px;
    margin-top: 8px;
}

.alert li {
    margin: 4px 0;
}

/* Form Grid */
.form-grid {
    display: grid;
    grid-template-columns: 1fr 1fr;
    gap: 32px;
    margin-bottom: 32px;
}

.form-group {
    margin-bottom: 24px;
}

.form-group:last-child {
    margin-bottom: 0;
}

.form-label {
    display: block;
    font-weight: 500;
    color: #0f172a;
    margin-bottom: 8px;
    font-size: 0.9rem;
}

.text-danger {
    color: #ef4444;
}

.input-wrapper {
    position: relative;
}

.input-icon {
    position: absolute;
    left: 14px;
    top: 50%;
    transform: translateY(-50%);
    color: #94a3b8;
    display: flex;
    align-items: center;
}

.input-icon .material-icons {
    font-size: 18px;
}

.form-control {
    width: 100%;
    height: 44px;
    padding: 0 16px 0 44px;
    border: 1px solid #e2e8f0;
    border-radius: 10px;
    font-size: 0.95rem;
    color: #0f172a;
    background: white;
    transition: all 0.2s ease;
}

textarea.form-control {
    height: auto;
    padding: 12px 16px 12px 44px;
    resize: vertical;
    min-height: 100px;
}

.form-control:focus {
    outline: none;
    border-color: #38bdf8;
    box-shadow: 0 0 0 3px rgba(56, 189, 248, 0.1);
}

.form-control.is-invalid {
    border-color: #ef4444;
}

.error-message {
    display: block;
    color: #ef4444;
    font-size: 0.8rem;
    margin-top: 4px;
}

/* Icon Selector */
.icon-selector {
    display: flex;
    gap: 12px;
    align-items: center;
}

.icon-selector .form-control {
    flex: 1;
    padding-left: 16px;
}

.icon-preview {
    width: 44px;
    height: 44px;
    background: #f8fafc;
    border: 1px solid #e2e8f0;
    border-radius: 10px;
    display: flex;
    align-items: center;
    justify-content: center;
    color: #38bdf8;
}

.icon-preview .material-icons {
    font-size: 22px;
}

/* Color Selector */
.color-selector {
    display: flex;
    gap: 12px;
    align-items: center;
}

.color-input {
    width: 44px;
    height: 44px;
    border: 1px solid #e2e8f0;
    border-radius: 10px;
    cursor: pointer;
    padding: 2px;
}

.color-value {
    flex: 1;
    height: 44px;
    padding: 0 16px;
    border: 1px solid #e2e8f0;
    border-radius: 10px;
    font-size: 0.9rem;
    color: #0f172a;
    background: #f8fafc;
    font-family: monospace;
}

.form-text {
    display: block;
    color: #94a3b8;
    font-size: 0.8rem;
    margin-top: 4px;
}

/* Status Options */
.status-options {
    display: flex;
    gap: 20px;
    padding: 8px 0;
}

.status-option {
    display: flex;
    align-items: center;
    gap: 8px;
    cursor: pointer;
}

.status-option input[type="radio"] {
    display: none;
}

.status-indicator {
    width: 20px;
    height: 20px;
    border-radius: 50%;
    border: 2px solid transparent;
    transition: all 0.2s ease;
}

.status-indicator.active {
    background: #10b981;
    border-color: #10b981;
}

.status-indicator.inactive {
    background: #ef4444;
    border-color: #ef4444;
}

.status-option input[type="radio"]:checked + .status-indicator {
    box-shadow: 0 0 0 3px rgba(56, 189, 248, 0.3);
}

.status-label {
    color: #0f172a;
    font-size: 0.95rem;
}

/* Form Actions */
.form-actions {
    display: flex;
    gap: 12px;
    justify-content: flex-end;
    padding-top: 24px;
    border-top: 1px solid #e2e8f0;
}

.btn-submit {
    display: inline-flex;
    align-items: center;
    gap: 8px;
    padding: 12px 24px;
    background: #38bdf8;
    color: white;
    border: none;
    border-radius: 10px;
    font-weight: 500;
    font-size: 0.95rem;
    cursor: pointer;
    transition: all 0.2s ease;
}

.btn-submit:hover {
    background: #0284c7;
}

.btn-cancel {
    display: inline-flex;
    align-items: center;
    gap: 8px;
    padding: 12px 24px;
    background: white;
    color: #64748b;
    border: 1px solid #e2e8f0;
    border-radius: 10px;
    font-weight: 500;
    font-size: 0.95rem;
    text-decoration: none;
    transition: all 0.2s ease;
}

.btn-cancel:hover {
    background: #f8fafc;
    border-color: #cbd5e1;
    color: #0f172a;
}

.btn-submit .material-icons,
.btn-cancel .material-icons {
    font-size: 18px;
}

/* Responsive */
@media (max-width: 768px) {
    .type-wrapper {
        padding: 16px;
    }

    .form-grid {
        grid-template-columns: 1fr;
        gap: 0;
    }

    .form-card {
        padding: 20px;
    }

    .form-actions {
        flex-direction: column;
    }

    .btn-submit,
    .btn-cancel {
        width: 100%;
        justify-content: center;
    }
}
</style>
@endsection
