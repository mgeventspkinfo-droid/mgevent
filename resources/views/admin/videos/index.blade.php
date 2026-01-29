@extends('layouts.admin')

@section('title', 'Videos')

@section('content')
    <div style="margin-bottom: 1.5rem; text-align: right;">
        <a href="{{ route('admin.videos.create') }}" class="btn btn-primary">
            <i class="fas fa-plus"></i> Add New Video
        </a>
    </div>

    @if(session('success'))
        <div class="alert alert-success">
            {{ session('success') }}
        </div>
    @endif

    <div class="admin-card-container">
        <table>
            <thead>
                <tr>
                    <th style="width: 100px;">Thumbnail</th>
                    <th>Title</th>
                    <th>Video URL</th>
                    <th style="text-align: center;">Featured</th>
                    <th style="text-align: right;">Actions</th>
                </tr>
            </thead>
            <tbody>
                @foreach($videos as $video)
                    <tr>
                        <td>
                            @if($video->thumbnail)
                                <img src="{{ asset('storage/' . $video->thumbnail) }}" alt="" style="width: 80px; height: 45px; object-fit: cover; border-radius: var(--radius);">
                            @else
                                <div style="width: 80px; height: 45px; background: #e5e7eb; border-radius: var(--radius); display: flex; align-items: center; justify-content: center; color: #6b7280;">
                                    <i class="fas fa-play"></i>
                                </div>
                            @endif
                        </td>
                        <td style="font-weight: 600;">{{ $video->title }}</td>
                        <td style="color: #6b7280; font-size: 0.9rem;">
                            <a href="{{ $video->video_url }}" target="_blank" style="color: var(--accent); text-decoration: underline;">
                                Watch Video
                            </a>
                        </td>
                        <td style="text-align: center;">
                            @if($video->is_featured)
                                <i class="fas fa-check-circle" style="color: #10b981;"></i>
                            @else
                                <span style="color: #9ca3af;">-</span>
                            @endif
                        </td>
                        <td style="text-align: right;">
                            <a href="{{ route('admin.videos.edit', $video) }}" class="btn btn-outline" style="padding: 0.25rem 0.5rem; font-size: 0.85rem; color: var(--accent); border-color: var(--accent) !important;">
                                <i class="fas fa-edit"></i>
                            </a>
                            <form action="{{ route('admin.videos.destroy', $video) }}" method="POST" style="display: inline-block; margin-left: 0.5rem;" onsubmit="return confirm('Are you sure?');">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="btn btn-outline" style="padding: 0.25rem 0.5rem; font-size: 0.85rem; color: #ef4444; border-color: #ef4444 !important;">
                                    <i class="fas fa-trash"></i>
                                </button>
                            </form>
                        </td>
                    </tr>
                @endforeach
            </tbody>
        </table>
    </div>
@endsection
