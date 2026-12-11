<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

/**
 * Validasi form pembayaran / verifikasi pembayaran oleh kasir.
 */
class PaymentRequest extends FormRequest
{
    public function authorize(): bool
    {
        return $this->user()?->isStaf() ?? false;
    }

    public function rules(): array
    {
        return [
            'method' => ['required', 'in:qris,bank_transfer,cash'],
            'reference' => ['nullable', 'string', 'max:60'],
            'proof' => ['nullable', 'file', 'mimes:jpg,jpeg,png,pdf', 'max:2048'],
        ];
    }

    public function messages(): array
    {
        return [
            'method.required' => 'Metode pembayaran wajib dipilih.',
        ];
    }
}
