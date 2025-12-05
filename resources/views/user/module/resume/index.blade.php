@extends('main.layout.main')

@section('content')
    <div class="resume-wrapper  mb-4 pb-4">
        @if ($data)
            <!-- Modern Resume Card -->
            <div class="resume-card">
                <!-- Header with Profile -->
                <div class="resume-header">
                    <div class="profile-container">
                        <div class="profile-image-wrapper">
                            <img src="{{ asset($data->image ?? 'images/default-profile.png') }}" alt="Profile"
                                class="profile-image">
                            <div class="status-indicator"></div>
                        </div>
                        <div class="profile-text">
                            <h1>{{ $data->user->name ?? 'Your Name' }}</h1>
                            <div class="title-badge">{{ $data->designation ?? 'Professional Title' }}</div>
                            <div class="contact-links">
                                @if ($data->email)
                                    <a href="mailto:{{ $data->email }}" class="contact-link">
                                        <i class="fas fa-envelope"></i>
                                        <span>{{ $data->email }}</span>
                                    </a>
                                @endif
                                @if ($data->phone1)
                                    <a href="tel:{{ $data->phone1 }}" class="contact-link">
                                        <i class="fas fa-phone-alt"></i>
                                        <span>{{ $data->phone1 }}</span>
                                    </a>
                                @endif
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Resume Content Grid -->
                <div class="resume-grid">
                    <!-- Left Column -->
                    <div class="resume-column">
                        @if (count($data->skills) > 0)
                            <section class="resume-section">
                                <div class="section-header">
                                    <i class="fas fa-code section-icon"></i>
                                    <h2>Skills</h2>
                                </div>
                                <div class="skills-container">
                                    @foreach ($data->skills as $skill)
                                        <div class="skill-meter">
                                            <div class="skill-info">
                                                <span>{{ $skill->name }}</span>
                                                <span>{{ $skill->rating * 20 }}%</span>
                                            </div>
                                            <div class="progress-bar">
                                                <div class="progress-fill" style="width: {{ $skill->rating * 20 }}%"></div>
                                            </div>
                                        </div>
                                    @endforeach
                                </div>
                            </section>
                        @endif
                        @if (count($data->languages) > 0)
                            <section class="resume-section">
                                <div class="section-header">
                                    <i class="fas fa-language section-icon"></i>
                                    <h2>Languages</h2>
                                </div>
                                <div class="languages-grid">
                                    @foreach ($data->languages as $language)
                                        <div class="language-item">
                                            <span>{{ $language->name }}</span>

                                        </div>
                                    @endforeach
                                </div>
                            </section>
                        @endif
                    </div>

                    <!-- Right Column -->
                    <div class="resume-column">
                        @if (count($data->experiences) > 0)
                            <section class="resume-section">
                                <div class="section-header">
                                    <i class="fas fa-briefcase section-icon"></i>
                                    <h2>Experience</h2>
                                </div>
                                <div class="timeline">
                                    @foreach ($data->experiences as $exp)
                                        <div class="timeline-item">
                                            <div class="timeline-marker"></div>
                                            <div class="timeline-content">
                                                <h3>{{ $exp->title }}</h3>
                                                <div class="company-info">
                                                    <span class="company-name">{{ $exp->company }}</span>
                                                    <span class="duration">{{ $exp->start_date }} -
                                                        {{ ($exp->present ?? false) ? 'Present' : ($exp->end_date ?? '') }}</span>
                                                </div>
                                                @if ($exp->description)
                                                    <p class="job-description">{{ $exp->description }}</p>
                                                @endif
                                            </div>
                                        </div>
                                    @endforeach
                                </div>
                            </section>
                        @endif

                        @if (count($data->educations) > 0)
                            <section class="resume-section">
                                <div class="section-header">
                                    <i class="fas fa-graduation-cap section-icon"></i>
                                    <h2>Education</h2>
                                </div>
                                <div class="timeline">
                                    @foreach ($data->educations as $edu)
                                        <div class="timeline-item">
                                            <div class="timeline-marker"></div>
                                            <div class="timeline-content">
                                                <h3>{{ $edu->name }}</h3>
                                                <div class="education-info">
                                                    <span class="institution">{{ $edu->school }}</span>
                                                    <span class="duration">{{ $edu->starting_date }} -
                                                        {{ $edu->ending_date ?? 'Present' }}</span>
                                                </div>
                                            </div>
                                        </div>
                                    @endforeach
                                </div>
                            </section>
                        @endif
                    </div>
                </div>

                <!-- Footer with Edit Button -->
                <div class="resume-footer">
                    <a href="{{ route('user.resume.edit', $data->id) }}" class="edit-button">
                        <i class="fas fa-edit"></i> Edit Resume
                    </a>
                </div>
            </div>
        @else
            <!-- Empty State -->
            <div class="empty-resume">
                <div class="empty-content">
                    <div class="empty-icon">
                        <i class="fas fa-file-alt"></i>
                    </div>
                    <h2>No Resume Found</h2>
                    <p>Create your professional resume to showcase your skills and experience</p>
                    <a href="{{ route('user.resume.create') }}" class="create-button">
                        <i class="fas fa-plus"></i> Create Resume
                    </a>
                </div>
            </div>
        @endif
    </div>

    <style>
        /* Base Styles */
        :root {
            --primary: #00dbac;
            --primary-light: #a5b4fc;
            --dark: #2d3748;
            --gray: #718096;
            --light-gray: #e2e8f0;
            --lighter-gray: #f7fafc;
            --white: #ffffff;
        }

        .resume-wrapper {
            max-width: 1000px;
            margin: 2rem auto;
            padding: 0 1rem;
            font-family: 'Inter', -apple-system, BlinkMacSystemFont, sans-serif;
        }

        /* Resume Card */
        .resume-card {
            background: var(--white);
            border-radius: 18px;
            border: 1px solid var(--light-gray);
            box-shadow: 0 18px 45px rgba(0, 0, 0, 0.08);
            overflow: hidden;
        }

        /* Header Section */
        .resume-header {
            background: linear-gradient(135deg, var(--primary), #02d4a7);
            padding: 2.75rem;
            color: var(--white);
        }

        .profile-container {
            display: flex;
            align-items: center;
            gap: 2rem;
        }

        .profile-image-wrapper {
            position: relative;
            width: 120px;
            height: 120px;
        }

        .profile-image {
            width: 100%;
            height: 100%;
            border-radius: 50%;
            object-fit: cover;
            border: 4px solid rgba(255, 255, 255, 0.2);
        }

        .status-indicator {
            position: absolute;
            bottom: 8px;
            right: 8px;
            width: 16px;
            height: 16px;
            background: #4ade80;
            border: 2px solid var(--white);
            border-radius: 50%;
        }

        .profile-text h1 {
            margin: 0;
            font-size: 2rem;
            font-weight: 700;
            line-height: 1.2;
        }

        .title-badge {
            display: inline-block;
            background: rgba(255, 255, 255, 0.15);
            padding: 0.5rem 1rem;
            border-radius: 20px;
            margin: 0.5rem 0;
            font-size: 0.9rem;
            font-weight: 500;
        }

        .contact-links {
            display: flex;
            flex-direction: column;
            gap: 0.5rem;
            margin-top: 1rem;
        }

        .contact-link {
            display: flex;
            align-items: center;
            gap: 0.75rem;
            color: var(--white);
            text-decoration: none;
            opacity: 0.9;
            transition: opacity 0.2s;
        }

        .contact-link:hover {
            opacity: 1;
        }

        .contact-link i {
            font-size: 1rem;
        }

        /* Resume Grid Layout */
        .resume-grid {
            display: grid;
            grid-template-columns: 1fr 2fr;
            gap: 2.25rem;
            padding: 2.75rem;
        }

        @media (max-width: 768px) {
            .resume-grid {
                grid-template-columns: 1fr;
            }

            .profile-container {
                flex-direction: column;
                text-align: center;
            }
        }

        /* Section Styles */
        .resume-section {
            margin-bottom: 2.5rem;
        }

        .section-header {
            display: flex;
            align-items: center;
            gap: 0.75rem;
            margin-bottom: 1.5rem;
        }

        .section-header h2 {
            margin: 0;
            font-size: 1.3rem;
            font-weight: 700;
            color: var(--dark);
        }

        .section-icon {
            color: var(--primary);
            font-size: 1.1rem;
            background: rgba(0, 219, 172, 0.12);
            width: 38px;
            height: 38px;
            border-radius: 12px;
            display: flex;
            align-items: center;
            justify-content: center;
        }

        /* Skills Section */
        .skills-container {
            display: flex;
            flex-direction: column;
            gap: 1rem;
        }

        .skill-meter {
            margin-bottom: 1rem;
        }

        .skill-info {
            display: flex;
            justify-content: space-between;
            margin-bottom: 0.5rem;
            font-size: 0.9rem;
        }

        .progress-bar {
            height: 6px;
            background: var(--light-gray);
            border-radius: 3px;
            overflow: hidden;
        }

        .progress-fill {
            height: 100%;
            background: var(--primary);
            border-radius: 3px;
            transition: width 1s ease-in-out;
        }

        /* Languages Section */
        .languages-grid {
            display: grid;
            gap: 1rem;
        }

        .language-item {
            display: flex;
            justify-content: space-between;
            align-items: center;
        }

        .proficiency-dots {
            display: flex;
            gap: 6px;
        }

        .dot {
            width: 10px;
            height: 10px;
            border-radius: 50%;
            background: var(--light-gray);
        }

        .dot.active {
            background: var(--primary);
        }

        /* Timeline Styles */
        .timeline {
            position: relative;
            padding-left: 24px;
        }

        .timeline::before {
            content: '';
            position: absolute;
            left: 7px;
            top: 0;
            bottom: 0;
            width: 2px;
            background: var(--light-gray);
        }

        .timeline-item {
            position: relative;
            margin-bottom: 1.75rem;
        }

        .timeline-marker {
            position: absolute;
            left: -24px;
            top: 6px;
            width: 14px;
            height: 14px;
            border-radius: 50%;
            background: var(--white);
            border: 3px solid var(--primary);
            box-shadow: 0 6px 12px rgba(0,0,0,0.08);
            z-index: 1;
        }

        .timeline-content h3 {
            margin: 0 0 0.25rem 0;
            font-size: 1.1rem;
            font-weight: 600;
            color: var(--dark);
        }

        .company-info,
        .education-info {
            display: flex;
            flex-wrap: wrap;
            gap: 0.75rem;
            margin-bottom: 0.5rem;
            font-size: 0.9rem;
        }

        .company-name {
            font-weight: 700;
            color: var(--gray);
        }

        .institution {
            font-weight: 500;
            color: var(--gray);
        }

        .duration {
            color: var(--gray);
            opacity: 0.8;
        }

        .job-description {
            margin: 0.5rem 0 0 0;
            color: var(--gray);
            font-size: 0.9rem;
            line-height: 1.5;
        }

        /* Footer */
        .resume-footer {
            padding: 1.75rem 2.75rem;
            border-top: 1px solid var(--light-gray);
            text-align: center;
        }

        .edit-button {
            display: inline-flex;
            align-items: center;
            gap: 0.5rem;
            padding: 0.85rem 1.6rem;
            background: var(--primary);
            color: var(--white);
            border-radius: 10px;
            text-decoration: none;
            font-weight: 600;
            transition: all 0.2s;
        }

        .edit-button:hover {
            background: #5a52e0;
            transform: translateY(-2px);
            box-shadow: 0 4px 12px rgba(108, 99, 255, 0.2);
        }

        /* Empty State */
        .empty-resume {
            display: flex;
            justify-content: center;
            align-items: center;
            min-height: 60vh;
        }

        .empty-content {
            text-align: center;
            max-width: 400px;
        }

        .empty-icon {
            font-size: 3rem;
            color: var(--primary);
            margin-bottom: 1.5rem;
        }

        .empty-icon i {
            background: rgba(108, 99, 255, 0.1);
            width: 80px;
            height: 80px;
            border-radius: 50%;
            display: inline-flex;
            align-items: center;
            justify-content: center;
        }

        .empty-content h2 {
            color: var(--dark);
            margin-bottom: 0.75rem;
            font-size: 1.5rem;
        }

        .empty-content p {
            color: var(--gray);
            margin-bottom: 1.5rem;
            line-height: 1.5;
        }

        .create-button {
            display: inline-flex;
            align-items: center;
            gap: 0.5rem;
            padding: 0.75rem 1.5rem;
            background: var(--primary);
            color: var(--white);
            border-radius: 8px;
            text-decoration: none;
            font-weight: 500;
            transition: all 0.2s;
        }

        .create-button:hover {
            background: #5a52e0;
            transform: translateY(-2px);
            box-shadow: 0 4px 12px rgba(108, 99, 255, 0.2);
        }
    </style>

    <script>
        // Animate progress bars when they come into view
        document.addEventListener('DOMContentLoaded', function() {
            const progressBars = document.querySelectorAll('.progress-fill');

            const animateOnScroll = function() {
                progressBars.forEach(bar => {
                    const barPosition = bar.getBoundingClientRect().top;
                    const windowHeight = window.innerHeight;

                    if (barPosition < windowHeight - 100) {
                        const width = bar.parentElement.previousElementSibling.lastElementChild
                            .textContent;
                        bar.style.width = width;
                    }
                });
            };

            // Initial check
            animateOnScroll();

            // Check on scroll
            window.addEventListener('scroll', animateOnScroll);
        });
    </script>
@endsection
