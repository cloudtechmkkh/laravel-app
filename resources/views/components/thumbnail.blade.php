@props([
    'filename' => null,
    'type' => 'shops',
])

@php
    $path = $type === 'products' ? 'storage/products/' : 'storage/shops/';
    $trimmedFilename = trim((string) $filename);
    $src = $trimmedFilename === ''
        ? asset('images/no_image.jpg')
        : asset($path . $trimmedFilename);
@endphp

<div>
    <img src="{{ $src }}" alt="thumbnail" onerror="this.onerror=null;this.src='{{ asset('images/no_image.jpg') }}';">
</div>
