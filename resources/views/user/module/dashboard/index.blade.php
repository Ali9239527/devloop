@extends('main.layout.main')

@section('content')
    <!-- Modern Dashboard Section -->
    <section class="dashboard-section d-flex align-items-center min-vh-100">
        <div class="container">
            <div class="row align-items-center">
                <!-- Left Content -->
                <div class="col-lg-6 order-lg-1 order-2">
                    <div class="dashboard-content">
                        <h1 class="display-4 fw-bold mb-3 animate__animated animate__fadeInDown">
                            Welcome, <span class="text-gradient">{{ auth()->user()->name }}</span>
                        </h1>
                        <!-- <div class="mb-4">
                            <button class="btn btn-primary" data-bs-toggle="modal" data-bs-target="#editProfileModal">
                                <i class="fas fa-user-edit me-2"></i>Edit Profile
                            </button>
                        </div> -->
                        
                        <div class="user-title mb-4 animate__animated animate__fadeInDown animate__delay-1s">
                            <span class="badge bg-primary-light text-dark fs-5 fw-normal">
                                {{ auth()->user()->resume->designation ?? 'Your Professional Title' }}
                            </span>
                        </div>
                        
                        <!-- Portfolio URL Section -->
                        <div class="portfolio-url-wrapper animate__animated animate__fadeInUp animate__delay-2s">
                            <div class="card border-0 shadow-sm rounded-3 overflow-hidden">
                                <div class="card-body p-4">
                                    <div class="d-flex justify-content-between align-items-center mb-3">
                                        <h5 class="mb-0 text-dark">
                                            <i class="fas fa-globe me-2 text-primary"></i> Your Portfolio Link
                                        </h5>
                                        <span class="badge bg-success bg-opacity-10 text-success">
                                            <i class="fas fa-check-circle me-1"></i> Live
                                        </span>
                                    </div>
                                    
                                    <p class="text-muted mb-3">
                                        Share this unique URL to showcase your professional portfolio
                                    </p>
                                    
                                    <div class="url-display-box bg-light rounded-3 p-3 mb-3 position-relative">
                                        <div class="d-flex justify-content-between align-items-center">
                                            <span id="portfolioUrl" class="text-truncate pe-3">
                                                {{ route('portfolio', auth()->user()->user_name) }}
                                            </span>
                                            <button class="btn btn-sm btn-icon copy-btn" type="button">
                                                <i class="far fa-copy"></i>
                                            </button>
                                        </div>
                                        <div class="copy-success-message"></div>
                                    </div>
                                    
                                    <div class="d-grid">
                                        <a href="{{ route('portfolio', auth()->user()->user_name) }}" 
                                           class="btn btn-primary btn-lg px-4"
                                           target="_blank">
                                            <i class="fas fa-external-link-alt me-2"></i> Visit Your Portfolio
                                        </a>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Right Content (Image) -->
                <div class="col-lg-6 order-lg-2 order-1 text-center mb-5 mb-lg-0 animate__animated animate__fadeIn">
                    <div class="profile-image-container position-relative d-inline-block">
                        <div class="shape-overlay"></div>
                        <img src="{{ auth()->user()->profile_image ?? auth()->user()->resume->image ?? asset('landing/assets/img/default.jpeg') }}"
                            alt="Profile Picture" class="img-fluid rounded-circle shadow-lg profile-image">
                        <div class="circle-shape circle-1"></div>
                        <div class="circle-shape circle-2"></div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <div class="modal fade" id="editProfileModal" tabindex="-1" aria-labelledby="editProfileLabel" aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title" id="editProfileLabel">Edit Profile</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <form method="POST" action="{{ route('user.profile.update') }}">
                    @csrf
                    <div class="modal-body">
                        <div class="mb-3">
                            <label class="form-label">Name</label>
                            <input type="text" name="name" class="form-control" value="{{ auth()->user()->name }}" required>
                        </div>
                        <div class="mb-3">
                            <label class="form-label">Password</label>
                            <input type="password" name="password" class="form-control" placeholder="Leave blank to keep current">
                        </div>
                    </div>
                    <div class="modal-footer">
                        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
                        <button type="submit" class="btn btn-primary">Save Changes</button>
                    </div>
                </form>
            </div>
        </div>
    </div>

    <style>
        /* Custom Variables */
        :root {
            --primary: #6c63ff;
            --primary-dark: #5949e4;
            --primary-light: rgba(108, 99, 255, 0.1);
            --dark: #1e293b;
            --light: #f8fafc;
            --transition: all 0.3s ease;
        }

        /* Dashboard Section */
        .dashboard-section {
            background: linear-gradient(135deg, #f9fafb 0%, #f1f5f9 100%);
            /* padding: 100px 0; */
        }

        .text-gradient {
            background: linear-gradient(90deg, var(--primary), var(--primary-dark));
            -webkit-background-clip: text;
            background-clip: text;
            color: transparent;
            font-size: 1.75rem;
            font-weight: 500;
            position: relative;
            display: inline-block;
        }

        /* Portfolio URL Wrapper */
        .portfolio-url-wrapper {
            max-width: 600px;
        }
        
        .portfolio-url-wrapper .card {
            border: none;
            background: white;
            transition: var(--transition);
            border-radius: 12px;
            overflow: hidden;
        }
        
        .portfolio-url-wrapper .card:hover {
            transform: translateY(-5px);
            box-shadow: 0 15px 30px rgba(0, 0, 0, 0.1);
        }

        /* URL Display Box */
        .url-display-box {
            border: 1px solid rgba(0, 0, 0, 0.05);
            transition: var(--transition);
        }
        
        .url-display-box:hover {
            border-color: var(--primary-light);
        }
        
        .copy-btn {
            background: var(--primary);
            color: white;
            width: 36px;
            height: 36px;
            display: flex;
            align-items: center;
            justify-content: center;
            border-radius: 8px;
            transition: var(--transition);
        }
        
        .copy-btn:hover {
            background: var(--primary-dark);
            transform: scale(1.05);
        }
        
        .copy-btn.copied {
            background: #28a745;
        }
        
        .copy-success-message {
            position: absolute;
            bottom: -25px;
            left: 0;
            width: 100%;
            text-align: center;
            font-size: 0.8rem;
            color: #28a745;
            opacity: 0;
            transition: var(--transition);
        }
        
        .copy-success-message.show {
            opacity: 1;
        }

        /* Profile Image Styling */
        .profile-image-container {
            position: relative;
            z-index: 1;
        }

        .profile-image {
            width: 350px;
            height: 350px;
            object-fit: cover;
            border: 8px solid white;
            position: relative;
            z-index: 2;
            transition: var(--transition);
        }

        .profile-image:hover {
            transform: scale(1.03);
        }

        .shape-overlay {
            position: absolute;
            width: 100%;
            height: 100%;
            background: linear-gradient(135deg, var(--primary), var(--primary-dark));
            border-radius: 50%;
            top: 20px;
            left: 20px;
            z-index: 1;
        }

        .circle-shape {
            position: absolute;
            border-radius: 50%;
            background: rgba(108, 99, 255, 0.1);
            z-index: 0;
        }

        .circle-1 {
            width: 150px;
            height: 150px;
            top: -50px;
            left: -50px;
            animation: float 6s ease-in-out infinite;
        }

        .circle-2 {
            width: 100px;
            height: 100px;
            bottom: -30px;
            right: -30px;
            animation: float 8s ease-in-out infinite reverse;
        }

        /* Buttons */
        .btn-primary {
            background: linear-gradient(135deg, var(--primary), var(--primary-dark));
            border: none;
            font-weight: 500;
            transition: var(--transition);
            border-radius: 10px;
        }

        .btn-primary:hover {
            transform: translateY(-3px);
            box-shadow: 0 10px 20px rgba(108, 99, 255, 0.3);
        }

        /* Animations */
        @keyframes float {
            0%, 100% {
                transform: translateY(0);
            }
            50% {
                transform: translateY(-20px);
            }
        }

        /* Responsive Adjustments */
        @media (max-width: 992px) {
            .profile-image {
                width: 280px;
                height: 280px;
            }
        }

        @media (max-width: 768px) {
            .profile-image {
                width: 220px;
                height: 220px;
            }
            
            .dashboard-content h1 {
                font-size: 2.5rem;
            }
        }

        @media (max-width: 576px) {
            .profile-image {
                width: 200px;
                height: 200px;
            }
            
            .dashboard-content h1 {
                font-size: 2rem;
            }
            
            .portfolio-url-wrapper .btn-lg {
                padding: 0.75rem 1.5rem;
            }
            
            .url-display-box {
                padding: 1rem;
            }
        }
    </style>



<script>
document.addEventListener('DOMContentLoaded', function() {
    // Copy URL functionality
    const copyBtn = document.querySelector('.copy-btn');
    const portfolioUrl = document.getElementById('portfolioUrl');
    const successMessage = document.querySelector('.copy-success-message');
    
    if (copyBtn) {
        copyBtn.addEventListener('click', function() {
            // Create a temporary textarea element
            const textarea = document.createElement('textarea');
            textarea.value = portfolioUrl.textContent;
            textarea.style.position = 'fixed';  // Prevent scrolling to bottom
            document.body.appendChild(textarea);
            textarea.select();
            
            try {
                // Execute copy command
                const successful = document.execCommand('copy');
                if (successful) {
                    // Visual feedback
                    copyBtn.innerHTML = '<i class="fas fa-check"></i>';
                    copyBtn.classList.add('copied');
                    successMessage.textContent = 'Copied to clipboard!';
                    successMessage.classList.add('show');
                    
                    // Reset after 2 seconds
                    setTimeout(() => {
                        copyBtn.innerHTML = '<i class="far fa-copy"></i>';
                        copyBtn.classList.remove('copied');
                        successMessage.classList.remove('show');
                    }, 2000);
                }
            } catch (err) {
                console.error('Failed to copy text: ', err);
            }
            
            // Clean up
            document.body.removeChild(textarea);
        });
    }
});
</script>
@endsection
