@extends('components.layout')
@section('title')
    about
@endsection
@section('content')

    <!-- Page Header -->
    <section class="page-header">
        <div class="container">
            <nav aria-label="breadcrumb">
                <ol class="breadcrumb">
                    <li class="breadcrumb-item"><a href="{{route('index')}}">Home</a></li>
                    <li class="breadcrumb-item active">About</li>
                </ol>
            </nav>
            <h1 class="display-4 fw-bold">About WADI ALAIN</h1>
            <p class="lead">Your trusted partner for UAE business success with years of experience and proven expertise.</p>
        </div>
    </section>

    <!-- About Content -->
    <section class="py-5">
        <div class="container">
            <div class="row align-items-center mb-5">
                <div class="col-lg-6">
                    <div class="animate-on-scroll">
                        <h2 class="section-title">Our Story</h2>
                        <p class="fs-5 mb-4">
                            WADI ALAIN Documents Clearing Services L.L.C has been a pioneer in UAE business setup and document clearing services, helping entrepreneurs and businesses navigate the complex regulatory landscape of the United Arab Emirates.
                        </p>
                        <p class="mb-4">
                            Founded with a vision to simplify business establishment processes, we have grown to become one of the most trusted names in the industry. Our deep understanding of UAE business regulations, combined with our commitment to excellence, ensures that every client receives personalized service tailored to their unique needs.
                        </p>
                        <p class="mb-4">
                            Located in the heart of Dubai's business district, we serve clients across all seven emirates, offering comprehensive solutions for business setup, visa processing, licensing, and regulatory compliance.
                        </p>
                    </div>
                </div>
                <div class="col-lg-6">
                    <div class="animate-on-scroll">
                        <img src="{{ asset('images/business-documents.jpg') }}" 
                             alt="Business Documents" 
                             class="img-fluid rounded-3 shadow-lg">
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- Our Values -->
    <section class="py-5 bg-white">
        <div class="container">
            <div class="row">
                <div class="col-lg-8 mx-auto text-center mb-5">
                    <h2 class="section-title animate-on-scroll">Our Values</h2>
                    <p class="section-subtitle animate-on-scroll">
                        The principles that guide everything we do and define who we are as a company.
                    </p>
                </div>
            </div>
            <div class="row g-4">
                <div class="col-md-6 col-lg-3">
                    <div class="value-card animate-on-scroll">
                        <div class="value-icon">
                            <i class="fas fa-handshake"></i>
                        </div>
                        <h4>Integrity</h4>
                        <p>We operate with complete transparency and honesty in all our dealings.</p>
                    </div>
                </div>
                <div class="col-md-6 col-lg-3">
                    <div class="value-card animate-on-scroll">
                        <div class="value-icon">
                            <i class="fas fa-trophy"></i>
                        </div>
                        <h4>Excellence</h4>
                        <p>We strive for perfection in every service we provide to our clients.</p>
                    </div>
                </div>
                <div class="col-md-6 col-lg-3">
                    <div class="value-card animate-on-scroll">
                        <div class="value-icon">
                            <i class="fas fa-users"></i>
                        </div>
                        <h4>Client-Focused</h4>
                        <p>Your success is our priority, and we tailor our services to meet your specific needs.</p>
                    </div>
                </div>
                <div class="col-md-6 col-lg-3">
                    <div class="value-card animate-on-scroll">
                        <div class="value-icon">
                            <i class="fas fa-lightbulb"></i>
                        </div>
                        <h4>Innovation</h4>
                        <p>We continuously improve our processes to provide efficient and modern solutions.</p>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- Statistics -->
    <section class="stats-section">
        <div class="container">
            <div class="row">
                <div class="col-md-3 col-sm-6">
                    <div class="stat-item animate-on-scroll">
                        <span class="stat-number">500+</span>
                        <div class="stat-label">Businesses Established</div>
                    </div>
                </div>
                <div class="col-md-3 col-sm-6">
                    <div class="stat-item animate-on-scroll">
                        <span class="stat-number">99%</span>
                        <div class="stat-label">Success Rate</div>
                    </div>
                </div>
                <div class="col-md-3 col-sm-6">
                    <div class="stat-item animate-on-scroll">
                        <span class="stat-number">5+</span>
                        <div class="stat-label">Years of Experience</div>
                    </div>
                </div>
                <div class="col-md-3 col-sm-6">
                    <div class="stat-item animate-on-scroll">
                        <span class="stat-number">24/7</span>
                        <div class="stat-label">Support Available</div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- Our Team -->
    <section class="py-5">
        <div class="container">
            <div class="row">
                <div class="col-lg-8 mx-auto text-center mb-5">
                    <h2 class="section-title animate-on-scroll">Our Expert Team</h2>
                    <p class="section-subtitle animate-on-scroll">
                        Meet the professionals who make your business dreams a reality.
                    </p>
                </div>
            </div>
            <div class="row g-4">
                <div class="col-md-6 col-lg-4">
                    <div class="team-card animate-on-scroll">
                        <div class="team-avatar">
                            <i class="fas fa-user-tie"></i>
                        </div>
                        <h4>Business Setup Specialists</h4>
                        <p class="text-muted">Expert consultants specializing in UAE business establishment and regulatory compliance.</p>
                    </div>
                </div>
                <div class="col-md-6 col-lg-4">
                    <div class="team-card animate-on-scroll">
                        <div class="team-avatar">
                            <i class="fas fa-passport"></i>
                        </div>
                        <h4>Visa Processing Team</h4>
                        <p class="text-muted">Dedicated professionals handling all types of visa applications including Golden Visa programs.</p>
                    </div>
                </div>
                <div class="col-md-6 col-lg-4">
                    <div class="team-card animate-on-scroll">
                        <div class="team-avatar">
                            <i class="fas fa-file-alt"></i>
                        </div>
                        <h4>Documentation Experts</h4>
                        <p class="text-muted">Skilled professionals ensuring all your documents are processed accurately and efficiently.</p>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- Why Choose Us -->
    <section class="py-5 bg-white">
        <div class="container">
            <div class="row align-items-center">
                <div class="col-lg-6">
                    <div class="animate-on-scroll">
                        <h2 class="section-title">Why Choose WADI ALAIN?</h2>
                        <div class="row">
                            <div class="col-sm-6">
                                <div class="d-flex align-items-start mb-3">
                                    <div class="me-3">
                                        <i class="fas fa-check-circle text-emerald-600 fs-4"></i>
                                    </div>
                                    <div>
                                        <h6>Licensed & Certified</h6>
                                        <p class="mb-0">Fully licensed and certified to operate in UAE</p>
                                    </div>
                                </div>
                            </div>
                            <div class="col-sm-6">
                                <div class="d-flex align-items-start mb-3">
                                    <div class="me-3">
                                        <i class="fas fa-clock text-emerald-600 fs-4"></i>
                                    </div>
                                    <div>
                                        <h6>Fast Processing</h6>
                                        <p class="mb-0">Quick turnaround times for all services</p>
                                    </div>
                                </div>
                            </div>
                            <div class="col-sm-6">
                                <div class="d-flex align-items-start mb-3">
                                    <div class="me-3">
                                        <i class="fas fa-shield-alt text-emerald-600 fs-4"></i>
                                    </div>
                                    <div>
                                        <h6>100% Compliance</h6>
                                        <p class="mb-0">Full regulatory compliance guaranteed</p>
                                    </div>
                                </div>
                            </div>
                            <div class="col-sm-6">
                                <div class="d-flex align-items-start mb-3">
                                    <div class="me-3">
                                        <i class="fas fa-headset text-emerald-600 fs-4"></i>
                                    </div>
                                    <div>
                                        <h6>24/7 Support</h6>
                                        <p class="mb-0">Round-the-clock customer support</p>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="col-lg-6">
                    <div class="animate-on-scroll">
                        <img src="{{asset('images/professional-services.jpeg')}}" 
                             alt="Professional Services" 
                             class="img-fluid rounded-3 shadow-lg">
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- Call to Action -->
    <section class="py-5" style="background: linear-gradient(135deg, var(--emerald-600), var(--blue-600));">
        <div class="container">
            <div class="row justify-content-center text-center">
                <div class="col-lg-8">
                    <div class="animate-on-scroll text-white">
                        <h2 class="display-5 fw-bold mb-4">Ready to Start Your Business?</h2>
                        <p class="fs-5 mb-4">
                            Join hundreds of successful entrepreneurs who have trusted WADI ALAIN with their business setup needs.
                        </p>
                        <div class="d-flex flex-column flex-sm-row gap-3 justify-content-center">
                            <a href="{{route('contact')}}" class="btn btn-light btn-lg px-4 py-3">
                                <i class="fas fa-phone me-2"></i>
                                Get Free Consultation
                            </a>
                            <a href="{{route('services')}}" class="btn btn-outline-light btn-lg px-4 py-3">
                                <i class="fas fa-list me-2"></i>
                                View Our Services
                            </a>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>
@endsection
