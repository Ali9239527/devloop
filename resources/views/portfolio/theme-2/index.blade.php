<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>My Portfolio - Modern Tailwind Design</title>
    
    <script src="https://cdn.tailwindcss.com"></script>

    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.2/css/all.min.css" 
        integrity="sha512-SnH5WK+bZxgPHs44uWIX+LLMDJ8Z/YqQ2nIgh9fTq01r0fL4gXW7l3d0v5oM/wB5q+q1s7/J5n5g=" crossorigin="anonymous" referrerpolicy="no-referrer" />

    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/animate.css/4.1.1/animate.min.css" />

    <style>
        /* Custom utility classes to supplement Tailwind */
        .container {
            max-width: 1200px;
        }

        /* Social Icons (Refined for Tailwind) */
        .social-icon {
            @apply w-10 h-10 rounded-full flex items-center justify-center text-indigo-600 dark:text-teal-400 bg-indigo-500/10 dark:bg-teal-500/10 transition duration-300 hover:bg-indigo-600 dark:hover:bg-teal-500 hover:shadow-lg;
        }

        /* Timeline Styles (Refined for Tailwind) */
        .timeline-vertical::before {
            content: '';
            position: absolute;
            left: 11px; /* Adjust based on badge size */
            top: 0;
            bottom: 0;
            width: 2px;
            background: linear-gradient(to bottom, theme('colors.indigo.600'), theme('colors.indigo.200'));
            @apply dark:bg-gradient-to-b dark:from-teal-500 dark:to-teal-900;
        }
        
        @media (min-width: 768px) {
            .timeline-vertical::before {
                left: 15px; /* Adjust for larger screen badge size */
            }
        }

        /* Floating Action Button (FAB) Item Styles */
        .fab-item {
            @apply w-10 h-10 rounded-full flex items-center justify-center transition duration-300 bg-gray-100 dark:bg-gray-700 hover:bg-indigo-600 dark:hover:bg-teal-500 shadow-md;
        }
        
        /* Animation classes for scroll effects */
        .animate-on-scroll {
            opacity: 0;
            transform: translateY(30px);
            transition: all 0.6s ease-out;
        }

        .animate-on-scroll.animated {
            opacity: 1;
            transform: translateY(0);
        }
        
        /* Ensure dark mode works correctly by default */
        /* You may need to toggle 'dark' class on the <html> tag */
        /* For demonstration, we assume dark mode styles are active */
    </style>
</head>

