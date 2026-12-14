@extends('layouts.app')
@section('title', 'Contact Us | Shree Hari Supplier')
@section('meta_description', 'Contact Shree Hari Supplier for brick enquiries, product details, pricing and business information. Get in touch with our team.')

@php
    $address = 'Sai Light Kosad Surat 394107';
    $mapQuery = urlencode($address);
    $phoneRaw = '919537758630';
    $whatsappText = urlencode('Hello, Shree Hari Supplier');
@endphp

@section('content')
    <div class="contact-page py-4 py-md-5">
        <div class="container">

            {{-- Heading --}}
            <div class="text-center mb-4 mb-md-5 px-2">
                <h1 class="fw-bold mb-2 contact-heading">Contact Us</h1>
                <p class="text-muted mb-0 contact-sub">Have any questions? Reach out to us!</p>
            </div>

            <div class="row g-3 g-md-4 align-items-stretch">

                {{-- Contact Details --}}
                <div class="col-12 col-lg-5">
                    <div class="brick-card contact-card d-flex flex-column justify-content-between p-3 p-sm-4 h-100">
                        <div>
                            <h5 class="fw-semibold mb-3">Contact Details</h5>

                            <div class="mb-3">
                                <div class="small text-muted">Address</div>
                                <div class="fw-medium text-break">{{ $address }}</div>
                            </div>

                            <div class="mb-3">
                                <div class="small text-muted">Phone</div>
                                <a href="tel:+{{ $phoneRaw }}" class="fw-medium text-decoration-none text-break d-inline-block py-1">
                                    +91 95377 58630
                                </a>
                            </div>

                            <div class="mb-3">
                                <div class="small text-muted">Time</div>
                                <div class="fw-medium">Mon - Sat, 8:00 AM - 7:00 PM</div>
                            </div>
                        </div>

                        <div class="d-flex flex-column flex-sm-row gap-2 pt-2">
                            <a href="tel:+{{ $phoneRaw }}" class="btn btn-primary w-100 contact-btn">Call Now</a>
                            <a href="https://wa.me/{{ $phoneRaw }}?text={{ $whatsappText }}"
                                target="_blank" rel="noopener noreferrer"
                                class="btn btn-success w-100 contact-btn">WhatsApp</a>
                        </div>
                    </div>
                </div>

                {{-- Map --}}
                <div class="col-12 col-lg-7">
                    <div class="brick-card map-card d-flex flex-column p-3 p-sm-4 h-100">
                        <div class="sh-map-frame">
                            <iframe
                                src="https://maps.google.com/maps?q={{ $mapQuery }}&z=15&output=embed"
                                allowfullscreen
                                loading="lazy"
                                referrerpolicy="no-referrer-when-downgrade"
                                title="Shree Hari Supplier Location"></iframe>
                        </div>

                        <a href="https://www.google.com/maps/dir/?api=1&destination={{ $mapQuery }}"
                            target="_blank" rel="noopener noreferrer"
                            class="btn btn-outline-dark w-100 mt-3 contact-btn">Get Directions</a>
                    </div>
                </div>

            </div>
        </div>
    </div>

@endsection
