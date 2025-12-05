<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>DEVLOOP | Sign Up</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <link href="https://fonts.googleapis.com/css2?family=Outfit:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    <style>
        :root {
            --primary: #6366f1;
            --primary-dark: #4f46e5;
            --secondary: #ec4899;
            --dark: #1e293b;
            --light: #f8fafc;
            --gradient: linear-gradient(135deg, var(--primary), var(--secondary));
            --transition: all 0.4s cubic-bezier(0.175, 0.885, 0.32, 1.275);
        }

        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
            font-family: 'Outfit', sans-serif;
        }

        body {
            background-color: #f8fafc;
            min-height: 100vh;
            display: flex;
            align-items: center;
            justify-content: center;
            padding: 20px;
        }

        /* Desktop design */
        .desktop-container {
            display: flex;
            width: 100%;
            max-width: 1000px;
            background: #fff;
            border-radius: 24px;
            overflow: hidden;
            box-shadow: 0 25px 50px rgba(0, 0, 0, 0.15);
        }

        .desktop-form-section {
            flex: 1;
            display: flex;
            flex-direction: column;
            justify-content: center;
            padding: 50px;
        }

        .desktop-image-section {
            flex: 1;
            background: var(--gradient);
            display: flex;
            flex-direction: column;
            justify-content: center;
            align-items: center;
            padding: 40px;
            color: white;
            position: relative;
            overflow: hidden;
        }

        .desktop-image-section::before {
            content: '';
            position: absolute;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            background: url('data:image/svg+xml;utf8,<svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 100 100" width="100" height="100" opacity="0.1"><circle cx="50" cy="50" r="40" stroke="white" stroke-width="10" fill="none" /></svg>');
            background-size: cover;
            opacity: 0.1;
        }

        /* Mobile design */
        .mobile-container {
            width: 100%;
            max-width: 400px;
            background: #fff;
            border-radius: 24px;
            overflow: hidden;
            padding: 30px;
            /* No shadow for mobile */
        }

        .logo {
            text-align: center;
            margin-bottom: 30px;
        }

        .logo-icon {
            font-size: 40px;
            background: var(--gradient);
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
            margin-bottom: 10px;
        }

        .logo-text {
            font-size: 28px;
            font-weight: 800;
            background: var(--gradient);
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
        }

        .welcome-text {
            text-align: center;
            margin-bottom: 30px;
        }

        .welcome-text h1 {
            font-size: 24px;
            font-weight: 700;
            color: var(--dark);
            margin-bottom: 10px;
        }

        .welcome-text p {
            color: #64748b;
            font-size: 16px;
        }

        .form-group {
            margin-bottom: 20px;
            position: relative;
        }

        .form-label {
            display: block;
            margin-bottom: 8px;
            font-weight: 500;
            color: var(--dark);
            font-size: 14px;
        }

        .input-with-icon {
            position: relative;
        }

        .form-control {
            width: 100%;
            padding: 16px 16px 16px 48px;
            border: 2px solid #e2e8f0;
            border-radius: 12px;
            font-size: 16px;
            transition: var(--transition);
            background: #f8fafc;
        }

        .form-control:focus {
            border-color: var(--primary);
            box-shadow: 0 0 0 3px rgba(99, 102, 241, 0.2);
            background: #fff;
            outline: none;
        }

        .input-icon {
            position: absolute;
            left: 16px;
            top: 50%;
            transform: translateY(-50%);
            color: #94a3b8;
        }

        .btn-signup {
            width: 100%;
            background: var(--gradient);
            color: white;
            border: none;
            padding: 16px;
            font-size: 16px;
            font-weight: 600;
            border-radius: 12px;
            cursor: pointer;
            transition: var(--transition);
            margin-top: 10px;
        }

        .btn-signup:hover {
            transform: translateY(-2px);
            box-shadow: 0 10px 25px rgba(99, 102, 241, 0.3);
        }

        .login-link {
            text-align: center;
            margin-top: 25px;
            color: #64748b;
            font-size: 15px;
        }

        .login-link a {
            color: var(--primary);
            text-decoration: none;
            font-weight: 600;
        }

        .login-link a:hover {
            color: var(--secondary);
        }

        .image-content {
            text-align: center;
            z-index: 2;
            position: relative;
        }

        .image-content h2 {
            font-size: 32px;
            font-weight: 700;
            margin-bottom: 20px;
        }

        .image-content p {
            font-size: 18px;
            margin-bottom: 30px;
            opacity: 0.9;
        }

        .features {
            text-align: left;
            margin-top: 30px;
        }

        .feature {
            display: flex;
            align-items: center;
            margin-bottom: 15px;
        }

        .feature i {
            background: rgba(255, 255, 255, 0.2);
            width: 30px;
            height: 30px;
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            margin-right: 15px;
        }

        .error-message {
            color: #e53e3e;
            font-size: 14px;
            margin-top: 5px;
            display: block;
        }

        /* Media queries for responsive design */
        @media (min-width: 992px) {
            .mobile-container {
                display: none;
            }
        }

        @media (max-width: 991px) {
            .desktop-container {
                display: none;
            }
        }

        @media (max-width: 576px) {
            .mobile-container {
                padding: 25px;
                border-radius: 20px;
                max-width: 100%;
            }

            .logo {
                margin-bottom: 25px;
            }

            .logo-icon {
                font-size: 36px;
            }

            .logo-text {
                font-size: 24px;
            }

            .welcome-text {
                margin-bottom: 25px;
            }

            .welcome-text h1 {
                font-size: 22px;
            }

            .form-control {
                padding: 14px 14px 14px 44px;
            }

            .input-icon {
                left: 14px;
            }
        }

        /* Animation for form elements */
        @keyframes fadeIn {
            from {
                opacity: 0;
                transform: translateY(10px);
            }
            to {
                opacity: 1;
                transform: translateY(0);
            }
        }

        .logo {
            animation: fadeIn 0.6s ease-out;
        }

        .welcome-text {
            animation: fadeIn 0.6s ease-out 0.2s both;
        }

        .form-group {
            animation: fadeIn 0.6s ease-out 0.4s both;
        }

        .btn-signup {
            animation: fadeIn 0.6s ease-out 0.6s both;
        }

        .login-link {
            animation: fadeIn 0.6s ease-out 0.8s both;
        }
    </style>
