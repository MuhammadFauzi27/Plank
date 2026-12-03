@props(['disabled' => false])

@php
    // Beri tanda merah otomatis kalau field ini punya pesan error validasi.
    $field = str_replace(['[', ']'], ['.', ''], (string) $attributes->get('name'));
    $hasError = $field !== '' && $errors->has($field);
@endphp

<input @disabled($disabled) @if ($hasError) aria-invalid="true" @endif {{ $attributes->merge(['class' => ($hasError ? 'border-red-400 focus:border-red-500 focus:ring-red-500' : 'border-gray-300 focus:border-orange-500 focus:ring-orange-500').' rounded-md shadow-sm']) }}>
