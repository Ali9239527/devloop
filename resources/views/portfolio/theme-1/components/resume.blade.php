<section id="resume" class="section bg-light">
    <div class="container">
        <div class="text-center mb-5">
            <h2 class="section-title animate__animated animate__fadeIn">My Resume</h2>
            <p class="section-subtitle animate__animated animate__fadeIn animate-delay-1">My professional journey and
                education</p>
        </div>

        <div class="row g-4">
            <!-- Left Sidebar (Profile Card) -->
            <div class="col-lg-4">
                <div class="card h-100 border-0 shadow-sm animate__animated animate__fadeInLeft animate-on-scroll">
                    <div class="card-body p-4 text-center">
                        <!-- Profile Image -->
                        <div class="position-relative mx-auto mb-4" style="width: 150px; height: 150px;">
                            <img src="{{ $data->resume ? $data->resume->image : '' }}" alt="Profile Picture"
                                class="rounded-circle w-100 h-100 object-fit-cover border border-4 border-primary">
                            <div
                                class="position-absolute bottom-0 end-0 bg-primary rounded-circle p-2 border border-3 border-white">
                                <i class="fas fa-check text-white"></i>
                            </div>
                        </div>

                        <!-- Profile Info -->
                        <h3 class="fw-bold text-primary mb-2">{{ $data->resume ? $data->resume->user->name : '' }}</h3>
                        <p class="text-muted mb-4">{{ $data->resume ? $data->resume->designation : '' }}</p>

                        <!-- Social Media Links -->
                        <div class="d-flex justify-content-center gap-3 mb-4">
                            @if ($data->resume && $data->resume->linkedin)
                                <a href="{{ $data->resume->linkedin }}" class="social-icon" target="_blank">
                                    <i class="fab fa-linkedin-in fa-lg"></i>
                                </a>
                            @endif
                            @if ($data->resume && $data->resume->github)
                                <a href="{{ $data->resume->github }}" class="social-icon" target="_blank">
                                    <i class="fab fa-github fa-lg"></i>
                                </a>
                            @endif
                            @if ($data->resume && $data->resume->twitter)
                                <a href="{{ $data->resume->twitter }}" class="social-icon" target="_blank">
                                    <i class="fab fa-twitter fa-lg"></i>
                                </a>
                            @endif
                        </div>

                        <!-- Contact Info -->
                        <div class="bg-light p-3 rounded-3 mb-4">
                            <ul class="list-unstyled text-start m-0">
                                @if ($data->resume && $data->resume->phone1)
                                    <li class="mb-3 d-flex align-items-center">
                                        <i class="fas fa-phone text-primary me-2"></i>
                                        <span class="text-dark">{{ $data->resume->phone1 }}</span>
                                    </li>
                                @endif
                                @if ($data->resume && $data->resume->email)
                                    <li class="mb-3 d-flex align-items-center">
                                        <i class="fas fa-envelope text-primary me-2"></i>
                                        <span class="text-dark">{{ $data->resume->email }}</span>
                                    </li>
                                @endif
                                @if ($data->resume && $data->resume->address)
                                    <li class="d-flex align-items-center">
                                        <i class="fas fa-map-marker-alt text-primary me-2"></i>
                                        <span class="text-dark">{{ $data->resume->address }}</span>
                                    </li>
                                @endif
                            </ul>
                        </div>

                        @if ($data->resume && $data->resume->resume_file)
                            <div class="text-center mt-3">
                                <a href="{{ $data->resume->resume_file }}"
                                    class="btn btn-primary px-4 py-2 rounded-pill shadow-sm" download>
                                    <i class="fas fa-download me-2"></i>Download Resume
                                </a>
                            </div>
                        @endif
                        @if ($data->resume && count($data->resume->skills) > 0)
                            <div
                                class="card border-0 shadow-sm mb-4 animate__animated animate__fadeInUp animate-on-scroll">
                                <div class="card-body p-4">
                                    <div class="d-flex align-items-center mb-4">
                                        <div class="icon-box bg-primary bg-opacity-10 text-primary rounded-circle me-3"
                                            style="width: 40px; height: 40px; line-height: 40px;">
                                            <i class="fas fa-code"></i>
                                        </div>
                                        <h4 class="fw-bold mb-0 text-primary">Skills</h4>
                                    </div>
                                    <div class="row g-3">
                                        @foreach ($data->resume->skills as $skill)
                                            <div class="col-md-6">
                                                <div class="skill-item">
                                                    <div class="d-flex justify-content-between mb-2">
                                                        <span class="fw-medium">{{ $skill->name }}</span>
                                                        <span class="text-primary">{{ $skill->rating * 20 }}%</span>
                                                    </div>
                                                    <div class="progress" style="height: 6px;">
                                                        <div class="progress-bar bg-primary progress-bar-striped progress-bar-animated"
                                                            role="progressbar"
                                                            style="width: {{ $skill->rating * 20 }}%"
                                                            aria-valuenow="{{ $skill->rating * 20 }}" aria-valuemin="0"
                                                            aria-valuemax="100"></div>
                                                    </div>
                                                </div>
                                            </div>
                                        @endforeach
                                    </div>
                                </div>
                            </div>
                        @endif
                        <!-- Services Section -->
                       

                    </div>
                </div>

            </div>

            <!-- Right Content -->
            <div class="col-lg-8">
                <!-- About Section -->
                <div class="card border-0 shadow-sm mb-4 animate__animated animate__fadeInRight animate-on-scroll">
                    <div class="card-body p-4">
                        <div class="d-flex align-items-center mb-4">
                            <div class="icon-box bg-primary bg-opacity-10 text-primary rounded-circle me-3"
                                style="width: 40px; height: 40px; line-height: 40px;padding-left:12px;">
                                <i class="fas fa-user"></i>
                            </div>
                            <h4 class="fw-bold mb-0 text-primary">About Me</h4>
                        </div>
                        <p class="text-muted mb-0">{{ $data->resume ? $data->resume->description : '' }}</p>
                    </div>
                </div>



                <!-- Skills Section -->

                <!-- Education Section -->
                @if ($data->resume && count($data->resume->educations) > 0)
                    <div class="card border-0 shadow-sm mb-4 animate__animated animate__fadeInUp animate-on-scroll">
                        <div class="card-body p-4">
                            <div class="d-flex align-items-center mb-4">
                                <div class="icon-box bg-primary bg-opacity-10 text-primary rounded-circle me-3"
                                    style="width: 40px; height: 40px; line-height: 40px;padding-left:12px;">
                                    <i class="fas fa-graduation-cap"></i>
                                </div>
                                <h4 class="fw-bold mb-0 text-primary">Education</h4>
                            </div>
                            <div class="timeline-vertical">
                                @foreach ($data->resume->educations as $education)
                                    <div class="timeline-item">
                                        <div class="timeline-badge bg-primary text-white shadow-sm">
                                            <i class="fas fa-university"></i>
                                        </div>
                                        <div class="timeline-content shadow-sm">
                                            <h5 class="fw-bold">{{ $education->name }}</h5>
                                            <p class="text-muted mb-1">{{ $education->school }}</p>
                                            <span class="badge bg-primary bg-opacity-10 text-primary mb-2">
                                                {{ \Carbon\Carbon::parse($education->starting_date)->format('M Y') }} -
                                                {{ $education->present ? 'Present' : \Carbon\Carbon::parse($education->ending_date)->format('M Y') }}
                                            </span>
                                            @if ($education->description)
                                                <p class="text-muted small mb-0">{{ $education->description }}</p>
                                            @endif
                                        </div>
                                    </div>
                                @endforeach
                            </div>
                        </div>
                    </div>
                @endif

                <!-- Experience Section -->
                @if ($data->resume && count($data->resume->experiences) > 0)
                    <div class="card border-0 shadow-sm mb-4 animate__animated animate__fadeInUp animate-on-scroll">
                        <div class="card-body p-4">
                            <div class="d-flex align-items-center mb-4">
                                <div class="icon-box bg-primary bg-opacity-10 text-primary rounded-circle me-3"
                                    style="width: 40px; height: 40px; line-height: 40px;padding-left:12px;">
                                    <i class="fas fa-briefcase"></i>
                                </div>
                                <h4 class="fw-bold mb-0 text-primary">Experience</h4>
                            </div>
                            <div class="timeline-vertical">
                                @foreach ($data->resume->experiences as $experience)
                                    <div class="timeline-item">
                                        <div class="timeline-badge bg-primary text-white shadow-sm">
                                            <i class="fas fa-briefcase"></i>
                                        </div>
                                        <div class="timeline-content shadow-sm">
                                            <h5 class="fw-bold">{{ $experience->role }}</h5>
                                            <p class="text-muted mb-1">{{ $experience->company }}</p>
                                            <span class="badge bg-primary bg-opacity-10 text-primary mb-2">
                                                {{ \Carbon\Carbon::parse($experience->starting_date)->format('M Y') }} -
                                                {{ $experience->present ? 'Present' : \Carbon\Carbon::parse($experience->ending_date)->format('M Y') }}
                                            </span>
                                            @if ($experience->job_description)
                                                <p class="text-muted small mb-0">{{ $experience->job_description }}</p>
                                            @endif
                                        </div>
                                    </div>
                                @endforeach
                            </div>
                        </div>
                    </div>
                @endif

                <!-- Certifications Section -->
                @if ($data->resume && count($data->resume->certificates) > 0)
                    <div class="card border-0 shadow-sm animate__animated animate__fadeInUp animate-on-scroll">
                        <div class="card-body p-4">
                            <div class="d-flex align-items-center mb-4">
                                <div class="icon-box bg-primary bg-opacity-10 text-primary rounded-circle me-3"
                                    style="width: 40px; height: 40px; line-height: 40px;padding-left:12px;">
                                    <i class="fas fa-certificate"></i>
                                </div>
                                <h4 class="fw-bold mb-0 text-primary">Certifications</h4>
                            </div>
                            <div class="row g-3">
                                @foreach ($data->resume->certificates as $certification)
                                    <div class="col-md-6">
                                        <div class="card border-0 shadow-sm h-100 hover-scale">
                                            <div class="card-body">
                                                <div class="d-flex align-items-start mb-3">
                                                    <div class="icon-box bg-primary bg-opacity-10 text-primary rounded-circle me-3 flex-shrink-0"
                                                        style="width: 40px; height: 40px; line-height: 40px;padding-left:12px;">
                                                        <i class="fas fa-award"></i>
                                                    </div>
                                                    <div>
                                                        <h5 class="fw-bold mb-1">{{ $certification->name }}</h5>
                                                        <p class="text-muted small mb-2">
                                                            {{ $certification->organization }}</p>
                                                    </div>
                                                </div>
                                                <div class="d-flex justify-content-between align-items-center">
                                                    <span class="badge bg-primary bg-opacity-10 text-primary">
                                                        {{ \Carbon\Carbon::parse($certification->complete_date)->format('M Y') }}
                                                    </span>
                                                    @if ($certification->certificate_link)
                                                        <a href="{{ $certification->certificate_link }}"
                                                            target="_blank" class="btn btn-sm btn-outline-primary">
                                                            View <i class="fas fa-external-link-alt ms-1"></i>
                                                        </a>
                                                    @endif
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                @endforeach
                            </div>
                        </div>
                    </div>
                @endif
                
                
            </div>
        </div>
    </div>
