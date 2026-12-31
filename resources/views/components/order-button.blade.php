@props(['open' => true, 'label' => 'Pesan sekarang'])

@php
    // Form order belum ada: sementara tombol menuju bagian Komisi.
    // Begitu rute bernama "order.create" dibuat, tombol otomatis menuju form order.
    $url = \Illuminate\Support\Facades\Route::has('order.create') ? route('order.create') : route('home').'#komisi';
@endphp

@if ($open)
    <a href="{{ $url }}" {{ $attributes->merge(['class' => 'btn btn-primary']) }}>{{ $label }}</a>
@else
    <span {{ $attributes->merge(['class' => 'btn btn-primary is-disabled']) }} aria-disabled="true">Batch tutup</span>
@endif
