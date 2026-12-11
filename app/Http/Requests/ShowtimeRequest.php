<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

/**
 * Validasi form Jadwal Tayang.
 */
class ShowtimeRequest extends FormRequest
{
    public function authorize(): bool
    {
        return $this->user()?->isAdmin() ?? false;
    }

    public function rules(): array
    {
        return [
            'movie_id' => ['required', 'exists:movies,id'],
            'studio_id' => ['required', 'exists:studios,id'],
            'starts_at' => ['required', 'date'],
            'ends_at' => ['required', 'date', 'after:starts_at'],
            'price' => ['required', 'integer', 'min:1000', 'max:1000000'],
            'status' => ['required', 'in:scheduled,playing,finished,cancelled'],
        ];
    }

    public function messages(): array
    {
        return [
            'starts_at.required' => 'Waktu mulai tayang wajib diisi.',
            'ends_at.after' => 'Waktu selesai harus setelah waktu mulai.',
            'movie_id.exists' => 'Film yang dipilih tidak ditemukan.',
            'studio_id.exists' => 'Studio yang dipilih tidak ditemukan.',
        ];
    }
}
