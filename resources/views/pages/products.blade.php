@extends('layouts.app')
@section('title', 'Bricks - Shree Hari Supplier')

@section('content')
    <div class="container section py-4 py-md-5">

        {{-- Header --}}
        <div class="text-center mb-4 mb-md-5">
            <h1 class="fw-bold mb-2">Our Bricks</h1>
            <p class="text-muted mb-0">Diverse range of high-quality bricks for your construction needs.</p>
        </div>

        {{-- Bricks Grid --}}
        <div class="row g-3 g-md-4">
            @foreach ($bricks as [$name, $size, $strength, $use])
                <div class="col-12 col-sm-6 col-lg-4">
                    <div class="brick-card brick-item h-100 p-4 d-flex flex-column">

                        <h4 class="fw-semibold mb-3">{{ $name }}</h4>

                        <div class="spec-row">
                            <span class="spec-label">Size</span>
                            <span class="spec-value">{{ $size }}</span>
                        </div>

                        <div class="spec-row">
                            <span class="spec-label">Strength</span>
                            <span class="spec-value">{{ $strength }}</span>
                        </div>

                        <p class="text-muted mt-3 mb-4">{{ $use }}</p>

                        @php
                            $waMessage =
                                "Hello Shree Hari Supplier,\nI would like to see the details of " . $name . '.';
                        @endphp

                        <a href="https://wa.me/919537758630?text={{ urlencode($waMessage) }}" target="_blank" rel="noopener"
                            class="btn btn-success mt-auto d-flex align-items-center justify-content-center gap-2">
                            <i class="bi bi-whatsapp"></i>
                            <span>Enquiry on WhatsApp</span>
                        </a>
                    </div>
                </div>
            @endforeach
        </div>

        {{-- Bottom CTA --}}
        <div class="text-center mt-5">
            <p class="mb-3">Contact us for bulk orders or custom sizes.</p>
            <a href="tel:+919537758630" class="btn btn-primary px-4">Call Now</a>
        </div>

    </div>
@endsection

@push('styles')
    <style>
        .brick-card {
            border-radius: 14px;
        }

        .brick-item {
            transition: transform .2s ease, box-shadow .2s ease;
        }

        .brick-item:hover {
            transform: translateY(-4px);
            box-shadow: 0 8px 24px rgba(0, 0, 0, .12);
        }

        .spec-row {
            display: flex;
            justify-content: space-between;
            gap: 12px;
            padding: 8px 0;
            border-bottom: 1px dashed rgba(0, 0, 0, .15);
        }

        .spec-label {
            color: #6c757d;
            font-size: .9rem;
        }

        .spec-value {
            font-weight: 600;
            text-align: right;
        }

        /* Mobile par hover effect nahi */
        @media (hover: none) {
            .brick-item:hover {
                transform: none;
                box-shadow: none;
            }
        }
    </style>
@endpush
