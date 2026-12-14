@props([
    'title',
    'subtitle' => null,
    'link' => null,
    'linkText' => 'مشاهده همه',
])

<div class="flex items-center justify-between mb-4">
    <div>
        <h2 class="text-lg md:text-xl font-bold font-display text-gray-800 flex items-center gap-2">
            <span class="w-1 h-6 bg-brand-600 rounded-full"></span>
            {{ $title }}
        </h2>
        @if($subtitle)
            <p class="text-sm text-gray-500 mt-1">{{ $subtitle }}</p>
        @endif
    </div>
    @if($link)
        <a href="{{ $link }}" class="text-sm text-brand-600 hover:text-brand-700 flex items-center gap-1 transition">
            {{ $linkText }}
            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 19l-7-7 7-7"/></svg>
        </a>
    @endif
</div>
