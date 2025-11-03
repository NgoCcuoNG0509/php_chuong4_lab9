@extends('layouts.app')
@section('title','Tạo bài viết')
@section('content')
<h2>Tạo bài viết</h2>
<x-alert type="warning" title="Lưu ý">Dữ liệu hiện chỉ mô phỏng (chưa lưu DB).</x-alert>
<!-- <form action="{{ route('articles.store') }}" method="post">
    @csrf
    <x-input name="title" label="Tiêu đề" />
    <label style="display:block;margin:8px 0 4px">Nội dung</label>
    <textarea name="body" rows="6" style="width:100%;padding:8px;border:1px solid #e5e7eb;border-radius:6px">{{ old('body') }}</textarea>
    @error('body')
    <div style="color:#991B1B;margin-top:4px">{{ $message }}</div>
    @enderror
    <x-button type="submit" variant="primary" style="margin-top:10px">Lưu</x-button>
</form> -->

<form action="{{ route('articles.store') }}" method="post" enctype="multipart/form-data">
    @csrf

    <label>Tiêu đề</label>
    <input type="text" name="title" value="{{ old('title') }}">
    @error('title')
    <div style="color:#b91c1c">{{ $message }}</div>
    @enderror
    <br>
    <label style="display: block; margin-top: 10px;">Nội dung</label>
    <textarea name="body" rows="6">{{ old('body') }}</textarea>
    @error('body')
    <div style="color:#b91c1c">{{ $message }}</div>
    @enderror
    <br>
    <label style="display: block; margin-top: 10px;">Ảnh minh hoạ (tuỳ chọn)</label>
    <input type="file" name="image" accept=".jpg,.jpeg,.png">
    @error('image')
    <div style="color:#b91c1c">{{ $message }}</div>
    @enderror

    <button type="submit">Lưu</button>
</form>
@push('styles')
<style>
    textarea[name=body] {
        background: #F0F9FF;
    }
</style>
@endpush
</form>
@endsection