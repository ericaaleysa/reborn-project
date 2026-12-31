@props(['title', 'lead' => null, 'sample' => false])

<div class="section-heading">
    <h2>{{ $title }}</h2>
    @if ($lead)
        <p class="lead">{{ $lead }}</p>
    @endif
    @if ($sample)
        <p class="sample-note">Data contoh sampai bagian ini terhubung ke admin.</p>
    @endif
</div>
