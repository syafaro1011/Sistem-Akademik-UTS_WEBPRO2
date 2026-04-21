@extends('layouts.app')

@section('title', 'Edit Matakuliah')
@section('page-title', 'Edit Matakuliah')

@section('content')
<div class="mb-4">
    <nav aria-label="breadcrumb">
        <ol class="breadcrumb">
            <li class="breadcrumb-item"><a href="{{ route('dashboard') }}">Dashboard</a></li>
            <li class="breadcrumb-item"><a href="{{ route('matakuliah.index') }}">Matakuliah</a></li>
            <li class="breadcrumb-item active">Edit</li>
        </ol>
    </nav>
</div>

<div class="row justify-content-center">
    <div class="col-lg-6">
        <div class="card">
            <div class="card-header">
                <h6 class="mb-0 fw-bold"><i class="bi bi-pencil-square me-2 text-warning"></i>Form Edit Matakuliah</h6>
            </div>
            <div class="card-body p-4">
                <form action="{{ route('matakuliah.update', $matakuliah->id_matakuliah) }}" method="POST">
                    @csrf
                    @method('PUT')

                    <div class="mb-3">
                        <label class="form-label fw-semibold">Nama Matakuliah <span class="text-danger">*</span></label>
                        <input type="text"
                               name="nama_matakuliah"
                               class="form-control @error('nama_matakuliah') is-invalid @enderror"
                               value="{{ old('nama_matakuliah', $matakuliah->nama_matakuliah) }}"
                               autofocus>
                        @error('nama_matakuliah')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="mb-3">
                        <label class="form-label fw-semibold">SKS <span class="text-danger">*</span></label>
                        <select name="sks" class="form-select @error('sks') is-invalid @enderror">
                            <option value="">-- Pilih SKS --</option>
                            @for($i = 1; $i <= 6; $i++)
                                <option value="{{ $i }}"
                                    {{ old('sks', $matakuliah->sks) == $i ? 'selected' : '' }}>
                                    {{ $i }} SKS
                                </option>
                            @endfor
                        </select>
                        @error('sks')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="mb-4">
                        <label class="form-label fw-semibold">Jurusan <span class="text-danger">*</span></label>
                        <select name="id_jurusan" class="form-select @error('id_jurusan') is-invalid @enderror">
                            <option value="">-- Pilih Jurusan --</option>
                            @foreach($jurusans as $jurusan)
                                <option value="{{ $jurusan->id_jurusan }}"
                                    {{ old('id_jurusan', $matakuliah->id_jurusan) == $jurusan->id_jurusan ? 'selected' : '' }}>
                                    {{ $jurusan->nama_jurusan }} (Akreditasi {{ $jurusan->akreditasi }})
                                </option>
                            @endforeach
                        </select>
                        @error('id_jurusan')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="d-flex gap-2">
                        <button type="submit" class="btn btn-warning px-4">
                            <i class="bi bi-save me-1"></i> Perbarui
                        </button>
                        <a href="{{ route('matakuliah.index') }}" class="btn btn-outline-secondary px-4">
                            <i class="bi bi-arrow-left me-1"></i> Batal
                        </a>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>
@endsection
