@extends('layouts.admin')

@section('title', isset($bannerId) ? 'Sửa banner' : 'Thêm banner')

@section('content')
<div class="mb-5">
    <a href="{{ route('admin.banners.index') }}"
       class="text-sm text-gray-500 hover:text-gray-700 flex items-center gap-1">
        ← Quay lại danh sách
    </a>
</div>
<livewire:admin.banners.banner-form :bannerId="$bannerId ?? null" />
@endsection
