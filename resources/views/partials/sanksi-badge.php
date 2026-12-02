@php
    $kuning = (int) ($pemain->kartu_kuning ?? 0);
    $merah = (int) ($pemain->kartu_merah ?? 0);

    if ($kuning === 0 && $pemain->Sanksi === 'kartu_kuning') {
        $kuning = 1;
    }
    if ($merah === 0 && $pemain->Sanksi === 'kartu_merah') {
        $merah = 1;
    }
@endphp

@if ($kuning > 0 || $merah > 0)
    <div class="d-inline-flex flex-wrap align-items-center gap-1">
        @if ($kuning > 0)
            <span class="badge badge-sanksi-kuning" title="{{ $kuning }} Kartu Kuning">
                @if ($kuning <= 3)
                    {{ str_repeat('🟨', $kuning) }}
                @else
                    🟨 &times;{{ $kuning }}
                @endif
            </span>
        @endif

        @if ($merah > 0)
            <span class="badge badge-sanksi-merah" title="{{ $merah }} Kartu Merah">
                @if ($merah === 1)
                    🟥
                @else
                    🟥 &times;{{ $merah }}
                @endif
            </span>
        @endif
    </div>
@else
    <span class="text-muted small">-</span>
@endif