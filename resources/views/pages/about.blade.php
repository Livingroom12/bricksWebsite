@extends('layouts.app')
@section('title', 'About Us | Shree Hari Supplier')
@section('meta_description', 'Discover Shree Hari Supplier, learn about our company, our products, business values and commitment to quality and customer satisfaction.')
@section('content')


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
