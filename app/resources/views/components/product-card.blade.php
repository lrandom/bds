@props(['product'])
<div class="product-card group">
    <a href="{{ route('product.detail', $product->slug) }}" class="card-img block relative aspect-video overflow-hidden">
        <img src="{{ $product->cover_image }}"
             alt="{{ $product->title }}"
             class="w-full h-full object-cover"
             loading="lazy">
        @if($product->is_hot)
            <span class="badge-hot absolute top-3 left-3 z-10">HOT</span>
        @endif
        @if($product->category)
            <span class="absolute top-3 right-3 z-10 bg-[#1a2b4a]/90 text-white text-[10px] uppercase tracking-wider font-semibold px-2 py-1">
                {{ $product->category->name }}
            </span>
        @endif
    </a>
    <div class="p-4">
        <h3 class="font-semibold text-[#1a2b4a] line-clamp-2 mb-2 text-[0.9rem] leading-snug">
            <a href="{{ route('product.detail', $product->slug) }}"
               class="hover:text-[#c9a84c] transition-colors duration-200">
                {{ $product->title }}
            </a>
        </h3>
        <p class="text-[#c9a84c] font-bold text-lg mb-3">{{ $product->formatted_price }}</p>
        <div class="flex items-center gap-4 text-xs text-gray-400 border-t border-gray-100 pt-3">
            @if($product->area)
                <span class="flex items-center gap-1">
                    <svg width="13" height="13" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24">
                        <path d="M3 3h7v7H3zM14 3h7v7h-7zM14 14h7v7h-7zM3 14h7v7H3z"/>
                    </svg>
                    {{ $product->area }} m²
                </span>
            @endif
            @if($product->bedrooms)
                <span class="flex items-center gap-1">
                    <svg width="13" height="13" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24">
                        <path d="M3 12v6m18-6v6M3 12h18M3 12V6a2 2 0 012-2h4m10 8V6a2 2 0 00-2-2h-4m-4 0V4m0 0a2 2 0 00-4 0"/>
                    </svg>
                    {{ $product->bedrooms }} PN
                </span>
            @endif
            @if($product->province)
                <span class="flex items-center gap-1 ml-auto text-gray-400">
                    <svg width="11" height="13" fill="currentColor" viewBox="0 0 24 24">
                        <path d="M12 2C8.13 2 5 5.13 5 9c0 5.25 7 13 7 13s7-7.75 7-13c0-3.87-3.13-7-7-7zm0 9.5c-1.38 0-2.5-1.12-2.5-2.5s1.12-2.5 2.5-2.5 2.5 1.12 2.5 2.5-1.12 2.5-2.5 2.5z"/>
                    </svg>
                    {{ $product->province->name }}
                </span>
            @endif
        </div>
    </div>
</div>
