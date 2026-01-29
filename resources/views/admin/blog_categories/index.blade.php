@extends('layouts.admin')

@section('title', 'Blog Categories')

@section('content')
    <div style="margin-bottom: 1.5rem; text-align: right;">
        <a href="{{ route('admin.blog_categories.create') }}" class="btn btn-primary">
            <i class="fas fa-plus"></i> Add New Category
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
                    <th>Name</th>
                    <th>Posts Count</th>
                    <th style="text-align: right;">Actions</th>
                </tr>
            </thead>
            <tbody>
                @foreach($categories as $category)
                    <tr>
                        <td>
                            <div style="font-weight: 600;">{{ $category->name }}</div>
                            <div style="font-size: 0.85rem; color: var(--text-secondary);">/{{ $category->slug }}</div>
                        </td>
                        <td>
                            {{ $category->posts_count }}
                        </td>
                        <td style="text-align: right;">
                            <a href="{{ route('admin.blog_categories.edit', $category) }}" class="btn btn-outline"
                                style="padding: 0.25rem 0.5rem; font-size: 0.85rem; color: var(--accent); border-color: var(--accent) !important;">
                                <i class="fas fa-edit"></i>
                            </a>
                            <form action="{{ route('admin.blog_categories.destroy', $category) }}" method="POST"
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