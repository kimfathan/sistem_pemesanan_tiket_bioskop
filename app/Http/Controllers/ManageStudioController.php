<?php

namespace App\Http\Controllers;

use App\Models\Studio;
use App\Services\StudioService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

/**
 * Controller pengelolaan Studio (ruangan) & Kursi (khusus ADMIN).
 *
 * Saat studio dibuat, kursi-kursinya otomatis dibuat juga
 * (dihitung dari jumlah baris x jumlah kursi per baris).
 *
 * Logika pembuatan kursi berada di StudioService supaya tidak terduplikasi.
 */
class ManageStudioController extends Controller
{
    public function __construct(
        private readonly StudioService $studioService,
    ) {}

    public function index(): View
    {
        $studios = Studio::withCount('seats')->get();

        return view('dashboard.studios.index', ['studios' => $studios]);
    }

    public function create(): View
    {
        return view('dashboard.studios.form', ['studio' => new Studio]);
    }

    /**
     * Menyimpan studio baru. Seluruh proses (studio + kursi) dibungkus
     * DB::transaction() di dalam StudioService, jadi kalau gagal di tengah
     * tidak ada data studio yang dibuat tanpa kursi.
     */
    public function store(Request $request): RedirectResponse
    {
        $data = $request->validate([
            'name' => ['required', 'string', 'max:100'],
            'code' => ['required', 'string', 'max:10', 'unique:studios,code'],
            'total_rows' => ['required', 'integer', 'min:1', 'max:20'],
            'seats_per_row' => ['required', 'integer', 'min:1', 'max:30'],
        ], [
            'code.unique' => 'Kode studio sudah dipakai studio lain.',
            'total_rows.max' => 'Jumlah baris maksimal 20.',
            'seats_per_row.max' => 'Kursi per baris maksimal 30.',
        ]);

        $this->studioService->createStudio(
            name: $data['name'],
            code: $data['code'],
            totalRows: $data['total_rows'],
            seatsPerRow: $data['seats_per_row'],
        );

        return redirect()->route('admin.studios.index')->with('success', 'Studio dan kursi berhasil dibuat.');
    }

    public function edit(Studio $studio): View
    {
        return view('dashboard.studios.form', ['studio' => $studio]);
    }

    public function destroy(Studio $studio): RedirectResponse
    {
        $studio->delete();

        return redirect()->route('admin.studios.index')->with('success', 'Studio berhasil dihapus.');
    }
}
