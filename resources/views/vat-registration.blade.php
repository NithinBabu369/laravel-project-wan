@extends('components.layout')
@section('title')
    vat-registration
@endsection
@section('content')

    <!-- Page Header -->
    <section class="page-header">
        <div class="container">
            <nav aria-label="breadcrumb">
                <ol class="breadcrumb">
                    <li class="breadcrumb-item"><a href="{{route('index')}}">Home</a></li>
                    <li class="breadcrumb-item"><a href="{{route('services')}}">Services</a></li>
                    <li class="breadcrumb-item active">VAT & Corporate Registration</li>
                </ol>
            </nav>
            <h1 class="display-4 fw-bold">VAT & Corporate Registration</h1>
            <p class="lead">Complete VAT registration and corporate compliance services for UAE businesses.</p>
        </div>
    </section>

    <!-- Service Hero -->
    <section class="container mb-5">
        <div class="service-hero animate-on-scroll">
            <div class="row align-items-center">
                <div class="col-lg-8">
                    <div class="service-icon">
                        <i class="fas fa-users"></i>
                    </div>
                    <h2 class="display-5 fw-bold mb-3">Expert VAT & Corporate Registration Services</h2>
                    <p class="fs-5 mb-4">
                        Ensure full tax compliance for your UAE business with our comprehensive VAT registration and corporate tax services. Stay compliant with UAE regulations while maximizing your business efficiency.
                    </p>
                    <div class="d-flex flex-wrap gap-3">
                        <span class="badge bg-emerald-100 text-emerald-700 fs-6 px-3 py-2">3-5 Days Processing</span>
                        <span class="badge bg-emerald-100 text-emerald-700 fs-6 px-3 py-2">Full Compliance</span>
                        <span class="badge bg-emerald-100 text-emerald-700 fs-6 px-3 py-2">Expert Guidance</span>
                    </div>
                </div>
                <div class="col-lg-4">
                    <img src="{{ asset('images/business-documents.jpg')}}" 
                         alt="VAT Registration" 
                         class="img-fluid rounded-3 shadow">
                </div>
            </div>
        </div>
    </section>

    <!-- VAT Services -->
    <section class="py-5 bg-white">
        <div class="container">
            <div class="row mb-5">
                <div class="col-lg-8 mx-auto text-center">
                    <h2 class="display-6 fw-bold mb-3 animate-on-scroll">Our VAT & Tax Services</h2>
                    <p class="fs-5 text-muted animate-on-scroll">
                        Comprehensive tax compliance services to keep your business fully compliant with UAE regulations.
                    </p>
                </div>
            </div>
            <div class="row g-4">
                <div class="col-md-6 col-lg-4">
                    <div class="vat-card animate-on-scroll">
                        <div class="vat-icon">
                            <i class="fas fa-file-invoice"></i>
                        </div>
                        <h4>VAT Registration</h4>
                        <p>Complete VAT registration process with Federal Tax Authority (FTA) for businesses meeting the threshold.</p>
                        <ul class="list-unstyled">
                            <li>✓ FTA Registration</li>
                            <li>✓ TRN Certificate</li>
                            <li>✓ VAT Certificate</li>
                            <li>✓ System Setup</li>
                        </ul>
                    </div>
                </div>
                <div class="col-md-6 col-lg-4">
                    <div class="vat-card animate-on-scroll">
                        <div class="vat-icon">
                            <i class="fas fa-calculator"></i>
                        </div>
                        <h4>Corporate Tax Registration</h4>
                        <p>Register your business for UAE Corporate Tax introduced for financial years starting from June 1, 2023.</p>
                        <ul class="list-unstyled">
                            <li>✓ CT Registration</li>
                            <li>✓ Tax Residency</li>
                            <li>✓ Compliance Setup</li>
                            <li>✓ Filing System</li>
                        </ul>
                    </div>
                </div>
                <div class="col-md-6 col-lg-4">
                    <div class="vat-card animate-on-scroll">
                        <div class="vat-icon">
                            <i class="fas fa-chart-pie"></i>
                        </div>
                        <h4>VAT Return Filing</h4>
                        <p>Regular VAT return preparation and filing services to maintain compliance with FTA requirements.</p>
                        <ul class="list-unstyled">
                            <li>✓ Quarterly Returns</li>
                            <li>✓ Online Filing</li>
                            <li>✓ Payment Processing</li>
                            <li>✓ Record Maintenance</li>
                        </ul>
                    </div>
                </div>
                <div class="col-md-6 col-lg-4">
                    <div class="vat-card animate-on-scroll">
                        <div class="vat-icon">
                            <i class="fas fa-shield-alt"></i>
                        </div>
                        <h4>Tax Compliance</h4>
                        <p>Ongoing tax compliance services to ensure your business meets all regulatory requirements.</p>
                        <ul class="list-unstyled">
                            <li>✓ Policy Updates</li>
                            <li>✓ Compliance Monitoring</li>
                            <li>✓ Risk Assessment</li>
                            <li>✓ Advisory Services</li>
                        </ul>
                    </div>
                </div>
                <div class="col-md-6 col-lg-4">
                    <div class="vat-card animate-on-scroll">
                        <div class="vat-icon">
                            <i class="fas fa-book"></i>
                        </div>
                        <h4>Accounting & Bookkeeping</h4>
                        <p>Professional accounting services to maintain accurate financial records for tax purposes.</p>
                        <ul class="list-unstyled">
                            <li>✓ Financial Records</li>
                            <li>✓ Transaction Recording</li>
                            <li>✓ Monthly Reports</li>
                            <li>✓ Audit Preparation</li>
                        </ul>
                    </div>
                </div>
                <div class="col-md-6 col-lg-4">
                    <div class="vat-card animate-on-scroll">
                        <div class="vat-icon">
                            <i class="fas fa-question-circle"></i>
                        </div>
                        <h4>Tax Advisory</h4>
                        <p>Expert tax advisory services to optimize your tax position and ensure maximum benefits.</p>
                        <ul class="list-unstyled">
                            <li>✓ Tax Planning</li>
                            <li>✓ Optimization Strategies</li>
                            <li>✓ Regulatory Updates</li>
                            <li>✓ Expert Consultation</li>
                        </ul>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- VAT Registration Requirements -->
    <section class="py-5">
        <div class="container">
            <div class="row">
                <div class="col-lg-6">
                    <div class="animate-on-scroll">
                        <h2 class="display-6 fw-bold mb-4">VAT Registration Requirements</h2>
                        <div class="compliance-section">
                            <h5 class="mb-3">Mandatory Registration:</h5>
                            <ul class="list-unstyled">
                                <li><i class="fas fa-check text-emerald-600 me-2"></i> Annual turnover exceeds AED 375,000</li>
                                <li><i class="fas fa-check text-emerald-600 me-2"></i> Expected turnover will exceed threshold</li>
                                <li><i class="fas fa-check text-emerald-600 me-2"></i> Voluntary registration for businesses under threshold</li>
                                <li><i class="fas fa-check text-emerald-600 me-2"></i> Registration within 30 days of exceeding threshold</li>
                            </ul>
                            
                            <h5 class="mb-3 mt-4">Required Documents:</h5>
                            <ul class="list-unstyled">
                                <li><i class="fas fa-file text-emerald-600 me-2"></i> Trade License</li>
                                <li><i class="fas fa-file text-emerald-600 me-2"></i> Memorandum of Association</li>
                                <li><i class="fas fa-file text-emerald-600 me-2"></i> Bank account details</li>
                                <li><i class="fas fa-file text-emerald-600 me-2"></i> Financial statements</li>
                                <li><i class="fas fa-file text-emerald-600 me-2"></i> Passport copies of authorized signatories</li>
                            </ul>
                        </div>
                    </div>
                </div>
                <div class="col-lg-6">
                    <div class="animate-on-scroll">
                        <h2 class="display-6 fw-bold mb-4">Corporate Tax Overview</h2>
                        <div class="compliance-section">
                            <h5 class="mb-3">Key Information:</h5>
                            <ul class="list-unstyled">
                                <li><i class="fas fa-percent text-emerald-600 me-2"></i> 9% tax rate on taxable income above AED 375,000</li>
                                <li><i class="fas fa-calendar text-emerald-600 me-2"></i> Effective from June 1, 2023</li>
                                <li><i class="fas fa-building text-emerald-600 me-2"></i> Applies to all UAE businesses</li>
                                <li><i class="fas fa-globe text-emerald-600 me-2"></i> Freezone businesses included (with conditions)</li>
                            </ul>
                            
                            <h5 class="mb-3 mt-4">Exemptions:</h5>
                            <ul class="list-unstyled">
                                <li><i class="fas fa-times text-emerald-600 me-2"></i> Natural persons (individuals)</li>
                                <li><i class="fas fa-times text-emerald-600 me-2"></i> Government entities</li>
                                <li><i class="fas fa-times text-emerald-600 me-2"></i> Extractive businesses (oil & gas)</li>
                                <li><i class="fas fa-times text-emerald-600 me-2"></i> Non-profit organizations</li>
                            </ul>
                        </div>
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
                        <h2 class="display-6 fw-bold mb-4">Why Choose Our VAT Services?</h2>
                        <div class="row">
                            <div class="col-sm-6">
                                <div class="d-flex align-items-start mb-3">
                                    <div class="me-3">
                                        <i class="fas fa-user-graduate text-emerald-600 fs-4"></i>
                                    </div>
                                    <div>
                                        <h6>Expert Knowledge</h6>
                                        <p class="mb-0">Deep understanding of UAE tax regulations</p>
                                    </div>
                                </div>
                            </div>
                            <div class="col-sm-6">
                                <div class="d-flex align-items-start mb-3">
                                    <div class="me-3">
                                        <i class="fas fa-clock text-emerald-600 fs-4"></i>
                                    </div>
                                    <div>
                                        <h6>Timely Filing</h6>
                                        <p class="mb-0">Never miss a deadline with our services</p>
                                    </div>
                                </div>
                            </div>
                            <div class="col-sm-6">
                                <div class="d-flex align-items-start mb-3">
                                    <div class="me-3">
                                        <i class="fas fa-shield-alt text-emerald-600 fs-4"></i>
                                    </div>
                                    <div>
                                        <h6>Full Compliance</h6>
                                        <p class="mb-0">100% compliance with FTA requirements</p>
                                    </div>
                                </div>
                            </div>
                            <div class="col-sm-6">
                                <div class="d-flex align-items-start mb-3">
                                    <div class="me-3">
                                        <i class="fas fa-chart-line text-emerald-600 fs-4"></i>
                                    </div>
                                    <div>
                                        <h6>Cost Effective</h6>
                                        <p class="mb-0">Competitive pricing for all services</p>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="col-lg-6">
                    <div class="animate-on-scroll">
                        <img src="{{asset('images/professional-services.jpeg)}}"
                             alt="Professional Services" 
                             class="img-fluid rounded-3 shadow-lg">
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
                    <h2 class="display-6 fw-bold mb-3 animate-on-scroll">Our Registration Process</h2>
                    <p class="fs-5 text-muted animate-on-scroll">
                        Streamlined process to get your business registered for VAT and Corporate Tax.
                    </p>
                </div>
            </div>
            <div class="row g-4">
                <div class="col-md-6 col-lg-3">
                    <div class="text-center animate-on-scroll">
                        <div class="bg-emerald-600 text-white rounded-circle d-inline-flex align-items-center justify-content-center mb-3" style="width: 60px; height: 60px;">
                            <span class="fw-bold fs-4">1</span>
                        </div>
                        <h5>Assessment</h5>
                        <p>Evaluate your business to determine VAT and Corporate Tax obligations.</p>
                    </div>
                </div>
                <div class="col-md-6 col-lg-3">
                    <div class="text-center animate-on-scroll">
                        <div class="bg-emerald-600 text-white rounded-circle d-inline-flex align-items-center justify-content-center mb-3" style="width: 60px; height: 60px;">
                            <span class="fw-bold fs-4">2</span>
                        </div>
                        <h5>Documentation</h5>
                        <p>Prepare and organize all required documents for registration process.</p>
                    </div>
                </div>
                <div class="col-md-6 col-lg-3">
                    <div class="text-center animate-on-scroll">
                        <div class="bg-emerald-600 text-white rounded-circle d-inline-flex align-items-center justify-content-center mb-3" style="width: 60px; height: 60px;">
                            <span class="fw-bold fs-4">3</span>
                        </div>
                        <h5>Registration</h5>
                        <p>Submit applications to FTA and complete all registration procedures.</p>
                    </div>
                </div>
                <div class="col-md-6 col-lg-3">
                    <div class="text-center animate-on-scroll">
                        <div class="bg-emerald-600 text-white rounded-circle d-inline-flex align-items-center justify-content-center mb-3" style="width: 60px; height: 60px;">
                            <span class="fw-bold fs-4">4</span>
                        </div>
                        <h5>Ongoing Support</h5>
                        <p>Provide continuous compliance support and advisory services.</p>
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
                        <h2 class="display-5 fw-bold mb-4">Ready to Register for VAT & Corporate Tax?</h2>
                        <p class="fs-5 mb-4">
                            Ensure your business stays compliant with UAE tax regulations. Get expert assistance with VAT and Corporate Tax registration.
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