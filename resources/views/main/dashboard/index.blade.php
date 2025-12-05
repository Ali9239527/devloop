@extends('main.layout.main')

@section('content')
    <div class="d-flex justify-content-center align-items-center vh-100 bg-light position-relative">
        <div class="container d-md-flex justify-content-between align-items-center text-center text-md-start">
            <!-- Left Content -->
            <div>
                <h1 class="display-4 fw-bold">Hi, I'm Alexa</h1>
                <h3 class="text-muted">Frontend Developer</h3>
                <p class="mt-3 text-secondary">
                    High level experience in web design and development knowledge, producing quality work.
                </p>
                <a href="#contact" class="btn btn-primary btn-lg mt-3">
                    Contact Me
                </a>
            </div>
            <!-- Right Content (Image) -->
            <div class="mt-4 mt-md-0">
                <div class="rounded-circle overflow-hidden border-2 p-2" style="width: 200px; height: 200px;">
                    <img src="{{ asset('landing/assets/img/owner.png') }}" alt="Profile Picture"
                        class="img-fluid rounded-circle">
                </div>
            </div>
        </div>
        <!-- Scroll Down -->
        <div class="position-absolute bottom-0 w-100 text-center mb-3">
            <a href="#next-section" class="text-dark text-decoration-none">
                <i class="fas fa-chevron-down"></i> Scroll down
            </a>
        </div>
    </div>
    <style>
        body {
            background-color: #f5f5ff;
            /* Light purple background */
        }

        h1 {
            font-size: 2.5rem;
            color: #000;
            /* Black heading */
        }

        h3 {
            font-size: 1.25rem;
            color: #6c63ff;
            /* Light purple subtitle */
        }

        .btn-primary {
            background-color: #6c63ff;
            border-color: #6c63ff;
            font-size: 1rem;
        }

        .btn-primary:hover {
            background-color: #5949e4;
            border-color: #5949e4;
        }

        /* Custom Shape Behind Image */
        .custom-shape {
            background-color: #6c63ff;
            /* Purple background shape */
            width: 300px;
            height: 300px;
            border-radius: 50%;
            clip-path: ellipse(60% 80% at 50% 50%);
            z-index: 0;
            top: -50px;
            left: 50%;
            transform: translateX(-50%);
        }
    </style>
@endsection
