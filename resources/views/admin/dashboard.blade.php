@extends('layouts.admin')

@section('title', 'Dashboard')

@section('content')
    <div class="dashboard-grid">
        <div class="stat-card">
            <div class="stat-icon">
                <i class="fas fa-concierge-bell"></i>
            </div>
            <div class="stat-info">
                <h4>Services</h4>
                <p>12</p>
            </div>
        </div>

        <div class="stat-card">
            <div class="stat-icon">
                <i class="fas fa-images"></i>
            </div>
            <div class="stat-info">
                <h4>Photos</h4>
                <p>450</p>
            </div>
        </div>

        <div class="stat-card">
            <div class="stat-icon">
                <i class="fas fa-video"></i>
            </div>
            <div class="stat-info">
                <h4>Videos</h4>
                <p>8</p>
            </div>
        </div>

        <div class="stat-card">
            <div class="stat-icon">
                <i class="fas fa-comment-alt"></i>
            </div>
            <div class="stat-info">
                <h4>Reviews</h4>
                <p>56</p>
            </div>
        </div>
    </div>
@endsection