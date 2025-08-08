<x-app-layout>
    <x-slot name="header">
        <h2 class="text-dark font-weight-bold mb-0">
            <i class="fas fa-tachometer-alt me-2"></i> Dashboard
        </h2>
    </x-slot>

    <div class="container-fluid py-4 px-3">

        {{-- Statistik Kartu Info --}}
        <div class="row g-4 mb-4">
            <div class="col-md-4">
                <div class="card h-100 shadow-lg rounded p-4 text-white" style="background: linear-gradient(135deg, #6a11cb 0%, #2575fc 100%);">
                    <div class="d-flex justify-content-between align-items-center">
                        <div>
                            <h5 class="mb-1 text-shadow">Jumlah Buku</h5>
                            <h3 class="fw-bold text-shadow">{{ $totalBooks ?? '0' }}</h3>
                        </div>
                        <div class="icon icon-shape bg-white text-primary rounded-circle shadow d-flex align-items-center justify-content-center" style="width: 50px; height: 50px;">
                            <i class="fas fa-book"></i>
                        </div>
                    </div>
                </div>
            </div>

            <div class="col-md-4">
                <div class="card h-100 shadow-lg rounded p-4 text-white" style="background: linear-gradient(135deg, #11998e 0%, #38ef7d 100%);">
                    <div class="d-flex justify-content-between align-items-center">
                        <div>
                            <h5 class="mb-1 text-shadow">Peminjaman</h5>
                            <h3 class="fw-bold text-shadow">{{ $totalPeminjaman ?? '0' }}</h3>
                        </div>
                        <div class="icon icon-shape bg-white text-success rounded-circle shadow d-flex align-items-center justify-content-center" style="width: 50px; height: 50px;">
                            <i class="fas fa-exchange-alt"></i>
                        </div>
                    </div>
                </div>
            </div>

            <div class="col-md-4">
                <div class="card h-100 shadow-lg rounded p-4 text-white" style="background: linear-gradient(135deg, #36d1dc 0%, #5b86e5 100%);">
                    <div class="d-flex justify-content-between align-items-center">
                        <div>
                            <h5 class="mb-1 text-shadow">Review Buku</h5>
                            <h3 class="fw-bold text-shadow">{{ $totalReviews ?? '0' }}</h3>
                        </div>
                        <div class="icon icon-shape bg-white text-info rounded-circle shadow d-flex align-items-center justify-content-center" style="width: 50px; height: 50px;">
                            <i class="fas fa-pen"></i>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        {{-- Navigasi Tombol --}}
        <div class="row">
            <div class="col-12">
                <div class="card rounded shadow-lg animate-fade-in">
                    <div class="card-body text-dark p-4">

                        <h4 class="mb-4">
                            👋 Selamat datang, <strong>{{ Auth::user()->name }}</strong>! Anda sudah login.
                        </h4>

                        <div class="d-flex flex-wrap gap-3">
                            <a href="{{ route('books.index') }}" class="btn btn-gradient-primary text-white btn-lg shadow-sm">
                                <i class="fas fa-book me-1"></i> Kelola Buku
                            </a>

                            <a href="{{ route('peminjaman.index') }}" class="btn btn-gradient-success text-white btn-lg shadow-sm">
                                <i class="fas fa-exchange-alt me-1"></i> Kelola Peminjaman
                            </a>

                            <a href="{{ route('reviews.index') }}" class="btn btn-gradient-info text-white btn-lg shadow-sm">
                                <i class="fas fa-pen-alt me-1"></i> Lihat Semua Review Buku
                            </a>
                        </div>

                    </div>
                </div>
            </div>
        </div>

    </div>

    <style>
    /* Animasi fadeIn */
    @keyframes fadeIn {
        from { opacity: 0; transform: translateY(20px); }
        to { opacity: 1; transform: translateY(0); }
    }
    .animate-fade-in {
        animation: fadeIn 0.6s ease-out;
    }

    /* Animasi hover zoom kartu */
    .card:hover {
        transform: translateY(-8px) scale(1.03);
        box-shadow: 0 15px 25px rgba(0,0,0,0.2);
        transition: transform 0.3s ease, box-shadow 0.3s ease;
        cursor: pointer;
    }
    .card {
        transition: transform 0.3s ease, box-shadow 0.3s ease;
    }

    /* Animasi ikon berdenyut */
    .icon i {
        display: inline-block;
        animation: pulseIcon 2s infinite;
    }
    @keyframes pulseIcon {
        0%, 100% { transform: scale(1); }
        50% { transform: scale(1.1); }
    }

    /* Animasi hover tombol */
    .btn-gradient-primary:hover,
    .btn-gradient-success:hover,
    .btn-gradient-info:hover {
        box-shadow: 0 8px 20px rgba(0, 0, 0, 0.3);
        transform: translateY(-3px);
        transition: all 0.3s ease;
    }
    .btn-gradient-primary,
    .btn-gradient-success,
    .btn-gradient-info {
        transition: all 0.3s ease;
    }
</style>

</x-app-layout>
