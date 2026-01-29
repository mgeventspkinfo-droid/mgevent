@extends('layouts.admin')

@section('title', 'Add New Video')

@section('content')
    <div
        style="max-width: 800px; margin: 0 auto; background: white; padding: 2rem; border-radius: var(--radius); box-shadow: var(--shadow);">
        <form action="{{ route('admin.videos.store') }}" method="POST" enctype="multipart/form-data">
            @csrf

            <div style="margin-bottom: 1.5rem;">
                <label>Title</label>
                <input type="text" name="title" required>
            </div>

            <div style="margin-bottom: 1.5rem;">
                <label>Video URL (YouTube/Vimeo)</label>
                <input type="url" name="video_url" placeholder="https://www.youtube.com/watch?v=..." required>
            </div>

            <div style="margin-bottom: 1.5rem;">
                <label>Thumbnail Image (Optional)</label>
                <input type="file" name="thumbnail" accept="image/*">
            </div>

            <div style="margin-bottom: 1.5rem;">
                <label>Description (Optional)</label>
                <textarea name="description" rows="5"></textarea>
            </div>

            <div style="margin-bottom: 1.5rem;">
                <input type="checkbox" name="is_featured" id="is_featured" value="1" style="margin-right: 0.5rem;">
                <label for="is_featured" style="font-weight: 600; margin-bottom: 0;">Featured Video</label>
            </div>

            <div style="text-align: right; margin-top: 2rem;">
                <a href="{{ route('admin.videos.index') }}" class="btn btn-outline" style="margin-right: 0.5rem;">Cancel</a>
                <button type="submit" class="btn btn-primary">Create Video</button>
            </div>
        </form>
    </div>
@endsection