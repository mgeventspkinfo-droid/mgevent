@extends('layouts.admin')

@section('title', 'Manage Packages')

@section('content')
    <div style="margin-bottom: 2rem; display: flex; justify-content: space-between; align-items: center;">
        <h1 style="font-size: 2rem; font-weight: 700;">Pricing Packages</h1>
        <a href="{{ route('admin.packages.create') }}" class="btn btn-primary">
            <i class="fas fa-plus"></i> Add New Package
        </a>
    </div>

    @if(session('success'))
        <div style="background: #10b981; color: white; padding: 1rem; border-radius: 8px; margin-bottom: 2rem;">
            {{ session('success') }}
        </div>
    @endif

    <div style="background: white; border-radius: var(--radius-lg); box-shadow: var(--shadow); overflow: hidden;">
        @if($packages->count() > 0)
            <table style="width: 100%; border-collapse: collapse;">
                <thead style="background: var(--gray-100);">
                    <tr>
                        <th style="padding: 1rem; text-align: left; font-weight: 600;">Order</th>
                        <th style="padding: 1rem; text-align: left; font-weight: 600;">Package Name</th>
                        <th style="padding: 1rem; text-align: left; font-weight: 600;">Price</th>
                        <th style="padding: 1rem; text-align: left; font-weight: 600;">Description</th>
                        <th style="padding: 1rem; text-align: left; font-weight: 600;">Status</th>
                        <th style="padding: 1rem; text-align: left; font-weight: 600;">Popular</th>
                        <th style="padding: 1rem; text-align: right; font-weight: 600;">Actions</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($packages as $package)
                        <tr style="border-bottom: 1px solid var(--gray-200);">
                            <td style="padding: 1rem;">
                                <span style="font-weight: 600; color: var(--gray-700);">{{ $package->order }}</span>
                            </td>
                            <td style="padding: 1rem;">
                                <div style="font-weight: 600; color: var(--gray-900);">{{ $package->name }}</div>
                                <div style="font-size: 0.875rem; color: var(--gray-500);">{{ $package->slug }}</div>
                            </td>
                            <td style="padding: 1rem;">
                                <span style="font-weight: 700; color: #d4af37; font-size: 1.125rem;">
                                    PKR {{ number_format($package->price) }}
                                </span>
                            </td>
                            <td style="padding: 1rem;">
                                <div style="max-width: 250px; color: var(--gray-600);">
                                    {{ Str::limit($package->description, 50) }}
                                </div>
                            </td>
                            <td style="padding: 1rem;">
                                <form action="{{ route('admin.packages.toggle', $package) }}" method="POST" style="display: inline;">
                                    @csrf
                                    <button type="submit" style="border: none; background: none; cursor: pointer; padding: 0;">
                                        @if($package->is_active)
                                            <span style="background: #10b981; color: white; padding: 0.25rem 0.75rem; border-radius: 9999px; font-size: 0.75rem; font-weight: 600;">
                                                Active
                                            </span>
                                        @else
                                            <span style="background: var(--gray-400); color: white; padding: 0.25rem 0.75rem; border-radius: 9999px; font-size: 0.75rem; font-weight: 600;">
                                                Inactive
                                            </span>
                                        @endif
                                    </button>
                                </form>
                            </td>
                            <td style="padding: 1rem;">
                                @if($package->is_popular)
                                    <span style="background: #d4af37; color: white; padding: 0.25rem 0.75rem; border-radius: 9999px; font-size: 0.75rem; font-weight: 600;">
                                        <i class="fas fa-star"></i> Popular
                                    </span>
                                @else
                                    <span style="color: var(--gray-400);">-</span>
                                @endif
                            </td>
                            <td style="padding: 1rem; text-align: right;">
                                <div style="display: flex; gap: 0.5rem; justify-content: flex-end;">
                                    <a href="{{ route('admin.packages.edit', $package) }}" 
                                       style="padding: 0.5rem 1rem; background: #6366f1; color: white; border-radius: 6px; text-decoration: none; font-size: 0.875rem; display: inline-flex; align-items: center; gap: 0.25rem;">
                                        <i class="fas fa-edit"></i> Edit
                                    </a>
                                    <form action="{{ route('admin.packages.destroy', $package) }}" method="POST" 
                                          onsubmit="return confirm('Are you sure you want to delete this package?');" style="display: inline;">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" 
                                                style="padding: 0.5rem 1rem; background: #ef4444; color: white; border: none; border-radius: 6px; cursor: pointer; font-size: 0.875rem; display: inline-flex; align-items: center; gap: 0.25rem;">
                                            <i class="fas fa-trash"></i> Delete
                                        </button>
                                    </form>
                                </div>
                            </td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        @else
            <div style="padding: 4rem; text-align: center; color: var(--gray-500);">
                <i class="fas fa-box-open" style="font-size: 4rem; margin-bottom: 1rem; opacity: 0.3;"></i>
                <h3 style="margin-bottom: 0.5rem;">No packages yet</h3>
                <p>Create your first pricing package to get started.</p>
                <a href="{{ route('admin.packages.create') }}" class="btn btn-primary" style="margin-top: 1rem;">
                    <i class="fas fa-plus"></i> Add New Package
                </a>
            </div>
        @endif
    </div>

@endsection
