@extends('layouts.admin')

@section('title', 'Edit Video')

@section('content')
    <div
        style="max-width: 800px; margin: 0 auto; background: white; padding: 2rem; border-radius: var(--radius); box-shadow: var(--shadow);">
        <form action="{{ route('admin.videos.update', $video) }}" method="POST" enctype="multipart/form-data">
            @csrf
            @method('PUT')

            <div style="margin-bottom: 1.5rem;">
                <label>Title</label>
                <input type="text" name="title" value="{{ $video->title }}" required>
            </div>

            <div style="margin-bottom: 1.5rem;">
                <label>Video URL (YouTube/Vimeo)</label>
                <input type="url" name="video_url" value="{{ $video->video_url }}"
                    placeholder="https://www.youtube.com/watch?v=..." required>
            </div>

            <div style="margin-bottom: 1.5rem;">
                <label>Thumbnail Image (Optional)</label>
                @if($video->thumbnail)
                    <div style="margin-bottom: 1rem;">
                        <img src="{{ Storage::url($video->thumbnail) }}" alt="Current Thumbnail"
                            style="height: 100px; border-radius: var(--radius);">
                    </div>
                @endif
                <input type="file" name="thumbnail" accept="image/*">
            </div>

            <div style="margin-bottom: 1.5rem;">
                <label>Description (Optional)</label>
                <textarea name="description" rows="5">{{ $video->description }}</textarea>
            </div>

            <div style="margin-bottom: 1.5rem;">
                <input type="checkbox" name="is_featured" id="is_featured" value="1" {{ $video->is_featured ? 'checked' : '' }} style="margin-right: 0.5rem;">
                <label for="is_featured" style="font-weight: 600; margin-bottom: 0;">Featured Video</label>
            </div>

            <div style="text-align: right; margin-top: 2rem;">
                <a href="{{ route('admin.videos.index') }}" class="btn btn-outline" style="margin-right: 0.5rem;">Cancel</a>
                <button type="submit" class="btn btn-primary">Update Video</button>
            </div>
        </form>
    </div>
@endsection