@props([
	'width' => 90,
	'employer'
])

@php
	if (filter_var($employer->logo, FILTER_VALIDATE_URL)) {
		$imagePath = $employer->logo;
	} else {
		$imagePath = asset('/storage/'.$employer->logo);
	}
@endphp

<img src="{{ $imagePath }}" alt="" class="rounded-xl object-fill" width="{{ $width }}">