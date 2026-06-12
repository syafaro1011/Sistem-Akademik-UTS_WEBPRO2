@extends('layouts.app')

@section('title', 'Data Jurusan')
@section('page-title', 'Data Jurusan')

@section('content')
<div class="d-flex align-items-center justify-content-between mb-4">
    <div>
        <h5 class="fw-bold mb-1">Daftar Jurusan</h5>
        <p class="text-muted small mb-0">Kelola data jurusan yang tersedia</p>
    </div>
    <a href="{{ route('jurusan.create') }}" class="btn btn-primary">
        <i class="bi bi-plus-lg me-1"></i> Tambah Jurusan
    </a>
</div>

<div class="card">
    <div class="card-body">
        <!-- Search -->
        <form method="GET" action="{{ route('jurusan.index') }}" class="mb-3">
            <div class="input-group" style="max-width:380px;">
                <span class="input-group-text bg-white"><i class="bi bi-search text-muted"></i></span>
                <input type="text" name="search" class="form-control border-start-0"
                       placeholder="Cari nama jurusan atau akreditasi..."
                       value="{{ $search }}">
                @if($search)
                    <a href="{{ route('jurusan.index') }}" class="btn btn-outline-secondary">
                        <i class="bi bi-x"></i>
                    </a>
                @else
                    <button class="btn btn-primary" type="submit">Cari</button>
                @endif
            </div>
        </form>

        <div class="table-responsive">
            <table class="table table-hover align-middle mb-0">
                <thead>
                    <tr>
                        <th style="width:50px;">No</th>
                        <th>Nama Jurusan</th>
                        <th style="width:120px;">Akreditasi</th>
                        <th style="width:120px;">Mahasiswa</th>
                        <th style="width:120px;">Matakuliah</th>
                        <th style="width:140px;">Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($jurusans as $jurusan)
                    <tr>
                        <td class="text-muted">{{ $jurusans->firstItem() + $loop->index }}</td>
                        <td>
                            <div class="fw-semibold">{{ $jurusan->nama_jurusan }}</div>
                        </td>
                        <td>
                            <span class="badge rounded-pill px-3 py-2 badge-akreditasi-{{ $jurusan->akreditasi }}">
                                Akreditasi {{ $jurusan->akreditasi }}
                            </span>
                        </td>
                        <td>
                            <span class="badge bg-light text-dark border">
                                <i class="bi bi-people me-1"></i>{{ $jurusan->mahasiswas->count() }}
                            </span>
                        </td>
                        <td>
                            <span class="badge bg-light text-dark border">
                                <i class="bi bi-book me-1"></i>{{ $jurusan->matakuliahs->count() }}
                            </span>
                        </td>
                        <td>
                            <div class="d-flex gap-2">
                                <a href="{{ route('jurusan.edit', $jurusan->id_jurusan) }}"
                                   class="btn btn-sm btn-outline-warning" title="Edit">
                                    <i class="bi bi-pencil"></i>
                                </a>
                                <form action="{{ route('jurusan.destroy', $jurusan->id_jurusan) }}"
                                      method="POST"
                                      onsubmit="return confirm('Hapus jurusan ini? Semua data terkait akan ikut terhapus.')">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="btn btn-sm btn-outline-danger" title="Hapus">
                                        <i class="bi bi-trash"></i>
                                    </button>
                                </form>
                            </div>
                        </td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="6" class="text-center py-5 text-muted">
                            <i class="bi bi-inbox d-block mb-2" style="font-size:2rem;"></i>
                            @if($search)
                                Tidak ada hasil untuk "<strong>{{ $search }}</strong>"
                            @else
                                Belum ada data jurusan. <a href="{{ route('jurusan.create') }}">Tambah sekarang</a>
                            @endif
                        </td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        @if($jurusans->hasPages())
        <div class="d-flex align-items-center justify-content-between mt-3 pt-3 border-top">
            <small class="text-muted">
                Menampilkan {{ $jurusans->firstItem() }}–{{ $jurusans->lastItem() }} dari {{ $jurusans->total() }} data
            </small>
            {{ $jurusans->links() }}
        </div>
        @endif
    </div>
</div>

<a href="{{ route('jurusan.print') }}" target="_blank" class="btn btn-sm btn-outline-primary">Print</a>

<a href="{{ url('/jurusan/export-csv') }}" target="_blank" class="btn btn-sm btn-outline-success">Export CSV</a>

<a href="{{ url('/jurusan/export-excel') }}" target="_blank" class="btn btn-sm btn-outline-success">Export Excel</a>
@endsection
