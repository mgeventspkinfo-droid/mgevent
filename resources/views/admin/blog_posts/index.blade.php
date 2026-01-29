@extends('layouts.admin')

@section('title', 'All Blog Posts')

@section('content')
    <div style="margin-bottom: 1.5rem; text-align: right;">
        <a href="{{ route('admin.blog_posts.create') }}" class="btn btn-primary">
            <i class="fas fa-plus"></i> Add New Post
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
                    <th>Title</th>
                    <th>Category</th>
                    <th>Status</th>
                    <th style="text-align: right;">Actions</th>
                </tr>
            </thead>
            <tbody>
                @foreach($posts as $post)
                    <tr>
                        <td>
                            <div style="font-weight: 600;">{{ $post->title }}</div>
                            <div style="font-size: 0.85rem; color: #6b7280;">
                                {{ $post->created_at->format('M d, Y') }}
                                @if($post->is_featured)
                                    <span style="background: #fbbf24; color: black; padding: 2px 6px; border-radius: 4px; font-size: 0.7rem; margin-left: 5px;">Featured</span>
                                @endif
                            </div>
                        </td>
                        <td>
                            {{ $post->category->name ?? 'Uncategorized' }}
                        </td>
                        <td>
                            @if($post->published_at && $post->published_at <= now())
                                <span style="color: #03543f; background: #def7ec; padding: 4px 8px; border-radius: 4px; font-size: 0.85rem;">Published</span>
                            @else
                                <span style="color: #92400e; background: #fef3c7; padding: 4px 8px; border-radius: 4px; font-size: 0.85rem;">Draft</span>
                            @endif
                        </td>
                        <td style="text-align: right;">
                            <a href="{{ route('admin.blog_posts.edit', $post) }}" class="btn btn-outline"
                                style="padding: 0.25rem 0.5rem; font-size: 0.85rem; color: var(--accent); border-color: var(--accent) !important;">
                                <i class="fas fa-edit"></i>
                            </a>
                            <form action="{{ route('admin.blog_posts.destroy', $post) }}" method="POST"
                                style="display: inline-block; margin-left: 0.5rem;" onsubmit="return confirm('Are you sure?');">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="btn btn-outline"
                                    style="padding: 0.25rem 0.5rem; font-size: 0.85rem; color: #ef4444; border-color: #ef4444 !important;">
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
