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