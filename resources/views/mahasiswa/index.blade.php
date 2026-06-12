@extends('layouts.app')

@section('title', 'Data Mahasiswa')
@section('page-title', 'Data Mahasiswa')

@section('content')
<div class="d-flex align-items-center justify-content-between mb-4">
    <div>
        <h5 class="fw-bold mb-1">Daftar Mahasiswa</h5>
        <p class="text-muted small mb-0">Kelola data mahasiswa beserta jurusannya</p>
    </div>
    <a href="{{ route('mahasiswa.create') }}" class="btn btn-primary">
        <i class="bi bi-person-plus me-1"></i> Tambah Mahasiswa
    </a>
</div>

<div class="card">
    <div class="card-body">
        <form method="GET" action="{{ route('mahasiswa.index') }}" class="mb-3">
            <div class="input-group" style="max-width:380px;">
                <span class="input-group-text bg-white"><i class="bi bi-search text-muted"></i></span>
                <input type="text" name="search" class="form-control border-start-0"
                       placeholder="Cari nama atau NIM..."
                       value="{{ $search }}">
                @if($search)
                    <a href="{{ route('mahasiswa.index') }}" class="btn btn-outline-secondary"><i class="bi bi-x"></i></a>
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
                        <th style="width:130px;">NIM</th>
                        <th>Nama Mahasiswa</th>
                        <th>Jurusan</th>
                        <th style="width:100px;">Akreditasi</th>
                        <th style="width:140px;">Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($mahasiswas as $mahasiswa)
                    <tr>
                        <td class="text-muted">{{ $mahasiswas->firstItem() + $loop->index }}</td>
                        <td>
                            <span class="badge bg-light text-dark border font-monospace">
                                {{ $mahasiswa->nim }}
                            </span>
                        </td>
                        <td>
                            <div class="d-flex align-items-center gap-2">
                                <div class="rounded-circle d-flex align-items-center justify-content-center bg-primary text-white"
                                     style="width:34px;height:34px;font-size:.8rem;font-weight:700;flex-shrink:0;">
                                    {{ strtoupper(substr($mahasiswa->nama, 0, 1)) }}
                                </div>
                                <span class="fw-semibold">{{ $mahasiswa->nama }}</span>
                            </div>
                        </td>
                        <td>{{ $mahasiswa->jurusan?->nama_jurusan ?? '-' }}</td>
                        <td>
                            @if($mahasiswa->jurusan)
                            <span class="badge rounded-pill px-2 py-1 badge-akreditasi-{{ $mahasiswa->jurusan->akreditasi }}">
                                {{ $mahasiswa->jurusan->akreditasi }}
                            </span>
                            @endif
                        </td>
                        <td>
                            <div class="d-flex gap-2">
                                <a href="{{ route('mahasiswa.edit', $mahasiswa->id_mahasiswa) }}"
                                   class="btn btn-sm btn-outline-warning" title="Edit">
                                    <i class="bi bi-pencil"></i>
                                </a>
                                <form action="{{ route('mahasiswa.destroy', $mahasiswa->id_mahasiswa) }}"
                                      method="POST"
                                      onsubmit="return confirm('Hapus mahasiswa {{ $mahasiswa->nama }}?')">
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
                            <i class="bi bi-people d-block mb-2" style="font-size:2rem;"></i>
                            @if($search)
                                Tidak ada hasil untuk "<strong>{{ $search }}</strong>"
                            @else
                                Belum ada data mahasiswa. <a href="{{ route('mahasiswa.create') }}">Tambah sekarang</a>
                            @endif
                        </td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        @if($mahasiswas->hasPages())
        <div class="d-flex align-items-center justify-content-between mt-3 pt-3 border-top flex-wrap gap-2">
            <small class="text-muted">
                Menampilkan <strong>{{ $mahasiswas->firstItem() }}</strong>–<strong>{{ $mahasiswas->lastItem() }}</strong>
                dari <strong>{{ $mahasiswas->total() }}</strong> data
            </small>
            <nav>
                <ul class="pagination pagination-sm mb-0">
                    @if($mahasiswas->onFirstPage())
                        <li class="page-item disabled"><span class="page-link"><i class="bi bi-chevron-left"></i></span></li>
                    @else
                        <li class="page-item"><a class="page-link" href="{{ $mahasiswas->previousPageUrl() }}"><i class="bi bi-chevron-left"></i></a></li>
                    @endif

                    @foreach($mahasiswas->getUrlRange(1, $mahasiswas->lastPage()) as $page => $url)
                        @if($page == $mahasiswas->currentPage())
                            <li class="page-item active"><span class="page-link">{{ $page }}</span></li>
                        @else
                            <li class="page-item"><a class="page-link" href="{{ $url }}">{{ $page }}</a></li>
                        @endif
                    @endforeach

                    @if($mahasiswas->hasMorePages())
                        <li class="page-item"><a class="page-link" href="{{ $mahasiswas->nextPageUrl() }}"><i class="bi bi-chevron-right"></i></a></li>
                    @else
                        <li class="page-item disabled"><span class="page-link"><i class="bi bi-chevron-right"></i></span></li>
                    @endif
                </ul>
            </nav>
        </div>
        @endif
    </div>
</div>

<a href="{{ route('mahasiswa.print') }}" target="_blank" class="btn btn-sm btn-outline-primary">Print</a>

<a href="{{ url('/mahasiswa/export-csv') }}" target="_blank" class="btn btn-sm btn-outline-success">Export CSV</a>

<a href="{{ url('/mahasiswa/export-excel') }}" target="_blank" class="btn btn-sm btn-outline-success">Export Excel</a>
@endsection