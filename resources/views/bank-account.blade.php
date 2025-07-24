
@extends('components.layout')
@section('title')
    bank-account
@endsection
@section('content')
    <!-- Page Header -->
    <section class="page-header">
        <div class="container">
            <nav aria-label="breadcrumb">
                <ol class="breadcrumb">
                    <li class="breadcrumb-item"><a href="{{route('index')}}">Home</a></li>
                    <li class="breadcrumb-item"><a href="{{route('services')}}">Services</a></li>
                    <li class="breadcrumb-item active">Bank Account Opening</li>
                </ol>
            </nav>
            <h1 class="display-4 fw-bold">Bank Account Opening</h1>
            <p class="lead">Streamlined bank account opening process with major UAE banks for businesses.</p>
        </div>
    </section>

    <!-- Service Hero -->
    <section class="container mb-5">
        <div class="service-hero animate-on-scroll">
            <div class="row align-items-center">
                <div class="col-lg-8">
                    <div class="service-icon">
                        <i class="fas fa-credit-card"></i>
                    </div>
                    <h2 class="display-5 fw-bold mb-3">Professional Bank Account Opening Services</h2>
                    <p class="fs-5 mb-4">
                        Open your business bank account with ease. We have established relationships with major UAE banks and handle the entire process, from documentation to account activation, ensuring a smooth and hassle-free experience.
                    </p>
                    <div class="d-flex flex-wrap gap-3">
                        <span class="badge bg-emerald-100 text-emerald-700 fs-6 px-3 py-2">5-15 Days Processing</span>
                        <span class="badge bg-emerald-100 text-emerald-700 fs-6 px-3 py-2">Major Banks</span>
                        <span class="badge bg-emerald-100 text-emerald-700 fs-6 px-3 py-2">Complete Support</span>
                    </div>
                </div>
                <div class="col-lg-4">
                    <img src="{{asset('images/bank-account-opening.jpg')}}" 
                         alt="Bank Account Opening" 
                         class="img-fluid rounded-3 shadow">
                </div>
            </div>
        </div>
    </section>

    <!-- Partner Banks -->
    <section class="py-5 bg-white">
        <div class="container">
            <div class="row mb-5">
                <div class="col-lg-8 mx-auto text-center">
                    <h2 class="display-6 fw-bold mb-3 animate-on-scroll">Partner Banks</h2>
                    <p class="fs-5 text-muted animate-on-scroll">
                        We work with leading UAE banks to provide you with the best banking solutions for your business.
                    </p>
                </div>
            </div>
            <div class="row g-4">
                <div class="col-md-6 col-lg-4">
                    <div class="bank-card animate-on-scroll">
                        <div class="bank-logo">
                            <i class="fas fa-university"></i>
                        </div>
                        <h4>Emirates NBD</h4>
                        <p>UAE's largest banking group offering comprehensive business banking solutions.</p>
                        <ul class="list-unstyled">
                            <li>✓ Corporate Banking</li>
                            <li>✓ Online Banking</li>
                            <li>✓ Multi-Currency Accounts</li>
                            <li>✓ Trade Finance</li>
                        </ul>
                    </div>
                </div>
                <div class="col-md-6 col-lg-4">
                    <div class="bank-card animate-on-scroll">
                        <div class="bank-logo">
                            <i class="fas fa-landmark"></i>
                        </div>
                        <h4>ADCB</h4>
                        <p>Abu Dhabi Commercial Bank - Leading bank with strong business banking services.</p>
                        <ul class="list-unstyled">
                            <li>✓ Business Current Account</li>
                            <li>✓ Digital Banking</li>
                            <li>✓ International Transfers</li>
                            <li>✓ Cash Management</li>
                        </ul>
                    </div>
                </div>
                <div class="col-md-6 col-lg-4">
                    <div class="bank-card animate-on-scroll">
                        <div class="bank-logo">
                            <i class="fas fa-piggy-bank"></i>
                        </div>
                        <h4>FAB</h4>
                        <p>First Abu Dhabi Bank - Largest bank in the UAE with global presence.</p>
                        <ul class="list-unstyled">
                            <li>✓ Corporate Accounts</li>
                            <li>✓ Investment Solutions</li>
                            <li>✓ Treasury Services</li>
                            <li>✓ Global Network</li>
                        </ul>
                    </div>
                </div>
                <div class="col-md-6 col-lg-4">
                    <div class="bank-card animate-on-scroll">
                        <div class="bank-logo">
                            <i class="fas fa-coins"></i>
                        </div>
                        <h4>ENBD</h4>
                        <p>Emirates Islamic Bank - Sharia-compliant banking solutions for businesses.</p>
                        <ul class="list-unstyled">
                            <li>✓ Islamic Banking</li>
                            <li>✓ Sharia Compliant</li>
                            <li>✓ Business Finance</li>
                            <li>✓ Ethical Banking</li>
                        </ul>
                    </div>
                </div>
                <div class="col-md-6 col-lg-4">
                    <div class="bank-card animate-on-scroll">
                        <div class="bank-logo">
                            <i class="fas fa-chart-line"></i>
                        </div>
                        <h4>HSBC UAE</h4>
                        <p>International bank offering global banking services for UAE businesses.</p>
                        <ul class="list-unstyled">
                            <li>✓ International Banking</li>
                            <li>✓ Global Connectivity</li>
                            <li>✓ Foreign Exchange</li>
                            <li>✓ Premium Services</li>
                        </ul>
                    </div>
                </div>
                <div class="col-md-6 col-lg-4">
                    <div class="bank-card animate-on-scroll">
                        <div class="bank-logo">
                            <i class="fas fa-handshake"></i>
                        </div>
                        <h4>RAK Bank</h4>
                        <p>Ras Al Khaimah National Bank - Innovative banking solutions for SMEs.</p>
                        <ul class="list-unstyled">
                            <li>✓ SME Banking</li>
                            <li>✓ Quick Processing</li>
                            <li>✓ Flexible Solutions</li>
                            <li>✓ Personal Service</li>
                        </ul>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- Account Types -->
    <section class="py-5">
        <div class="container">
            <div class="row mb-5">
                <div class="col-lg-8 mx-auto text-center">
                    <h2 class="display-6 fw-bold mb-3 animate-on-scroll">Account Types</h2>
                    <p class="fs-5 text-muted animate-on-scroll">
                        Choose the right type of bank account for your business needs.
                    </p>
                </div>
            </div>
            <div class="row g-4">
                <div class="col-md-6">
                    <div class="requirements-section animate-on-scroll">
                        <h5 class="mb-3">
                            <i class="fas fa-building text-emerald-600 me-2"></i>
                            Corporate Current Account
                        </h5>
                        <p>Standard business account for daily operations and transactions.</p>
                        <ul class="list-unstyled">
                            <li><i class="fas fa-check text-emerald-600 me-2"></i> Daily business transactions</li>
                            <li><i class="fas fa-check text-emerald-600 me-2"></i> Online banking access</li>
                            <li><i class="fas fa-check text-emerald-600 me-2"></i> Debit cards</li>
                            <li><i class="fas fa-check text-emerald-600 me-2"></i> Checkbook facility</li>
                            <li><i class="fas fa-check text-emerald-600 me-2"></i> Monthly statements</li>
                        </ul>
                    </div>
                </div>
                <div class="col-md-6">
                    <div class="requirements-section animate-on-scroll">
                        <h5 class="mb-3">
                            <i class="fas fa-piggy-bank text-emerald-600 me-2"></i>
                            Business Savings Account
                        </h5>
                        <p>Earn interest on your business funds while maintaining liquidity.</p>
                        <ul class="list-unstyled">
                            <li><i class="fas fa-check text-emerald-600 me-2"></i> Competitive interest rates</li>
                            <li><i class="fas fa-check text-emerald-600 me-2"></i> Minimum balance requirement</li>
                            <li><i class="fas fa-check text-emerald-600 me-2"></i> Limited transactions</li>
                            <li><i class="fas fa-check text-emerald-600 me-2"></i> Online access</li>
                            <li><i class="fas fa-check text-emerald-600 me-2"></i> Quarterly statements</li>
                        </ul>
                    </div>
                </div>
                <div class="col-md-6">
                    <div class="requirements-section animate-on-scroll">
                        <h5 class="mb-3">
                            <i class="fas fa-globe text-emerald-600 me-2"></i>
                            Multi-Currency Account
                        </h5>
                        <p>Handle international transactions with multiple currency support.</p>
                        <ul class="list-unstyled">
                            <li><i class="fas fa-check text-emerald-600 me-2"></i> Multiple currencies</li>
                            <li><i class="fas fa-check text-emerald-600 me-2"></i> Foreign exchange</li>
                            <li><i class="fas fa-check text-emerald-600 me-2"></i> International transfers</li>
                            <li><i class="fas fa-check text-emerald-600 me-2"></i> Currency conversion</li>
                            <li><i class="fas fa-check text-emerald-600 me-2"></i> Trade finance</li>
                        </ul>
                    </div>
                </div>
                <div class="col-md-6">
                    <div class="requirements-section animate-on-scroll">
                        <h5 class="mb-3">
                            <i class="fas fa-shield-alt text-emerald-600 me-2"></i>
                            Escrow Account
                        </h5>
                        <p>Secure account for holding funds during transactions or projects.</p>
                        <ul class="list-unstyled">
                            <li><i class="fas fa-check text-emerald-600 me-2"></i> Secure fund holding</li>
                            <li><i class="fas fa-check text-emerald-600 me-2"></i> Third-party management</li>
                            <li><i class="fas fa-check text-emerald-600 me-2"></i> Project-based</li>
                            <li><i class="fas fa-check text-emerald-600 me-2"></i> Controlled access</li>
                            <li><i class="fas fa-check text-emerald-600 me-2"></i> Legal compliance</li>
                        </ul>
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
                        <h2 class="display-6 fw-bold mb-4">Required Documents</h2>
                        <div class="requirements-section">
                            <h5 class="mb-3">For Account Opening:</h5>
                            <ul class="list-unstyled">
                                <li><i class="fas fa-check text-emerald-600 me-2"></i> Trade License copy</li>
                                <li><i class="fas fa-check text-emerald-600 me-2"></i> Memorandum of Association</li>
                                <li><i class="fas fa-check text-emerald-600 me-2"></i> Certificate of Incorporation</li>
                                <li><i class="fas fa-check text-emerald-600 me-2"></i> Board Resolution</li>
                                <li><i class="fas fa-check text-emerald-600 me-2"></i> Passport copies of signatory</li>
                                <li><i class="fas fa-check text-emerald-600 me-2"></i> UAE residence visa</li>
                                <li><i class="fas fa-check text-emerald-600 me-2"></i> Emirates ID</li>
                                <li><i class="fas fa-check text-emerald-600 me-2"></i> Salary certificate (if applicable)</li>
                                <li><i class="fas fa-check text-emerald-600 me-2"></i> Initial deposit</li>
                            </ul>
                        </div>
                    </div>
                </div>
                <div class="col-lg-6">
                    <div class="animate-on-scroll">
                        <h2 class="display-6 fw-bold mb-4">Additional Services</h2>
                        <div class="requirements-section">
                            <h5 class="mb-3">We Also Provide:</h5>
                            <ul class="list-unstyled">
                                <li><i class="fas fa-check text-emerald-600 me-2"></i> Online banking setup</li>
                                <li><i class="fas fa-check text-emerald-600 me-2"></i> Debit/Credit card issuance</li>
                                <li><i class="fas fa-check text-emerald-600 me-2"></i> Checkbook ordering</li>
                                <li><i class="fas fa-check text-emerald-600 me-2"></i> Standing instructions</li>
                                <li><i class="fas fa-check text-emerald-600 me-2"></i> Mobile banking activation</li>
                                <li><i class="fas fa-check text-emerald-600 me-2"></i> International transfer setup</li>
                                <li><i class="fas fa-check text-emerald-600 me-2"></i> Overdraft facility</li>
                                <li><i class="fas fa-check text-emerald-600 me-2"></i> Letter of credit services</li>
                                <li><i class="fas fa-check text-emerald-600 me-2"></i> Bank guarantee facility</li>
                            </ul>
                        </div>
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
                        Simple and efficient bank account opening process with our expert guidance.
                    </p>
                </div>
            </div>
            <div class="row g-4">
                <div class="col-md-6 col-lg-3">
                    <div class="text-center animate-on-scroll">
                        <div class="bg-emerald-600 text-white rounded-circle d-inline-flex align-items-center justify-content-center mb-3" style="width: 60px; height: 60px;">
                            <span class="fw-bold fs-4">1</span>
                        </div>
                        <h5>Bank Selection</h5>
                        <p>Choose the best bank based on your business needs and requirements.</p>
                    </div>
                </div>
                <div class="col-md-6 col-lg-3">
                    <div class="text-center animate-on-scroll">
                        <div class="bg-emerald-600 text-white rounded-circle d-inline-flex align-items-center justify-content-center mb-3" style="width: 60px; height: 60px;">
                            <span class="fw-bold fs-4">2</span>
                        </div>
                        <h5>Documentation</h5>
                        <p>Prepare and verify all required documents for the account opening process.</p>
                    </div>
                </div>
                <div class="col-md-6 col-lg-3">
                    <div class="text-center animate-on-scroll">
                        <div class="bg-emerald-600 text-white rounded-circle d-inline-flex align-items-center justify-content-center mb-3" style="width: 60px; height: 60px;">
                            <span class="fw-bold fs-4">3</span>
                        </div>
                        <h5>Application</h5>
                        <p>Submit application to the bank and coordinate with bank officials.</p>
                    </div>
                </div>
                <div class="col-md-6 col-lg-3">
                    <div class="text-center animate-on-scroll">
                        <div class="bg-emerald-600 text-white rounded-circle d-inline-flex align-items-center justify-content-center mb-3" style="width: 60px; height: 60px;">
                            <span class="fw-bold fs-4">4</span>
                        </div>
                        <h5>Activation</h5>
                        <p>Complete account activation and setup all required banking services.</p>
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
                        <h2 class="display-5 fw-bold mb-4">Ready to Open Your Business Bank Account?</h2>
                        <p class="fs-5 mb-4">
                            Let our experts help you choose the right bank and handle the entire account opening process for you.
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