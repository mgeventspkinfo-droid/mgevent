@extends('layouts.admin')

@section('title', 'Add New City')

@section('content')
    <div
        style="max-width: 800px; margin: 0 auto; background: white; padding: 2rem; border-radius: var(--radius); box-shadow: var(--shadow);">
        <h1 style="margin-bottom: 2rem;">Add New City</h1>

        @if ($errors->any())
            <div style="background: #fee2e2; color: #b91c1c; padding: 1rem; border-radius: 8px; margin-bottom: 2rem;">
                <ul style="list-style: disc; margin-left: 1.5rem;">
                    @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        <form action="{{ route('admin.cities.store') }}" method="POST" enctype="multipart/form-data">
            @csrf

            <div style="margin-bottom: 1.5rem;">
                <label>City Name *</label>
                <input type="text" name="name" value="{{ old('name') }}" placeholder="e.g., Karachi" required>
            </div>

            <div style="margin-bottom: 1.5rem;">
                <label>Description *</label>
                <input type="text" name="description" value="{{ old('description') }}"
                    placeholder="e.g., Pakistan's largest city and commercial hub" required>
            </div>

            <div style="margin-bottom: 1.5rem;">
                <label>Office Type *</label>
                <select name="office_type" required>
                    <option value="">Select Office Type</option>
                    <option value="Main Office" {{ old('office_type') == 'Main Office' ? 'selected' : '' }}>Main Office
                    </option>
                    <option value="Regional Office" {{ old('office_type') == 'Regional Office' ? 'selected' : '' }}>Regional
                        Office</option>
                    <option value="Branch Office" {{ old('office_type') == 'Branch Office' ? 'selected' : '' }}>Branch Office
                    </option>
                </select>
            </div>

            <div style="margin-bottom: 1.5rem;">
                <label>Events Completed *</label>
                <input type="number" name="events_completed" value="{{ old('events_completed', 0) }}" placeholder="200"
                    required>
                <small style="color: var(--gray-600);">Enter number like 200 (will display as "200+ Events")</small>
            </div>

            <div style="margin-bottom: 1.5rem;">
                <label>City Image</label>
                <input type="file" name="image" accept="image/*">
                <small style="color: var(--gray-600);">Recommended size: 600x400px</small>
            </div>

            <div style="margin-bottom: 1.5rem;">
                <label>Features (One per line)</label>
                <textarea name="features" rows="5"
                    placeholder="Premium Venues&#10;Cultural Events&#10;Corporate Meetings">{{ old('features') }}</textarea>
                <small style="color: var(--gray-600);">Enter each feature on a new line</small>
            </div>

            <div style="margin-bottom: 1.5rem;">
                <label>Display Order</label>
                <input type="number" name="order" value="{{ old('order', 0) }}" placeholder="0">
                <small style="color: var(--gray-600);">Lower numbers appear first</small>
            </div>

            <div style="margin-bottom: 1.5rem;">
                <label style="display: flex; align-items: center; gap: 0.5rem; cursor: pointer;">
                    <input type="checkbox" name="is_active" value="1" {{ old('is_active', true) ? 'checked' : '' }}>
                    <span>Active (Show on website)</span>
                </label>
            </div>

            <div style="text-align: right; margin-top: 2rem; display: flex; gap: 1rem; justify-content: flex-end;">
                <a href="{{ route('admin.cities.index') }}" class="btn btn-outline">Cancel</a>
                <button type="submit" class="btn btn-primary">Add City</button>
            </div>
        </form>
    </div>
@endsection