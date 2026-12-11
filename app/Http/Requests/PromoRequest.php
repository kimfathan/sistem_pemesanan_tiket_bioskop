<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Support\Str;

/**
 * Validasi form Promo (kode diskon).
 */
class PromoRequest extends FormRequest
{
    public function authorize(): bool
    {
        return $this->user()?->isAdmin() ?? false;
    }

    public function rules(): array
    {
        $promoId = $this->route('promo')?->id;

        return [
            'code' => ['required', 'string', 'max:30', 'unique:promos,code,'.$promoId],
            'name' => ['required', 'string', 'max:100'],
            'description' => ['nullable', 'string', 'max:500'],
            'discount_percent' => ['required', 'integer', 'min:1', 'max:100'],
            'max_discount' => ['nullable', 'integer', 'min:0'],
            'min_total' => ['required', 'integer', 'min:0'],
            'quota' => ['required', 'integer', 'min:0'],
            'starts_at' => ['required', 'date'],
            'ends_at' => ['required', 'date', 'after_or_equal:starts_at'],
            'is_active' => ['nullable', 'boolean'],
        ];
    }

    public function messages(): array
    {
        return [
            'code.unique' => 'Kode promo sudah dipakai promo lain.',
            'discount_percent.required' => 'Jumlah diskon (persen) wajib diisi.',
            'ends_at.after_or_equal' => 'Tanggal berakhir tidak boleh sebelum tanggal mulai.',
        ];
    }

    public function promoData(): array
    {
        $data = $this->validated();
        $data['code'] = Str::upper($data['code']);
        $data['is_active'] = $this->boolean('is_active');

        return $data;
    }
}
