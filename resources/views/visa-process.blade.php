@extends('components.layout')
@section('title')
    visa-process
@endsection
@section('content')

    <!-- Page Header -->
    <section class="page-header">
        <div class="container">
            <nav aria-label="breadcrumb">
                <ol class="breadcrumb">
                    <li class="breadcrumb-item"><a href="{{route('index')}}">Home</a></li>
                    <li class="breadcrumb-item"><a href="{{route('services')}}">Services</a></li>
                    <li class="breadcrumb-item active">Visa Processing</li>
                </ol>
            </nav>
            <h1 class="display-4 fw-bold">Visa Processing & Golden Visa</h1>
            <p class="lead">Professional visa processing services including Golden Visa applications with expert guidance.</p>
        </div>
    </section>

    <!-- Service Hero -->
    <section class="container mb-5">
        <div class="service-hero animate-on-scroll">
            <div class="row align-items-center">
                <div class="col-lg-8">
                    <div class="service-icon">
                        <i class="fas fa-passport"></i>
                    </div>
                    <h2 class="display-5 fw-bold mb-3">Expert Visa Processing Services</h2>
                    <p class="fs-5 mb-4">
                        Navigate the complex UAE visa system with confidence. Our experienced team handles all types of visa applications, from employment visas to the prestigious Golden Visa program, ensuring a smooth and successful process.
                    </p>
                    <div class="d-flex flex-wrap gap-3">
                        <span class="badge bg-emerald-100 text-emerald-700 fs-6 px-3 py-2">5-10 Days Processing</span>
                        <span class="badge bg-emerald-100 text-emerald-700 fs-6 px-3 py-2">99% Success Rate</span>
                        <span class="badge bg-emerald-100 text-emerald-700 fs-6 px-3 py-2">Expert Guidance</span>
                    </div>
                </div>
                <div class="col-lg-4">
                    <img src="{{asset('images/uae-business-services.jpg')}}" 
                         alt="Visa Processing" 
                         class="img-fluid rounded-3 shadow">
                </div>
            </div>
        </div>
    </section>

    <!-- Golden Visa Highlight -->
    <section class="container mb-5">
        <div class="golden-visa-card animate-on-scroll">
            <div class="row align-items-center">
                <div class="col-lg-8">
                    <h2 class="display-6 fw-bold mb-3">
                        <i class="fas fa-crown me-3"></i>
                        UAE Golden Visa Program
                    </h2>
                    <p class="fs-5 mb-4">
                        The UAE Golden Visa offers long-term residence for 5 or 10 years, providing stability and numerous benefits for investors, entrepreneurs, skilled professionals, and talented individuals.
                    </p>
                    <div class="row">
                        <div class="col-md-6">
                            <h6>✓ 5-10 Year Residence</h6>
                            <h6>✓ No Sponsor Required</h6>
                            <h6>✓ Family Inclusion</h6>
                        </div>
                        <div class="col-md-6">
                            <h6>✓ Multiple Entry Visa</h6>
                            <h6>✓ Business Ownership</h6>
                            <h6>✓ Investment Opportunities</h6>
                        </div>
                    </div>
                </div>
                <div class="col-lg-4 text-center">
                    <div class="display-1 mb-3">
                        <i class="fas fa-medal text-warning"></i>
                    </div>
                    <a href="{{route('contact')}}" class="btn btn-gold btn-lg">Apply for Golden Visa</a>
                </div>
            </div>
        </div>
    </section>

    <!-- Visa Types -->
    <section class="py-5 bg-white">
        <div class="container">
            <div class="row mb-5">
                <div class="col-lg-8 mx-auto text-center">
                    <h2 class="display-6 fw-bold mb-3 animate-on-scroll">Visa Types We Handle</h2>
                    <p class="fs-5 text-muted animate-on-scroll">
                        Comprehensive visa processing services for all categories and purposes.
                    </p>
                </div>
            </div>
            <div class="row g-4">
                <div class="col-md-6 col-lg-4">
                    <div class="visa-type-card animate-on-scroll">
                        <div class="visa-icon">
                            <i class="fas fa-briefcase"></i>
                        </div>
                        <h4>Employment Visa</h4>
                        <p>Work permits and employment visas for professionals joining UAE companies.</p>
                        <ul class="list-unstyled">
                            <li>✓ 2-3 Year Duration</li>
                            <li>✓ Renewable</li>
                            <li>✓ Family Sponsorship</li>
                        </ul>
                    </div>
                </div>
                <div class="col-md-6 col-lg-4">
                    <div class="visa-type-card animate-on-scroll">
                        <div class="visa-icon golden-visa-icon">
                            <i class="fas fa-crown"></i>
                        </div>
                        <h4>Golden Visa</h4>
                        <p>Long-term residence visa for investors, entrepreneurs, and skilled professionals.</p>
                        <ul class="list-unstyled">
                            <li>✓ 5-10 Year Duration</li>
                            <li>✓ Multiple Entry</li>
                            <li>✓ No Sponsor Required</li>
                        </ul>
                    </div>
                </div>
                <div class="col-md-6 col-lg-4">
                    <div class="visa-type-card animate-on-scroll">
                        <div class="visa-icon">
                            <i class="fas fa-users"></i>
                        </div>
                        <h4>Family Visa</h4>
                        <p>Residence visas for family members of UAE residents and citizens.</p>
                        <ul class="list-unstyled">
                            <li>✓ Spouse & Children</li>
                            <li>✓ Parents (conditions apply)</li>
                            <li>✓ Renewable</li>
                        </ul>
                    </div>
                </div>
                <div class="col-md-6 col-lg-4">
                    <div class="visa-type-card animate-on-scroll">
                        <div class="visa-icon">
                            <i class="fas fa-plane"></i>
                        </div>
                        <h4>Visit Visa</h4>
                        <p>Tourist and business visit visas for temporary stays in the UAE.</p>
                        <ul class="list-unstyled">
                            <li>✓ 30-90 Days</li>
                            <li>✓ Single/Multiple Entry</li>
                            <li>✓ Extendable</li>
                        </ul>
                    </div>
                </div>
                <div class="col-md-6 col-lg-4">
                    <div class="visa-type-card animate-on-scroll">
                        <div class="visa-icon">
                            <i class="fas fa-sync-alt"></i>
                        </div>
                        <h4>Visa Renewal</h4>
                        <p>Renewal services for existing visas before expiration.</p>
                        <ul class="list-unstyled">
                            <li>✓ Timely Processing</li>
                            <li>✓ Document Assistance</li>
                            <li>✓ Status Updates</li>
                        </ul>
                    </div>
                </div>
                <div class="col-md-6 col-lg-4">
                    <div class="visa-type-card animate-on-scroll">
                        <div class="visa-icon">
                            <i class="fas fa-exchange-alt"></i>
                        </div>
                        <h4>Status Change</h4>
                        <p>Converting from visit visa to residence visa or changing visa categories.</p>
                        <ul class="list-unstyled">
                            <li>✓ Visit to Residence</li>
                            <li>✓ Category Change</li>
                            <li>✓ Legal Compliance</li>
                        </ul>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- Golden Visa Categories -->
    <section class="py-5">
        <div class="container">
            <div class="row mb-5">
                <div class="col-lg-8 mx-auto text-center">
                    <h2 class="display-6 fw-bold mb-3 animate-on-scroll">Golden Visa Categories</h2>
                    <p class="fs-5 text-muted animate-on-scroll">
                        Multiple pathways to obtain the prestigious UAE Golden Visa.
                    </p>
                </div>
            </div>
            <div class="row g-4">
                <div class="col-md-6">
                    <div class="requirements-section animate-on-scroll">
                        <h5 class="mb-3">
                            <i class="fas fa-chart-line text-warning me-2"></i>
                            Investors (10 Years)
                        </h5>
                        <ul>
                            <li><i class="fas fa-check"></i> Investment of AED 10 million or more</li>
                            <li><i class="fas fa-check"></i> Real estate investment (minimum AED 5 million)</li>
                            <li><i class="fas fa-check"></i> Business establishment with capital requirement</li>
                            <li><i class="fas fa-check"></i> Investment in startups or funds</li>
                        </ul>
                    </div>
                </div>
                <div class="col-md-6">
                    <div class="requirements-section animate-on-scroll">
                        <h5 class="mb-3">
                            <i class="fas fa-rocket text-warning me-2"></i>
                            Entrepreneurs (5 Years)
                        </h5>
                        <ul>
                            <li><i class="fas fa-check"></i> Previous project with minimum AED 500,000</li>
                            <li><i class="fas fa-check"></i> Approval from UAE incubators</li>
                            <li><i class="fas fa-check"></i> Technical or specialized talents</li>
                            <li><i class="fas fa-check"></i> Innovative project ownership</li>
                        </ul>
                    </div>
                </div>
                <div class="col-md-6">
                    <div class="requirements-section animate-on-scroll">
                        <h5 class="mb-3">
                            <i class="fas fa-user-md text-warning me-2"></i>
                            Skilled Professionals (10 Years)
                        </h5>
                        <ul>
                            <li><i class="fas fa-check"></i> Doctors and healthcare professionals</li>
                            <li><i class="fas fa-check"></i> Scientists and researchers</li>
                            <li><i class="fas fa-check"></i> Engineers and IT professionals</li>
                            <li><i class="fas fa-check"></i> Minimum salary requirement</li>
                        </ul>
                    </div>
                </div>
                <div class="col-md-6">
                    <div class="requirements-section animate-on-scroll">
                        <h5 class="mb-3">
                            <i class="fas fa-graduation-cap text-warning me-2"></i>
                            Talented Individuals (5-10 Years)
                        </h5>
                        <ul>
                            <li><i class="fas fa-check"></i> Outstanding students</li>
                            <li><i class="fas fa-check"></i> Creative individuals</li>
                            <li><i class="fas fa-check"></i> Sports talents</li>
                            <li><i class="fas fa-check"></i> Cultural contributors</li>
                        </ul>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- Process -->
    <section class="py-5 bg-white">
        <div class="container">
            <div class="row mb-5">
                <div class="col-lg-8 mx-auto text-center">
                    <h2 class="display-6 fw-bold mb-3 animate-on-scroll">Our Process</h2>
                    <p class="fs-5 text-muted animate-on-scroll">
                        Simple, efficient, and transparent visa processing workflow.
                    </p>
                </div>
            </div>
            <div class="row g-4">
                <div class="col-md-6 col-lg-3">
                    <div class="text-center animate-on-scroll">
                        <div class="bg-emerald-600 text-white rounded-circle d-inline-flex align-items-center justify-content-center mb-3" style="width: 60px; height: 60px;">
                            <span class="fw-bold fs-4">1</span>
                        </div>
                        <h5>Initial Assessment</h5>
                        <p>Evaluate eligibility and determine the best visa category for your situation.</p>
                    </div>
                </div>
                <div class="col-md-6 col-lg-3">
                    <div class="text-center animate-on-scroll">
                        <div class="bg-emerald-600 text-white rounded-circle d-inline-flex align-items-center justify-content-center mb-3" style="width: 60px; height: 60px;">
                            <span class="fw-bold fs-4">2</span>
                        </div>
                        <h5>Document Preparation</h5>
                        <p>Gather and prepare all required documents with proper attestation and translation.</p>
                    </div>
                </div>
                <div class="col-md-6 col-lg-3">
                    <div class="text-center animate-on-scroll">
                        <div class="bg-emerald-600 text-white rounded-circle d-inline-flex align-items-center justify-content-center mb-3" style="width: 60px; height: 60px;">
                            <span class="fw-bold fs-4">3</span>
                        </div>
                        <h5>Application Submission</h5>
                        <p>Submit applications to relevant authorities and track progress throughout the process.</p>
                    </div>
                </div>
                <div class="col-md-6 col-lg-3">
                    <div class="text-center animate-on-scroll">
                        <div class="bg-emerald-600 text-white rounded-circle d-inline-flex align-items-center justify-content-center mb-3" style="width: 60px; height: 60px;">
                            <span class="fw-bold fs-4">4</span>
                        </div>
                        <h5>Visa Issuance</h5>
                        <p>Receive approved visa and complete any additional requirements like medical tests.</p>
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
                        <h2 class="display-5 fw-bold mb-4">Ready to Apply for Your Visa?</h2>
                        <p class="fs-5 mb-4">
                            Get expert guidance for your visa application. Our team has helped thousands of clients successfully obtain their UAE visas.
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