@props([
    'banner' => null,
    'image' => null,
    'title' => null,
    'subtitle' => null,
    'link' => '#',
    'height' => 'h-48 md:h-64',
])

@php
    $imgSrc = $image;
    if ($banner) {
        $imgSrc = $banner->image ? (str_starts_with($banner->image, 'http') ? $banner->image : asset('storage/' . $banner->image)) : null;
        $title = $title ?? $banner->title;
        $subtitle = $subtitle ?? $banner->subtitle;
        $link = $banner->link ?? $link;
    }
@endphp

<a href="{{ $link }}" class="block relative rounded-2xl overflow-hidden {{ $height }} bg-gradient-to-l from-brand-600 to-brand-400 group">
    @if($imgSrc)
        <img src="{{ $imgSrc }}" alt="{{ $title }}" class="w-full h-full object-cover group-hover:scale-105 transition duration-500" loading="lazy">
    @endif
    @if($title || $subtitle)
        <div class="absolute inset-0 bg-gradient-to-l from-black/40 to-transparent flex flex-col justify-center p-6 md:p-10">
            @if($title)
                <h3 class="text-white font-bold text-xl md:text-3xl font-display">{{ $title }}</h3>
            @endif
            @if($subtitle)
                <p class="text-white/90 text-sm md:text-base mt-2">{{ $subtitle }}</p>
            @endif
        </div>
    @endif
</a>
