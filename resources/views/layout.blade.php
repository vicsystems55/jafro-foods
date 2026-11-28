<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta http-equiv="x-ua-compatible" content="ie=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="theme-color" content="#151515">
    {!! SEO::generate() !!}
    <link rel="icon" type="image/png" sizes="32x32" href="{{ asset('assets/images/favicon-32x32.png') }}">
    <link rel="stylesheet" href="{{ asset('assets/vendor/bootstrap/css/bootstrap.min.css') }}">
    <link rel="stylesheet" href="{{ asset('assets/fonts/flaticon/flaticon.css') }}">
    <link rel="stylesheet" href="{{ asset('assets/fonts/fontawesome/css/all.min.css') }}">
    <link rel="stylesheet" href="{{ asset('assets/css/default.css') }}">
    <link rel="stylesheet" href="{{ asset('assets/css/style.css') }}">
    <link rel="stylesheet" href="{{ asset('assets/css/jafro-modern.css') }}">
</head>
<body>
    <a class="skip-link" href="#main-content">Skip to content</a>
    <header class="site-header">
        <div class="trade-bar">
            <div class="container d-flex flex-wrap justify-content-between align-items-center gap-2">
                <span><i data-lucide="factory"></i> UK food manufacturer &amp; wholesale supplier</span>
                <div class="trade-bar__links">
                    <a href="mailto:support@jafrofoodsltd.co.uk"><i data-lucide="mail"></i> support@jafrofoodsltd.co.uk</a>
                    <a href="tel:+447838131031"><i data-lucide="phone"></i> +44 78 3813 1031</a>
                </div>
            </div>
        </div>
        <nav class="navbar navbar-expand-xl" aria-label="Primary navigation">
            <div class="container">
                <a class="navbar-brand" href="{{ url('/') }}" aria-label="Jafro Foods home">
                    <img src="{{ asset('assets/images/logo/logo-blac.png') }}" alt="Jafro Foods Limited">
                </a>
                <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#mainNav" aria-controls="mainNav" aria-expanded="false" aria-label="Toggle navigation">
                    <span></span><span></span><span></span>
                </button>
                <div class="collapse navbar-collapse" id="mainNav">
                    <ul class="navbar-nav ms-auto align-items-xl-center">
                        <li class="nav-item"><a class="nav-link {{ request()->is('/') ? 'active' : '' }}" href="{{ url('/') }}">Home</a></li>
                        <li class="nav-item"><a class="nav-link {{ request()->is('our-products') ? 'active' : '' }}" href="{{ url('/our-products') }}">Products</a></li>
                        <li class="nav-item"><a class="nav-link {{ request()->is('wholesale') ? 'active' : '' }}" href="{{ route('wholesale') }}">Wholesale</a></li>
                        <li class="nav-item"><a class="nav-link {{ request()->is('quality-and-product-information') ? 'active' : '' }}" href="{{ route('quality') }}">Quality</a></li>
                        <li class="nav-item"><a class="nav-link {{ request()->is('how-we-work') ? 'active' : '' }}" href="{{ route('how-we-work') }}">How we work</a></li>
                        <li class="nav-item"><a class="nav-link {{ request()->is('about-us') ? 'active' : '' }}" href="{{ url('/about-us') }}">About</a></li>
                        <li class="nav-item"><a class="nav-link {{ request()->is('contact-us') ? 'active' : '' }}" href="{{ url('/contact-us') }}">Contact</a></li>
                    </ul>
                    <a href="{{ url('/contact-us') }}" class="btn btn-jafro ms-xl-4">Trade enquiry <i data-lucide="arrow-up-right"></i></a>
                </div>
            </div>
        </nav>
    </header>
    <main id="main-content">@yield('content')</main>
    <footer class="site-footer">
        <div class="container">
            <div class="footer-cta">
                <div><span class="eyebrow eyebrow--light">Ready to stock Jafro?</span><h2>Let's build your next wholesale order.</h2></div>
                <a href="{{ url('/contact-us') }}" class="btn btn-jafro btn-jafro--light">Start an enquiry <i data-lucide="arrow-right"></i></a>
            </div>
            <div class="row gy-5 footer-grid">
                <div class="col-lg-4">
                    <img class="footer-logo" src="{{ asset('assets/images/logo/logo-blac.png') }}" alt="Jafro Foods Limited">
                    <p>Authentic African snacks manufactured in the UK for wholesale, retail distribution and selected export markets.</p>
                    <div class="company-number">Company no. 11132957</div>
                </div>
                <div class="col-6 col-lg-2"><h3>Explore</h3><a href="{{ route('products') }}">Products</a><a href="{{ route('wholesale') }}">Wholesale</a><a href="{{ route('quality') }}">Quality</a><a href="{{ route('how-we-work') }}">How we work</a><a href="{{ route('about') }}">About us</a></div>
                <div class="col-6 col-lg-2"><h3>Contact</h3><a href="tel:+447838131031">Call us</a><a href="mailto:support@jafrofoodsltd.co.uk">Email us</a><a href="https://wa.me/447838131031" target="_blank" rel="noopener">WhatsApp</a><a href="{{ url('/contact-us') }}">Trade enquiry</a></div>
                <div class="col-lg-4">
                    <h3>Operating locations</h3>
                    <div class="location-line"><i data-lucide="map-pin"></i><span><strong>Grays</strong><br>Unit 38C, Globe Industrial Estate, Rectory Road, Grays, RM17 6SU</span></div>
                    <div class="location-line"><i data-lucide="map-pin"></i><span><strong>Manchester</strong><br>Unit 4, Harcourt Industrial Estate, Walkden, M28 3GN</span></div>
                </div>
            </div>
            <div class="footer-bottom"><span>&copy; {{ date('Y') }} Jafro Foods Limited. All rights reserved.</span><span>Manufactured with care in the United Kingdom.</span></div>
        </div>
    </footer>
    <a class="whatsapp-fab" href="https://wa.me/447838131031?text=Hello%20Jafro%20Foods%2C%20I%20would%20like%20to%20make%20an%20enquiry." target="_blank" rel="noopener" aria-label="Chat with Jafro Foods on WhatsApp"><i data-lucide="message-circle"></i><span>Chat with us</span></a>
    <script src="{{ asset('assets/vendor/bootstrap/js/bootstrap.min.js') }}"></script>
    <script src="https://unpkg.com/lucide@0.468.0/dist/umd/lucide.min.js"></script>
    <script>if (window.lucide) window.lucide.createIcons({ strokeWidth: 1.8 });</script>
    @stack('scripts')
</body>
</html>
