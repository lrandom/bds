@extends('layouts.admin')

@section('title', isset($categoryId) ? 'Sửa danh mục' : 'Thêm danh mục')

@section('content')
<div class="mb-5">
    <a href="{{ route('admin.categories.index') }}"
       class="text-sm text-gray-500 hover:text-gray-700 flex items-center gap-1">
        ← Quay lại danh sách
    </a>
</div>
<livewire:admin.categories.category-form :categoryId="$categoryId ?? null" />
@endsection
