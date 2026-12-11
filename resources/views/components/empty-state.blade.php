{{--
    Komponen untuk menampilkan pesan "belum ada data".

    Pemakaian:
        <x-empty-state icon="bi-inbox" title="Belum ada transaksi" message="Data akan muncul di sini." />
--}}
@props(['icon' => 'bi-inbox', 'title' => 'Belum ada data', 'message' => null])

<div class="empty-state">
    <i class="bi {{ $icon }}"></i>
    <div class="fw-semibold">{{ $title }}</div>
    @if ($message)
        <div class="small">{{ $message }}</div>
    @endif
</div>
