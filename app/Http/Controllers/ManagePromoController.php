<?php

namespace App\Http\Controllers;

use App\Http\Requests\PromoRequest;
use App\Models\Promo;
use Illuminate\Http\RedirectResponse;
use Illuminate\View\View;

/**
 * Controller pengelolaan Promo (khusus ADMIN).
 */
class ManagePromoController extends Controller
{
    public function index(): View
    {
        return view('dashboard.promos.index', [
            'promos' => Promo::withCount('bookings')->latest()->get(),
        ]);
    }

    public function create(): View
    {
        return view('dashboard.promos.form', ['promo' => new Promo]);
    }

    public function store(PromoRequest $request): RedirectResponse
    {
        $this->authorize('create', Promo::class);

        Promo::create($request->promoData());

        return redirect()->route('admin.promos.index')->with('success', 'Promo berhasil ditambahkan.');
    }

    public function edit(Promo $promo): View
    {
        $this->authorize('update', $promo);

        return view('dashboard.promos.form', ['promo' => $promo]);
    }

    public function update(PromoRequest $request, Promo $promo): RedirectResponse
    {
        $this->authorize('update', $promo);

        $promo->update($request->promoData());

        return redirect()->route('admin.promos.index')->with('success', 'Promo berhasil diperbarui.');
    }

    public function destroy(Promo $promo): RedirectResponse
    {
        $this->authorize('delete', $promo);

        $promo->delete();

        return redirect()->route('admin.promos.index')->with('success', 'Promo berhasil dihapus.');
    }
}
