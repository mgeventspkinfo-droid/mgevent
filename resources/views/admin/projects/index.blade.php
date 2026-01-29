@extends('layouts.admin')

@section('title', 'Gallery & Projects')

@section('content')
    <div style="margin-bottom: 1.5rem; text-align: right;">
        <a href="{{ route('admin.projects.create') }}" class="btn btn-primary">
            <i class="fas fa-plus"></i> Add New Project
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
                    <th style="width: 100px;">Image</th>
                    <th>Title</th>
                    <th>Category</th>
                    <th>Date</th>
                    <th style="text-align: right;">Actions</th>
                </tr>
            </thead>
            <tbody>
                @foreach($projects as $project)
                    <tr>
                        <td>
                            @if($project->image)
                                <img src="{{ asset('storage/' . $project->image) }}" alt=""
                                    style="width: 60px; height: 60px; object-fit: cover; border-radius: var(--radius);">
                            @else
                                <div style="width: 60px; height: 60px; background: #e5e7eb; border-radius: var(--radius);"></div>
                            @endif
                        </td>
                        <td style="font-weight: 600;">{{ $project->title }}</td>
                        <td>
                            <span
                                style="background: #f3f4f6; padding: 4px 8px; border-radius: 4px; font-size: 0.85rem;">{{ $project->category }}</span>
                        </td>
                        <td style="color: #6b7280; font-size: 0.9rem;">
                            {{ $project->event_date ? $project->event_date->format('M d, Y') : '-' }}
                        </td>
                        <td style="text-align: right;">
                            <a href="{{ route('admin.projects.edit', $project) }}" class="btn btn-outline"
                                style="padding: 0.25rem 0.5rem; font-size: 0.85rem; color: var(--accent); border-color: var(--accent) !important;">
                                <i class="fas fa-edit"></i>
                            </a>
                            <form action="{{ route('admin.projects.destroy', $project) }}" method="POST"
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