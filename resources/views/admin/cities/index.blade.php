@extends('layouts.admin')

@section('title', 'Manage Cities')

@section('content')
    <div style="margin-bottom: 2rem; display: flex; justify-content: space-between; align-items: center;">
        <h1 style="font-size: 2rem; font-weight: 700;">Cities We Serve</h1>
        <a href="{{ route('admin.cities.create') }}" class="btn btn-primary">
            <i class="fas fa-plus"></i> Add New City
        </a>
    </div>

    @if(session('success'))
        <div style="background: #10b981; color: white; padding: 1rem; border-radius: 8px; margin-bottom: 1.5rem;">
            {{ session('success') }}
        </div>
    @endif

    <div style="background: white; border-radius: var(--radius-lg); box-shadow: var(--shadow); overflow: hidden;">
        <table style="width: 100%; border-collapse: collapse;">
            <thead style="background: var(--gray-50); border-bottom: 2px solid var(--gray-200);">
                <tr>
                    <th style="padding: 1rem; text-align: left; font-weight: 600;">Image</th>
                    <th style="padding: 1rem; text-align: left; font-weight: 600;">City</th>
                    <th style="padding: 1rem; text-align: left; font-weight: 600;">Office Type</th>
                    <th style="padding: 1rem; text-align: left; font-weight: 600;">Events</th>
                    <th style="padding: 1rem; text-align: left; font-weight: 600;">Order</th>
                    <th style="padding: 1rem; text-align: left; font-weight: 600;">Status</th>
                    <th style="padding: 1rem; text-align: left; font-weight: 600;">Actions</th>
                </tr>
            </thead>
            <tbody>
                @forelse($cities as $city)
                    <tr style="border-bottom: 1px solid var(--gray-100);">
                        <td style="padding: 1rem;">
                            @if($city->image)
                                <img src="{{ Storage::url($city->image) }}" alt="{{ $city->name }}" style="width: 60px; height: 60px; object-fit: cover; border-radius: 8px;">
                            @else
                                <div style="width: 60px; height: 60px; background: var(--gray-200); border-radius: 8px; display: flex; align-items: center; justify-content: center;">
                                    <i class="fas fa-city" style="color: var(--gray-400);"></i>
                                </div>
                            @endif
                        </td>
                        <td style="padding: 1rem;">
                            <div style="font-weight: 600; margin-bottom: 4px;">{{ $city->name }}</div>
                            <div style="font-size: 0.875rem; color: var(--gray-600);">{{ $city->description }}</div>
                        </td>
                        <td style="padding: 1rem;">
                            <span style="background: var(--primary-color); color: white; padding: 0.25rem 0.75rem; border-radius: 12px; font-size: 0.75rem;">
                                {{ $city->office_type }}
                            </span>
                        </td>
                        <td style="padding: 1rem;">
                            <strong>{{ $city->events_completed }}+</strong>
                        </td>
                        <td style="padding: 1rem;">{{ $city->order }}</td>
                        <td style="padding: 1rem;">
                            @if($city->is_active)
                                <span style="color: #10b981; font-weight: 600;">● Active</span>
                            @else
                                <span style="color: var(--gray-400); font-weight: 600;">● Inactive</span>
                            @endif
                        </td>
                        <td style="padding: 1rem;">
                            <div style="display: flex; gap: 0.5rem;">
                                <a href="{{ route('admin.cities.edit', $city) }}" class="btn btn-outline" style="padding: 0.5rem 1rem; font-size: 0.875rem;">
                                    <i class="fas fa-edit"></i>
                                </a>
                                <form action="{{ route('admin.cities.destroy', $city) }}" method="POST" style="display: inline;">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" onclick="return confirm('Delete this city?')" class="btn btn-outline" style="padding: 0.5rem 1rem; font-size: 0.875rem; color: #ef4444; border-color: #ef4444;">
                                        <i class="fas fa-trash"></i>
                                    </button>
                                </form>
                            </div>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="7" style="padding: 3rem; text-align: center; color: var(--gray-500);">
                            <i class="fas fa-city" style="font-size: 3rem; margin-bottom: 1rem; opacity: 0.3;"></i>
                            <p>No cities added yet. Click "Add New City" to get started.</p>
                        </td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>
@endsection
