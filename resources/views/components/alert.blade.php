{{--
    Komponen Blade untuk menampilkan pesan notifikasi (flash message).

    Pemakaian:
        <x-alert />
        <x-alert type="error" message="Pesan khusus" />
--}}
@props(['type' => null, 'message' => null])

@php
    // Kalau tidak ada pesan khusus, ambil dari session flash.
    $pesan = $message ?? session('success') ?? session('error') ?? session('status');
    $jenis = $type ?? (session('error') ? 'error' : (session('success') ? 'success' : 'info'));
@endphp

@if ($pesan)
    <div class="alert alert-{{ $jenis == 'error' ? 'danger' : $jenis }} alert-dismissible fade show"
        role="alert">
        {{ $pesan }}
        <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Tutup"></button>
    </div>
@endif
