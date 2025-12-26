@extends('components.layout')
@section('title')
    contact
@endsection
@section('content')

    <!-- Page Header -->
    <section class="page-header">
        <div class="container">
            <nav aria-label="breadcrumb">
                <ol class="breadcrumb">
                    <li class="breadcrumb-item"><a href="{{route('index')}}">Home</a></li>
                    <li class="breadcrumb-item active">Contact</li>
                </ol>
            </nav>
            <h1 class="display-4 fw-bold">Contact Us</h1>
            <p class="lead">Get in touch with our expert team for all your UAE business needs.</p>
        </div>
    </section>

    <!-- Contact Information -->
    <section class="py-5">
        <div class="container">
            <div class="row g-4 mb-5">
                <div class="col-md-6 col-lg-3">
                    <div class="contact-card animate-on-scroll text-center">
                        <div class="contact-icon mx-auto">
                            <i class="fas fa-phone"></i>
                        </div>
                        <h4>Phone</h4>
                        <p class="text-muted mb-3">Call us directly</p>
                        <a href="tel:0525540123" class="btn btn-emerald">0525540123</a>
                    </div>
                </div>
                <div class="col-md-6 col-lg-3">
                    <div class="contact-card animate-on-scroll text-center">
                        <div class="contact-icon mx-auto">
                            <i class="fas fa-envelope"></i>
                        </div>
                        <h4>Email</h4>
                        <p class="text-muted mb-3">Send us an email</p>
                        <a href="mailto:Info@wadialaituae.com" class="btn btn-emerald">Email Us</a>
                    </div>
                </div>
                <div class="col-md-6 col-lg-3">
                    <div class="contact-card animate-on-scroll text-center">
                        <div class="contact-icon mx-auto">
                            <i class="fab fa-whatsapp"></i>
                        </div>
                        <h4>WhatsApp</h4>
                        <p class="text-muted mb-3">Chat with us</p>
                        <a href="https://wa.me/503667476" class="btn btn-emerald">WhatsApp</a>
                    </div>
                </div>
                <div class="col-md-6 col-lg-3">
                    <div class="contact-card animate-on-scroll text-center">
                        <div class="contact-icon mx-auto">
                            <i class="fas fa-map-marker-alt"></i>
                        </div>
                        <h4>Location</h4>
                        <p class="text-muted mb-3">Visit our office</p>
                        <p class="small mb-0">Business Bay Building<br>Abu Hail, Dubai</p>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- Contact Form & Info -->
    <section class="py-5 bg-white">
        <div class="container">
            <div class="row">
                <div class="col-lg-8">
                    <div class="animate-on-scroll">
                        <h2 class="section-title">Get Free Consultation</h2>
                        <p class="fs-5 mb-4">Fill out the form below and we'll get back to you within 24 hours.</p>
                        
                        <form  action="{{ route('contact.submit') }}" method="POST">
                            @csrf
                            @if(session('success'))
                                <div class="alert alert-success">
                                    {{ session('success') }}
                                </div>
                            @endif

                            @if($errors->any())
                                <div class="alert alert-danger">
                                    <ul>
                                        @foreach($errors->all() as $error)
                                            <li>{{ $error }}</li>
                                        @endforeach
                                    </ul>
                                </div>
                            @endif
                            <div class="row">
                                <div class="col-md-6">
                                    <div class="mb-3">
                                        <label for="firstName" class="form-label">First Name *</label>
                                        <input type="text" class="form-control" id="firstName" name="first_name" required>
                                    </div>
                                </div>
                                <div class="col-md-6">
                                    <div class="mb-3">
                                        <label for="lastName" class="form-label">Last Name *</label>
                                        <input type="text" class="form-control" id="lastName" name="last_name" required>
                                    </div>
                                </div>
                            </div>
                            <div class="row">
                                <div class="col-md-6">
                                    <div class="mb-3">
                                        <label for="email" class="form-label">Email Address *</label>
                                        <input type="email" class="form-control" id="email" name="email" required>
                                    </div>
                                </div>
                                <div class="col-md-6">
                                    <div class="mb-3">
                                        <label for="phone" class="form-label">Phone Number *</label>
                                        <input type="tel" class="form-control" id="phone" name="phone" required>
                                    </div>
                                </div>
                            </div>
                            <div class="mb-3">
                                <label for="service" class="form-label">Service Interested In *</label>
                                <select class="form-control" id="service" name="service" required>
                                    <option value="">Select a service</option>
                                    <option value="business-setup">Business Setup</option>
                                    <option value="visa-process">Visa Process & Golden Visa</option>
                                    <option value="external-approvals">External Approvals</option>
                                    <option value="freezone-license">Freezone & Offshore License</option>
                                    <option value="bank-account">Bank Account Opening</option>
                                    <option value="vat-registration">VAT & Corporate Registration</option>
                                    <option value="other">Other</option>
                                </select>
                            </div>
                            <div class="mb-3">
                                <label for="message" class="form-label">Message</label>
                                <textarea class="form-control" id="message" name="message" rows="5" placeholder="Tell us about your business needs..."></textarea>
                            </div>
                            <button type="submit" class="btn btn-emerald btn-lg">
                                <i class="fas fa-paper-plane me-2" ></i>
                                Send Message
                            </button>
                        </form>
                    </div>
                </div>
                <div class="col-lg-4">
                    <div class="animate-on-scroll">
                        <div class="contact-card">
                            <h4 class="mb-4">Business Hours</h4>
                            <div class="d-flex justify-content-between align-items-center mb-3">
                                <span>Monday - Friday</span>
                                <span class="hours-badge">9:00 AM - 6:00 PM</span>
                            </div>
                            <div class="d-flex justify-content-between align-items-center mb-3">
                                <span>Saturday</span>
                                <span class="text-muted">By Appointment</span>
                            </div>
                            <div class="d-flex justify-content-between align-items-center mb-4">
                                <span>Sunday</span>
                                <span class="text-muted">Closed</span>
                            </div>
                            <hr>
                            <h5 class="mb-3">Quick Contact</h5>
                            <p class="mb-2">
                                <i class="fas fa-phone text-emerald-600 me-2"></i>
                                <a href="tel:0525540123" class="text-decoration-none">0525540123</a>
                            </p>
                            <p class="mb-2">
                                <i class="fas fa-envelope text-emerald-600 me-2"></i>
                                <a href="mailto:Info@wadialaituae.com" class="text-decoration-none">Info@wadialaituae.com</a>
                            </p>
                            <p class="mb-4">
                                <i class="fab fa-whatsapp text-emerald-600 me-2"></i>
                                <a href="https://wa.me/503667476" class="text-decoration-none">503667476</a>
                            </p>
                            <div class="d-grid">
                                <a href="https://wa.me/503667476" class="btn btn-emerald">
                                    <i class="fab fa-whatsapp me-2"></i>
                                    Chat Now
                                </a>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- Map Section -->
    <section class="py-5">
        <div class="container">
            <div class="animate-on-scroll">
                <h2 class="section-title text-center mb-4">Our Location</h2>
                <p class="text-center text-muted mb-5">Visit us at our office in Dubai for face-to-face consultation</p>
                <div class="map-container">
                    <iframe 
                        src="https://www.google.com/maps/embed?pb=!1m18!1m12!1m3!1d3608.0756087086396!2d55.30994431543622!3d25.262405883892677!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x3e5f432be4e0f2f1%3A0x1b9d6e8e7c2b4f1e!2sAbu%20Hail%20Dubai%20-%20United%20Arab%20Emirates!5e0!3m2!1sen!2s!4v1640000000000!5m2!1sen!2s" 
                        width="100%" 
                        height="400" 
                        style="border:0;" 
                        allowfullscreen="" 
                        loading="lazy">
                    </iframe>
                </div>
            </div>
        </div>
    </section>

    <!-- FAQ Section -->
    <section class="py-5 bg-white">
        <div class="container">
            <div class="row">
                <div class="col-lg-8 mx-auto">
                    <div class="animate-on-scroll text-center mb-5">
                        <h2 class="section-title">Frequently Asked Questions</h2>
                        <p class="fs-5 text-muted">Common questions about our services and process</p>
                    </div>
                    
                    <div class="accordion" id="faqAccordion">
                        <div class="accordion-item">
                            <h2 class="accordion-header" id="faq1">
                                <button class="accordion-button" type="button" data-bs-toggle="collapse" data-bs-target="#collapse1">
                                    How long does it take to set up a business in UAE?
                                </button>
                            </h2>
                            <div id="collapse1" class="accordion-collapse collapse show" data-bs-parent="#faqAccordion">
                                <div class="accordion-body">
                                    Business setup typically takes 7-15 days depending on the type of license and emirate. We handle all documentation and approvals to ensure the fastest possible processing time.
                                </div>
                            </div>
                        </div>
                        
                        <div class="accordion-item">
                            <h2 class="accordion-header" id="faq2">
                                <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#collapse2">
                                    What documents do I need for business setup?
                                </button>
                            </h2>
                            <div id="collapse2" class="accordion-collapse collapse" data-bs-parent="#faqAccordion">
                                <div class="accordion-body">
                                    Required documents include passport copies, visa copies, no-objection certificate (if employed), and business plan. We provide a complete checklist based on your specific business type.
                                </div>
                            </div>
                        </div>
                        
                        <div class="accordion-item">
                            <h2 class="accordion-header" id="faq3">
                                <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#collapse3">
                                    Do you assist with Golden Visa applications?
                                </button>
                            </h2>
                            <div id="collapse3" class="accordion-collapse collapse" data-bs-parent="#faqAccordion">
                                <div class="accordion-body">
                                    Yes, we provide comprehensive Golden Visa services including eligibility assessment, document preparation, and application submission for all categories of Golden Visa.
                                </div>
                            </div>
                        </div>
                        
                        <div class="accordion-item">
                            <h2 class="accordion-header" id="faq4">
                                <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#collapse4">
                                    What are your service fees?
                                </button>
                            </h2>
                            <div id="collapse4" class="accordion-collapse collapse" data-bs-parent="#faqAccordion">
                                <div class="accordion-body">
                                    Our fees vary based on the service and complexity. We provide transparent pricing with no hidden costs. Contact us for a detailed quote based on your specific requirements.
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

 
@endsection