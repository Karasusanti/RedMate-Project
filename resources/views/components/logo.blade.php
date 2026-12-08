@props(['class' => 'h-8 w-auto'])

<img
    src="{{ asset('images/redmate-logo-horizontal.svg') }}"
    alt="RedMate"
    {{ $attributes->merge(['class' => $class]) }}
>
