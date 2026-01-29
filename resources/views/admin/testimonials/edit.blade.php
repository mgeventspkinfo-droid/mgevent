@extends('layouts.admin')

@section('title', 'Edit Testimonial')

@section('content')
    <div
        style="max-width: 800px; margin: 0 auto; background: white; padding: 2rem; border-radius: var(--radius); box-shadow: var(--shadow);">
        <form action="{{ route('admin.testimonials.update', $testimonial) }}" method="POST" enctype="multipart/form-data">
            @csrf
            @method('PUT')

            <div style="margin-bottom: 1.5rem;">
                <label>Client Name</label>
                <input type="text" name="name" value="{{ $testimonial->name }}" required>
            </div>

            <div style="margin-bottom: 1.5rem;">
                <label>Role/Position</label>
                <input type="text" name="role" value="{{ $testimonial->role }}" placeholder="e.g., CEO, Event Organizer"
                    required>
            </div>

            <div style="margin-bottom: 1.5rem;">
                <label>Client Photo (Optional)</label>
                @if($testimonial->image)
                    <div style="margin-bottom: 1rem;">
                        <img src="{{ Storage::url($testimonial->image) }}" alt="Current Photo"
                            style="width: 60px; height: 60px; border-radius: 50%; object-fit: cover;">
                    </div>
                @endif
                <input type="file" name="image" accept="image/*">
            </div>

            <div style="margin-bottom: 1.5rem;">
                <label>Testimonial Content</label>
                <textarea name="content" rows="5" required>{{ $testimonial->content }}</textarea>
            </div>

            <div style="margin-bottom: 1.5rem;">
                <label>Rating (1-5)</label>
                <select name="rating" required>
                    <option value="">Select Rating</option>
                    <option value="5" {{ $testimonial->rating == 5 ? 'selected' : '' }}>5 Stars</option>
                    <option value="4" {{ $testimonial->rating == 4 ? 'selected' : '' }}>4 Stars</option>
                    <option value="3" {{ $testimonial->rating == 3 ? 'selected' : '' }}>3 Stars</option>
                    <option value="2" {{ $testimonial->rating == 2 ? 'selected' : '' }}>2 Stars</option>
                    <option value="1" {{ $testimonial->rating == 1 ? 'selected' : '' }}>1 Star</option>
                </select>
            </div>

            <div style="text-align: right; margin-top: 2rem;">
                <a href="{{ route('admin.testimonials.index') }}" class="btn btn-outline"
                    style="margin-right: 0.5rem;">Cancel</a>
                <button type="submit" class="btn btn-primary">Update Testimonial</button>
            </div>
        </form>
    </div>
@endsection