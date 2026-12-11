{{--
    Template PDF laporan transaksi.

    File ini dirender oleh dompdf, jadi TIDAK boleh memakai:
      - @extends / @section (tidak ada layout Blade)
      - CDN Bootstrap atau link CSS eksternal
      - kelas kustom dari public/css/style.css

    Yang dipakai hanya HTML + inline style (atribut style="...").
--}}
@php
    $filterAktif = array_filter($filters ?? [], fn ($value) => $value !== null && $value !== '');
@endphp
<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <title>Laporan Transaksi Bioskop</title>
    <style>
        body {
            font-family: DejaVu Sans, sans-serif;
            font-size: 10px;
            color: #1a1a24;
        }

        h1 {
            font-size: 18px;
            margin: 0 0 2px 0;
        }

        .sub {
            color: #55555f;
            margin: 0 0 10px 0;
            font-size: 10px;
        }

        table {
            width: 100%;
            border-collapse: collapse;
            margin-bottom: 12px;
        }

        th {
            background: #ececf3;
            color: #33333f;
            text-align: left;
            padding: 5px 6px;
            border: 1px solid #cfcfdb;
            font-size: 9px;
            text-transform: uppercase;
        }

        td {
            padding: 4px 6px;
            border: 1px solid #d8d8e3;
            font-size: 9px;
        }

        .right {
            text-align: right;
        }

        .bold {
            font-weight: bold;
        }

        .box {
            border: 1px solid #cfcfdb;
            border-radius: 4px;
            padding: 6px 8px;
            margin-bottom: 10px;
        }

        .muted {
            color: #55555f;
        }
    </style>
</head>

<body>

    {{-- ================= JUDUL LAPORAN ================= --}}
    <h1>Laporan Transaksi MultiFlex Bioskop</h1>
    <p class="sub">
        Dicetak pada {{ now()->format('d/m/Y H:i') }} WIB
    </p>

    {{-- ================= FILTER YANG DIPAKAI ================= --}}
    <div class="box">
        <span class="bold">Filter:</span>
        @if (empty($filterAktif))
            <span class="muted">Tidak ada filter (menampilkan seluruh transaksi).</span>
        @else
            <span class="muted">
                @foreach ($filterAktif as $key => $value)
                    {{ ucfirst($key) }}: {{ $value }}@if (!$loop->last) &middot; @endif
                @endforeach
            </span>
        @endif
    </div>

    {{-- ================= RINGKASAN ANGKA ================= --}}
    <table>
        <thead>
            <tr>
                <th>Total Transaksi</th>
                <th>Total Tiket</th>
                <th>Total Pendapatan</th>
                <th>Total Diskon</th>
                <th>Menunggu Verifikasi</th>
                <th>Dibatalkan</th>
            </tr>
        </thead>
        <tbody>
            <tr>
                <td>{{ $summary['total_transaksi'] }}</td>
                <td>{{ $summary['total_tiket'] }}</td>
                <td>Rp {{ number_format($summary['total_pendapatan']) }}</td>
                <td>Rp {{ number_format($summary['total_diskon']) }}</td>
                <td>{{ $summary['menunggu_verifikasi'] }}</td>
                <td>{{ $summary['dibatalkan'] }}</td>
            </tr>
        </tbody>
    </table>

    {{-- ================= REKAP PER STATUS ================= --}}
    <h1 style="font-size: 13px; margin-top: 14px;">Rekapitulasi per Status</h1>
    <table>
        <thead>
            <tr>
                <th>Status</th>
                <th>Jumlah Transaksi</th>
                <th class="right">Total Nilai</th>
            </tr>
        </thead>
        <tbody>
            @forelse ($statusRecap as $row)
                <tr>
                    <td>{{ $row['label'] }}</td>
                    <td>{{ $row['jumlah'] }}</td>
                    <td class="right">Rp {{ number_format($row['total']) }}</td>
                </tr>
            @empty
                <tr>
                    <td colspan="3" class="muted">Tidak ada data untuk filter ini.</td>
                </tr>
            @endforelse
        </tbody>
    </table>

    {{-- ================= REKAP PER FILM ================= --}}
    <h1 style="font-size: 13px; margin-top: 14px;">Rekapitulasi per Film</h1>
    <table>
        <thead>
            <tr>
                <th>Film</th>
                <th>Transaksi</th>
                <th>Tiket</th>
                <th class="right">Total</th>
            </tr>
        </thead>
        <tbody>
            @forelse ($movieRecap as $row)
                <tr>
                    <td>{{ $row['movie'] }}</td>
                    <td>{{ $row['transaksi'] }}</td>
                    <td>{{ $row['tiket'] }}</td>
                    <td class="right">Rp {{ number_format($row['total']) }}</td>
                </tr>
            @empty
                <tr>
                    <td colspan="4" class="muted">Tidak ada data untuk filter ini.</td>
                </tr>
            @endforelse
        </tbody>
    </table>

    {{-- ================= DAFTAR TRANSAKSI ================= --}}
    <h1 style="font-size: 13px; margin-top: 14px;">Detail Transaksi</h1>
    <table>
        <thead>
            <tr>
                <th>Kode</th>
                <th>Tanggal</th>
                <th>Pemesan</th>
                <th>Film</th>
                <th>Jadwal</th>
                <th>Studio</th>
                <th>Kursi</th>
                <th class="right">Total</th>
                <th>Status</th>
            </tr>
        </thead>
        <tbody>
            @forelse ($bookings as $booking)
                <tr>
                    <td>{{ $booking->booking_code }}</td>
                    <td>{{ $booking->created_at->format('d/m/Y H:i') }}</td>
                    <td>{{ $booking->user?->name ?? '-' }}</td>
                    <td>{{ $booking->showtime?->movie?->title ?? '-' }}</td>
                    <td>{{ $booking->showtime?->starts_at?->format('d/m/Y H:i') ?? '-' }}</td>
                    <td>{{ $booking->showtime?->studio?->name ?? '-' }}</td>
                    <td>{{ $booking->total_seats }}</td>
                    <td class="right">Rp {{ number_format($booking->total) }}</td>
                    <td>{{ $booking->statusLabel() }}</td>
                </tr>
            @empty
                <tr>
                    <td colspan="9" class="muted">Tidak ada transaksi untuk filter ini.</td>
                </tr>
            @endforelse
        </tbody>
    </table>

    <p class="muted" style="font-size: 8px; margin-top: 10px;">
        Laporan ini dibuat otomatis oleh sistem MultiFlex Bioskop.
    </p>

</body>

</html>
