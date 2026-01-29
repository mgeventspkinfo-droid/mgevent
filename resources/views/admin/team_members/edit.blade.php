@extends('layouts.admin')

@section('title', 'Edit Team Member')

@section('content')
    <div
        style="max-width: 800px; margin: 0 auto; background: white; padding: 2rem; border-radius: var(--radius); box-shadow: var(--shadow);">
        <h1 style="margin-bottom: 2rem;">Edit Team Member</h1>

        <form action="{{ route('admin.team_members.update', $teamMember) }}" method="POST" enctype="multipart/form-data">
            @csrf
            @method('PUT')

            <div style="margin-bottom: 1.5rem;">
                <label>Name *</label>
                <input type="text" name="name" value="{{ old('name', $teamMember->name) }}" required>
            </div>

            <div style="margin-bottom: 1.5rem;">
                <label>Role/Position *</label>
                <input type="text" name="role" value="{{ old('role', $teamMember->role) }}" required>
            </div>

            <div style="margin-bottom: 1.5rem;">
                <label>Bio</label>
                <textarea name="bio" rows="4">{{ old('bio', $teamMember->bio) }}</textarea>
            </div>

            <div style="margin-bottom: 1.5rem;">
                <label>Photo</label>
                @if($teamMember->image)
                    <div style="margin-bottom: 1rem;">
                        <img src="{{ Storage::url($teamMember->image) }}" alt="{{ $teamMember->name }}"
                            style="width: 100px; height: 100px; object-fit: cover; border-radius: 50%;">
                    </div>
                @endif
                <input type="file" name="image" accept="image/*">
            </div>

            <div style="margin-bottom: 1.5rem;">
                <label>LinkedIn URL</label>
                <input type="url" name="linkedin" value="{{ old('linkedin', $teamMember->linkedin) }}">
            </div>

            <div style="margin-bottom: 1.5rem;">
                <label>Twitter URL</label>
                <input type="url" name="twitter" value="{{ old('twitter', $teamMember->twitter) }}">
            </div>

            <div style="margin-bottom: 1.5rem;">
                <label>Email</label>
                <input type="email" name="email" value="{{ old('email', $teamMember->email) }}">
            </div>

            <div style="margin-bottom: 1.5rem;">
                <label>Display Order</label>
                <input type="number" name="order" value="{{ old('order', $teamMember->order) }}">
            </div>

            <div style="margin-bottom: 1.5rem;">
                <label style="display: flex; align-items: center; gap: 0.5rem; cursor: pointer;">
                    <input type="checkbox" name="is_active" value="1" {{ $teamMember->is_active ? 'checked' : '' }}>
                    <span>Active (Show on website)</span>
                </label>
            </div>

            <div style="text-align: right; margin-top: 2rem; display: flex; gap: 1rem; justify-content: flex-end;">
                <a href="{{ route('admin.team_members.index') }}" class="btn btn-outline">Cancel</a>
                <button type="submit" class="btn btn-primary">Update Member</button>
            </div>
        </form>
    </div>
@endsection