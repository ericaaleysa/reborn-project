@props(['banners' => []])

@if (count($banners) > 0)
    <section class="banner" data-slider aria-roledescription="carousel" aria-label="Pengumuman">
        <div class="banner-track" data-slider-track tabindex="0">
            @foreach ($banners as $index => $banner)
                <article class="slide slide-{{ $banner['type'] }}" role="group" aria-roledescription="slide"
                         aria-label="{{ $index + 1 }} dari {{ count($banners) }}">
                    <div class="wrap slide-inner">
                        <span class="slide-tag">{{ $banner['type'] === 'kontak' ? 'Kontak' : 'Info' }}</span>
                        <p class="slide-body">
                            <strong>{{ $banner['title'] }}</strong>
                            <span>{{ $banner['text'] }}</span>
                        </p>
                        @if (! empty($banner['links']))
                            <div class="slide-links">
                                @foreach ($banner['links'] as $link)
                                    <a class="btn btn-small btn-outline" href="{{ $link['url'] }}" target="_blank" rel="noopener">{{ $link['label'] }}</a>
                                @endforeach
                            </div>
                        @endif
                    </div>
                </article>
            @endforeach
        </div>

        @if (count($banners) > 1)
            <button type="button" class="slider-btn slider-prev" data-slider-prev aria-label="Banner sebelumnya">
                <svg viewBox="0 0 24 24" width="20" height="20" aria-hidden="true"><path d="M15 5l-7 7 7 7" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round"/></svg>
            </button>
            <button type="button" class="slider-btn slider-next" data-slider-next aria-label="Banner berikutnya">
                <svg viewBox="0 0 24 24" width="20" height="20" aria-hidden="true"><path d="M9 5l7 7-7 7" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round"/></svg>
            </button>
            <div class="slider-dots">
                @foreach ($banners as $index => $banner)
                    <button type="button" class="dot-btn" data-slider-dot="{{ $index }}"
                            aria-label="Ke banner {{ $index + 1 }}" @if ($index === 0) aria-current="true" @endif></button>
                @endforeach
            </div>
        @endif
    </section>
@endif
