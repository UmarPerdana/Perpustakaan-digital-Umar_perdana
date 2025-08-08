<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight ms-4">
            Daftar Peminjaman
        </h2>
    </x-slot>

    <div class="container py-4 px-4 mx-auto">
        <div class="card shadow-sm">
            <div class="card-body">

                {{-- Tombol Tambah Peminjaman --}}
                <div class="d-flex justify-content-between align-items-center mb-4">
                    <a href="{{ route('peminjaman.create') }}" class="btn btn-primary">
                        + Tambah Peminjaman
                    </a>
                </div>

                {{-- Filter Form --}}
                <form method="GET" action="{{ route('peminjaman.index') }}" class="row g-3 mb-4">
                    <div class="col-md-3">
                        <input type="text" name="nama" class="form-control" placeholder="Cari Nama Peminjam"
                            value="{{ request('nama') }}">
                    </div>
                    <div class="col-md-3">
                        <input type="text" name="judul" class="form-control" placeholder="Cari Judul Buku"
                            value="{{ request('judul') }}">
                    </div>
                    <div class="col-md-3">
                        <input type="date" name="tanggal_pinjam" class="form-control"
                            value="{{ request('tanggal_pinjam') }}">
                    </div>
                    <div class="col-md-3 d-flex gap-2">
                        <button type="submit" class="btn btn-success">Filter</button>
                        <a href="{{ route('peminjaman.index') }}" class="btn btn-secondary">Reset</a>
                    </div>
                </form>

                {{-- Notifikasi sukses --}}
                @if (session('success'))
                    <div class="alert alert-success">{{ session('success') }}</div>
                @endif

                {{-- Tabel Peminjaman --}}
                @if ($peminjaman->count())
                    <div class="table-responsive">
                        <table class="table table-bordered align-middle">
                            <thead class="table-light">
                                <tr>
                                    <th>No</th>
                                    <th>Nama Peminjam</th>
                                    <th>Judul Buku</th>
                                    <th>Tanggal Pinjam</th>
                                    <th>Tanggal Kembali</th>
                                    <th>Status</th>
                                    <th>Aksi</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach ($peminjaman as $index => $data)
                                    <tr>
                                        <td>{{ $peminjaman->firstItem() + $index }}</td>
                                        <td>{{ $data->user->name ?? '-' }}</td>
                                        <td>{{ $data->book->judul ?? '-' }}</td>
                                        <td>{{ $data->tanggal_pinjam }}</td>
                                        <td>{{ $data->tanggal_kembali }}</td>
                                        <td>
                                            @if ($data->status === 'dipinjam')
                                                <span class="badge bg-warning text-dark">Dipinjam</span>
                                            @elseif ($data->status === 'dikembalikan')
                                                <span class="badge bg-success">Dikembalikan</span>
                                            @else
                                                <span class="badge bg-secondary">-</span>
                                            @endif
                                        </td>
                                        <td>
                                            <a href="{{ route('peminjaman.edit', $data->id) }}"
                                                class="btn btn-sm btn-warning">Edit</a>
                                            <form action="{{ route('peminjaman.destroy', $data->id) }}"
                                                method="POST" class="d-inline"
                                                onsubmit="return confirm('Yakin ingin menghapus data peminjaman ini?')">
                                                @csrf
                                                @method('DELETE')
                                                <button type="submit" class="btn btn-sm btn-danger">Hapus</button>
                                            </form>
                                        </td>
                                    </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>

                    <div class="mt-3">
                        {{ $peminjaman->withQueryString()->links() }}
                    </div>
                @else
                    <p class="text-muted">Belum ada data peminjaman.</p>
                @endif

            </div>
        </div>
    </div>
</x-app-layout>
