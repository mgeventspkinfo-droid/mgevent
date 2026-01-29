@extends('layouts.app')

@section('title', $service->title . ' - MG Events')

@section('content')
    <!-- Page Header -->
    <div class="page-header"
        style="background-image: linear-gradient(rgba(0,0,0,0.7), rgba(0,0,0,0.7)), url('{{ $service->image ? asset($service->image) : 'https://images.unsplash.com/photo-1511795409834-ef04bbd61622?w=1600&h=900&fit=crop' }}'); background-size: cover; background-position: center; padding: 150px 0; color: white; text-align: center;">
        <div class="container">
            <h1 class="page-title" style="font-size: 3.5rem; font-weight: 700; margin-bottom: 20px;">{{ $service->title }}
            </h1>
            <div class="breadcrumb" style="justify-content: center; gap: 10px; font-size: 1.1rem;">
                <a href="{{ route('home') }}" style="color: white; text-decoration: none;">Home</a>
                <span>/</span>
                <span style="color: var(--primary-color);">Services</span>
            </div>
        </div>
    </div>

    <div class="section" style="padding: 80px 0;">
        <div class="container">
            <div class="service-detail">
                <div class="service-description" style="font-size: 1.1rem; line-height: 1.8; color: var(--text-color);">
                    {!! $service->description !!}
                </div>

                <div style="margin-top: 40px; text-align: center;">
                    <a href="{{ route('quote') }}" class="btn btn-primary btn-lg">Book This Service</a>
                </div>
            </div>
        </div>
    </div>

    <!-- Service Gallery Section -->
    @php
        // Get related projects/gallery images for this service
        $relatedProjects = \App\Models\Project::where('title', 'LIKE', '%' . $service->title . '%')
            ->latest()
            ->take(6)
            ->get();
    @endphp

    @if($relatedProjects->count() > 0)
        <div class="section" style="padding: 80px 0; background: #f9fafb;">
            <div class="container">
                <div class="section-header" style="text-align: center; margin-bottom: 50px;">
                    <span class="section-badge">Gallery</span>
                    <h2 class="section-title">Our {{ $service->title }} Work</h2>
                    <p class="section-description">
                        Explore our portfolio of successful {{ strtolower($service->title) }} projects
                    </p>
                </div>

                <div class="portfolio-grid"
                    style="display: grid; grid-template-columns: repeat(auto-fit, minmax(300px, 1fr)); gap: 30px;">
                    @foreach($relatedProjects as $project)
                        <div class="portfolio-item"
                            style="position: relative; border-radius: 15px; overflow: hidden; aspect-ratio: 4/3; cursor: pointer; box-shadow: 0 4px 20px rgba(0,0,0,0.1); transition: all 0.3s;">
                            <img src="{{ $project->image ? asset('storage/' . $project->image) : 'https://images.unsplash.com/photo-1511795409834-ef04bbd61622?w=600&h=400&fit=crop' }}"
                                alt="{{ $project->title }}"
                                style="width: 100%; height: 100%; object-fit: cover; transition: transform 0.5s;">

                            <div class="portfolio-overlay"
                                style="position: absolute; top: 0; left: 0; right: 0; bottom: 0; background: linear-gradient(to top, rgba(0,0,0,0.9) 0%, rgba(0,0,0,0.4) 50%, transparent 100%); display: flex; flex-direction: column; justify-content: flex-end; padding: 25px; opacity: 0; transition: opacity 0.3s;">
                                @if($project->category)
                                    <span
                                        style="display: inline-block; padding: 5px 15px; background: linear-gradient(135deg, #d4af37, #b8860b); color: white; border-radius: 20px; font-size: 0.75rem; font-weight: 700; text-transform: uppercase; margin-bottom: 10px; width: fit-content;">
                                        {{ $project->category }}
                                    </span>
                                @endif
                                <h3 style="font-size: 1.25rem; font-weight: 700; color: white; margin-bottom: 5px;">
                                    {{ $project->title }}
                                </h3>
                                @if($project->description)
                                    <p style="color: rgba(255,255,255,0.9); font-size: 0.9rem;">
                                        {{ Str::limit(strip_tags($project->description), 80) }}
                                    </p>
                                @endif
                            </div>
                        </div>
                    @endforeach
                </div>

                <div style="text-align: center; margin-top: 50px;">
                    <a href="{{ route('portfolio') }}" class="btn btn-outline">View Full Portfolio</a>
                </div>
            </div>
        </div>
    @endif

    <!-- Related Services -->
    @php
        $relatedServices = \App\Models\Service::where('service_category_id', $service->service_category_id)
            ->where('id', '!=', $service->id)
            ->take(3)
            ->get();
    @endphp

    @if($relatedServices->count() > 0)
        <div class="section" style="padding: 80px 0;">
            <div class="container">
                <div class="section-header" style="text-align: center; margin-bottom: 50px;">
                    <span class="section-badge">Related Services</span>
                    <h2 class="section-title">You May Also Like</h2>
                </div>

                <div class="services-grid"
                    style="display: grid; grid-template-columns: repeat(auto-fit, minmax(300px, 1fr)); gap: 30px;">
                    @foreach($relatedServices as $relatedService)
                        <div class="service-card"
                            style="padding: 30px; background: white; border-radius: 15px; box-shadow: 0 4px 20px rgba(0,0,0,0.08); transition: all 0.3s;">
                            @if($relatedService->image)
                                <div class="service-image"
                                    style="width: 100%; height: 200px; margin-bottom: 20px; border-radius: 10px; overflow: hidden;">
                                    <img src="{{ asset($relatedService->image) }}" alt="{{ $relatedService->title }}"
                                        style="width: 100%; height: 100%; object-fit: cover;">
                                </div>
                            @else
                                <div class="service-icon"
                                    style="width: 60px; height: 60px; display: flex; align-items: center; justify-content: center; border-radius: 10px; background: linear-gradient(135deg, rgba(212, 175, 55, 0.1), rgba(184, 134, 11, 0.15)); color: #d4af37; font-size: 2rem; margin-bottom: 20px;">
                                    <i class="{{ $relatedService->icon ?? 'fas fa-star' }}"></i>
                                </div>
                            @endif
                            <h3 style="font-size: 1.25rem; font-weight: 700; margin-bottom: 10px;">{{ $relatedService->title }}</h3>
                            <p style="color: #666; line-height: 1.6; margin-bottom: 20px;">
                                {{ Str::limit(strip_tags($relatedService->description), 100) }}
                            </p>
                            <a href="{{ route('services.show', $relatedService->slug) }}" class="service-link"
                                style="display: inline-flex; align-items: center; gap: 10px; color: #d4af37; font-weight: 600;">
                                Learn More <i class="fas fa-arrow-right"></i>
                            </a>
                        </div>
                    @endforeach
                </div>
            </div>
        </div>
    @endif

    <style>
        .portfolio-item:hover {
            transform: translateY(-10px);
            box-shadow: 0 20px 50px rgba(0, 0, 0, 0.2);
        }

        .portfolio-item:hover img {
            transform: scale(1.15);
        }

        .portfolio-item:hover .portfolio-overlay {
            opacity: 1;
        }

        .service-card:hover {
            transform: translateY(-10px);
            box-shadow: 0 15px 40px rgba(212, 175, 55, 0.15);
        }
    </style>
@endsection