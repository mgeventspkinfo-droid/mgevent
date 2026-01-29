@extends('layouts.app')

@section('title', 'Portfolio - MG Events')
@section('meta_description', 'Explore our portfolio of successful events. From corporate conferences to dream weddings, see how MG Events creates unforgettable experiences across Pakistan.')

@push('styles')
    <link rel="stylesheet" href="{{ asset('css/home.css') }}">
    <style>
        /* Portfolio Page Specific Styles */
        .portfolio-page-header {
            background: linear-gradient(135deg, #d4af37 0%, #b8860b 100%);
            padding: 120px 0 80px;
            text-align: center;
            color: white;
            position: relative;
            overflow: hidden;
        }

        .portfolio-page-header::before {
            content: '';
            position: absolute;
            top: 0;
            left: 0;
            right: 0;
            bottom: 0;
            background: url('data:image/svg+xml,<svg width="100" height="100" xmlns="http://www.w3.org/2000/svg"><circle cx="50" cy="50" r="2" fill="rgba(255,255,255,0.1)"/></svg>');
            opacity: 0.3;
        }

        .portfolio-page-header h1 {
            font-size: 3.5rem;
            font-weight: 800;
            margin-bottom: 1rem;
            position: relative;
            z-index: 1;
        }

        .portfolio-page-header p {
            font-size: 1.25rem;
            opacity: 0.95;
            margin-bottom: 2rem;
            position: relative;
            z-index: 1;
        }

        .portfolio-page-header .breadcrumb {
            display: flex;
            justify-content: center;
            gap: 10px;
            font-size: 1rem;
            position: relative;
            z-index: 1;
        }

        .portfolio-page-header .breadcrumb a {
            color: white;
            text-decoration: none;
            transition: opacity 0.3s;
        }

        .portfolio-page-header .breadcrumb a:hover {
            opacity: 0.8;
        }

        /* Filter Buttons */
        .portfolio-filter {
            padding: 40px 0;
            background: white;
            border-bottom: 1px solid #e5e7eb;
        }

        .filter-buttons {
            display: flex;
            justify-content: center;
            gap: 15px;
            flex-wrap: wrap;
        }

        .filter-btn {
            padding: 12px 30px;
            border: 2px solid #e5e7eb;
            background: white;
            color: #4b5563;
            border-radius: 50px;
            font-weight: 600;
            cursor: pointer;
            transition: all 0.3s;
            font-size: 0.9375rem;
        }

        .filter-btn:hover {
            border-color: #d4af37;
            color: #d4af37;
            transform: translateY(-2px);
        }

        .filter-btn.active {
            background: linear-gradient(135deg, #d4af37, #b8860b);
            color: white;
            border-color: #d4af37;
            box-shadow: 0 4px 15px rgba(212, 175, 55, 0.3);
        }

        /* Portfolio Grid - Masonry Style */
        .portfolio-grid-section {
            padding: 60px 0;
            background: #f9fafb;
        }

        .portfolio-grid-full {
            display: grid;
            grid-template-columns: repeat(auto-fill, minmax(350px, 1fr));
            gap: 30px;
            grid-auto-flow: dense;
        }

        .portfolio-item-full {
            position: relative;
            border-radius: 15px;
            overflow: hidden;
            background: white;
            box-shadow: 0 4px 20px rgba(0, 0, 0, 0.08);
            transition: all 0.4s cubic-bezier(0.4, 0, 0.2, 1);
            cursor: pointer;
        }

        .portfolio-item-full:hover {
            transform: translateY(-10px);
            box-shadow: 0 20px 40px rgba(0, 0, 0, 0.15);
        }

        /* Random heights for masonry effect */
        .portfolio-item-full:nth-child(3n+1) .portfolio-image {
            aspect-ratio: 4/3;
        }

        .portfolio-item-full:nth-child(3n+2) .portfolio-image {
            aspect-ratio: 16/9;
        }

        .portfolio-item-full:nth-child(3n+3) .portfolio-image {
            aspect-ratio: 1/1;
        }

        .portfolio-image {
            position: relative;
            overflow: hidden;
        }

        .portfolio-image img {
            width: 100%;
            height: 100%;
            object-fit: cover;
            transition: transform 0.6s cubic-bezier(0.4, 0, 0.2, 1);
        }

        .portfolio-item-full:hover .portfolio-image img {
            transform: scale(1.15);
        }

        .portfolio-overlay {
            position: absolute;
            top: 0;
            left: 0;
            right: 0;
            bottom: 0;
            background: linear-gradient(to top, rgba(0, 0, 0, 0.95) 0%, rgba(0, 0, 0, 0.6) 50%, transparent 100%);
            display: flex;
            align-items: flex-end;
            padding: 30px;
            opacity: 0;
            transition: opacity 0.4s;
        }

        .portfolio-item-full:hover .portfolio-overlay {
            opacity: 1;
        }

        .portfolio-info {
            width: 100%;
            transform: translateY(20px);
            transition: transform 0.4s;
        }

        .portfolio-item-full:hover .portfolio-info {
            transform: translateY(0);
        }

        .portfolio-category {
            display: inline-block;
            padding: 6px 16px;
            background: linear-gradient(135deg, #d4af37, #b8860b);
            color: white;
            border-radius: 20px;
            font-size: 0.75rem;
            font-weight: 700;
            text-transform: uppercase;
            letter-spacing: 1px;
            margin-bottom: 12px;
        }

        .portfolio-info h3 {
            font-size: 1.5rem;
            font-weight: 700;
            color: white;
            margin-bottom: 10px;
        }

        .portfolio-info p {
            color: rgba(255, 255, 255, 0.9);
            font-size: 0.9375rem;
            line-height: 1.6;
            margin-bottom: 15px;
        }

        .portfolio-link {
            display: inline-flex;
            align-items: center;
            gap: 8px;
            color: #d4af37;
            font-weight: 600;
            text-decoration: none;
            transition: gap 0.3s;
        }

        .portfolio-link:hover {
            gap: 12px;
        }

        /* CTA Section */
        .cta {
            padding: 80px 0;
            background: linear-gradient(135deg, #1f2937 0%, #111827 100%);
            color: white;
            text-align: center;
        }

        .cta h2 {
            font-size: 2.5rem;
            font-weight: 800;
            margin-bottom: 1rem;
        }

        .cta p {
            font-size: 1.125rem;
            opacity: 0.9;
            margin-bottom: 2rem;
        }

        /* Responsive */
        @media (max-width: 768px) {
            .portfolio-page-header h1 {
                font-size: 2.5rem;
            }

            .portfolio-grid-full {
                grid-template-columns: 1fr;
            }

            .filter-buttons {
                gap: 10px;
            }

            .filter-btn {
                padding: 10px 20px;
                font-size: 0.875rem;
            }
        }
    </style>
@endpush

@section('content')
    <!-- Page Header -->
    <section class="portfolio-page-header">
        <div class="container">
            <h1>Our Portfolio</h1>
            <p>A showcase of our finest work</p>
            <nav class="breadcrumb">
                <a href="{{ route('home') }}">Home</a>
                <span>/</span>
                <span>Portfolio</span>
            </nav>
        </div>
    </section>

    <!-- Portfolio Filter -->
    <section class="portfolio-filter">
        <div class="container">
            <div class="filter-buttons">
                <button class="filter-btn active" data-filter="all">All Events</button>
                @foreach($categories as $category)
                    <button class="filter-btn" data-filter="{{ Str::slug($category) }}">{{ ucfirst($category) }}</button>
                @endforeach
            </div>
        </div>
    </section>

    <!-- Portfolio Grid -->
    <section class="portfolio-grid-section">
        <div class="container">
            <div class="portfolio-grid-full">
                @forelse($projects as $project)
                    <div class="portfolio-item-full" data-category="{{ Str::slug($project->category) }}">
                        <div class="portfolio-image">
                            <img src="{{ $project->image ? asset('storage/' . $project->image) : 'https://images.unsplash.com/photo-1540575467063-178a50c2df87?w=800&h=600&fit=crop' }}"
                                alt="{{ $project->title }}">
                            <div class="portfolio-overlay">
                                <div class="portfolio-info">
                                    @if($project->category)
                                        <span class="portfolio-category">{{ $project->category }}</span>
                                    @endif
                                    <h3>{{ $project->title }}</h3>
                                    <p>{{ Str::limit(strip_tags($project->description), 100) }}</p>
                                    <a href="{{ route('portfolio.show', $project->slug ?: Str::slug($project->title)) }}"
                                        class="portfolio-link">View Details
                                        <i class="fas fa-arrow-right"></i></a>
                                </div>
                            </div>
                        </div>
                    </div>
                @empty
                    <div style="grid-column: 1/-1; text-align: center; padding: 60px 20px;">
                        <i class="fas fa-images" style="font-size: 4rem; color: #d4af37; margin-bottom: 20px;"></i>
                        <h3 style="font-size: 1.5rem; color: #4b5563; margin-bottom: 10px;">No Projects Yet</h3>
                        <p style="color: #6b7280;">Check back soon for our amazing event portfolio!</p>
                    </div>
                @endforelse
            </div>
        </div>
    </section>

    <!-- CTA Section -->
    <section class="cta">
        <div class="container">
            <h2>Ready to Create Your Perfect Event?</h2>
            <p>Let's bring your vision to life with our expert event management services</p>
            <div class="hero-buttons">
                <a href="{{ route('quote') }}" class="btn btn-secondary">Get Free Quote</a>
                <a href="{{ route('contact') }}" class="btn btn-outline">Contact Us</a>
            </div>
        </div>
    </section>

    <script>
        // Portfolio Filter Functionality
        document.addEventListener('DOMContentLoaded', function () {
            const filterBtns = document.querySelectorAll('.filter-btn');
            const portfolioItems = document.querySelectorAll('.portfolio-item-full');

            filterBtns.forEach(btn => {
                btn.addEventListener('click', function () {
                    // Remove active class from all buttons
                    filterBtns.forEach(b => b.classList.remove('active'));
                    // Add active class to clicked button
                    this.classList.add('active');

                    const filter = this.getAttribute('data-filter');

                    portfolioItems.forEach(item => {
                        if (filter === 'all' || item.getAttribute('data-category') === filter) {
                            item.style.display = 'block';
                            setTimeout(() => {
                                item.style.opacity = '1';
                                item.style.transform = 'scale(1)';
                            }, 10);
                        } else {
                            item.style.opacity = '0';
                            item.style.transform = 'scale(0.8)';
                            setTimeout(() => {
                                item.style.display = 'none';
                            }, 300);
                        }
                    });
                });
            });
        });
    </script>
@endsection