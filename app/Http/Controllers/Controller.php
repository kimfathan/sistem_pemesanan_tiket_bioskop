<?php

namespace App\Http\Controllers;

use Illuminate\Foundation\Auth\Access\AuthorizesRequests;
use Illuminate\Foundation\Validation\ValidatesRequests;

/**
 * Controller dasar (base class) untuk semua controller di aplikasi ini.
 *
 * Trait AuthorizesRequests menyediakan method $this->authorize() yang dipakai
 * untuk memanggil Policy (aturan hak akses) dari dalam controller.
 */
abstract class Controller
{
    use AuthorizesRequests, ValidatesRequests;
}
