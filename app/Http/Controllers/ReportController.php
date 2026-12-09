<?php

namespace App\Http\Controllers;

use App\Models\Book;
use Illuminate\Http\Request;
use Barryvdh\DomPDF\Facade\Pdf;
use App\Exports\BooksExport;
use Maatwebsite\Excel\Facades\Excel;

class ReportController extends Controller
{
    public function index(Request $request)
    {
        $query = Book::query();

        if ($request->filled('category')) {
            $query->where('category', $request->category);
        }

        if ($request->filled('availability_status')) {
            $query->where('availability_status', $request->availability_status);
        }

        $books = $query->get();
        $hasFilters = $request->filled('category') || $request->filled('availability_status');

        return view('reports.index', compact('books', 'hasFilters'));
    }

    public function exportPdf(Request $request)
    {
        $query = Book::query();

        if ($request->filled('category')) {
            $query->where('category', $request->category);
        }

        if ($request->filled('availability_status')) {
            $query->where('availability_status', $request->availability_status);
        }

        $books = $query->get();

        $pdf = Pdf::loadView('reports.pdf', compact('books'));
        return $pdf->download('inventory-report.pdf');
    }

    public function exportExcel(Request $request)
    {
        $query = Book::query();

        if ($request->filled('category')) {
            $query->where('category', $request->category);
        }

        if ($request->filled('availability_status')) {
            $query->where('availability_status', $request->availability_status);
        }

        $books = $query->get();

        return Excel::download(new BooksExport($books), 'inventory-report.xlsx');
    }
}