@extends('layouts.app')

@section('title', 'Data Matakuliah')
@section('page-title', 'Data Matakuliah')

@section('content')
<div class="d-flex align-items-center justify-content-between mb-4">
    <div>
        <h5 class="fw-bold mb-1">Daftar Matakuliah</h5>
        <p class="text-muted small mb-0">Kelola data matakuliah beserta jurusannya</p>
    </div>
    <a href="{{ route('matakuliah.create') }}" class="btn btn-primary">
        <i class="bi bi-book-half me-1"></i> Tambah Matakuliah
    </a>
</div>

<div class="card">
    <div class="card-body">
        <!-- Search -->
        <form method="GET" action="{{ route('matakuliah.index') }}" class="mb-3">
            <div class="input-group" style="max-width:380px;">
                <span class="input-group-text bg-white"><i class="bi bi-search text-muted"></i></span>
                <input type="text" name="search" class="form-control border-start-0"
                       placeholder="Cari nama matakuliah..."
                       value="{{ $search }}">
                @if($search)
                    <a href="{{ route('matakuliah.index') }}" class="btn btn-outline-secondary">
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
                        <th>Nama Matakuliah</th>
                        <th style="width:80px;">SKS</th>
                        <th>Jurusan</th>
                        <th style="width:100px;">Akreditasi</th>
                        <th style="width:140px;">Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($matakuliahs as $mk)
                    <tr>
                        <td class="text-muted">{{ $matakuliahs->firstItem() + $loop->index }}</td>
                        <td>
                            <div class="d-flex align-items-center gap-2">
                                <div class="rounded d-flex align-items-center justify-content-center"
                                     style="width:36px;height:36px;background:#fff3e0;flex-shrink:0;">
                                    <i class="bi bi-book" style="color:#fd7e14;"></i>
                                </div>
                                <span class="fw-semibold">{{ $mk->nama_matakuliah }}</span>
                            </div>
                        </td>
                        <td>
                            <span class="badge bg-primary rounded-pill px-3">{{ $mk->sks }} SKS</span>
                        </td>
                        <td>{{ $mk->jurusan?->nama_jurusan ?? '-' }}</td>
                        <td>
                            @if($mk->jurusan)
                            <span class="badge rounded-pill px-2 py-1 badge-akreditasi-{{ $mk->jurusan->akreditasi }}">
                                {{ $mk->jurusan->akreditasi }}
                            </span>
                            @endif
                        </td>
                        <td>
                            <div class="d-flex gap-2">
                                <a href="{{ route('matakuliah.edit', $mk->id_matakuliah) }}"
                                   class="btn btn-sm btn-outline-warning" title="Edit">
                                    <i class="bi bi-pencil"></i>
                                </a>
                                <form action="{{ route('matakuliah.destroy', $mk->id_matakuliah) }}"
                                      method="POST"
                                      onsubmit="return confirm('Hapus matakuliah {{ $mk->nama_matakuliah }}?')">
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
                            <i class="bi bi-book d-block mb-2" style="font-size:2rem;"></i>
                            @if($search)
                                Tidak ada hasil untuk "<strong>{{ $search }}</strong>"
                            @else
                                Belum ada data matakuliah. <a href="{{ route('matakuliah.create') }}">Tambah sekarang</a>
                            @endif
                        </td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        @if($matakuliahs->hasPages())
        <div class="d-flex align-items-center justify-content-between mt-3 pt-3 border-top">
            <small class="text-muted">
                Menampilkan {{ $matakuliahs->firstItem() }}–{{ $matakuliahs->lastItem() }} dari {{ $matakuliahs->total() }} data
            </small>
            {{ $matakuliahs->links() }}
        </div>
        @endif
    </div>
</div>
@endsection
