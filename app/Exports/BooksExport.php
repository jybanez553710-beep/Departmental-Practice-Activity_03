<?php

namespace App\Exports;

use App\Models\Book;
use Maatwebsite\Excel\Concerns\FromCollection;
use Maatwebsite\Excel\Concerns\WithHeadings;
use Illuminate\Support\Collection;

class BooksExport implements FromCollection, WithHeadings
{
    protected $books;

    public function __construct($books)
    {
        $this->books = $books;
    }

    // The `: Collection` return type is REQUIRED in version 4.x
    public function collection(): Collection
    {
        return $this->books->map(function ($book) {
            return [
                'Title' => $book->title,
                'Author' => $book->author,
                'Category' => $book->category,
                'Unit Price' => $book->unit_price,
                'Availability Status' => $book->availability_status,
            ];
        });
    }

    public function headings(): array
    {
        return [
            'Title',
            'Author',
            'Category',
            'Unit Price',
            'Availability Status',
        ];
    }
}