<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

/**
 * Validasi form Pemesanan Tiket (dipilih dari halaman pilih kursi).
 *
 * Metode pembayaran & bukti transfer diisi pada langkah berikutnya
 * (halaman pembayaran), jadi di sini tidak ikut divalidasi.
 */
class BookingRequest extends FormRequest
{
    public function authorize(): bool
    {
        return $this->user() !== null;
    }

    public function rules(): array
    {
        return [
            'showtime_id' => ['required', 'exists:showtimes,id'],
            // Daftar id kursi yang dipilih. Minimal 1, maksimal 10 kursi per transaksi.
            'seats' => ['required', 'array', 'min:1', 'max:10'],
            'seats.*' => ['integer', 'exists:seats,id'],
            // Kode promo boleh dikosongkan.
            'promo_code' => ['nullable', 'string', 'max:30'],
            'note' => ['nullable', 'string', 'max:500'],
        ];
    }

    public function messages(): array
    {
        return [
            'seats.required' => 'Pilih minimal satu kursi.',
            'seats.max' => 'Maksimal 10 kursi dalam satu pemesanan.',
            'showtime_id.exists' => 'Jadwal tayang tidak ditemukan.',
        ];
    }
}
