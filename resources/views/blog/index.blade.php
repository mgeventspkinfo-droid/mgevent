@extends('layouts.app')

@section('title', isset($category) ? $category->name . ' - MG Events Blog' : 'Blog - MG Events')
@section('meta_description', 'Latest insights, tips, and trends in event management from MG Events.')

@push('styles')
    <link rel="stylesheet" href="{{ asset('css/home.css') }}">
    <style>
        .blog-header {
            padding: 8rem 0 4rem;
            background: linear-gradient(135deg, #d4af37 0%, #b8860b 50%, #d4af37 100%);
            color: white;
            text-align: center;
        }

        .blog-header h1 {
            font-size: 3rem;
            margin-bottom: 1rem;
            font-family: var(--font-heading);
            color: white;
        }

        .blog-grid {
            display: grid;
            grid-template-columns: repeat(auto-fill, minmax(320px, 1fr));
            gap: 2rem;
            margin-bottom: 3rem;
        }

        .blog-card {
            background: white;
            border-radius: var(--radius-lg);
            overflow: hidden;
            box-shadow: 0 4px 20px rgba(0, 0, 0, 0.05);
            transition: transform 0.3s;
            display: flex;
            flex-direction: column;
        }

        .blog-card:hover {
            transform: translateY(-5px);
        }

        .blog-image {
            height: 200px;
            overflow: hidden;
        }

        .blog-image img {
            width: 100%;
            height: 100%;
            object-fit: cover;
            transition: transform 0.5s;
        }

        .blog-card:hover .blog-image img {
            transform: scale(1.05);
        }

        .blog-content {
            padding: 1.5rem;
            flex: 1;
            display: flex;
            flex-direction: column;
        }

        .blog-category {
            font-size: 0.8rem;
            color: var(--gold);
            text-transform: uppercase;
            font-weight: 600;
            margin-bottom: 0.5rem;
        }

        .blog-title {
            font-size: 1.25rem;
            margin-bottom: 1rem;
            line-height: 1.4;
            flex: 1;
        }

        .blog-title a {
            color: var(--gray-900);
            text-decoration: none;
            transition: color 0.3s;
        }

        .blog-title a:hover {
            color: var(--primary-600);
        }

        .blog-meta {
            font-size: 0.85rem;
            color: var(--gray-500);
            margin-top: auto;
            border-top: 1px solid var(--gray-100);
            padding-top: 1rem;
            display: flex;
            justify-content: space-between;
        }
    </style>
@endpush

@section('content')
    <!-- Page Header -->
    <header class="blog-header">
        <div class="container">
            <h1>{{ isset($category) ? $category->name : 'Latest Insights' }}</h1>
            <p>{{ isset($category) ? 'Posts in this category' : 'Tips, trends, and inspiration for your next event' }}</p>
        </div>
    </header>

    <section class="section-padding bg-light">
        <div class="container">
            <!-- Categories Filter -->
            <div style="margin-bottom: 3rem; text-align: center;">
                <a href="{{ route('blog') }}" class="btn btn-outline {{ !isset($category) ? 'active' : '' }}"
                    style="margin: 0.25rem;">All Posts</a>
                @foreach($categories as $cat)
                    <a href="{{ route('blog.category', $cat->slug) }}"
                        class="btn btn-outline {{ isset($category) && $category->id == $cat->id ? 'active' : '' }}"
                        style="margin: 0.25rem;">{{ $cat->name }}</a>
                @endforeach
            </div>

            @if($posts->count() > 0)
                <div class="blog-grid">
                    @foreach($posts as $post)
                        <article class="blog-card">
                            <div class="blog-image">
                                <a href="{{ route('blog.show', $post->slug) }}">
                                    <img src="{{ $post->image ? Storage::url($post->image) : 'https://images.unsplash.com/photo-1505373877841-8d25f7d46678?w=800&h=600&fit=crop' }}"
                                        alt="{{ $post->title }}">
                                </a>
                            </div>
                            <div class="blog-content">
                                @if($post->category)
                                    <div class="blog-category">{{ $post->category->name }}</div>
                                @endif
                                <h3 class="blog-title">
                                    <a href="{{ route('blog.show', $post->slug) }}">{{ $post->title }}</a>
                                </h3>
                                <p style="font-size: 0.95rem; color: var(--gray-600); margin-bottom: 1rem;">
                                    {{ Str::limit($post->excerpt, 100) }}
                                </p>
                                <div class="blog-meta">
                                    <span>{{ $post->published_at ? $post->published_at->format('M d, Y') : 'Draft' }}</span>
                                    <a href="{{ route('blog.show', $post->slug) }}"
                                        style="color: var(--primary-600); text-decoration: none;">Read More &rarr;</a>
                                </div>
                            </div>
                        </article>
                    @endforeach
                </div>

                <!-- Pagination -->
                <div style="display: flex; justify-content: center;">
                    {{ $posts->links() }}
                </div>
            @else
                <div style="text-align: center; padding: 4rem;">
                    <h3>No posts found</h3>
                    <p>Check back later for new content!</p>
                </div>
            @endif
        </div>
    </section>

    <!-- CTA Section -->
    <section class="cta">
        <div class="container">
            <h2>Start Planning Your Event</h2>
            <p>From concept to execution, we're here to help.</p>
            <div class="hero-buttons">
                <a href="{{ route('quote') }}" class="btn btn-secondary">Get Free Quote</a>
                <a href="{{ route('contact') }}" class="btn btn-outline">Contact Us</a>
            </div>
        </div>
    </section>
@endsection