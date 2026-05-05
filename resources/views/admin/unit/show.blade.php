@extends('layouts.admin.app')

@section('title', 'Unit Detail - ' . $unit->nama)

@section('content')
<div class="content-wrapper">
    <div class="container-fluid px-4 py-5">
        <!-- Header dengan judul dan tombol aksi - 60% netral -->
        <div class="d-flex flex-column flex-md-row justify-content-between align-items-md-center gap-3 mb-5">
            <div>
                <nav aria-label="breadcrumb">
                    <ol class="breadcrumb bg-transparent p-0 m-0">
                        <li class="breadcrumb-item"><a href="{{ route('admin.dashboard') }}" class="text-decoration-none text-muted">Dashboard</a></li>
                        <li class="breadcrumb-item"><a href="{{ route('admin.unit.index') }}" class="text-decoration-none text-muted">Units</a></li>
                        <li class="breadcrumb-item active text-dark" aria-current="page">Detail Unit</li>
                    </ol>
                </nav>
                <h1 class="display-6 fw-semibold mt-2 mb-1 text-dark">{{ $unit->nama }}</h1>
                <p class="text-muted mb-0 small">Kode unit: <span class="font-monospace bg-light px-2 py-1 rounded">{{ $unit->kode }}</span></p>
            </div>
            <div class="d-flex gap-2 mt-3 mt-md-0">
                <a href="{{ route('admin.unit.index') }}" class="btn btn-outline-secondary border-0 bg-light text-dark px-4 py-2 rounded-3">
                    <i class="fas fa-arrow-left me-2"></i>Kembali
                </a>
                <a href="{{ route('admin.unit.edit', $unit->id) }}" class="btn btn-primary px-4 py-2 rounded-3 shadow-sm border-0">
                    <i class="fas fa-edit me-2"></i>Edit
                </a>
                <form action="{{ route('admin.unit.destroy', $unit->id) }}" method="POST" class="d-inline" id="deleteForm">
                    @csrf
                    @method('DELETE')
                    <button type="button" class="btn btn-outline-danger border-0 bg-light text-danger px-4 py-2 rounded-3" onclick="confirmDelete()">
                        <i class="fas fa-trash-alt me-2"></i>Hapus
                    </button>
                </form>
            </div>
        </div>

        <!-- Hero Card - 30% aksen (primary) -->
        <div class="card border-0 rounded-4 overflow-hidden mb-5 shadow-hover transition-all">
            <div class="card-body p-0">
                <div class="row g-0">
                    <div class="col-lg-8 p-4 p-xl-5">
                        <div class="d-flex align-items-start gap-4">
                            <div class="bg-primary bg-opacity-10 rounded-3 p-3 d-flex align-items-center justify-content-center" style="width: 72px; height: 72px;">
                                <i class="fas fa-building fa-2x text-primary"></i>
                            </div>
                            <div class="flex-grow-1">
                                <div class="d-flex flex-wrap align-items-center gap-3 mb-3">
                                    <h2 class="h3 fw-bold mb-0">{{ $unit->nama }}</h2>
                                    @php
                                        $statusColors = [
                                            'Open' => ['bg' => 'success', 'text' => 'text-white'],
                                            'Closed' => ['bg' => 'danger', 'text' => 'text-white'],
                                            'Maintenance' => ['bg' => 'warning', 'text' => 'text-dark']
                                        ];
                                        $status = $statusColors[$unit->status] ?? ['bg' => 'secondary', 'text' => 'text-white'];
                                    @endphp
                                    <span class="badge bg-{{ $status['bg'] }} {{ $status['text'] }} px-3 py-2 rounded-pill fw-normal small">
                                        {{ $unit->status }}
                                    </span>
                                </div>
                                <p class="text-muted mb-0 small">
                                    <i class="far fa-clock me-2"></i>Terakhir diperbarui {{ \Carbon\Carbon::parse($unit->updated_at)->diffForHumans() }}
                                </p>
                            </div>
                        </div>
                    </div>
                    <div class="col-lg-4 bg-light bg-opacity-50 p-4 p-xl-5 d-flex flex-column justify-content-center border-start">
                        <div class="small text-muted text-uppercase tracking-wider mb-2">Informasi Singkat</div>
                        <div class="d-flex align-items-center gap-3 mb-2">
                            <i class="fas fa-users text-primary small"></i>
                            <span class="small text-dark">{{ $unit->kapasitas ? $unit->kapasitas . ' orang' : 'Kapasitas tidak terbatas' }}</span>
                        </div>
                        <div class="d-flex align-items-center gap-3 mb-2">
                            <i class="fas fa-tag text-primary small"></i>
                            <span class="small text-dark">{{ $unit->jenis }}</span>
                        </div>
                        <div class="d-flex align-items-center gap-3">
                            <i class="fas fa-map-marker-alt text-primary small"></i>
                            <span class="small text-dark">{{ $unit->lokasi ?? 'Lokasi tidak tersedia' }}</span>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Info Cards Grid - 60% netral, whitespace lega -->
        <div class="row g-4 mb-5">
            <!-- Kapasitas -->
            <div class="col-md-6 col-lg-4">
                <div class="card border-0 rounded-4 h-100 shadow-hover transition-all">
                    <div class="card-body p-4">
                        <div class="d-flex align-items-center mb-3">
                            <div class="bg-primary bg-opacity-10 rounded-3 p-3 me-3 d-flex align-items-center justify-content-center" style="width: 48px; height: 48px;">
                                <i class="fas fa-users text-primary"></i>
                            </div>
                            <div>
                                <h6 class="text-muted small text-uppercase tracking-wider mb-1">Kapasitas</h6>
                                <h4 class="fw-semibold mb-0">{{ $unit->kapasitas ? $unit->kapasitas . ' orang' : '-' }}</h4>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Jenis -->
            <div class="col-md-6 col-lg-4">
                <div class="card border-0 rounded-4 h-100 shadow-hover transition-all">
                    <div class="card-body p-4">
                        <div class="d-flex align-items-center mb-3">
                            <div class="bg-success bg-opacity-10 rounded-3 p-3 me-3 d-flex align-items-center justify-content-center" style="width: 48px; height: 48px;">
                                <i class="fas fa-tag text-success"></i>
                            </div>
                            <div>
                                <h6 class="text-muted small text-uppercase tracking-wider mb-1">Jenis</h6>
                                <h4 class="fw-semibold mb-0">{{ $unit->jenis }}</h4>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Lokasi -->
            <div class="col-md-6 col-lg-4">
                <div class="card border-0 rounded-4 h-100 shadow-hover transition-all">
                    <div class="card-body p-4">
                        <div class="d-flex align-items-center mb-3">
                            <div class="bg-warning bg-opacity-10 rounded-3 p-3 me-3 d-flex align-items-center justify-content-center" style="width: 48px; height: 48px;">
                                <i class="fas fa-map-marker-alt text-warning"></i>
                            </div>
                            <div>
                                <h6 class="text-muted small text-uppercase tracking-wider mb-1">Lokasi</h6>
                                <h4 class="fw-semibold mb-0">{{ $unit->lokasi ?? '-' }}</h4>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Petugas -->
            <div class="col-md-6 col-lg-4">
                <div class="card border-0 rounded-4 h-100 shadow-hover transition-all">
                    <div class="card-body p-4">
                        <div class="d-flex align-items-center mb-3">
                            <div class="bg-info bg-opacity-10 rounded-3 p-3 me-3 d-flex align-items-center justify-content-center" style="width: 48px; height: 48px;">
                                <i class="fas fa-user text-info"></i>
                            </div>
                            <div>
                                <h6 class="text-muted small text-uppercase tracking-wider mb-1">Petugas</h6>
                                <h4 class="fw-semibold mb-0">{{ $unit->petugas ?? '-' }}</h4>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Kontak -->
            <div class="col-md-6 col-lg-4">
                <div class="card border-0 rounded-4 h-100 shadow-hover transition-all">
                    <div class="card-body p-4">
                        <div class="d-flex align-items-center mb-3">
                            <div class="bg-purple bg-opacity-10 rounded-3 p-3 me-3 d-flex align-items-center justify-content-center" style="width: 48px; height: 48px;">
                                <i class="fas fa-phone-alt text-purple"></i>
                            </div>
                            <div>
                                <h6 class="text-muted small text-uppercase tracking-wider mb-1">Kontak</h6>
                                <h4 class="fw-semibold mb-0">{{ $unit->kontak ?? '-' }}</h4>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Dibuat pada (extra card untuk melengkapi grid) -->
            <div class="col-md-6 col-lg-4">
                <div class="card border-0 rounded-4 h-100 shadow-hover transition-all">
                    <div class="card-body p-4">
                        <div class="d-flex align-items-center mb-3">
                            <div class="bg-secondary bg-opacity-10 rounded-3 p-3 me-3 d-flex align-items-center justify-content-center" style="width: 48px; height: 48px;">
                                <i class="fas fa-calendar-alt text-secondary"></i>
                            </div>
                            <div>
                                <h6 class="text-muted small text-uppercase tracking-wider mb-1">Dibuat</h6>
                                <h4 class="fw-semibold mb-0 small">{{ \Carbon\Carbon::parse($unit->created_at)->format('d M Y') }}</h4>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Detail Information Section - 10% aksen dengan card putih -->
        <div class="card border-0 rounded-4 shadow-hover transition-all">
            <div class="card-body p-4 p-xl-5">
                <h5 class="fw-semibold mb-4 pb-2 border-bottom">Informasi Lengkap</h5>
                <div class="row g-4">
                    <div class="col-md-6">
                        <div class="d-flex align-items-center p-3 bg-light rounded-3">
                            <div class="bg-primary bg-opacity-10 rounded-3 p-3 me-3 d-flex align-items-center justify-content-center" style="width: 48px; height: 48px;">
                                <i class="fas fa-building text-primary"></i>
                            </div>
                            <div>
                                <small class="text-muted d-block text-uppercase tracking-wider">Kode Unit</small>
                                <span class="fw-medium font-monospace">{{ $unit->kode }}</span>
                            </div>
                        </div>
                    </div>
                    <div class="col-md-6">
                        <div class="d-flex align-items-center p-3 bg-light rounded-3">
                            <div class="bg-success bg-opacity-10 rounded-3 p-3 me-3 d-flex align-items-center justify-content-center" style="width: 48px; height: 48px;">
                                <i class="fas fa-tag text-success"></i>
                            </div>
                            <div>
                                <small class="text-muted d-block text-uppercase tracking-wider">Jenis</small>
                                <span class="fw-medium">{{ $unit->jenis }}</span>
                            </div>
                        </div>
                    </div>
                    <div class="col-md-6">
                        <div class="d-flex align-items-center p-3 bg-light rounded-3">
                            <div class="bg-warning bg-opacity-10 rounded-3 p-3 me-3 d-flex align-items-center justify-content-center" style="width: 48px; height: 48px;">
                                <i class="fas fa-map-marker-alt text-warning"></i>
                            </div>
                            <div>
                                <small class="text-muted d-block text-uppercase tracking-wider">Lokasi</small>
                                <span class="fw-medium">{{ $unit->lokasi ?? '-' }}</span>
                            </div>
                        </div>
                    </div>
                    <div class="col-md-6">
                        <div class="d-flex align-items-center p-3 bg-light rounded-3">
                            <div class="bg-info bg-opacity-10 rounded-3 p-3 me-3 d-flex align-items-center justify-content-center" style="width: 48px; height: 48px;">
                                <i class="fas fa-user text-info"></i>
                            </div>
                            <div>
                                <small class="text-muted d-block text-uppercase tracking-wider">Petugas</small>
                                <span class="fw-medium">{{ $unit->petugas ?? '-' }}</span>
                            </div>
                        </div>
                    </div>
                    <div class="col-md-6">
                        <div class="d-flex align-items-center p-3 bg-light rounded-3">
                            <div class="bg-purple bg-opacity-10 rounded-3 p-3 me-3 d-flex align-items-center justify-content-center" style="width: 48px; height: 48px;">
                                <i class="fas fa-phone-alt text-purple"></i>
                            </div>
                            <div>
                                <small class="text-muted d-block text-uppercase tracking-wider">Kontak</small>
                                <span class="fw-medium">{{ $unit->kontak ?? '-' }}</span>
                            </div>
                        </div>
                    </div>
                    <div class="col-md-6">
                        <div class="d-flex align-items-center p-3 bg-light rounded-3">
                            <div class="bg-primary bg-opacity-10 rounded-3 p-3 me-3 d-flex align-items-center justify-content-center" style="width: 48px; height: 48px;">
                                <i class="fas fa-users text-primary"></i>
                            </div>
                            <div>
                                <small class="text-muted d-block text-uppercase tracking-wider">Kapasitas</small>
                                <span class="fw-medium">{{ $unit->kapasitas ? $unit->kapasitas . ' orang' : '-' }}</span>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection

