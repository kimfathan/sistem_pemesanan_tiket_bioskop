<?php

namespace App\Services;

use App\Models\Booking;
use Illuminate\Support\Str;
use Symfony\Component\HttpFoundation\StreamedResponse;

/**
 * Service Laporan.
 *
 * Mengumpulkan data rekapitulasi transaksi (dengan filter tanggal & status)
 * dan preparesnya untuk ditampilkan di halaman laporan maupun diunduh
 * sebagai PDF / Excel (CSV).
 */
class ReportService
{
    /**
     * Filter yang sedang dipakai. Disimpan sebagai property supaya
     * method lain (export) memakai filter yang sama dengan halaman laporan.
     */
    private array $filters = [];

    public function setFilters(array $filters): void
    {
        $this->filters = array_filter($filters, fn ($value) => $value !== null && $value !== '');
    }

    /**
     * Query dasar transaksi dengan filter yang berlaku.
     */
    public function query()
    {
        return Booking::with(['user', 'showtime.movie', 'showtime.studio'])
            ->filter($this->filters)
            ->orderByDesc('created_at');
    }

    /**
     * Ringkasan angka-angka untuk kartu statistik di halaman laporan.
     */
    public function summary(): array
    {
        $rows = $this->query()->get();

        // Transaksi yang sudah dibayar (ditasuk yang sudah dipakai tiketnya).
        $paid = $rows->whereIn('status', ['paid', 'confirmed']);

        return [
            'total_transaksi' => $rows->count(),
            'total_tiket' => $paid->sum('total_seats'),
            'total_pendapatan' => $paid->sum('total'),
            'total_diskon' => $rows->sum('discount'),
            'menunggu_verifikasi' => $rows->where('status', 'pending')->count(),
            'dibatalkan' => $rows->whereIn('status', ['cancelled', 'expired'])->count(),
        ];
    }

    /**
     * Rekapitulasi per status (untuk ditampilkan pada tabel ringkasan).
     */
    public function statusRecap(): array
    {
        return $this->query()
            ->get()
            ->groupBy('status')
            ->map(fn ($items, $status) => [
                'status' => $status,
                'label' => $items->first()->statusLabel(),
                'jumlah' => $items->count(),
                'total' => $items->sum('total'),
            ])
            ->values()
            ->all();
    }

    /**
     * Rekapitulasi per film (film paling laris).
     */
    public function movieRecap(): array
    {
        return $this->query()
            ->get()
            ->groupBy(fn (Booking $booking) => $booking->showtime->movie->title)
            ->map(fn ($items, $title) => [
                'movie' => $title,
                'transaksi' => $items->count(),
                'tiket' => $items->sum('total_seats'),
                'total' => $items->whereIn('status', ['paid', 'confirmed'])->sum('total'),
            ])
            ->sortByDesc('total')
            ->values()
            ->all();
    }

    /**
     * Mengunduh laporan dalam format Excel (CSV).
     *
     * CSV ini bisa langsung dibuka di Microsoft Excel / Google Sheets.
     */
    public function exportExcel(): StreamedResponse
    {
        $rows = $this->query()->get();

        $fileName = $this->fileName('laporan-transaksi').'.csv';

        $headers = [
            'Content-Type' => 'text/csv; charset=UTF-8',
            'Content-Disposition' => 'attachment; filename="'.$fileName.'"',
        ];

        // streamDownload($callback, $namaFile, $headers)
        return response()->streamDownload(function () use ($rows) {
            $handle = fopen('php://output', 'w');

            // BOM UTF-8 supaya karakter Indonesia (mis. "Rp") terbaca benar di Excel.
            fwrite($handle, "\xEF\xBB\xBF");

            fputcsv($handle, [
                'Kode Booking', 'Tanggal', 'Pemesan', 'Film', 'Jadwal', 'Studio',
                'Jumlah Kursi', 'Subtotal', 'Diskon', 'Biaya Layanan', 'Total',
                'Metode Bayar', 'Status',
            ]);

            foreach ($rows as $booking) {
                fputcsv($handle, [
                    $booking->booking_code,
                    $booking->created_at->format('d/m/Y H:i'),
                    $booking->user?->name,
                    $booking->showtime?->movie?->title,
                    $booking->showtime?->starts_at?->format('d/m/Y H:i'),
                    $booking->showtime?->studio?->name,
                    $booking->total_seats,
                    $booking->subtotal,
                    $booking->discount,
                    $booking->service_fee,
                    $booking->total,
                    $booking->payment_method,
                    $booking->statusLabel(),
                ]);
            }

            fclose($handle);
        }, $fileName, $headers);
    }

    /**
     * Nama file unduhan, contoh: laporan-transaksi-2025-01-01.csv
     */
    private function fileName(string $base): string
    {
        $today = now()->format('Y-m-d');

        return Str::slug($base.'-'.$today);
    }
}
