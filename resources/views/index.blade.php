
@extends('components.layout')
@section('title')
    Wadi Alain
@endsection
@section('content')
<!-- Hero Section -->
    <section id="home" class="hero-section">
        <div class="container">
            <div class="row justify-content-center text-center">
                <div class="col-lg-10">
                    <div class="hero-content">
                        <h1 class="hero-title">
                            Your Gateway to<br>
                            <span style="color: var(--emerald-400);">UAE Business Success</span>
                        </h1>
                        <p class="hero-subtitle">
                            Professional document clearing services, business setup, and visa processing with expert guidance and guaranteed compliance.
                        </p>
                        <div class="hero-buttons">
                            <a href="{{route('services')}}" class="btn btn-hero btn-hero-primary">
                                <i class="fas fa-rocket me-2"></i>
                                Start Your Business Journey
                            </a>
                            <a href="{{route('about')}}" class="btn btn-hero btn-hero-secondary">
                                Learn More
                            </a>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- Services Section -->
    <section id="services" class="py-5">
        <div class="container">
            <div class="row">
                <div class="col-lg-8 mx-auto text-center mb-5">
                    <h2 class="section-title animate-on-scroll">
                        Our <span style="color: var(--emerald-600);">Services</span>
                    </h2>
                    <p class="section-subtitle animate-on-scroll">
                        Comprehensive business solutions for entrepreneurs and companies looking to establish or expand their presence in the UAE.
                    </p>
                </div>
            </div>
            <div class="row g-4">
                <div class="col-md-6 col-lg-4">
                    <div class="service-card animate-on-scroll h-100">
                        <div class="service-icon">
                            <i class="fas fa-building"></i>
                        </div>
                        <h3 class="h4 mb-3">Business Setup</h3>
                        <p class="mb-4">Complete business establishment services in UAE with full compliance and documentation support.</p>
                        <a href="{{route('business-setup')}}" class="btn btn-emerald">Learn More</a>
                    </div>
                </div>
                <div class="col-md-6 col-lg-4">
                    <div class="service-card animate-on-scroll stagger-animation h-100">
                        <div class="service-icon">
                            <i class="fas fa-passport"></i>
                        </div>
                        <h3 class="h4 mb-3">Visa Process & Golden Visa</h3>
                        <p class="mb-4">Professional visa processing services including Golden Visa applications with expert guidance.</p>
                        <a href="{{route('visa-process')}}" class="btn btn-emerald">Learn More</a>
                    </div>
                </div>
                <div class="col-md-6 col-lg-4">
                    <div class="service-card animate-on-scroll h-100">
                        <div class="service-icon">
                            <i class="fas fa-check-circle"></i>
                        </div>
                        <h3 class="h4 mb-3">External Approvals</h3>
                        <p class="mb-4">All necessary external approvals and regulatory clearances for your business operations.</p>
                        <a href="{{route('externel-approvals')}}" class="btn btn-emerald">Learn More</a>
                    </div>
                </div>
                <div class="col-md-6 col-lg-4">
                    <div class="service-card animate-on-scroll stagger-animation h-100">
                        <div class="service-icon">
                            <i class="fas fa-globe"></i>
                        </div>
                        <h3 class="h4 mb-3">Freezone & Offshore License</h3>
                        <p class="mb-4">Specialized assistance for freezone and offshore business licensing across UAE.</p>
                        <a href="{{route('freezone-license')}}" class="btn btn-emerald">Learn More</a>
                    </div>
                </div>
                <div class="col-md-6 col-lg-4">
                    <div class="service-card animate-on-scroll h-100">
                        <div class="service-icon">
                            <i class="fas fa-credit-card"></i>
                        </div>
                        <h3 class="h4 mb-3">Bank Account Opening</h3>
                        <p class="mb-4">Streamlined bank account opening process with major UAE banks for businesses.</p>
                        <a href="{{route('bank-account')}}" class="btn btn-emerald">Learn More</a>
                    </div>
                </div>
                <div class="col-md-6 col-lg-4">
                    <div class="service-card animate-on-scroll stagger-animation h-100">
                        <div class="service-icon">
                            <i class="fas fa-users"></i>
                        </div>
                        <h3 class="h4 mb-3">VAT & Corporate Registration</h3>
                        <p class="mb-4">Complete VAT registration and corporate compliance services for UAE businesses.</p>
                        <a href="{{route('vat-registration')}}" class="btn btn-emerald">Learn More</a>
                    </div>
                </div>
            </div>
            <div class="text-center mt-5">
                <a href="{{route('services')}}" class="btn btn-emerald btn-lg">View All Services</a>
            </div>
        </div>
    </section>

    <!-- Why Choose Us Section -->
    <section id="about" class="py-5" style="background: linear-gradient(135deg, var(--emerald-50), var(--blue-50));">
        <div class="container">
            <div class="row align-items-center">
                <div class="col-lg-6">
                    <div class="animate-on-scroll">
                        <h2 class="section-title">
                            Why Choose <span style="color: var(--emerald-600);">WADI ALAIN</span>?
                        </h2>
                        <p class="mb-4 fs-5">
                            With years of experience in UAE business regulations and document processing, we provide seamless, efficient, and compliant services that save you time and ensure success.
                        </p>
                        <div class="row">
                            <div class="col-sm-6">
                                <div class="feature-item">
                                    <div class="feature-icon">
                                        <i class="fas fa-clock"></i>
                                    </div>
                                    <div>
                                        <h5>Fast Processing</h5>
                                        <p class="mb-0">Quick turnaround times for all document clearing services</p>
                                    </div>
                                </div>
                            </div>
                            <div class="col-sm-6">
                                <div class="feature-item">
                                    <div class="feature-icon">
                                        <i class="fas fa-shield-alt"></i>
                                    </div>
                                    <div>
                                        <h5>100% Compliance</h5>
                                        <p class="mb-0">Ensuring full regulatory compliance for all procedures</p>
                                    </div>
                                </div>
                            </div>
                            <div class="col-sm-6">
                                <div class="feature-item">
                                    <div class="feature-icon">
                                        <i class="fas fa-award"></i>
                                    </div>
                                    <div>
                                        <h5>Expert Team</h5>
                                        <p class="mb-0">Experienced professionals with deep UAE market knowledge</p>
                                    </div>
                                </div>
                            </div>
                            <div class="col-sm-6">
                                <div class="feature-item">
                                    <div class="feature-icon">
                                        <i class="fas fa-star"></i>
                                    </div>
                                    <div>
                                        <h5>Trusted Service</h5>
                                        <p class="mb-0">Reliable and transparent service with proven track record</p>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <div class="mt-4">
                            <a href="{{route('about')}}" class="btn btn-emerald">Learn More About Us</a>
                        </div>
                    </div>
                </div>
                <div class="col-lg-6">
                    <div class="animate-on-scroll position-relative">
                        <img src="{{asset('images/bank-account-opening.jpg')}}"  
                             alt="Professional Business Services" 
                             class="img-fluid rounded-3 shadow-lg">
                        <div class="success-badge">
                            <span class="success-number">99%</span>
                            <div class="success-text">Success Rate</div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- Process Section -->
    <section class="py-5 bg-white">
        <div class="container">
            <div class="row">
                <div class="col-lg-8 mx-auto text-center mb-5">
                    <h2 class="section-title animate-on-scroll">
                        Our <span style="color: var(--emerald-600);">Process</span>
                    </h2>
                    <p class="section-subtitle animate-on-scroll">
                        Simple, transparent, and efficient process to get your business documents cleared and processed.
                    </p>
                </div>
            </div>
            <div class="row">
                <div class="col-md-6 col-lg-3">
                    <div class="process-step animate-on-scroll">
                        <div class="process-number">01</div>
                        <h4>Consultation</h4>
                        <p>Initial consultation to understand your requirements</p>
                    </div>
                </div>
                <div class="col-md-6 col-lg-3">
                    <div class="process-step animate-on-scroll stagger-animation">
                        <div class="process-number">02</div>
                        <h4>Documentation</h4>
                        <p>Collect and prepare all necessary documents</p>
                    </div>
                </div>
                <div class="col-md-6 col-lg-3">
                    <div class="process-step animate-on-scroll">
                        <div class="process-number">03</div>
                        <h4>Processing</h4>
                        <p>Submit applications and handle all procedures</p>
                    </div>
                </div>
                <div class="col-md-6 col-lg-3">
                    <div class="process-step animate-on-scroll stagger-animation">
                        <div class="process-number">04</div>
                        <h4>Completion</h4>
                        <p>Deliver completed documents and ongoing support</p>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- Contact Section -->
    <section id="contact" class="contact-section py-5">
        <div class="container">
            <div class="row align-items-center">
                <div class="col-lg-6">
                    <div class="animate-on-scroll">
                        <h2 class="display-4 fw-bold mb-4">
                            Ready to Start Your Business Journey?
                        </h2>
                        <p class="fs-5 mb-4" style="color: var(--emerald-100);">
                            Contact us today for a free consultation and let us help you navigate the UAE business landscape with confidence.
                        </p>
                        <div class="contact-item">
                            <div class="contact-icon">
                                <i class="fas fa-phone"></i>
                            </div>
                            <div>
                                <small style="color: var(--emerald-100);">Call Us</small>
                                <h4 class="mb-0">
                                    <a href="tel:+971525540123" class="text-white text-decoration-none" aria-label="Call +971525540123">+971 52 554 0123</a>
                                </h4>
                            </div>
                        </div>
                        <div class="contact-item">
                            <div class="contact-icon">
                                <i class="fas fa-envelope"></i>
                            </div>
                            <div>
                                <small style="color: var(--emerald-100);">Email Us</small>
                                <h4 class="mb-0">
                                    <a href="mailto:wadialainllcservices@gmail.com" class="text-white text-decoration-none">wadialainllcservices@gmail.com</a>
                                </h4>
                            </div>
                        </div>
                        <div class="contact-item">
                            <div class="contact-icon">
                                <i class="fab fa-whatsapp"></i>
                            </div>
                            <div>
                                <small style="color: var(--emerald-100);">WhatsApp</small>
                                <h4 class="mb-0">
                                    <a href="https://wa.me/971525540123" target="_blank" class="text-white text-decoration-none" aria-label="Call +971525540123">
                                        +971 52 554 0123
                                    </a>
                                </h4>
                            </div>
                        </div>
                        <div class="mt-4">
                            <a href="{{route('contact')}}" class="btn btn-hero btn-hero-secondary">Get In Touch</a>
                        </div>
                    </div>
                </div>
                <div class="col-lg-6">
                    <div class="animate-on-scroll">
                        <img src="{{asset('images/professional-team.jpeg')}}" 
                             alt="Professional Team" 
                             class="img-fluid rounded-3 shadow-lg">
                    </div>
                </div>
            </div>
        </div>
    </section>
@endsection