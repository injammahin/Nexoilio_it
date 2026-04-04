<section id="footer" class="terms dark-background footer_main">
    <div class="container p-4 footer-top">
        <div class="row gy-4 d-flex align-items-start text-white">

            <!-- Important Links -->
            <div class="col-lg-4 col-md-6 footer-links">
                <h4 class="mb-3 text-nowrap">Important Links</h4>
                <ul class="list-unstyled">
                    <li><a href="{{ route('frontend.home') }}">Home</a></li>
                    <li><a href="{{ route('frontend.about') }}">Company Profile</a></li>
                    <li><a href="{{ route('frontend.services') }}">Services & Support</a></li>
                    <li><a href="{{ route('frontend.contact') }}">Contact Us</a></li>
                </ul>
            </div>

            <!-- Quick Contact -->
            <div class="col-lg-4 col-md-6">
                <h4 class="mb-3">Quick Contact</h4>
                <p><strong>Phone:</strong><br>+880 1978675507</p>
                <p><strong>Email:</strong><br>packet_360it@gmail.com</p>
            </div>

            <!-- Address -->
            <div class="col-lg-4 col-md-6">
                <h4 class="mb-3">Address</h4>
                <p><strong>Registered Office:</strong><br>Mirpur-12,Eastern Housing,block H, Dhaka-1203, Bangladesh.</p>
            </div>
        </div>

        <!-- Social Media Icons -->
        <div class="row justify-content-center mt-4">
            <div class="col-12 text-center">
                <div class="d-flex justify-content-center social-icons-container">
                    <a href="{{ $main_settings['facebook_url'] ?? '#' }}" target="_blank"><img
                            src="{{ asset('img/icon/facebook.svg') }}" class="social-icon" alt="Facebook"></a>
                    <a href="{{ $main_settings['youtube_url'] ?? '#' }}" target="_blank"><img
                            src="{{ asset('img/icon/YouTube_play_button.webp') }}" class="social-icon"
                            alt="YouTube"></a>
                    <a href="{{ $main_settings['instagram_url'] ?? '#' }}" target="_blank"><img
                            src="{{ asset('img/icon/instagram_logo_button.webp') }}" class="social-icon"
                            alt="Instagram"></a>
                    <a href="{{ $main_settings['linkedin_url'] ?? '#' }}" target="_blank"><img
                            src="{{ asset('img/icon/LinkedIn_icon.svg.png') }}" class="social-icon" alt="LinkedIn"></a>
                    <a href="{{ $main_settings['twitter_url'] ?? '#' }}" target="_blank"><img
                            src="{{ asset('img/icon/twitter.svg') }}" class="social-icon" alt="Twitter"></a>
                </div>
            </div>
        </div>
    </div>
    <!-- Floating Box Decoration -->
    <div class="footer-floating-box">
        <img src="{{ asset('/img/GMR_carousel-2_0003_4-Picsart-BackgroundRemover.webp') }}" alt="Packaging Box">
    </div>

    <!-- Copyright Section -->
    <div class="copyright d-flex justify-content-center text-center center mt-4 text-white">
        <p>© 2021 All rights reserved by packet_360 Scientifics. Designed & Developed by <span
                style="color: #FF4081 !important;">WebArc Bangladesh Limited</span>.</p>
    </div>
</section>

<!-- Footer Styles -->
<style>
    /* Main Footer Styling */
    #footer {
        background: linear-gradient(160deg, #af5844 0%, #2b0f0a 100%) !important;
        /* Dark Blue */
        color: #ffffff !important;
        padding-top: 2rem;
    }

    /* Headings */
    #footer h4 {
        color: #ffffff !important;
        font-weight: bold !important;
        border-bottom: 2px solid #ffffff !important;
        padding-bottom: 0.3rem !important;
        margin-bottom: 1rem !important;
    }

    #footer h4 {
        color: #ffffff !important;
        font-weight: bold !important;
        border-bottom: 2px solid #ffffff !important;
        padding-bottom: 0.3rem !important;
        margin-bottom: 1rem !important;
    }

    #footer strong {
        color: #ffffff !important;
        font-weight: bold !important;
        border-bottom: 2px solid #ffffff !important;
        padding-bottom: 0.3rem !important;
    }

    /* Paragraph and Link Styling */
    #footer p,
    #footer a {
        color: #ffffff !important;
        font-size: 0.9rem !important;
        margin: 0 !important;
        line-height: 1.8 !important;
    }

    #footer a:hover {
        color: #FF4081 !important;
        /* Highlight color on hover */
        text-decoration: none !important;
    }

    /* Footer Links Styling */
    .footer-links ul {
        list-style: none !important;
        padding: 0 !important;
    }

    .footer-links li {
        margin-bottom: 0.5rem !important;
    }

    /* Social Icons */
    .social-icons-container {
        gap: 15px !important;
    }

    .social-icon {
        width: 40px !important;
        height: 40px !important;
        border-radius: 50% !important;
        object-fit: cover !important;
        transition: transform 0.3s ease, filter 0.3s ease !important;
        filter: grayscale(100%) !important;
        background: white !important;
        padding: 5px !important;
    }

    .social-icon:hover {
        transform: scale(1.1) !important;
        filter: grayscale(0%) !important;
    }

    /* Divider */
    .footer-divider {
        background-color: #ffffff !important;
        height: 1px !important;
        width: 100% !important;
        margin: 1.5rem 0 !important;
    }

    /* Copyright Section */
    .copyright {
        background: linear-gradient(160deg, #af5844 0%, #2b0f0a 100%) !important;
        padding: 10px 0 !important;
        font-size: 0.85rem !important;
    }

    /* FLOATING BOX DECORATION */
    .footer-floating-box {
        position: absolute;
        bottom: 80px;
        right: 40px;
        z-index: 2;
        pointer-events: none;
        /* decorative only */
    }

    .footer-floating-box img {
        width: 180px;
        max-width: 100%;
        filter: drop-shadow(0 25px 40px rgba(0, 0, 0, 0.35));
        animation: footerFloat 6s ease-in-out infinite;
    }

    /* FLOAT ANIMATION */
    @keyframes footerFloat {
        0% {
            transform: translateY(0) rotate(-2deg);
        }

        50% {
            transform: translateY(-14px) rotate(2deg);
        }

        100% {
            transform: translateY(0) rotate(-2deg);
        }
    }

    /* RESPONSIVE */
    @media (max-width: 992px) {
        .footer-floating-box {
            right: 20px;
            bottom: 100px;
        }

        .footer-floating-box img {
            width: 130px;
        }
    }

    @media (max-width: 576px) {
        .footer-floating-box {
            display: none;
            /* hide on very small screens */
        }
    }
</style>