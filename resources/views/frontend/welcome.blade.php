@extends('frontend.app')
@section('title', 'Welcome to Ambala IT')
@section('content')
 <div class=" main-wrapper bg-white">
    <div class="position-relative min-vh-100 d-flex align-items-center justify-content-center text-center bg-gradient" style="background: linear-gradient(135deg, #0d47a1, #1976d2, #42a5f5); overflow:hidden;">

    <!-- Floating animated shapes -->
    <div class="position-absolute top-0 start-0 bg-info rounded-circle opacity-25" style="width:200px; height:200px; animation: float 6s ease-in-out infinite;"></div>
    <div class="position-absolute bottom-0 end-0 bg-primary rounded-circle opacity-25" style="width:300px; height:300px; animation: float 8s ease-in-out infinite;"></div>

    <div class="container text-white position-relative">
        <h1 class="display-3 fw-bold mb-3 animate__animated animate__fadeInDown">
<h1 class="display-3 fw-bold mb-3 rp_heading_home text-animation">
  <span>W</span><span>e</span><span>l</span><span>c</span><span>o</span><span>m</span><span>e</span>
  <span>&nbsp;</span>
  <span>t</span><span>o</span>
  <span>&nbsp;</span>
  <span>N</span><span>e</span><span>x</span><span>t</span><span>O</span><span>l</span><span>i</span><span>o</span>
  <span>&nbsp;</span>
  <span>I</span><span>T</span>
</h1>

<canvas id="particles"></canvas>

@section('scripts')
<script src="https://cdnjs.cloudflare.com/ajax/libs/gsap/3.12.2/gsap.min.js"></script>
<script>
document.addEventListener("DOMContentLoaded", () => {
  const letters = document.querySelectorAll(".text-animation span");
  gsap.set(".text-animation", { perspective: 1200 });

  // Initial scatter
  gsap.set(letters, {
    x: () => gsap.utils.random(-800, 800),
    y: () => gsap.utils.random(-500, 500),
    z: () => gsap.utils.random(-600, 600),
    rotationX: () => gsap.utils.random(-1080, 1080),
    rotationY: () => gsap.utils.random(-1080, 1080),
    rotationZ: () => gsap.utils.random(-1080, 1080),
    scale: 0,
    opacity: 0
  });

  const tl = gsap.timeline({
    repeat: -1,
    repeatDelay: 1.5,
    yoyo: true
  });

  // Animate letters regrouping
  tl.to(letters, {
    x: 0,
    y: 0,
    z: 0,
    scale: 1,
    opacity: 1,
    rotationX: 0,
    rotationY: 0,
    rotationZ: 0,
    ease: "back.out(2)", 
    duration: 1.2,
    stagger: {
      amount: 1.5,
      from: "center",
      grid: "auto"
    }
  });

  // Glow + flicker pulse
  tl.to(letters, {
    textShadow: "0 0 20px #5677965c, 0 0 40px #5677965c",
    color: "white",
    duration: 0.3,
    stagger: {
      amount: 1,
      from: "edges"
    },
    repeat: 2,
    yoyo: true
  }, "-=1");

  // Hover → bullet-time effect
  const heading = document.querySelector(".text-animation");
  heading.addEventListener("mouseenter", () => tl.timeScale(0.2));
  heading.addEventListener("mouseleave", () => tl.timeScale(1));

  // Particle system
  const canvas = document.getElementById("particles");
  const ctx = canvas.getContext("2d");
  canvas.width = window.innerWidth;
  canvas.height = window.innerHeight;
  let particles = [];

  function Particle(x, y) {
    this.x = x;
    this.y = y;
    this.size = Math.random() * 3 + 1;
    this.speedX = gsap.utils.random(-2, 2);
    this.speedY = gsap.utils.random(-2, 2);
    this.alpha = 1;
  }

  Particle.prototype.update = function() {
    this.x += this.speedX;
    this.y += this.speedY;
    this.alpha -= 0.02;
  };

  Particle.prototype.draw = function() {
    ctx.fillStyle = `rgba(66,165,245,${this.alpha})`;
    ctx.beginPath();
    ctx.arc(this.x, this.y, this.size, 0, Math.PI * 2);
    ctx.fill();
  };

  function handleParticles() {
    ctx.clearRect(0,0,canvas.width,canvas.height);
    particles.forEach((p, i) => {
      p.update();
      p.draw();
      if (p.alpha <= 0) particles.splice(i, 1);
    });
    requestAnimationFrame(handleParticles);
  }

  // Trigger particle burst when regroup happens
  tl.eventCallback("onComplete", () => {
    const rect = heading.getBoundingClientRect();
    const centerX = rect.left + rect.width / 2;
    const centerY = rect.top + rect.height / 2;
    for (let i = 0; i < 80; i++) {
      particles.push(new Particle(centerX, centerY));
    }
  });

  handleParticles();
});
</script>
@endsection

