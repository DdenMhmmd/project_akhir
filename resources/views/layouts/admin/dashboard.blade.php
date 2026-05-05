@extends('layouts.admin.app')

@section('title', 'Admin Dashboard')

@section('content')
<div class="content-wrapper">
    <div class="container-fluid px-4 py-5">
        <!-- Header Section -->
        <div class="d-flex justify-content-between align-items-center mb-4">
            <div>
                <h1 class="display-6 fw-semibold mt-2 mb-1 text-dark">Dashboard</h1>
                <p class="text-muted mb-0 small">Welcome back, {{ Auth::user()->name }}!</p>
            </div>
        </div>

        <!-- Stats Cards -->
        <div class="row g-4 mb-4">
            <!-- Total Units -->
            <div class="col-md-6 col-lg-3">
                <div class="card border-0 rounded-4 h-100 shadow-hover transition-all">
                    <div class="card-body p-4">
                        <div class="d-flex align-items-center justify-content-between mb-3">
                            <div class="bg-primary bg-opacity-10 rounded-3 p-3 d-flex align-items-center justify-content-center" style="width: 48px; height: 48px;">
                                <i class="fas fa-building text-primary"></i>
                            </div>
                        </div>
                        <h6 class="text-muted small text-uppercase tracking-wider mb-1">Total Units</h6>
                        <h3 class="fw-bold mb-0">{{ $data['total_units'] ?? 0 }}</h3>
                    </div>
                </div>
            </div>

            <!-- Total Types -->
            <div class="col-md-6 col-lg-3">
                <div class="card border-0 rounded-4 h-100 shadow-hover transition-all">
                    <div class="card-body p-4">
                        <div class="d-flex align-items-center justify-content-between mb-3">
                            <div class="bg-success bg-opacity-10 rounded-3 p-3 d-flex align-items-center justify-content-center" style="width: 48px; height: 48px;">
                                <i class="fas fa-tag text-success"></i>
                            </div>
                        </div>
                        <h6 class="text-muted small text-uppercase tracking-wider mb-1">Unit Types</h6>
                        <h3 class="fw-bold mb-0">{{ $data['total_types'] ?? 0 }}</h3>
                    </div>
                </div>
            </div>

            <!-- Total Ratings -->
            <div class="col-md-6 col-lg-3">
                <div class="card border-0 rounded-4 h-100 shadow-hover transition-all">
                    <div class="card-body p-4">
                        <div class="d-flex align-items-center justify-content-between mb-3">
                            <div class="bg-warning bg-opacity-10 rounded-3 p-3 d-flex align-items-center justify-content-center" style="width: 48px; height: 48px;">
                                <i class="fas fa-star text-warning"></i>
                            </div>
                        </div>
                        <h6 class="text-muted small text-uppercase tracking-wider mb-1">Total Ratings</h6>
                        <h3 class="fw-bold mb-0">{{ number_format($data['total_ratings'] ?? 0) }}</h3>
                    </div>
                </div>
            </div>

            <!-- Average Rating -->
            <div class="col-md-6 col-lg-3">
                <div class="card border-0 rounded-4 h-100 shadow-hover transition-all">
                    <div class="card-body p-4">
                        <div class="d-flex align-items-center justify-content-between mb-3">
                            <div class="bg-info bg-opacity-10 rounded-3 p-3 d-flex align-items-center justify-content-center" style="width: 48px; height: 48px;">
                                <i class="fas fa-chart-line text-info"></i>
                            </div>
                        </div>
                        <h6 class="text-muted small text-uppercase tracking-wider mb-1">Average Rating</h6>
                        <h3 class="fw-bold mb-0">{{ $data['average_rating'] ?? 0 }} / 5</h3>
                    </div>
                </div>
            </div>
        </div>

        <!-- Welcome Card -->
        <div class="card border-0 rounded-4 shadow-hover transition-all">
            <div class="card-body p-5">
                <div class="row align-items-center">
                    <div class="col-md-8">
                        <h2 class="fw-semibold mb-3">Welcome to Admin Dashboard</h2>
                        <p class="text-muted mb-4">Manage your campus units, ratings, and feedback all in one place.</p>
                        <div class="d-flex gap-3">
                            <a href="{{ route('admin.unit.index') }}" class="btn btn-primary rounded-3 px-4 py-2">
                                <i class="fas fa-building me-2"></i>Manage Units
                            </a>
                            <a href="{{ route('admin.rating.index') }}" class="btn btn-outline-secondary rounded-3 px-4 py-2">
                                <i class="fas fa-star me-2"></i>View Ratings
                            </a>
                        </div>
                    </div>
                    <div class="col-md-4 text-center">
                        <i class="fas fa-chart-pie fa-5x text-primary opacity-50"></i>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection

@push('styles')
<style>
    .tracking-wider {
        letter-spacing: 0.05em;
    }

    .shadow-hover {
        transition: box-shadow 0.2s ease, transform 0.2s ease;
    }

    .shadow-hover:hover {
        box-shadow: 0 1rem 2rem rgba(0, 0, 0, 0.05) !important;
        transform: translateY(-2px);
    }

    .transition-all {
        transition: all 0.2s ease;
    }

    @media (max-width: 768px) {
        .display-6 {
            font-size: 1.75rem;
        }
    }
</style>
@endpush
