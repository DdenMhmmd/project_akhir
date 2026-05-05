@extends('layouts.admin.app')

@section('title', 'Edit Unit')

@section('content')
<div class="container">
    <div class="row">
        <div class="col-12">
            <div class="page-header">
                <h3 class="page-title">
                    <span class="page-title-icon bg-primary text-white me-2">
                        <i class="material-icons">edit</i>
                    </span>
                    Edit Unit: {{ $unit->nama }}
                </h3>
                <nav aria-label="breadcrumb">
                    <ol class="breadcrumb">
                        <li class="breadcrumb-item"><a href="{{ route('admin.dashboard') }}">Dashboard</a></li>
                        <li class="breadcrumb-item"><a href="{{ route('admin.unit.index') }}">Units</a></li>
                        <li class="breadcrumb-item active" aria-current="page">Edit</li>
                    </ol>
                </nav>
            </div>

            <div class="card">
                <div class="card-body">
                    @if($errors->any())
                        <div class="alert alert-danger">
                            <ul class="mb-0">
                                @foreach($errors->all() as $error)
                                    <li>{{ $error }}</li>
                                @endforeach
                            </ul>
                        </div>
                    @endif

                    <form method="POST" action="{{ route('admin.unit.update', $unit->id) }}" class="unit-form">
                        @csrf
                        @method('PUT')

                        <div class="row">
                            <div class="col-md-6">
                                <div class="form-group">
                                    <label for="kode" class="form-label">Kode Unit <span class="text-danger">*</span></label>
                                    <div class="input-group">
                                        <span class="input-group-text bg-light border-0">
                                            <i class="material-icons" style="font-size: 18px;">qr_code</i>
                                        </span>
                                        <input type="text" name="kode" id="kode" value="{{ old('kode', $unit->kode) }}"
                                               class="form-control @error('kode') is-invalid @enderror"
                                               placeholder="Masukkan kode unit" required>
                                    </div>
                                    @error('kode')
                                        <span class="invalid-feedback">{{ $message }}</span>
                                    @enderror
                                </div>
                            </div>

                            <div class="col-md-6">
                                <div class="form-group">
                                    <label for="nama" class="form-label">Nama Unit <span class="text-danger">*</span></label>
                                    <div class="input-group">
                                        <span class="input-group-text bg-light border-0">
                                            <i class="material-icons" style="font-size: 18px;">apartment</i>
                                        </span>
                                        <input type="text" name="nama" id="nama" value="{{ old('nama', $unit->nama) }}"
                                               class="form-control @error('nama') is-invalid @enderror"
                                               placeholder="Masukkan nama unit" required>
                                    </div>
                                    @error('nama')
                                        <span class="invalid-feedback">{{ $message }}</span>
                                    @enderror
                                </div>
                            </div>
                        </div>

                        <div class="row mt-3">
                            <div class="col-md-6">
                                <div class="form-group">
                                    <label for="jenis" class="form-label">Jenis Unit <span class="text-danger">*</span></label>
                                    <div class="input-group">
                                        <span class="input-group-text bg-light border-0">
                                            <i class="material-icons" style="font-size: 18px;">category</i>
                                        </span>
                                        <select name="jenis" id="jenis" class="form-select" required>
                                            <option value="" disabled>Pilih Jenis Unit</option>
                                            <option value="Akademik" {{ (old('jenis', $unit->jenis) == 'Akademik') ? 'selected' : '' }}>Akademik</option>
                                            <option value="Kemahasiswaan" {{ (old('jenis', $unit->jenis) == 'Kemahasiswaan') ? 'selected' : '' }}>Kemahasiswaan</option>
                                            <option value="Olahraga" {{ (old('jenis', $unit->jenis) == 'Olahraga') ? 'selected' : '' }}>Olahraga</option>
                                            <option value="Kesehatan" {{ (old('jenis', $unit->jenis) == 'Kesehatan') ? 'selected' : '' }}>Kesehatan</option>
                                            <option value="Laboratorium" {{ (old('jenis', $unit->jenis) == 'Laboratorium') ? 'selected' : '' }}>Laboratorium</option>
                                            <option value="Perpustakaan" {{ (old('jenis', $unit->jenis) == 'Perpustakaan') ? 'selected' : '' }}>Perpustakaan</option>
                                        </select>
                                    </div>
                                </div>
                            </div>

                            <div class="col-md-6">
                                <div class="form-group">
                                    <label for="status" class="form-label">Status <span class="text-danger">*</span></label>
                                    <div class="input-group">
                                        <span class="input-group-text bg-light border-0">
                                            <i class="material-icons" style="font-size: 18px;">toggle_on</i>
                                        </span>
                                        <select name="status" id="status" class="form-select" required>
                                            <option value="" disabled>Pilih Status</option>
                                            <option value="Open" {{ (old('status', $unit->status) == 'Open') ? 'selected' : '' }}>Open</option>
                                            <option value="Closed" {{ (old('status', $unit->status) == 'Closed') ? 'selected' : '' }}>Closed</option>
                                            <option value="Maintenance" {{ (old('status', $unit->status) == 'Maintenance') ? 'selected' : '' }}>Maintenance</option>
                                        </select>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <div class="row mt-3">
                            <div class="col-md-6">
                                <div class="form-group">
                                    <label for="kapasitas" class="form-label">Kapasitas (orang)</label>
                                    <div class="input-group">
                                        <span class="input-group-text bg-light border-0">
                                            <i class="material-icons" style="font-size: 18px;">group</i>
                                        </span>
                                        <input type="number" name="kapasitas" id="kapasitas" value="{{ old('kapasitas', $unit->kapasitas) }}"
                                               class="form-control" placeholder="Masukkan kapasitas" min="0">
                                    </div>
                                </div>
                            </div>

                            <div class="col-md-6">
                                <div class="form-group">
                                    <label for="lokasi" class="form-label">Lokasi</label>
                                    <div class="input-group">
                                        <span class="input-group-text bg-light border-0">
                                            <i class="material-icons" style="font-size: 18px;">location_on</i>
                                        </span>
                                        <input type="text" name="lokasi" id="lokasi" value="{{ old('lokasi', $unit->lokasi) }}"
                                               class="form-control" placeholder="Masukkan lokasi unit">
                                    </div>
                                </div>
                            </div>
                        </div>

                        <div class="row mt-3">
                            <div class="col-md-6">
                                <div class="form-group">
                                    <label for="petugas" class="form-label">Petugas / Officer</label>
                                    <div class="input-group">
                                        <span class="input-group-text bg-light border-0">
                                            <i class="material-icons" style="font-size: 18px;">person</i>
                                        </span>
                                        <input type="text" name="petugas" id="petugas" value="{{ old('petugas', $unit->petugas) }}"
                                               class="form-control" placeholder="Masukkan nama petugas">
                                    </div>
                                </div>
                            </div>

                            <div class="col-md-6">
                                <div class="form-group">
                                    <label for="kontak" class="form-label">Kontak Petugas</label>
                                    <div class="input-group">
                                        <span class="input-group-text bg-light border-0">
                                            <i class="material-icons" style="font-size: 18px;">phone</i>
                                        </span>
                                        <input type="text" name="kontak" id="kontak" value="{{ old('kontak', $unit->kontak ?? '') }}"
                                               class="form-control" placeholder="Masukkan nomor kontak">
                                    </div>
                                </div>
                            </div>
                        </div>

                        <div class="row mt-4">
                            <div class="col-12">
                                <button type="submit" class="btn btn-primary px-4">
                                    <i class="material-icons align-middle me-1">update</i>
                                    Update Unit
                                </button>
                                <a href="{{ route('admin.unit.index') }}" class="btn btn-light px-4 ms-2">
                                    <i class="material-icons align-middle me-1">arrow_back</i>
                                    Batal
                                </a>
                            </div>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>