</section>

<style>
    /* Animation Styles */
    .animate-on-scroll {
        opacity: 0;
        transform: translateY(30px);
        transition: all 0.6s ease-out;
    }

    .animate-on-scroll.animated {
        opacity: 1;
        transform: translateY(0);
    }

    /* Timeline Styles */
    .timeline-vertical {
        position: relative;
        padding-left: 40px;
    }

    .timeline-vertical::before {
        content: '';
        position: absolute;
        left: 19px;
        top: 0;
        bottom: 0;
        width: 2px;
        background: linear-gradient(to bottom, var(--primary), rgba(99, 102, 241, 0.2));
    }

    .timeline-item {
        position: relative;
        margin-bottom: 25px;
    }

    .timeline-badge {
        position: absolute;
        left: -40px;
        top: 0;
        width: 40px;
        height: 40px;
        border-radius: 50%;
        display: flex;
        align-items: center;
        justify-content: center;
        font-size: 1rem;
        z-index: 1;
    }

    .timeline-content {
        background: white;
        border-radius: 8px;
        padding: 20px;
        position: relative;
    }

    /* Social Icons */
    .social-icon {
        width: 36px;
        height: 36px;
        border-radius: 50%;
        display: flex;
        align-items: center;
        justify-content: center;
        color: var(--primary);
        background: rgba(99, 102, 241, 0.1);
        transition: all 0.3s ease;
    }

    .social-icon:hover {
        background: var(--primary);
        color: white;
        transform: translateY(-3px) scale(1.1);
    }

    /* Hover Effects */
    .hover-scale {
        transition: all 0.3s ease;
    }

    .hover-scale:hover {
        transform: translateY(-5px);
        box-shadow: 0 10px 20px rgba(0, 0, 0, 0.1) !important;
    }

    /* Progress Bar Animation */
    .progress-bar-animated {
        animation: progressAnimation 1.5s ease-in-out;
    }

    @keyframes progressAnimation {
        from {
            width: 0;
        }

        to {
            width: attr(data-width);
        }
    }
</style>

<script>
    // Scroll Animation Trigger
    document.addEventListener('DOMContentLoaded', function() {
        const animateElements = document.querySelectorAll('.animate-on-scroll');

        const animateOnScroll = () => {
            animateElements.forEach(element => {
                const elementPosition = element.getBoundingClientRect().top;
                const windowHeight = window.innerHeight;

                if (elementPosition < windowHeight - 100) {
                    element.classList.add('animated');
                }
            });
        };

        // Initial check
        animateOnScroll();

        // Check on scroll
        window.addEventListener('scroll', animateOnScroll);

        // Animate progress bars when they come into view
        const progressBars = document.querySelectorAll('.progress-bar');

        const animateProgressBars = () => {
            progressBars.forEach(bar => {
                const barPosition = bar.getBoundingClientRect().top;
                const windowHeight = window.innerHeight;

                if (barPosition < windowHeight - 100 && !bar.classList.contains('animated')) {
                    bar.classList.add('animated');
                    bar.style.width = bar.getAttribute('aria-valuenow') + '%';
                }
            });
        };

        // Initial check
        animateProgressBars();

        // Check on scroll
        window.addEventListener('scroll', animateProgressBars);
    });
</script>
