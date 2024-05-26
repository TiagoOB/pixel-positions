@props([
	'tag',
	'size' => 'base'
])

@php
	$classes = 'bg-white/10 hover:bg-white/25 font-bold transition-colors duration-150';

	if ($size === 'base') {
		$classes .= ' px-5 py-2 text-sm rounded-2xl';
	}

	if ($size === 'small') {
		$classes .= ' px-3 py-1 text-2xs rounded-xl';
	}
@endphp

<a href="/tags/{{ strtolower($tag->name) }}" class="{{ $classes }}">{{ $slot }}</a>