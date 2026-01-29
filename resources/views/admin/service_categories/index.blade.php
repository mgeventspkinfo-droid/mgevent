@extends('layouts.admin')

@section('title', 'Service Categories')

@section('content')
    <div style="margin-bottom: 1.5rem; text-align: right;">
        <a href="{{ route('admin.service_categories.create') }}" class="btn btn-primary">
            <i class="fas fa-plus"></i> Add New Category
        </a>
    </div>

    @if(session('success'))
        <div style="background: #d4edda; color: #155724; padding: 1rem; border-radius: 4px; margin-bottom: 2rem;">
            {{ session('success') }}
        </div>
    @endif

    @if(session('error'))
        <div style="background: #f8d7da; color: #721c24; padding: 1rem; border-radius: 4px; margin-bottom: 2rem;">
            {{ session('error') }}
        </div>
    @endif

    <div class="admin-card-container">
        <table>
            <thead>
                <tr>
                    <th>Title</th>
                    <th>Services Count</th>
                    <th style="text-align: right;">Actions</th>
                </tr>
            </thead>
            <tbody>
                @foreach($categories as $category)
                    <tr>
                        <td>
                            <div style="font-weight: 600;">{{ $category->title }}</div>
                            <div style="font-size: 0.85rem; color: var(--text-secondary);">/{{ $category->slug }}</div>
                        </td>
                        <td>
                            {{ $category->services_count }}
                        </td>
                        <td style="text-align: right;">
                            <a href="{{ route('admin.service_categories.edit', $category) }}" class="btn btn-outline"
                                style="padding: 0.25rem 0.5rem; font-size: 0.85rem; color: var(--accent); border-color: var(--accent) !important;">
                                <i class="fas fa-edit"></i>
                            </a>
                            <form action="{{ route('admin.service_categories.destroy', $category) }}" method="POST"
                                style="display: inline-block; margin-left: 0.5rem;" onsubmit="return confirm('Are you sure?');">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="btn btn-outline"
                                    style="padding: 0.25rem 0.5rem; font-size: 0.85rem; color: #ef4444; border-color: #ef4444 !important;">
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