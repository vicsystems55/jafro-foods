@extends('layout')
@section('content')
<section class="inner-hero inner-hero--products"><div class="container"><span class="eyebrow eyebrow--light">The Jafro range</span><h1>Authentic flavour.<br>Trade-ready formats.</h1><p>Explore the current product family and start a conversation about availability, volume and distribution.</p></div></section>
<section class="section-space"><div class="container">
    <div class="section-intro section-intro--center text-center"><span class="eyebrow">Current products</span><h2 class="section-heading">Built around one unmistakable crunch.</h2><p>Product details shown here are intentionally concise. Ingredients, allergens, nutrition, case configuration and shelf-life information should be confirmed from the approved product specification.</p></div>
    <div class="row g-4 mt-4">
        @forelse($products as $product)
        <div class="col-md-6 col-xl-4"><article class="catalog-card">
            <div class="catalog-card__visual">
                <span class="catalog-badge">{{ $product->range_type }}</span>
                @if($product->image)<img src="{{ asset($product->image) }}" alt="{{ $product->name }}">@else<div class="catalog-placeholder"><i data-lucide="package-open"></i><span>Product image coming soon</span></div>@endif
            </div>
            <div class="catalog-card__body"><span class="catalog-flavour">{{ $product->flavour }} flavour</span><h2>{{ $product->name }}</h2><p>{{ $product->description }}</p><div class="catalog-note"><i data-lucide="info"></i>{{ $product->trade_note }}</div><a href="{{ url('/contact-us') }}?product={{ urlencode($product->name) }}" class="text-link text-link--dark">Enquire about this product <i data-lucide="arrow-up-right"></i></a></div>
        </article></div>
        @empty
        <div class="col-12"><div class="empty-state"><i data-lucide="package-search"></i><h2>Product catalogue is being prepared.</h2><p>Please contact the Jafro team for the current range.</p></div></div>
        @endforelse
    </div>
</div></section>
<section class="spec-section"><div class="container"><div class="row align-items-center g-5"><div class="col-lg-6"><span class="eyebrow">Information that supports trade</span><h2 class="section-heading">The right details, before an order is confirmed.</h2><p class="lead-copy">Approved trade documentation can cover pack size, case quantity, ingredients, allergens, nutrition, storage, shelf life and market suitability.</p><a href="{{ url('/contact-us') }}" class="btn btn-jafro">Request product information <i data-lucide="file-down"></i></a></div><div class="col-lg-6"><div class="spec-grid"><div><i data-lucide="package"></i><span>Pack &amp; case</span></div><div><i data-lucide="wheat-off"></i><span>Allergens</span></div><div><i data-lucide="calendar-clock"></i><span>Shelf life</span></div><div><i data-lucide="barcode"></i><span>Product codes</span></div><div><i data-lucide="clipboard-list"></i><span>Nutrition</span></div><div><i data-lucide="globe-2"></i><span>Market route</span></div></div></div></div></div></section>
<section class="source-note"><div class="container"><i data-lucide="shield-check"></i><p>Final product claims and specifications are controlled documents. Always use the latest approved version supplied by Jafro Foods.</p></div></section>
@endsection
