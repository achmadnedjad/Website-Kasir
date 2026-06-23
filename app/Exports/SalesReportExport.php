<?php

namespace App\Exports;

use Illuminate\Contracts\View\View;
use Maatwebsite\Excel\Concerns\FromView;

class SalesReportExport implements FromView
{
    public function __construct(
        private readonly iterable $transactions,
        private readonly array $summary
    ) {
    }

    public function view(): View
    {
        return view('reports.export_excel', [
            'transactions' => $this->transactions,
            'summary' => $this->summary,
        ]);
    }
}
