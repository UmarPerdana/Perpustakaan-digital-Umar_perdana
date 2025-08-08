{{-- resources/views/books/show.blade.php --}}
<x-app-layout>
    <h1 class="mb-4">Detail Buku</h1>

    <p><strong>Judul:</strong> {{ $book->judul }}</p>
    <p><strong>Penulis:</strong> {{ $book->penulis }}</p>
    <p><strong>Tahun Terbit:</strong> {{ $book->tahun_terbit }}</p>

    @if ($book->cover)
        <img src="{{ asset('storage/' . $book->cover) }}" alt="Cover" width="200">
    @endif

    <a href="{{ route('books.index') }}" class="btn btn-secondary mt-3">Kembali ke Daftar Buku</a>
</x-app-layout>
