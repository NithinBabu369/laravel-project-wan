@extends('components.layout')
@section('title')
    business-setup
@endsection
@section('content')

    <!-- Page Header -->
    <section class="page-header">
        <div class="container">
            <nav aria-label="breadcrumb">
                <ol class="breadcrumb">
                    <li class="breadcrumb-item"><a href="{{route('index')}}">Home</a></li>
                    <li class="breadcrumb-item"><a href="{{route('services')}}">Services</a></li>
                    <li class="breadcrumb-item active">Business Setup</li>
                </ol>
            </nav>
            <h1 class="display-4 fw-bold">Business Setup Services</h1>
            <p class="lead">Complete business establishment in UAE with full compliance and documentation support.</p>
        </div>
    </section>

    <!-- Service Hero -->
    <section class="container mb-5">
        <div class="service-hero animate-on-scroll">
            <div class="row align-items-center">
                <div class="col-lg-8">
                    <div class="service-icon">
                        <i class="fas fa-building"></i>
                    </div>
                    <h2 class="display-5 fw-bold mb-3">Professional Business Setup in UAE</h2>
                    <p class="fs-5 mb-4">
                        Starting a business in the UAE requires navigating complex regulations and procedures. Our comprehensive business setup services ensure your company is established quickly, legally, and with full compliance to UAE business laws.
                    </p>
                    <div class="d-flex flex-wrap gap-3">
                        <span class="badge bg-emerald-100 text-emerald-700 fs-6 px-3 py-2">7-15 Days Processing</span>
                        <span class="badge bg-emerald-100 text-emerald-700 fs-6 px-3 py-2">100% Legal Compliance</span>
                        <span class="badge bg-emerald-100 text-emerald-700 fs-6 px-3 py-2">Full Documentation</span>
                    </div>
                </div>
                <div class="col-lg-4">
                    <img src="{{asset('images/bank-account-opening.jpg')}}"
                         alt="Business Setup" 
                         class="img-fluid rounded-3 shadow">
                </div>
            </div>
        </div>
    </section>

    <!-- What We Offer -->
    <section class="py-5 bg-white">
        <div class="container">
            <div class="row mb-5">
                <div class="col-lg-8 mx-auto text-center">
                    <h2 class="display-6 fw-bold mb-3 animate-on-scroll">What We Offer</h2>
                    <p class="fs-5 text-muted animate-on-scroll">
                        Complete business setup solutions tailored to your specific needs and business type.
                    </p>
                </div>
            </div>
            <div class="row g-4">
                <div class="col-md-6 col-lg-4">
                    <div class="feature-card animate-on-scroll">
                        <div class="mb-3">
                            <i class="fas fa-file-alt text-emerald-600 fs-2"></i>
                        </div>
                        <h4>Company Registration</h4>
                        <p>Complete company registration process including name reservation, MOA preparation, and official registration with relevant authorities.</p>
                    </div>
                </div>
                <div class="col-md-6 col-lg-4">
                    <div class="feature-card animate-on-scroll">
                        <div class="mb-3">
                            <i class="fas fa-certificate text-emerald-600 fs-2"></i>
                        </div>
                        <h4>Trade License</h4>
                        <p>Obtain the appropriate trade license for your business activity, whether commercial, professional, or industrial.</p>
                    </div>
                </div>
                <div class="col-md-6 col-lg-4">
                    <div class="feature-card animate-on-scroll">
                        <div class="mb-3">
                            <i class="fas fa-home text-emerald-600 fs-2"></i>
                        </div>
                        <h4>Office Setup</h4>
                        <p>Assistance with office space selection, lease agreements, and meeting all physical presence requirements.</p>
                    </div>
                </div>
                <div class="col-md-6 col-lg-4">
                    <div class="feature-card animate-on-scroll">
                        <div class="mb-3">
                            <i class="fas fa-handshake text-emerald-600 fs-2"></i>
                        </div>
                        <h4>Partner Setup</h4>
                        <p>Local sponsor arrangement and partnership agreements to meet UAE ownership requirements.</p>
                    </div>
                </div>
                <div class="col-md-6 col-lg-4">
                    <div class="feature-card animate-on-scroll">
                        <div class="mb-3">
                            <i class="fas fa-shield-alt text-emerald-600 fs-2"></i>
                        </div>
                        <h4>Legal Compliance</h4>
                        <p>Ensure full compliance with UAE commercial laws, labor laws, and industry-specific regulations.</p>
                    </div>
                </div>
                <div class="col-md-6 col-lg-4">
                    <div class="feature-card animate-on-scroll">
                        <div class="mb-3">
                            <i class="fas fa-headset text-emerald-600 fs-2"></i>
                        </div>
                        <h4>Ongoing Support</h4>
                        <p>Post-setup support including license renewals, compliance monitoring, and business expansion guidance.</p>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- Process -->
    <section class="py-5">
        <div class="container">
            <div class="row mb-5">
                <div class="col-lg-8 mx-auto text-center">
                    <h2 class="display-6 fw-bold mb-3 animate-on-scroll">Our Process</h2>
                    <p class="fs-5 text-muted animate-on-scroll">
                        Simple, transparent, and efficient process to get your business up and running.
                    </p>
                </div>
            </div>
            <div class="row g-4">
                <div class="col-md-6 col-lg-3">
                    <div class="process-step animate-on-scroll">
                        <div class="step-number">1</div>
                        <h4>Consultation</h4>
                        <p>Free initial consultation to understand your business needs and determine the best setup structure.</p>
                    </div>
                </div>
                <div class="col-md-6 col-lg-3">
                    <div class="process-step animate-on-scroll">
                        <div class="step-number">2</div>
                        <h4>Documentation</h4>
                        <p>Prepare and collect all required documents including NOCs, passport copies, and business plans.</p>
                    </div>
                </div>
                <div class="col-md-6 col-lg-3">
                    <div class="process-step animate-on-scroll">
                        <div class="step-number">3</div>
                        <h4>Registration</h4>
                        <p>Submit applications to relevant authorities and handle all registration procedures.</p>
                    </div>
                </div>
                <div class="col-md-6 col-lg-3">
                    <div class="process-step animate-on-scroll">
                        <div class="step-number">4</div>
                        <h4>Completion</h4>
                        <p>Deliver all completed documents and provide ongoing support for your business operations.</p>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- Requirements -->
    <section class="py-5 bg-white">
        <div class="container">
            <div class="row">
                <div class="col-lg-6">
                    <div class="animate-on-scroll">
                        <h2 class="display-6 fw-bold mb-4">Requirements</h2>
                        <div class="requirements-list">
                            <h5 class="mb-3">Documents Required:</h5>
                            <ul>
                                <li><i class="fas fa-check"></i> Passport copies of all partners/shareholders</li>
                                <li><i class="fas fa-check"></i> UAE residence visa copies (if applicable)</li>
                                <li><i class="fas fa-check"></i> No Objection Certificate (NOC) from current employer</li>
                                <li><i class="fas fa-check"></i> Educational certificates (for professional licenses)</li>
                                <li><i class="fas fa-check"></i> Experience certificates (if required)</li>
                                <li><i class="fas fa-check"></i> Business plan and activity description</li>
                                <li><i class="fas fa-check"></i> Office lease agreement or Ejari</li>
                                <li><i class="fas fa-check"></i> Initial approval certificate</li>
                            </ul>
                        </div>
                    </div>
                </div>
                <div class="col-lg-6">
                    <div class="animate-on-scroll">
                        <h2 class="display-6 fw-bold mb-4">Business Types</h2>
                        <div class="requirements-list">
                            <h5 class="mb-3">We Handle All Business Types:</h5>
                            <ul>
                                <li><i class="fas fa-building"></i> Limited Liability Company (LLC)</li>
                                <li><i class="fas fa-user-tie"></i> Sole Proprietorship</li>
                                <li><i class="fas fa-handshake"></i> Partnership</li>
                                <li><i class="fas fa-briefcase"></i> Professional Services</li>
                                <li><i class="fas fa-store"></i> Commercial Trading</li>
                                <li><i class="fas fa-cogs"></i> Industrial/Manufacturing</li>
                                <li><i class="fas fa-globe"></i> Import/Export</li>
                                <li><i class="fas fa-laptop"></i> E-commerce</li>
                            </ul>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- Pricing -->
    <section class="py-5">
        <div class="container">
            <div class="row mb-5">
                <div class="col-lg-8 mx-auto text-center">
                    <h2 class="display-6 fw-bold mb-3 animate-on-scroll">Pricing</h2>
                    <p class="fs-5 text-muted animate-on-scroll">
                        Transparent pricing with no hidden costs. Get a custom quote based on your specific needs.
                    </p>
                </div>
            </div>
            <div class="row g-4">
                <div class="col-md-6 col-lg-4">
                    <div class="pricing-card animate-on-scroll">
                        <h4>Basic Setup</h4>
                        <div class="price-tag">From AED 15,000</div>
                        <p class="text-muted mb-3">For simple business structures</p>
                        <ul class="list-unstyled">
                            <li>✓ Company Registration</li>
                            <li>✓ Trade License</li>
                            <li>✓ Initial Approval</li>
                            <li>✓ Basic Documentation</li>
                        </ul>
                    </div>
                </div>
                <div class="col-md-6 col-lg-4">
                    <div class="pricing-card animate-on-scroll">
                        <h4>Professional Setup</h4>
                        <div class="price-tag">From AED 25,000</div>
                        <p class="text-muted mb-3">For professional services</p>
                        <ul class="list-unstyled">
                            <li>✓ Everything in Basic</li>
                            <li>✓ Professional License</li>
                            <li>✓ Office Setup Assistance</li>
                            <li>✓ Partner Arrangement</li>
                            <li>✓ 1 Year Support</li>
                        </ul>
                    </div>
                </div>
                <div class="col-md-6 col-lg-4">
                    <div class="pricing-card animate-on-scroll">
                        <h4>Premium Setup</h4>
                        <div class="price-tag">Custom Quote</div>
                        <p class="text-muted mb-3">For complex businesses</p>
                        <ul class="list-unstyled">
                            <li>✓ Everything in Professional</li>
                            <li>✓ Multiple Licenses</li>
                            <li>✓ Bank Account Opening</li>
                            <li>✓ VAT Registration</li>
                            <li>✓ Full Compliance Setup</li>
                        </ul>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- CTA -->
    <section class="py-5" style="background: linear-gradient(135deg, var(--emerald-600), var(--blue-600));">
        <div class="container">
            <div class="row justify-content-center text-center">
                <div class="col-lg-8">
                    <div class="animate-on-scroll text-white">
                        <h2 class="display-5 fw-bold mb-4">Ready to Start Your Business?</h2>
                        <p class="fs-5 mb-4">
                            Get a free consultation and custom quote for your business setup needs. Our experts are ready to help you establish your business in the UAE.
                        </p>
                        <div class="d-flex flex-column flex-sm-row gap-3 justify-content-center">
                            <a href="{{route('contact')}}" class="btn btn-light btn-lg px-4 py-3">
                                <i class="fas fa-phone me-2"></i>
                                Get Free Consultation
                            </a>
                            <a href="https://wa.me/503667476" class="btn btn-outline-light btn-lg px-4 py-3">
                                <i class="fab fa-whatsapp me-2"></i>
                                WhatsApp Us
                            </a>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

 
@endsection