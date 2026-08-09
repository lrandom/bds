@extends('layouts.admin')

@section('title', isset($productId) ? 'Sửa sản phẩm' : 'Thêm sản phẩm')

@section('content')
<div class="mb-4">
    <a href="{{ route('admin.products.index') }}" class="text-sm text-gray-500 hover:text-blue-600 flex items-center gap-1">
        ← Quay lại danh sách
    </a>
</div>
<livewire:admin.products.product-form :productId="$productId ?? null" />
@endsection
