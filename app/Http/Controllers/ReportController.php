<?php
namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Barryvdh\DomPDF\Facade\Pdf;
use App\Models\Borrow;

class ReportController extends Controller
{
    public function exportPdf()
    {
        $topBook = Borrow::with('book')
            ->selectRaw('book_id, COUNT(*) as borrow_count')
            ->groupBy('book_id')
            ->orderByDesc('borrow_count')
            ->first();

        $topStudent = Borrow::with('user')
            ->selectRaw('user_id, COUNT(*) as borrow_count')
            ->groupBy('user_id')
            ->orderByDesc('borrow_count')
            ->first();

        $monthlyBorrows = Borrow::whereMonth('created_at', now()->month)->count();

        $pdf = Pdf::loadView('admin.reports.pdf', compact('topBook','topStudent','monthlyBorrows'));
        return $pdf->download('report.pdf');
    }
}