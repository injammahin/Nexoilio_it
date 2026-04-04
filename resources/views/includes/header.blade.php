@php
    $isHome = request()->routeIs('frontend.home');
@endphp

<header id="siteHeader" class="header {{ $isHome ? 'header--transparent' : 'header--scrolled' }}">

    <nav class="nav">
        <!-- Logo -->
        <a href="{{ url('/') }}" class="logo">
            <img src="{{ asset($siteLogo) }}" alt="Logo">
        </a>

        <!-- Desktop Menu -->
        <ul class="nav-menu">
            <li><a href="{{ route('frontend.home') }}">Home</a></li>
            <li><a href="{{ route('frontend.about') }}">Why Us</a></li>

            <li class="has-dropdown">
                <a href="#">Services</a>
                <ul class="dropdown">
                    @foreach ($mainProducts as $mainProduct)
                        <li>
                            <a href="{{ route('frontend.main_products.show', $mainProduct->id) }}">
                                {{ $mainProduct->name }}
                            </a>
                        </li>
                    @endforeach
                </ul>
            </li>
            <li><a href="{{ route('frontend.gallery') }}">Product Gallery</a></li>
            <li><a href="{{ route('frontend.blog') }}">Article</a></li>
            <li><a href="{{ route('frontend.career') }}">Career</a></li>
            <li><a href="{{ route('frontend.contract_us') }}">Contact</a></li>
        </ul>

        <!-- Hamburger -->
        <div class="hamburger" id="menuToggle">
            <span></span><span></span><span></span>
        </div>
        <div class="mobile-menu" id="mobileMenu">
            <div class="mobile-close" id="menuClose">&times;</div>

            <a href="{{ route('frontend.home') }}">Home</a>
            <a href="{{ route('frontend.about') }}">Why Us</a>

            <details>
                <summary>Services</summary>
                @foreach ($mainProducts as $mainProduct)
                    <a href="{{ route('frontend.main_products.show', $mainProduct->id) }}">
                        {{ $mainProduct->name }}
                    </a>
                @endforeach
            </details>
            <a href="{{ route('frontend.gallery') }}">Product Gallery</a>
            <a href="{{ route('frontend.blog') }}">Article</a>
            <a href="{{ route('frontend.career') }}">Career</a>
            <a href="{{ route('frontend.contract_us') }}">Contact</a>
        </div>
    </nav>


</header>
<style>
    :root {
        --orange: #C75A1C;
        --black: #0E0E0E;
        --white: #fff;
    }

    /* HEADER */
    .header {
        position: fixed;
        top: 0;
        width: 100%;
        z-index: 1000;
        transition: all 0.4s ease;
    }

    .header--transparent {
        background: transparent;
    }

    .header--scrolled {
        background: rgba(255, 255, 255, 0.85);
        backdrop-filter: blur(12px);
        box-shadow: 0 10px 30px rgba(0, 0, 0, 0.08);
    }

    /* NAV */
    .nav {
        max-width: 1400px;
        margin: auto;
        padding: 22px 32px;
        display: flex;
        align-items: center;
        justify-content: space-between;
    }

    /* LOGO */
    .logo img {
        height: 115px;
        transition: all 0.4s ease;
        filter: drop-shadow(1px 4px 1px black);
    }

    .header--scrolled .logo img {
        filter: none;
        height: 46px;
    }

    /* MENU */
    .nav-menu {
        display: flex;
        gap: 28px;
        list-style: none;
    }

    .nav-menu a {
        position: relative;
        color: white !important;
        text-decoration: none;
        padding: 8px 14px;
        transition: all 0.3s ease;
    }

    .header--scrolled .nav-menu a {
        color: var(--black) !important;
    }

    /* Hover underline */
    .nav-menu a::after {
        content: "";
        position: absolute;
        bottom: -4px;
        left: 50%;
        width: 0;
        height: 2px;
        background: var(--orange);
        transition: all 0.3s ease;
    }

    .nav-menu a:hover::after {
        width: 100%;
        left: 0;
    }

    /* Dropdown */
    .has-dropdown {
        position: relative;
    }

    .dropdown {
        position: absolute;
        top: 120%;
        left: 0;
        background: white;
        border-radius: 12px;
        padding: 10px 0;
        opacity: 0;
        transform: translateY(10px);
        pointer-events: none;
        transition: all 0.3s ease;
    }

    .has-dropdown:hover .dropdown {
        opacity: 1;
        transform: translateY(0);
        pointer-events: auto;
    }

    .dropdown a {
        color: var(--black);
        padding: 10px 22px;
        display: block;
    }

    /* HAMBURGER */
    .hamburger {
        display: none;
        flex-direction: column;
        gap: 6px;
        cursor: pointer;
    }

    .hamburger span {
        width: 26px;
        height: 2px;
        background: white;
    }

    .header--scrolled .hamburger span {
        background: var(--black);
    }

    /* MOBILE MENU */
    .mobile-menu {
        position: fixed;
        inset: 0;
        background: var(--black);
        color: white;
        transform: translateX(100%);
        transition: transform 0.5s ease;
        padding: 80px 30px;
        z-index: 999;
    }

    .mobile-menu.open {
        transform: translateX(0);
    }

    .mobile-menu a {
        display: block;
        font-size: 22px;
        margin-bottom: 20px;
        color: white;
        text-decoration: none;
    }

    .mobile-close {
        position: absolute;
        top: 20px;
        right: 25px;
        font-size: 32px;
        cursor: pointer;
    }

    /* RESPONSIVE */
    @media (max-width: 992px) {
        .nav-menu {
            display: none;
        }

        .hamburger {
            display: flex;
        }
    }
</style>
<script>
    const header = document.getElementById("siteHeader");
    const isHome = {{ $isHome ? 'true' : 'false' }};

    // Scroll behavior ONLY on home
    if (isHome) {
        window.addEventListener("scroll", () => {
            if (window.scrollY > 60) {
                header.classList.add("header--scrolled");
                header.classList.remove("header--transparent");
            } else {
                header.classList.add("header--transparent");
                header.classList.remove("header--scrolled");
            }
        });
    }

    // Mobile menu
    const toggle = document.getElementById("menuToggle");
    const mobileMenu = document.getElementById("mobileMenu");
    const closeBtn = document.getElementById("menuClose");

    toggle.addEventListener("click", () => {
        mobileMenu.classList.add("open");
    });

    closeBtn.addEventListener("click", () => {
        mobileMenu.classList.remove("open");
    });
</script>