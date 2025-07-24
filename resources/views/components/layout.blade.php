<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="utf-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1" />
    <meta name="theme-color" content="#059669" />
    <meta name="description" content="WADI ALAIN - Professional UAE business setup and document clearing services. Visa processing, Golden Visa, business licensing, and more." />
    <title>@yield('title')</title>
    
    <!-- Bootstrap JS -->
    <script src="assets\js\js\bootstrap.bundle.min.js"></script> 
    <!-- jQuery -->
    <script src="assets\js\jquery-3.6.0.min.js"></script>
    
    <!-- Bootstrap CSS -->
    <link href="assets\css\css\bootstrap.min.css" rel="stylesheet">
    <!-- Font Awesome -->
    <link rel="stylesheet" href="assets\css\all.min.css">
    <!-- Google Fonts -->
    <link href="assets\css\inter-font.css" rel="stylesheet">
    
    <link href="{{ asset('assets/css/style.css') }}" rel="stylesheet">
    <script src="{{ asset('assets/js/script.js') }}"></script>
</head>
<body>
  <!-- Navigation -->
    <nav class="navbar navbar-expand-lg navbar-light fixed-top">
        <div class="container">
            <a class="navbar-brand d-flex align-items-center gap-2" href="{{ route('index') }}">
                <img src="{{ asset('images/logo.png') }}" alt="Wadi Alain Logo" style="height: 3em;" >
            </a>

            <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav">
                <span class="navbar-toggler-icon"></span>
            </button>
            <div class="collapse navbar-collapse" id="navbarNav">
                <ul class="navbar-nav ms-auto">
                    <li class="nav-item">
                        <a class="nav-link {{request()->routeIs('index') ? 'active' : '' }}" href="{{route('index')}}">Home</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link {{request()->routeIs('about') ? 'active' : '' }}" href="{{route('about')}}">About</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link {{request()->routeIS('services') ? 'active' : '' }}" href="{{route('services')}}">Services</a>
                    </li>
                    <li class="nav-item ">
                        <a class="nav-link {{request()->routeIs('contact') ? 'active' : '' }}" href="{{route('contact')}}">Contact</a>
                    </li>
                    <li class="nav-item ">
                        <a href="{{route('contact')}}" class="btn btn-emerald ms-lg-3 mt-2 mt-lg-0">Get Quote</a>
                    </li>
                </ul>
                
            </div>
        </div>
    </nav>


@yield('content')

    <!-- Footer -->
    <footer class="footer">
        <div class="container">
            <div class="row">
                <div class="col-md-6">
                    <h3 class="footer-title">WADI ALAIN</h3>
                    <p class="mb-4">
                        Your trusted partner for UAE business setup and document clearing services. We make your business dreams a reality with expert guidance and seamless processes.
                    </p>
                    <div class="mb-2">
                        <small class="text">Documents Clearing Services L.L.C</small>
                    </div>
                    <div class="mb-2">
                        <small class="text">📧 Info@wadialaituae.com</small>
                    </div>
                    <div class="mb-2">
                        <small class="text">📱 0525540123</small>
                    </div>
                    <div class="mb-2">
                        <small class="text">📍 Business Bay Building, Abu Hail, Dubai</small>
                    </div>
                </div>
                <div class="col-md-3">
                    <h5 class="mb-3">Services</h5>
                    <ul class="list-unstyled">
                        <li><a href="{{route('business-setup')}}" class="footer-link">Business Setup</a></li>
                        <li><a href="{{route('visa-process')}}" class="footer-link">Visa Processing</a></li>
                        <li><a href="{{route('externel-approvals')}}" class="footer-link">External Approvals</a></li>
                        <li><a href="{{route('freezone-license')}}" class="footer-link">Freezone License</a></li>
                        <li><a href="{{route('bank-account')}}" class="footer-link">Bank Account</a></li>
                        <li><a href="{{route('vat-registration')}}" class="footer-link">VAT Registration</a></li>
                    </ul>
                </div>
                <div class="col-md-3">
                    <h5 class="mb-3">Quick Links</h5>
                    <ul class="list-unstyled">
                        <li><a href="{{route('index')}}" class="footer-link">Home</a></li>
                        <li><a href="{{route('about')}}" class="footer-link">About</a></li>
                        <li><a href="{{route('services')}}" class="footer-link">Services</a></li>
                        <li><a href="{{route('contact')}}" class="footer-link">Contact</a></li>
                    </ul>
                </div>
            </div>
            <hr class="my-4" style="border-color: #374151;">
            <div class="text-center">
                <p class="mb-0">&copy; 2024 WADI ALAIN Documents Clearing Services L.L.C. All rights reserved.</p>
            </div>
        </div>
    </footer>


  
</body>
</html>