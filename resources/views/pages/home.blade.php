@extends('layouts.app')
@section('title', 'Shree Hari Supplier - Quality Bricks')

@section('content')

<div class="hm">

  {{-- Hero --}}
  <section class="hm-hero">
    <div class="hm-media hm-wall">
      <img src="{{ asset('images/hero.jpg') }}" alt="" onerror="this.remove()">
    </div>
    <div class="container">
      <h1>Strong homes start with strong bricks.</h1>
      <p>Red clay, fly ash and AAC bricks, delivered from our kiln straight to your site. Quality tested and on time.</p>
      <div class="d-flex flex-wrap gap-2">
        <a href="{{ route('products') }}" class="btn btn-brick px-4">View bricks</a>
        <a href="{{ route('contact') }}" class="btn btn-light px-4">Get a quote</a>
      </div>
    </div>
  </section>

  {{-- Quality facts --}}
  <div class="container hm-facts">
    <div class="hm-facts-card row g-0">
      <div class="hm-fact col-md-4"><strong>Fired at 900–1000°C</strong><span>Hard, well-baked bricks from our kiln</span></div>
      <div class="hm-fact col-md-4"><strong>Under 20% water absorption</strong><span>Less moisture, longer-lasting walls</span></div>
      <div class="hm-fact col-md-4"><strong>Chalan with every trip</strong><span>Uploaded by the driver, so your count is clear</span></div>
    </div>
  </div>

  {{-- Products --}}
  <section class="hm-section">
    <div class="container">
      <div class="hm-section-head">
        <h2>Our bricks</h2>
        <p class="text-secondary mb-0">Pick the brick that suits your wall, your budget and your timeline.</p>
      </div>
      <div class="row g-4">
        <div class="col-md-6 col-lg-4">
          <article class="hm-product">
            <div class="hm-media hm-wall"><img src="{{ asset('images/red-clay-brick.jpg') }}" alt="Red clay bricks stacked at the kiln" loading="lazy" onerror="this.remove()"></div>
            <div class="hm-product-body">
              <h3>Red clay bricks</h3>
              <p>Traditional kiln-fired bricks for load-bearing and partition walls.</p>
              <a href="{{ route('products') }}">View details</a>
            </div>
          </article>
        </div>
        <div class="col-md-6 col-lg-4">
          <article class="hm-product">
            <div class="hm-media hm-wall"><img src="{{ asset('images/fly-ash-brick.jpg') }}" alt="Fly ash bricks" loading="lazy" onerror="this.remove()"></div>
            <div class="hm-product-body">
              <h3>Fly ash bricks</h3>
              <p>Uniform in size with a smooth finish, so plastering takes less effort.</p>
              <a href="{{ route('products') }}">View details</a>
            </div>
          </article>
        </div>
        <div class="col-md-6 col-lg-4">
          <article class="hm-product">
            <div class="hm-media hm-wall"><img src="{{ asset('images/aac-block.jpg') }}" alt="AAC blocks" loading="lazy" onerror="this.remove()"></div>
            <div class="hm-product-body">
              <h3>AAC blocks</h3>
              <p>Lightweight blocks that are quick to lay and reduce the load on your structure.</p>
              <a href="{{ route('products') }}">View details</a>
            </div>
          </article>
        </div>
      </div>
    </div>
  </section>

  {{-- Why choose us --}}
  <section class="hm-section hm-white">
    <div class="container">
      <div class="hm-section-head">
        <h2>Why choose our bricks</h2>
      </div>
      <div class="row g-4 hm-why">
        <div class="col-md-4">
          <span class="hm-icon">
            <svg width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M12 2l8 3v6c0 5-3.5 9-8 11-4.5-2-8-6-8-11V5l8-3z"/><path d="M9 12l2 2 4-4"/></svg>
          </span>
          <h3>Tested for strength</h3>
          <p>Every batch goes through a compressive strength test, so your walls stay strong for years.</p>
        </div>
        <div class="col-md-4">
          <span class="hm-icon">
            <svg width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M3 17L17 3l4 4L7 21l-4-4z"/><path d="M7 13l2 2M10 10l2 2M13 7l2 2"/></svg>
          </span>
          <h3>Exact, even size</h3>
          <p>Bricks of the same size need less mortar and give you straighter walls.</p>
        </div>
        <div class="col-md-4">
          <span class="hm-icon">
            <svg width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M1 6h13v10H1z"/><path d="M14 9h4l3 3v4h-7z"/><circle cx="5.5" cy="18" r="2"/><circle cx="17.5" cy="18" r="2"/></svg>
          </span>
          <h3>Delivery you can track</h3>
          <p>For every trip, the driver uploads a chalan, so you always have a clear record of what was delivered.</p>
        </div>
      </div>
    </div>
  </section>

  {{-- Brick knowledge --}}
  <section class="hm-section hm-knowledge">
    <div class="container">
      <div class="row g-4 g-lg-5 align-items-center">
        <div class="col-lg-5">
          <div class="hm-media hm-wall"><img src="{{ asset('images/kiln.jpg') }}" alt="Bricks being fired in the kiln" loading="lazy" onerror="this.remove()"></div>
        </div>
        <div class="col-lg-7">
          <h2 class="mb-2" style="font-size: clamp(1.5rem, 3vw, 2rem); color: var(--hm-ink);">How to spot a good brick</h2>
          <p class="text-secondary mb-0">Bricks are made by shaping clay, drying it and firing it in a kiln at about 900–1000°C. A well-made brick is easy to recognise:</p>
          <ul class="hm-check">
            <li>
              <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M20 6L9 17l-5-5"/></svg>
              <span>No cracks on the surface or edges.</span>
            </li>
            <li>
              <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M20 6L9 17l-5-5"/></svg>
              <span>Gives a clear ringing sound when two bricks are struck together.</span>
            </li>
            <li>
              <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M20 6L9 17l-5-5"/></svg>
              <span>Absorbs less than 20% water.</span>
            </li>
          </ul>
          <a href="{{ route('about') }}" class="btn btn-outline-brick">Learn more</a>
        </div>
      </div>
    </div>
  </section>

  {{-- How ordering works --}}
  <section class="hm-section hm-white">
    <div class="container">
      <div class="hm-section-head">
        <h2>How to order</h2>
      </div>
      <div class="row g-4">
        <div class="col-md-4 hm-step">
          <span class="hm-step-no">1</span>
          <h3>Send your enquiry</h3>
          <p>Tell us the type of brick, the quantity and your site location.</p>
        </div>
        <div class="col-md-4 hm-step">
          <span class="hm-step-no">2</span>
          <h3>Get your quote</h3>
          <p>We share the price and delivery time with you.</p>
        </div>
        <div class="col-md-4 hm-step">
          <span class="hm-step-no">3</span>
          <h3>Receive your bricks</h3>
          <p>Bricks are delivered to your site, with a chalan uploaded for each trip.</p>
        </div>
      </div>
    </div>
  </section>

  {{-- Closing call to action --}}
  <section class="hm-cta hm-wall">
    <div class="container">
      <div class="hm-cta-inner d-lg-flex align-items-center justify-content-between gap-4">
        <div class="mb-3 mb-lg-0">
          <h2>Planning a build? Get a quote for your site.</h2>
          <p>Tell us what you need and we'll get back to you.</p>
        </div>
        <a href="{{ route('contact') }}" class="btn btn-light px-4 flex-shrink-0">Get a quote</a>
      </div>
    </div>
  </section>

    {{-- FAQ --}}
  @php
    $faqs = [
      [
        'q' => 'Which brick should I choose for my wall?',
        'a' => 'Red clay bricks are the traditional choice for load-bearing and partition walls. Fly ash bricks have a uniform size and smooth finish, so plastering is easier. AAC blocks are lightweight and quick to lay, and they reduce the load on your structure. Tell us about your project and we will help you choose.',
      ],
      [
        'q' => 'How can I tell if a brick is good quality?',
        'a' => 'A good brick has no cracks on the surface or edges. When two bricks are struck together, it gives a clear ringing sound rather than a dull thud. It should also have an even size and colour, and it should absorb less than 20% water.',
      ],
      [
        'q' => 'What is water absorption, and why does it matter?',
        'a' => 'It shows how much water a brick soaks up when immersed. A brick that absorbs less water keeps walls drier, is less likely to develop damp patches or salt marks, and lasts longer. Our bricks absorb less than 20% water.',
      ],
      [
        'q' => 'At what temperature are your bricks fired?',
        'a' => 'Our clay bricks are fired in the kiln at about 900 to 1000 degrees Celsius. Proper firing makes the bricks hard and well baked.',
      ],
      [
        'q' => 'What is the difference between red clay, fly ash and AAC bricks?',
        'a' => 'Red clay bricks are made from clay and fired in a kiln. Fly ash bricks are made using fly ash and are very uniform in size. AAC blocks are light, large-format blocks that are quick to lay. Each type suits a different wall, budget and timeline.',
      ],
      [
        'q' => 'How many bricks will I need for my site?',
        'a' => 'It depends on the wall area, wall thickness and the size of the brick. Send us your approximate measurements and the brick type, and we will help you estimate the quantity.',
      ],
      [
        'q' => 'What is a chalan, and why is it uploaded?',
        'a' => 'A chalan is the delivery slip for a trip. After each trip, the driver uploads the chalan, so you have a clear record of the number of bricks delivered.',
      ],
      [
        'q' => 'How do I get a quote and a delivery time?',
        'a' => 'Use the Contact page to send your enquiry with the brick type, quantity and site location. We will share the price and delivery time with you.',
      ],
    ];

    $faqSchema = [
      '@context' => 'https://schema.org',
      '@type' => 'FAQPage',
      'mainEntity' => collect($faqs)->map(fn ($f) => [
        '@type' => 'Question',
        'name' => $f['q'],
        'acceptedAnswer' => ['@type' => 'Answer', 'text' => $f['a']],
      ])->all(),
    ];
  @endphp

  <section class="hm-section hm-faq">
    <div class="container">
      <div class="row g-4 g-lg-5">
        <div class="col-lg-4">
          <div class="hm-section-head mb-3">
            <h2>Frequently asked questions</h2>
            <p class="text-secondary mb-0">Quick answers about our bricks, quality and ordering.</p>
          </div>
          <a href="{{ route('contact') }}" class="btn btn-brick px-4">Ask us a question</a>
        </div>

        <div class="col-lg-8">
          <div class="accordion" id="faqAccordion">
            @foreach ($faqs as $i => $faq)
              <div class="accordion-item">
                <h3 class="accordion-header">
                  <button class="accordion-button {{ $i === 0 ? '' : 'collapsed' }}" type="button"
                          data-bs-toggle="collapse" data-bs-target="#faq{{ $i }}"
                          aria-expanded="{{ $i === 0 ? 'true' : 'false' }}" aria-controls="faq{{ $i }}">
                    {{ $faq['q'] }}
                  </button>
                </h3>
                <div id="faq{{ $i }}" class="accordion-collapse collapse {{ $i === 0 ? 'show' : '' }}" data-bs-parent="#faqAccordion">
                  <div class="accordion-body">{{ $faq['a'] }}</div>
                </div>
              </div>
            @endforeach
          </div>
        </div>
      </div>
    </div>
  </section>

  <script type="application/ld+json">{!! json_encode($faqSchema, JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES) !!}</script>

</div>
@endsection
