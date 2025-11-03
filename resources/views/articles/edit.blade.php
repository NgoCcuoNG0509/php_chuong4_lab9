@extends('layouts.app')
@section('title','Sửa bài viết')
@section('content')
<h2>Sửa bài viết #{{ $article['id'] }}</h2>
<form action="{{ route('articles.update',$article['id']) }}" method="post" enctype="multipart/form-data">
    @csrf
    @method('PUT')
    <!-- <x-input name="title" label="Tiêu đề" :value="$article['title']" />
    <label style="display:block;margin:8px 0 4px">Nội dung</label>
    <textarea name="body" rows="6" style="width:100%;padding:8px;border:1px solid #e5e7eb;border-radius:6px">{{ old('body',$article['body'])}}</textarea>
    @error('body')
    <div style="color:#991B1B;margin-top:4px">{{ $message }}</div>
    @enderror -->

    <label>Tiêu đề</label>
    <input type="text" name="title" value="{{ old('title') }}">
    @error('title') <div style="color:#b91c1c">{{ $message }}</div> @enderror
    <label>Nội dung</label>
    <textarea name="body" rows="6">{{ old('body') }}</textarea>
    @error('body') <div style="color:#b91c1c">{{ $message }}</div> @enderror
    <label>Ảnh minh hoạ (tuỳ chọn)</label>
    <input type="file" name="image" accept=".jpg,.jpeg,.png">
    @error('image') <div style="color:#b91c1c">{{ $message }}</div> @enderror

    <x-button type="submit" variant="primary" style="margin-top:10px">Cập nhật</x-button>
</form>
@push('styles')
<style>
    textarea[name=body] {
        background: #FEF9C3;
    }
</style>
@endpush
</form>
@endsection