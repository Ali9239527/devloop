<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta content="width=device-width, initial-scale=1.0" name="viewport">
    <title>DEVLOOP - Create Your Portfolio in Minutes</title>
    <meta name="description" content="Signup, add content to your dashboard, and get your own portfolio website. Easy to make, easy to use.">
    <meta name="keywords" content="portfolio, website builder, developer portfolio">
    
    <!-- Favicon -->
    <link rel="icon" href="data:image/svg+xml,<svg xmlns=%22http://www.w3.org/2000/svg%22 viewBox=%220 0 100 100%22><text y=%22.9em%22 font-size=%2290%22>🚀</text></svg>">
    
    <!-- Bootstrap 5 CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    
    <!-- Bootstrap Icons -->
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.0/font/bootstrap-icons.css">
    
    <!-- Google Fonts -->
    <link href="https://fonts.googleapis.com/css2?family=Outfit:wght@300;400;500;600;700;800&display=swap" rel="stylesheet">
    
    <!-- Custom CSS -->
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
        
        body {
            font-family: 'Outfit', sans-serif;
            color: var(--dark);
            background-color: var(--light);
            overflow-x: hidden;
        }
        
        /* Modern Floating Navigation */
        .floating-nav-container {
            position: fixed;
            right: 30px;
            top: 50%;
            transform: translateY(-50%);
            z-index: 1000;
            display: flex;
            flex-direction: column;
            gap: 15px;
            align-items: flex-end;
        }
        
        .floating-nav-main {
            width: 60px;
            height: 60px;
            border-radius: 50%;
            background: var(--gradient);
            display: flex;
            align-items: center;
            justify-content: center;
            color: white;
            font-size: 24px;
            cursor: pointer;
            box-shadow: 0 5px 20px rgba(0, 0, 0, 0.15);
            transition: var(--transition);
            z-index: 1002;
        }
        
        .floating-nav-main:hover {
            transform: scale(1.1) rotate(90deg);
            box-shadow: 0 8px 25px rgba(0, 0, 0, 0.2);
        }
        
        .floating-nav-items {
            display: flex;
            flex-direction: column;
            gap: 15px;
            margin-top: 10px;
            opacity: 0;
            visibility: hidden;
            transform: translateX(20px);
            transition: var(--transition);
        }
        
        .floating-nav-items.active {
            opacity: 1;
            visibility: visible;
            transform: translateX(0);
        }
        
        .nav-item-btn {
            width: 50px;
            height: 50px;
            border-radius: 50%;
            background: white;
            display: flex;
            align-items: center;
            justify-content: center;
            color: var(--dark);
            font-size: 20px;
            cursor: pointer;
            box-shadow: 0 5px 15px rgba(0, 0, 0, 0.1);
            transition: var(--transition);
            position: relative;
            transform: scale(0.9);
            text-decoration: none;
        }
        
        .nav-item-btn:hover {
            transform: scale(1.05) translateX(-5px);
            background: var(--gradient);
            color: white;
        }
        
        .nav-item-btn::before {
            content: attr(data-tooltip);
            position: absolute;
            right: 60px;
            top: 50%;
            transform: translateY(-50%);
            background: var(--dark);
            color: white;
            padding: 6px 12px;
            border-radius: 4px;
            font-size: 14px;
            font-weight: 500;
            white-space: nowrap;
            opacity: 0;
            visibility: hidden;
            transition: var(--transition);
            pointer-events: none;
        }
        
        .nav-item-btn::after {
            content: '';
            position: absolute;
            right: 55px;
            top: 50%;
            transform: translateY(-50%);
            width: 0;
            height: 0;
            border-top: 5px solid transparent;
            border-bottom: 5px solid transparent;
            border-left: 5px solid var(--dark);
            opacity: 0;
            visibility: hidden;
            transition: var(--transition);
        }
        
        .nav-item-btn:hover::before,
        .nav-item-btn:hover::after {
            opacity: 1;
            visibility: visible;
        }
        
        .nav-indicator {
            /*position: absolute;*/
            /*right: 65px;*/
            /*height: 40px;*/
            /*width: 3px;*/
            /*background: var(--gradient);*/
            /*border-radius: 3px;*/
            /*transition: var(--transition);*/
            /*opacity: 0.8;*/
            display: none;
        }
        
        /* Animation for active section */
        .nav-item-btn.active {
            background: var(--gradient);
            color: white;
            transform: scale(1.05);
        }
        
        /* Responsive adjustments */
        @media (max-width: 768px) {
            .floating-nav-container {
                right: 15px;
            }
            
            .nav-item-btn::before,
            .nav-item-btn::after {
                display: none;
            }
        }
        
        /* Hero Section */
        .hero {
            padding: 8rem 0 5rem;
            position: relative;
            overflow: hidden;
        }
        
        .hero::before {
            content: '';
            position: absolute;
            top: -200px;
            right: -200px;
            width: 600px;
            height: 600px;
            border-radius: 50%;
            background: var(--gradient);
            opacity: 0.1;
            z-index: -1;
        }
        
        .hero::after {
            content: '';
            position: absolute;
            bottom: -100px;
            left: -100px;
            width: 300px;
            height: 300px;
            border-radius: 50%;
            background: var(--gradient);
            opacity: 0.1;
            z-index: -1;
        }
        
        .hero h1 {
            font-weight: 800;
            font-size: 3.5rem;
            line-height: 1.2;
            margin-bottom: 1.5rem;
            background: var(--gradient);
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
        }
        
        .hero p {
            font-size: 1.2rem;
            margin-bottom: 2rem;
            color: #64748b;
        }
        
        .hero-buttons .btn {
            padding: 0.8rem 2rem;
            border-radius: 50px;
            font-weight: 600;
            transition: var(--transition);
        }
        
        .btn-primary {
            background: var(--gradient);
            border: none;
        }
        
        .btn-primary:hover {
            transform: translateY(-3px);
            box-shadow: 0 10px 25px rgba(99, 102, 241, 0.3);
        }
        
        .hero-image {
            position: relative;
            transform-style: preserve-3d;
            animation: float 6s ease-in-out infinite;
        }
        
        @keyframes float {
            0%, 100% { transform: translateY(0) rotate3d(0.5, 1, 0, 0deg); }
            50% { transform: translateY(-20px) rotate3d(0.5, 1, 0, 5deg); }
        }
        
        .hero-image img {
            border-radius: 20px;
            box-shadow: 0 25px 50px rgba(0, 0, 0, 0.15);
            transform: perspective(1000px) rotateY(-15deg);
            transition: var(--transition);
        }
        
        .hero-image img:hover {
            transform: perspective(1000px) rotateY(0);
        }
        
        .floating-badge {
            position: absolute;
            bottom: 30px;
            left: -20px;
            background: white;
            padding: 1rem 1.5rem;
            border-radius: 50px;
            box-shadow: 0 10px 30px rgba(0, 0, 0, 0.1);
            display: flex;
            align-items: center;
            animation: pulse 2s infinite;
        }
        
        @keyframes pulse {
            0%, 100% { transform: scale(1); }
            50% { transform: scale(1.05); }
        }
        
        .floating-badge .btn {
            padding: 0.5rem 1.2rem;
            border-radius: 50px;
            font-size: 0.9rem;
            font-weight: 600;
        }
        
        /* About Section */
        .about {
            padding: 7rem 0;
            position: relative;
        }
        
        .about::before {
            content: '';
            position: absolute;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            background: url("data:image/svg+xml,%3Csvg width='100' height='100' viewBox='0 0 100 100' xmlns='http://www.w3.org/2000/svg'%3E%3Cpath d='M11 18c3.866 0 7-3.134 7-7s-3.134-7-7-7-7 3.134-7 7 3.134 7 7 7zm48 25c3.866 0 7-3.134 7-7s-3.134-7-7-7-7 3.134-7 7 3.134 7 7 7zm-43-7c1.657 0 3-1.343 3-3s-1.343-3-3-3-3 1.343-3 3 1.343 3 3 3zm63 31c1.657 0 3-1.343 3-3s-1.343-3-3-3-3 1.343-3 3 1.343 3 3 3zM34 90c1.657 0 3-1.343 3-3s-1.343-3-3-3-3 1.343-3 3 1.343 3 3 3zm56-76c1.657 0 3-1.343 3-3s-1.343-3-3-3-3 1.343-3 3 1.343 3 3 3zM12 86c2.21 0 4-1.79 4-4s-1.79-4-4-4-4 1.79-4 4 1.79 4 4 4zm28-65c2.21 0 4-1.79 4-4s-1.79-4-4-4-4 1.79-4 4 1.79 4 4 4zm23-11c2.76 0 5-2.24 5-5s-2.24-5-5-5-5 2.24-5 5 2.24 5 5 5zm-6 60c2.21 0 4-1.79 4-4s-1.79-4-4-4-4 1.79-4 4 1.79 4 4 4zm29 22c2.76 0 5-2.24 5-5s-2.24-5-5-5-5 2.24-5 5 2.24 5 5 5zM32 63c2.76 0 5-2.24 5-5s-2.24-5-5-5-5 2.24-5 5 2.24 5 5 5zm57-13c2.76 0 5-2.24 5-5s-2.24-5-5-5-5 2.24-5 5 2.24 5 5 5zm-9-21c1.105 0 2-.895 2-2s-.895-2-2-2-2 .895-2 2 .895 2 2 2zM60 91c1.105 0 2-.895 2-2s-.895-2-2-2-2 .895-2 2 .895 2 2 2zM35 41c1.105 0 2-.895 2-2s-.895-2-2-2-2 .895-2 2 .895 2 2 2zM12 60c1.105 极速快3 2-.895 2-2s-.895-2-2-2-2 .895-2 2 .895 2 2 2z' fill='%239C92AC' fill-opacity='0.05' fill-rule='evenodd'/%3E%3C/svg%3E");
            z-index: -1;
        }
        
        .about-meta {
            color: var(--primary);
            font-weight: 600;
            text-transform: uppercase;
            letter-spacing: 2px;
            font-size: 0.9rem;
            display: inline-block;
            margin-bottom: 1rem;
            position: relative;
        }
        
        .about-meta::after {
            content: '';
            position: absolute;
            bottom: -5px;
            left: 0;
            width: 40px;
            height: 3px;
            background: var(--gradient);
            border-radius: 3px;
        }
        
        .about-title {
            font-weight: 800;
            font-size: 2.5rem;
            margin-bottom: 1.5rem;
            color: var(--dark);
        }
        
        .about-description {
            font-size: 极速快3.1rem;
            line-height: 1.7;
            color: #64748b;
            margin-bottom: 2rem;
        }
        
        .feature-list {
            list-style: none;
            padding: 0;
        }
        
        .feature-list li {
            margin-bottom: 1rem;
            display: flex;
            align-items: center;
            transition: var(--transition);
            padding: 0.8rem 1rem;
            border-radius: 10px;
        }
        
