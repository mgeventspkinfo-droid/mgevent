@extends('layouts.app')

@section('title', 'MG Events - Premier Event Management Company in Pakistan | Karachi, Lahore, Islamabad')
@section('meta_description', 'Transform your events into unforgettable experiences with MG Events. Leading event management company in Pakistan specializing in corporate events, weddings, and catering services.')
@section('meta_keywords', 'event management pakistan, wedding planner karachi, corporate events lahore, event organizers islamabad, catering services pakistan')

@push('styles')
    <link rel="stylesheet" href="{{ asset('css/home.css') }}">
@endpush

@section('content')

    <!-- Hero Section with Video Background -->
    <section class="hero">
        <!-- Video Background -->
        <div class="hero-video-container">
            <video autoplay muted loop playsinline class="hero-video">
                <source src="{{ asset('videos/MGEventsfinal.mp4') }}" type="video/mp4">
            </video>
            <div class="hero-video-overlay"></div>
        </div>

        <div class="container">
            <div class="hero-content">
                <div class="hero-badge">
                    <i class="fas fa-star"></i>
                    <span>Pakistan's #1 Event Management Company</span>
                </div>

                <h1>
                    Creating <span class="highlight">Unforgettable</span><br>
                    Moments That Last Forever
                </h1>

                <p>
                    From corporate excellence to wedding magic, we transform your vision into extraordinary experiences
                    across Karachi, Lahore, and Islamabad.
                </p>

                <div class="hero-buttons">
                    <a href="{{ route('quote') }}" class="btn btn-secondary">Get Free Quote</a>
                    <a href="{{ route('portfolio') }}" class="btn btn-outline">View Our Work</a>
                </div>
            </div>
        </div>
    </section>


    <!-- Services Section -->
    <section class="services fade-in">
        <div class="container">
            <div class="section-header">
                <span class="section-badge">Our Services</span>
                <h2 class="section-title">Exceptional Event Solutions</h2>
                <p class="section-description">
                    From concept to execution, we deliver world-class event management services tailored to your unique
                    needs and vision.
                </p>
            </div>

            <div class="services-grid">
                @foreach($services as $service)
                    <div class="service-card">
                        @if($service->image)
                            <div class="service-image">
                                <img src="{{ Storage::disk('public')->url($service->image) }}" alt="{{ $service->title }}">
                            </div>
                        @else
                            <div class="service-icon">
                                <i class="{{ $service->icon ?? 'fas fa-star' }}"></i>
                            </div>
                        @endif
                        <h3>{{ $service->title }}</h3>
                        <p>
                            {{ Str::limit(strip_tags($service->description), 100) }}
                        </p>
                        <a href="{{ route('services.show', $service->slug) }}" class="service-link">
                            Learn More <i class="fas fa-arrow-right"></i>
                        </a>
                    </div>
                @endforeach
            </div>
        </div>
    </section>



    <!-- Video Showcase Section -->
    @if($video)
        <section class="video-section fade-in">
            <div class="container">
                <div class="video-content">
                    <div class="video-text">
                        <span class="section-badge">Watch Our Story</span>
                        <h2>Creating Memories That Last Forever</h2>
                        <p>{{ strip_tags($video->description) ?: 'Discover how we transform ordinary events into extraordinary experiences. Watch our journey of bringing dreams to life across Pakistan.' }}
                        </p>
                        <a href="{{ route('about') }}" class="btn btn-primary">Learn More About Us</a>
                    </div>
                    <div class="video-player">
                        <div class="video-placeholder"
                            style="position: relative; padding-bottom: 56.25%; height: 0; overflow: hidden; border-radius: 15px;">
                            @php
                                // Extract YouTube video ID
                                preg_match('/(?:youtube\.com\/(?:[^\/]+\/.+\/|(?:v|e(?:mbed)?)\/|.*[?&]v=)|youtu\.be\/)([^"&?\/\s]{11})/', $video->video_url, $matches);
                                $videoId = $matches[1] ?? '';
                            @endphp

                            @if($videoId)
                                <iframe
                                    style="position: absolute; top: 0; left: 0; width: 100%; height: 100%; border: none; border-radius: 15px;"
                                    src="https://www.youtube.com/embed/{{ $videoId }}" title="{{ $video->title }}" frameborder="0"
                                    allow="accelerometer; autoplay; clipboard-write; encrypted-media; gyroscope; picture-in-picture"
                                    allowfullscreen>
                                </iframe>
                            @else
                                <div class="play-button">
                                    <i class="fas fa-play"></i>
                                </div>
                                <img src="{{ $video->thumbnail ? Storage::url($video->thumbnail) : 'https://images.unsplash.com/photo-1492684223066-81342ee5ff30?w=800&h=600&fit=crop' }}"
                                    alt="{{ $video->title }}">
                            @endif
                        </div>
                    </div>
                </div>
            </div>
        </section>
    @endif

    <!-- Portfolio Section -->
    <section class="portfolio fade-in">
        <div class="container">
            <div class="section-header">
                <span class="section-badge">Our Portfolio</span>
                <h2 class="section-title">Recent Events & Celebrations</h2>
                <p class="section-description">
                    Explore our stunning portfolio of successful events that showcase our creativity, attention to detail,
                    and commitment to excellence.
                </p>
            </div>

            <div class="portfolio-grid">
                @foreach($projects as $project)
                    <div class="portfolio-item">
                        <img src="{{ $project->image ? Storage::disk('public')->url($project->image) : 'https://images.unsplash.com/photo-1511795409834-ef04bbd61622?w=800&h=600&fit=crop' }}"
                            alt="{{ $project->title }}">
                        <div class="portfolio-overlay">
                            <span class="portfolio-category">{{ $project->category }}</span>
                            <h3 class="portfolio-title">{{ $project->title }}</h3>
                            <p class="portfolio-description">{{ Str::limit(strip_tags($project->description), 80) }}</p>
                        </div>
                    </div>
                @endforeach
            </div>

            <div class="text-center mt-12">
                <a href="{{ route('portfolio') }}" class="btn btn-primary">View Full Portfolio</a>
            </div>
        </div>
    </section>

    <!-- Why Choose Us Section -->
    <section class="why-choose-us fade-in">
        <div class="container">
            <div class="section-header">
                <span class="section-badge">Why Choose Us</span>
                <h2 class="section-title">What Makes Us Different</h2>
                <p class="section-description">
                    We don't just plan events; we create experiences that resonate with your audience and exceed your
                    expectations.
                </p>
            </div>

            <div class="features-grid">
                <!-- Feature 1 -->
                <div class="feature-card">
                    <div class="feature-image">
                        <img src="{{ Storage::url('features/why-1.jpg') }}" alt="Creative Excellence">
                    </div>
                    <div class="feature-content">
                        <div class="feature-icon-overlay">
                            <i class="fas fa-lightbulb"></i>
                        </div>
                        <h3>Creative Excellence</h3>
                        <p>Innovative concepts and unique themes that make your event stand out from the crowd.</p>
                    </div>
                </div>

                <!-- Feature 2 -->
                <div class="feature-card">
                    <div class="feature-image">
                        <img src="{{ Storage::url('features/why-2.jpg') }}" alt="Expert Team">
                    </div>
                    <div class="feature-content">
                        <div class="feature-icon-overlay">
                            <i class="fas fa-users-cog"></i>
                        </div>
                        <h3>Expert Team</h3>
                        <p>Experienced professionals dedicated to bringing your vision to life with precision and care.</p>
                    </div>
                </div>

                <!-- Feature 3 -->
                <div class="feature-card">
                    <div class="feature-image">
                        <img src="{{ Storage::url('features/why-3.jpg') }}" alt="On-Time Delivery">
                    </div>
                    <div class="feature-content">
                        <div class="feature-icon-overlay">
                            <i class="fas fa-clock"></i>
                        </div>
                        <h3>On-Time Delivery</h3>
                        <p>Meticulous planning and execution ensuring your event runs smoothly and on schedule.</p>
                    </div>
                </div>

                <!-- Feature 4 -->
                <div class="feature-card">
                    <div class="feature-image">
                        <img src="{{ Storage::url('features/why-4.png') }}" alt="Value for Money">
                    </div>
                    <div class="feature-content">
                        <div class="feature-icon-overlay">
                            <i class="fas fa-dollar-sign"></i>
                        </div>
                        <h3>Value for Money</h3>
                        <p>Competitive pricing without compromising on quality, delivering maximum value for your
                            investment.</p>
                    </div>
                </div>

                <!-- Feature 5 -->
                <div class="feature-card">
                    <div class="feature-image">
                        <img src="{{ Storage::url('features/why-5.jpg') }}" alt="24/7 Support">
                    </div>
                    <div class="feature-content">
                        <div class="feature-icon-overlay">
                            <i class="fas fa-headset"></i>
                        </div>
                        <h3>24/7 Support</h3>
                        <p>Round-the-clock assistance and support throughout your event planning journey.</p>
                    </div>
                </div>

                <!-- Feature 6 -->
                <div class="feature-card">
                    <div class="feature-image">
                        <img src="{{ Storage::url('features/why-6.jpg') }}" alt="Trusted & Reliable">
                    </div>
                    <div class="feature-content">
                        <div class="feature-icon-overlay">
                            <i class="fas fa-shield-alt"></i>
                        </div>
                        <h3>Trusted & Reliable</h3>
                        <p>16+ years of proven track record with 700+ satisfied clients across Pakistan.</p>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- Our Process Section -->
    <section class="our-process fade-in">
        <div class="container">
            <div class="section-header">
                <span class="section-badge">Our Process</span>
                <h2 class="section-title">How We Work</h2>
                <p class="section-description">
                    A streamlined, transparent process designed to make your event planning journey smooth and stress-free.
                </p>
            </div>

            <div class="process-timeline">
                <!-- Step 1 -->
                <div class="process-step">
                    <div class="process-image">
                        <img src="{{ Storage::url('process/step-1.jpg') }}" alt="Initial Consultation">
                        <div class="process-number">01</div>
                    </div>
                    <div class="process-content">
                        <div class="process-icon">
                            <i class="fas fa-comments"></i>
                        </div>
                        <h3>Initial Consultation</h3>
                        <p>We meet to understand your vision, requirements, budget, and expectations for your event.</p>
                    </div>
                </div>

                <!-- Step 2 -->
                <div class="process-step">
                    <div class="process-image">
                        <img src="{{ Storage::url('process/step-2.jpg') }}" alt="Concept & Planning">
                        <div class="process-number">02</div>
                    </div>
                    <div class="process-content">
                        <div class="process-icon">
                            <i class="fas fa-pencil-ruler"></i>
                        </div>
                        <h3>Concept & Planning</h3>
                        <p>Our creative team develops unique concepts and detailed plans tailored to your needs.</p>
                    </div>
                </div>

                <!-- Step 3 -->
                <div class="process-step">
                    <div class="process-image">
                        <img src="{{ Storage::url('process/step-3.jpg') }}" alt="Proposal & Agreement">
                        <div class="process-number">03</div>
                    </div>
                    <div class="process-content">
                        <div class="process-icon">
                            <i class="fas fa-file-contract"></i>
                        </div>
                        <h3>Proposal & Agreement</h3>
                        <p>We present a comprehensive proposal with transparent pricing and finalize the agreement.</p>
                    </div>
                </div>

                <!-- Step 4 -->
                <div class="process-step">
                    <div class="process-image">
                        <img src="{{ Storage::url('process/step-4.jpg') }}" alt="Detailed Execution">
                        <div class="process-number">04</div>
                    </div>
                    <div class="process-content">
                        <div class="process-icon">
                            <i class="fas fa-tasks"></i>
                        </div>
                        <h3>Detailed Execution</h3>
                        <p>We coordinate all vendors, manage logistics, and handle every detail of your event.</p>
                    </div>
                </div>

                <!-- Step 5 -->
                <div class="process-step">
                    <div class="process-image">
                        <img src="{{ Storage::url('process/step-5.jpg') }}" alt="Event Day Magic">
                        <div class="process-number">05</div>
                    </div>
                    <div class="process-content">
                        <div class="process-icon">
                            <i class="fas fa-star"></i>
                        </div>
                        <h3>Event Day Magic</h3>
                        <p>Our team ensures flawless execution on the day, so you can enjoy your special moment.</p>
                    </div>
                </div>

                <!-- Step 6 -->
                <div class="process-step">
                    <div class="process-image">
                        <img src="{{ Storage::url('process/step-6.jpg') }}" alt="Follow-Up">
                        <div class="process-number">06</div>
                    </div>
                    <div class="process-content">
                        <div class="process-icon">
                            <i class="fas fa-heart"></i>
                        </div>
                        <h3>Follow-Up</h3>
                        <p>We gather feedback and ensure complete satisfaction with our services.</p>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- Blog Preview Section -->
    <section class="blog-preview fade-in">
        <div class="container">
            <div class="section-header">
                <span class="section-badge">Latest Insights</span>
                <h2 class="section-title">From Our Blog</h2>
                <p class="section-description">
                    Expert tips, trends, and inspiration for your next event.
                </p>
            </div>

            <div class="blog-grid">
                <!-- Blog Post 1 -->
                <article class="blog-card">
                    <div class="blog-image">
                        <img src="https://images.unsplash.com/photo-1540575467063-178a50c2df87?w=600&h=400&fit=crop"
                            alt="Event Planning Tips">
                        <div class="blog-category">Planning Tips</div>
                    </div>
                    <div class="blog-content">
                        <div class="blog-meta">
                            <span><i class="fas fa-calendar"></i> Dec 5, 2024</span>
                            <span><i class="fas fa-clock"></i> 5 min read</span>
                        </div>
                        <h3>10 Essential Tips for Planning a Successful Corporate Event</h3>
                        <p>Discover the key strategies that make corporate events memorable and impactful for your
                            business...</p>
                        <a href="#" class="blog-link">Read More <i class="fas fa-arrow-right"></i></a>
                    </div>
                </article>

                <!-- Blog Post 2 -->
                <article class="blog-card">
                    <div class="blog-image">
                        <img src="https://images.unsplash.com/photo-1519225421980-715cb0215aed?w=600&h=400&fit=crop"
                            alt="Wedding Trends">
                        <div class="blog-category">Wedding Trends</div>
                    </div>
                    <div class="blog-content">
                        <div class="blog-meta">
                            <span><i class="fas fa-calendar"></i> Dec 3, 2024</span>
                            <span><i class="fas fa-clock"></i> 7 min read</span>
                        </div>
                        <h3>Top Wedding Trends in Pakistan for 2025</h3>
                        <p>Stay ahead with the latest wedding trends that are taking Pakistan by storm this year...</p>
                        <a href="#" class="blog-link">Read More <i class="fas fa-arrow-right"></i></a>
                    </div>
                </article>

                <!-- Blog Post 3 -->
                <article class="blog-card">
                    <div class="blog-image">
                        <img src="https://images.unsplash.com/photo-1556761175-5973dc0f32e7?w=600&h=400&fit=crop"
                            alt="Budget Planning">
                        <div class="blog-category">Budget Guide</div>
                    </div>
                    <div class="blog-content">
                        <div class="blog-meta">
                            <span><i class="fas fa-calendar"></i> Dec 1, 2024</span>
                            <span><i class="fas fa-clock"></i> 6 min read</span>
                        </div>
                        <h3>How to Plan an Amazing Event on a Budget</h3>
                        <p>Learn expert tips to create stunning events without breaking the bank...</p>
                        <a href="#" class="blog-link">Read More <i class="fas fa-arrow-right"></i></a>
                    </div>
                </article>
            </div>

            <div class="text-center mt-12">
                <a href="{{ route('blog') }}" class="btn btn-outline">View All Articles</a>
            </div>
        </div>
    </section>

    <!-- Cities We Serve Section -->
    <section class="cities-section fade-in">
        <div class="container">
            <div class="section-header">
                <span class="section-badge">Where We Operate</span>
                <h2 class="section-title">Cities We Serve</h2>
                <p class="section-description">
                    Bringing world-class event management services to major cities across Pakistan.
                </p>
            </div>

            <div class="cities-grid">
                @forelse($cities as $city)
                    <div class="city-card">
                        <div class="city-image">
                            <img src="{{ $city->image ? Storage::url($city->image) : 'https://images.unsplash.com/photo-1580837119756-563d608dd119?w=600&h=400&fit=crop' }}"
                                alt="{{ $city->name }}">
                            <div class="city-overlay">
                                <div class="city-icon">
                                    <i class="fas fa-map-marker-alt"></i>
                                </div>
                            </div>
                        </div>
                        <div class="city-content">
                            <h3>{{ $city->name }}</h3>
                            <p>{{ $city->description }}</p>
                            <ul class="city-features">
                                <li><i class="fas fa-check"></i> {{ $city->office_type }}</li>
                                <li><i class="fas fa-check"></i> {{ $city->events_completed }}+ Events Completed</li>
                                @if($city->features && is_array($city->features))
                                    @foreach(array_slice($city->features, 0, 1) as $feature)
                                        <li><i class="fas fa-check"></i> {{ $feature }}</li>
                                    @endforeach
                                @endif
                            </ul>
                            <a href="{{ route('contact') }}" class="city-link">Explore {{ $city->name }} Events <i
                                    class="fas fa-arrow-right"></i></a>
                        </div>
                    </div>
                @empty
                    <!-- Default cities if none in database -->
                    <div class="city-card">
                        <div class="city-image">
                            <img src="https://images.unsplash.com/photo-1580837119756-563d608dd119?w=600&h=400&fit=crop"
                                alt="Karachi">
                            <div class="city-overlay">
                                <div class="city-icon">
                                    <i class="fas fa-map-marker-alt"></i>
                                </div>
                            </div>
                        </div>
                        <div class="city-content">
                            <h3>Karachi</h3>
                            <p>Pakistan's largest city and commercial hub</p>
                            <ul class="city-features">
                                <li><i class="fas fa-check"></i> Main Office</li>
                                <li><i class="fas fa-check"></i> 200+ Events Completed</li>
                                <li><i class="fas fa-check"></i> Premium Venues</li>
                            </ul>
                            <a href="{{ route('contact') }}" class="city-link">Explore Karachi Events <i
                                    class="fas fa-arrow-right"></i></a>
                        </div>
                    </div>
                @endforelse
            </div>
        </div>
    </section>

    <!-- Team Preview Section -->
    <section class="team-preview fade-in">
        <div class="container">
            <div class="section-header">
                <span class="section-badge">Our Team</span>
                <h2 class="section-title">Meet The Experts</h2>
                <p class="section-description">
                    Our passionate team of event professionals brings creativity, expertise, and dedication to every
                    project.
                </p>
            </div>

            <div class="team-grid">
                @forelse($team_members->take(4) as $member)
                    <div class="team-member">
                        <div class="team-photo">
                            <img src="{{ $member->image ? Storage::url($member->image) : 'https://i.pravatar.cc/400?img=33' }}"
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
                                <p class="team-bio">{{ Str::limit($member->bio, 60) }}</p>
                            @endif
                        </div>
                    </div>
                @empty
                    <!-- Default team members if none in database -->
                    <div class="team-member">
                        <div class="team-photo">
                            <img src="https://i.pravatar.cc/400?img=33" alt="Team Member">
                            <div class="team-overlay">
                                <div class="team-social">
                                    <a href="#"><i class="fab fa-linkedin"></i></a>
                                    <a href="#"><i class="fab fa-twitter"></i></a>
                                    <a href="#"><i class="fas fa-envelope"></i></a>
                                </div>
                            </div>
                        </div>
                        <div class="team-info">
                            <h3>Sarah Ahmed</h3>
                            <p class="team-role">Chief Event Officer</p>
                            <p class="team-bio">15+ years of experience in luxury event management</p>
                        </div>
                    </div>
                @endforelse
            </div>

            <div class="text-center mt-12">
                <a href="{{ route('about') }}" class="btn btn-primary">Meet Our Full Team</a>
            </div>
        </div>
    </section>

    <!-- Award Section -->
    <section class="award-section fade-in"
        style="background: linear-gradient(135deg, #1a1a1a 0%, #2d2d2d 100%); padding: 80px 0; position: relative; overflow: hidden;">
        <div class="container" style="position: relative; z-index: 2;">
            <div style="max-width: 900px; margin: 0 auto; text-align: center;">
                <div
                    style="display: inline-block; background: linear-gradient(135deg, #d4af37, #f4d03f); padding: 8px 20px; border-radius: 30px; margin-bottom: 20px;">
                    <span
                        style="color: #1a1a1a; font-weight: 600; font-size: 14px; text-transform: uppercase; letter-spacing: 1px;">Award
                        Winner</span>
                </div>

                <h2 style="color: #fff; font-size: 42px; margin-bottom: 20px; font-weight: 700;">
                    Best Event Planner Award Winner
                </h2>

                <p style="color: #d4d4d4; font-size: 18px; line-height: 1.8; margin-bottom: 40px;">
                    MG Events is proudly honored with the <strong style="color: #d4af37;">Best Event Planner Award</strong>,
                    recognizing our excellence, creativity, and commitment to delivering premium events across Pakistan.
                    Trusted by leading brands and prestigious venues, we specialize in weddings, corporate events, brand
                    activations, and luxury celebrations with flawless execution from concept to completion.
                </p>

                <div style="display: flex; justify-content: center; gap: 40px; flex-wrap: wrap; margin-top: 50px;">
                    <div style="text-align: center;">
                        <div
                            style="width: 80px; height: 80px; background: linear-gradient(135deg, #d4af37, #f4d03f); border-radius: 50%; display: flex; align-items: center; justify-content: center; margin: 0 auto 15px;">
                            <i class="fas fa-award" style="font-size: 36px; color: #1a1a1a;"></i>
                        </div>
                        <h4 style="color: #d4af37; font-size: 16px; font-weight: 600;">Award Winning</h4>
                        <p style="color: #b0b0b0; font-size: 14px;">Industry Recognition</p>
                    </div>

                    <div style="text-align: center;">
                        <div
                            style="width: 80px; height: 80px; background: linear-gradient(135deg, #d4af37, #f4d03f); border-radius: 50%; display: flex; align-items: center; justify-content: center; margin: 0 auto 15px;">
                            <i class="fas fa-star" style="font-size: 36px; color: #1a1a1a;"></i>
                        </div>
                        <h4 style="color: #d4af37; font-size: 16px; font-weight: 600;">Premium Quality</h4>
                        <p style="color: #b0b0b0; font-size: 14px;">Exceptional Service</p>
                    </div>

                    <div style="text-align: center;">
                        <div
                            style="width: 80px; height: 80px; background: linear-gradient(135deg, #d4af37, #f4d03f); border-radius: 50%; display: flex; align-items: center; justify-content: center; margin: 0 auto 15px;">
                            <i class="fas fa-crown" style="font-size: 36px; color: #1a1a1a;"></i>
                        </div>
                        <h4 style="color: #d4af37; font-size: 16px; font-weight: 600;">Luxury Events</h4>
                        <p style="color: #b0b0b0; font-size: 14px;">Unforgettable Moments</p>
                    </div>
                </div>
            </div>
        </div>

        <!-- Decorative Elements -->
        <div
            style="position: absolute; top: -50px; right: -50px; width: 200px; height: 200px; background: radial-gradient(circle, rgba(212,175,55,0.1) 0%, transparent 70%); border-radius: 50%;">
        </div>
        <div
            style="position: absolute; bottom: -80px; left: -80px; width: 300px; height: 300px; background: radial-gradient(circle, rgba(212,175,55,0.08) 0%, transparent 70%); border-radius: 50%;">
        </div>
    </section>

    <!-- Success Metrics Section -->
    <section class="success-metrics fade-in">
        <div class="container">
            <div class="metrics-content">
                <div class="metrics-text">
                    <span class="section-badge">Our Achievements</span>
                    <h2>Award-Winning Excellence in Every Event</h2>
                    <p>Recognized as Pakistan's premier event management company with an outstanding track record of
                        delivering exceptional experiences that exceed expectations.</p>
                </div>
                <div class="metrics-grid">
                    <div class="metric-item">
                        <div class="metric-value counter" data-target="700">0</div>
                        <div class="metric-suffix">+</div>
                        <div class="metric-label">Events Completed</div>
                    </div>
                    <div class="metric-item">
                        <div class="metric-value counter" data-target="16">0</div>
                        <div class="metric-suffix">+</div>
                        <div class="metric-label">Years Experience</div>
                    </div>
                    <div class="metric-item">
                        <div class="metric-value counter" data-target="50">0</div>
                        <div class="metric-suffix">+</div>
                        <div class="metric-label">Expert Team</div>
                    </div>
                    <div class="metric-item">
                        <div class="metric-value counter" data-target="100">0</div>
                        <div class="metric-suffix">%</div>
                        <div class="metric-label">Client Satisfaction</div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- Board Members Section -->
    <section class="board-members fade-in" style="padding: 80px 0; background: #f9f9f9;">
        <div class="container">
            <div class="section-header" style="text-align: center; margin-bottom: 60px;">
                <span class="section-badge"
                    style="display: inline-block; background: linear-gradient(135deg, #d4af37, #f4d03f); color: #1a1a1a; padding: 8px 20px; border-radius: 30px; font-weight: 600; font-size: 14px; text-transform: uppercase; letter-spacing: 1px; margin-bottom: 15px;">Leadership</span>
                <h2 class="section-title" style="font-size: 42px; margin-bottom: 15px; font-weight: 700; color: #1a1a1a;">
                    Meet Our Board Members</h2>
                <p class="section-description" style="color: #666; font-size: 18px; max-width: 700px; margin: 0 auto;">
                    Led by visionary leaders with decades of combined experience in event management and hospitality.
                </p>
            </div>

            <div
                style="display: grid; grid-template-columns: repeat(auto-fit, minmax(300px, 1fr)); gap: 40px; max-width: 800px; margin: 0 auto;">
                <!-- CEO Card -->
                <div
                    style="background: #fff; border-radius: 15px; padding: 40px; text-align: center; box-shadow: 0 10px 40px rgba(0,0,0,0.08); transition: transform 0.3s ease, box-shadow 0.3s ease; position: relative; overflow: hidden;">
                    <div
                        style="position: absolute; top: 0; left: 0; right: 0; height: 5px; background: linear-gradient(90deg, #d4af37, #f4d03f);">
                    </div>

                    <div
                        style="width: 120px; height: 120px; margin: 0 auto 25px; border-radius: 50%; background: linear-gradient(135deg, #d4af37, #f4d03f); padding: 5px;">
                        <div
                            style="width: 100%; height: 100%; border-radius: 50%; background: #fff; display: flex; align-items: center; justify-content: center; overflow: hidden;">
                            <img src="{{ asset('images/team/sherry.png') }}" alt="CEO Sherry"
                                style="width: 100%; height: 100%; object-fit: cover;">
                        </div>
                    </div>

                    <span
                        style="display: inline-block; background: #f0f0f0; color: #d4af37; padding: 6px 16px; border-radius: 20px; font-size: 12px; font-weight: 600; text-transform: uppercase; letter-spacing: 1px; margin-bottom: 15px;">CEO</span>

                    <h3 style="font-size: 24px; font-weight: 700; color: #1a1a1a; margin-bottom: 10px;">Sherry</h3>
                    <p style="color: #888; font-size: 14px; margin-bottom: 25px; line-height: 1.6;">Leading MG Events with
                        vision and excellence</p>

                    <a href="https://wa.me/923217654321" target="_blank"
                        style="display: inline-flex; align-items: center; gap: 10px; background: #25D366; color: #fff; padding: 12px 28px; border-radius: 30px; text-decoration: none; font-weight: 600; font-size: 14px; transition: all 0.3s ease;">
                        <i class="fab fa-whatsapp" style="font-size: 20px;"></i>
                        WhatsApp
                    </a>
                </div>

                <!-- Director Card -->
                <div
                    style="background: #fff; border-radius: 15px; padding: 40px; text-align: center; box-shadow: 0 10px 40px rgba(0,0,0,0.08); transition: transform 0.3s ease, box-shadow 0.3s ease; position: relative; overflow: hidden;">
                    <div
                        style="position: absolute; top: 0; left: 0; right: 0; height: 5px; background: linear-gradient(90deg, #d4af37, #f4d03f);">
                    </div>

                    <div
                        style="width: 120px; height: 120px; margin: 0 auto 25px; border-radius: 50%; background: linear-gradient(135deg, #d4af37, #f4d03f); padding: 5px;">
                        <div
                            style="width: 100%; height: 100%; border-radius: 50%; background: #fff; display: flex; align-items: center; justify-content: center;">
                            <i class="fas fa-user-shield" style="font-size: 48px; color: #d4af37;"></i>
                        </div>
                    </div>

                    <span
                        style="display: inline-block; background: #f0f0f0; color: #d4af37; padding: 6px 16px; border-radius: 20px; font-size: 12px; font-weight: 600; text-transform: uppercase; letter-spacing: 1px; margin-bottom: 15px;">Director</span>

                    <h3 style="font-size: 24px; font-weight: 700; color: #1a1a1a; margin-bottom: 10px;">Shani</h3>
                    <p style="color: #888; font-size: 14px; margin-bottom: 25px; line-height: 1.6;">Driving innovation and
                        operational excellence</p>

                    <a href="https://wa.me/923001234567" target="_blank"
                        style="display: inline-flex; align-items: center; gap: 10px; background: #25D366; color: #fff; padding: 12px 28px; border-radius: 30px; text-decoration: none; font-weight: 600; font-size: 14px; transition: all 0.3s ease;">
                        <i class="fab fa-whatsapp" style="font-size: 20px;"></i>
                        WhatsApp
                    </a>
                </div>
            </div>
        </div>
    </section>

    <!-- Packages Section -->
    <section class="packages-section fade-in">
        <div class="container">
            <div class="section-header">
                <span class="section-badge">Pricing</span>
                <h2 class="section-title">Flexible Packages For Every Budget</h2>
                <p class="section-description">
                    Choose the perfect package for your event. All packages are customizable to meet your specific needs.
                </p>
            </div>

            <div class="packages-grid">
                @forelse($packages as $package)
                    <div class="package-card {{ $package->is_popular ? 'featured' : '' }}">
                        @if($package->is_popular)
                            <div class="popular-badge">Most Popular</div>
                        @endif
                        <h3 class="package-name">{{ $package->name }}</h3>
                        <div class="package-price">
                            <span class="price-amount">{{ $package->formatted_price }}</span>
                            @if($package->duration)
                                <span class="price-duration">{{ $package->duration }}</span>
                            @endif
                        </div>
                        <p class="package-description">{{ $package->description }}</p>
                        <ul class="package-features">
                            @if($package->features && is_array($package->features))
                                @foreach($package->features as $feature)
                                    <li><i class="fas fa-check"></i> {{ $feature }}</li>
                                @endforeach
                            @endif
                        </ul>
                        <a href="{{ route('quote') }}" class="btn btn-primary">Get Started</a>
                    </div>
                @empty
                    <!-- Default packages if none in database -->
                    <div class="package-card">
                        <h3 class="package-name">Starter</h3>
                        <div class="package-price">
                            <span class="price-amount">Contact Us</span>
                        </div>
                        <p class="package-description">Perfect for small gatherings</p>
                        <ul class="package-features">
                            <li><i class="fas fa-check"></i> Up to 50 guests</li>
                            <li><i class="fas fa-check"></i> Venue coordination</li>
                            <li><i class="fas fa-check"></i> Basic decoration</li>
                            <li><i class="fas fa-check"></i> Catering arrangement</li>
                            <li><i class="fas fa-check"></i> Event timeline</li>
                            <li><i class="fas fa-check"></i> On-site coordination</li>
                        </ul>
                        <a href="{{ route('quote') }}" class="btn btn-primary">Get Started</a>
                    </div>

                    <div class="package-card featured">
                        <div class="popular-badge">Most Popular</div>
                        <h3 class="package-name">Professional</h3>
                        <div class="package-price">
                            <span class="price-amount">Contact Us</span>
                        </div>
                        <p class="package-description">Ideal for medium-sized events</p>
                        <ul class="package-features">
                            <li><i class="fas fa-check"></i> Up to 200 guests</li>
                            <li><i class="fas fa-check"></i> Premium venue selection</li>
                            <li><i class="fas fa-check"></i> Custom decoration</li>
                            <li><i class="fas fa-check"></i> Full catering service</li>
                            <li><i class="fas fa-check"></i> Detailed planning</li>
                            <li><i class="fas fa-check"></i> Full-day coordination</li>
                            <li><i class="fas fa-check"></i> Photography (4 hours)</li>
                            <li><i class="fas fa-check"></i> Entertainment options</li>
                        </ul>
                        <a href="{{ route('quote') }}" class="btn btn-primary">Get Started</a>
                    </div>

                    <div class="package-card">
                        <h3 class="package-name">Premium</h3>
                        <div class="package-price">
                            <span class="price-amount">Contact Us</span>
                        </div>
                        <p class="package-description">Ultimate luxury experience</p>
                        <ul class="package-features">
                            <li><i class="fas fa-check"></i> Unlimited guests</li>
                            <li><i class="fas fa-check"></i> Luxury venue options</li>
                            <li><i class="fas fa-check"></i> Premium decoration</li>
                            <li><i class="fas fa-check"></i> Gourmet catering</li>
                            <li><i class="fas fa-check"></i> Complete event design</li>
                            <li><i class="fas fa-check"></i> Multi-day coordination</li>
                            <li><i class="fas fa-check"></i> Full photography & video</li>
                            <li><i class="fas fa-check"></i> Premium entertainment</li>
                        </ul>
                        <a href="{{ route('quote') }}" class="btn btn-primary">Get Started</a>
                    </div>
                @endforelse
            </div>

            <p style="text-align: center; margin-top: 2rem; color: #6b7280;">
                All packages are fully customizable. Contact us for a personalized quote tailored to your specific
                requirements.
            </p>
        </div>
    </section>

    <!-- Testimonials Section -->
    <section class="testimonials fade-in">
        <div class="container">
            <div class="section-header">
                <span class="section-badge">Testimonials</span>
                <h2 class="section-title">What Our Clients Say</h2>
                <p class="section-description">
                    Don't just take our word for it. Here's what our satisfied clients have to say about their experience
                    with MG Events.
                </p>
            </div>

            <div class="testimonial-slider">
                @foreach($testimonials as $testimonial)
                    <div class="testimonial-slide {{ $loop->first ? 'active' : '' }}">
                        <div class="testimonial-quote">
                            "{{ strip_tags($testimonial->content) }}"
                        </div>
                        <div class="testimonial-author">
                            <img src="{{ $testimonial->image ? Storage::url($testimonial->image) : 'https://i.pravatar.cc/150?img=' . rand(1, 70) }}"
                                alt="{{ $testimonial->name }}" class="testimonial-avatar">
                            <div class="testimonial-info">
                                <h4>{{ $testimonial->name }}</h4>
                                <p>{{ $testimonial->role }}</p>
                                <div class="testimonial-rating">
                                    @for($i = 0; $i < $testimonial->rating; $i++)
                                        <i class="fas fa-star"></i>
                                    @endfor
                                </div>
                            </div>
                        </div>
                    </div>
                @endforeach
            </div>
        </div>
    </section>

    <!-- Newsletter Section -->
    <section class="newsletter-section fade-in">
        <div class="container">
            <div class="newsletter-content">
                <div class="newsletter-text">
                    <h2>Stay Updated With Event Tips & Trends</h2>
                    <p>Subscribe to our newsletter for exclusive event planning tips, industry insights, and special offers.
                    </p>
                </div>
                <form class="newsletter-form" data-validate>
                    <div class="form-group">
                        <input type="email" placeholder="Enter your email address" required>
                        <button type="submit" class="btn btn-secondary">
                            <span>Subscribe</span>
                            <i class="fas fa-paper-plane"></i>
                        </button>
                    </div>
                    <p class="newsletter-privacy">
                        <i class="fas fa-lock"></i> We respect your privacy. Unsubscribe anytime.
                    </p>
                </form>
            </div>
        </div>
    </section>

    <!-- FAQ Section -->
    <section class="faq-section fade-in">
        <div class="container">
            <div class="section-header">
                <span class="section-badge">FAQs</span>
                <h2 class="section-title">Frequently Asked Questions</h2>
                <p class="section-description">
                    Find answers to common questions about our event management services.
                </p>
            </div>

            <div class="faq-container">
                <div class="faq-item">
                    <div class="faq-question">
                        <h3>How far in advance should I book your services?</h3>
                        <i class="fas fa-chevron-down"></i>
                    </div>
                    <div class="faq-answer">
                        <p>We recommend booking at least 3-6 months in advance for weddings and large corporate events.
                            However, we can accommodate shorter timelines depending on availability and event requirements.
                        </p>
                    </div>
                </div>

                <div class="faq-item">
                    <div class="faq-question">
                        <h3>What is included in your event planning packages?</h3>
                        <i class="fas fa-chevron-down"></i>
                    </div>
                    <div class="faq-answer">
                        <p>Our packages include venue selection, vendor coordination, event design and decoration, catering
                            management, timeline creation, on-site coordination, and post-event follow-up. We customize each
                            package to meet your specific needs.</p>
                    </div>
                </div>

                <div class="faq-item">
                    <div class="faq-question">
                        <h3>Do you provide services outside of Karachi, Lahore, and Islamabad?</h3>
                        <i class="fas fa-chevron-down"></i>
                    </div>
                    <div class="faq-answer">
                        <p>Yes! While our main offices are in these three cities, we provide event management services
                            across Pakistan and can arrange destination events internationally as well.</p>
                    </div>
                </div>

                <div class="faq-item">
                    <div class="faq-question">
                        <h3>Can I customize my event package?</h3>
                        <i class="fas fa-chevron-down"></i>
                    </div>
                    <div class="faq-answer">
                        <p>Absolutely! We understand every event is unique. We offer fully customizable packages tailored to
                            your vision, budget, and requirements. Our team works closely with you to create the perfect
                            plan.</p>
                    </div>
                </div>

                <div class="faq-item">
                    <div class="faq-question">
                        <h3>What is your cancellation policy?</h3>
                        <i class="fas fa-chevron-down"></i>
                    </div>
                    <div class="faq-answer">
                        <p>Our cancellation policy varies based on the event type and timeline. Generally, cancellations
                            made 90+ days before the event receive a partial refund. Please contact us for specific details
                            regarding your booking.</p>
                    </div>
                </div>

                <div class="faq-item">
                    <div class="faq-question">
                        <h3>Do you handle both small and large-scale events?</h3>
                        <i class="fas fa-chevron-down"></i>
                    </div>
                    <div class="faq-answer">
                        <p>Yes! We manage events of all sizes, from intimate gatherings of 20 guests to large-scale
                            conferences and weddings with 1000+ attendees. Our team has the expertise and resources for any
                            event size.</p>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- CTA Section -->
    <section class="cta fade-in">
        <div class="container">
            <h2>Ready to Create Your Perfect Event?</h2>
            <p>Let's bring your vision to life with our expert event management services</p>
            <div class="hero-buttons">
                <a href="{{ route('quote') }}" class="btn btn-secondary">Get Free Quote</a>
                <a href="{{ route('contact') }}" class="btn btn-outline">Contact Us</a>
            </div>
        </div>
    </section>

@endsection