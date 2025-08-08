<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-black leading-tight">
            Review Buku: {{ $book->judul }}
        </h2>
    </x-slot>

    <div class="container py-4 text-black"> {{-- Tambahkan text-black di container utama --}}
        @if(session('success'))
            <div class="alert alert-success text-black">{{ session('success') }}</div>
        @endif

        <form action="{{ route('reviews.store', $book->id) }}" method="POST">
            @csrf

            <div class="mb-3">
                <label for="rating" class="form-label text-black">Rating (1 - 5)</label>
                <select name="rating" id="rating" class="form-control text-black @error('rating') is-invalid @enderror">
                    <option value="">-- Pilih Rating --</option>
                    @for ($i = 1; $i <= 5; $i++)
                        <option value="{{ $i }}" {{ old('rating') == $i ? 'selected' : '' }}>{{ $i }}</option>
                    @endfor
                </select>
                @error('rating')
                    <div class="invalid-feedback text-black">{{ $message }}</div>
                @enderror
            </div>

            <div class="mb-3">
                <label for="komentar" class="form-label text-black">Komentar</label>
                <textarea name="komentar" id="komentar" rows="5"
                    class="form-control text-black @error('komentar') is-invalid @enderror">{{ old('komentar') }}</textarea>
                @error('komentar')
                    <div class="invalid-feedback text-black">{{ $message }}</div>
                @enderror
            </div>

            <button type="submit" class="btn btn-primary text-black">Kirim Review</button>
            <a href="{{ route('books.index') }}" class="btn btn-secondary text-black">Kembali</a>
        </form>
    </div>
</x-app-layout>