极速快3        .feature-list li:hover {
            background: rgba(99, 102, 241, 0.05);
            transform: translateX(5px);
        }
        
        .feature-list i {
            background: var(--gradient);
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
            font-size: 1.2rem;
            margin-right: 0.8rem;
        }
        
        .profile {
            background: white;
            padding: 1.5rem;
            border-radius: 15px;
            box-shadow: 0 10px 30px rgba(0, 0, 0, 0.05);
            transition: var(--transition);
        }
        
        .profile:hover {
            transform: translateY(-5px);
            box-shadow: 0 15px 40px rgba(0, 0, 0, 0.1);
        }
        
        .profile-image {
            width: 60px;
            height: 60px;
            border-radius: 50%;
            object-fit: cover;
            border: 3px solid white;
            box-shadow: 0 5px 极速快315px rgba(0, 0, 0, 0.1);
        }
        
        .contact-info {
            background: white;
            padding: 1.5rem;
            border-radius: 15px;
            box-shadow: 0 10px 30px rgba(0, 0, 0, 0.05);
            transition: var(--transition);
        }
        
        .contact-info:hover {
            transform: translateY(-5px);
            box-shadow: 0 15px 40px rgba(0, 0, 0, 0.1);
        }
        
        .icon-box {
            width: 50px;
            height: 50px;
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            background: var(--gradient);
            color: white;
            font-size: 1.2rem;
            margin-right: 1rem;
            flex-shrink: 0;
        }
        
        .image-wrapper {
            position: relative;
        }
        
        .main-image {
            width: 100%;
            border-radius: 20px;
            box-shadow: 0 20px 40px rgba(0, 0, 0, 0.1);
            transform: perspective(1000px) rotateY(10deg);
            transition: var(--transition);
        }
        
        .main-image:hover {
            transform: perspective(1000极速快3px) rotateY(0);
        }
        
        .small-image {
            position: absolute;
            width: 50%;
            bottom: -30px;
            right: -30px;
            border: 5px solid white;
            border-radius: 15px;
            box-shadow: 0 15px 30px rgba(0, 0, 0, 0.1);
            transform: perspective(1000px) rotateY(-10deg);
            transition: var(--transition);
        }
        
        .small-image:hover {
            transform: perspective(1000px) rotateY(0);
        }
        
        .experience-badge {
            position: absolute;
            top: -20px;
            left: -20px;
            background: var(--gradient);
            color: white;
            padding: 1.5rem;
            border-radius: 15px;
            text-align: center;
            box-shadow: 0 15px 30px rgba(0, 0, 0, 0.15);
            animation: pulse 2s infinite;
        }
        
        /* Portfolio Section */
        .portfolios {
            padding: 7rem 0;
            background: linear-gradient(to bottom, #f8fafc, #f1f5f9);
            position: relative;
            overflow: hidden;
        }
        
        .portfolios::before {
            content: '';
            position: absolute;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            background: url("data:image/svg+xml,%3Csvg width='60' height='60' viewBox='极速快30 0 60 60' xmlns='http://www.w3.org/2000/svg'%3E%3C极速快3g fill='none' fill-rule='evenodd'%3E%3Cg fill='%239C92AC' fill-opacity='0.1'%3E%3Cpath d='M36 34v-4h-2极速快3v4h-4v2h4v4h2v-4极速快3h4v-2h-4zm0-30V0h-2v4h-4v2h4v4h2V6h4V4h-4zM6 34v-4H4v4H0v2h4v4h2v-4h4v-2H6zM6 4V0H4v4H0v2h4v4h2V6h4V4H6z'/%3E%3C/g%3E%3C/g%3E%3C/svg%3E");
            z-index: 0;
        }
        
        .section-title {
            text-align: center;
            margin-bottom: 4rem;
            position: relative;
            z-index: 1;
        }
        
        .section-title h2 {
            font-weight: 800;
            font-size: 2.8rem;
            margin-bottom: 1rem;
            background: var(--gradient);
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
        }
        
        .section-title p {
            font-size: 1.2rem;
            color: #64748b;
            max-width: 600px;
            margin: 0 auto;
        }
        
        .portfolio-card {
            background: white;
            border-radius: 20px;
            overflow: hidden;
            box-shadow: 0 15px 30px rgba(0, 0, 0, 0.1);
            transition: var(--transition);
            height: 100%;
            position: relative;
            z-index: 1;
        }
        
        .portfolio-card:hover {
            transform: translateY(-10px) scale(1.02);
            box-shadow: 0 25px 50px rgba(0, 0, 0, 0.15);
极速快3        }
        
        .portfolio-image {
            padding: 2rem 2rem 0;
            text-align: center;
        }
        
        .portfolio-image img {
            width: 120px;
            height: 120px;
            object-fit: cover;
            border-radius: 50%;
            border: 5px solid white;
            box-shadow: 0 10px 25px rgba(0, 0, 0, 0.1);
        }
        
        .portfolio-content {
            padding: 1.5rem 2rem 2rem;
            text-align: center;
        }
        
        .portfolio-content h3 {
            font-weight: 700;
            margin-bottom: 0.5rem;
        }
        
        .designation {
            color: var(--primary);
            font-weight: 500;
            margin-bottom: 1.5rem;
        }
        
        /* Contact Section */
        .contact {
            padding: 7rem 0;
            position: relative;
        }
        
        .info-box {
            background: white;
            padding: 2.5rem;
            border-radius: 20px;
            box-shadow: 0 15px 30px rgba(0, 0, 0, 0.1);
            height: 100%;
            transition: var(--transition);
        }
        
        .info-box:hover {
            transform: translateY(-5px);
            box-shadow: 0 20px 40极速快3px rgba(0, 极速快30, 0, 0.15);
        }
        
        .info-item {
            display: flex;
            align-items: flex-start;
            margin-bottom: 2rem;
        }
        
        .contact-form {
            background: white;
            padding: 2.5rem;
            border-radius: 20px;
            box-shadow: 0 15px 30px rgba(0, 0, 0, 0.1);
            transition: var(--transition);
        }
        
        .contact-form:hover {
            transform: translateY(-5px);
            box-shadow: 0 20px 40px rgba(0, 0, 0, 0.15);
        }
        
        .form-control {
            padding: 1rem 1.2rem;
            border: 1px solid #e2e8f0;
            border-radius: 10px;
            transition: var(--transition);
            font-size: 1rem;
        }
        
        .form-control:focus {
            border-color: var(--primary);
            box-shadow: 0 0 0 3px rgba(99, 102, 241, 0.2);
        }
        
        textarea.form-control {
            min-height: 150px;
        }
        
        /* Footer */
        footer {
            padding: 4rem 0 2rem;
            background: var(--dark);
            color: white;
        }
        
        .sitename {
            font-weight: 800;
            font-size: 1.8rem;
            background: var(--gradient);
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
            display: inline-block;
            margin-bottom: 1rem;
        }
        
        footer h6 {
            font-weight: 700;
            margin-bottom: 1.2rem;
            color: white;
        }
        
        footer ul li {
            margin-bottom: 0.8rem;
        }
        
        footer a {
            color: #cbd5e1;
            text-decoration: none;
            transition: var(--transition);
        }
        
        footer a:hover {
            color: white;
            text-decoration: none;
        }
        
        .social-links a {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            width: 40px;
            height: 40极速快3x;
            border-radius: 50%;
            background: rgba(255, 255, 255, 0.1);
            color: white;
            margin-right: 0.8rem;
            transition: var(--transition);
        }
        
        .social-links a:hover {
            background: var(--gradient);
            transform: translateY(-3px);
        }
        
        /* WhatsApp Float */
        .whatsapp-float {
            position: fixed;
            bottom: 40px;
            left: 30px;
            z-index: 1000;
        }
        
        .whatsapp-link {
            display: flex;
            align-items: center;
            justify-content: center;
            width: 60px;
            height: 60px;
            background-color: #25D366;
            color: white;
            border-radius: 50%;
            text-align: center;
            box-shadow: 0 5px 15px rgba(37, 211, 102, 0.3);
            font-size: 30px;
            transition: var(--transition);
        }
        
        .whatsapp-link:hover {
            background-color: #128C7E;
            transform: scale(1.1) rotate(10deg);
            box-shadow: 0 8px 20px rgba(37, 211, 102, 0.4);
        }
        
        /* Animations */
        .fade-in {
            opacity: 0;
            transform: translateY(30px);
            transition: opacity 0.8s ease, transform 0.8s ease;
        }
        
        .fade-in.visible {
            opacity: 1;
            transform: translateY(0);
        }
        
        /* Responsive Adjustments */
        @media (max-width: 992px) {
            .hero h1 {
                font-size: 2.8rem;
            }
            
            .hero-image img {
                transform: perspective(1000px) rotateY(0);
                margin-top: 3rem;
            }
            
            .small-image {
                position: relative;
                width: 70%;
                bottom: 0;
                right: 0;
                margin: -50px auto 0;
                transform: perspective(1000px) rotateY(0);
            }
            
            .experience-badge {
                position: relative;
                top: 0;
                left: 0;
                margin: 2rem auto;
                max-width: 200px;
            }
            
            .info-box, .contact-form {
                margin-bottom: 2rem;
            }
        }
        
        @media (max-width: 768px) {
            
            .whatsapp-float {
                right: 30px;
                left:auto;
                 bottom: 80px;
            }
            .hero h1 {
                font-size: 2.3rem;
            }
            
            .section-title h2 {
                font-size: 2.2rem;
            }
            
            .about-title {
                font-size: 2rem;
            }
            
            .floating-nav-container {
                bottom: 20px;
                top: auto;
                right: 50%;
                transform: translateX(50%);
                flex-direction: row;
            }
            
            .floating-nav-items {
                flex-direction: row;
                margin-top: 0;
                margin-left: 10px;
                transform: translateY(20px);
                gap: 10px;
            }
            
            .floating-nav-items.active {
                transform: translateY(0);
            }
            
            .nav-indicator {
                display: none;
            }
           
            
        }
    </style>
</head>

<body>
    <!-- Modern Floating Navigation -->
    <div class="floating-nav-container">
        <div class="floating-nav-main" id="floatingNavToggle">
            <i class="bi bi-plus"></i>
        </div>
        <div class="nav-indicator"></div>
        <div class="floating-nav-items" id="floatingNavItems">
            <a href="#hero" class="nav-item-btn" data-tooltip="Home">
                <i class="bi bi-house"></i>
            </a>
            <a href="#about" class="nav-item-btn" data-tooltip="About">
                <i class="bi bi-person"></i>
            </a>
            <a href="#portfolios" class="nav-item-btn" data-tooltip="Portfolio">
                <i class="bi bi-briefcase"></i>
            </a>
            <a href="#contact" class="nav-item-btn" data-tooltip="Contact">
                <i class="bi bi-envelope"></i>
            </a>
            <a href="{{ route('dashboard.loginPage') }}" class="nav-item-btn" data-tooltip="Get Started">
                <i class="bi bi-rocket"></i>
            </a>
        </div>
    </div>

    <!-- Hero Section -->
    <section id="hero" class="hero">
        <div class="container">
            <div class="row align-items-center">
                <div class="col-lg-6 fade-in">
                    <h1>
                        Create Your Portfolio<br>
                        In Minutes, Not Days
                    </h1>
                    <p>
                        DEVLOOP helps developers create stunning portfolio websites quickly. 
                        Just sign up, customize your content, and share your unique link with the world.
                    </p>
                    <div class="hero-buttons">
                        <a href="{{ route('dashboard.loginPage') }}" class="btn btn-primary me-3 mb-3">Get Started Free</a>
                        <a href="#portfolios" class="btn btn-outline-primary mb-3">View Examples</a>
                    </div>
                </div>
                <div class="col-lg-6 fade-in">
                    <div class="hero-image text-center">
                        <img src="{{ asset('landing/assets/img/owner-home.png') }}" alt="Hero Image" class="img-fluid">
                        <div class="floating-badge">
                            <div class="me-3">
                                <p class="mb-0 small">Check out my portfolio</p>
                            </div>
                            <a href="{{ route('portfolio', 'alihasnain') }}" class="btn btn-sm btn-primary">View Now</a>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- About Section -->
    <section id="about" class="about">
        <div class="container">
            <div class="row gy-5 align-items-center justify-content-between">
                <div class="col-xl-5 col-lg-6 fade-in">
                    <span class="about-meta">WHY CHOOSE US</span>
                    <h2 class="about-title">The Ultimate Portfolio Builder For Developers</h2>
                    <p class="about-description">DEVLOOP eliminates the hassle of coding your portfolio from scratch. Our intuitive dashboard lets you create a professional portfolio in minutes, not days.</p>

                    <div class="row feature-list-wrapper">
                        <div class="col-md-6">
                            <ul class="feature-list">
                                <li><i class="bi bi-lightning"></i> One-Click Deployment</li>
                                <li><i class="bi bi-download"></i> Resume Download</li>
                                <li><i class="bi bi-sliders"></i> Easy Customization</li>
                            </ul>
                        </div>
                        <div class="col-md-6">
                            <ul class="feature-list">
                                <li><i class="bi bi-chat"></i> Contact Forms</li>
                                <li><i class="bi bi-palette"></i> Modern Design</li>
                                <li><i class="bi bi-graph-up"></i> Performance Analytics</li>
                            </ul>
                        </div>
                    </div>

                    <div class="info-wrapper mt-5">
                        <div class="row gy-4">
                            <div class="col-lg-5">
                                <div class="profile d-flex align-items-center">
                                    <img src="{{ asset('landing/assets/img/owner.png') }}" alt="CEO Profile" class="profile-image">
                                    <div class="ms-3">
                                        <h4 class="profile-name mb-0">Ali Hasnain</h4>
                                        <p class="profile-position text-muted mb-0">Founder & Developer</p>
                                    </div>
                                </div>
                            </div>
                            <div class="col-lg-7">
                                <div class="contact-info d-flex align-items-center">
                                    <div class="icon-box">
                                        <i class="bi bi-telephone"></i>
                                    </div>
                                    <div class="ms-3">
                                        <p class="contact-label mb-0">Call us anytime</p>
                                        <p class="contact-number mb-0 fw-bold">+923167816934</p>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="col-xl-6 col-lg-6 fade-in">
                    <div class="image-wrapper">
                        <img src="{{ asset('landing/assets/img/about-5.webp') }}" alt="Business Meeting" class="img-fluid main-image">
                        <img src="{{ asset('landing/assets/img/about-2.webp') }}" alt="Team Discussion" class="img-fluid small-image d-none d-lg-block">
                        <div class="experience-badge">
                            <h3 class="mb-0">15+ <span class="d-block fw-normal">Years</span></h3>
                            <p class="mb-0 small">Development Experience</p>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- Portfolio Showcase Section -->
    <section id="portfolios" class="portfolios">
        <div class="container">
            <div class="section-title fade-in">
                <h2>Amazing Developer Portfolios</h2>
                <p>See what our community has built with DEVLOOP</p>
            </div>

            <div class="row g-4">
                @foreach ($portfolios as $portfolio)
                <div class="col-md-6 col-lg-4 fade-in">
                    <div class="portfolio-card">
                        <div class="portfolio-image">
                            <img src="{{ $portfolio->image }}" alt="{{ $portfolio->user->name }}" class="img-fluid">
                        </div>
                        <div class="portfolio-content">
                            <h3>{{ $portfolio->user->name }}</h3>
                            <p class="designation">{{ $portfolio->designation }}</p>
                            <a href="{{ route('portfolio', $portfolio->user->user_name) }}" class="btn btn-primary">View Portfolio</a>
                        </div>
                    </div>
                </div>
                @endforeach
            </div>
            
            <div class="text-center mt-5 fade-in">
                <a href="{{ route('dashboard.loginPage') }}" class="btn btn-primary btn-lg">Create Your Portfolio Now</a>
            </div>
        </div>
    </section>

    <!-- Contact Section -->
    <section id="contact" class="contact">
        <div class="container">
            <div class="section-title fade-in">
                <h2>Get In Touch</h2>
                <p>We're here to help you create an amazing portfolio</p>
            </div>

            <div class="row g-4 g-lg-5">
                <div class="col-lg-5 fade-in">
                    <div class="info-box">
                        <h3 class="mb-4">Contact Information</h3>
                        <p class="mb-4">Reach out to us via WhatsApp, email, or the contact form.</p>

                        <div class="info-item">
                            <div class="icon-box">
                                <i class="bi bi-geo-alt"></i>
                            </div>
                            <div class="ms-3">
                                <h4>Our Location</h4>
                                <p>Lahore, Pakistan</p>
                            </div>
                        </div>

                        <div class="info-item">
                            <div class="icon-box">
                                <i class="bi bi-telephone"></i>
                            </div>
                            <div class="ms-3">
                                <h4>Phone Number</h4>
                                <p>+923167816934</p>
                                <p>+92392006263</p>
                            </div>
                        </div>

                        <div class="info-item">
                            <div class="icon-box">
                                <i class="bi bi-envelope"></i>
                            </div>
                            <div class="ms-3">
                                <h4>Email Address</h4>
                                <p>dev.alihasnain@gmail.com</p>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="col-lg-7 fade-in">
                    <div class="contact-form">
                        <h3 class="mb-3">Send Us a Message</h3>
                        <p class="mb-4">Have questions? We're here to help!</p>

                        <form method="POST" action="{{ route('portfolio.contact') }}">
                            @csrf
                            <input type="hidden" name="user_id" value="1">
                            
                            <div class="row gy-3">
                                <div class="col-md-12">
                                    <input type="text" name="name" class="form-control" placeholder="Your Name" required>
                                </div>

                                <div class="col-md-12">
                                    <input type="email" class="form-control" name="email" placeholder="Your Email" required>
                                </div>

                                <div class="col-12">
                                    <textarea class="form-control" name="message" rows="6" placeholder="Your Message" required></textarea>
                                </div>

                                <div class="col-12 text-center mt-3">
                                    <button type="submit" class="btn btn-primary px-5 py-2">Send Message</button>
                                </div>
                            </div>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- Footer -->
    <footer>
        <div class="container">
            <div class="row gy-4">
                <div class="col-lg-4 col-md-6">
                    <span class="sitename">DEVLOOP</span>
                    <p class="mt-3">Lahore, Punjab, Pakistan</p>
                    <p>Phone: +923167816934</p>
                    <p>Email: dev.alihasnain@gmail.com</p>
                </div>

                <div class="col-lg-2 col-md-3">
                    <h6>Quick Links</h6>
                    <ul class="list-unstyled">
                        <li><a href="#hero">Home</a></li>
                        <li><a href="#about">About</a></li>
                        <li><a href="#portfolios">Portfolios</a></li>
                        <li><a href="#contact">Contact</a></li>
                    </ul>
                </div>

                <div class="col-lg-2 col-md-3">
                    <h6>Legal</h6>
                    <ul class="list-unstyled">
                        <li><a href="#">Terms of Service</a></li>
                        <li><a href="#">Privacy Policy</a></li>
                        <li><a href="#">Cookie Policy</a></li>
                    </ul>
                </div>

                <div class="col-lg-4 col-md-6">
                    <h6>Connect With Us</h6>
                    <div class="social-links mt-3">
                        <a href="#"><i class="bi bi-twitter"></i></a>
                        <a href="#"><i class="bi bi-facebook"></i></a>
                        <a href="#"><i class="bi bi-instagram"></i></a>
                        <a href="#"><i class="bi bi-linkedin"></i></a>
                        <a href="#"><i class="bi bi-github"></i></a>
                    </div>
                    
                    <div class="mt-4">
                        <a href="{{ route('dashboard.loginPage') }}" class="btn btn-outline-light">Get Started</a>
                    </div>
                </div>
            </div>

            <div class="text-center mt-5 pt-4 border-top border-secondary">
                <p class="mb-0">&copy; 2023 DEVLOOP. All rights reserved.</p>
            </div>
        </div>
    </footer>

    <!-- WhatsApp Float -->
    <div class="whatsapp-float">
        <a href="https://wa.me/923167816934" target="_blank" class="whatsapp-link">
            <i class="bi bi-whatsapp"></i>
        </a>
    </div>

    <!-- Bootstrap & JavaScript -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    
    
    <script>
        document.addEventListener('DOMContentLoaded', function() {
            const navToggle = document.getElementById('floatingNavToggle');
            const navItems = document.getElementById('floatingNavItems');
            const navButtons = document.querySelectorAll('.nav-item-btn');
            const navIndicator = document.querySelector('.nav-indicator');
            
            // Toggle navigation items
            navToggle.addEventListener('click', function() {
                navItems.classList.toggle('active');
                
                if (navItems.classList.contains('active')) {
                    navToggle.innerHTML = '<i class="bi bi-x"></i>';
                    navToggle.style.transform = 'rotate(45deg)';
                } else {
                    navToggle.innerHTML = '<i class="bi bi-plus"></i>';
                    navToggle.style.transform = 'rotate(0)';
                }
            });
            
            // Update active state and indicator position
            function setActiveNav() {
                const sections = document.querySelectorAll('section');
                let currentSection = '';
                
                sections.forEach(section => {
                    const sectionTop = section.offsetTop;
                    const sectionHeight = section.clientHeight;
                    
                    if (pageYOffset >= (sectionTop - sectionHeight / 3)) {
                        currentSection = section.getAttribute('id');
                    }
                });
                
                navButtons.forEach(btn => {
                    btn.classList.remove('active');
                    const href = btn.getAttribute('href');
                    
                    if (href === `#${currentSection}` || 
                        (currentSection === 'hero' && href === '#hero')) {
                        btn.classList.add('active');
                        
                        // Position the indicator
                        const btnRect = btn.getBoundingClientRect();
                        const containerRect = navItems.getBoundingClientRect();
                        const position = btnRect.top - containerRect.top + (btnRect.height / 2);
                        
                        navIndicator.style.top = `${position}px`;
                    }
                });
            }
            
            // Set active nav on scroll and load
            window.addEventListener('scroll', setActiveNav);
            window.addEventListener('load', setActiveNav);
            
            // Smooth scroll for nav items
            navButtons.forEach(btn => {
                btn.addEventListener('click', function(e) {
                    e.preventDefault();
                    
                    const targetId = this.getAttribute('href');
                    if (targetId.startsWith('#')) {
                        const targetSection = document.querySelector(targetId);
                        if (targetSection) {
                            window.scrollTo({
                                top: targetSection.offsetTop,
                                behavior: 'smooth'
                            });
                        }
                    } else {
                        // For external links like the Get Started button
                        window.location.href = this.getAttribute('href');
                    }
                    
                    // Close the nav after clicking (on mobile)
                    if (window.innerWidth < 768) {
                        navItems.classList.remove('active');
                        navToggle.innerHTML = '<i class="bi bi-plus"></i>';
                        navToggle.style.transform = 'rotate(0)';
                    }
                });
            });
        });
    </script>
    
    <script>
        // Navigation functionality
        document.addEventListener('DOMContentLoaded', function() {
         
            // Fade-in animation on scroll
            const fadeElements = document.querySelectorAll('.fade-in');
            
            function checkFade() {
                fadeElements.forEach(element => {
                    const elementTop = element.getBoundingClientRect().top;
                    const elementVisible = 150;
                    
                    if (elementTop < window.innerHeight - elementVisible) {
                        element.classList.add('visible');
                    }
                });
            }
            
            // Check on load and scroll
            checkFade();
            window.addEventListener('scroll', checkFade);
            
            // Initialize tooltips
            const tooltipTriggerList = [].slice.call(document.querySelectorAll('[data-bs-toggle="tooltip"]'));
            tooltipTriggerList.map(function (tooltipTriggerEl) {
                return new bootstrap.Tooltip(tooltipTriggerEl);
            });
        });
        
        // Google Analytics
        window.dataLayer = window.dataLayer || [];
        function gtag(){dataLayer.push(arguments);}
        gtag('js', new Date());
        gtag('config', 'G-XWX81LMDNB');
    </script>
</body>
</html>