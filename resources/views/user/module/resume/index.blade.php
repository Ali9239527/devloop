@extends('main.layout.main')

@section('content')
    <div class="modern-resume-wrapper">
        @if ($data)
            <!-- Modern Minimal Resume -->
            <div class="modern-resume">
                <!-- Profile Header -->
                <div class="profile-card">
                    <div class="profile-image-container">
                        <div class="image-wrapper">
                            <img src="{{ asset($data->image ?? 'images/default-profile.png') }}" 
                                 alt="{{ $data->user->name ?? 'Profile' }}"
                                 class="profile-avatar">
                            <div class="online-indicator"></div>
                        </div>
                    </div>
                    
                    <div class="profile-info">
                        <h1 class="profile-name">{{ $data->user->name ?? 'Your Name' }}</h1>
                        <p class="profile-title">{{ $data->designation ?? 'Professional Title' }}</p>
                        
                        <!-- Minimal Contact Info -->
                        <div class="contact-minimal">
                            @if ($data->email)
                                <a href="mailto:{{ $data->email }}" class="contact-item">
                                    <span class="contact-icon">✉️</span>
                                    <span class="contact-text">{{ $data->email }}</span>
                                </a>
                            @endif
                            
                            @if ($data->phone1)
                                <a href="tel:{{ $data->phone1 }}" class="contact-item">
                                    <span class="contact-icon">📱</span>
                                    <span class="contact-text">{{ $data->phone1 }}</span>
                                </a>
                            @endif
                        </div>
                    </div>
                </div>

                <!-- Quick Stats (Optional) -->
                <div class="stats-grid">
                    @if (count($data->skills) > 0)
                        <div class="stat-card">
                            <div class="stat-number">{{ count($data->skills) }}</div>
                            <div class="stat-label">Skills</div>
                        </div>
                    @endif
                    
                    @if (count($data->experiences) > 0)
                        <div class="stat-card">
                            <div class="stat-number">{{ count($data->experiences) }}</div>
                            <div class="stat-label">Experiences</div>
                        </div>
                    @endif
                    
                    @if (count($data->educations) > 0)
                        <div class="stat-card">
                            <div class="stat-number">{{ count($data->educations) }}</div>
                            <div class="stat-label">Education</div>
                        </div>
                    @endif
                    
                    @if (count($data->languages) > 0)
                        <div class="stat-card">
                            <div class="stat-number">{{ count($data->languages) }}</div>
                            <div class="stat-label">Languages</div>
                        </div>
                    @endif
                </div>

                <!-- Edit Button -->
                <div class="action-section">
                    <a href="{{ route('user.resume.edit', $data->id) }}" class="modern-edit-btn">
                        <span class="btn-icon">✏️</span>
                        Edit Profile
                    </a>
                </div>
            </div>
        @else
            <!-- Empty State -->
            <div class="empty-state-modern">
                <div class="empty-illustration">
                    <div class="illustration-circle">
                        <span class="illustration-icon">📄</span>
                    </div>
                </div>
                <h2 class="empty-title">No Resume Found</h2>
                <p class="empty-description">Create your professional profile to showcase your expertise</p>
                <a href="{{ route('user.resume.create') }}" class="modern-create-btn">
                    <span class="btn-icon">+</span>
                    Create Resume
                </a>
            </div>
        @endif
    </div>

    <style>
        /* Modern Minimal Styles */
        :root {
            --primary: #00dbac;
            --primary-light: rgba(0, 219, 172, 0.1);
            --dark: #1a1a1a;
            --gray: #666;
            --light-gray: #f5f5f5;
            --white: #ffffff;
            --shadow: 0 10px 40px rgba(0, 0, 0, 0.08);
            --radius-lg: 24px;
            --radius-md: 16px;
            --radius-sm: 12px;
        }

        .modern-resume-wrapper {
            max-width: 800px;
            margin: 2rem auto;
            padding: 0 1rem;
        }

        /* Modern Resume Card */
        .modern-resume {
            background: var(--white);
            border-radius: var(--radius-lg);
            box-shadow: var(--shadow);
            padding: 3rem;
            margin-bottom: 2rem;
        }

        /* Profile Card */
        .profile-card {
            display: flex;
            align-items: center;
            gap: 2.5rem;
            margin-bottom: 3rem;
        }

        .profile-image-container {
            flex-shrink: 0;
        }

        .image-wrapper {
            position: relative;
            width: 140px;
            height: 140px;
        }

        .profile-avatar {
            width: 100%;
            height: 100%;
            border-radius: 50%;
            object-fit: cover;
            border: 6px solid var(--white);
            box-shadow: 0 8px 32px rgba(0, 0, 0, 0.12);
            transition: transform 0.3s ease;
        }

        .profile-avatar:hover {
            transform: scale(1.05);
        }

        .online-indicator {
            position: absolute;
            bottom: 10px;
            right: 10px;
            width: 20px;
            height: 20px;
            background: #00d924;
            border: 3px solid var(--white);
            border-radius: 50%;
            box-shadow: 0 2px 8px rgba(0, 217, 36, 0.3);
        }

        .profile-info {
            flex-grow: 1;
        }

        .profile-name {
            margin: 0 0 0.5rem 0;
            font-size: 2.5rem;
            font-weight: 800;
            background: linear-gradient(135deg, var(--dark) 0%, #333 100%);
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
            background-clip: text;
            letter-spacing: -0.5px;
        }

        .profile-title {
            margin: 0 0 1.5rem 0;
            font-size: 1.2rem;
            color: var(--primary);
            font-weight: 600;
            letter-spacing: 1px;
            text-transform: uppercase;
        }

        /* Contact Minimal */
        .contact-minimal {
            display: flex;
            flex-direction: column;
            gap: 0.75rem;
        }

        .contact-item {
            display: inline-flex;
            align-items: center;
            gap: 0.75rem;
            text-decoration: none;
            padding: 0.75rem 1rem;
            background: var(--light-gray);
            border-radius: var(--radius-sm);
            transition: all 0.2s ease;
            width: fit-content;
        }

        .contact-item:hover {
            background: var(--primary-light);
            transform: translateX(5px);
        }

        .contact-icon {
            font-size: 1.1rem;
        }

        .contact-text {
            color: var(--dark);
            font-size: 0.95rem;
            font-weight: 500;
        }

        /* Stats Grid */
        .stats-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(150px, 1fr));
            gap: 1rem;
            margin-bottom: 3rem;
        }

        .stat-card {
            background: var(--light-gray);
            border-radius: var(--radius-md);
            padding: 1.5rem;
            text-align: center;
            transition: all 0.3s ease;
            border: 2px solid transparent;
        }

        .stat-card:hover {
            border-color: var(--primary);
            transform: translateY(-5px);
        }

        .stat-number {
            font-size: 2.5rem;
            font-weight: 800;
            color: var(--primary);
            line-height: 1;
            margin-bottom: 0.5rem;
        }

        .stat-label {
            font-size: 0.9rem;
            color: var(--gray);
            font-weight: 500;
            text-transform: uppercase;
            letter-spacing: 1px;
        }

        /* Action Section */
        .action-section {
            text-align: center;
            padding-top: 2rem;
            border-top: 2px solid var(--light-gray);
        }

        /* Buttons */
        .modern-edit-btn,
        .modern-create-btn {
            display: inline-flex;
            align-items: center;
            gap: 0.75rem;
            padding: 1rem 2rem;
            background: var(--primary);
            color: var(--white);
            border-radius: var(--radius-md);
            text-decoration: none;
            font-weight: 600;
            font-size: 1rem;
            transition: all 0.3s ease;
            border: none;
            cursor: pointer;
            box-shadow: 0 4px 20px rgba(0, 219, 172, 0.3);
        }

        .modern-edit-btn:hover,
        .modern-create-btn:hover {
            transform: translateY(-3px);
            box-shadow: 0 8px 30px rgba(0, 219, 172, 0.4);
            background: #00c9a0;
        }

        .btn-icon {
            font-size: 1.2rem;
        }

        /* Empty State */
        .empty-state-modern {
            text-align: center;
            padding: 5rem 2rem;
        }

        .empty-illustration {
            margin-bottom: 2rem;
        }

        .illustration-circle {
            width: 120px;
            height: 120px;
            background: var(--primary-light);
            border-radius: 50%;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            margin: 0 auto;
        }

        .illustration-icon {
            font-size: 3rem;
        }

        .empty-title {
            font-size: 1.8rem;
            color: var(--dark);
            margin-bottom: 0.75rem;
            font-weight: 700;
        }

        .empty-description {
            color: var(--gray);
            margin-bottom: 2rem;
            font-size: 1.1rem;
            max-width: 400px;
            margin-left: auto;
            margin-right: auto;
            line-height: 1.5;
        }

        /* Responsive Design */
        @media (max-width: 768px) {
            .modern-resume {
                padding: 2rem;
            }
            
            .profile-card {
                flex-direction: column;
                text-align: center;
                gap: 1.5rem;
            }
            
            .profile-name {
                font-size: 2rem;
            }
            
            .contact-item {
                margin: 0 auto;
            }
            
            .stats-grid {
                grid-template-columns: repeat(2, 1fr);
            }
        }

        @media (max-width: 480px) {
            .stats-grid {
                grid-template-columns: 1fr;
            }
            
            .image-wrapper {
                width: 120px;
                height: 120px;
            }
        }

        /* Animations */
        @keyframes fadeInUp {
            from {
                opacity: 0;
                transform: translateY(20px);
            }
            to {
                opacity: 1;
                transform: translateY(0);
            }
        }

        .profile-card,
        .stats-grid,
        .action-section {
            animation: fadeInUp 0.6s ease-out forwards;
        }

        .stat-card:nth-child(1) { animation-delay: 0.1s; }
        .stat-card:nth-child(2) { animation-delay: 0.2s; }
        .stat-card:nth-child(3) { animation-delay: 0.3s; }
        .stat-card:nth-child(4) { animation-delay: 0.4s; }
    </style>

    <script>
        // Simple hover animations
        document.addEventListener('DOMContentLoaded', function() {
            // Add ripple effect to buttons
            const buttons = document.querySelectorAll('.modern-edit-btn, .modern-create-btn');
            
            buttons.forEach(button => {
                button.addEventListener('click', function(e) {
                    const ripple = document.createElement('span');
                    const rect = this.getBoundingClientRect();
                    const size = Math.max(rect.width, rect.height);
                    const x = e.clientX - rect.left - size / 2;
                    const y = e.clientY - rect.top - size / 2;
                    
                    ripple.style.cssText = `
                        position: absolute;
                        border-radius: 50%;
                        background: rgba(255, 255, 255, 0.6);
                        transform: scale(0);
                        animation: ripple 0.6s linear;
                        width: ${size}px;
                        height: ${size}px;
                        top: ${y}px;
                        left: ${x}px;
                        pointer-events: none;
                    `;
                    
                    this.style.position = 'relative';
                    this.style.overflow = 'hidden';
                    this.appendChild(ripple);
                    
                    setTimeout(() => ripple.remove(), 600);
                });
            });

            // Add CSS for ripple animation
            const style = document.createElement('style');
            style.textContent = `
                @keyframes ripple {
                    to {
                        transform: scale(4);
                        opacity: 0;
                    }
                }
            `;
            document.head.appendChild(style);
        });
    </script>
@endsection