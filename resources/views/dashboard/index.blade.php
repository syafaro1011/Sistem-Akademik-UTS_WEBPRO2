@extends('layouts.app')

@section('title', 'Dashboard')
@section('page-title', 'Dashboard')

@section('content')
<!-- Welcome Banner -->
<div class="card mb-4" style="background: linear-gradient(135deg, #1e3a5f 0%, #2d5986 100%); border-radius:16px;">
    <div class="card-body p-4 d-flex align-items-center justify-content-between">
        <div>
            <h4 class="text-white fw-bold mb-1">Selamat Datang, {{ Auth::user()->name }}! 👋</h4>
            <p class="text-white-50 mb-0">Sistem Informasi Akademik – Universitas Teknologi Bandung</p>
        </div>
        <div class="d-none d-md-block" style="font-size:4rem;">🎓</div>
    </div>
</div>

<!-- Stat Cards -->
<div class="row g-4 mb-4">
    <!-- Jurusan -->
    <div class="col-12 col-md-4">
        <div class="card stat-card h-100">
            <div class="card-body p-4">
                <div class="d-flex align-items-center justify-content-between mb-3">
                    <div>
                        <p class="text-muted small fw-semibold mb-1 text-uppercase">Total Jurusan</p>
                        <h2 class="fw-bold mb-0" style="color:#1e3a5f;">{{ $totalJurusan }}</h2>
                    </div>
                    <div class="rounded-circle d-flex align-items-center justify-content-center"
                         style="width:56px;height:56px;background:#e8f0fe;">
                        <i class="bi bi-building" style="font-size:1.6rem;color:#1e3a5f;"></i>
                    </div>
                </div>
                <a href="{{ route('jurusan.index') }}" class="btn btn-sm btn-outline-primary w-100">
                    <i class="bi bi-arrow-right me-1"></i> Kelola Jurusan
                </a>
            </div>
        </div>
    </div>

    <!-- Mahasiswa -->
    <div class="col-12 col-md-4">
        <div class="card stat-card h-100">
            <div class="card-body p-4">
                <div class="d-flex align-items-center justify-content-between mb-3">
                    <div>
                        <p class="text-muted small fw-semibold mb-1 text-uppercase">Total Mahasiswa</p>
                        <h2 class="fw-bold mb-0" style="color:#198754;">{{ $totalMahasiswa }}</h2>
                    </div>
                    <div class="rounded-circle d-flex align-items-center justify-content-center"
                         style="width:56px;height:56px;background:#d1f2e3;">
                        <i class="bi bi-people" style="font-size:1.6rem;color:#198754;"></i>
                    </div>
                </div>
                <a href="{{ route('mahasiswa.index') }}" class="btn btn-sm btn-outline-success w-100">
                    <i class="bi bi-arrow-right me-1"></i> Kelola Mahasiswa
                </a>
            </div>
        </div>
    </div>

    <!-- Matakuliah -->
    <div class="col-12 col-md-4">
        <div class="card stat-card h-100">
            <div class="card-body p-4">
                <div class="d-flex align-items-center justify-content-between mb-3">
                    <div>
                        <p class="text-muted small fw-semibold mb-1 text-uppercase">Total Matakuliah</p>
                        <h2 class="fw-bold mb-0" style="color:#fd7e14;">{{ $totalMatakuliah }}</h2>
                    </div>
                    <div class="rounded-circle d-flex align-items-center justify-content-center"
                         style="width:56px;height:56px;background:#ffe8d0;">
                        <i class="bi bi-book" style="font-size:1.6rem;color:#fd7e14;"></i>
                    </div>
                </div>
                <a href="{{ route('matakuliah.index') }}" class="btn btn-sm btn-outline-warning w-100">
                    <i class="bi bi-arrow-right me-1"></i> Kelola Matakuliah
                </a>
            </div>
        </div>
    </div>
</div>

<!-- Quick Access -->
<div class="card">
    <div class="card-header">
        <h6 class="mb-0 fw-bold"><i class="bi bi-lightning-charge me-2"></i>Akses Cepat</h6>
    </div>
    <div class="card-body">
        <div class="row g-3">
            <div class="col-6 col-md-3">
                <a href="{{ route('jurusan.create') }}" class="btn btn-outline-primary w-100 py-3">
                    <i class="bi bi-plus-circle d-block mb-1" style="font-size:1.4rem;"></i>
                    <small>Tambah Jurusan</small>
                </a>
            </div>
            <div class="col-6 col-md-3">
                <a href="{{ route('mahasiswa.create') }}" class="btn btn-outline-success w-100 py-3">
                    <i class="bi bi-person-plus d-block mb-1" style="font-size:1.4rem;"></i>
                    <small>Tambah Mahasiswa</small>
                </a>
            </div>
            <div class="col-6 col-md-3">
                <a href="{{ route('matakuliah.create') }}" class="btn btn-outline-warning w-100 py-3">
                    <i class="bi bi-book-half d-block mb-1" style="font-size:1.4rem;"></i>
                    <small>Tambah Matakuliah</small>
                </a>
            </div>
            <div class="col-6 col-md-3">
                <a href="{{ route('jurusan.index') }}" class="btn btn-outline-secondary w-100 py-3">
                    <i class="bi bi-table d-block mb-1" style="font-size:1.4rem;"></i>
                    <small>Lihat Semua Data</small>
                </a>
            </div>
        </div>
    </div>
</div>
@endsection
