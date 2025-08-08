<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            Tambah Buku
        </h2>
    </x-slot>

    <div class="py-6">
        <div class="max-w-2xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white p-6 rounded shadow text-black"> {{-- Tambahkan text-black di container --}}
                {{-- FORM --}}
                <form action="{{ route('books.store') }}" method="POST" enctype="multipart/form-data">
                    @csrf

                    {{-- JUDUL --}}
                    <div class="mb-4">
                        <label class="block font-bold">Judul</label>
                        <input type="text" name="judul" class="w-full border rounded px-3 py-2 text-black"
                            value="{{ old('judul') }}">
                        @error('judul')
                            <div class="text-red-500 text-sm">{{ $message }}</div>
                        @enderror
                    </div>

                    {{-- PENULIS --}}
                    <div class="mb-4">
                        <label class="block font-bold">Penulis</label>
                        <input type="text" name="penulis" class="w-full border rounded px-3 py-2 text-black"
                            value="{{ old('penulis') }}">
                        @error('penulis')
                            <div class="text-red-500 text-sm">{{ $message }}</div>
                        @enderror
                    </div>

                    {{-- TAHUN TERBIT --}}
                    <div class="mb-4">
                        <label class="block font-bold">Tahun Terbit</label>
                        <input type="number" name="tahun_terbit" class="w-full border rounded px-3 py-2 text-black"
                            value="{{ old('tahun_terbit') }}">
                        @error('tahun_terbit')
                            <div class="text-red-500 text-sm">{{ $message }}</div>
                        @enderror
                    </div>

                    {{-- COVER --}}
                    <div class="mb-4">
                        <label class="block font-bold">Cover</label>
                        <input type="file" name="cover" class="w-full text-black"> {{-- tambahkan text-black --}}
                        @error('cover')
                            <div class="text-red-500 text-sm">{{ $message }}</div>
                        @enderror
                    </div>

                    {{-- BUTTONS --}}
                    <div class="flex justify-between">
                        <a href="{{ route('books.index') }}"
                            class="bg-gray-500 hover:bg-gray-600 text-black px-4 py-2 rounded">
                            Batal
                        </a>
                        <button type="submit"
                            class="bg-blue-500 hover:bg-blue-600 text-black px-4 py-2 rounded">
                            Simpan
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</x-app-layout>
