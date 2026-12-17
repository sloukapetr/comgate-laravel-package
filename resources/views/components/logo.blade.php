@props([
    'name',
    'tone' => 'light',
    'height' => 24,
])

{!! \Sloukapetr\ComgateLaravelPackage\Support\Logo::svg($name, $tone, (int) $height) !!}
