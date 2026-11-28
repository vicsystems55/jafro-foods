@extends('layout')
@section('content')
<section class="hero-modern">
    <div class="hero-orbit hero-orbit--one"></div><div class="hero-orbit hero-orbit--two"></div>
    <div class="container position-relative"><div class="row align-items-center g-5">
        <div class="col-lg-7"><div class="hero-copy">
            <span class="eyebrow"><i data-lucide="badge-check"></i> Authentic African snacks, made in the UK</span>
            <h1>Made with heritage.<br><span>Built for modern trade.</span></h1>
            <p>Jafro Foods manufactures distinctive chin-chin products for wholesalers, retailers, distributors and selected export markets.</p>
            <div class="hero-actions"><a href="{{ url('/contact-us') }}" class="btn btn-jafro btn-jafro--large">Open a trade conversation <i data-lucide="arrow-right"></i></a><a href="{{ url('/our-products') }}" class="text-link">Explore the range <i data-lucide="chevron-right"></i></a></div>
            <div class="hero-proof">
                <div><i data-lucide="factory"></i><span><strong>UK manufactured</strong><small>Purpose-built production</small></span></div>
                <div><i data-lucide="warehouse"></i><span><strong>Two-site operation</strong><small>Grays + Manchester</small></span></div>
                <div><i data-lucide="package-check"></i><span><strong>Trade ready</strong><small>Wholesale and distribution</small></span></div>
            </div>
        </div></div>
        <div class="col-lg-5"><div class="hero-product-stage"><span class="stage-label"><i data-lucide="sparkles"></i> Coconut</span><img src="{{ asset('assets/images/hero/hero-2.png') }}" alt="Jafro Foods coconut chin-chin tub" class="hero-product"><div class="batch-card"><i data-lucide="scan-line"></i><span><strong>From batch to buyer</strong><small>Quality, traceability and reliable supply</small></span></div></div></div>
    </div></div>
</section>
<section class="trust-strip"><div class="container"><div class="trust-strip__grid"><div><span>01</span><p>Manufacturing</p></div><i data-lucide="arrow-right"></i><div><span>02</span><p>Quality checks</p></div><i data-lucide="arrow-right"></i><div><span>03</span><p>Trade packing</p></div><i data-lucide="arrow-right"></i><div><span>04</span><p>Distribution</p></div></div></div></section>

<section class="section-space brand-story"><div class="container"><div class="row align-items-center g-5">
    <div class="col-lg-6"><div class="story-image-wrap"><img src="{{ asset('assets/images/about/image-66.png') }}" alt="Food production professional preparing dough" class="story-image"><div class="story-stamp"><i data-lucide="wheat"></i><strong>Authentic</strong><span>flavour at scale</span></div></div></div>
    <div class="col-lg-6"><span class="eyebrow">The business behind every bite</span><h2 class="section-heading">An African snack brand with a manufacturing backbone.</h2><p class="lead-copy">Jafro combines familiar flavours with structured UK production, commercial packaging and wholesale supply.</p>
        <div class="capability-list"><div><i data-lucide="cooking-pot"></i><span><strong>Purposeful production</strong><small>Recipes and product variants managed for consistent output.</small></span></div><div><i data-lucide="boxes"></i><span><strong>Commercial supply</strong><small>Built around trade orders, case quantities and repeat demand.</small></span></div><div><i data-lucide="route"></i><span><strong>Connected operations</strong><small>Materials, batches and deliveries moving across two sites.</small></span></div></div>
        <a href="{{ url('/about-us') }}" class="text-link text-link--dark">Discover the Jafro story <i data-lucide="arrow-up-right"></i></a>
    </div>
</div></div></section>

<section class="section-space product-section"><div class="container">
    <div class="section-intro d-flex flex-column flex-lg-row justify-content-between align-items-lg-end gap-4"><div><span class="eyebrow">The Jafro range</span><h2 class="section-heading">A flavour for every shelf.</h2></div><p>Core and demand-led variants designed for wholesale, retail distribution and market-specific opportunities.</p></div>
    <div class="row g-4 product-grid">
        <div class="col-md-6 col-xl-4"><article class="product-card product-card--blue"><div class="product-card__top"><span>Core range</span><i data-lucide="wheat"></i></div><img src="{{ asset('assets/images/menu/menu-5.png') }}" alt="Jafro Foods original chin-chin"><div class="product-card__copy"><h3>Original Chin-Chin</h3><p>The familiar golden crunch at the heart of the range.</p></div></article></div>
        <div class="col-md-6 col-xl-4"><article class="product-card product-card--orange"><div class="product-card__top"><span>Distinctive flavour</span><i data-lucide="palmtree"></i></div><img src="{{ asset('assets/images/menu/menu-6.png') }}" alt="Jafro Foods coconut chin-chin"><div class="product-card__copy"><h3>Coconut Chin-Chin</h3><p>A tropical variation with a rich, memorable profile.</p></div></article></div>
        <div class="col-md-6 col-xl-4"><article class="product-card product-card--earth"><div class="product-card__top"><span>Demand-led variant</span><i data-lucide="nut"></i></div><div class="product-placeholder"><i data-lucide="package-open"></i><span>Peanut Chin-Chin</span></div><div class="product-card__copy"><h3>Peanut Chin-Chin</h3><p>A nutty product route available in response to market demand.</p></div></article></div>
    </div><div class="text-center mt-5"><a href="{{ url('/our-products') }}" class="btn btn-outline-jafro">View product range <i data-lucide="arrow-right"></i></a></div>
