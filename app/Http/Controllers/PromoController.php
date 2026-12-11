<?php

namespace App\Http\Controllers;

use App\Models\Promo;
use Illuminate\View\View;

/**
 * Controller halaman Promo (publik).
 */
class PromoController extends Controller
{
    public function index(): View
    {
        $promos = Promo::where('is_active', true)
            ->whereDate('starts_at', '<=', today())
            ->whereDate('ends_at', '>=', today())
            ->orderByDesc('discount_percent')
            ->get();

        return view('promo.index', ['promos' => $promos]);
    }
}
