<?php

namespace App\Http\Controllers;

use Illuminate\View\View;

/**
 * Controller halaman Kontak (publik).
 */
class ContactController extends Controller
{
    public function index(): View
    {
        return view('contact.index');
    }
}
