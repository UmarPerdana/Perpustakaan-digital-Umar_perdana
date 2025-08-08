<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight ms-5">
            Daftar Review Buku
        </h2>
    </x-slot>

    <div class="container-lg py-4">
        <div class="card shadow rounded p-4 bg-white">

            {{-- Dropdown Tambah Review --}}
            <div class="d-flex justify-content-between align-items-center mb-3 flex-wrap gap-3">
                <div>
                    <label for="selectBook" class="form-label">Tambah Review Buku:</label>
                    <select id="selectBook" class="form-select" onchange="if(this.value) window.location.href=this.value">
                        <option value="">-- Pilih Buku --</option>
                        @foreach ($books as $book)
                            <option value="{{ route('reviews.create', $book->id) }}">{{ $book->judul }}</option>
                        @endforeach
                    </select>
                </div>

                {{-- Dropdown Sort --}}
                <form method="GET" action="{{ route('reviews.index') }}" class="d-flex align-items-center gap-2 mb-0">
                    {{-- Pertahankan filter buku jika ada (optional) --}}
                    <input type="hidden" name="book_id" value="{{ request('book_id') }}">

                    <label for="sort" class="form-label mb-0">Urutkan Berdasarkan:</label>
                    <select name="sort" id="sort" class="form-select" onchange="this.form.submit()">
                        <option value="">-- Pilih Urutan --</option>
                        <option value="rating_desc" {{ request('sort') == 'rating_desc' ? 'selected' : '' }}>Rating Tertinggi</option>
                        <option value="rating_asc" {{ request('sort') == 'rating_asc' ? 'selected' : '' }}>Rating Terendah</option>
                        <option value="reviewer_asc" {{ request('sort') == 'reviewer_asc' ? 'selected' : '' }}>Reviewer A-Z</option>
                        <option value="reviewer_desc" {{ request('sort') == 'reviewer_desc' ? 'selected' : '' }}>Reviewer Z-A</option>
                    </select>
                </form>
            </div>

            {{-- Notifikasi sukses --}}
            @if (session('success'))
                <div class="alert alert-success">{{ session('success') }}</div>
            @endif

            {{-- Tabel Review --}}
            @if($reviews->count())
                <div class="table-responsive">
                    <table class="table table-bordered table-hover align-middle">
                        <thead class="table-light">
                            <tr>
                                <th>Judul Buku</th>
                                <th>Reviewer</th>
                                <th>Rating</th>
                                <th>Komentar</th>
                                <th class="text-center">Aksi</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach ($reviews as $review)
                                <tr>
                                    <td>{{ $review->book->judul }}</td>
                                    <td>{{ $review->user->name }}</td>
                                    <td>{{ $review->rating }}</td>
                                    <td>{{ $review->komentar }}</td>
                                    <td class="text-center">
                                        @if (Auth::id() === $review->user_id)
                                            <a href="{{ route('reviews.edit', $review->id) }}" class="btn btn-sm btn-warning">Edit</a>

                                            <form action="{{ route('reviews.destroy', $review->id) }}" method="POST" class="d-inline" onsubmit="return confirm('Yakin ingin menghapus review ini?');">
                                                @csrf
                                                @method('DELETE')
                                                <button type="submit" class="btn btn-sm btn-danger">Hapus</button>
                                            </form>
                                        @else
                                            <span class="text-muted">Bukan milik Anda</span>
                                        @endif
                                    </td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            @else
                <p>Belum ada review buku.</p>
            @endif

        </div>
    </div>
</x-app-layout>
