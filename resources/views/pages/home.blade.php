@extends('layouts.app')
@section('title', 'Shree Hari Supplier - Quality Bricks')

@section('content')
<style>
  .hm {
    --hm-brick: var(--brick, #a4432b);
    --hm-ink: #2a2118;
    --hm-line: rgba(42, 33, 24, .12);
  }

  /* Brick-wall pattern: shows while a photo is missing, and under every photo */
  .hm-wall {
    background-color: #a4432b;
    background-image: url("data:image/svg+xml,%3Csvg xmlns='http://www.w3.org/2000/svg' width='60' height='40'%3E%3Crect width='60' height='40' fill='%23a4432b'/%3E%3Cpath d='M0 0H60M0 20H60M30 0V20M0 20V40M60 20V40' stroke='%23e8d5c4' stroke-width='2' fill='none' opacity='.35'/%3E%3C/svg%3E");
  }
  .hm-media { position: relative; overflow: hidden; }
  .hm-media > img { position: absolute; inset: 0; width: 100%; height: 100%; object-fit: cover; }

  /* Hero */
  .hm-hero { position: relative; color: #fff; padding: 4.5rem 0 6rem; isolation: isolate; }
  .hm-hero .hm-media { position: absolute; inset: 0; z-index: -1; }
  .hm-hero .hm-media::after {
    content: ""; position: absolute; inset: 0;
    background: linear-gradient(90deg, rgba(26, 18, 12, .82) 0%, rgba(26, 18, 12, .55) 60%, rgba(26, 18, 12, .35) 100%);
  }
  .hm-hero h1 { font-size: clamp(1.9rem, 4.5vw, 3rem); line-height: 1.15; max-width: 16ch; margin-bottom: 1rem; }
  .hm-hero p { font-size: clamp(1rem, 1.6vw, 1.15rem); max-width: 52ch; color: rgba(255, 255, 255, .88); margin-bottom: 1.5rem; }
  @media (min-width: 992px) { .hm-hero { padding: 7rem 0 8rem; } }

  /* Quality facts bar overlapping the hero */
  .hm-facts { margin-top: -3rem; position: relative; z-index: 2; }
  .hm-facts-card { background: #fff; border-radius: .75rem; box-shadow: 0 8px 30px rgba(42, 33, 24, .12); }
  .hm-fact { padding: 1.25rem 1.5rem; }
  .hm-fact + .hm-fact { border-top: 1px solid var(--hm-line); }
  .hm-fact strong { display: block; font-size: 1.05rem; color: var(--hm-ink); }
  .hm-fact span { color: var(--bs-secondary-color); font-size: .9rem; }
  @media (min-width: 768px) {
    .hm-fact + .hm-fact { border-top: 0; border-left: 1px solid var(--hm-line); }
  }

  /* Sections */
  .hm-section { padding: 3.5rem 0; }
  @media (min-width: 992px) { .hm-section { padding: 5rem 0; } }
  .hm-section-head { max-width: 40rem; margin-bottom: 2rem; }
  .hm-section-head h2 { font-size: clamp(1.5rem, 3vw, 2rem); margin-bottom: .5rem; color: var(--hm-ink); }
  .hm-white { background: #fff; }

  /* Product cards */
  .hm-product { background: #fff; border: 1px solid var(--hm-line); border-radius: .75rem; overflow: hidden; height: 100%; display: flex; flex-direction: column; }
  .hm-product .hm-media { aspect-ratio: 4 / 3; }
  .hm-product-body { padding: 1.25rem; display: flex; flex-direction: column; flex: 1; }
  .hm-product-body h3 { font-size: 1.15rem; margin-bottom: .4rem; color: var(--hm-ink); }
  .hm-product-body p { color: var(--bs-secondary-color); margin-bottom: 1rem; }
  .hm-product-body a { margin-top: auto; font-weight: 600; color: var(--hm-brick); text-decoration: none; }
  .hm-product-body a:hover { text-decoration: underline; }

  /* Why us */
  .hm-icon {
    width: 48px; height: 48px; border-radius: .6rem; margin-bottom: 1rem;
    display: inline-flex; align-items: center; justify-content: center;
    background: rgba(164, 67, 43, .1); color: var(--hm-brick);
  }
  .hm-why h3 { font-size: 1.1rem; margin-bottom: .4rem; color: var(--hm-ink); }
  .hm-why p { color: var(--bs-secondary-color); margin-bottom: 0; }

  /* Brick knowledge */
  .hm-knowledge .hm-media { aspect-ratio: 4 / 3; border-radius: .75rem; }
  .hm-check { list-style: none; padding: 0; margin: 1.25rem 0 1.5rem; }
  .hm-check li { display: flex; gap: .75rem; padding: .6rem 0; border-top: 1px solid var(--hm-line); }
  .hm-check li:last-child { border-bottom: 1px solid var(--hm-line); }
  .hm-check svg { flex-shrink: 0; margin-top: .2rem; color: var(--hm-brick); }

  /* Ordering steps */
  .hm-step-no {
    width: 36px; height: 36px; border-radius: 50%; margin-bottom: .75rem;
    display: inline-flex; align-items: center; justify-content: center;
    background: var(--hm-ink); color: #fff; font-weight: 600;
  }
  .hm-step h3 { font-size: 1.1rem; margin-bottom: .35rem; color: var(--hm-ink); }
  .hm-step p { color: var(--bs-secondary-color); margin-bottom: 0; }

  /* Closing call to action */
  .hm-cta { color: #fff; padding: 3.5rem 0; }
  .hm-cta-inner { background: rgba(26, 18, 12, .78); border-radius: .75rem; padding: 2rem 1.5rem; }
  .hm-cta h2 { font-size: clamp(1.4rem, 3vw, 1.9rem); margin-bottom: .5rem; }
  .hm-cta p { margin-bottom: 0; color: rgba(255, 255, 255, .85); }
  @media (min-width: 992px) { .hm-cta-inner { padding: 2.5rem 3rem; } }

  /* FAQ */
  .hm-faq .accordion-item { border: 1px solid var(--hm-line); border-radius: .75rem !important; overflow: hidden; background: #fff; }
  .hm-faq .accordion-item + .accordion-item { margin-top: .75rem; }

  .hm-faq .accordion-button {
    font-weight: 600;
    padding: 1.1rem 1.25rem;
    color: #2a211c;
    background-color: #fff;
    box-shadow: none;
  }

  /* Active (open) question */
  .hm-faq .accordion-button:not(.collapsed) {
    color: #fff !important;
    background-color: #2a211c !important;
    box-shadow: none;
  }

  /* White arrow when open */
  .hm-faq .accordion-button:not(.collapsed)::after {
    filter: brightness(0) invert(1);
  }

  .hm-faq .accordion-button:focus {
    box-shadow: 0 0 0 .2rem rgba(42, 33, 28, .25);
    border-color: #2a211c;
  }

  .hm-faq .accordion-body { color: var(--bs-secondary-color); padding: 1rem 1.25rem 1.25rem; }
</style>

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
