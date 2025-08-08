<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Peminjaman extends Model
{
    use HasFactory;

    // Secara eksplisit menyebutkan nama tabel jika tidak mengikuti konvensi Laravel
    protected $table = 'peminjaman';

    // Kolom-kolom yang bisa diisi melalui mass assignment
    protected $fillable = [
        'user_id',
        'book_id',
        'tanggal_pinjam',
        'tanggal_kembali',
        'status',
    ];

    /**
     * Relasi: Peminjaman dimiliki oleh satu User
     */
    public function user()
    {
        return $this->belongsTo(User::class);
    }

    /**
     * Relasi: Peminjaman memiliki satu Book
     */
    public function book()
    {
        return $this->belongsTo(Book::class);
    }
}
