<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            Edit Buku
        </h2>
    </x-slot>

    <div class="py-6">
        <div class="max-w-2xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white p-6 rounded shadow text-black"> {{-- Tambahkan text-black di container --}}

                <form action="{{ route('books.update', $book) }}" method="POST" enctype="multipart/form-data">
                    @csrf
                    @method('PUT')

                    <div class="mb-4">
                        <label class="block font-bold text-black">Judul</label>
                        <input type="text" name="judul" class="w-full border rounded px-3 py-2 text-black"
                            value="{{ old('judul', $book->judul) }}">
                        @error('judul')
                            <div class="text-red-500 text-sm">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="mb-4">
                        <label class="block font-bold text-black">Penulis</label>
                        <input type="text" name="penulis" class="w-full border rounded px-3 py-2 text-black"
                            value="{{ old('penulis', $book->penulis) }}">
                        @error('penulis')
                            <div class="text-red-500 text-sm">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="mb-4">
                        <label class="block font-bold text-black">Tahun Terbit</label>
                        <input type="number" name="tahun_terbit" class="w-full border rounded px-3 py-2 text-black"
                            value="{{ old('tahun_terbit', $book->tahun_terbit) }}">
                        @error('tahun_terbit')
                            <div class="text-red-500 text-sm">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="mb-4">
                        <label class="block font-bold text-black">Cover Saat Ini</label>
                        @if ($book->cover)
                            <img src="{{ asset('storage/' . $book->cover) }}" alt="Cover" class="h-20 mb-2">
                        @else
                            <p>-</p>
                        @endif
                        <input type="file" name="cover" class="w-full text-black">
                        @error('cover')
                            <div class="text-red-500 text-sm">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="flex justify-between">
                        <a href="{{ route('books.index') }}"
                            class="bg-gray-500 hover:bg-gray-600 text-black px-4 py-2 rounded">
                            Batal
                        </a>
                        <button type="submit"
                            class="bg-blue-500 hover:bg-blue-600 text-black px-4 py-2 rounded">
                            Simpan Perubahan
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</x-app-layout>
