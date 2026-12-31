@props(['item'])

<article class="catalog-card">
    <h3>{{ $item['name'] }}</h3>
    <p class="price"><span>mulai dari</span> Rp {{ number_format($item['price'], 0, ',', '.') }}</p>
    <p class="desc">{{ $item['description'] }}</p>
    @if (! empty($item['tags']))
        <ul class="tags" aria-label="Pilihan ukuran">
            @foreach ($item['tags'] as $tag)
                <li>{{ $tag }}</li>
            @endforeach
        </ul>
    @endif
</article>