<body class="bg-gray-100 dark:bg-gray-900 text-gray-900 dark:text-gray-200">

    <section id="home" class="h-screen flex items-center justify-center bg-indigo-600 dark:bg-teal-600">
        <div class="text-center p-8">
            <h1 class="text-6xl font-extrabold text-white mb-4 animate__animated animate__zoomIn">
                Hello, I'm {{ $data->resume ? $data->resume->user->name : 'Your Name' }}
            </h1>
            <p class="text-2xl text-indigo-200 dark:text-teal-200 mb-8 animate__animated animate__fadeInUp animate-delay-1">
                A passionate {{ $data->resume ? $data->resume->designation : 'Developer' }}
            </p>
            <a href="#resume" class="inline-block px-8 py-3 text-lg font-medium rounded-full text-indigo-600 dark:text-teal-600 bg-white hover:bg-gray-100 transition duration-300 shadow-lg animate__animated animate__fadeInUp animate-delay-2">
                View My Resume
            </a>
        </div>
    </section>

  <section id="resume" class="py-16 bg-gray-50 dark:bg-gray-900">
    <div class="container mx-auto px-4 sm:px-6 lg:px-8">
        <div class="text-center mb-12">
            <h2 class="text-4xl font-extrabold text-gray-900 dark:text-white animate__animated animate__fadeIn">My Resume</h2>
            <p class="text-lg text-gray-600 dark:text-gray-400 mt-2 animate__animated animate__fadeIn animate-delay-1">My professional journey and education</p>
        </div>

        <div class="flex flex-wrap lg:flex-nowrap gap-8">
            <div class="w-full lg:w-1/3">
                <div class="bg-white dark:bg-gray-800 p-6 rounded-xl shadow-2xl h-full sticky top-8 animate__animated animate__fadeInLeft animate-on-scroll">
                    
                    <div class="relative w-40 h-40 mx-auto mb-6">
                        <img src="{{ $data->resume ? $data->resume->image : '' }}" alt="Profile Picture"
                            class="rounded-full w-full h-full object-cover border-4 border-indigo-500 dark:border-teal-400">
                        <div
                            class="absolute bottom-0 right-0 bg-indigo-500 dark:bg-teal-400 rounded-full p-2 border-4 border-white dark:border-gray-800">
                            <i class="fas fa-check text-white text-xs"></i>
                        </div>
                    </div>

                    <h3 class="text-2xl font-bold text-indigo-600 dark:text-teal-400 mb-1">{{ $data->resume ? $data->resume->user->name : '' }}</h3>
                    <p class="text-gray-500 dark:text-gray-400 mb-6">{{ $data->resume ? $data->resume->designation : '' }}</p>

                    <div class="flex justify-center gap-4 mb-6">
                        @if ($data->resume && $data->resume->linkedin)
                            <a href="{{ $data->resume->linkedin }}" class="social-icon group" target="_blank">
                                <i class="fab fa-linkedin-in text-lg group-hover:text-white transition duration-300"></i>
                            </a>
                        @endif
                        @if ($data->resume && $data->resume->github)
                            <a href="{{ $data->resume->github }}" class="social-icon group" target="_blank">
                                <i class="fab fa-github text-lg group-hover:text-white transition duration-300"></i>
                            </a>
                        @endif
                        @if ($data->resume && $data->resume->twitter)
                            <a href="{{ $data->resume->twitter }}" class="social-icon group" target="_blank">
                                <i class="fab fa-twitter text-lg group-hover:text-white transition duration-300"></i>
                            </a>
                        @endif
                    </div>

                    <div class="bg-gray-100 dark:bg-gray-700 p-4 rounded-lg mb-6">
                        <ul class="list-none text-left space-y-3 m-0">
                            @if ($data->resume && $data->resume->phone1)
                                <li class="flex items-center">
                                    <i class="fas fa-phone text-indigo-500 dark:text-teal-400 mr-3 text-sm"></i>
                                    <span class="text-gray-700 dark:text-gray-300 text-sm">{{ $data->resume->phone1 }}</span>
                                </li>
                            @endif
                            @if ($data->resume && $data->resume->email)
                                <li class="flex items-center">
                                    <i class="fas fa-envelope text-indigo-500 dark:text-teal-400 mr-3 text-sm"></i>
                                    <span class="text-gray-700 dark:text-gray-300 text-sm">{{ $data->resume->email }}</span>
                                </li>
                            @endif
                            @if ($data->resume && $data->resume->address)
                                <li class="flex items-start">
                                    <i class="fas fa-map-marker-alt text-indigo-500 dark:text-teal-400 mr-3 text-sm mt-1"></i>
                                    <span class="text-gray-700 dark:text-gray-300 text-sm">{{ $data->resume->address }}</span>
                                </li>
                            @endif
                        </ul>
                    </div>

                    @if ($data->resume && $data->resume->resume_file)
                        <div class="text-center mt-4">
                            <a href="{{ $data->resume->resume_file }}"
                                class="inline-flex items-center justify-center px-6 py-3 border border-transparent text-base font-medium rounded-full shadow-lg text-white bg-indigo-600 hover:bg-indigo-700 dark:bg-teal-500 dark:hover:bg-teal-600 transition duration-300" download>
                                <i class="fas fa-download mr-2"></i>Download Resume
                            </a>
                        </div>
                    @endif
                    
                </div>
            </div>

            <div class="w-full lg:w-2/3 space-y-8">
                
                <div class="bg-white dark:bg-gray-800 p-6 rounded-xl shadow-lg animate__animated animate__fadeInRight animate-on-scroll">
                    <div class="flex items-center mb-6">
                        <div class="w-10 h-10 flex items-center justify-center rounded-full bg-indigo-500/10 text-indigo-600 dark:bg-teal-500/10 dark:text-teal-400 mr-4 text-lg">
                            <i class="fas fa-user"></i>
                        </div>
                        <h4 class="text-xl font-bold text-gray-900 dark:text-white">About Me</h4>
                    </div>
                    <p class="text-gray-700 dark:text-gray-300 leading-relaxed">{{ $data->resume ? $data->resume->description : '' }}</p>
                </div>

                @if ($data->resume && count($data->resume->skills) > 0)
                    <div class="bg-white dark:bg-gray-800 p-6 rounded-xl shadow-lg animate__animated animate__fadeInUp animate-on-scroll">
                        <div class="flex items-center mb-6">
                            <div class="w-10 h-10 flex items-center justify-center rounded-full bg-indigo-500/10 text-indigo-600 dark:bg-teal-500/10 dark:text-teal-400 mr-4 text-lg">
                                <i class="fas fa-code"></i>
                            </div>
                            <h4 class="text-xl font-bold text-gray-900 dark:text-white">Skills</h4>
                        </div>
                        <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                            @foreach ($data->resume->skills as $skill)
                                <div>
                                    <div class="flex justify-between mb-2">
                                        <span class="font-medium text-gray-800 dark:text-gray-200">{{ $skill->name }}</span>
                                        <span class="text-indigo-600 dark:text-teal-400 font-semibold">{{ $skill->rating * 20 }}%</span>
                                    </div>
                                    <div class="w-full bg-gray-200 rounded-full h-1.5 dark:bg-gray-700">
                                        <div class="bg-indigo-600 dark:bg-teal-500 h-1.5 rounded-full transition-all duration-1000 ease-out"
                                            style="width: 0;" data-progress="{{ $skill->rating * 20 }}"></div>
                                    </div>
                                </div>
                            @endforeach
                        </div>
                    </div>
                @endif
                
                @if ($data->resume && isset($data->resume->experiences) && count($data->resume->experiences) > 0)
                    <div class="bg-white dark:bg-gray-800 p-6 rounded-xl shadow-lg animate__animated animate__fadeInUp animate-on-scroll">
                        <div class="flex items-center mb-6">
                            <div class="w-10 h-10 flex items-center justify-center rounded-full bg-indigo-500/10 text-indigo-600 dark:bg-teal-500/10 dark:text-teal-400 mr-4 text-lg">
                                <i class="fas fa-briefcase"></i>
                            </div>
                            <h4 class="text-xl font-bold text-gray-900 dark:text-white">Experience</h4>
                        </div>
                        <div class="timeline-vertical relative pl-10 md:pl-12">
                            @foreach ($data->resume->experiences as $experience)
                                <div class="timeline-item mb-8 relative">
                                    <div class="timeline-badge absolute -left-6 md:-left-7 top-0 w-6 h-6 md:w-8 md:h-8 flex items-center justify-center rounded-full bg-indigo-600 dark:bg-teal-500 text-white shadow-md z-10">
                                        <i class="fas fa-building text-xs"></i>
                                    </div>
                                    <div class="timeline-content bg-gray-50 dark:bg-gray-700 p-4 rounded-lg shadow-sm ml-2">
                                        <h5 class="font-bold text-lg text-gray-900 dark:text-white">{{ $experience->title }}</h5>
                                        <p class="text-indigo-600 dark:text-teal-400 mb-1 font-medium">{{ $experience->company }}</p>
                                        <span class="inline-block px-3 py-1 text-xs font-semibold rounded-full bg-indigo-100 text-indigo-600 dark:bg-teal-900 dark:text-teal-300 mb-2">
                                            {{ \Carbon\Carbon::parse($experience->starting_date)->format('M Y') }} -
                                            {{ $experience->present ? 'Present' : \Carbon\Carbon::parse($experience->ending_date)->format('M Y') }}
                                        </span>
                                        @if ($experience->description)
                                            <p class="text-gray-600 dark:text-gray-400 text-sm mt-1">{{ $experience->description }}</p>
                                        @endif
                                    </div>
                                </div>
                            @endforeach
                        </div>
                    </div>
                @endif
                
                @if ($data->resume && count($data->resume->educations) > 0)
                    <div class="bg-white dark:bg-gray-800 p-6 rounded-xl shadow-lg animate__animated animate__fadeInUp animate-on-scroll">
                        <div class="flex items-center mb-6">
                            <div class="w-10 h-10 flex items-center justify-center rounded-full bg-indigo-500/10 text-indigo-600 dark:bg-teal-500/10 dark:text-teal-400 mr-4 text-lg">
                                <i class="fas fa-graduation-cap"></i>
                            </div>
                            <h4 class="text-xl font-bold text-gray-900 dark:text-white">Education</h4>
                        </div>
                        <div class="timeline-vertical relative pl-10 md:pl-12">
                            @foreach ($data->resume->educations as $education)
                                <div class="timeline-item mb-8 relative">
                                    <div class="timeline-badge absolute -left-6 md:-left-7 top-0 w-6 h-6 md:w-8 md:h-8 flex items-center justify-center rounded-full bg-indigo-600 dark:bg-teal-500 text-white shadow-md z-10">
                                        <i class="fas fa-university text-xs"></i>
                                    </div>
                                    <div class="timeline-content bg-gray-50 dark:bg-gray-700 p-4 rounded-lg shadow-sm ml-2">
                                        <h5 class="font-bold text-lg text-gray-900 dark:text-white">{{ $education->name }}</h5>
                                        <p class="text-indigo-600 dark:text-teal-400 mb-1 font-medium">{{ $education->school }}</p>
                                        <span class="inline-block px-3 py-1 text-xs font-semibold rounded-full bg-indigo-100 text-indigo-600 dark:bg-teal-900 dark:text-teal-300 mb-2">
                                            {{ \Carbon\Carbon::parse($education->starting_date)->format('M Y') }} -
                                            {{ $education->present ? 'Present' : \Carbon\Carbon::parse($education->ending_date)->format('M Y') }}
                                        </span>
                                        @if ($education->description)
                                            <p class="text-gray-600 dark:text-gray-400 text-sm mt-1">{{ $education->description }}</p>
                                        @endif
                                    </div>
                                </div>
                            @endforeach
                        </div>
                    </div>
                @endif

                @if ($data->resume && count($data->resume->certificates) > 0)
                    <div class="bg-white dark:bg-gray-800 p-6 rounded-xl shadow-lg animate__animated animate__fadeInUp animate-on-scroll">
                        <div class="flex items-center mb-6">
                            <div class="w-10 h-10 flex items-center justify-center rounded-full bg-indigo-500/10 text-indigo-600 dark:bg-teal-500/10 dark:text-teal-400 mr-4 text-lg">
                                <i class="fas fa-certificate"></i>
                            </div>
                            <h4 class="text-xl font-bold text-gray-900 dark:text-white">Certifications</h4>
                        </div>
                        <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                            @foreach ($data->resume->certificates as $certification)
                                <div class="bg-gray-50 dark:bg-gray-700 p-4 rounded-xl shadow-md transition duration-300 hover:shadow-lg hover:translate-y-[-3px] h-full">
                                    <div class="flex items-start mb-3">
                                        <div class="w-10 h-10 flex items-center justify-center rounded-full bg-indigo-500/10 text-indigo-600 dark:bg-teal-500/10 dark:text-teal-400 flex-shrink-0 mr-3 text-lg">
                                            <i class="fas fa-award"></i>
                                        </div>
                                        <div>
                                            <h5 class="font-semibold text-gray-900 dark:text-white mb-0.5">{{ $certification->name }}</h5>
                                            <p class="text-gray-500 dark:text-gray-400 text-sm">{{ $certification->organization }}</p>
                                        </div>
                                    </div>
                                    <div class="flex justify-between items-center mt-3">
                                        <span class="px-3 py-1 text-xs font-semibold rounded-full bg-indigo-100 text-indigo-600 dark:bg-teal-900 dark:text-teal-300">
                                            {{ \Carbon\Carbon::parse($certification->complete_date)->format('M Y') }}
                                        </span>
                                        @if ($certification->certificate_link)
                                            <a href="{{ $certification->certificate_link }}"
                                                target="_blank" class="text-sm font-medium text-indigo-600 hover:text-indigo-800 dark:text-teal-400 dark:hover:text-teal-300 transition duration-300">
                                                View <i class="fas fa-external-link-alt ml-1 text-xs"></i>
                                            </a>
                                        @endif
                                    </div>
                                </div>
                            @endforeach
                        </div>
                    </div>
                @endif
                
            </div>
        </div>
    </div>
