@props(['number', 'title'])

<li class="step">
    <span class="step-no" aria-hidden="true">{{ $number }}</span>
    <h3>{{ $title }}</h3>
    <p>{{ $slot }}</p>
</li>
