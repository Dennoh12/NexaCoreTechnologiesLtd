{{-- NexaCore oval logo mark. Decorative: the company name always sits beside it. Height via class, e.g. h-9 / h-10. --}}
@props(['class' => 'h-9'])
<img src="{{ asset('images/logo-mark.png') }}" alt="" width="116" height="96" {{ $attributes->merge(['class' => $class . ' w-auto flex-shrink-0']) }}>