</section>

    <section id="services" class="py-16 bg-white dark:bg-gray-800">
        <div class="container mx-auto px-4 sm:px-6 lg:px-8">
            <h2 class="section-title text-4xl font-bold text-center mb-12 text-gray-900 dark:text-white animate__animated animate__fadeInUp">
                My Services
            </h2>
            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-8">
                @if (isset($data->services) && $data->services->count() > 0)
                    @foreach ($data->services as $service)
                        <div class="animate__animated animate__fadeInUp animate-on-scroll">
                            <div class="bg-gray-50 dark:bg-gray-700 p-6 rounded-xl shadow-lg transition duration-300 hover:shadow-2xl hover:translate-y-[-5px] text-center h-full">
                                <div class="w-20 h-20 rounded-full mx-auto mb-4 flex items-center justify-center overflow-hidden bg-indigo-500/10 dark:bg-teal-500/10">
                                    <img src="{{ $service->image }}" alt="{{ $service->name }}"
                                         class="w-full h-full object-cover rounded-full transition duration-300 hover:scale-110">
                                </div>
                                <h5 class="font-bold text-xl mb-2 text-gray-900 dark:text-white">{{ $service->name }}</h5>
                                <p class="text-gray-600 dark:text-gray-400 text-sm">{{ Str::limit($service->description, 120, '...') }}</p>
                            </div>
                        </div>
                    @endforeach
                @else
                    <p class="text-center col-span-full text-gray-500 dark:text-gray-400">No Services Found.</p>
                @endif
            </div>
        </div>
    </section>

    <section id="portfolio" class="py-16 bg-gray-100 dark:bg-gray-900">
        <div class="container mx-auto px-4 sm:px-6 lg:px-8">
            <h2 class="section-title text-4xl font-bold text-center mb-12 text-gray-900 dark:text-white animate__animated animate__fadeInUp">
                My Work
            </h2>
            <p class="text-center text-gray-600 dark:text-gray-400 mb-10">Showcasing my best projects and creative solutions.</p>
            
            {{-- Example: Loop through projects (assuming $data->portfolio is available) --}}
            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-8">
                {{-- @foreach ($data->portfolio as $project) --}}
                    <div class="bg-white dark:bg-gray-800 rounded-xl shadow-lg overflow-hidden group transition duration-300 hover:shadow-2xl animate-on-scroll">
                        <img src="https://via.placeholder.com/600x400.png?text=Project+1" alt="Project 1" class="w-full h-56 object-cover transition duration-500 group-hover:scale-105">
                        <div class="p-5">
                            <h4 class="font-bold text-xl mb-1 text-gray-900 dark:text-white">Project Title Example</h4>
                            <p class="text-sm text-gray-600 dark:text-gray-400 mb-3">Web Development, UI/UX Design</p>
                            <a href="#" class="text-indigo-600 dark:text-teal-400 hover:text-indigo-800 dark:hover:text-teal-300 font-medium text-sm">
                                View Details <i class="fas fa-arrow-right ml-1"></i>
                            </a>
                        </div>
                    </div>
                {{-- @endforeach --}}
            </div>
        </div>
    </section>

    <section id="contact" class="py-16 bg-white dark:bg-gray-800">
        <div class="container mx-auto px-4 sm:px-6 lg:px-8">
            <h2 class="section-title text-4xl font-bold text-center mb-12 text-gray-900 dark:text-white animate__animated animate__fadeInUp">
                Get In Touch
            </h2>
            <div class="max-w-3xl mx-auto bg-gray-50 dark:bg-gray-700 p-8 rounded-xl shadow-2xl animate-on-scroll">
                <form action="#" method="POST" class="space-y-6">
                    <div>
                        <label for="name" class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-1">Name</label>
                        <input type="text" id="name" name="name" required
                            class="w-full p-3 border border-gray-300 dark:border-gray-600 rounded-lg bg-white dark:bg-gray-800 text-gray-900 dark:text-gray-100 focus:ring-indigo-500 focus:border-indigo-500">
                    </div>
                    <div>
                        <label for="email" class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-1">Email</label>
                        <input type="email" id="email" name="email" required
                            class="w-full p-3 border border-gray-300 dark:border-gray-600 rounded-lg bg-white dark:bg-gray-800 text-gray-900 dark:text-gray-100 focus:ring-indigo-500 focus:border-indigo-500">
                    </div>
                    <div>
                        <label for="message" class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-1">Message</label>
                        <textarea id="message" name="message" rows="4" required
                            class="w-full p-3 border border-gray-300 dark:border-gray-600 rounded-lg bg-white dark:bg-gray-800 text-gray-900 dark:text-gray-100 focus:ring-indigo-500 focus:border-indigo-500"></textarea>
                    </div>
                    <div class="text-center">
                        <button type="submit"
                            class="px-8 py-3 border border-transparent text-base font-medium rounded-full shadow-lg text-white bg-indigo-600 hover:bg-indigo-700 dark:bg-teal-500 dark:hover:bg-teal-600 transition duration-300">
                            Send Message <i class="fas fa-paper-plane ml-2"></i>
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </section>

    <div class="fixed bottom-6 right-6 z-50">
        <button id="fab-toggle"
            class="w-14 h-14 rounded-full bg-indigo-600 dark:bg-teal-500 text-white shadow-xl hover:bg-indigo-700 dark:hover:bg-teal-600 transition duration-300 transform hover:scale-110 focus:outline-none">
            <i class="fas fa-bars text-xl transition-transform duration-300" id="fab-icon"></i>
        </button>

        <div id="fab-menu" class="hidden absolute bottom-16 right-0 space-y-3 p-3 bg-white dark:bg-gray-800 rounded-xl shadow-2xl transition-all duration-300 origin-bottom-right scale-0">
            <a href="#home" class="fab-item group">
                <i class="fas fa-home text-lg text-indigo-600 dark:text-teal-400 group-hover:text-white transition"></i>
            </a>
            <a href="#resume" class="fab-item group">
                <i class="fas fa-file-alt text-lg text-indigo-600 dark:text-teal-400 group-hover:text-white transition"></i>
            </a>
            <a href="#services" class="fab-item group">
                <i class="fas fa-concierge-bell text-lg text-indigo-600 dark:text-teal-400 group-hover:text-white transition"></i>
            </a>
            <a href="#portfolio" class="fab-item group">
                <i class="fas fa-th-large text-lg text-indigo-600 dark:text-teal-400 group-hover:text-white transition"></i>
            </a>
            <a href="#contact" class="fab-item group">
                <i class="fas fa-envelope text-lg text-indigo-600 dark:text-teal-400 group-hover:text-white transition"></i>
            </a>
        </div>
    </div>

    <script>
        document.addEventListener('DOMContentLoaded', function() {
            
            // --- Scroll Animation Trigger ---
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
            animateOnScroll();
            window.addEventListener('scroll', animateOnScroll);

            // --- Animate progress bars for Tailwind ---
            const progressBars = document.querySelectorAll('[data-progress]');
            const animateProgressBars = () => {
                progressBars.forEach(bar => {
                    const barPosition = bar.getBoundingClientRect().top;
                    const windowHeight = window.innerHeight;
                    const progressValue = bar.getAttribute('data-progress');

                    // Check if element is in view and not already animated (style.width is '0px' initially)
                    if (barPosition < windowHeight - 100 && bar.style.width === '0px') {
                        bar.style.width = progressValue + '%';
                    }
                });
            };
            animateProgressBars();
            window.addEventListener('scroll', animateProgressBars);

            // --- FAB Navigation Toggle Logic ---
            const fabToggle = document.getElementById('fab-toggle');
            const fabMenu = document.getElementById('fab-menu');
            const fabIcon = document.getElementById('fab-icon');

            fabToggle.addEventListener('click', () => {
                const isMenuHidden = fabMenu.classList.contains('hidden');
                
                if (isMenuHidden) {
                    // Show Menu
                    fabMenu.classList.remove('hidden');
                    setTimeout(() => {
                        fabMenu.classList.remove('scale-0');
                        fabMenu.classList.add('scale-100');
                        fabIcon.classList.replace('fa-bars', 'fa-times');
                        fabIcon.classList.add('rotate-90'); 
                    }, 10); 
                } else {
                    // Hide Menu
                    fabMenu.classList.remove('scale-100');
                    fabMenu.classList.add('scale-0');
                    fabIcon.classList.replace('fa-times', 'fa-bars');
                    fabIcon.classList.remove('rotate-90');
                    setTimeout(() => {
                        fabMenu.classList.add('hidden');
                    }, 300); 
                }
            });
            
            // Close FAB menu on item click or outside click
            document.querySelectorAll('#fab-menu a').forEach(item => {
                item.addEventListener('click', () => {
                    // Trigger the click event on the main toggle button to close the menu
                    fabToggle.click();
                });
            });

        });
    </script>
</body>

</html>