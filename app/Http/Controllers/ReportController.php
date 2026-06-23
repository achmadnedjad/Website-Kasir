<?php

namespace App\Http\Controllers;

use App\Exports\SalesReportExport;
use App\Models\Transaction;
use Barryvdh\DomPDF\Facade\Pdf;
use Illuminate\Http\Request;
use Illuminate\Support\Carbon;
use Illuminate\View\View;
use Maatwebsite\Excel\Facades\Excel;
use Symfony\Component\HttpFoundation\BinaryFileResponse;
use Symfony\Component\HttpFoundation\Response;

class ReportController extends Controller
{
    public function index(Request $request): View
    {
        [$transactions, $summary] = $this->buildReport($request);

        return view('reports.index', compact('transactions', 'summary'));
    }

    public function exportPdf(Request $request): Response
    {
        [$transactions, $summary] = $this->buildReport($request, paginate: false);

        return Pdf::loadView('reports.pdf', compact('transactions', 'summary'))
            ->setPaper('a4')
            ->download('laporan-penjualan.pdf');
    }

    public function exportExcel(Request $request): BinaryFileResponse
    {
        [$transactions, $summary] = $this->buildReport($request, paginate: false);

        return Excel::download(new SalesReportExport($transactions, $summary), 'laporan-penjualan.xlsx');
    }

    private function buildReport(Request $request, bool $paginate = true): array
    {
        [$startDate, $endDate] = $this->resolveDateRange($request);

        $query = Transaction::with('cashier')
            ->whereBetween('transaction_date', [$startDate->startOfDay(), $endDate->endOfDay()])
            ->latest('transaction_date');

        $summaryQuery = clone $query;
        $summary = [
            'start_date' => $startDate->toDateString(),
            'end_date' => $endDate->toDateString(),
            'total_transactions' => (clone $summaryQuery)->count(),
            'total_revenue' => (clone $summaryQuery)->sum('total'),
        ];

        $transactions = $paginate
            ? $query->paginate(10)->withQueryString()
            : $query->get();

        return [$transactions, $summary];
    }

    private function resolveDateRange(Request $request): array
    {
        $type = $request->get('type', 'daily');

        return match ($type) {
            'monthly' => [
                Carbon::parse($request->get('month', now()->format('Y-m')).'-01')->startOfMonth(),
                Carbon::parse($request->get('month', now()->format('Y-m')).'-01')->endOfMonth(),
            ],
            'range' => [
                Carbon::parse($request->get('start_date', now()->toDateString())),
                Carbon::parse($request->get('end_date', now()->toDateString())),
            ],
            default => [
                Carbon::parse($request->get('date', now()->toDateString())),
                Carbon::parse($request->get('date', now()->toDateString())),
            ],
        };
    }
}
