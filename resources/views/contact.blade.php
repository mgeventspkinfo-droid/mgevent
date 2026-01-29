@extends('layouts.app')

@section('title', 'Contact Us - MG Events')
@section('meta_description', 'Get in touch with MG Events for your event planning needs. Contact our offices in Karachi, Lahore, and Islamabad. Call us at +92-300-1234567.')

@section('content')
    <!-- Page Header -->
    <section class="page-header">
        <div class="container">
            <h1>Contact Us</h1>
            <p>Let's bring your vision to life</p>
            <nav class="breadcrumb">
                <a href="{{ route('home') }}">Home</a>
                <span>/</span>
                <span>Contact</span>
            </nav>
        </div>
    </section>

    <!-- Contact Info Cards -->
    <section class="contact-info section-padding">
        <div class="container">
            <div class="contact-cards">
                <div class="contact-card">
                    <div class="contact-icon">
                        <i class="fas fa-phone-alt"></i>
                    </div>
                    <h3>Call Us</h3>
                    <p>+92-300-1234567</p>
                    <p>+92-321-7654321</p>
                    <span class="contact-label">Mon-Sat: 9AM - 8PM</span>
                </div>

                <div class="contact-card">
                    <div class="contact-icon">
                        <i class="fas fa-envelope"></i>
                    </div>
                    <h3>Email Us</h3>
                    <p>info@mgevents.com</p>
                    <p>support@mgevents.com</p>
                    <span class="contact-label">24/7 Email Support</span>
                </div>

                <div class="contact-card">
                    <div class="contact-icon">
                        <i class="fas fa-map-marker-alt"></i>
                    </div>
                    <h3>Visit Us</h3>
                    <p>Main Office: Karachi</p>
                    <p>Branches: Lahore, Islamabad</p>
                    <span class="contact-label">See addresses below</span>
                </div>

                <div class="contact-card">
                    <div class="contact-icon">
                        <i class="fab fa-whatsapp"></i>
                    </div>
                    <h3>WhatsApp</h3>
                    <p>+92-300-1234567</p>
                    <p>Quick responses</p>
                    <span class="contact-label">Instant messaging</span>
                </div>
            </div>
        </div>
    </section>

    <!-- Contact Form & Map -->
    <section class="contact-form-section section-padding bg-light">
        <div class="container">
            <div class="contact-grid">
                <!-- Contact Form -->
                <div class="form-container">
                    <h2>Send Us a Message</h2>
                    <p>Fill out the form below and we'll get back to you within 24 hours</p>

                    <form class="contact-form" id="contactForm">
                        <div class="form-row">
                            <div class="form-group">
                                <label for="name">Full Name *</label>
                                <input type="text" id="name" name="name" required>
                            </div>
                            <div class="form-group">
                                <label for="email">Email Address *</label>
                                <input type="email" id="email" name="email" required>
                            </div>
                        </div>

                        <div class="form-row">
                            <div class="form-group">
                                <label for="phone">Phone Number *</label>
                                <input type="tel" id="phone" name="phone" required>
                            </div>
                            <div class="form-group">
                                <label for="event_type">Event Type</label>
                                <select id="event_type" name="event_type">
                                    <option value="">Select event type</option>
                                    <option value="wedding">Wedding</option>
                                    <option value="corporate">Corporate Event</option>
                                    <option value="birthday">Birthday Party</option>
                                    <option value="social">Social Event</option>
                                    <option value="other">Other</option>
                                </select>
                            </div>
                        </div>

                        <div class="form-row">
                            <div class="form-group">
                                <label for="event_date">Expected Event Date</label>
                                <input type="date" id="event_date" name="event_date">
                            </div>
                            <div class="form-group">
                                <label for="guests">Expected Guests</label>
                                <input type="number" id="guests" name="guests" placeholder="Number of guests">
                            </div>
                        </div>

                        <div class="form-group">
                            <label for="message">Message *</label>
                            <textarea id="message" name="message" rows="5" required
                                placeholder="Tell us about your event..."></textarea>
                        </div>

                        <button type="submit" class="btn btn-primary btn-large">
                            <span>Send Message</span>
                            <i class="fas fa-paper-plane"></i>
                        </button>
                    </form>
                </div>

                <!-- Map & Info -->
                <div class="map-container">
                    <div class="map-placeholder">
                        <iframe
                            src="https://www.google.com/maps/embed?pb=!1m18!1m12!1m3!1d3619.6444444444444!2d67.0!3d24.86!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x0%3A0x0!2zMjTCsDUxJzM2LjAiTiA2N8KwMDAnMDAuMCJF!5e0!3m2!1sen!2s!4v1234567890"
                            width="100%" height="400" style="border:0;" allowfullscreen="" loading="lazy"></iframe>
                    </div>

                    <div class="office-info">
                        <h3><i class="fas fa-building"></i> Our Offices</h3>

                        <div class="office">
                            <h4>Karachi (Main Office)</h4>
                            <p><i class="fas fa-map-marker-alt"></i> Plot 123, Block A, Clifton, Karachi</p>
                            <p><i class="fas fa-phone"></i> +92-300-1234567</p>
                        </div>

                        <div class="office">
                            <h4>Lahore</h4>
                            <p><i class="fas fa-map-marker-alt"></i> 456 MM Alam Road, Gulberg III, Lahore</p>
                            <p><i class="fas fa-phone"></i> +92-321-7654321</p>
                        </div>

                        <div class="office">
                            <h4>Islamabad</h4>
                            <p><i class="fas fa-map-marker-alt"></i> F-7 Markaz, Blue Area, Islamabad</p>
                            <p><i class="fas fa-phone"></i> +92-333-9876543</p>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- FAQ Section -->
    <section class="faq-section section-padding">
        <div class="container">
            <div class="section-header">
                <span class="section-badge">FAQs</span>
                <h2>Frequently Asked Questions</h2>
                <p>Quick answers to common questions</p>
            </div>

            <div class="faq-container">
                <div class="faq-item">
                    <div class="faq-question">
                        <h3>What are your office hours?</h3>
                        <i class="fas fa-chevron-down"></i>
                    </div>
                    <div class="faq-answer">
                        <p>Our offices are open Monday to Saturday from 9:00 AM to 8:00 PM. We're closed on Sundays and
                            public holidays. However, we're available 24/7 via email and WhatsApp for urgent inquiries.</p>
                    </div>
                </div>

                <div class="faq-item">
                    <div class="faq-question">
                        <h3>How quickly will you respond to my inquiry?</h3>
                        <i class="fas fa-chevron-down"></i>
                    </div>
                    <div class="faq-answer">
                        <p>We typically respond to all inquiries within 24 hours during business days. For urgent matters,
                            please call us directly or message us on WhatsApp for immediate assistance.</p>
                    </div>
                </div>

                <div class="faq-item">
                    <div class="faq-question">
                        <h3>Can I visit your office for a consultation?</h3>
                        <i class="fas fa-chevron-down"></i>
                    </div>
                    <div class="faq-answer">
                        <p>Absolutely! We welcome office visits. Please schedule an appointment in advance to ensure our
                            team is available to give you their full attention and discuss your event requirements in
                            detail.</p>
                    </div>
                </div>

                <div class="faq-item">
                    <div class="faq-question">
                        <h3>Do you offer virtual consultations?</h3>
                        <i class="fas fa-chevron-down"></i>
                    </div>
                    <div class="faq-answer">
                        <p>Yes! We offer virtual consultations via Zoom, Google Meet, or phone calls for clients who prefer
                            remote meetings or are located outside our office cities.</p>
                    </div>
                </div>
            </div>
        </div>
    </section>

@endsection