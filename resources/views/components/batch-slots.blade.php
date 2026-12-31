@props(['batch', 'slots'])

@php
    $left = max(0, $batch['quota'] - $batch['used']);
@endphp

<dl class="facts">
    <div><dt>Kuota</dt><dd>{{ $batch['quota'] }}</dd></div>
    <div><dt>Slot tersisa</dt><dd>{{ $left }}</dd></div>
    <div><dt>Buka</dt><dd>{{ $batch['opens_at']->translatedFormat('j F Y') }}</dd></div>
    <div><dt>Tutup</dt><dd>{{ $batch['closes_at']->translatedFormat('j F Y') }}</dd></div>
</dl>

<ol class="slots" aria-label="Slot {{ $batch['name'] }}">
    @foreach ($slots as $slot)
        <li class="slot slot-{{ $slot['state'] }}">
            <span class="slot-no">{{ $slot['number'] }}</span>
            <span class="slot-name">{{ $slot['label'] }}</span>

            @if ($slot['state'] === 'mine')
                <span class="slot-meta">{{ $slot['progress'] }}</span>
                <span class="slot-pay {{ $slot['paid'] ? 'is-paid' : 'is-unpaid' }}">
                    {{ $slot['paid'] ? 'Sudah dibayar' : 'Belum dibayar' }}
                </span>
            @endif
        </li>
    @endforeach
</ol>

<p class="slots-note">Slot terpakai sejak pesanan dikirim, termasuk yang belum dibayar. Progres pesananmu hanya terlihat olehmu sendiri.</p>
