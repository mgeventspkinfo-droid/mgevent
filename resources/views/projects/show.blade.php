@extends('layouts.app')

@section('title', $project->title . ' - MG Events')

@section('content')
    <!-- Page Header -->
    <div class="page-header"
        style="background-image: linear-gradient(rgba(0,0,0,0.7), rgba(0,0,0,0.7)), url('{{ Storage::url($project->image) }}'); background-size: cover; background-position: center; padding: 150px 0; color: white; text-align: center;">
        <div class="container">
            <h1 class="page-title" style="font-size: 3.5rem; font-weight: 700; margin-bottom: 20px;">{{ $project->title }}
            </h1>
            <div class="breadcrumb" style="justify-content: center; gap: 10px; font-size: 1.1rem;">
                <a href="{{ route('home') }}" style="color: white; text-decoration: none;">Home</a>
                <span>/</span>
                <a href="{{ route('portfolio') }}" style="color: white; text-decoration: none;">Portfolio</a>
                <span>/</span>
                <span style="color: var(--primary-color);">{{ $project->title }}</span>
            </div>
        </div>
    </div>

    <!-- Project Details -->
    <div class="section" style="padding: 80px 0;">
        <div class="container">
            <div class="row" style="display: grid; grid-template-columns: 2fr 1fr; gap: 60px; align-items: start;">
                <!-- Main Content -->
                <div>
                    <!-- Project Image -->
                    <div style="margin-bottom: 40px;">
                        <img src="{{ Storage::url($project->image) }}" alt="{{ $project->title }}"
                            style="width: 100%; height: auto; border-radius: var(--radius-lg); box-shadow: 0 10px 40px rgba(0,0,0,0.1);">
                    </div>

                    <!-- Project Description -->
                    <div class="project-description" style="font-size: 1.1rem; line-height: 1.8; color: #374151;">
                        @if($project->description)
                            {!! $project->description !!}
                        @else
                            <p>This is an amazing {{ $project->category }} event captured by MG Events. Our professional team
                                ensured every moment was documented beautifully.</p>
                            <p>Contact us to book similar services for your event!</p>
                        @endif
                    </div>
                </div>

                <!-- Sidebar -->
                <div>
                    <!-- Project Info Card -->
                    <div
                        style="background: var(--gray-50); padding: 2rem; border-radius: var(--radius-lg); margin-bottom: 2rem; border: 1px solid var(--gray-200);">
                        <h3 style="margin-bottom: 1.5rem; color: var(--gray-900); font-size: 1.5rem;">Project Details</h3>

                        <div style="margin-bottom: 1.5rem;">
                            <strong
                                style="color: var(--gray-700); display: block; margin-bottom: 0.5rem;">Category:</strong>
                            <span
                                style="background: var(--primary-color); color: white; padding: 0.4rem 1rem; border-radius: 20px; display: inline-block; font-size: 0.9rem;">{{ $project->category }}</span>
                        </div>

                        <div style="margin-bottom: 1.5rem;">
                            <strong style="color: var(--gray-700); display: block; margin-bottom: 0.5rem;">Date:</strong>
                            <span style="color: var(--gray-600);">{{ $project->created_at->format('F Y') }}</span>
                        </div>
                    </div>

                    <!-- CTA Card -->
                    <div
                        style="background: linear-gradient(135deg, var(--primary-color), var(--secondary-color)); padding: 2rem; border-radius: var(--radius-lg); text-align: center; color: white;">
                        <h4 style="margin-bottom: 1rem; font-size: 1.3rem;">Love This Style?</h4>
                        <p style="margin-bottom: 1.5rem; opacity: 0.9;">Let's create something amazing for your event!</p>
                        <a href="{{ route('quote') }}" class="btn btn-secondary"
                            style="background: white; color: var(--primary-color); padding: 0.75rem 1.5rem; border-radius: 8px; text-decoration: none; display: inline-block; font-weight: 600;">Get
                            Free Quote</a>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Related Projects -->
    @if($relatedProjects->count() > 0)
        <div class="section" style="padding: 60px 0; background: var(--gray-50);">
            <div class="container">
                <h3 style="text-align: center; margin-bottom: 3rem; font-size: 2rem;">Related Projects</h3>
                <div style="display: grid; grid-template-columns: repeat(auto-fit, minmax(300px, 1fr)); gap: 2rem;">
                    @foreach($relatedProjects as $related)
                        <div class="portfolio-item"
                            style="position: relative; overflow: hidden; border-radius: var(--radius-lg); box-shadow: 0 4px 20px rgba(0,0,0,0.1); transition: transform 0.3s;">
                            <img src="{{ Storage::url($related->image) }}" alt="{{ $related->title }}"
                                style="width: 100%; height: 300px; object-fit: cover;">
                            <div
                                style="position: absolute; bottom: 0; left: 0; right: 0; background: linear-gradient(transparent, rgba(0,0,0,0.8)); padding: 2rem 1.5rem 1.5rem; color: white;">
                                <span
                                    style="background: var(--primary-color); padding: 0.3rem 0.8rem; border-radius: 20px; font-size: 0.75rem; text-transform: uppercase;">{{ $related->category }}</span>
                                <h4 style="margin: 0.75rem 0 0.5rem; font-size: 1.2rem;">{{ $related->title }}</h4>
                                <a href="{{ route('portfolio.show', $related->slug) }}"
                                    style="color: white; text-decoration: none; font-weight: 600; display: inline-flex; align-items: center; gap: 0.5rem;">
                                    View Details <i class="fas fa-arrow-right"></i>
                                </a>
                            </div>
                        </div>
                    @endforeach
                </div>
            </div>
        </div>
    @endif

    <!-- CTA Section -->
    <section class="cta">
        <div class="container">
            <h2>Ready to Create Your Perfect Event?</h2>
            <div class="hero-buttons">
                <a href="{{ route('quote') }}" class="btn btn-secondary">Get Free Quote</a>
                <a href="{{ route('contact') }}" class="btn btn-outline">Contact Us</a>
            </div>
        </div>
    </section>
@endsection