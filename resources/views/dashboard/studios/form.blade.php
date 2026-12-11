@extends('layouts.admin')

@section('title', $studio->exists ? 'Detail Studio' : 'Tambah Studio')

@section('content')

    @php
        // Memastikan variabel galat validasi selalu tersedia.
        $errors ??= new \Illuminate\Support\ViewErrorBag;
    @endphp

    {{-- ================= HEADER HALAMAN ================= --}}
    <div class="admin-topbar">
        <div>
            <h3>{{ $studio->exists ? 'Detail Studio' : 'Tambah Studio' }}</h3>
            <p class="text-muted-mf small mb-0">
                @if ($studio->exists)
                    Informasi {{ $studio->name }} ({{ $studio->code }}).
                @else
                    Kursi akan dibuat otomatis sesuai jumlah baris x kursi per baris.
                @endif
            </p>
        </div>
        <div>
            <a href="{{ route('admin.studios.index') }}" class="btn-outline-mf">
                <i class="bi bi-arrow-left"></i> Kembali
            </a>
        </div>
    </div>

    {{-- ================= NOTIFIKASI ================= --}}
    <x-alert />

    @if ($studio->exists)

        {{-- ================= HALAMAN EDIT: INFORMASI READ-ONLY ================= --}}
        <div class="row g-4">
            <div class="col-12 col-lg-7">
                <div class="mf-card">
                    <h5 class="mb-3">Informasi Studio</h5>

                    <table class="table table-mf table-borderless">
                        <tbody>
                            <tr>
                                <td class="text-muted-mf small">Nama Studio</td>
                                <td class="text-end fw-semibold">{{ $studio->name }}</td>
                            </tr>
                            <tr>
                                <td class="text-muted-mf small">Kode Studio</td>
                                <td class="text-end"><span class="badge bg-dark">{{ $studio->code }}</span></td>
                            </tr>
                            <tr>
                                <td class="text-muted-mf small">Jumlah Baris</td>
                                <td class="text-end">{{ $studio->total_rows }} baris</td>
                            </tr>
                            <tr>
                                <td class="text-muted-mf small">Jumlah Kursi</td>
                                <td class="text-end fw-semibold">{{ $studio->total_seats }} kursi</td>
                            </tr>
                        </tbody>
                    </table>

                    <div class="alert alert-warning mt-3 mb-0" role="alert">
                        <i class="bi bi-exclamation-triangle"></i>
                        Tata letak kursi tidak dapat diubah pada studio ini. Baris terakhir bertipe VIP dan dua baris
                        terakhir bertipe Premium. Jika Anda ingin mengubah jumlah kursi, hapus studio ini dan buat
                        studio baru dengan jumlah baris serta kursi per baris yang diinginkan.
                    </div>
                </div>
            </div>

            <div class="col-12 col-lg-5">
                <div class="mf-card">
                    <h5 class="mb-3">Tipe Kursi</h5>
                    <ul class="list-unstyled mb-0">
                        <li class="d-flex justify-content-between py-2">
                            <span>Regular</span>
                            <span class="text-muted-mf small">tanpa tambahan harga</span>
                        </li>
                        <li class="d-flex justify-content-between py-2">
                            <span>Premium</span>
                            <span class="text-muted-mf small">+ Rp 5.000</span>
                        </li>
                        <li class="d-flex justify-content-between py-2">
                            <span>VIP</span>
                            <span class="text-muted-mf small">+ Rp 10.000</span>
                        </li>
                    </ul>
                </div>
            </div>
        </div>

    @else

        {{-- ================= RINGKASAN ERROR VALIDASI ================= --}}
        @if ($errors->any())
            <div class="alert alert-danger" role="alert">
                <div class="fw-semibold mb-1">Periksa kembali data yang Anda isi:</div>
                <ul class="mb-0 ps-3">
                    @foreach ($errors->all() as $message)
                        <li>{{ $message }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        {{-- ================= FORM TAMBAH STUDIO ================= --}}
        <form method="POST" action="{{ route('admin.studios.store') }}">
            @csrf

            <div class="row g-4">
                <div class="col-12 col-lg-8">
                    <div class="mf-card">
                        <h5 class="mb-3">Data Studio</h5>

                        <div class="row g-3">
                            <div class="col-md-6">
                                <label for="name">Nama Studio <span class="text-danger">*</span></label>
                                <input type="text" name="name" id="name" class="form-control"
                                    value="{{ old('name') }}" placeholder="Contoh: Studio 1" required>
                                @error('name')
                                    <div class="small text-danger mt-1">{{ $message }}</div>
                                @enderror
                            </div>

                            <div class="col-md-6">
                                <label for="code">Kode Studio <span class="text-danger">*</span></label>
                                <input type="text" name="code" id="code" class="form-control" value="{{ old('code') }}"
                                    placeholder="Contoh: S1" maxlength="10" required>
                                <div class="small text-muted-mf mt-1">Maksimal 10 karakter, akan disimpan huruf besar.</div>
                                @error('code')
                                    <div class="small text-danger mt-1">{{ $message }}</div>
                                @enderror
                            </div>

                            <div class="col-md-6">
                                <label for="total_rows">Jumlah Baris <span class="text-danger">*</span></label>
                                <input type="number" name="total_rows" id="total_rows" class="form-control" min="1" max="20"
                                    value="{{ old('total_rows') }}" required>
                                @error('total_rows')
                                    <div class="small text-danger mt-1">{{ $message }}</div>
                                @enderror
                            </div>

                            <div class="col-md-6">
                                <label for="seats_per_row">Kursi per Baris <span class="text-danger">*</span></label>
                                <input type="number" name="seats_per_row" id="seats_per_row" class="form-control" min="1"
                                    max="30" value="{{ old('seats_per_row') }}" required>
                                @error('seats_per_row')
                                    <div class="small text-danger mt-1">{{ $message }}</div>
                                @enderror
                            </div>
                        </div>
                    </div>
                </div>

                <div class="col-12 col-lg-4">
                    <div class="mf-card">
                        <h5 class="mb-3">Simpan</h5>
                        <p class="small text-muted-mf">
                            Jumlah kursi dihitung otomatis dari baris x kursi per baris, termasuk baris Premium dan VIP.
                        </p>
                        <div class="d-flex gap-2">
                            <button type="submit" class="btn-red flex-fill">
                                <i class="bi bi-check-lg"></i> Simpan Studio
                            </button>
                            <a href="{{ route('admin.studios.index') }}" class="btn-outline-mf">Batal</a>
                        </div>
                    </div>
                </div>
            </div>
        </form>

    @endif

@endsection
