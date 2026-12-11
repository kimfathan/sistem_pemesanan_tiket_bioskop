{{--
    Komponen kartu statistik untuk dashboard.

    Pemakaian:
        <x-stat-card label="Total Transaksi" :value="$total" icon="bi-receipt" color="#e50914" />
--}}
@props(['label', 'value', 'icon' => 'bi-graph-up', 'color' => '#e50914', 'subtitle' => null])

<div class="stat-card">
    <div class="d-flex justify-content-between align-items-start">
        <div>
            <div class="label">{{ $label }}</div>
            <div class="value">{{ $value }}</div>
            @if ($subtitle)
                <div class="small text-muted-mf">{{ $subtitle }}</div>
            @endif
        </div>
        <div class="icon" style="background: {{ $color }}22; color: {{ $color }};">
            <i class="bi {{ $icon }}"></i>
        </div>
    </div>
</div>
