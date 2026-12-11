<?php

namespace App\Http\Controllers;

use App\Models\Booking;
use App\Services\ReportService;
use Barryvdh\DomPDF\Facade\Pdf;
use Illuminate\Http\Request;
use Illuminate\Http\Response;
use Illuminate\View\View;

/**
 * Controller Laporan (untuk KASIR & ADMIN).
 *
 * Laporan bisa difilter berdasarkan rentang tanggal dan status,
 * lalu diunduh dalam format PDF atau Excel (CSV).
 */
class ReportController extends Controller
{
    public function __construct(
        private readonly ReportService $reportService,
    ) {}

    /**
     * Halaman laporan dengan angka ringkasan + tabel transaksi.
     */
    public function index(Request $request): View
    {
        $this->authorize('viewAny', Booking::class);

        $filters = $request->only(['from', 'to', 'status', 'movie']);
        $this->reportService->setFilters($filters);

        return view('dashboard.reports.index', [
            'summary' => $this->reportService->summary(),
            'statusRecap' => $this->reportService->statusRecap(),
            'movieRecap' => $this->reportService->movieRecap(),
            'bookings' => $this->reportService->query()->paginate(15)->withQueryString(),
            'filters' => $filters,
        ]);
    }

    /**
     * Unduh laporan dalam format PDF.
     */
    public function exportPdf(Request $request): Response
    {
        $this->authorize('viewAny', Booking::class);

        $filters = $request->only(['from', 'to', 'status', 'movie']);
        $this->reportService->setFilters($filters);

        $pdf = Pdf::loadView('dashboard.reports.pdf', [
            'summary' => $this->reportService->summary(),
            'statusRecap' => $this->reportService->statusRecap(),
            'movieRecap' => $this->reportService->movieRecap(),
            'bookings' => $this->reportService->query()->get(),
            'filters' => $filters,
        ])->setPaper('a4', 'portrait');

        $filename = 'laporan-transaksi-'.now()->format('Y-m-d').'.pdf';

        return $pdf->download($filename);
    }

    /**
     * Unduh laporan dalam format Excel (CSV yang bisa dibuka di Excel).
     */
    public function exportExcel(Request $request)
    {
        $this->authorize('viewAny', Booking::class);

        $filters = $request->only(['from', 'to', 'status', 'movie']);
        $this->reportService->setFilters($filters);

        return $this->reportService->exportExcel();
    }
}
