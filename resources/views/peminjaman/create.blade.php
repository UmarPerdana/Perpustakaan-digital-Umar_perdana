<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            Tambah Peminjaman Buku
        </h2>
    </x-slot>

    <div class="py-6">
        <div class="max-w-2xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white p-6 shadow sm:rounded-lg text-black"> {{-- Container juga diberi text-black --}}

                {{-- Error validation --}}
                @if ($errors->any())
                    <div class="mb-4">
                        <ul class="list-disc text-sm text-red-600 pl-5 space-y-1">
                            @foreach ($errors->all() as $error)
                                <li>{{ $error }}</li>
                            @endforeach
                        </ul>
                    </div>
                @endif

                <form action="{{ route('peminjaman.store') }}" method="POST">
                    @csrf

                    {{-- User --}}
                    <div class="mb-4">
                        <label for="user_id" class="block text-sm font-medium text-gray-700">Peminjam</label>
                        <select name="user_id" id="user_id" class="mt-1 block w-full border-gray-300 rounded-md shadow-sm text-black">
                            <option value="">-- Pilih User --</option>
                            @foreach ($users as $user)
                                <option value="{{ $user->id }}" class="text-black" {{ old('user_id') == $user->id ? 'selected' : '' }}>
                                    {{ $user->name }}
                                </option>
                            @endforeach
                        </select>
                    </div>

                    {{-- Book --}}
                    <div class="mb-4">
                        <label for="book_id" class="block text-sm font-medium text-gray-700">Buku</label>
                        <select name="book_id" id="book_id" class="mt-1 block w-full border-gray-300 rounded-md shadow-sm text-black">
                            <option value="">-- Pilih Buku --</option>
                            @foreach ($books as $book)
                                <option value="{{ $book->id }}" class="text-black" {{ old('book_id') == $book->id ? 'selected' : '' }}>
                                    {{ $book->judul }}
                                </option>
                            @endforeach
                        </select>
                    </div>

                    {{-- Tanggal Pinjam --}}
                    <div class="mb-4">
                        <label for="tanggal_pinjam" class="block text-sm font-medium text-gray-700">Tanggal Pinjam</label>
                        <input type="date" name="tanggal_pinjam" id="tanggal_pinjam"
                            class="mt-1 block w-full border-gray-300 rounded-md shadow-sm text-black"
                            value="{{ old('tanggal_pinjam', date('Y-m-d')) }}">
                    </div>

                    {{-- Tanggal Kembali --}}
                    <div class="mb-4">
                        <label for="tanggal_kembali" class="block text-sm font-medium text-gray-700">Tanggal Kembali</label>
                        <input type="date" name="tanggal_kembali" id="tanggal_kembali"
                            class="mt-1 block w-full border-gray-300 rounded-md shadow-sm text-black"
                            value="{{ old('tanggal_kembali') }}">
                    </div>

                    {{-- Status --}}
                    <div class="mb-4">
                        <label for="status" class="block text-sm font-medium text-gray-700">Status</label>
                        <select name="status" id="status"
                            class="mt-1 block w-full border-gray-300 rounded-md shadow-sm text-black">
                            <option value="dipinjam" class="text-black" {{ old('status') == 'dipinjam' ? 'selected' : '' }}>Dipinjam</option>
                            <option value="dikembalikan" class="text-black" {{ old('status') == 'dikembalikan' ? 'selected' : '' }}>Dikembalikan</option>
                        </select>
                    </div>

                    <div class="flex justify-end">
                        <a href="{{ route('peminjaman.index') }}" class="px-4 py-2 bg-gray-300 rounded hover:bg-gray-400 mr-2 text-black">
                            Batal
                        </a>
                        <button type="submit"
                            class="px-4 py-2 bg-blue-600 text-black rounded hover:bg-blue-700">
                            Simpan
                        </button>
                    </div>
                </form>

            </div>
        </div>
    </div>
</x-app-layout>