<style>
.page-header {
    display: flex;
    justify-content: space-between;
    align-items: center;
    margin-bottom: 24px;
    flex-wrap: wrap;
    gap: 16px;
}

.page-header h3 {
    font-size: 1.5rem;
    font-weight: 600;
    color: var(--dark);
    margin: 0;
    display: flex;
    align-items: center;
    gap: 12px;
}

.page-title-icon {
    width: 48px;
    height: 48px;
    border-radius: 10px;
    display: flex;
    align-items: center;
    justify-content: center;
    background: var(--primary-light) !important;
}

.page-title-icon i {
    font-size: 24px;
    color: var(--primary);
}

.breadcrumb {
    background: none;
    padding: 0;
    margin: 0;
}

.breadcrumb-item a {
    color: var(--primary);
    text-decoration: none;
}

.breadcrumb-item.active {
    color: var(--gray);
}

.card {
    border: none;
    border-radius: 16px;
    box-shadow: var(--card-shadow);
    margin-bottom: 30px;
}

.card-body {
    padding: 30px;
}

.form-group {
    margin-bottom: 20px;
}

.form-label {
    font-weight: 500;
    color: var(--dark);
    margin-bottom: 8px;
    font-size: 0.9rem;
}

.form-control, .form-select {
    height: 45px;
    border: 1px solid #eef2f6;
    border-radius: 8px;
    font-size: 0.95rem;
    transition: var(--transition);
}

.form-control:focus, .form-select:focus {
    border-color: var(--primary);
    box-shadow: 0 0 0 3px rgba(56, 189, 248, 0.1);
    outline: none;
}

.input-group-text {
    border-radius: 8px 0 0 8px;
    color: var(--gray);
}

.btn-primary {
    background: var(--primary);
    border: none;
    color: white;
    height: 45px;
    border-radius: 8px;
    font-weight: 500;
    transition: var(--transition);
}

.btn-primary:hover {
    background: var(--primary-dark);
    transform: translateY(-2px);
    box-shadow: 0 4px 12px rgba(56, 189, 248, 0.3);
}

.btn-light {
    background: white;
    border: 1px solid #eef2f6;
    color: var(--gray);
    height: 45px;
    border-radius: 8px;
    font-weight: 500;
    transition: var(--transition);
}

.btn-light:hover {
    background: var(--light);
    border-color: var(--primary);
    color: var(--primary);
}

.alert-danger {
    background: #fef2f2;
    border: 1px solid #fecaca;
    color: #991b1b;
    border-radius: 8px;
    padding: 16px 20px;
    margin-bottom: 24px;
}

.alert-danger ul {
    padding-left: 20px;
}

.text-danger {
    color: var(--danger);
}

.invalid-feedback {
    color: var(--danger);
    font-size: 0.85rem;
    margin-top: 5px;
    display: block;
}

@media (max-width: 768px) {
    .main-panel {
        padding: 16px;
    }

    .card-body {
        padding: 20px;
    }
}
</style>
@endsection
