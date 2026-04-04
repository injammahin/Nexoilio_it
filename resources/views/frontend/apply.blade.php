@extends('frontend.app')

@section('title', 'Apply for ' . $job->title)

@section('content')

    <!-- ================= HERO ================= -->
    <section class="apply-hero">
        <img src="{{ $settings && $settings->apply_banner ? asset($settings->apply_banner) : asset('/img/placeholder/Placeholder image-banner.webp') }}"
            alt="Apply Banner">

        <div class="apply-hero-overlay">
            <div class="apply-hero-content wow animate__animated animate__fadeIn">
                <h1>Apply for {{ $job->title }}</h1>
                <p>Take the next step in your career journey</p>
                <a href="#applicationForm" class="btn-apply-hero">Start Application</a>
            </div>
        </div>
    </section>

    <!-- ================= FORM ================= -->
    <section id="applicationForm" class="apply-section">
        <div class="container">
            <div class="row justify-content-center">

                <div class="col-lg-8">

                    <!-- ALERTS -->
                    @if (session('success'))
                        <div class="alert alert-success glass-alert">
                            {{ session('success') }}
                        </div>
                    @endif

                    @if ($errors->any())
                        <div class="alert alert-danger glass-alert">
                            <ul class="mb-0">
                                @foreach ($errors->all() as $error)
                                    <li>{{ $error }}</li>
                                @endforeach
                            </ul>
                        </div>
                    @endif

                    <!-- FORM CARD -->
                    <div class="apply-glass-card wow animate__animated animate__fadeInUp">

                        <div class="form-header">
                            <h3>Application Form</h3>
                            <p>Fill in the details carefully. All fields are required.</p>
                        </div>

                        <form action="{{ route('frontend.apply.submit') }}" method="POST" enctype="multipart/form-data">
                            @csrf
                            <input type="hidden" name="job_id" value="{{ $job->id }}">

                            <!-- NAME -->
                            <div class="form-floating mb-4">
                                <input type="text" class="form-control" id="fullName" name="full_name"
                                    placeholder="Full Name" value="{{ old('full_name') }}" required>
                                <label for="fullName">Full Name</label>
                            </div>

                            <!-- EMAIL -->
                            <div class="form-floating mb-4">
                                <input type="email" class="form-control" id="email" name="email" placeholder="Email"
                                    value="{{ old('email') }}" required>
                                <label for="email">Email Address</label>
                            </div>

                            <!-- PHONE -->
                            <div class="form-floating mb-4">
                                <input type="tel" class="form-control" id="phone" name="phone" placeholder="Phone"
                                    value="{{ old('phone') }}" required>
                                <label for="phone">Phone Number</label>
                            </div>

                            <!-- RESUME -->
                            <div class="mb-4">
                                <label class="form-label">Upload Resume</label>
                                <input type="file" class="form-control" name="resume" required>
                                <small class="text-muted">PDF / DOC / DOCX — Max 2MB</small>
                            </div>

                            <!-- COVER LETTER -->
                            <div class="form-floating mb-4">
                                <textarea class="form-control" name="cover_letter" placeholder="Cover Letter"
                                    style="height: 140px" required>{{ old('cover_letter') }}</textarea>
                                <label>Cover Letter</label>
                            </div>

                            <!-- SUBMIT -->
                            <button type="submit" class="btn-submit">
                                Submit Application →
                            </button>

                        </form>

                    </div>
                </div>
            </div>
        </div>
    </section>

@endsection
<style>
    /* ================= HERO ================= */
    .apply-hero {
        position: relative;
        height: 420px;
    }

    .apply-hero img {
        width: 100%;
        height: 100%;
        object-fit: cover;
        filter: brightness(.45);
    }

    .apply-hero-overlay {
        position: absolute;
        inset: 0;
        background: linear-gradient(to bottom, rgba(0, 0, 0, .5), rgba(0, 0, 0, .85));
        display: flex;
        align-items: center;
        justify-content: center;
    }

    .apply-hero-content {
        text-align: center;
        color: #fff;
    }

    .apply-hero-content h1 {
        font-size: 3rem;
        font-weight: 800;
    }

    .btn-apply-hero {
        display: inline-block;
        margin-top: 25px;
        padding: 14px 36px;
        background: #c75a1c;
        color: #fff;
        border-radius: 50px;
        font-weight: 700;
        text-decoration: none;
    }

    /* ================= FORM ================= */
    .apply-section {
        padding: 90px 0;
        background: linear-gradient(180deg, #ffffff, #f4f7fb);
    }

    .apply-glass-card {
        background: rgba(255, 255, 255, .75);
        backdrop-filter: blur(16px);
        border-radius: 24px;
        padding: 50px;
        box-shadow: 0 30px 80px rgba(0, 0, 0, .12);
    }

    .form-header {
        text-align: center;
        margin-bottom: 35px;
    }

    .form-header h3 {
        font-weight: 800;
    }

    .form-header p {
        color: #666;
    }

    /* INPUTS */
    .form-control {
        border-radius: 14px;
        border: 1px solid #ddd;
    }

    .form-control:focus {
        border-color: #c75a1c;
        box-shadow: 0 0 0 3px rgba(199, 90, 28, .15);
    }

    /* SUBMIT BUTTON */
    .btn-submit {
        width: 100%;
        padding: 16px;
        border-radius: 50px;
        background: linear-gradient(135deg, #c75a1c, #e07b3a);
        border: none;
        color: #fff;
        font-weight: 800;
        font-size: 1.05rem;
        transition: transform .3s ease, box-shadow .3s ease;
    }

    .btn-submit:hover {
        transform: translateY(-3px);
        box-shadow: 0 20px 50px rgba(199, 90, 28, .4);
    }

    /* ALERTS */
    .glass-alert {
        background: rgba(255, 255, 255, .8);
        backdrop-filter: blur(10px);
        border-radius: 14px;
        margin-bottom: 20px;
    }

    /* RESPONSIVE */
    @media (max-width: 768px) {
        .apply-hero-content h1 {
            font-size: 2.2rem;
        }

        .apply-glass-card {
            padding: 35px 25px;
        }
    }
</style>