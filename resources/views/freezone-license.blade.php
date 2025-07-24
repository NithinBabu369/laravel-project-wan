@extends('components.layout')
@section('title')
    freezone-license
@endsection
@section('content')
    <!-- Page Header -->
    <section class="page-header">
        <div class="container">
            <nav aria-label="breadcrumb">
                <ol class="breadcrumb">
                    <li class="breadcrumb-item"><a href="{{route('index')}}">Home</a></li>
                    <li class="breadcrumb-item"><a href="{{route('services')}}">Services</a></li>
                    <li class="breadcrumb-item active">Freezone & Offshore License</li>
                </ol>
            </nav>
            <h1 class="display-4 fw-bold">Freezone & Offshore License</h1>
            <p class="lead">Specialized assistance for freezone and offshore business licensing across UAE.</p>
        </div>
    </section>

    <!-- Service Hero -->
    <section class="container mb-5">
        <div class="service-hero animate-on-scroll">
            <div class="row align-items-center">
                <div class="col-lg-8">
                    <div class="service-icon">
                        <i class="fas fa-globe"></i>
                    </div>
                    <h2 class="display-5 fw-bold mb-3">Freezone & Offshore Business Setup</h2>
                    <p class="fs-5 mb-4">
                        Establish your business in UAE's prestigious freezones or set up offshore companies with maximum flexibility and tax advantages. Our experts guide you through the entire process to choose the best jurisdiction for your business needs.
                    </p>
                    <div class="d-flex flex-wrap gap-3">
                        <span class="badge bg-emerald-100 text-emerald-700 fs-6 px-3 py-2">10-20 Days Processing</span>
                        <span class="badge bg-emerald-100 text-emerald-700 fs-6 px-3 py-2">100% Ownership</span>
                        <span class="badge bg-emerald-100 text-emerald-700 fs-6 px-3 py-2">Tax Benefits</span>
                    </div>
                </div>
                <div class="col-lg-4">
                    <img src="{{asset('images/bank-account-opening.jpg')}}"  
                         alt="Freezone License" 
                         class="img-fluid rounded-3 shadow">
                </div>
            </div>
        </div>
    </section>

    <!-- Freezone Options -->
    <section class="py-5 bg-white">
        <div class="container">
            <div class="row mb-5">
                <div class="col-lg-8 mx-auto text-center">
                    <h2 class="display-6 fw-bold mb-3 animate-on-scroll">Popular Freezone Options</h2>
                    <p class="fs-5 text-muted animate-on-scroll">
                        Choose from UAE's leading freezones, each offering unique advantages for different business types.
                    </p>
                </div>
            </div>
            <div class="row g-4">
                <div class="col-md-6 col-lg-4">
                    <div class="freezone-card animate-on-scroll">
                        <div class="freezone-icon">
                            <i class="fas fa-gem"></i>
                        </div>
                        <h4>DMCC - Dubai</h4>
                        <p>Dubai Multi Commodities Centre - Leading freezone for trading and commodities businesses.</p>
                        <ul class="list-unstyled">
                            <li>✓ 100% Foreign Ownership</li>
                            <li>✓ No Corporate Tax</li>
                            <li>✓ Global Trading Hub</li>
                            <li>✓ Premium Location</li>
                        </ul>
                    </div>
                </div>
                <div class="col-md-6 col-lg-4">
                    <div class="freezone-card animate-on-scroll">
                        <div class="freezone-icon">
                            <i class="fas fa-chart-line"></i>
                        </div>
                        <h4>DIFC - Dubai</h4>
                        <p>Dubai International Financial Centre - Premier financial services freezone in the region.</p>
                        <ul class="list-unstyled">
                            <li>✓ Financial Services Hub</li>
                            <li>✓ Common Law Jurisdiction</li>
                            <li>✓ Independent Regulator</li>
                            <li>✓ Global Recognition</li>
                        </ul>
                    </div>
                </div>
                <div class="col-md-6 col-lg-4">
                    <div class="freezone-card animate-on-scroll">
                        <div class="freezone-icon">
                            <i class="fas fa-landmark"></i>
                        </div>
                        <h4>ADGM - Abu Dhabi</h4>
                        <p>Abu Dhabi Global Market - International financial centre with English common law.</p>
                        <ul class="list-unstyled">
                            <li>✓ English Common Law</li>
                            <li>✓ Financial Services</li>
                            <li>✓ Capital City Advantage</li>
                            <li>✓ Government Backing</li>
                        </ul>
                    </div>
                </div>
                <div class="col-md-6 col-lg-4">
                    <div class="freezone-card animate-on-scroll">
                        <div class="freezone-icon">
                            <i class="fas fa-laptop-code"></i>
                        </div>
                        <h4>DAFZA - Dubai</h4>
                        <p>Dubai Airport Freezone - Ideal for logistics, aviation, and technology companies.</p>
                        <ul class="list-unstyled">
                            <li>✓ Airport Proximity</li>
                            <li>✓ Logistics Hub</li>
                            <li>✓ Technology Focus</li>
                            <li>✓ Quick Setup</li>
                        </ul>
                    </div>
                </div>
                <div class="col-md-6 col-lg-4">
                    <div class="freezone-card animate-on-scroll">
                        <div class="freezone-icon">
                            <i class="fas fa-ship"></i>
                        </div>
                        <h4>Jafza - Dubai</h4>
                        <p>Jebel Ali Freezone - World's largest and most successful freezone for trade and manufacturing.</p>
                        <ul class="list-unstyled">
                            <li>✓ World's Largest Port</li>
                            <li>✓ Manufacturing Hub</li>
                            <li>✓ Re-export Facilities</li>
                            <li>✓ Established Network</li>
                        </ul>
                    </div>
                </div>
                <div class="col-md-6 col-lg-4">
                    <div class="freezone-card animate-on-scroll">
                        <div class="freezone-icon">
                            <i class="fas fa-satellite-dish"></i>
                        </div>
                        <h4>Dubai Media City</h4>
                        <p>Leading hub for media, marketing, and creative industries in the Middle East.</p>
                        <ul class="list-unstyled">
                            <li>✓ Media & Creative Hub</li>
                            <li>✓ Marketing Companies</li>
                            <li>✓ Digital Agencies</li>
                            <li>✓ Regional Presence</li>
                        </ul>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- Benefits -->
    <section class="py-5">
        <div class="container">
            <div class="row">
                <div class="col-lg-6">
                    <div class="animate-on-scroll">
                        <h2 class="display-6 fw-bold mb-4">Freezone Benefits</h2>
                        <div class="benefits-section">
                            <h5 class="mb-3">Why Choose Freezone Setup?</h5>
                            <ul class="list-unstyled">
                                <li class="mb-2"><i class="fas fa-check text-emerald-600 me-2"></i> 100% foreign ownership allowed</li>
                                <li class="mb-2"><i class="fas fa-check text-emerald-600 me-2"></i> No corporate tax (subject to conditions)</li>
                                <li class="mb-2"><i class="fas fa-check text-emerald-600 me-2"></i> No personal income tax</li>
                                <li class="mb-2"><i class="fas fa-check text-emerald-600 me-2"></i> Full repatriation of capital and profits</li>
                                <li class="mb-2"><i class="fas fa-check text-emerald-600 me-2"></i> No currency restrictions</li>
                                <li class="mb-2"><i class="fas fa-check text-emerald-600 me-2"></i> Streamlined business setup process</li>
                                <li class="mb-2"><i class="fas fa-check text-emerald-600 me-2"></i> Access to world-class infrastructure</li>
                                <li class="mb-2"><i class="fas fa-check text-emerald-600 me-2"></i> Strategic location between East and West</li>
                            </ul>
                        </div>
                    </div>
                </div>
                <div class="col-lg-6">
                    <div class="animate-on-scroll">
                        <h2 class="display-6 fw-bold mb-4">Offshore Benefits</h2>
                        <div class="benefits-section">
                            <h5 class="mb-3">Why Choose Offshore Setup?</h5>
                            <ul class="list-unstyled">
                                <li class="mb-2"><i class="fas fa-check text-emerald-600 me-2"></i> International business opportunities</li>
                                <li class="mb-2"><i class="fas fa-check text-emerald-600 me-2"></i> Asset protection and privacy</li>
                                <li class="mb-2"><i class="fas fa-check text-emerald-600 me-2"></i> Tax optimization strategies</li>
                                <li class="mb-2"><i class="fas fa-check text-emerald-600 me-2"></i> Minimal reporting requirements</li>
                                <li class="mb-2"><i class="fas fa-check text-emerald-600 me-2"></i> Flexible corporate structure</li>
                                <li class="mb-2"><i class="fas fa-check text-emerald-600 me-2"></i> Global banking access</li>
                                <li class="mb-2"><i class="fas fa-check text-emerald-600 me-2"></i> International trade facilitation</li>
                                <li class="mb-2"><i class="fas fa-check text-emerald-600 me-2"></i> Holding company structures</li>
                            </ul>
                        </div>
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
                    <h2 class="display-6 fw-bold mb-3 animate-on-scroll">Our Setup Process</h2>
                    <p class="fs-5 text-muted animate-on-scroll">
                        Step-by-step process to establish your freezone or offshore company.
                    </p>
                </div>
            </div>
            <div class="row g-4">
                <div class="col-md-6 col-lg-3">
                    <div class="text-center animate-on-scroll">
                        <div class="bg-emerald-600 text-white rounded-circle d-inline-flex align-items-center justify-content-center mb-3" style="width: 60px; height: 60px;">
                            <span class="fw-bold fs-4">1</span>
                        </div>
                        <h5>Consultation</h5>
                        <p>Assess your business needs and recommend the best freezone or offshore jurisdiction.</p>
                    </div>
                </div>
                <div class="col-md-6 col-lg-3">
                    <div class="text-center animate-on-scroll">
                        <div class="bg-emerald-600 text-white rounded-circle d-inline-flex align-items-center justify-content-center mb-3" style="width: 60px; height: 60px;">
                            <span class="fw-bold fs-4">2</span>
                        </div>
                        <h5>Documentation</h5>
                        <p>Prepare all required documents including passport copies, business plans, and applications.</p>
                    </div>
                </div>
                <div class="col-md-6 col-lg-3">
                    <div class="text-center animate-on-scroll">
                        <div class="bg-emerald-600 text-white rounded-circle d-inline-flex align-items-center justify-content-center mb-3" style="width: 60px; height: 60px;">
                            <span class="fw-bold fs-4">3</span>
                        </div>
                        <h5>Registration</h5>
                        <p>Submit applications to the chosen freezone authority and handle all registration procedures.</p>
                    </div>
                </div>
                <div class="col-md-6 col-lg-3">
                    <div class="text-center animate-on-scroll">
                        <div class="bg-emerald-600 text-white rounded-circle d-inline-flex align-items-center justify-content-center mb-3" style="width: 60px; height: 60px;">
                            <span class="fw-bold fs-4">4</span>
                        </div>
                        <h5>Completion</h5>
                        <p>Receive your license and certificates, complete bank account opening, and start operations.</p>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- Industries -->
    <section class="py-5">
        <div class="container">
            <div class="row mb-5">
                <div class="col-lg-8 mx-auto text-center">
                    <h2 class="display-6 fw-bold mb-3 animate-on-scroll">Industries We Serve</h2>
                    <p class="fs-5 text-muted animate-on-scroll">
                        We help businesses across various industries establish their presence in UAE freezones.
                    </p>
                </div>
            </div>
            <div class="row g-4">
                <div class="col-md-6 col-lg-3">
                    <div class="text-center animate-on-scroll">
                        <div class="bg-emerald-100 text-emerald-600 rounded-circle d-inline-flex align-items-center justify-content-center mb-3" style="width: 80px; height: 80px;">
                            <i class="fas fa-handshake fs-2"></i>
                        </div>
                        <h5>Trading</h5>
                        <p class="text-muted">Import, export, and re-export trading companies</p>
                    </div>
                </div>
                <div class="col-md-6 col-lg-3">
                    <div class="text-center animate-on-scroll">
                        <div class="bg-emerald-100 text-emerald-600 rounded-circle d-inline-flex align-items-center justify-content-center mb-3" style="width: 80px; height: 80px;">
                            <i class="fas fa-laptop fs-2"></i>
                        </div>
                        <h5>Technology</h5>
                        <p class="text-muted">IT services, software development, and tech startups</p>
                    </div>
                </div>
                <div class="col-md-6 col-lg-3">
                    <div class="text-center animate-on-scroll">
                        <div class="bg-emerald-100 text-emerald-600 rounded-circle d-inline-flex align-items-center justify-content-center mb-3" style="width: 80px; height: 80px;">
                            <i class="fas fa-chart-bar fs-2"></i>
                        </div>
                        <h5>Financial Services</h5>
                        <p class="text-muted">Banking, investment, and financial consulting services</p>
                    </div>
                </div>
                <div class="col-md-6 col-lg-3">
                    <div class="text-center animate-on-scroll">
                        <div class="bg-emerald-100 text-emerald-600 rounded-circle d-inline-flex align-items-center justify-content-center mb-3" style="width: 80px; height: 80px;">
                            <i class="fas fa-paint-brush fs-2"></i>
                        </div>
                        <h5>Creative</h5>
                        <p class="text-muted">Media, advertising, and creative agencies</p>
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
                        <h2 class="display-5 fw-bold mb-4">Ready to Establish Your Freezone Business?</h2>
                        <p class="fs-5 mb-4">
                            Take advantage of UAE's world-class business environment. Get expert guidance on choosing the right freezone for your business.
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