@extends('layouts.admin')

@section('title', 'Edit Blog Category')

@section('content')
    <div
        style="max-width: 800px; margin: 0 auto; background: white; padding: 2rem; border-radius: var(--radius); box-shadow: var(--shadow);">
        <form action="{{ route('admin.blog_categories.update', $blogCategory) }}" method="POST">
            @csrf
            @method('PUT')

            <div style="margin-bottom: 1.5rem;">
                <label>Name</label>
                <input type="text" name="name" value="{{ $blogCategory->name }}" required>
            </div>

            <div style="margin-bottom: 1.5rem;">
                <label>Description (Optional)</label>
                <textarea name="description" rows="5">{{ $blogCategory->description }}</textarea>
            </div>

            <div style="text-align: right; margin-top: 2rem;">
                <a href="{{ route('admin.blog_categories.index') }}" class="btn btn-outline"
                    style="margin-right: 0.5rem;">Cancel</a>
                <button type="submit" class="btn btn-primary">Update Category</button>
            </div>
        </form>
    </div>
@endsection