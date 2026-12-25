<?php

namespace App\Http\Controllers;

use App\Exports\GenericArrayExport;
use App\Services\ReportService;
use Barryvdh\DomPDF\Facade\Pdf;
use Maatwebsite\Excel\Facades\Excel;

class ReportController extends Controller
{
    public function __construct(protected ReportService $reports) {}

    public function index()
    {
        $catalog = ReportService::catalog();

        return view('reports.index', compact('catalog'));
    }

    public function show(string $key)
    {
        $report = $this->reports->build($key);

        return view('reports.show', ['key' => $key, ...$report]);
    }

    public function pdf(string $key)
    {
        $report = $this->reports->build($key);

        $pdf = Pdf::loadView('reports.pdf', $report);

        return $pdf->download(str($key)->slug() . '.pdf');
    }

    public function excel(string $key)
    {
        $report = $this->reports->build($key);

        return Excel::download(
            new GenericArrayExport($report['headers'], $report['rows']),
            str($key)->slug() . '.xlsx'
        );
    }
}