<style>
.text-animation {
  display: inline-block;
  perspective: 1200px;
  position: relative;
  z-index: 2;
}
.text-animation span {
  display: inline-block;
  font-size: clamp(2rem, 6vw, 5rem);
  font-weight: 900;
    background-image: linear-gradient(-225deg, #0f4c84 0%, #05ac4e 29%, #0f4c84 67%, rgb(128 130 133) 100%);
  background-size: 300% 300%;
  -webkit-background-clip: text;
  -webkit-text-fill-color: transparent;
  animation: gradientShift 5s ease infinite;
}
@keyframes gradientShift {
  0% { background-position: 0% 50%; }
  50% { background-position: 100% 50%; }
  100% { background-position: 0% 50%; }
}
canvas#particles {
  position: fixed;
  top: 0;
  left: 0;
  z-index: 1;
  pointer-events: none;
}

</style>
        </h1>
        <p class="d-flex justify-content-center lead mb-4 animate__animated animate__fadeInUp">
            Driving Innovation with Smart IT Solutions, Software Development & Digital Growth
        </p>

        <!-- CTA Buttons -->
        <div class="d-flex flex-column flex-sm-row gap-3 justify-content-center animate__animated animate__fadeInUp">
            <a href="{{ route('frontend.contract_us') }}" class="btn butn btn-outline-light btn-lg fw-semibold shadow-lg">
                📩 Contact Us
            </a>
        </div>
    </div>

    <!-- Floating tech icons -->
    <div class="position-absolute top-50 start-0 translate-middle-y text-info opacity-50 display-3" style="animation: spin-slow 20s linear infinite;">⚙️</div>
    <div class="position-absolute bottom-25 end-0 text-white opacity-50 display-4" style="animation: bounce 3s infinite;">💻</div>
    <div class="position-absolute top-25 end-25 text-light opacity-50 display-3" style="animation: pulse 2s infinite;">🌐</div>
    </div>

        <div class="container">
           
                <!-- About Section -->
                <div class="about top ambala-section " data-aos="fade-up" data-aos-duration="1000">
                    <div>
                        <div class="row align-items-center">
                
                            <!-- Text Column -->
                            <div class="col-lg-6 col-md-12 font">
                                <div>
                                    <div class="wow fadeInUp" data-wow-delay=".1s">
                                        {{-- <span class="custom_heading">About Ambala IT</span> --}}
                                    </div>
                                    <h3 class="rp_heading text-nowrap" style="text-align: left !important;">Why Choose us</h3>
                                    <!-- Check if 'about_text' is available -->
                                    @if (!empty($aboutContent) && !empty($aboutContent->about_text))
                                        <div class="rp_paragraph">
                                            {!! $aboutContent->about_text !!}
                                        </div>
                                    @else
                                        <div class="ambala_paragraph">
                                            <p class="ambala_paragraph mb-4">
                                                No content available at the moment.
                                            </p>
                                        </div>
                                    @endif
                                </div>
                            </div>
                
                            <!-- Image Column -->
                            <div class="image-column col-md-6 col-sm-12">
                                <div class="inner-column parallax-image">
                                    <div class="image">
                                        <img src="{{ asset('/img/home/Untitled design (2).png') }}" alt="About Us Image" class="about-img spinning-image">
                                    </div>
                                </div>
                            </div>
                         
                        </div>
                    </div>
                </div>
                <script>
                    document.addEventListener('DOMContentLoaded', function () {
                   const observerOptions = {
                       threshold: 0.1
                   };
               
                   const fadeInObserver = new IntersectionObserver((entries) => {
                       entries.forEach(entry => {
                           if (entry.isIntersecting) {
                               entry.target.classList.add('visible');
                           } else {
                               entry.target.classList.remove('visible');
                           }
                       });
                   }, observerOptions);
               
                   const contentColumn = document.querySelector('.fade-in-left');
                   const imageColumn = document.querySelector('.parallax-image');
               
                   if (contentColumn) {
                       fadeInObserver.observe(contentColumn);
                   }
               
                   if (imageColumn) {
                       fadeInObserver.observe(imageColumn);
                   }
               
                   // Parallax effect for the image
                   window.addEventListener('scroll', function () {
                       const scrollY = window.scrollY || window.pageYOffset;
                       const image = document.querySelector('.parallax-image img');
               
                       if (image) {
                           const parallaxFactor = 0.1; // Adjust this to make the effect stronger or weaker.
                           image.style.transform = `translateY(${scrollY * parallaxFactor}px)`;
                       }
                   });
                   });
                </script>
