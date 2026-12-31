@props(['batch', 'showQuota' => false])

<p {{ $attributes->merge(['class' => 'status-badge '.($batch['is_open'] ? 'is-open' : 'is-closed')]) }}>
    <span class="status-dot" aria-hidden="true"></span>
    <span>Komisi {{ $batch['is_open'] ? 'BUKA' : 'TUTUP' }}</span>
    @if ($showQuota)
        <span class="status-quota">{{ $batch['name'] }}: {{ max(0, $batch['quota'] - $batch['used']) }} dari {{ $batch['quota'] }} slot tersisa</span>
    @endif
</p>
