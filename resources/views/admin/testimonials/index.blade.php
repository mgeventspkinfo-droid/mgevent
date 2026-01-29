@extends('layouts.admin')

@section('title', 'Testimonials')

@section('content')
    <div style="margin-bottom: 1.5rem; text-align: right;">
        <a href="{{ route('admin.testimonials.create') }}" class="btn btn-primary">
            <i class="fas fa-plus"></i> Add New Testimonial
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
                    <th style="width: 80px;">Client</th>
                    <th>Name & Role</th>
                    <th style="width: 100px;">Rating</th>
                    <th>Feedback</th>
                    <th style="text-align: right;">Actions</th>
                </tr>
            </thead>
            <tbody>
                @foreach($testimonials as $testimonial)
                    <tr>
                        <td>
                            @if($testimonial->image)
                                <img src="{{ asset('storage/' . $testimonial->image) }}" alt="" style="width: 40px; height: 40px; object-fit: cover; border-radius: 50%;">
                            @else
                                <div style="width: 40px; height: 40px; background: #e5e7eb; border-radius: 50%; display: flex; align-items: center; justify-content: center; color: #6b7280;">
                                    <i class="fas fa-user"></i>
                                </div>
                            @endif
                        </td>
                        <td>
                            <div style="font-weight: 600;">{{ $testimonial->name }}</div>
                            <div style="font-size: 0.85rem; color: #6b7280;">{{ $testimonial->role }}</div>
                        </td>
                        <td>
                            <div style="color: #fbbf24; font-size: 0.85rem;">
                                @for($i = 0; $i < $testimonial->rating; $i++)
                                    <i class="fas fa-star"></i>
                                @endfor
                            </div>
                        </td>
                        <td style="color: #4b5563; font-style: italic; max-width: 300px; white-space: nowrap; overflow: hidden; text-overflow: ellipsis;">
                            "{{ Str::limit(strip_tags($testimonial->content), 50) }}"
                        </td>
                        <td style="text-align: right;">
                            <a href="{{ route('admin.testimonials.edit', $testimonial) }}" class="btn btn-outline" style="padding: 0.25rem 0.5rem; font-size: 0.85rem; color: var(--accent); border-color: var(--accent) !important;">
                                <i class="fas fa-edit"></i>
                            </a>
                            <form action="{{ route('admin.testimonials.destroy', $testimonial) }}" method="POST" style="display: inline-block; margin-left: 0.5rem;" onsubmit="return confirm('Are you sure?');">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="btn btn-outline" style="padding: 0.25rem 0.5rem; font-size: 0.85rem; color: #ef4444; border-color: #ef4444 !important;">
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
