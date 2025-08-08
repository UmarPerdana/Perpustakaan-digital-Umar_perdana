<?php

namespace App\Http\Controllers;

use App\Models\Review;
use App\Models\Book;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class ReviewController extends Controller
{
    // Menampilkan daftar semua review
    public function index(Request $request)
{
    $query = Review::with(['book', 'user']);

    // Jika ada filter book_id (optional)
    if ($request->filled('book_id')) {
        $query->where('book_id', $request->book_id);
    }

    // Sorting berdasarkan request sort
    switch ($request->sort) {
        case 'rating_desc':
            $query->orderBy('rating', 'desc');
            break;
        case 'rating_asc':
            $query->orderBy('rating', 'asc');
            break;
        case 'reviewer_asc':
            // Urut berdasarkan nama user A-Z
            $query->join('users', 'reviews.user_id', '=', 'users.id')
                  ->orderBy('users.name', 'asc')
                  ->select('reviews.*');
            break;
        case 'reviewer_desc':
            // Urut berdasarkan nama user Z-A
            $query->join('users', 'reviews.user_id', '=', 'users.id')
                  ->orderBy('users.name', 'desc')
                  ->select('reviews.*');
            break;
        default:
            $query->orderBy('created_at', 'desc'); // default latest first
            break;
    }

    $reviews = $query->paginate(10)->withQueryString();

    $books = Book::all();

    return view('reviews.index', compact('reviews', 'books'));
}



    // Menampilkan form tambah review untuk buku tertentu
    public function create($bookId)
    {
        $book = Book::findOrFail($bookId);
        return view('reviews.create', compact('book'));
    }

    // Menyimpan review baru
    public function store(Request $request, $bookId)
    {
        $request->validate([
            'rating' => 'required|integer|min:1|max:5',
            'komentar' => 'required|string|max:1000',
        ]);

        // Cek apakah buku benar-benar ada
        $book = Book::findOrFail($bookId);

        Review::create([
            'book_id' => $book->id,
            'user_id' => Auth::id(),
            'rating' => $request->rating,
            'komentar' => $request->komentar,
        ]);

        return redirect()->route('books.show', $book->id)->with('success', 'Review berhasil ditambahkan.');
    }

    // Menampilkan form edit review
    public function edit(Review $review)
    {
        return view('reviews.edit', compact('review'));
    }

    // Menyimpan perubahan review
    public function update(Request $request, Review $review)
    {
        
        $request->validate([
            'rating' => 'required|integer|min:1|max:5',
            'komentar' => 'required|string|max:1000',
        ]);

        $review->update([
            'rating' => $request->rating,
            'komentar' => $request->komentar,
        ]);

        return redirect()->route('books.show', $review->book_id)->with('success', 'Review berhasil diperbarui.');
    }

    // Menghapus review
    public function destroy(Review $review)
    {
        $bookId = $review->book_id;
        $review->delete();

    return redirect()->route('reviews.index')->with('success', 'Review berhasil dihapus.');
    }
}
