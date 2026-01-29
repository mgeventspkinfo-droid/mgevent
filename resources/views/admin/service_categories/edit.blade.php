@extends('layouts.admin')

@section('title', 'Edit Service Category')

@section('content')
    <div
        style="max-width: 800px; margin: 0 auto; background: white; padding: 2rem; border-radius: var(--radius); box-shadow: var(--shadow);">
        <form action="{{ route('admin.service_categories.update', $serviceCategory) }}" method="POST"
            enctype="multipart/form-data">
            @csrf
            @method('PUT')

            <div style="margin-bottom: 1.5rem;">
                <label>Title</label>
                <input type="text" name="title" value="{{ $serviceCategory->title }}" required>
            </div>

            <div style="margin-bottom: 1.5rem;">
                <label>Category Image (Optional)</label>
                @if($serviceCategory->image)
                    <div style="margin-bottom: 1rem;">
                        <img src="{{ Storage::url($serviceCategory->image) }}" alt="Current Image"
                            style="height: 100px; border-radius: var(--radius);">
                    </div>
                @endif
                <input type="file" name="image" accept="image/*">
            </div>

            <div style="margin-bottom: 1.5rem;">
                <label>Description (Optional)</label>
                <textarea name="description" rows="5">{{ $serviceCategory->description }}</textarea>
            </div>

            <div style="text-align: right; margin-top: 2rem;">
                <a href="{{ route('admin.service_categories.index') }}" class="btn btn-outline"
                    style="margin-right: 0.5rem;">Cancel</a>
                <button type="submit" class="btn btn-primary">Update Category</button>
            </div>
        </form>
    </div>
@endsection