<section class="products-section py-5">
    <div class="container text-center">
        <h3 class="rp_heading fw-bold mb-4 ">🚀 Explore Our Services</h3>
        <p class="ambala_sub_heading text-muted mb-5">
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
</section>


     <section class="container pt-5 pb-5 services-section">
    <h2 class="rp_heading text-center mb-4 animate__animated animate__fadeInDown">
        ✨ Why Choose Our Services
    </h2>
    <p class="text-center text-muted mb-5 animate__animated animate__fadeInUp">
        We deliver excellence with innovation, commitment, and trust.
    </p>

    <div class="row g-4">
        <!-- Card 1 -->
        <div class="col-lg-4 col-sm-6 fade-in fade-in-left">
            <div class="service-card text-center p-4 shadow-lg">
                <div class="icon-wrapper parallax-icon bg-gradient">
                    <i class="fas fa-user-cog"></i>
                </div>
                <div class="card-body mt-4">
                    <h3 class="card-title">Technical Support</h3>
                    <p>
                        Our 24/7 technical team is ready to solve your problems with 
                        highly skilled engineers, consultants, and IT experts.
                    </p>
                </div>
            </div>
        </div>

        <!-- Card 2 -->
        <div class="col-lg-4 col-sm-6 fade-in fade-in-down">
            <div class="service-card text-center p-4 shadow-lg">
                <div class="icon-wrapper parallax-icon bg-gradient">
                    <i class="fa-solid fa-star"></i>
                </div>
                <div class="card-body mt-4">
                    <h3 class="card-title">Committed to Quality</h3>
                    <p>
                        We ensure top-notch quality in every project, 
                        maintaining global standards for your success.
                    </p>
                </div>
            </div>
        </div>

        <!-- Card 3 -->
        <div class="col-lg-4 col-sm-6 fade-in fade-in-right">
            <div class="service-card text-center p-4 shadow-lg">
                <div class="icon-wrapper parallax-icon bg-gradient">
                    <i class="fa-regular fa-folder-open"></i>
                </div>
                <div class="card-body mt-4">
                    <h3 class="card-title">2 in 1</h3>
                    <p>
                        We don’t just sell products, we deliver 
                        **end-to-end IT solutions** tailored to your needs.
                    </p>
                </div>
            </div>
        </div>
    </div>
