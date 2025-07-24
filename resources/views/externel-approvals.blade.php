
@extends('components.layout')
@section('title')
    externel-approvels
@endsection
@section('content')
    <!-- Page Header -->
    <section class="page-header">
        <div class="container">
            <nav aria-label="breadcrumb">
                <ol class="breadcrumb">
                    <li class="breadcrumb-item"><a href="{{route('index')}}">Home</a></li>
                    <li class="breadcrumb-item"><a href="{{route('services')}}">Services</a></li>
                    <li class="breadcrumb-item active">External Approvals</li>
                </ol>
            </nav>
            <h1 class="display-4 fw-bold">External Approvals</h1>
            <p class="lead">All necessary external approvals and regulatory clearances for your business operations.</p>
        </div>
    </section>

    <!-- Service Hero -->
    <section class="container mb-5">
        <div class="service-hero animate-on-scroll">
            <div class="row align-items-center">
                <div class="col-lg-8">
                    <div class="service-icon">
                        <i class="fas fa-check-circle"></i>
                    </div>
                    <h2 class="display-5 fw-bold mb-3">External Approvals & Regulatory Clearances</h2>
                    <p class="fs-5 mb-4">
                        Ensure your business operates legally and compliantly with all required external approvals from UAE government authorities. We handle the complex approval processes so you can focus on your business.
                    </p>
                    <div class="d-flex flex-wrap gap-3">
                        <span class="badge bg-emerald-100 text-emerald-700 fs-6 px-3 py-2">3-7 Days Processing</span>
                        <span class="badge bg-emerald-100 text-emerald-700 fs-6 px-3 py-2">All Authorities</span>
                        <span class="badge bg-emerald-100 text-emerald-700 fs-6 px-3 py-2">Expert Handling</span>
                    </div>
                </div>
                <div class="col-lg-4">
                    <img src="{{ asset('images/business-documents.jpg') }}" 
                         alt="External Approvals" 
                         class="img-fluid rounded-3 shadow">
                </div>
            </div>
        </div>
    </section>

    <!-- Approval Types -->
    <section class="py-5 bg-white">
        <div class="container">
            <div class="row mb-5">
                <div class="col-lg-8 mx-auto text-center">
                    <h2 class="display-6 fw-bold mb-3 animate-on-scroll">Approval Types We Handle</h2>
                    <p class="fs-5 text-muted animate-on-scroll">
                        Comprehensive external approval services for all business types and industries.
                    </p>
                </div>
            </div>
            <div class="row g-4">
                <div class="col-md-6 col-lg-4">
                    <div class="approval-card animate-on-scroll">
                        <div class="approval-icon">
                            <i class="fas fa-university"></i>
                        </div>
                        <h4>Ministry Approvals</h4>
                        <p>Approvals from various UAE ministries based on your business activity and requirements.</p>
                        <ul class="list-unstyled">
                            <li>✓ Ministry of Economy</li>
                            <li>✓ Ministry of Health</li>
                            <li>✓ Ministry of Education</li>
                            <li>✓ Ministry of Interior</li>
                        </ul>
                    </div>
                </div>
                <div class="col-md-6 col-lg-4">
                    <div class="approval-card animate-on-scroll">
                        <div class="approval-icon">
                            <i class="fas fa-city"></i>
                        </div>
                        <h4>Municipality Permits</h4>
                        <p>Local municipality permits and licenses for business operations in specific emirates.</p>
                        <ul class="list-unstyled">
                            <li>✓ Dubai Municipality</li>
                            <li>✓ Abu Dhabi Municipality</li>
                            <li>✓ Sharjah Municipality</li>
                            <li>✓ Other Emirates</li>
                        </ul>
                    </div>
                </div>
                <div class="col-md-6 col-lg-4">
                    <div class="approval-card animate-on-scroll">
                        <div class="approval-icon">
                            <i class="fas fa-shield-virus"></i>
                        </div>
                        <h4>Health Department</h4>
                        <p>Health authority approvals for businesses related to food, healthcare, and public safety.</p>
                        <ul class="list-unstyled">
                            <li>✓ Food Handling License</li>
                            <li>✓ Medical Practice License</li>
                            <li>✓ Health & Safety Permits</li>
                            <li>✓ Laboratory Approvals</li>
                        </ul>
                    </div>
                </div>
                <div class="col-md-6 col-lg-4">
                    <div class="approval-card animate-on-scroll">
                        <div class="approval-icon">
                            <i class="fas fa-fire-extinguisher"></i>
                        </div>
                        <h4>Fire Department</h4>
                        <p>Fire safety approvals and civil defense clearances for business premises.</p>
                        <ul class="list-unstyled">
                            <li>✓ Fire Safety Certificate</li>
                            <li>✓ Civil Defense NOC</li>
                            <li>✓ Building Safety Approval</li>
                            <li>✓ Emergency Exit Plans</li>
                        </ul>
                    </div>
                </div>
                <div class="col-md-6 col-lg-4">
                    <div class="approval-card animate-on-scroll">
                        <div class="approval-icon">
                            <i class="fas fa-industry"></i>
                        </div>
                        <h4>Industry Specific</h4>
                        <p>Specialized approvals for specific industries and professional services.</p>
                        <ul class="list-unstyled">
                            <li>✓ Financial Services</li>
                            <li>✓ Education Sector</li>
                            <li>✓ Tourism & Hospitality</li>
                            <li>✓ Construction</li>
                        </ul>
                    </div>
                </div>
                <div class="col-md-6 col-lg-4">
                    <div class="approval-card animate-on-scroll">
                        <div class="approval-icon">
                            <i class="fas fa-plane"></i>
                        </div>
                        <h4>Aviation & Maritime</h4>
                        <p>Specialized approvals for aviation, maritime, and transportation businesses.</p>
                        <ul class="list-unstyled">
                            <li>✓ Aviation Authority</li>
                            <li>✓ Maritime Authority</li>
                            <li>✓ Transportation Permits</li>
                            <li>✓ Logistics Approvals</li>
                        </ul>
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
                    <h2 class="display-6 fw-bold mb-3 animate-on-scroll">Our Approval Process</h2>
                    <p class="fs-5 text-muted animate-on-scroll">
                        Streamlined process to obtain all required external approvals efficiently.
                    </p>
                </div>
            </div>
            <div class="row g-4">
                <div class="col-md-6 col-lg-3">
                    <div class="text-center animate-on-scroll">
                        <div class="bg-emerald-600 text-white rounded-circle d-inline-flex align-items-center justify-content-center mb-3" style="width: 60px; height: 60px;">
                            <span class="fw-bold fs-4">1</span>
                        </div>
                        <h5>Requirements Analysis</h5>
                        <p>Identify all required approvals based on your business type and location.</p>
                    </div>
                </div>
                <div class="col-md-6 col-lg-3">
                    <div class="text-center animate-on-scroll">
                        <div class="bg-emerald-600 text-white rounded-circle d-inline-flex align-items-center justify-content-center mb-3" style="width: 60px; height: 60px;">
                            <span class="fw-bold fs-4">2</span>
                        </div>
                        <h5>Document Preparation</h5>
                        <p>Prepare and compile all necessary documents for each approval authority.</p>
                    </div>
                </div>
                <div class="col-md-6 col-lg-3">
                    <div class="text-center animate-on-scroll">
                        <div class="bg-emerald-600 text-white rounded-circle d-inline-flex align-items-center justify-content-center mb-3" style="width: 60px; height: 60px;">
                            <span class="fw-bold fs-4">3</span>
                        </div>
                        <h5>Application Submission</h5>
                        <p>Submit applications to all relevant authorities and track progress.</p>
                    </div>
                </div>
                <div class="col-md-6 col-lg-3">
                    <div class="text-center animate-on-scroll">
                        <div class="bg-emerald-600 text-white rounded-circle d-inline-flex align-items-center justify-content-center mb-3" style="width: 60px; height: 60px;">
                            <span class="fw-bold fs-4">4</span>
                        </div>
                        <h5>Approval Delivery</h5>
                        <p>Obtain all approvals and deliver complete documentation to you.</p>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- Benefits -->
    <section class="py-5 bg-white">
        <div class="container">
            <div class="row align-items-center">
                <div class="col-lg-6">
                    <div class="animate-on-scroll">
                        <h2 class="display-6 fw-bold mb-4">Why Choose Our External Approval Services?</h2>
                        <div class="row">
                            <div class="col-sm-6">
                                <div class="d-flex align-items-start mb-3">
                                    <div class="me-3">
                                        <i class="fas fa-rocket text-emerald-600 fs-4"></i>
                                    </div>
                                    <div>
                                        <h6>Fast Processing</h6>
                                        <p class="mb-0">Quick turnaround times with all authorities</p>
                                    </div>
                                </div>
                            </div>
                            <div class="col-sm-6">
                                <div class="d-flex align-items-start mb-3">
                                    <div class="me-3">
                                        <i class="fas fa-users text-emerald-600 fs-4"></i>
                                    </div>
                                    <div>
                                        <h6>Expert Knowledge</h6>
                                        <p class="mb-0">Deep understanding of all approval processes</p>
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
                                        <p class="mb-0">Ensure full regulatory compliance</p>
                                    </div>
                                </div>
                            </div>
                            <div class="col-sm-6">
                                <div class="d-flex align-items-start mb-3">
                                    <div class="me-3">
                                        <i class="fas fa-phone text-emerald-600 fs-4"></i>
                                    </div>
                                    <div>
                                        <h6>Direct Contacts</h6>
                                        <p class="mb-0">Established relationships with authorities</p>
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

    <!-- Industries -->
    <section class="py-5">
        <div class="container">
            <div class="row mb-5">
                <div class="col-lg-8 mx-auto text-center">
                    <h2 class="display-6 fw-bold mb-3 animate-on-scroll">Industries We Serve</h2>
                    <p class="fs-5 text-muted animate-on-scroll">
                        We handle external approvals for businesses across all major industries.
                    </p>
                </div>
            </div>
            <div class="row g-4">
                <div class="col-md-6 col-lg-3">
                    <div class="text-center animate-on-scroll">
                        <div class="bg-emerald-100 text-emerald-600 rounded-circle d-inline-flex align-items-center justify-content-center mb-3" style="width: 80px; height: 80px;">
                            <i class="fas fa-utensils fs-2"></i>
                        </div>
                        <h5>Food & Beverage</h5>
                        <p class="text-muted">Restaurants, cafes, food production, and catering services</p>
                    </div>
                </div>
                <div class="col-md-6 col-lg-3">
                    <div class="text-center animate-on-scroll">
                        <div class="bg-emerald-100 text-emerald-600 rounded-circle d-inline-flex align-items-center justify-content-center mb-3" style="width: 80px; height: 80px;">
                            <i class="fas fa-stethoscope fs-2"></i>
                        </div>
                        <h5>Healthcare</h5>
                        <p class="text-muted">Medical clinics, hospitals, pharmacies, and health services</p>
                    </div>
                </div>
                <div class="col-md-6 col-lg-3">
                    <div class="text-center animate-on-scroll">
                        <div class="bg-emerald-100 text-emerald-600 rounded-circle d-inline-flex align-items-center justify-content-center mb-3" style="width: 80px; height: 80px;">
                            <i class="fas fa-graduation-cap fs-2"></i>
                        </div>
                        <h5>Education</h5>
                        <p class="text-muted">Schools, training centers, universities, and educational services</p>
                    </div>
                </div>
                <div class="col-md-6 col-lg-3">
                    <div class="text-center animate-on-scroll">
                        <div class="bg-emerald-100 text-emerald-600 rounded-circle d-inline-flex align-items-center justify-content-center mb-3" style="width: 80px; height: 80px;">
                            <i class="fas fa-building fs-2"></i>
                        </div>
                        <h5>Construction</h5>
                        <p class="text-muted">Construction companies, contractors, and real estate development</p>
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
                        <h2 class="display-5 fw-bold mb-4">Need External Approvals?</h2>
                        <p class="fs-5 mb-4">
                            Get all your required external approvals quickly and efficiently. Our experts handle the entire process for you.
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