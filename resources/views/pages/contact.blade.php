@extends('layouts.app')
@section('title', 'Contact - Shree Hari Supplier')

@php
    $address = 'Sai Light Kosad Surat 394107';
    $mapQuery = urlencode($address);
@endphp

@section('content')
    <div class="container section py-4 py-md-5">

        <div class="text-center mb-4 mb-md-5">
            <h1 class="fw-bold mb-2">Contact Us</h1>
            <p class="text-muted mb-0">Have any questions? Reach out to us!</p>
        </div>

        <div class="row g-4 align-items-stretch">

            {{-- Contact Details --}}
            <div class="col-12 col-lg-5">
                <div class="brick-card h-100 p-4">
                    <h5 class="fw-semibold mb-4">Contact Details</h5>

                    <div class="mb-3">
                        <div class="small text-muted">Address</div>
                        <div class="fw-medium">{{ $address }}</div>
                    </div>

                    <div class="mb-3">
                        <div class="small text-muted">Phone</div>
                        <a href="tel:+919537758630" class="fw-medium text-decoration-none">+91 95377 58630</a>
                    </div>

                    <div class="mb-3">
                        <div class="small text-muted">Email</div>
                        <a href="mailto:info@shreebrickworks.com"
                            class="fw-medium text-decoration-none text-break">info@shreebrickworks.com</a>
                    </div>

                    <div class="mb-4">
                        <div class="small text-muted">Time</div>
                        <div class="fw-medium">Mon - Sat, 8:00 AM - 7:00 PM</div>
                    </div>

                    <div class="d-grid gap-2 d-sm-flex">
                        <a href="tel:+919537758630" class="btn btn-primary flex-fill">Call Now</a>
                        <a href="https://wa.me/919537758630?text={{ urlencode('Hello, Shree Hari Supplier') }}"
                            target="_blank" rel="noopener" class="btn btn-success flex-fill">WhatsApp</a>
                    </div>
                </div>
            </div>

            {{-- Map --}}
            <div class="col-12 col-lg-7">
                <div class="brick-card h-100 p-2 p-md-3 d-flex flex-column">
                    <div class="map-wrap flex-grow-1">
                        <iframe src="https://www.google.com/maps?q={{ $mapQuery }}&output=embed"
                            width="100%" height="100%" style="border:0;" allowfullscreen loading="lazy"
                            referrerpolicy="no-referrer-when-downgrade" title="Shree Hari Supplier Location">
                        </iframe>
                    </div>
                    <a href="https://www.google.com/maps/dir/?api=1&destination={{ $mapQuery }}"
                        target="_blank" rel="noopener" class="btn btn-outline-dark mt-3">Get Directions</a>
                </div>
            </div>

        </div>
    </div>
@endsection

@push('styles')
    <style>
        .map-wrap {
            min-height: 300px; /* mobile */
            border-radius: 12px;
            overflow: hidden;
        }

        @media (min-width: 992px) {
            .map-wrap {
                min-height: 420px; /* desktop */
            }
        }

        .brick-card {
            border-radius: 14px;
        }
    </style>
@endpush
