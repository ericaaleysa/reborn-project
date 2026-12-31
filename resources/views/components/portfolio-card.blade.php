@props(['artwork'])

<figure class="art-card">
    @if (! empty($artwork['image']))
        <img src="{{ $artwork['image'] }}" alt="{{ $artwork['title'] }}" loading="lazy">
    @else
        <div class="art-placeholder" aria-hidden="true"></div>
    @endif
    <figcaption>{{ $artwork['title'] }}</figcaption>
</figure>
