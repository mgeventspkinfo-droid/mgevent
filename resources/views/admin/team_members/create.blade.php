@extends('layouts.admin')

@section('title', 'Add Team Member')

@section('content')
    <div
        style="max-width: 800px; margin: 0 auto; background: white; padding: 2rem; border-radius: var(--radius); box-shadow: var(--shadow);">
        <h1 style="margin-bottom: 2rem;">Add Team Member</h1>

        <form action="{{ route('admin.team_members.store') }}" method="POST" enctype="multipart/form-data">
            @csrf

            <div style="margin-bottom: 1.5rem;">
                <label>Name *</label>
                <input type="text" name="name" value="{{ old('name') }}" required>
            </div>

            <div style="margin-bottom: 1.5rem;">
                <label>Role/Position *</label>
                <input type="text" name="role" value="{{ old('role') }}" placeholder="e.g., Chief Event Officer" required>
            </div>

            <div style="margin-bottom: 1.5rem;">
                <label>Bio</label>
                <textarea name="bio" rows="4" placeholder="Short bio about the team member">{{ old('bio') }}</textarea>
            </div>

            <div style="margin-bottom: 1.5rem;">
                <label>Photo</label>
                <input type="file" name="image" accept="image/*">
                <small style="color: var(--gray-600);">Square image recommended (400x400px)</small>
            </div>

            <div style="margin-bottom: 1.5rem;">
                <label>LinkedIn URL</label>
                <input type="url" name="linkedin" value="{{ old('linkedin') }}"
                    placeholder="https://linkedin.com/in/username">
            </div>

            <div style="margin-bottom: 1.5rem;">
                <label>Twitter URL</label>
                <input type="url" name="twitter" value="{{ old('twitter') }}" placeholder="https://twitter.com/username">
            </div>

            <div style="margin-bottom: 1.5rem;">
                <label>Email</label>
                <input type="email" name="email" value="{{ old('email') }}" placeholder="email@example.com">
            </div>

            <div style="margin-bottom: 1.5rem;">
                <label>Display Order</label>
                <input type="number" name="order" value="{{ old('order', 0) }}">
                <small style="color: var(--gray-600);">Lower numbers appear first</small>
            </div>

            <div style="margin-bottom: 1.5rem;">
                <label style="display: flex; align-items: center; gap: 0.5rem; cursor: pointer;">
                    <input type="checkbox" name="is_active" value="1" {{ old('is_active', true) ? 'checked' : '' }}>
                    <span>Active (Show on website)</span>
                </label>
            </div>

            <div style="text-align: right; margin-top: 2rem; display:flex; gap: 1rem; justify-content: flex-end;">
                <a href="{{ route('admin.team_members.index') }}" class="btn btn-outline">Cancel</a>
                <button type="submit" class="btn btn-primary">Add Member</button>
            </div>
        </form>
    </div>
@endsection