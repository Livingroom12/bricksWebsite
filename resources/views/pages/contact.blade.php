@extends('layouts.app')
@section('title', 'Contact - Shree Hari Supplier')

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

    <style>
        .contact-page,
        .contact-page *,
        .contact-page *::before,
        .contact-page *::after {
            box-sizing: border-box;
        }

        .contact-page {
            width: 100%;
            max-width: 100%;
            overflow-x: clip;
        }

        .contact-page .row {
            --bs-gutter-x: 1rem;
            margin-left: 0;
            margin-right: 0;
        }

        .contact-page .row > [class*="col-"] {
            min-width: 0;
            max-width: 100%;
        }

        .contact-page .brick-card {
            width: 100%;
            max-width: 100%;
            border-radius: 14px;
        }

        .contact-page .contact-heading {
            font-size: clamp(1.5rem, 5vw, 2.4rem);
            line-height: 1.2;
        }

        .contact-page .contact-sub {
            font-size: clamp(0.92rem, 2.5vw, 1.08rem);
        }

        .contact-page .contact-btn {
            min-height: 44px;
            display: inline-flex;
            align-items: center;
            justify-content: center;
        }

        .contact-page .sh-map-frame {
            position: relative;
            width: 100%;
            height: 240px;
            border-radius: 10px;
            overflow: hidden;
            background: #e9ecef;
        }

        .contact-page .sh-map-frame iframe {
            position: absolute;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            border: 0;
            display: block;
        }

        @media (min-width: 576px) {
            .contact-page .sh-map-frame {
                height: 290px;
            }
        }

        @media (min-width: 992px) {
            .contact-page .sh-map-frame {
                height: 310px;
                flex: 1 1 auto;
            }
        }
    </style>
@endsection
