<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Book;
use App\Models\Peminjaman;
use App\Models\Review;

class DashboardController extends Controller
{
    /**
     * Menampilkan halaman dashboard.
     */
    public function index()
    {
        return view('dashboard', [
            'totalBooks' => Book::count(),
            'totalPeminjaman' => Peminjaman::count(),
            'totalReviews' => Review::count(),
        ]);
    }
}
