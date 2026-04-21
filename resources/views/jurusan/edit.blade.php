@extends('layouts.app')

@section('title', 'Edit Jurusan')
@section('page-title', 'Edit Jurusan')

@section('content')
<div class="mb-4">
    <nav aria-label="breadcrumb">
        <ol class="breadcrumb">
            <li class="breadcrumb-item"><a href="{{ route('dashboard') }}">Dashboard</a></li>
            <li class="breadcrumb-item"><a href="{{ route('jurusan.index') }}">Jurusan</a></li>
            <li class="breadcrumb-item active">Edit</li>
        </ol>
    </nav>
</div>

<div class="row justify-content-center">
    <div class="col-lg-6">
        <div class="card">
            <div class="card-header">
                <h6 class="mb-0 fw-bold"><i class="bi bi-pencil-square me-2 text-warning"></i>Form Edit Jurusan</h6>
            </div>
            <div class="card-body p-4">
                <form action="{{ route('jurusan.update', $jurusan->id_jurusan) }}" method="POST">
                    @csrf
                    @method('PUT')

                    <div class="mb-4">
                        <label class="form-label fw-semibold">Nama Jurusan <span class="text-danger">*</span></label>
                        <input type="text"
                               name="nama_jurusan"
                               class="form-control @error('nama_jurusan') is-invalid @enderror"
                               value="{{ old('nama_jurusan', $jurusan->nama_jurusan) }}"
                               autofocus>
                        @error('nama_jurusan')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="mb-4">
                        <label class="form-label fw-semibold">Akreditasi <span class="text-danger">*</span></label>
                        <select name="akreditasi" class="form-select @error('akreditasi') is-invalid @enderror">
                            <option value="">-- Pilih Akreditasi --</option>
                            @foreach(['A','B','C'] as $ak)
                                <option value="{{ $ak }}"
                                    {{ old('akreditasi', $jurusan->akreditasi) == $ak ? 'selected' : '' }}>
                                    Akreditasi {{ $ak }}
                                </option>
                            @endforeach
                        </select>
                        @error('akreditasi')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="d-flex gap-2">
                        <button type="submit" class="btn btn-warning px-4">
                            <i class="bi bi-save me-1"></i> Perbarui
                        </button>
                        <a href="{{ route('jurusan.index') }}" class="btn btn-outline-secondary px-4">
                            <i class="bi bi-arrow-left me-1"></i> Batal
                        </a>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>
@endsection
