@extends('frontend.app')
@section('title', 'Welcome to packet_360 IT')
@section('content')
  <div class=" main-wrapper bg-white">
    <section class="hero-video overflow-hidden">

      <!-- VIDEO BACKGROUND -->
      <div class="video-wrap">
        <video autoplay muted loop playsinline>
          <source src="https://assets.codepen.io/319606/tactus-waves-hero-sm.mp4" type="video/mp4">
        </video>
      </div>

      <!-- GLASS LIGHT -->
      <div class="glass-light"></div>

      <!-- DARK OVERLAY -->
      <div class="hero-overlay"></div>

      <!-- CENTER CONTENT -->
      <div class="hero-center">
        <h1 class="hero-title glass-wrapper">
          <span class="text-solid">
            Precision <span class="accent-orange">Packaging</span><br>
            Built to <span class="accent-white">Protect & Perform</span>
          </span>

          <span class="text-glass">
            Precision <span class="accent-orange">Packaging</span><br>
            Built to <span class="accent-white">Protect & Perform</span>
          </span>
        </h1>

        <p class="hero-subtitle">
          High-strength, customizable packaging solutions designed for
          modern logistics and premium brands.
        </p>

        <a href="{{ route('frontend.contract_us') }}" class="btn btn-hero rounded-pill px-5 py-3">
          Request a Quote
        </a>
      </div>

      <!-- PACKET FOLD CURVE -->
      <div class="hero-curve">
        <svg viewBox="0 0 1440 200" preserveAspectRatio="none">
          <path id="curvePath"
            d="M0,0
                                                                                                                                                                           C240,150 480,200 720,150
                                                                                                                                                                           960,100 1200,180 1440,140
                                                                                                                                                                           L1440,200 L0,200 Z">
          </path>
        </svg>
      </div>

    </section>
    <style>
      :root {
        --orange: #C75A1C;
        --black: #0E0E0E;
      }

      /* HERO */
      .hero-video {
        position: relative;
        height: 100vh;
        background: var(--black);
        overflow: hidden;
      }

      /* VIDEO */
      .video-wrap {
        position: absolute;
        inset: 0;
      }

      .video-wrap video {
        width: 100%;
        height: 100%;
        object-fit: cover;
        transform: rotate(180deg) scale(1.1);
        animation: videoDrift 18s ease-in-out infinite;
      }

      @keyframes videoDrift {
        0% {
          transform: rotate(180deg) scale(1.1) translateY(0);
        }

        50% {
          transform: rotate(180deg) scale(1.15) translateY(-40px);
        }

        100% {
          transform: rotate(180deg) scale(1.1) translateY(0);
        }
      }

      /* OVERLAY */
      .hero-overlay {
        position: absolute;
        inset: 0;
        background:
          linear-gradient(to bottom,
            rgba(0, 0, 0, 0.25),
            rgba(0, 0, 0, 0.95));
        z-index: 2;
      }

      /* GLASS LIGHT SWEEP */
      .glass-light {
        position: absolute;
        inset: -50%;
        background: radial-gradient(circle,
            rgba(255, 255, 255, 0.18),
            transparent 60%);
        animation: glassSweep 10s linear infinite;
        z-index: 1;
      }

      @keyframes glassSweep {
        0% {
          transform: translateX(-30%) rotate(0deg);
        }

        100% {
          transform: translateX(30%) rotate(360deg);
        }
      }

      /* CENTER CONTENT */
      .hero-center {
        position: relative;
        z-index: 4;
        height: 100%;
        display: flex;
        flex-direction: column;
        justify-content: center;
        align-items: center;
        text-align: center;
        padding: 0 20px;
      }

      /* GLASS TEXT */
      .glass-wrapper {
        position: relative;
      }

      .text-solid {
        color: #fff;
        position: relative;
        z-index: 2;
      }

      /* TRUE GLASS */
      .text-glass {
        position: absolute;
        inset: 0;
        color: transparent;
        background: linear-gradient(120deg,
            rgba(255, 255, 255, 0.9),
            rgba(255, 255, 255, 0.1),
            rgba(255, 255, 255, 0.9));
        -webkit-background-clip: text;
        background-clip: text;
        filter: blur(1px);
        mix-blend-mode: screen;
        animation: glassShimmer 4s ease-in-out infinite;
        z-index: 3;
      }

      @keyframes glassShimmer {
        0% {
          background-position: 0% 50%;
        }

        50% {
          background-position: 100% 50%;
        }

        100% {
          background-position: 0% 50%;
        }
      }

      /* TEXT */
      .hero-title {
        font-size: clamp(3rem, 6vw, 4.8rem);
        line-height: 1.05;
        font-weight: 900;
        margin-bottom: 30px;
      }

      .hero-subtitle {
        max-width: 700px;
        font-size: 1.15rem;
        color: #ddd;
        margin-bottom: 40px;
      }

      .accent-orange {
        color: var(--orange);
      }

      .accent-white {
        color: #fff;
      }

      /* BUTTON */
      .btn-hero {
        background: var(--orange);
        color: #fff;
        font-weight: 600;
        border: none;
        box-shadow: 0 30px 80px rgba(199, 90, 28, 0.45);
      }

      .btn-hero:hover {
        background: #a94a16;
      }

      /* CURVE */
      .hero-curve {
        position: absolute;
        bottom: 25px;
        width: 100%;
        height: 200px;
        z-index: 5;
      }

      @media (max-width: 1440px) {
        .hero-curve {
          bottom: -42px;
          height: 220px;
        }
      }

      @media (max-width: 991px) {
        .hero-curve {
          bottom: -6px;
          height: 140px;
        }
      }

      .hero-curve path {
        fill: #f3eff0;
      }

      /* RESPONSIVE */
      @media (max-width: 768px) {
        .hero-title {
          font-size: 11.5vw;
        }
      }
    </style>

    <script src="https://cdnjs.cloudflare.com/ajax/libs/gsap/3.12.2/gsap.min.js"></script>

    <script>
      document.addEventListener("DOMContentLoaded", () => {

        const tl = gsap.timeline({ defaults: { ease: "power4.out" } });

        tl.from(".hero-title", {
          opacity: 0,
          scale: 0.85,
          duration: 1.4
        })
          .from(".hero-subtitle", {
            opacity: 0,
            y: 40,
            duration: 1
          }, "-=0.8")
          .from(".btn-hero", {
            opacity: 0,
            y: 30,
            scale: 0.9,
            duration: 0.8
          }, "-=0.6")
          .from("#curvePath", {
            y: 80,
            duration: 1.6,
            ease: "elastic.out(1,0.6)"
          }, "-=1");

      });
    </script>


    <div class="container">

      <!-- About Section -->
      <div class="about top packet_360-section " data-aos="fade-up" data-aos-duration="1000">
        <div>
          <div class="row align-items-center">

            <!-- Text Column -->
            <div class="col-lg-6 col-md-12 font">
              <div>
                <div class="wow fadeInUp" data-wow-delay=".1s">
                  {{-- <span class="custom_heading">About packet_360 IT</span> --}}
                </div>
                <h3 class="rp_heading handwritten-heading" style="text-align:left;">
                  Why Paket <span class="handwritten-360">360</span>
                </h3>
                <!-- Check if 'about_text' is available -->
                @if (!empty($aboutContent) && !empty($aboutContent->about_text))
                  <div class="rp_paragraph">
                    {!! $aboutContent->about_text !!}
                  </div>
                @else
                  <div class="packet_360_paragraph">
                    <p class="packet_360_paragraph mb-4">
                      No content available at the moment.
                    </p>
                  </div>
                @endif
              </div>
            </div>

            <!-- Image Column -->
            <div class="col-lg-6 text-end pb-3 pb-lg-0 wow fadeInRight order-1 order-lg-2">
              @if(!empty($aboutContent) && !empty($aboutContent->about_image))
                <img src="{{ asset('uploads/about/' . $aboutContent->about_image) }}" alt="About Image"
                  class="img-fluid rounded vision-mission-img ">
              @else
                <img src="{{ asset('/img/placeholder/Placeholder image.webp') }}" alt="Placeholder Image"
                  class="img-fluid rounded vision-mission-img ">
              @endif
            </div>

          </div>
        </div>
      </div>
      <style>
        /* Handwritten font (Google Font) */
        @import url('https://fonts.googleapis.com/css2?family=Pacifico&display=swap');

        .handwritten-heading {
          font-size: 2.6rem;
          font-weight: 800;
          color: #111;
        }

        /* Handwritten 360 */
        .handwritten-360 {
          font-family: 'Pacifico', cursive;
          font-weight: 400;
          font-size: 2.8rem;
          color: #C75A1C;
          display: inline-block;
          margin-left: 6px;

        }

        /* Animation */
        @keyframes write360 {
          to {
            opacity: 1;
            transform: scale(1) rotate(0deg);
          }
        }
      </style>
      {{-- <section class="products-section py-5">
        <div class="container text-center">
          <h3 class="rp_heading fw-bold mb-4 ">🚀 Explore Our Services</h3>
          <p class="packet_360_sub_heading text-muted mb-5">
            Discover our unique solutions tailored to accelerate your business growth
          </p>

          <div class="row g-4 justify-content-center">
            @foreach($mainProducts as $product)
            <div class="col-lg-3 col-md-4 col-sm-6">
              <a href="{{ route('frontend.main_products.show', $product->id) }}"
                class="product-card d-block text-decoration-none">
                <div class="icon-box mb-3">
                  <i class="fas fa-cogs"></i>
                </div>
                <h5 class="fw-semibold">{{ $product->name }}</h5>
              </a>
            </div>
            @endforeach

            @if(isset($services))
            @foreach($services as $service)
            <div class="col-lg-3 col-md-4 col-sm-6">
              <a href="{{ route('frontend.services.show', $service->id) }}"
                class="product-card d-block text-decoration-none">
                <div class="icon-box mb-3">
                  <i class="fas fa-briefcase"></i>
                </div>
                <h5 class="fw-semibold">{{ $service->name }}</h5>
              </a>
            </div>
            @endforeach
            @endif
          </div>
        </div>
      </section> --}}
      <section class="pack-services-ultra">
        <div class="pack-floating-visual">
          <img src="/img/GMR_carousel-2_0003_4-Picsart-BackgroundRemover.webp" alt="Packaging Visual">
        </div>
        <div class="container">



          <!-- Heading -->
          <div class="text-center mb-5">
            <h3 class="rp_heading">Packaging Solutions That Perform</h3>
            <p class="packet_360_sub_heading">
              Engineered protection, sustainability, and precision — built for scale
            </p>
          </div>

          <!-- Services -->
          <div class="row g-4">

            <div class="col-lg-3 col-md-6">
              <div class="ultra-card">
                <div class="icon-orb">📦</div>
                <h5>Custom Packaging</h5>
                <p>
                  Bespoke packaging solutions precisely engineered to match your product and brand.
                </p>
              </div>
            </div>

            <div class="col-lg-3 col-md-6">
              <div class="ultra-card">
                <div class="icon-orb">🛡️</div>
                <h5>Protective Solutions</h5>
                <p>
                  Advanced shock, moisture, and impact protection for safe global transit.
                </p>
              </div>
            </div>

            <div class="col-lg-3 col-md-6">
              <div class="ultra-card">
                <div class="icon-orb">🌱</div>
                <h5>Sustainable Materials</h5>
                <p>
                  Eco-conscious materials that reduce waste without compromising strength.
                </p>
              </div>
            </div>

            <div class="col-lg-3 col-md-6">
              <div class="ultra-card">
                <div class="icon-orb">🚚</div>
                <h5>Logistics-Optimized</h5>
                <p>
                  Smart designs built for stacking efficiency, storage, and cost control.
                </p>
              </div>
            </div>

          </div>

        </div>
      </section>
      <style>
        /* SECTION BASE */
        .pack-services-ultra {
          position: relative;
          overflow: visible;
          padding: 90px 0;
          /* background: linear-gradient(180deg, #ffffff 0%, #f7f9fc 100%); */
        }

        /* FLOATING IMAGE – LEFT CORNER */
        .pack-floating-visual {
          position: absolute;
          left: -90px;
          /* pushed outside for premium overlap */
          top: 15%;
          transform: translateY(-50%);
          width: 320px;
          z-index: 999;
          pointer-events: none;
        }

        /* IMAGE STYLE */
        .pack-floating-visual img {
          width: 90%;
          border-radius: 22px;
          /* box-shadow: 0 40px 90px rgba(0, 0, 0, 0.18); */
          transform: rotate(5deg);
          animation: packFloatLeft 8s ease-in-out infinite;
        }

        /* FLOAT ANIMATION */
        @keyframes packFloatLeft {
          0% {
            transform: translateY(0) rotate(5deg);
          }

          50% {
            transform: translateY(-16px) rotate(3deg);
          }

          100% {
            transform: translateY(0) rotate(5deg);
          }
        }

        /* CONTENT ABOVE IMAGE */
        .pack-services-ultra .container {
          position: relative;
          z-index: 2;
        }

        /* RESPONSIVE: HIDE ON MOBILE */
        @media (max-width: 991px) {
          .pack-floating-visual {
            display: none;
          }
        }

        .pack-services-ultra {
          padding: 100px 0;
          /* background:
                                                            radial-gradient(circle at 20% 0%, rgba(199, 90, 28, 0.08), transparent 40%),
                                                            linear-gradient(180deg, #ffffff 0%, #f4f7fb 100%); */
          background: #f3eff0;
        }

        /* CARD */
        .ultra-card {
          height: 100%;
          padding: 46px 30px;
          border-radius: 20px;

          background: rgba(255, 255, 255, 0.7);
          backdrop-filter: blur(14px);
          -webkit-backdrop-filter: blur(14px);

          border: 1px solid rgba(255, 255, 255, 0.6);

          box-shadow:
            0 25px 60px rgba(0, 0, 0, 0.06);

          transition:
            transform 0.45s ease,
            box-shadow 0.45s ease,
            border 0.45s ease;
          position: relative;
          overflow: hidden;
        }

        /* GRADIENT EDGE GLOW */
        .ultra-card::before {
          content: "";
          position: absolute;
          inset: 0;
          border-radius: 20px;
          padding: 1px;
          background: linear-gradient(120deg,
              transparent,
              rgba(199, 90, 28, 0.6),
              transparent);
          opacity: 0;
          transition: opacity 0.45s ease;
        }

        /* HOVER */
        .ultra-card:hover {
          transform: translateY(-14px);
          box-shadow:
            0 40px 90px rgba(0, 0, 0, 0.14);
        }

        .ultra-card:hover::before {
          opacity: 1;
        }

        /* ICON ORB */
        .icon-orb {
          width: 64px;
          height: 64px;
          border-radius: 50%;
          background:
            radial-gradient(circle at 30% 30%, #fff, #f1f1f1);
          box-shadow:
            inset 0 0 0 1px rgba(0, 0, 0, 0.08),
            0 12px 30px rgba(0, 0, 0, 0.12);

          display: flex;
          align-items: center;
          justify-content: center;
          font-size: 2rem;
          margin-bottom: 22px;
        }

        /* TITLE */
        .ultra-card h5 {
          font-size: 1.15rem;
          font-weight: 800;
          color: #111;
          margin-bottom: 12px;
        }

        /* TEXT */
        .ultra-card p {
          font-size: 0.95rem;
          line-height: 1.65;
          color: #555;
        }

        /* RESPONSIVE */
        @media (max-width: 768px) {
          .ultra-card {
            padding: 36px 24px;
          }
        }
      </style>
      <section class="premium-gallery-section">
        <div class="container">

          <h3 class="rp_heading text-center mb-4">
            Our Packaging Excellence
          </h3>
          <p class="packet_360_sub_heading text-center mb-5">
            Crafted solutions designed for protection, performance, and precision
          </p>

          <div class="gallery-wrap">
            @foreach($latestGallery as $index => $image)
              <div class="gallery-item" style="background-image:url('{{ asset($image->image) }}')">

                <div class="gallery-overlay">
                  <span>{{ $image->title ?? 'Packaging Excellence' }}</span>
                </div>

              </div>
            @endforeach
          </div>


        </div>
      </section>
      <style>
        /* SECTION */
        .premium-gallery-section {
          /* background: linear-gradient(180deg, #ffffff 0%, #f6f8fb 100%); */
          padding: 80px 0;
        }

        /* GALLERY WRAP */
        .gallery-wrap {
          display: flex;
          width: 100%;
          height: 52vh;
          /* reduced from 65vh */
          min-height: 420px;
          /* prevents too small on large screens */
          border-radius: 22px;
          overflow: hidden;
          /* box-shadow: 0 30px 80px rgba(0, 0, 0, 0.15); */
        }


        /* ITEM */
        .gallery-item {
          flex: 1;
          position: relative;
          background-position: center;
          background-size: cover;
          transition: flex 0.8s cubic-bezier(.4, 0, .2, 1);
          cursor: pointer;
        }

        /* EXPAND ON HOVER */
        .gallery-item:hover {
          flex: 6;
        }

        /* DARK GLASS OVERLAY */
        .gallery-overlay {
          position: absolute;
          inset: 0;
          background: linear-gradient(to top,
              rgba(0, 0, 0, 0.65),
              rgba(0, 0, 0, 0.15));
          display: flex;
          align-items: flex-end;
          padding: 30px;
          opacity: 0;
          transition: opacity 0.4s ease;
        }

        .gallery-item:hover .gallery-overlay {
          opacity: 1;
        }

        /* TEXT */
        .gallery-overlay span {
          color: #fff;
          font-size: 1.2rem;
          font-weight: 600;
          letter-spacing: 0.5px;
        }



        @media (max-width: 992px) {

          .gallery-wrap {
            flex-direction: column;
            height: auto;
          }

          .gallery-item {
            flex: none;
            /* 🔥 IMPORTANT */
            width: 100%;
            height: 260px;
            /* give image space */
          }

          .gallery-item:hover {
            flex: none;
            /* kill hover effect */
          }

          .gallery-overlay {
            opacity: 1;
          }
        }
      </style>


      <section class="container py-5 services-section">
        <h2 class="rp_heading text-center mb-3">✨ Why Choose Our Services</h2>
        <p class="text-center text-muted mb-5">
          We deliver excellence with innovation, commitment, and trust.
        </p>

        <div class="row g-4 justify-content-center">
          <!-- Card 1 -->
          <div class="col-md-6 col-lg-4">
            <div class="service-card text-center p-4">
              <div class="icon-box-1 mx-auto mb-3">
                <i class="fas fa-user-cog"></i>
              </div>
              <h5 class="fw-bold mb-3">Technical Support</h5>
              <p class="text-muted">
                Our 24/7 technical team is ready to solve your challenges with highly skilled engineers and IT experts.
              </p>
            </div>
          </div>

          <!-- Card 2 -->
          <div class="col-md-6 col-lg-4">
            <div class="service-card text-center p-4">
              <div class="icon-box-1 mx-auto mb-3">
                <i class="fa-solid fa-star"></i>
              </div>
              <h5 class="fw-bold mb-3">Committed to Quality</h5>
              <p class="text-muted">
                Every project meets international quality standards to ensure long-term reliability and success.
              </p>
            </div>
          </div>

          <!-- Card 3 -->
          <div class="col-md-6 col-lg-4">
            <div class="service-card text-center p-4">
              <div class="icon-box-1 mx-auto mb-3">
                <i class="fa-regular fa-folder-open"></i>
              </div>
              <h5 class="fw-bold mb-3">Complete IT Solutions</h5>
              <p class="text-muted">
                We provide end-to-end digital solutions designed to streamline your business and drive growth.
              </p>
            </div>
          </div>
        </div>
      </section>

      <style>
        .services-section {
          background-color: #f3eff0;
        }

        /* Card layout */
        .service-card {
          background: #fff;
          border: 1px solid #dcdcdc;
          border-radius: 10px;
          height: 100%;
          text-align: center;
        }

        /* Icon circle */
        .icon-box-1 {
          background: #ffffff;
          color: #0f5132;
          border: 1px solid #0f5132;
          border-radius: 50%;
          width: 70px;
          height: 70px;
          display: flex;
          align-items: center;
          justify-content: center;
          font-size: 1.8rem;
        }

        /* Titles */
        .service-card h5 {
          color: #222;
          font-weight: 700;
          font-size: 1.1rem;
          margin-bottom: 0.75rem;
        }

        /* Paragraphs */
        .service-card p {
          font-size: 0.95rem;
          line-height: 1.6;
          color: #555;
          max-width: 90%;
          margin: 0 auto;
          word-wrap: break-word;
          white-space: normal;
        }

        .icon-box-1 i {
          font-size: 48px;
          /* margin-bottom: 20px; */
          display: inline-block;
        }

        /* Responsive adjustments */
        @media (max-width: 768px) {
          .icon-box-1 {
            width: 55px;
            height: 55px;
            font-size: 1.4rem;
          }

          .service-card h5 {
            font-size: 1rem;
          }

          .service-card p {
            font-size: 0.9rem;
          }
        }
      </style>


      <style>
        .tech-stack-section {
          background-color: #fff;
        }

        /* Grid Layout */
        .tech-grid {
          display: grid;
          grid-template-columns: repeat(auto-fit, minmax(160px, 1fr));
          gap: 20px;
          justify-content: center;
        }

        /* Each Tech Box */
        .tech-item {
          background-color: #fff8f6;
          /* Light pastel tone */
          border: 1px solid #f1f1f1;
          border-radius: 6px;
          padding: 25px 15px;
          text-align: center;
          height: 150px;
          display: flex;
          flex-direction: column;
          align-items: center;
          justify-content: center;
          transition: background-color 0.3s ease, border-color 0.3s ease;
        }

        /* Hover effect - shade clears */
        .tech-item:hover {
          background-color: #ffffff;
          border-color: #e0e0e0;
        }

        /* Logo */
        .tech-logo {
          max-height: 55px;
          width: auto;
          object-fit: contain;
          margin-bottom: 10px;
          transition: transform 0.3s ease;
        }

        /* Optional: Tiny scale effect for refinement */
        .tech-item:hover .tech-logo {
          transform: scale(1.03);
        }

        /* Name */
        .tech-name {
          font-size: 0.95rem;
          font-weight: 600;
          color: #1a1a1a;
          margin: 0;
        }

        /* Responsive */
        @media (max-width: 768px) {
          .tech-item {
            height: 120px;
            padding: 15px;
          }

          .tech-logo {
            max-height: 40px;
          }

          .tech-name {
            font-size: 0.85rem;
          }
        }
      </style>


      <section class="partners-glass-section" data-aos="fade-up" data-aos-duration="1200">
        <div class="container text-center mb-5">
          <h3 class="rp_heading">Our Partners</h3>
          <p class="packet_360_sub_heading">
            Trusted by innovative brands shaping the future
          </p>
        </div>

        <div class="glass-marquee">
          <div class="glass-track">

            {{-- Loop 1 --}}
            @foreach ($partners as $partner)
              <div class="glass-card">
                <img src="{{ asset('media/partners/' . $partner->image) }}" alt="{{ $partner->name }}">
              </div>
            @endforeach

            {{-- Loop 2 (duplicate for seamless motion) --}}
            @foreach ($partners as $partner)
              <div class="glass-card">
                <img src="{{ asset('media/partners/' . $partner->image) }}" alt="{{ $partner->name }}">
              </div>
            @endforeach

          </div>
        </div>
      </section>
      <style>
        /* SECTION */
        .partners-glass-section {
          background: linear-gradient(180deg, #f4eff0 0%, #f4eff0 100%);
          padding: 90px 0 70px;
          overflow: hidden;
        }

        /* MARQUEE */
        .glass-marquee {
          width: 100%;
          overflow: hidden;
          position: relative;
        }

        /* TRACK */
        .glass-track {
          display: flex;
          gap: 50px;
          width: max-content;
          padding: 10px 0;
          animation: glassScroll 40s linear infinite;
        }

        /* Pause on hover */
        .glass-marquee:hover .glass-track {
          animation-play-state: paused;
        }

        /* GLASS CARD */
        .glass-card {
          min-width: 190px;
          height: 115px;
          border-radius: 18px;

          background: rgba(255, 255, 255, 0.55);
          backdrop-filter: blur(14px);
          -webkit-backdrop-filter: blur(14px);

          box-shadow:
            0 20px 45px rgba(0, 0, 0, 0.08),
            inset 0 0 0 1px rgba(255, 255, 255, 0.35);

          display: flex;
          align-items: center;
          justify-content: center;

          transition:
            transform 0.45s ease,
            box-shadow 0.45s ease,
            background 0.45s ease;
        }

        /* LOGO */
        .glass-card img {
          max-width: 120px;
          max-height: 60px;
          object-fit: contain;
          filter: grayscale(100%) opacity(0.65);
          transition: all 0.45s ease;
        }

        /* HOVER EFFECT */
        .glass-card:hover {
          transform: translateY(-10px) scale(1.04);
          background: rgba(255, 255, 255, 0.75);
          box-shadow:
            0 30px 70px rgba(0, 0, 0, 0.18),
            inset 0 0 0 1px rgba(255, 255, 255, 0.45);
        }

        .glass-card:hover img {
          filter: grayscale(0%) opacity(1);
          transform: scale(1.08);
        }

        /* ANIMATION */
        @keyframes glassScroll {
          0% {
            transform: translateX(0);
          }

          100% {
            transform: translateX(-50%);
          }
        }

        /* RESPONSIVE */
        @media (max-width: 992px) {
          .glass-track {
            gap: 36px;
            animation-duration: 30s;
          }

          .glass-card {
            min-width: 155px;
            height: 95px;
          }

          .glass-card img {
            max-width: 95px;
            max-height: 48px;
          }
        }

        @media (max-width: 576px) {
          .glass-track {
            gap: 26px;
            animation-duration: 24s;
          }

          .glass-card {
            min-width: 135px;
            height: 85px;
            border-radius: 14px;
          }
        }
      </style>

      <div class="about packet_360-section bg-white" data-aos="fade-right" data-aos-duration="1000">
        <div class="container">
          <div class="text-center mb-5">
            <h3 class="rp_heading">Testimonials from Our Respected Clients</h3>
            <p class="packet_360_sub_heading">Trusted by leading brands, we deliver exceptional software solutions that
              drive results.</p>
          </div>
          <div class="unique-testimonial-carousel owl-carousel owl-theme">
            @foreach ($reviews as $review)
              <div class="item" data-aos="fade-up" data-aos-duration="1000">
                <div class="unique-testimonial-block d-flex flex-column justify-content-between">
                  <span class="alt-font quote">“</span>
                  <p class="review-text">{!! $review->text !!}</p>
                  <div class="d-flex align-items-center justify-content-center author-info">
                    <img class="img-fluid rounded-circle me-3" src="{{ asset('media/review/' . $review->image) }}"
                      alt="{{ $review->author }}" style="width: 50px; height: 50px;">
                    <div>
                      <h6 class="mb-0 font-weight-bold">{{ $review->author }}</h6>
                      <small>{{ $review->role }}</small>
                      @if ($review->video_url)
                        @php
                          $embedUrl = str_replace(['youtu.be/', 'watch?v='], 'www.youtube.com/embed/', $review->video_url);
                        @endphp
                        <i class="fa fa-play-circle play-icon-center" onclick="playReviewVideo('{{ $embedUrl }}')"></i>
                      @endif
                    </div>
                  </div>
                </div>
              </div>
            @endforeach
          </div>
        </div>
      </div>

      <!-- Video Modal -->
      <div class="modal fade" id="reviewVideoModal" tabindex="-1" role="dialog" aria-labelledby="reviewVideoModalLabel"
        aria-hidden="true">
        <div class="modal-dialog modal-lg" role="document">
          <div class="modal-content">
            <div class="text-center">
              <iframe id="reviewVideoIframe" width="100%" height="500" frameborder="0"
                allow="accelerometer; autoplay; clipboard-write; encrypted-media; gyroscope; picture-in-picture"
                allowfullscreen></iframe>
            </div>
          </div>
        </div>
      </div>

      <script src="https://cdnjs.cloudflare.com/ajax/libs/jquery/3.5.1/jquery.min.js"></script>
      <script src="https://cdnjs.cloudflare.com/ajax/libs/aos/2.3.4/aos.js"></script>
      <script>
        AOS.init();

        // Function to play video in the modal
        function playReviewVideo(videoUrl) {
          const reviewVideoIframe = document.getElementById('reviewVideoIframe');
          reviewVideoIframe.src = `${videoUrl}?autoplay=1&rel=0`;
          $('#reviewVideoModal').modal('show');

          $('#reviewVideoModal').on('hidden.bs.modal', function () {
            reviewVideoIframe.src = '';
          });
        }

        // Initialize the Owl Carousel for testimonials
        $(document).ready(function () {
          $(".unique-testimonial-carousel").owlCarousel({
            loop: true,
            margin: 20,
            nav: false,
            center: true,
            items: 1,
            dots: true,
            autoplay: true,
            autoplayTimeout: 4000,
            smartSpeed: 800,
            responsive: {
              0: { items: 1 },
              600: { items: 2 },
              1000: { items: 3 }
            }
          });
        });
      </script>


      <section class="industries-section py-5">
        <div class="container text-center">
          <h3 class="rp_heading fw-bold mb-3">Who We Work With</h3>
          <p class="packet_360_sub_heading text-muted mb-5">
            Next Olio IT delivers innovative software solutions across diverse industries
          </p>

          <div class="row g-4 justify-content-center">
            <!-- Industry Cards -->
            @php
              $industries = [
                ['icon' => 'fa-university', 'color' => 'text-dark', 'name' => 'Banking'],
                ['icon' => 'fa-shopping-cart', 'color' => 'text-dark', 'name' => 'E-commerce'],
                ['icon' => 'fa-network-wired', 'color' => 'text-dark', 'name' => 'Telecom'],
                ['icon' => 'fa-city', 'color' => 'text-dark', 'name' => 'Real Estate'],
                ['icon' => 'fa-laptop-code', 'color' => 'text-dark', 'name' => 'Software'],
                ['icon' => 'fa-heartbeat', 'color' => 'text-dark', 'name' => 'Healthcare'],
                ['icon' => 'fa-utensils', 'color' => 'text-dark', 'name' => 'Food '],
                ['icon' => 'fa-music', 'color' => 'text-dark', 'name' => 'Music'],
                ['icon' => 'fa-tv', 'color' => 'text-dark', 'name' => 'Media'],
                ['icon' => 'fa-graduation-cap', 'color' => 'text-dark', 'name' => 'Education'],
                ['icon' => 'fa-plane-departure', 'color' => 'text-dark', 'name' => 'Travel'],
                ['icon' => 'fa-store', 'color' => 'text-dark', 'name' => 'Retail'],
                ['icon' => 'fa-car', 'color' => 'text-dark', 'name' => 'Automotive'],
                ['icon' => 'fa-robot', 'color' => 'text-dark', 'name' => 'AI & Robotics'],
                ['icon' => 'fa-gamepad', 'color' => 'text-dark', 'name' => 'Gaming'],
                ['icon' => 'fa-broadcast-tower', 'color' => 'text-dark', 'name' => 'Broadcasting'],
                ['icon' => 'fa-solar-panel', 'color' => 'text-dark', 'name' => 'Energy'],
                ['icon' => 'fa-truck', 'color' => 'text-dark', 'name' => 'Logistics'],
                ['icon' => 'fa-shield-alt', 'color' => 'text-dark', 'name' => 'Cybersecurity'],
                ['icon' => 'fa-hand-holding-medical', 'color' => 'text-dark', 'name' => 'Pharma'],
                ['icon' => 'fa-gavel', 'color' => 'text-dark', 'name' => 'Legal'],
                ['icon' => 'fa-vr-cardboard', 'color' => 'text-dark', 'name' => 'AR/VR'],
                ['icon' => 'fa-satellite', 'color' => 'text-dark', 'name' => 'Space Tech'],
              ];
            @endphp

            @foreach($industries as $industry)
              <div class="col-lg-2 col-md-3 col-sm-4 col-6">
                <div class="industry-card shadow-lg h-100">
                  <i class="fas {{ $industry['icon'] }} industry-icon {{ $industry['color'] }}"></i>
                  <p class="mt-2 fw-semibold">{{ $industry['name'] }}</p>
                </div>
              </div>
            @endforeach
          </div>
        </div>
      </section>






    </div>

    {{-- <section class="latest-blogs py-5 ">
      <div class="container">
        <div class="text-center mb-5">
          <h2 class="rp_heading fw-bold">Latest Article</h2>
          <p class="packet_360_sub_heading text-muted">Stay updated with our insights and news</p>
        </div>

        <div class="row g-4">
          @foreach($blogs->take(3) as $blog)
          <div class="col-lg-4 col-md-6">
            <div class="blog-card shadow-sm h-100">
              <!-- Blog Image -->
              <div class="blog-card-img">
                <a href="{{ route('frontend.blogs.show', $blog->slug) }}">
                  <img src="{{ asset('media/blogs/' . $blog->image) }}" alt="{{ $blog->title }}">
                </a>
              </div>

              <!-- Blog Content -->
              <div class="p-3">
                <span class="badge bg-success text-white mb-2">{{ $blog->category->name }}</span>
                <h5 class="fw-semibold">
                  <a href="{{ route('frontend.blogs.show', $blog->slug) }}" class="blog-title-link">
                    {{ Str::limit($blog->title, 60) }}
                  </a>
                </h5>
                <p class="text-muted small mb-2">
                  <i class="fas fa-calendar-alt"></i> {{ $blog->created_at->format('M d, Y') }}
                </p>
                <p class="mb-3">{{ Str::limit(strip_tags($blog->content), 100, '...') }}</p>
                <a href="{{ route('frontend.blogs.show', $blog->slug) }}" class="btn btn-sm btn-outline-primary">
                  Read More →
                </a>
              </div>
            </div>
          </div>
          @endforeach
        </div>

        <!-- View All Blogs Button -->
        <div class="text-center mt-4">
          <a href="{{ route('frontend.blog') }}" class="btn butn btn-primary">
            View All Blogs
          </a>
        </div>
      </div>
    </section> --}}

@endsection