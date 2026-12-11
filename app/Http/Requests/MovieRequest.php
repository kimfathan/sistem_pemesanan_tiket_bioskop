<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Support\Str;

/**
 * Validasi form data Film.
 *
 * Form Request dipakai supaya aturan validasi tidak bercampur di dalam Controller.
 */
class MovieRequest extends FormRequest
{
    /**
     * Semua orang boleh mengisi form ini (kebijakannya dicek di Policy / Middleware).
     */
    public function authorize(): bool
    {
        return $this->user()?->isAdmin() ?? false;
    }

    /**
     * Aturan validasi. Pesan error ditulis dalam bahasa Indonesia.
     */
    public function rules(): array
    {
        $movieId = $this->route('movie')?->id;

        return [
            'title' => ['required', 'string', 'max:150'],
            'synopsis' => ['nullable', 'string', 'max:2000'],
            'director' => ['nullable', 'string', 'max:100'],
            'cast' => ['nullable', 'string', 'max:200'],
            'duration_minutes' => ['required', 'integer', 'min:30', 'max:400'],
            'rating' => ['nullable', 'numeric', 'min:0', 'max:10'],
            'release_date' => ['nullable', 'date'],
            'price' => ['required', 'integer', 'min:1000', 'max:1000000'],
            'status' => ['required', 'in:draft,playing,archived'],
            'trailer_url' => ['nullable', 'url', 'max:255'],
            'is_featured' => ['nullable', 'boolean'],
            // Poster film: file gambar maksimal 2MB.
            'poster' => ['nullable', 'image', 'mimes:jpg,jpeg,png,webp', 'max:2048'],
            // Genre film (relasi Many-to-Many). Minimal pilih 1 genre.
            'genres' => ['required', 'array', 'min:1'],
            'genres.*' => ['exists:genres,id'],
        ];
    }

    /**
     * Pesan error custom (opsional).
     */
    public function messages(): array
    {
        return [
            'title.required' => 'Judul film wajib diisi.',
            'genres.required' => 'Pilih minimal satu genre.',
            'poster.image' => 'File poster harus berupa gambar.',
            'poster.max' => 'Ukuran poster maksimal 2MB.',
            'price.required' => 'Harga tiket wajib diisi.',
        ];
    }

    /**
     * Data yang siap disimpan ke database.
     *
     * Perhatikan: slug dibuat otomatis dari judul, dan genres dipisah
     * (dipakai untuk relasi Many-to-Many, bukan disimpan di tabel movies).
     */
    public function movieData(): array
    {
        $data = $this->validated();
        unset($data['genres'], $data['poster']);

        $data['slug'] = Str::slug($data['title']);
        $data['is_featured'] = $this->boolean('is_featured');

        return $data;
    }

    /**
     * Daftar id genre yang dipilih.
     */
    public function genreIds(): array
    {
        return $this->validated()['genres'] ?? [];
    }
}
