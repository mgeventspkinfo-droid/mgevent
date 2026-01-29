@extends('layouts.admin')

@section('title', 'Add New Testimonial')

@section('content')
    <div
        style="max-width: 800px; margin: 0 auto; background: white; padding: 2rem; border-radius: var(--radius); box-shadow: var(--shadow);">
        <form action="{{ route('admin.testimonials.store') }}" method="POST" enctype="multipart/form-data">
            @csrf

            <div style="margin-bottom: 1.5rem;">
                <label>Client Name</label>
                <input type="text" name="name" required>
            </div>

            <div style="margin-bottom: 1.5rem;">
                <label>Role/Position</label>
                <input type="text" name="role" placeholder="e.g., CEO, Event Organizer" required>
            </div>

            <div style="margin-bottom: 1.5rem;">
                <label>Client Photo (Optional)</label>
                <input type="file" name="image" accept="image/*">
            </div>

            <div style="margin-bottom: 1.5rem;">
                <label>Testimonial Content</label>
                <textarea name="content" rows="5" required></textarea>
            </div>

            <div style="margin-bottom: 1.5rem;">
                <label>Rating (1-5)</label>
                <select name="rating" required>
                    <option value="">Select Rating</option>
                    <option value="5">5 Stars</option>
                    <option value="4">4 Stars</option>
                    <option value="3">3 Stars</option>
                    <option value="2">2 Stars</option>
                    <option value="1">1 Star</option>
                </select>
            </div>

            <div style="text-align: right; margin-top: 2rem;">
                <a href="{{ route('admin.testimonials.index') }}" class="btn btn-outline"
                    style="margin-right: 0.5rem;">Cancel</a>
                <button type="submit" class="btn btn-primary">Create Testimonial</button>
            </div>
        </form>
    </div>
@endsection