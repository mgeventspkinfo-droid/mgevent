@extends('layouts.admin')

@section('title', 'Edit Package')

@section('content')
    <div style="margin-bottom: 2rem;">
        <a href="{{ route('admin.packages.index') }}" style="color: var(--primary); text-decoration: none;">
            <i class="fas fa-arrow-left"></i> Back to Packages
        </a>
    </div>

    <h1 style="font-size: 2rem; font-weight: 700; margin-bottom: 2rem;">Edit Package: {{ $package->name }}</h1>

    <form action="{{ route('admin.packages.update', $package) }}" method="POST" 
          style="background: white; padding: 2rem; border-radius: var(--radius-lg); box-shadow: var(--shadow);">
        @csrf
        @method('PUT')

        <div style="display: grid; grid-template-columns: 2fr 1fr; gap: 2rem; margin-bottom: 1.5rem;">
            <div>
                <label>Package Name *</label>
                <input type="text" name="name" value="{{ old('name', $package->name) }}" required placeholder="e.g., Professional">
                @error('name')
                    <small style="color: #ef4444;">{{ $message }}</small>
                @enderror
            </div>
            <div>
                <label>Price (PKR) *</label>
                <input type="number" name="price" value="{{ old('price', $package->price) }}" required placeholder="150000" step="0.01" min="0">
                @error('price')
                    <small style="color: #ef4444;">{{ $message }}</small>
                @enderror
            </div>
        </div>

        <div style="margin-bottom: 1.5rem;">
            <label>Description</label>
            <input type="text" name="description" value="{{ old('description', $package->description) }}" placeholder="Ideal for medium-sized events">
            @error('description')
                <small style="color: #ef4444;">{{ $message }}</small>
            @enderror
        </div>

        <div style="margin-bottom: 1.5rem;">
            <label>Features (one per line)</label>
            <textarea name="features" rows="8" placeholder="Up to 200 guests&#10;Premium venue selection&#10;Custom decoration&#10;Full catering service&#10;Photography (4 hours)">{{ old('features', is_array($package->features) ? implode("\n", $package->features) : $package->features) }}</textarea>
            <small style="color: var(--gray-600);">Enter each feature on a new line</small>
            @error('features')
                <small style="color: #ef4444;">{{ $message }}</small>
            @enderror
        </div>

        <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 2rem; margin-bottom: 1.5rem;">
            <div>
                <label>Display Order</label>
                <input type="number" name="order" value="{{ old('order', $package->order) }}" placeholder="0" min="0">
                <small style="color: var(--gray-600);">Lower numbers appear first</small>
                @error('order')
                    <small style="color: #ef4444;">{{ $message }}</small>
                @enderror
            </div>
            <div>
                <label style="display: flex; align-items: center; gap: 0.5rem; cursor: pointer; margin-top: 1.75rem;">
                    <input type="checkbox" name="is_popular" value="1" {{ old('is_popular', $package->is_popular) ? 'checked' : '' }}
                           style="width: 20px; height: 20px; cursor: pointer;">
                    <span style="font-weight: 600; color: #d4af37;">
                        <i class="fas fa-star"></i> Mark as "Most Popular"
                    </span>
                </label>
            </div>
        </div>

        <div style="border-top: 1px solid var(--gray-200); padding-top: 1.5rem; margin-top: 2rem; display: flex; gap: 1rem; justify-content: flex-end;">
            <a href="{{ route('admin.packages.index') }}" class="btn btn-secondary">
                Cancel
            </a>
            <button type="submit" class="btn btn-primary">
                <i class="fas fa-save"></i> Update Package
            </button>
        </div>
    </form>
@endsection
