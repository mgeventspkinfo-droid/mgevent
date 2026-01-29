@extends('layouts.app')

@section('title', $post->title . ' - MG Events Blog')
@section('meta_description', $post->excerpt)

@push('styles')
    <link rel="stylesheet" href="{{ asset('css/home.css') }}">
    <style>
        .post-header {
            padding: 8rem 0 4rem;
            background: linear-gradient(rgba(0, 0, 0, 0.7), rgba(0, 0, 0, 0.7)), url('{{ $post->image ? Storage::url($post->image) : "https://images.unsplash.com/photo-1505373877841-8d25f7d46678?w=1600&h=900&fit=crop" }}');
            background-size: cover;
            background-position: center;
            color: white;
            text-align: center;
        }

        .post-meta {
            margin-bottom: 1rem;
            font-size: 0.9rem;
            text-transform: uppercase;
            letter-spacing: 1px;
        }

        .post-content {
            font-size: 1.1rem;
            line-height: 1.8;
            color: var(--gray-800);
            max-width: 800px;
            margin: 0 auto;
            background: white;
            padding: 4rem;
            margin-top: -3rem;
            border-radius: var(--radius-lg);
            box-shadow: 0 4px 30px rgba(0, 0, 0, 0.1);
            position: relative;
            z-index: 10;
        }

        .post-content h2,
        .post-content h3 {
            margin-top: 2rem;
            margin-bottom: 1rem;
            color: var(--gray-900);
        }

        .post-content p {
            margin-bottom: 1.5rem;
        }

        .share-links {
            margin-top: 3rem;
            padding-top: 2rem;
            border-top: 1px solid var(--gray-200);
            text-align: center;
        }

        .related-posts {
            background-color: var(--gray-50);
            padding: 4rem 0;
        }
    </style>
@endpush

@section('content')
    <article>
        <header class="post-header">
            <div class="container">
                <div class="post-meta">
                    @if($post->category)
                        <span style="color: var(--gold);">{{ $post->category->name }}</span>
                    @endif
                    <span style="margin: 0 10px;">|</span>
                    <span>{{ $post->published_at ? $post->published_at->format('M d, Y') : 'Draft' }}</span>
                </div>
                <h1 style="font-size: 3rem; max-width: 900px; margin: 0 auto;">{{ $post->title }}</h1>
            </div>
        </header>

        <section style="padding-bottom: 4rem; background: var(--gray-50);">
            <div class="container">
                <div class="post-content">
                    {!! $post->content !!}

                    <div class="share-links">
                        <p style="font-weight: 600; margin-bottom: 1rem;">Share this post:</p>
                        <div class="social-links" style="justify-content: center; display: flex; gap: 1rem;">
                            <!-- Add dynamic sharing links here if needed -->
                            <a href="#" class="social-link"><i class="fab fa-facebook-f"></i></a>
                            <a href="#" class="social-link"><i class="fab fa-twitter"></i></a>
                            <a href="#" class="social-link"><i class="fab fa-linkedin-in"></i></a>
                        </div>
                    </div>
                </div>
            </div>
        </section>
    </article>

    @if($relatedPosts->count() > 0)
        <section class="related-posts">
            <div class="container">
                <h3 style="text-align: center; margin-bottom: 3rem;">You Might Also Like</h3>
                <div class="grid"
                    style="display: grid; grid-template-columns: repeat(auto-fit, minmax(300px, 1fr)); gap: 2rem;">
                    @foreach($relatedPosts as $related)
                        <div
                            style="background: white; border-radius: 8px; overflow: hidden; box-shadow: 0 2px 10px rgba(0,0,0,0.05);">
                            <div style="height: 180px; overflow: hidden;">
                                <img src="{{ $related->image ? Storage::url($related->image) : 'https://images.unsplash.com/photo-1505373877841-8d25f7d46678?w=800&h=600&fit=crop' }}"
                                    alt="{{ $related->title }}" style="width: 100%; height: 100%; object-fit: cover;">
                            </div>
                            <div style="padding: 1.5rem;">
                                <h4 style="margin-bottom: 0.5rem;"><a href="{{ route('blog.show', $related->slug) }}"
                                        style="color: inherit; text-decoration: none;">{{ $related->title }}</a></h4>
                                <a href="{{ route('blog.show', $related->slug) }}"
                                    style="color: var(--primary-600); font-weight: 600; font-size: 0.9rem; text-decoration: none;">Read
                                    More</a>
                            </div>
                        </div>
                    @endforeach
                </div>
            </div>
        </section>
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