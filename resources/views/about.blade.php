@extends('layouts.app')

@section('title', 'About Us - MG Events')
@section('meta_description', 'Learn about MG Events - Pakistan\'s premier event management company with 15+ years of experience creating unforgettable events across Karachi, Lahore, and Islamabad.')

@section('content')
    <!-- Page Header -->
    <section class="page-header">
        <div class="container">
            <h1>About MG Events</h1>
            <p>Creating Unforgettable Experiences Since 2009</p>
            <nav class="breadcrumb">
                <a href="{{ route('home') }}">Home</a>
                <span>/</span>
                <span>About Us</span>
            </nav>
        </div>
    </section>

    <!-- Our Story Section -->
    <section class="our-story section-padding">
        <div class="container">
            <div class="story-content">
                <div class="story-text">
                    <span class="section-badge">Our Story</span>
                    <h2>Transforming Visions Into Reality</h2>
                    <p>Founded in 2009, MG Events has grown from a small startup to Pakistan's most trusted event management
                        company. Our journey began with a simple vision: to create extraordinary experiences that leave
                        lasting impressions.</p>
                    <p>Over the past 15 years, we've had the privilege of planning and executing over 500 events across
                        Pakistan, from intimate gatherings to grand celebrations with thousands of attendees. Our success is
                        built on a foundation of creativity, professionalism, and an unwavering commitment to excellence.
                    </p>
                    <p>Today, with offices in Karachi, Lahore, and Islamabad, we continue to push the boundaries of what's
                        possible in event management, combining traditional values with innovative approaches to create
                        truly memorable experiences.</p>
                </div>
                <div class="story-image">
                    <img src="https://images.unsplash.com/photo-1511578314322-379afb476865?w=800&h=600&fit=crop"
                        alt="MG Events Team">
                </div>
            </div>
        </div>
    </section>

    <!-- Mission & Vision -->
    <section class="mission-vision section-padding bg-light">
        <div class="container">
            <div class="mv-grid">
                <div class="mv-card">
                    <div class="mv-icon">
                        <i class="fas fa-bullseye"></i>
                    </div>
                    <h3>Our Mission</h3>
                    <p>To deliver exceptional event experiences that exceed expectations through innovative planning,
                        meticulous execution, and personalized service. We strive to make every event a memorable
                        celebration that reflects our clients' unique vision and values.</p>
                </div>
                <div class="mv-card">
                    <div class="mv-icon">
                        <i class="fas fa-eye"></i>
                    </div>
                    <h3>Our Vision</h3>
                    <p>To be Pakistan's leading event management company, recognized for our creativity, professionalism,
                        and ability to transform ordinary events into extraordinary experiences. We aim to set new standards
                        in the industry through continuous innovation and excellence.</p>
                </div>
            </div>
        </div>
    </section>

    <!-- Core Values -->
    <section class="core-values section-padding">
        <div class="container">
            <div class="section-header">
                <span class="section-badge">Our Values</span>
                <h2>What We Stand For</h2>
                <p>The principles that guide everything we do</p>
            </div>

            <div class="values-grid">
                <div class="value-card">
                    <div class="value-icon">
                        <i class="fas fa-star"></i>
                    </div>
                    <h3>Excellence</h3>
                    <p>We pursue perfection in every detail, ensuring the highest quality in all our services.</p>
                </div>
                <div class="value-card">
                    <div class="value-icon">
                        <i class="fas fa-lightbulb"></i>
                    </div>
                    <h3>Innovation</h3>
                    <p>We embrace creativity and new ideas to deliver unique and memorable experiences.</p>
                </div>
                <div class="value-card">
                    <div class="value-icon">
                        <i class="fas fa-handshake"></i>
                    </div>
                    <h3>Integrity</h3>
                    <p>We operate with honesty, transparency, and ethical practices in all our dealings.</p>
                </div>
                <div class="value-card">
                    <div class="value-icon">
                        <i class="fas fa-heart"></i>
                    </div>
                    <h3>Passion</h3>
                    <p>We love what we do and bring enthusiasm and dedication to every project.</p>
                </div>
                <div class="value-card">
                    <div class="value-icon">
                        <i class="fas fa-users"></i>
                    </div>
                    <h3>Collaboration</h3>
                    <p>We work closely with clients and partners to achieve shared goals and success.</p>
                </div>
                <div class="value-card">
                    <div class="value-icon">
                        <i class="fas fa-trophy"></i>
                    </div>
                    <h3>Results</h3>
                    <p>We focus on delivering measurable outcomes that exceed expectations.</p>
                </div>
            </div>
        </div>
    </section>

    <!-- Full Team Section -->
    <section class="full-team section-padding bg-light">
        <div class="container">
            <div class="section-header">
                <span class="section-badge">Our Team</span>
                <h2>Meet The Experts Behind Your Success</h2>
                <p>A dedicated team of professionals passionate about creating unforgettable events</p>
            </div>

            <div class="team-grid-full">
                @forelse($team_members as $member)
                    <div class="team-member-full">
                        <div class="team-photo">
                            <img src="{{ $member->image ? Storage::url($member->image) : 'https://i.pravatar.cc/400?img=' . rand(1, 70) }}"
                                alt="{{ $member->name }}">
                            <div class="team-overlay">
                                <div class="team-social">
                                    @if($member->linkedin)
                                        <a href="{{ $member->linkedin }}" target="_blank"><i class="fab fa-linkedin"></i></a>
                                    @endif
                                    @if($member->twitter)
                                        <a href="{{ $member->twitter }}" target="_blank"><i class="fab fa-twitter"></i></a>
                                    @endif
                                    @if($member->email)
                                        <a href="mailto:{{ $member->email }}"><i class="fas fa-envelope"></i></a>
                                    @endif
                                </div>
                            </div>
                        </div>
                        <div class="team-info">
                            <h3>{{ $member->name }}</h3>
                            <p class="team-role">{{ $member->role }}</p>
                            @if($member->bio)
                                <p class="team-bio">{{ $member->bio }}</p>
                            @endif
                        </div>
                    </div>
                @empty
                    <div class="col-12 text-center">
                        <p>Our team is growing! Check back soon.</p>
                    </div>
                @endforelse
            </div>
        </div>
    </section>

    <!-- CTA Section -->
    <section class="cta">
        <div class="container">
            <h2>Ready to Work With Us?</h2>
            <p>Let's create something amazing together</p>
            <div class="hero-buttons">
                <a href="{{ route('quote') }}" class="btn btn-secondary">Get Free Quote</a>
                <a href="{{ route('contact') }}" class="btn btn-outline">Contact Us</a>
            </div>
        </div>
    </section>

@endsection