@extends('layouts.admin')

@section('title', 'Add New Project')

@section('content')
    <div
        style="max-width: 800px; margin: 0 auto; background: white; padding: 2rem; border-radius: var(--radius); box-shadow: var(--shadow);">
        <form action="{{ route('admin.projects.store') }}" method="POST" enctype="multipart/form-data">
            @csrf

            <div style="margin-bottom: 1.5rem;">
                <label>Title</label>
                <input type="text" name="title" required>
            </div>

            <div style="margin-bottom: 1.5rem;">
                <label>Category</label>
                <input type="text" name="category" placeholder="e.g., Wedding, Corporate" required>
            </div>

            <div style="margin-bottom: 1.5rem;">
                <label>Project Image</label>
                <input type="file" name="image" accept="image/*" required>
            </div>

            <div style="margin-bottom: 1.5rem;">
                <label>Description</label>
                <textarea name="description" rows="5"></textarea>
            </div>

            <div style="margin-bottom: 1.5rem;">
                <label>Event Date (Optional)</label>
                <input type="date" name="event_date">
            </div>

            <div style="text-align: right; margin-top: 2rem;">
                <a href="{{ route('admin.projects.index') }}" class="btn btn-outline"
                    style="margin-right: 0.5rem;">Cancel</a>
                <button type="submit" class="btn btn-primary">Create Project</button>
            </div>
        </form>
    </div>
@endsection