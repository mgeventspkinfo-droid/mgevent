@extends('layouts.admin')

@section('title', 'Team Members')

@section('content')
    <div style="margin-bottom: 2rem; display: flex; justify-content: space-between; align-items: center;">
        <h1 style="font-size: 2rem; font-weight: 700;">Our Team</h1>
        <a href="{{ route('admin.team_members.create') }}" class="btn btn-primary">
            <i class="fas fa-plus"></i> Add Team Member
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
                    <th style="padding: 1rem; text-align: left; font-weight: 600;">Photo</th>
                    <th style="padding: 1rem; text-align: left; font-weight: 600;">Name</th>
                    <th style="padding: 1rem; text-align: left; font-weight: 600;">Role</th>
                    <th style="padding: 1rem; text-align: left; font-weight: 600;">Order</th>
                    <th style="padding: 1rem; text-align: left; font-weight: 600;">Status</th>
                    <th style="padding: 1rem; text-align: left; font-weight: 600;">Actions</th>
                </tr>
            </thead>
            <tbody>
                @forelse($team_members as $member)
                    <tr style="border-bottom: 1px solid var(--gray-100);">
                        <td style="padding: 1rem;">
                            @if($member->image)
                                <img src="{{ Storage::url($member->image) }}" alt="{{ $member->name }}" style="width: 60px; height: 60px; object-fit: cover; border-radius: 50%;">
                            @else
                                <div style="width: 60px; height: 60px; background: var(--gray-200); border-radius: 50%; display: flex; align-items: center; justify-content: center;">
                                    <i class="fas fa-user" style="color: var(--gray-400);"></i>
                                </div>
                            @endif
                        </td>
                        <td style="padding: 1rem;">
                            <div style="font-weight: 600;">{{ $member->name }}</div>
                        </td>
                        <td style="padding: 1rem;">{{ $member->role }}</td>
                        <td style="padding: 1rem;">{{ $member->order }}</td>
                        <td style="padding: 1rem;">
                            @if($member->is_active)
                                <span style="color: #10b981; font-weight: 600;">● Active</span>
                            @else
                                <span style="color: var(--gray-400); font-weight: 600;">● Inactive</span>
                            @endif
                        </td>
                        <td style="padding: 1rem;">
                            <div style="display: flex; gap: 0.5rem;">
                                <a href="{{ route('admin.team_members.edit', $member) }}" class="btn btn-outline" style="padding: 0.5rem 1rem; font-size: 0.875rem;">
                                    <i class="fas fa-edit"></i>
                                </a>
                                <form action="{{ route('admin.team_members.destroy', $member) }}" method="POST" style="display: inline;">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" onclick="return confirm('Delete this member?')" class="btn btn-outline" style="padding: 0.5rem 1rem; font-size: 0.875rem; color: #ef4444; border-color: #ef4444;">
                                        <i class="fas fa-trash"></i>
                                    </button>
                                </form>
                            </div>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="6" style="padding: 3rem; text-align: center; color: var(--gray-500);">
                            <i class="fas fa-users" style="font-size: 3rem; margin-bottom: 1rem; opacity: 0.3;"></i>
                            <p>No team members added yet.</p>
                        </td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>
@endsection
