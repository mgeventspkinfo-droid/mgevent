@extends('layouts.admin')

@section('title', 'Edit Project')

@section('content')
    <div
        style="max-width: 800px; margin: 0 auto; background: white; padding: 2rem; border-radius: var(--radius); box-shadow: var(--shadow);">
        <form action="{{ route('admin.projects.update', $project) }}" method="POST" enctype="multipart/form-data">
            @csrf
            @method('PUT')

            <div style="margin-bottom: 1.5rem;">
                <label>Title</label>
                <input type="text" name="title" value="{{ $project->title }}" required>
            </div>

            <div style="margin-bottom: 1.5rem;">
                <label>Category</label>
                <input type="text" name="category" value="{{ $project->category }}" placeholder="e.g., Wedding, Corporate"
                    required>
            </div>

            <div style="margin-bottom: 1.5rem;">
                <label>Project Image</label>
                @if($project->image)
                    <div style="margin-bottom: 1rem;">
                        <img src="{{ Storage::url($project->image) }}" alt="Current Image"
                            style="height: 100px; border-radius: var(--radius);">
                    </div>
                @endif
                <input type="file" name="image" accept="image/*">
            </div>

            <div style="margin-bottom: 1.5rem;">
                <label>Description</label>
                <textarea name="description" rows="5">{{ $project->description }}</textarea>
            </div>

            <div style="margin-bottom: 1.5rem;">
                <label>Event Date (Optional)</label>
                <input type="date" name="event_date"
                    value="{{ $project->event_date ? $project->event_date->format('Y-m-d') : '' }}">
            </div>

            <div style="text-align: right; margin-top: 2rem;">
                <a href="{{ route('admin.projects.index') }}" class="btn btn-outline"
                    style="margin-right: 0.5rem;">Cancel</a>
                <button type="submit" class="btn btn-primary">Update Project</button>
            </div>
        </form>
    </div>
@endsection