@push('styles')
<style>
    /* Warna kustom untuk purple */
    .bg-purple {
        background-color: #6f42c1 !important;
    }
    .text-purple {
        color: #6f42c1 !important;
    }
    .bg-purple.bg-opacity-10 {
        background-color: rgba(111, 66, 193, 0.1) !important;
    }

    /* Teori warna 60-30-10:
     * - 60% netral (putih, light gray, text-muted)
     * - 30% aksen (primary, success, warning, info sebagai aksen pendukung)
     * - 10% aksen kuat (purple, atau warna bold lainnya)
     */
    body {
        background-color: #f8f9fc;
    }

    /* Whitespace dan typography */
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

    /* Breadcrumb styling */
    .breadcrumb {
        font-size: 0.85rem;
    }
    .breadcrumb-item + .breadcrumb-item::before {
        content: "›";
        color: #adb5bd;
    }
    .breadcrumb a {
        transition: color 0.2s;
    }
    .breadcrumb a:hover {
        color: #0d6efd !important;
    }

    /* Badge styling */
    .badge {
        font-weight: 500;
        letter-spacing: 0.3px;
    }

    /* Card styling */
    .card {
        border: none !important;
        background: white;
    }

    /* Border bottom untuk header section */
    .border-bottom {
        border-bottom: 1px solid rgba(0,0,0,0.05) !important;
    }

    /* Responsive adjustments */
    @media (max-width: 768px) {
        .display-6 {
            font-size: 1.75rem;
        }
        .container-fluid {
            padding-left: 1.5rem !important;
            padding-right: 1.5rem !important;
        }
    }

    /* Minimalist button */
    .btn {
        font-weight: 500;
        transition: all 0.2s;
    }
    .btn-outline-secondary {
        border-color: transparent;
    }
    .btn-outline-secondary:hover {
        background-color: #e9ecef;
        border-color: transparent;
        color: #212529;
    }
    .btn-outline-danger {
        border-color: transparent;
    }
    .btn-outline-danger:hover {
        background-color: #fee2e2;
        border-color: transparent;
        color: #dc2626;
    }
    .btn-primary {
        background: linear-gradient(135deg, #0d6efd 0%, #0b5ed7 100%);
    }
</style>
@endpush

@push('scripts')
<script>
    function confirmDelete() {
        if (confirm('Apakah Anda yakin ingin menghapus unit ini? Tindakan ini tidak dapat dibatalkan.')) {
            document.getElementById('deleteForm').submit();
        }
    }
</script>
@endpush
