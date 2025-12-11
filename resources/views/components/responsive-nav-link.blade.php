@props(['active' => false])

@php
  $classes = $active ? 'responsive-nav-link responsive-nav-link-active' : 'responsive-nav-link';
@endphp

<a {{ $attributes->merge(['class' => $classes]) }}>
  @isset($icon)
    <span class="nav-link-icon">
      {{ $icon }}
    </span>
  @endisset
  <span class="nav-link-label">{{ $slot }}</span>
</a>
