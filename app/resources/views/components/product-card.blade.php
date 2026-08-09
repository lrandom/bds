@props(['product'])
<div class="bg-white rounded-xl shadow hover:shadow-md transition overflow-hidden group">
    <a href="{{ route('product.detail', $product->slug) }}" class="block relative overflow-hidden">
        <img src="{{ $product->cover_image }}" alt="{{ $product->title }}"
             class="w-full h-48 object-cover group-hover:scale-105 transition duration-300" loading="lazy">
        @if($product->is_hot)
            <span class="absolute top-2 left-2 bg-red-500 text-white text-xs px-2 py-1 rounded font-semibold">HOT</span>
        @endif
    </a>
    <div class="p-4">
        <h3 class="font-semibold text-gray-800 line-clamp-2 mb-2">
            <a href="{{ route('product.detail', $product->slug) }}" class="hover:text-blue-600">{{ $product->title }}</a>
        </h3>
        <p class="text-blue-600 font-bold mb-1">{{ $product->formatted_price }}</p>
        <div class="text-sm text-gray-500 flex gap-3">
            @if($product->area) <span>{{ $product->area }} m²</span> @endif
            @if($product->bedrooms) <span>{{ $product->bedrooms }} PN</span> @endif
        </div>
        @if($product->province)
            <p class="text-xs text-gray-400 mt-1">📍 {{ $product->province->name }}</p>
        @endif
    </div>
</div>
