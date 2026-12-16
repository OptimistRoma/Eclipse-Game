@props(['name', 'size' => 20])
<svg width="{{ $size }}" height="{{ $size }}" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true" {{ $attributes }}>
@switch($name)
    @case('search')<circle cx="11" cy="11" r="7"/><path d="m20 20-4-4"/>@break
    @case('user')<circle cx="12" cy="8" r="4"/><path d="M4 21c1-5 4-7 8-7s7 2 8 7"/>@break
    @case('arrow')<path d="M5 12h14M13 6l6 6-6 6"/>@break
    @case('arrow-up-right')<path d="M7 17 17 7M7 7h10v10"/>@break
    @case('star')<path d="m12 3 2.7 5.6 6.3.9-4.5 4.4 1.1 6.1-5.6-3-5.6 3 1.1-6.1L3 9.5l6.3-.9L12 3Z"/>@break
    @case('eye')<path d="M2 12s3.5-6 10-6 10 6 10 6-3.5 6-10 6S2 12 2 12Z"/><circle cx="12" cy="12" r="2.5"/>@break
    @case('message')<path d="M20 15a3 3 0 0 1-3 3H9l-5 3v-6a3 3 0 0 1-1-2V7a3 3 0 0 1 3-3h11a3 3 0 0 1 3 3v8Z"/>@break
    @case('plus')<path d="M12 5v14M5 12h14"/>@break
    @case('edit')<path d="m4 20 4-.8L19 8.2a2.8 2.8 0 0 0-4-4L4 15.2 4 20Z"/><path d="m13.5 5.5 4 4"/>@break
    @case('trash')<path d="M4 7h16M9 7V4h6v3M6 7l1 14h10l1-14M10 11v6M14 11v6"/>@break
    @case('logout')<path d="M10 4H4v16h6M14 8l4 4-4 4M8 12h10"/>@break
    @case('check')<path d="m5 12 4 4L19 6"/>@break
    @case('alert')<path d="M12 3 2 21h20L12 3Z"/><path d="M12 9v5M12 18h.01"/>@break
    @case('chevron')<path d="m7 9 5 5 5-5"/>@break
    @case('close')<path d="m6 6 12 12M18 6 6 18"/>@break
    @case('menu')<path d="M4 7h16M4 12h16M4 17h16"/>@break
    @case('home')<path d="m3 11 9-8 9 8M5 10v11h14V10M9 21v-7h6v7"/>@break
    @case('file')<path d="M6 2h8l4 4v16H6V2Z"/><path d="M14 2v5h5M9 12h6M9 16h6"/>@break
    @case('users')<circle cx="9" cy="8" r="3"/><path d="M3 20c0-4 2-6 6-6s6 2 6 6M16 5a3 3 0 0 1 0 6M17 14c3 0 4 2 4 6"/>@break
    @case('grid')<rect x="3" y="3" width="7" height="7"/><rect x="14" y="3" width="7" height="7"/><rect x="3" y="14" width="7" height="7"/><rect x="14" y="14" width="7" height="7"/>@break
    @default<circle cx="12" cy="12" r="9"/>
@endswitch
</svg>
