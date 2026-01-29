@extends('layouts.app')

@section('title', 'Get a Quote - MG Events')

@section('content')
    <!-- Quote Hero Section -->
    <section class="quote-hero">
        <div class="container">
            <div class="quote-hero-content">
                <span class="section-badge">Free Consultation</span>
                <h1>Get Your Free Event Quote</h1>
                <p>Tell us about your event and we'll provide you with a customized quote tailored to your needs and budget.
                </p>
            </div>
        </div>
    </section>

    <!-- Quote Form Section -->
    <section class="quote-form-section">
        <div class="container">
            <div class="quote-form-wrapper">
                <form class="quote-form" id="quoteForm" method="POST" action="#">
                    @csrf

                    <!-- Personal Information -->
                    <div class="form-section">
                        <h3 class="form-section-title">Personal Information</h3>
                        <div class="form-row">
                            <div class="form-group">
                                <label for="name">Full Name *</label>
                                <input type="text" id="name" name="name" required placeholder="Enter your full name">
                            </div>
                            <div class="form-group">
                                <label for="email">Email Address *</label>
                                <input type="email" id="email" name="email" required placeholder="your.email@example.com">
                            </div>
                        </div>
                        <div class="form-row">
                            <div class="form-group">
                                <label for="phone">Phone Number *</label>
                                <input type="tel" id="phone" name="phone" required placeholder="+92 300 1234567">
                            </div>
                            <div class="form-group">
                                <label for="city">City *</label>
                                <select id="city" name="city" required>
                                    <option value="">Select your city</option>
                                    <option value="Karachi">Karachi</option>
                                    <option value="Lahore">Lahore</option>
                                    <option value="Islamabad">Islamabad</option>
                                    <option value="Rawalpindi">Rawalpindi</option>
                                    <option value="Faisalabad">Faisalabad</option>
                                    <option value="Multan">Multan</option>
                                    <option value="Other">Other</option>
                                </select>
                            </div>
                        </div>
                    </div>

                    <!-- Event Details -->
                    <div class="form-section">
                        <h3 class="form-section-title">Event Details</h3>
                        <div class="form-row">
                            <div class="form-group">
                                <label for="event_type">Event Type *</label>
                                <select id="event_type" name="event_type" required>
                                    <option value="">Select event type</option>
                                    <option value="Wedding">Wedding</option>
                                    <option value="Corporate Event">Corporate Event</option>
                                    <option value="Birthday Party">Birthday Party</option>
                                    <option value="Conference">Conference</option>
                                    <option value="Product Launch">Product Launch</option>
                                    <option value="Social Gathering">Social Gathering</option>
                                    <option value="Other">Other</option>
                                </select>
                            </div>
                            <div class="form-group">
                                <label for="event_date">Event Date *</label>
                                <input type="date" id="event_date" name="event_date" required>
                            </div>
                        </div>
                        <div class="form-row">
                            <div class="form-group">
                                <label for="guests">Expected Guests *</label>
                                <select id="guests" name="guests" required>
                                    <option value="">Select guest count</option>
                                    <option value="1-50">1-50 guests</option>
                                    <option value="51-100">51-100 guests</option>
                                    <option value="101-200">101-200 guests</option>
                                    <option value="201-500">201-500 guests</option>
                                    <option value="500+">500+ guests</option>
                                </select>
                            </div>
                            <div class="form-group">
                                <label for="budget">Budget Range</label>
                                <select id="budget" name="budget">
                                    <option value="">Select budget range</option>
                                    <option value="50000-100000">PKR 50,000 - 100,000</option>
                                    <option value="100000-200000">PKR 100,000 - 200,000</option>
                                    <option value="200000-500000">PKR 200,000 - 500,000</option>
                                    <option value="500000+">PKR 500,000+</option>
                                </select>
                            </div>
                        </div>
                        <div class="form-group">
                            <label for="venue">Venue</label>
                            <input type="text" id="venue" name="venue" placeholder="Enter venue name (if already booked)">
                        </div>
                    </div>

                    <!-- Services Required -->
                    <div class="form-section">
                        <h3 class="form-section-title">Services Required</h3>
                        <div class="checkbox-grid">
                            <label class="checkbox-label">
                                <input type="checkbox" name="services[]" value="Event Planning">
                                <span>Event Planning</span>
                            </label>
                            <label class="checkbox-label">
                                <input type="checkbox" name="services[]" value="Venue Booking">
                                <span>Venue Booking</span>
                            </label>
                            <label class="checkbox-label">
                                <input type="checkbox" name="services[]" value="Catering">
                                <span>Catering</span>
                            </label>
                            <label class="checkbox-label">
                                <input type="checkbox" name="services[]" value="Decoration">
                                <span>Decoration</span>
                            </label>
                            <label class="checkbox-label">
                                <input type="checkbox" name="services[]" value="Photography">
                                <span>Photography & Videography</span>
                            </label>
                            <label class="checkbox-label">
                                <input type="checkbox" name="services[]" value="Entertainment">
                                <span>Entertainment</span>
                            </label>
                            <label class="checkbox-label">
                                <input type="checkbox" name="services[]" value="Sound & Lighting">
                                <span>Sound & Lighting</span>
                            </label>
                            <label class="checkbox-label">
                                <input type="checkbox" name="services[]" value="Transportation">
                                <span>Transportation</span>
                            </label>
                        </div>
                    </div>

                    <!-- Additional Details -->
                    <div class="form-section">
                        <h3 class="form-section-title">Additional Information</h3>
                        <div class="form-group">
                            <label for="message">Tell us more about your event</label>
                            <textarea id="message" name="message" rows="6"
                                placeholder="Share any specific requirements, themes, or special requests..."></textarea>
                        </div>
                    </div>

                    <!-- Submit Button -->
                    <div class="form-actions">
                        <button type="submit" class="btn btn-primary btn-lg">
                            <span>Get My Free Quote</span>
                            <i class="fas fa-arrow-right"></i>
                        </button>
                        <p class="form-note">
                            <i class="fas fa-lock"></i>
                            Your information is secure and will only be used to provide you with a quote.
                        </p>
                    </div>
                </form>

                <!-- Contact Info Sidebar -->
                <div class="quote-sidebar">
                    <div class="sidebar-card">
                        <div class="sidebar-icon">
                            <i class="fas fa-headset"></i>
                        </div>
                        <h4>Need Help?</h4>
                        <p>Our team is here to assist you with any questions.</p>
                        <a href="tel:03001111111" class="sidebar-link">
                            <i class="fas fa-phone"></i>
                            0300 1111111
                        </a>
                        <a href="mailto:info@mgevents.com" class="sidebar-link">
                            <i class="fas fa-envelope"></i>
                            info@mgevents.com
                        </a>
                    </div>

                    <div class="sidebar-card">
                        <div class="sidebar-icon">
                            <i class="fas fa-clock"></i>
                        </div>
                        <h4>Quick Response</h4>
                        <p>We typically respond to quote requests within 24 hours.</p>
                    </div>

                    <div class="sidebar-card">
                        <div class="sidebar-icon">
                            <i class="fas fa-shield-alt"></i>
                        </div>
                        <h4>No Obligation</h4>
                        <p>Get a free quote with no commitment required.</p>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <style>
        /* Quote Hero Section */
        .quote-hero {
            padding: 120px 0 80px;
            background: linear-gradient(135deg, #d4af37 0%, #b8860b 50%, #d4af37 100%);
            color: white;
            text-align: center;
            position: relative;
            overflow: hidden;
        }

        .quote-hero::before {
            content: '';
            position: absolute;
            top: 0;
            left: 0;
            right: 0;
            bottom: 0;
            background: linear-gradient(135deg,
                    rgba(255, 255, 255, 0.1) 0%,
                    transparent 50%,
                    rgba(255, 255, 255, 0.05) 100%);
        }

        .quote-hero-content {
            position: relative;
            z-index: 1;
            max-width: 800px;
            margin: 0 auto;
        }

        .quote-hero h1 {
            font-family: var(--font-heading);
            font-size: 3rem;
            font-weight: 800;
            margin-bottom: var(--space-4);
        }

        .quote-hero p {
            font-size: 1.25rem;
            opacity: 0.95;
            line-height: 1.8;
        }

        /* Quote Form Section */
        .quote-form-section {
            padding: var(--space-24) 0;
            background: #f9fafb;
        }

        .quote-form-wrapper {
            display: grid;
            grid-template-columns: 1fr 350px;
            gap: var(--space-12);
            align-items: start;
        }

        .quote-form {
            background: white;
            padding: var(--space-12);
            border-radius: var(--radius-xl);
            box-shadow: 0 4px 20px rgba(0, 0, 0, 0.08);
        }

        .form-section {
            margin-bottom: var(--space-10);
            padding-bottom: var(--space-10);
            border-bottom: 1px solid var(--gray-200);
        }

        .form-section:last-of-type {
            border-bottom: none;
        }

        .form-section-title {
            font-family: var(--font-heading);
            font-size: 1.5rem;
            font-weight: 700;
            color: var(--gray-900);
            margin-bottom: var(--space-6);
        }

        .form-row {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: var(--space-6);
        }

        .form-group {
            margin-bottom: var(--space-6);
        }

        .form-group label {
            display: block;
            font-weight: 600;
            color: var(--gray-700);
            margin-bottom: var(--space-2);
        }

        .form-group input,
        .form-group select,
        .form-group textarea {
            width: 100%;
            padding: var(--space-4);
            border: 2px solid var(--gray-300);
            border-radius: var(--radius-lg);
            font-size: 1rem;
            transition: all var(--transition-base);
        }

        .form-group input:focus,
        .form-group select:focus,
        .form-group textarea:focus {
            outline: none;
            border-color: #d4af37;
            box-shadow: 0 0 0 3px rgba(212, 175, 55, 0.1);
        }

        .checkbox-grid {
            display: grid;
            grid-template-columns: repeat(2, 1fr);
            gap: var(--space-4);
        }

        .checkbox-label {
            display: flex;
            align-items: center;
            gap: var(--space-3);
            padding: var(--space-4);
            border: 2px solid var(--gray-200);
            border-radius: var(--radius-lg);
            cursor: pointer;
            transition: all var(--transition-base);
        }

        .checkbox-label:hover {
            border-color: #d4af37;
            background: rgba(212, 175, 55, 0.05);
        }

        .checkbox-label input[type="checkbox"] {
            width: 20px;
            height: 20px;
            cursor: pointer;
        }

        .checkbox-label input[type="checkbox"]:checked+span {
            color: #d4af37;
            font-weight: 600;
        }

        .form-actions {
            text-align: center;
            margin-top: var(--space-8);
        }

        .form-actions .btn {
            min-width: 300px;
        }

        .form-note {
            margin-top: var(--space-4);
            color: var(--gray-600);
            font-size: 0.875rem;
            display: flex;
            align-items: center;
            justify-content: center;
            gap: var(--space-2);
        }

        .form-note i {
            color: #d4af37;
        }

        /* Sidebar */
        .quote-sidebar {
            display: flex;
            flex-direction: column;
            gap: var(--space-6);
        }

        .sidebar-card {
            background: white;
            padding: var(--space-8);
            border-radius: var(--radius-xl);
            box-shadow: 0 4px 20px rgba(0, 0, 0, 0.08);
            text-align: center;
        }

        .sidebar-icon {
            width: 60px;
            height: 60px;
            margin: 0 auto var(--space-4);
            display: flex;
            align-items: center;
            justify-content: center;
            border-radius: 50%;
            background: linear-gradient(135deg, #d4af37, #b8860b);
            color: white;
            font-size: 1.5rem;
        }

        .sidebar-card h4 {
            font-family: var(--font-heading);
            font-size: 1.25rem;
            font-weight: 700;
            color: var(--gray-900);
            margin-bottom: var(--space-3);
        }

        .sidebar-card p {
            color: var(--gray-600);
            font-size: 0.9375rem;
            line-height: 1.6;
            margin-bottom: var(--space-4);
        }

        .sidebar-link {
            display: flex;
            align-items: center;
            justify-content: center;
            gap: var(--space-2);
            padding: var(--space-3);
            color: #d4af37;
            font-weight: 600;
            text-decoration: none;
            transition: all var(--transition-base);
        }

        .sidebar-link:hover {
            color: #b8860b;
        }

        /* Responsive */
        @media (max-width: 1024px) {
            .quote-form-wrapper {
                grid-template-columns: 1fr;
            }

            .quote-sidebar {
                grid-template-columns: repeat(3, 1fr);
                flex-direction: row;
            }
        }

        @media (max-width: 768px) {
            .quote-hero h1 {
                font-size: 2rem;
            }

            .form-row {
                grid-template-columns: 1fr;
            }

            .checkbox-grid {
                grid-template-columns: 1fr;
            }

            .quote-sidebar {
                grid-template-columns: 1fr;
                flex-direction: column;
            }

            .form-actions .btn {
                min-width: 100%;
            }
        }
    </style>

    <script>
        // Form submission handler
        document.getElementById('quoteForm').addEventListener('submit', function (e) {
            e.preventDefault();

            // Show success message (you can replace this with actual form submission)
            alert('Thank you for your quote request! We will contact you within 24 hours.');

            // Reset form
            this.reset();
        });

        // Set minimum date to today
        const dateInput = document.getElementById('event_date');
        const today = new Date().toISOString().split('T')[0];
        dateInput.setAttribute('min', today);
    </script>
@endsection