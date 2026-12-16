@props(['status', 'label'])
<span {{ $attributes->class(['status', 'status--'.$status]) }}><span aria-hidden="true"></span>{{ $label }}</span>