</section>

            <!-- partner-->
            <style>
                    /* Section Styling */
                    .main-section {
                        overflow: hidden;
                        background-color: #f7f7f7;
                        padding: 50px 0;
                        position: relative;
                    }
            
                    .rp_heading {
                        font-size: 2rem;
                        font-weight: bold;
                        color: #4CAF50; /* Green for heading */
                    }
            
                    .ambala_sub_heading {
                        font-size: 1rem;
                        color: #555;
                    }
            
                    /* Continuous Scrolling Effect */
                    .partners {
                        overflow: hidden;
                        white-space: nowrap;
                        position: relative;
                    }
            
                    .partners-row {
                        display: inline-flex;
                        animation: scroll-left 20s linear infinite;
                    }
            
                    /* Keyframes for the scrolling effect */
                    @keyframes scroll-left {
                        0% {
                            transform: translateX(0);
                        }
                        100% {
                            transform: translateX(-50%);
                        }
                    }
            
                    /* Client card styling */
                    .client-card {
                        width: 150px;
                        height: auto;
                        margin: 0 15px;
                        display: flex;
                        align-items: center;
                        justify-content: center;
                        overflow: hidden;
                        transition: transform 0.3s ease;
                    }
            
                    .client-card img {
                        max-width: 100%;
                        height: auto;
                        transition: transform 0.3s ease;
                    }
            
                    /* Zoom effect on hover */
                    .client-card:hover img {
                        transform: scale(1.2);
                    }
            
                    /* Pause animation on hover */
                    .partners-row:hover {
                        animation-play-state: paused;
                    }
            </style>
            <div class="main-section ambala-section bg-white" data-aos="fade-left" data-aos-duration="1000">
                <div>
                    <div class="text-center mb-5">
                        <h3 class="rp_heading">Our Partners</h3>
                        <p class="ambala_sub_heading">Our trusted partner in driving innovation with cutting-edge customized software solutions.</p>
                    </div>
                    <div class="partners">
                        <div class="partners-row">
                            <!-- First Set of Partner Logos -->
                            @foreach ($partners as $partner)
                                <div class="client-card">
                                    <img src="{{ asset('media/partners/' . $partner->image) }}" alt="{{ $partner->name }}">
                                </div>
                            @endforeach
                            <!-- Duplicate Set for Seamless Scrolling -->
                            @foreach ($partners as $partner)
                                <div class="client-card">
                                    <img src="{{ asset('media/partners/' . $partner->image) }}" alt="{{ $partner->name }}">
                                </div>
                            @endforeach
                        </div>
                    </div>
                </div>
            </div>
            <!-- revirew-->
            <style>
                    /* Styling the Testimonial Section */
                    .about {
                        padding: 50px 0;
                        overflow: hidden;
                    }
            
                    .rp_heading {
                        font-size: 2.5rem;
                        font-weight: bold;
                        color: #4CAF50; /* Green heading */
                    }
            
                    .ambala_sub_heading {
                        font-size: 1.1rem;
                        color: #666;
                        margin-bottom: 2rem;
                    }
            
                    /* Carousel styling */
                    .unique-testimonial-carousel .item {
                        display: flex;
                        justify-content: center;
                        align-items: center;
                        padding: 20px;
                    }
            
                    .unique-testimonial-block {
                        max-width: 600px;
                        background-color: #fff;
                        border-radius: 15px;
                        box-shadow: 0 4px 10px rgba(0, 0, 0, 0.1);
                        padding: 30px;
                        position: relative;
                        overflow: hidden;
                        transition: transform 0.3s;
                        z-index: 1;
                    }
            
                    .unique-testimonial-block:hover {
                        transform: scale(1.05);
                        box-shadow: 0 8px 20px rgba(0, 0, 0, 0.15);
                    }
            
                    .quote {
                        font-size: 3rem;
                        color: #4CAF50;
                        position: absolute;
                        top: 10px;
                        left: 20px;
                        opacity: 0.1;
                        z-index: -1;
                    }
            
                    .review-text {
                        font-size: 1rem;
                        color: #333;
                        margin-bottom: 20px;
                        line-height: 1.6;
                    }
            
                    .author-info h6 {
                        margin: 0;
                        font-weight: bold;
                    }
            
                    .author-info small {
                        color: #777;
                    }
            
                    /* Play button styling */
                    .play-icon-center {
                        cursor: pointer;
                        color: #FF0000;
                        font-size: 1.4rem;
                        margin-left: 10px;
                        transition: transform 0.3s;
                    }
            
                    .play-icon-center:hover {
                        transform: scale(1.2);
                    }
            
                    /* Parallax effect */
                    .about {
                        background-attachment: fixed;
                        background-size: cover;
                    }
            
                    /* Animation effects */
                    [data-aos="fade-right"] {
                        transform: translateX(-50px);
                        opacity: 0;
                        transition: all 1s ease;
                    }
            
                    [data-aos="fade-right"].aos-animate {
                        transform: translateX(0);
                        opacity: 1;
                    }
            </style> 
            <div class="about ambala-section bg-white" data-aos="fade-right" data-aos-duration="1000">
                <div class="container">
                    <div class="text-center mb-5">
                        <h3 class="rp_heading">Testimonials from Our Respected Clients</h3>
                        <p class="ambala_sub_heading">Trusted by leading brands, we deliver exceptional software solutions that drive results.</p>
                    </div>
                    <div class="unique-testimonial-carousel owl-carousel owl-theme">
                        @foreach ($reviews as $review)
                            <div class="item" data-aos="fade-up" data-aos-duration="1000">
                                <div class="unique-testimonial-block d-flex flex-column justify-content-between">
                                    <span class="alt-font quote">“</span>
                                    <p class="review-text">{!! $review->text !!}</p>
                                    <div class="d-flex align-items-center justify-content-center author-info">
                                        <img class="img-fluid rounded-circle me-3"
                                             src="{{ asset('media/review/' . $review->image) }}"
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
            <div class="modal fade" id="reviewVideoModal" tabindex="-1" role="dialog" aria-labelledby="reviewVideoModalLabel" aria-hidden="true">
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
        <h3 class="rp_heading fw-bold mb-3">🌍 Industries We Serve</h3>
        <p class="ambala_sub_heading text-muted mb-5">
            Next Olio IT delivers innovative software solutions across diverse industries
        </p>

        <div class="row g-4 justify-content-center">
            <!-- Industry Cards -->
            @php
                $industries = [
                    ['icon'=>'fa-university','color'=>'text-primary','name'=>'Banking'],
                    ['icon'=>'fa-shopping-cart','color'=>'text-success','name'=>'E-commerce'],
                    ['icon'=>'fa-network-wired','color'=>'text-info','name'=>'Telecom'],
                    ['icon'=>'fa-city','color'=>'text-warning','name'=>'Real Estate'],
                    ['icon'=>'fa-laptop-code','color'=>'text-danger','name'=>'Software'],
                    ['icon'=>'fa-heartbeat','color'=>'text-pink','name'=>'Healthcare'],
                    ['icon'=>'fa-utensils','color'=>'text-orange','name'=>'Food '],
                    ['icon'=>'fa-music','color'=>'text-purple','name'=>'Music'],
                    ['icon'=>'fa-tv','color'=>'text-secondary','name'=>'Media'],
                    ['icon'=>'fa-graduation-cap','color'=>'text-primary','name'=>'Education'],
                    ['icon'=>'fa-plane-departure','color'=>'text-info','name'=>'Travel'],
                    ['icon'=>'fa-store','color'=>'text-success','name'=>'Retail'],
                    ['icon'=>'fa-car','color'=>'text-danger','name'=>'Automotive'],
                    ['icon'=>'fa-robot','color'=>'text-warning','name'=>'AI & Robotics'],
                    ['icon'=>'fa-gamepad','color'=>'text-purple','name'=>'Gaming'],
                    ['icon'=>'fa-broadcast-tower','color'=>'text-info','name'=>'Broadcasting'],
                    ['icon'=>'fa-solar-panel','color'=>'text-success','name'=>'Energy'],
                    ['icon'=>'fa-truck','color'=>'text-orange','name'=>'Logistics'],
                    ['icon'=>'fa-shield-alt','color'=>'text-primary','name'=>'Cybersecurity'],
                    ['icon'=>'fa-hand-holding-medical','color'=>'text-danger','name'=>'Pharma'],
                    ['icon'=>'fa-gavel','color'=>'text-secondary','name'=>'Legal'],
                    ['icon'=>'fa-vr-cardboard','color'=>'text-warning','name'=>'AR/VR'],
                    ['icon'=>'fa-satellite','color'=>'text-info','name'=>'Space Tech'],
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

<section class="latest-blogs py-5 ">
    <div class="container">
        <div class="text-center mb-5">
            <h2 class="rp_heading fw-bold">Latest Article</h2>
            <p class="ambala_sub_heading text-muted">Stay updated with our insights and news</p>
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
</section>

    @endsection
    <style>
        .title,
        .caption {
            color: white;
            /* Make sure the text is a visible color */
            font-size: 2rem;
            /* Adjust the size as needed */
            text-align: center;
            /* Center the text */
            position: relative;
            /* Ensure it stays inside the slider container */
            z-index: 10;
            /* Make sure the text is above other elements */
        }

        .overlay {
            position: absolute;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            background-color: rgba(0, 0, 0, 0.5);
            /* Add a dark overlay to improve text visibility */
            z-index: 5;
        }

        .slide-content {
            position: absolute;
            bottom: 20%;
            left: 50%;
            transform: translateX(-50%);
            z-index: 10;
            text-align: center;
        }
    </style>
