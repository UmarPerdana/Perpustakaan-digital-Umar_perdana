<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight ms-3">
            Daftar Buku
        </h2>
    </x-slot>

    <div class="container-fluid px-4 py-4">

        {{-- Tombol Tambah Buku & Export --}}
        <div class="row mb-3">
            <div class="col-md-12 d-flex justify-content-between align-items-center">
                <div>
                    <a href="{{ route('books.create') }}" class="btn btn-primary">
                        + Tambah Buku
                    </a>
                    <a href="{{ route('books.export.excel') }}" class="btn btn-success ms-2">
                        Export ke Excel
                    </a>
                </div>
            </div>
        </div>

        {{-- Form Pencarian dan Sort --}}
        <div class="row mb-4">
            <div class="col-md-12">
                <form method="GET" action="{{ route('books.index') }}" class="row g-2 align-items-center">
                    <div class="col-md-4">
                        <input type="text" name="search" value="{{ request('search') }}" class="form-control"
                            placeholder="Cari judul buku...">
                    </div>
                    <div class="col-md-3">
                        <select name="sort" class="form-select">
                            <option value="">Urutkan</option>
                            <option value="judul_asc" {{ request('sort') == 'judul_asc' ? 'selected' : '' }}>Judul A-Z</option>
                            <option value="judul_desc" {{ request('sort') == 'judul_desc' ? 'selected' : '' }}>Judul Z-A</option>
                            <option value="tahun_asc" {{ request('sort') == 'tahun_asc' ? 'selected' : '' }}>Tahun Terlama</option>
                            <option value="tahun_desc" {{ request('sort') == 'tahun_desc' ? 'selected' : '' }}>Tahun Terbaru</option>
                        </select>
                    </div>
                    <div class="col-auto">
                        <button type="submit" class="btn btn-primary">Terapkan</button>
                    </div>
                    <div class="col-auto">
                        <a href="{{ route('books.index') }}" class="btn btn-outline-secondary">Reset</a>
                    </div>
                </form>
            </div>
        </div>

        {{-- Notifikasi sukses --}}
        @if (session('success'))
            <div class="alert alert-success">
                {{ session('success') }}
            </div>
        @endif

        {{-- Tabel Buku --}}
        @if ($books->count())
            <div class="table-responsive">
                <table class="table table-bordered table-striped align-middle text-center">
                    <thead class="table-dark">
                        <tr>
                            <th>No</th>
                            <th>Judul</th>
                            <th>Penulis</th>
                            <th>Tahun Terbit</th>
                            <th>Cover</th>
                            <th>Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach ($books as $index => $book)
                            <tr>
                                <td>{{ $books->firstItem() + $index }}</td>
                                <td>{{ $book->judul }}</td>
                                <td>{{ $book->penulis }}</td>
                                <td>{{ $book->tahun_terbit }}</td>
                                <td>
                                    @if ($book->cover)
                                        <img src="{{ asset('storage/' . $book->cover) }}" alt="Cover" class="img-thumbnail" style="height: 80px;">
                                    @else
                                        -
                                    @endif
                                </td>
                                <td>
                                    <a href="{{ route('books.edit', $book) }}" class="btn btn-sm btn-warning mb-1">Edit</a>
                                    <form action="{{ route('books.destroy', $book) }}" method="POST" class="d-inline"
                                        onsubmit="return confirm('Yakin ingin menghapus buku ini?')">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="btn btn-sm btn-danger mb-1">Hapus</button>
                                    </form>
                                    <a href="{{ route('reviews.create', ['book' => $book->id]) }}" class="btn btn-sm btn-success">
                                        Review
                                    </a>
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>

            <div class="mt-3">
                {{ $books->links() }}
            </div>
        @else
            <p class="text-center text-muted">Belum ada data buku.</p>
        @endif

    </div>
</x-app-layout>
