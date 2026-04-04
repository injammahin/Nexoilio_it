@extends('frontend.app')
@section('title', 'Contact')

@section('content')

    <!-- ================= BANNER ================= -->
    <div class="banner-section">
        <div class="banner-wrapper">
            <img src="{{ $settings && $settings->contact_banner ? asset($settings->contact_banner) : asset('/img/placeholder/Placeholder image-banner.webp') }}"
                alt="Contact Banner" class="img-fluid">
            <div class="banner-overlay">
                <div class="banner-text">
                    <h1>Let’s Build Something Powerful</h1>
                    <p>We’re ready when you are</p>
                </div>
            </div>
        </div>
    </div>

    <!-- ================= CONTACT FORM ================= -->
    <section class="contact-premium-section">
        <div class="container">

            @if (session('success'))
                <div class="alert alert-success text-center">
                    {{ session('success') }}
                </div>
            @endif

            <div class="row justify-content-center">
                <div class="col-lg-8">

                    <div class="contact-glass-card wow fadeInUp">

                        <h3 class="packet_360_heading text-center mb-3">
                            Get in Touch
                        </h3>

                        <p class="packet_360_sub_heading text-center mb-4">
                            Tell us about your project — we’ll take care of the rest
                        </p>

                        <form action="{{ route('frontend.contact.store') }}" method="POST">
                            @csrf

                            <div class="row">
                                <div class="col-md-6 mb-3">
                                    <label>Your Name *</label>
                                    <input class="form-control" type="text" name="name" required>
                                </div>

                                <div class="col-md-6 mb-3">
                                    <label>Your Email *</label>
                                    <input class="form-control" type="email" name="email" required>
                                </div>
                            </div>

                            <div class="mb-3">
                                <label>Subject *</label>
                                <input class="form-control" type="text" name="subject" required>
                            </div>

                            <div class="mb-3">
                                <label>Message *</label>
                                <textarea class="form-control" rows="4" name="message" required></textarea>
                            </div>

                            <div class="mt-3">
                                {!! NoCaptcha::display() !!}
                            </div>

                            <button type="submit" class="butn w-100 mt-4">
                                Send Message
                            </button>
                        </form>

                    </div>
                </div>
            </div>

        </div>

        {!! NoCaptcha::renderJs() !!}
    </section>

    <!-- ================= FULL WIDTH MAP ================= -->
    <section class="map-full-section">

        <!-- MAP -->
        <iframe src="https://www.google.com/maps?q=Arshinagar%20Mohammadpur%20Bosila%20Dhaka&output=embed" loading="lazy"
            allowfullscreen>
        </iframe>

        <!-- FLOATING INFO CARD -->
        <div class="map-info-card wow fadeInUp">
            <h4>Visit Our Office</h4>
            <p>📍 Paket360, Arshinagar, Mohammadpur, Bosila, Dhaka</p>
            <p><strong>Email:</strong> packet_360it@gmail.com</p>
            <p><strong>Phone:</strong> +880 1978 675507</p>
        </div>

    </section>

@endsection
<style>
    /* ================= CONTACT SECTION ================= */
    .contact-premium-section {
        padding: 90px 0;
        /* background:
            radial-gradient(circle at 20% 0%, rgba(199, 90, 28, 0.08), transparent 40%),
            linear-gradient(180deg, #ffffff, #f4f7fb); */
    }

    /* ================= GLASS FORM CARD ================= */
    .contact-glass-card {
        background: rgba(255, 255, 255, 0.75);
        backdrop-filter: blur(16px);
        border-radius: 24px;
        padding: 50px;
        box-shadow: 0 30px 80px rgba(0, 0, 0, 0.12);
    }

    /* FORM */
    .contact-glass-card label {
        font-weight: 600;
        font-size: 0.9rem;
    }

    .form-control {
        border-radius: 10px;
    }

    .form-control:focus {
        border-color: #c75a1c;
        box-shadow: 0 0 0 2px rgba(199, 90, 28, 0.15);
    }

    /* ================= MAP SECTION ================= */
    .map-full-section {
        position: relative;
        width: 100%;
        height: 520px;
        margin-top: 80px;
    }

    .map-full-section iframe {
        width: 100%;
        height: 100%;
        border: none;
        /* filter: grayscale(100%) contrast(1.05); */
    }

    /* ================= FLOATING INFO CARD ================= */
    .map-info-card {
        position: absolute;
        right: 6%;
        bottom: 12%;
        background: rgba(255, 255, 255, 0.9);
        backdrop-filter: blur(12px);
        border-radius: 18px;
        padding: 28px 32px;
        box-shadow: 0 25px 60px rgba(0, 0, 0, 0.25);
        max-width: 360px;
    }

    .map-info-card h4 {
        margin-bottom: 10px;
        font-weight: 700;
    }

    .map-info-card p {
        font-size: 0.95rem;
        margin-bottom: 6px;
    }

    /* ================= RESPONSIVE ================= */
    @media (max-width: 768px) {
        .contact-glass-card {
            padding: 32px;
        }

        .map-full-section {
            height: 420px;
        }

        .map-info-card {
            position: static;
            margin: -60px auto 0;
            max-width: 90%;
        }
    }
</style>