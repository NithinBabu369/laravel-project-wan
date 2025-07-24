@extends('components.layout')
@section('title')
    Services
@endsection
@section('content')

    <!-- Page Header -->
    <section class="page-header">
        <div class="container">
            <nav aria-label="breadcrumb">
                <ol class="breadcrumb">
                    <li class="breadcrumb-item"><a href="{{route('index')}}">Home</a></li>
                    <li class="breadcrumb-item active">Services</li>
                </ol>
            </nav>
            <h1 class="display-4 fw-bold">Our Services</h1>
            <p class="lead">Comprehensive business solutions for your UAE business setup and documentation needs.</p>
        </div>
    </section>

    <!-- Services Grid -->
    <section class="py-5">
        <div class="container">
            <div class="row g-4">
                <!-- Business Setup -->
                <div class="col-md-6 col-lg-4">
                    <div class="service-card animate-on-scroll">
                        <div class="service-icon">
                            <i class="fas fa-building"></i>
                        </div>
                        <div class="d-flex justify-content-between align-items-start mb-3">
                            <h3 class="h4 mb-0">Business Setup</h3>
                            <span class="price-badge">Varies</span>
                        </div>
                        <p class="text-muted mb-3">Complete business establishment services in UAE with full compliance and documentation support.</p>
                        
                        <ul class="service-features">
                            <li><i class="fas fa-check"></i> Company Registration</li>
                            <li><i class="fas fa-check"></i> Trade License</li>
                            <li><i class="fas fa-check"></i> Legal Documentation</li>
                            <li><i class="fas fa-check"></i> Compliance Setup</li>
                            <li><i class="fas fa-check"></i> Office Setup Assistance</li>
                        </ul>
                        
                        <div class="d-flex justify-content-between align-items-center mt-auto">
                            <span class="timeline-badge">
                                <i class="fas fa-clock me-1"></i>
                                7-15 days
                            </span>
                            <a href="{{route('business-setup')}}" class="btn btn-emerald">Learn More</a>
                        </div>
                    </div>
                </div>

                <!-- Visa Process -->
                <div class="col-md-6 col-lg-4">
                    <div class="service-card animate-on-scroll stagger-animation">
                        <div class="service-icon">
                            <i class="fas fa-passport"></i>
                        </div>
                        <div class="d-flex justify-content-between align-items-start mb-3">
                            <h3 class="h4 mb-0">Visa Process & Golden Visa</h3>
                            <span class="price-badge">Varies</span>
                        </div>
                        <p class="text-muted mb-3">Professional visa processing services including Golden Visa applications with expert guidance.</p>
                        
                        <ul class="service-features">
                            <li><i class="fas fa-check"></i> Employment Visa</li>
                            <li><i class="fas fa-check"></i> Golden Visa</li>
                            <li><i class="fas fa-check"></i> Family Visa</li>
                            <li><i class="fas fa-check"></i> Visit Visa</li>
                            <li><i class="fas fa-check"></i> Visa Renewal</li>
                        </ul>
                        
                        <div class="d-flex justify-content-between align-items-center mt-auto">
                            <span class="timeline-badge">
                                <i class="fas fa-clock me-1"></i>
                                5-10 days
                            </span>
                            <a href="{{route('visa-process')}}" class="btn btn-emerald">Learn More</a>
                        </div>
                    </div>
                </div>

                <!-- External Approvals -->
                <div class="col-md-6 col-lg-4">
                    <div class="service-card animate-on-scroll">
                        <div class="service-icon">
                            <i class="fas fa-check-circle"></i>
                        </div>
                        <div class="d-flex justify-content-between align-items-start mb-3">
                            <h3 class="h4 mb-0">External Approvals</h3>
                            <span class="price-badge">Varies</span>
                        </div>
                        <p class="text-muted mb-3">All necessary external approvals and regulatory clearances for your business operations.</p>
                        
                        <ul class="service-features">
                            <li><i class="fas fa-check"></i> Ministry Approvals</li>
                            <li><i class="fas fa-check"></i> Municipality Permits</li>
                            <li><i class="fas fa-check"></i> Health Department</li>
                            <li><i class="fas fa-check"></i> Fire Department</li>
                            <li><i class="fas fa-check"></i> Industry Specific</li>
                        </ul>
                        
                        <div class="d-flex justify-content-between align-items-center mt-auto">
                            <span class="timeline-badge">
                                <i class="fas fa-clock me-1"></i>
                                3-7 days
                            </span>
                            <a href="{{route('externel-approvals')}}" class="btn btn-emerald">Learn More</a>
                        </div>
                    </div>
                </div>

                <!-- Freezone License -->
                <div class="col-md-6 col-lg-4">
                    <div class="service-card animate-on-scroll stagger-animation">
                        <div class="service-icon">
                            <i class="fas fa-globe"></i>
                        </div>
                        <div class="d-flex justify-content-between align-items-start mb-3">
                            <h3 class="h4 mb-0">Freezone & Offshore License</h3>
                            <span class="price-badge">Varies</span>
                        </div>
                        <p class="text-muted mb-3">Specialized assistance for freezone and offshore business licensing across UAE.</p>
                        
                        <ul class="service-features">
                            <li><i class="fas fa-check"></i> DIFC License</li>
                            <li><i class="fas fa-check"></i> ADGM License</li>
                            <li><i class="fas fa-check"></i> DMCC License</li>
                            <li><i class="fas fa-check"></i> Offshore Company</li>
                            <li><i class="fas fa-check"></i> Consultation</li>
                        </ul>
                        
                        <div class="d-flex justify-content-between align-items-center mt-auto">
                            <span class="timeline-badge">
                                <i class="fas fa-clock me-1"></i>
                                10-20 days
                            </span>
                            <a href="{{route('freezone-license')}}" class="btn btn-emerald">Learn More</a>
                        </div>
                    </div>
                </div>

                <!-- Bank Account -->
                <div class="col-md-6 col-lg-4">
                    <div class="service-card animate-on-scroll">
                        <div class="service-icon">
                            <i class="fas fa-credit-card"></i>
                        </div>
                        <div class="d-flex justify-content-between align-items-start mb-3">
                            <h3 class="h4 mb-0">Bank Account Opening</h3>
                            <span class="price-badge">Varies</span>
                        </div>
                        <p class="text-muted mb-3">Streamlined bank account opening process with major UAE banks for businesses.</p>
                        
                        <ul class="service-features">
                            <li><i class="fas fa-check"></i> Corporate Account</li>
                            <li><i class="fas fa-check"></i> Current Account</li>
                            <li><i class="fas fa-check"></i> Savings Account</li>
                            <li><i class="fas fa-check"></i> Multi-Currency</li>
                            <li><i class="fas fa-check"></i> Online Banking</li>
                        </ul>
                        
                        <div class="d-flex justify-content-between align-items-center mt-auto">
                            <span class="timeline-badge">
                                <i class="fas fa-clock me-1"></i>
                                5-15 days
                            </span>
                            <a href="{{route('bank-account')}}" class="btn btn-emerald">Learn More</a>
                        </div>
                    </div>
                </div>

                <!-- VAT Registration -->
                <div class="col-md-6 col-lg-4">
                    <div class="service-card animate-on-scroll stagger-animation">
                        <div class="service-icon">
                            <i class="fas fa-users"></i>
                        </div>
                        <div class="d-flex justify-content-between align-items-start mb-3">
                            <h3 class="h4 mb-0">VAT & Corporate Registration</h3>
                            <span class="price-badge">Varies</span>
                        </div>
                        <p class="text-muted mb-3">Complete VAT registration and corporate compliance services for UAE businesses.</p>
                        
                        <ul class="service-features">
                            <li><i class="fas fa-check"></i> VAT Registration</li>
                            <li><i class="fas fa-check"></i> Corporate Tax</li>
                            <li><i class="fas fa-check"></i> Compliance</li>
                            <li><i class="fas fa-check"></i> Filing Services</li>
                            <li><i class="fas fa-check"></i> Consultation</li>
                        </ul>
                        
                        <div class="d-flex justify-content-between align-items-center mt-auto">
                            <span class="timeline-badge">
                                <i class="fas fa-clock me-1"></i>
                                3-5 days
                            </span>
                            <a href="{{route('vat-registration')}}" class="btn btn-emerald">Learn More</a>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- Why Choose Our Services -->
    <section class="py-5 bg-white">
        <div class="container">
            <div class="row align-items-center">
                <div class="col-lg-6">
                    <div class="animate-on-scroll">
                        <h2 class="section-title">Why Choose Our Services?</h2>
                        <p class="fs-5 mb-4">
                            We provide comprehensive business solutions that save you time, money, and ensure complete compliance with UAE regulations.
                        </p>
                        <div class="row">
                            <div class="col-sm-6">
                                <div class="d-flex align-items-start mb-3">
                                    <div class="me-3">
                                        <i class="fas fa-star text-warning fs-4"></i>
                                    </div>
                                    <div>
                                        <h6>Expert Guidance</h6>
                                        <p class="mb-0">Professional consultants with years of experience</p>
                                    </div>
                                </div>
                            </div>
                            <div class="col-sm-6">
                                <div class="d-flex align-items-start mb-3">
                                    <div class="me-3">
                                        <i class="fas fa-shield-alt text-success fs-4"></i>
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
                                        <i class="fas fa-clock text-primary fs-4"></i>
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
                                        <i class="fas fa-headset text-info fs-4"></i>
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
                        <img src="{{asset('images/uae-business-services.jpg')}}" 
                             alt="UAE Business Services" 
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
                        <h2 class="display-5 fw-bold mb-4">Ready to Get Started?</h2>
                        <p class="fs-5 mb-4">
                            Contact us today for a free consultation and let us help you choose the right services for your business needs.
                        </p>
                        <div class="d-flex flex-column flex-sm-row gap-3 justify-content-center">
                            <a href="{{route('contact')}}" class="btn btn-light btn-lg px-4 py-3">
                                <i class="fas fa-phone me-2"></i>
                                Get Free Quote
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
   