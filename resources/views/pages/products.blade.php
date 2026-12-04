@extends('layouts.app')
@section('title', 'Bricks - Shree Hari Supplier')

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

@push('styles')
    <style>
        /* ---------- Page ---------- */
        .bricks-page {
            overflow-x: hidden;
        }

        .bricks-title {
            font-size: clamp(1.6rem, 4vw + .5rem, 2.5rem);
            line-height: 1.2;
        }

        .bricks-subtitle {
            max-width: 620px;
            font-size: clamp(.9rem, 1.2vw + .6rem, 1.05rem);
        }

        /* ---------- Card ---------- */
        .brick-card {
            border-radius: 14px;
            background: #fff;
            border: 1px solid rgba(0, 0, 0, .08);
            min-width: 0; /* prevents overflow inside flex/grid */
        }

        .brick-item {
            transition: transform .2s ease, box-shadow .2s ease;
        }

        .brick-name {
            font-size: clamp(1.05rem, 1vw + .9rem, 1.3rem);
            overflow-wrap: anywhere;
        }

        .brick-use {
            font-size: .95rem;
            line-height: 1.55;
            overflow-wrap: anywhere;
        }

        /* ---------- Spec rows ---------- */
        .spec-row {
            display: flex;
            justify-content: space-between;
            align-items: baseline;
            flex-wrap: wrap;          /* wraps on very narrow screens */
            gap: 4px 12px;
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
            overflow-wrap: anywhere;
            margin-left: auto;
        }

        /* ---------- Buttons ---------- */
        .brick-card .btn,
        .bricks-cta .btn {
            padding: .65rem 1rem;
            font-size: 1rem;
            border-radius: 10px;
        }

        .brick-card .btn:focus-visible,
        .bricks-cta .btn:focus-visible {
            outline: 3px solid rgba(13, 110, 253, .4);
            outline-offset: 2px;
        }

        /* ---------- Desktop hover (only on devices that support hover) ---------- */
        @media (hover: hover) {
            .brick-item:hover {
                transform: translateY(-4px);
                box-shadow: 0 8px 24px rgba(0, 0, 0, .12);
            }
        }

        /* ---------- Touch devices: small press feedback ---------- */
        @media (hover: none) {
            .brick-item:active {
                transform: scale(.99);
            }
        }

        /* ---------- Small phones ---------- */
        @media (max-width: 575.98px) {
            .bricks-cta .btn {
                width: 100%;
            }

            .spec-label,
            .spec-value {
                font-size: .88rem;
            }
        }

        /* ---------- Large screens ---------- */
        @media (min-width: 1400px) {
            .bricks-page {
                max-width: 1320px;
            }
        }

        /* ---------- Respect reduced motion ---------- */
        @media (prefers-reduced-motion: reduce) {
            .brick-item {
                transition: none;
            }
        }
    </style>
@endpush
