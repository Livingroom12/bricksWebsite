@extends('layouts.app')
@section('title', 'Our Bricks | Shree Hari Supplier')
@section('meta_description', 'Explore bricks available at Shree Hari Supplier and contact us for enquiries.')

@section('content')
    <div class="container bricks-page py-4 py-md-5">

        {{-- Header --}}
        <div class="text-center mb-4 mb-md-5 px-2">
            <h1 class="bricks-title fw-bold mb-2">Our Bricks</h1>
            <p class="bricks-subtitle text-muted mb-0 mx-auto">
                Diverse range of high-quality bricks for your construction needs.
            </p>
        </div>

        {{-- Bricks Grid --}}
        <div class="row g-3 g-md-4">
            @forelse ($bricks as [$name, $size, $strength, $use])
                @php
                    $waMessage = "Hello Shree Hari Supplier,\nI would like to see the details of " . $name . '.';
                @endphp

                {{-- 1 col mobile, 2 col tablet, 3 col desktop, 4 col very large screens --}}
                <div class="col-12 col-sm-6 col-lg-4 col-xxl-3">
                    <div class="brick-card brick-item h-100 p-3 p-md-4 d-flex flex-column">

                        <h4 class="brick-name fw-semibold mb-3">{{ $name }}</h4>

                        <div class="spec-row">
                            <span class="spec-label">Size</span>
                            <span class="spec-value">{{ $size }}</span>
                        </div>

                        <div class="spec-row">
                            <span class="spec-label">Strength</span>
                            <span class="spec-value">{{ $strength }}</span>
                        </div>

                        <p class="brick-use text-muted mt-3 mb-4">{{ $use }}</p>

                        <a href="https://wa.me/919537758630?text={{ urlencode($waMessage) }}" target="_blank"
                            rel="noopener"
                            class="btn btn-success mt-auto d-flex align-items-center justify-content-center gap-2">
                            <i class="bi bi-whatsapp"></i>
                            <span>Enquiry on WhatsApp</span>
                        </a>
                    </div>
                </div>
            @empty
                <div class="col-12">
                    <p class="text-center text-muted py-5 mb-0">No bricks available right now.</p>
                </div>
            @endforelse
        </div>

        {{-- Bottom CTA --}}
        <div class="bricks-cta text-center mt-4 mt-md-5">
            <p class="mb-3">Contact us for bulk orders or custom sizes.</p>
            <a href="tel:+919537758630"
                class="btn btn-primary px-4 d-inline-flex align-items-center justify-content-center gap-2">
                <i class="bi bi-telephone"></i>
                <span>Call Now</span>
            </a>
        </div>

    </div>
@endsection