</head>
<body>
    <!-- Desktop design (shown on screens 992px and wider) -->
    <div class="desktop-container">
        <div class="desktop-form-section">
            <div class="logo">
                <div class="logo-icon"><i class="fas fa-rocket"></i></div>
                <div class="logo-text">DEVLOOP</div>
            </div>
            
            <div class="welcome-text">
                <h1>Create Your Account</h1>
                <p>Join thousands of developers showcasing their work</p>
            </div>
            
            <form method="POST" action="{{ route('dashboard.register') }}">
                @csrf
                
                <div class="form-group">
                    <label class="form-label" for="name">Full Name</label>
                    <div class="input-with-icon">
                        <input type="text" class="form-control" id="name" name="name" placeholder="Enter your full name" value="{{ old('name') }}" required>
                        <div class="input-icon"><i class="fas fa-user"></i></div>
                    </div>
                    @error('name')
                        <span class="error-message">{{ $message }}</span>
                    @enderror
                </div>
                
                <div class="form-group">
                    <label class="form-label" for="user_name">Username</label>
                    <div class="input-with-icon">
                        <input type="text" class="form-control" id="user_name" name="user_name" placeholder="Choose a username" value="{{ old('user_name') }}" required>
                        <div class="input-icon"><i class="fas fa-at"></i></div>
                    </div>
                    @error('user_name')
                        <span class="error-message">{{ $message }}</span>
                    @enderror
                </div>
                
                <div class="form-group">
                    <label class="form-label" for="email">Email Address</label>
                    <div class="input-with-icon">
                        <input type="email" class="form-control" id="email" name="email" placeholder="Enter your email" value="{{ old('email') }}" required>
                        <div class="input-icon"><i class="fas fa-envelope"></i></div>
                    </div>
                    @error('email')
                        <span class="error-message">{{ $message }}</span>
                    @enderror
                </div>
                
                <div class="form-group">
                    <label class="form-label" for="password">Password</label>
                    <div class="input-with-icon">
                        <input type="password" class="form-control" id="password" name="password" placeholder="Create a password" required>
                        <div class="input-icon"><i class="fas fa-lock"></i></div>
                    </div>
                    @error('password')
                        <span class="error-message">{{ $message }}</span>
                    @enderror
                </div>
                
                <button type="submit" class="btn-signup">Create Account</button>
            </form>
            
            <div class="login-link">
                Already have an account? <a href="{{ route('dashboard.loginPage') }}">Sign In</a>
            </div>
        </div>
        
        <div class="desktop-image-section">
            <div class="image-content">
                <h2>Showcase Your Talent</h2>
                <p>Create a stunning portfolio in minutes</p>
                
                <div class="features">
                    <div class="feature">
                        <i class="fas fa-check"></i>
                        <span>Customizable templates</span>
                    </div>
                    <div class="feature">
                        <i class="fas fa-check"></i>
                        <span>Easy content management</span>
                    </div>
                    <div class="feature">
                        <i class="fas fa-check"></i>
                        <span>Professional domain</span>
                    </div>
                    <div class="feature">
                        <i class="fas fa-check"></i>
                        <span>24/7 support</span>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Mobile design (shown on screens smaller than 992px) -->
    <div class="mobile-container">
        <div class="logo">
            <div class="logo-icon"><i class="fas fa-rocket"></i></div>
            <div class="logo-text">DEVLOOP</div>
        </div>
        
        <div class="welcome-text">
            <h1>Create Account</h1>
            <p>Join our developer community</p>
        </div>
        
        <form method="POST" action="{{ route('dashboard.register') }}">
            @csrf
            
            <div class="form-group">
                <label class="form-label" for="name-mobile">Full Name</label>
                <div class="input-with-icon">
                    <input type="text" class="form-control" id="name-mobile" name="name" placeholder="Your full name" value="{{ old('name') }}" required>
                    <div class="input-icon"><i class="fas fa-user"></i></div>
                </div>
                @error('name')
                    <span class="error-message">{{ $message }}</span>
                @enderror
            </div>
            
            <div class="form-group">
                <label class="form-label" for="user_name-mobile">Username</label>
                <div class="input-with-icon">
                    <input type="text" class="form-control" id="user_name-mobile" name="user_name" placeholder="Choose username" value="{{ old('user_name') }}" required>
                    <div class="input-icon"><i class="fas fa-at"></i></div>
                </div>
                @error('user_name')
                    <span class="error-message">{{ $message }}</span>
                @enderror
            </div>
            
            <div class="form-group">
                <label class="form-label" for="email-mobile">Email Address</label>
                <div class="input-with-icon">
                    <input type="email" class="form-control" id="email-mobile" name="email" placeholder="Your email" value="{{ old('email') }}" required>
                    <div class="input-icon"><i class="fas fa-envelope"></i></div>
                </div>
                @error('email')
                    <span class="error-message">{{ $message }}</span>
                @enderror
            </div>
            
            <div class="form-group">
                <label class="form-label" for="password-mobile">Password</label>
                <div class="input-with-icon">
                    <input type="password" class="form-control" id="password-mobile" name="password" placeholder="Create password" required>
                    <div class="input-icon"><i class="fas fa-lock"></i></div>
                </div>
                @error('password')
                    <span class="error-message">{{ $message }}</span>
                @enderror
            </div>
            
            <button type="submit" class="btn-signup">Create Account</button>
        </form>
        
        <div class="login-link">
            Already have an account? <a href="{{ route('dashboard.loginPage') }}">Sign In</a>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>