@extends('layouts.app')
@section('title', 'About - Shree Hari Supplier')
@section('content')

<style>
  .about {
    --kiln: #b4472a;
    --kiln-dark: #8a3320;
    --clay: #e9d9c8;
    --soot: #2b2522;
    --lime: #faf6f0;
    color: var(--soot);
  }

  /* Brick pattern: used as photo fallback and as divider */
  .brick-bg {
    background-color: var(--kiln);
    background-image:
      linear-gradient(var(--kiln-dark) 3px, transparent 3px),
      linear-gradient(90deg, var(--kiln-dark) 3px, transparent 3px);
    background-size: 64px 24px, 64px 24px;
    background-position: 0 0, 0 0;
  }

  .about-photo {
    position: relative;
    margin: 0;
    overflow: hidden;
    border-radius: 6px;
    aspect-ratio: 4 / 3;
  }
  .about-photo img {
    position: absolute;
    inset: 0;
    width: 100%;
    height: 100%;
    object-fit: cover;
    display: block;
  }

  /* Hero */
  .about-hero { background: var(--lime); padding: 56px 0; }
  .about-hero h1 {
    font-size: clamp(2rem, 5vw, 3.4rem);
    font-weight: 800;
    line-height: 1.1;
    letter-spacing: -0.02em;
  }
  .about-hero p { font-size: 1.1rem; line-height: 1.7; max-width: 34em; }
  .about-hero .about-photo { aspect-ratio: 5 / 4; }

  .about-btn {
    display: inline-block;
    background: var(--kiln);
    color: #fff;
    padding: 12px 28px;
    border-radius: 4px;
    font-weight: 600;
    text-decoration: none;
  }
  .about-btn:hover, .about-btn:focus-visible { background: var(--kiln-dark); color: #fff; }
  .about-btn:focus-visible { outline: 3px solid var(--soot); outline-offset: 3px; }

  .about-divider { height: 24px; }

  /* Sections */
  .about-section { padding: 64px 0; }
  .about-section h2 {
    font-size: clamp(1.5rem, 3.5vw, 2.2rem);
    font-weight: 800;
    letter-spacing: -0.01em;
  }
  .about-lead { max-width: 38em; line-height: 1.7; color: #5a4f49; }

  /* Process: genuine sequence, so numbered */
  .step { height: 100%; }
  .step .about-photo { aspect-ratio: 1 / 1; }
  .step-num {
    display: inline-flex;
    align-items: center;
    justify-content: center;
    width: 32px; height: 32px;
    border-radius: 50%;
    background: var(--soot);
    color: #fff;
    font-weight: 700;
    font-size: .9rem;
  }
  .step h3 { font-size: 1.15rem; font-weight: 700; margin: 14px 0 6px; }
  .step p { margin: 0; line-height: 1.6; color: #5a4f49; }

  /* Quality tests */
  .about-quality { background: var(--clay); }
  .test-list { list-style: none; padding: 0; margin: 0; }
  .test-list li {
    padding: 16px 0 16px 20px;
    border-left: 4px solid var(--kiln);
    margin-bottom: 14px;
    background: rgba(255,255,255,.55);
    line-height: 1.6;
  }
  .test-list strong { display: block; margin-bottom: 2px; }

  /* CTA */
  .about-cta { background: var(--soot); color: #fff; padding: 56px 0; text-align: center; }
  .about-cta h2 { font-weight: 800; }
  .about-cta p { color: #d6cbc3; }
</style>

<div class="about">

  {{-- HERO --}}
  <section class="about-hero">
    <div class="container">
      <div class="row align-items-center g-4 g-lg-5">
        <div class="col-lg-6">
          <h1>About Us</h1>
          <p class="mt-3">
            For years, Shree Hari Supplier has supplied quality bricks to the construction industry.
            Our kiln uses tested clay, so every brick is strong and consistent.
          </p>
          <a href="{{ url('/contact') }}" class="about-btn mt-2">Request a quote</a>
        </div>
        <div class="col-lg-6">
          <figure class="about-photo brick-bg">
            <img src="{{ asset('images/about/hero-bhatti.svg') }}"
                 alt="Shree Hari Supplier kiln and finished bricks"
                 loading="eager"
                 onerror="this.style.display='none'">
          </figure>
        </div>
      </div>
    </div>
  </section>

  <div class="about-divider brick-bg" aria-hidden="true"></div>

  {{-- PROCESS --}}
  <section class="about-section">
    <div class="container">
      <h2>How bricks are made</h2>
      <p class="about-lead mt-2">From raw clay to finished brick, the whole process happens at our kiln in four steps.</p>

      <div class="row g-4 mt-2">
        @php
          $steps = [
            ['title' => 'Prepare the clay',  'desc' => 'The clay is sieved and mixed with water.',                    'img' => 'step-clay.svg'],
            ['title' => 'Shape the brick',   'desc' => 'The clay is pressed into moulds to form the brick.',               'img' => 'step-mold.svg'],
            ['title' => 'Dry in the sun',    'desc' => 'Bricks are sun-dried for 7–10 days.',                        'img' => 'step-drying.svg'],
            ['title' => 'Fire in the kiln',  'desc' => 'Bricks are fired in the kiln at 900–1000°C.',                   'img' => 'step-kiln.svg'],
          ];
        @endphp

        @foreach($steps as $i => $s)
          <div class="col-sm-6 col-lg-3">
            <article class="step">
              <figure class="about-photo brick-bg">
                <img src="{{ asset('images/about/' . $s['img']) }}"
                     alt="{{ $s['title'] }}"
                     loading="lazy"
                     onerror="this.style.display='none'">
              </figure>
              <span class="step-num mt-3">{{ $i + 1 }}</span>
              <h3>{{ $s['title'] }}</h3>
              <p>{{ $s['desc'] }}</p>
            </article>
          </div>
        @endforeach
      </div>
    </div>
  </section>

  {{-- QUALITY --}}
  <section class="about-section about-quality">
    <div class="container">
      <div class="row g-4 g-lg-5 align-items-center">
        <div class="col-lg-6 order-lg-2">
          <figure class="about-photo brick-bg">
            <img src="{{ asset('images/about/quality-eent.svg') }}"
                 alt="Checking the quality of a brick"
                 loading="lazy"
                 onerror="this.style.display='none'">
          </figure>
        </div>
        <div class="col-lg-6 order-lg-1">
          <h2>How to identify a good brick</h2>
          <p class="about-lead mt-2 mb-4">Check these four things before you buy.</p>
          <ul class="test-list">
            <li><strong>Colour and edges</strong>Uniform red colour with straight, sharp edges.</li>
            <li><strong>Sound</strong>Two bricks struck together give a clear ringing sound.</li>
            <li><strong>Broken surface</strong>A broken brick is uniform inside, with no holes or lime lumps.</li>
            <li><strong>Water absorption</strong>After 24 hours in water, weight increases by no more than 20%.</li>
          </ul>
        </div>
      </div>
    </div>
  </section>

</div>
@endsection
