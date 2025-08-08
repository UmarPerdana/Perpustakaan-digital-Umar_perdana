<?php

namespace App\Http\Controllers;

use PhpOffice\PhpSpreadsheet\Spreadsheet;
use PhpOffice\PhpSpreadsheet\Writer\Xlsx;
use App\Models\Book;

class ExportController extends Controller
{
    public function exportBooksToExcel()
    {
        $spreadsheet = new Spreadsheet();
        $sheet = $spreadsheet->getActiveSheet();

        // Header kolom
        $sheet->setCellValue('A1', 'Judul');
        $sheet->setCellValue('B1', 'Penulis');
        $sheet->setCellValue('C1', 'Tahun Terbit');

        // Ambil data buku
        $books = Book::all();
        $row = 2;
        foreach ($books as $book) {
            $sheet->setCellValue('A' . $row, $book->judul);
            $sheet->setCellValue('B' . $row, $book->penulis);
            $sheet->setCellValue('C' . $row, $book->tahun_terbit);
            $row++;
        }

        // Simpan sementara dan kirim response download
        $writer = new Xlsx($spreadsheet);
        $fileName = 'books.xlsx';
        $temp_file = tempnam(sys_get_temp_dir(), $fileName);
        $writer->save($temp_file);

        return response()->download($temp_file, $fileName)->deleteFileAfterSend(true);
    }
}
