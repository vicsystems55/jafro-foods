@extends('layout')
@section('content')
<section class="inner-hero inner-hero--wholesale"><div class="container"><span class="eyebrow eyebrow--light">Wholesale partnerships</span><h1>Made for shelves.<br>Built for trade.</h1><p>UK-made African snacks for retailers, wholesalers, distributors, foodservice buyers and selected export opportunities.</p></div></section>

<section class="section-space"><div class="container"><div class="row align-items-center g-5">
    <div class="col-lg-6"><span class="eyebrow">A practical supply partner</span><h2 class="section-heading">Tell us where you sell. We will help shape the conversation.</h2><p class="lead-copy">Every trade customer has a different route to market. Jafro begins with the essentials: product interest, expected volume, delivery location and timing.</p><p>From there, the team can confirm the relevant products, current availability and the information needed before an order is agreed.</p><div class="audience-tags"><span><i data-lucide="store"></i> Independent retail</span><span><i data-lucide="warehouse"></i> Wholesale</span><span><i data-lucide="truck"></i> Distribution</span><span><i data-lucide="utensils"></i> Foodservice</span><span><i data-lucide="globe-2"></i> Export enquiries</span></div></div>
    <div class="col-lg-6"><div class="editorial-image editorial-image--short"><img src="{{ asset('assets/images/editorial/jafro-wholesale.jpg') }}" alt="Wholesale food boxes being prepared in a warehouse"><span>Illustrative wholesale photography</span></div></div>
</div></div></section>

<section class="info-band"><div class="container"><div class="text-center section-intro--center"><span class="eyebrow">Start with four details</span><h2 class="section-heading">A faster route to the right answer.</h2></div><div class="row g-4 mt-4">
@foreach([['building-2','Your business','Company, channel and customer base'],['package-search','Your requirement','Products and approximate quantity'],['map-pin','Your destination','Delivery town, postcode or market'],['calendar-range','Your timing','Target order or delivery date']] as $item)
<div class="col-md-6 col-xl-3"><div class="number-card"><i data-lucide="{{ $item[0] }}"></i><h3>{{ $item[1] }}</h3><p>{{ $item[2] }}</p></div></div>
@endforeach
</div></div></section>

<section class="section-space"><div class="container"><div class="row g-5 align-items-center"><div class="col-lg-5"><span class="eyebrow">What happens next</span><h2 class="section-heading">From trade enquiry to confirmed supply.</h2><p class="lead-copy">Clear checkpoints keep both sides aligned before products move.</p><a class="btn btn-jafro" href="{{ route('contact') }}?enquiry=Wholesale">Discuss a wholesale requirement <i data-lucide="arrow-right"></i></a></div><div class="col-lg-7"><div class="vertical-process"><div><b>01</b><span><strong>Requirement</strong><small>Share your channel, products, volume and destination.</small></span></div><div><b>02</b><span><strong>Review</strong><small>Jafro checks the request and clarifies essential details.</small></span></div><div><b>03</b><span><strong>Commercial confirmation</strong><small>Availability, applicable pricing and order arrangements are confirmed directly.</small></span></div><div><b>04</b><span><strong>Planning &amp; dispatch</strong><small>The agreed requirement moves into preparation and delivery coordination.</small></span></div></div></div></div></div></section>

<section class="decision-strip"><div class="container"><i data-lucide="circle-check-big"></i><div><strong>Need specifications before deciding?</strong><span>Ask for the current approved product information relevant to your enquiry.</span></div><a href="{{ route('quality') }}">Explore product information <i data-lucide="arrow-up-right"></i></a></div></section>
<div class="photo-credit"><div class="container">Supporting photography: Lagos Food Bank Initiative via Pexels.</div></div>
@endsection