</div></section>

<section id="wholesale" class="section-space trade-section"><div class="container"><div class="row align-items-center g-5">
    <div class="col-lg-5"><span class="eyebrow eyebrow--light">Built for trade</span><h2 class="section-heading section-heading--light">One supply partner. Multiple routes to market.</h2><p>Whether you are a retailer, wholesaler, distributor or export buyer, Jafro can begin the conversation around products, pack formats, volumes and delivery requirements.</p><a href="{{ url('/contact-us') }}" class="btn btn-jafro btn-jafro--light">Discuss your requirements <i data-lucide="arrow-right"></i></a></div>
    <div class="col-lg-7"><div class="trade-map"><div class="trade-map__hub"><img src="{{ asset('assets/images/logo/logo-blac.png') }}" alt=""><span>Jafro supply</span></div><div class="trade-node trade-node--one"><i data-lucide="shopping-basket"></i><span>Retailers</span></div><div class="trade-node trade-node--two"><i data-lucide="warehouse"></i><span>Wholesalers</span></div><div class="trade-node trade-node--three"><i data-lucide="network"></i><span>Distributors</span></div><div class="trade-node trade-node--four"><i data-lucide="ship"></i><span>Export buyers</span></div><svg viewBox="0 0 600 390" aria-hidden="true"><path d="M300 195 L110 85 M300 195 L490 85 M300 195 L110 305 M300 195 L490 305"/></svg></div></div>
</div></div></section>

<section id="quality" class="section-space quality-section"><div class="container"><div class="text-center section-intro section-intro--center"><span class="eyebrow">Quality that travels with every batch</span><h2 class="section-heading">Trust is built before dispatch.</h2><p>Strong food manufacturing depends on accurate recipes, traceable inputs, clear labels and documented release checks.</p></div>
    <div class="quality-flow"><div class="quality-step"><i data-lucide="notebook-tabs"></i><span><strong>Recipe</strong><small>Correct product version</small></span></div><i data-lucide="chevron-right"></i><div class="quality-step"><i data-lucide="package-search"></i><span><strong>Inputs</strong><small>Supplier and lot details</small></span></div><i data-lucide="chevron-right"></i><div class="quality-step"><i data-lucide="scan-barcode"></i><span><strong>Batch</strong><small>Production record</small></span></div><i data-lucide="chevron-right"></i><div class="quality-step"><i data-lucide="tags"></i><span><strong>Label</strong><small>Dates and allergens</small></span></div><i data-lucide="chevron-right"></i><div class="quality-step quality-step--green"><i data-lucide="badge-check"></i><span><strong>Release</strong><small>Ready for dispatch</small></span></div></div>
    <div class="quality-note"><i data-lucide="shield-check"></i><p><strong>Business confidence:</strong> better records support consistent supply, customer assurance and recall readiness.</p></div>
</div></section>

<section class="section-space locations-section"><div class="container"><div class="row align-items-center g-5">
    <div class="col-lg-5"><span class="eyebrow">Connected footprint</span><h2 class="section-heading">Two locations. One operating network.</h2><p class="lead-copy">Jafro's Grays and Manchester operations support the movement of materials, production information, finished stock and customer deliveries.</p><div class="location-pills"><span><i data-lucide="map-pin"></i> Grays</span><i data-lucide="arrow-left-right"></i><span><i data-lucide="map-pin"></i> Manchester</span></div></div>
    <div class="col-lg-7"><div class="operations-board"><div class="operation-card"><i data-lucide="package-plus"></i><span><strong>Source</strong><small>Ingredients, packaging and labels</small></span></div><div class="operation-card"><i data-lucide="factory"></i><span><strong>Make</strong><small>Plan, produce and pack</small></span></div><div class="operation-card"><i data-lucide="clipboard-check"></i><span><strong>Check</strong><small>Quality and release controls</small></span></div><div class="operation-card"><i data-lucide="truck"></i><span><strong>Move</strong><small>Dispatch and customer delivery</small></span></div></div></div>
</div></div></section>

<section class="final-cta"><div class="container"><div class="final-cta__inner"><div><span class="eyebrow eyebrow--light">Wholesale starts with a conversation</span><h2>Tell us what your shelves need.</h2><p>Share your location, customer type, expected volumes and products of interest.</p></div><div class="final-cta__actions"><a href="{{ url('/contact-us') }}" class="btn btn-jafro btn-jafro--light">Make a trade enquiry <i data-lucide="send"></i></a><a href="tel:+447838131031" class="final-cta__phone"><i data-lucide="phone"></i> +44 78 3813 1031</a></div></div></div></section>
@endsection
