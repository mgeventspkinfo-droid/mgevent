@extends('layouts.admin')

@section('title', 'Edit City')

@section('content')
    <div
        style="max-width: 800px; margin: 0 auto; background: white; padding: 2rem; border-radius: var(--radius); box-shadow: var(--shadow);">
        <h1 style="margin-bottom: 2rem;">Edit City: {{ $city->name }}</h1>

        <form action="{{ route('admin.cities.update', $city) }}" method="POST" enctype="multipart/form-data">
            @csrf
            @method('PUT')

            <div style="margin-bottom: 1.5rem;">
                <label>City Name *</label>
                <input type="text" name="name" value="{{ old('name', $city->name) }}" required>
            </div>

            <div style="margin-bottom: 1.5rem;">
                <label>Description *</label>
                <input type="text" name="description" value="{{ old('description', $city->description) }}" required>
            </div>

            <div style="margin-bottom: 1.5rem;">
                <label>Office Type *</label>
                <select name="office_type" required>
                    <option value="Main Office" {{ $city->office_type == 'Main Office' ? 'selected' : '' }}>Main Office
                    </option>
                    <option value="Regional Office" {{ $city->office_type == 'Regional Office' ? 'selected' : '' }}>Regional
                        Office</option>
                    <option value="Branch Office" {{ $city->office_type == 'Branch Office' ? 'selected' : '' }}>Branch Office
                    </option>
                </select>
            </div>

            <div style="margin-bottom: 1.5rem;">
                <label>Events Completed *</label>
                <input type="number" name="events_completed" value="{{ old('events_completed', $city->events_completed) }}"
                    required>
            </div>

            <div style="margin-bottom: 1.5rem;">
                <label>City Image</label>
                @if($city->image)
                    <div style="margin-bottom: 1rem;">
                        <img src="{{ Storage::url($city->image) }}" alt="{{ $city->name }}"
                            style="height: 100px; border-radius: var(--radius);">
                    </div>
                @endif
                <input type="file" name="image" accept="image/*">
            </div>

            <div style="margin-bottom: 1.5rem;">
                <label>Features (One per line)</label>
                <textarea name="features"
                    rows="5">{{ old('features', is_array($city->features) ? implode("\n", $city->features) : $city->features) }}</textarea>
            </div>

            <div style="margin-bottom: 1.5rem;">
                <label>Display Order</label>
                <input type="number" name="order" value="{{ old('order', $city->order) }}">
            </div>

            <div style="margin-bottom: 1.5rem;">
                <label style="display: flex; align-items: center; gap: 0.5rem; cursor: pointer;">
                    <input type="checkbox" name="is_active" value="1" {{ $city->is_active ? 'checked' : '' }}>
                    <span>Active (Show on website)</span>
                </label>
            </div>

            <div style="text-align: right; margin-top: 2rem; display: flex; gap: 1rem; justify-content: flex-end;">
                <a href="{{ route('admin.cities.index') }}" class="btn btn-outline">Cancel</a>
                <button type="submit" class="btn btn-primary">Update City</button>
            </div>
        </form>
    </div>
@endsection