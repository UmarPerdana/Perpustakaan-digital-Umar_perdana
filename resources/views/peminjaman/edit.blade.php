<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-black leading-tight">
            Edit Peminjaman Buku
        </h2>
    </x-slot>

    <div class="py-6">
        <div class="max-w-2xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white p-6 shadow sm:rounded-lg">

                {{-- Tampilkan error validasi --}}
                @if ($errors->any())
                    <div class="mb-4">
                        <ul class="list-disc text-sm text-red-600 pl-5 space-y-1">
                            @foreach ($errors->all() as $error)
                                <li class="text-black">{{ $error }}</li>
                            @endforeach
                        </ul>
                    </div>
                @endif

                <form action="{{ route('peminjaman.update', $peminjaman->id) }}" method="POST">
                    @csrf
                    @method('PUT')

                    {{-- User --}}
                    <div class="mb-4">
                        <label for="user_id" class="block text-sm font-medium text-black">Peminjam</label>
                        <select name="user_id" id="user_id"
                            class="mt-1 block w-full border-gray-300 rounded-md shadow-sm text-black">
                            @foreach ($users as $user)
                                <option value="{{ $user->id }}"
                                    {{ $peminjaman->user_id == $user->id ? 'selected' : '' }}>
                                    {{ $user->name }}
                                </option>
                            @endforeach
                        </select>
                    </div>

                    {{-- Book --}}
                    <div class="mb-4">
                        <label for="book_id" class="block text-sm font-medium text-black">Buku</label>
                        <select name="book_id" id="book_id"
                            class="mt-1 block w-full border-gray-300 rounded-md shadow-sm text-black">
                            @foreach ($books as $book)
                                <option value="{{ $book->id }}"
                                    {{ $peminjaman->book_id == $book->id ? 'selected' : '' }}>
                                    {{ $book->judul }}
                                </option>
                            @endforeach
                        </select>
                    </div>

                    {{-- Tanggal Pinjam --}}
                    <div class="mb-4">
                        <label for="tanggal_pinjam" class="block text-sm font-medium text-black">Tanggal Pinjam</label>
                        <input type="date" name="tanggal_pinjam" id="tanggal_pinjam"
                            class="mt-1 block w-full border-gray-300 rounded-md shadow-sm text-black"
                            value="{{ old('tanggal_pinjam', $peminjaman->tanggal_pinjam) }}">
                    </div>

                    {{-- Tanggal Kembali --}}
                    <div class="mb-4">
                        <label for="tanggal_kembali" class="block text-sm font-medium text-black">Tanggal Kembali</label>
                        <input type="date" name="tanggal_kembali" id="tanggal_kembali"
                            class="mt-1 block w-full border-gray-300 rounded-md shadow-sm text-black"
                            value="{{ old('tanggal_kembali', $peminjaman->tanggal_kembali) }}">
                    </div>

                    {{-- Status --}}
                    <div class="mb-4">
                        <label for="status" class="block text-sm font-medium text-black">Status</label>
                        <select name="status" id="status"
                            class="mt-1 block w-full border-gray-300 rounded-md shadow-sm text-black">
                            <option value="dipinjam" {{ $peminjaman->status == 'dipinjam' ? 'selected' : '' }}>
                                Dipinjam
                            </option>
                            <option value="dikembalikan" {{ $peminjaman->status == 'dikembalikan' ? 'selected' : '' }}>
                                Dikembalikan
                            </option>
                        </select>
                    </div>

                    <div class="flex justify-end">
                        <a href="{{ route('peminjaman.index') }}"
                            class="px-4 py-2 bg-gray-300 text-black rounded hover:bg-gray-400 mr-2">
                            Batal
                        </a>
                        <button type="submit"
                            class="px-4 py-2 bg-blue-600 text-black rounded hover:bg-blue-700">
                            Update
                        </button>
                    </div>
                </form>

            </div>
        </div>
    </div>
</x-app-layout>
