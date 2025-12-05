<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Modern Landing Page</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0-beta3/css/all.min.css" rel="stylesheet">
    <style>
        body {
            font-family: 'Poppins', sans-serif;
            background-color: #f8f9fa;
            margin: 0;
            padding: 0;
        }

        .hero {
            background: linear-gradient(to right, #4caf50, #81c784);
            color: #fff;
            text-align: center;
            padding: 150px 20px;
            position: relative;
            overflow: hidden;
        }

        .hero h1 {
            font-size: 3.5rem;
            font-weight: bold;
            animation: fadeInDown 1s ease-in-out;
        }

        .hero p {
            font-size: 1.5rem;
            margin-top: 15px;
            animation: fadeInUp 1.5s ease-in-out;
        }

        .hero .btn {
            margin-top: 20px;
            animation: bounceIn 2s;
        }

        @keyframes fadeInDown {
            from {
                opacity: 0;
                transform: translateY(-20px);
            }

            to {
                opacity: 1;
                transform: translateY(0);
            }
        }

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

        @keyframes bounceIn {
            0% {
                transform: scale(0.9);
                opacity: 0;
            }

            50% {
                transform: scale(1.05);
                opacity: 1;
            }

            100% {
                transform: scale(1);
                opacity: 1;
            }
        }

        .about-section {
            padding: 80px 20px;
            background-color: #ffffff;
            text-align: center;
        }

        .about-section h2 {
            font-size: 2.5rem;
            margin-bottom: 20px;
        }

        .about-section p {
            font-size: 1.2rem;
            margin-bottom: 20px;
        }

        .customers {
            padding: 80px 20px;
            background: #e3f2fd;
        }

        .customers .card {
            transition: transform 0.3s ease;
        }

        .customers .card:hover {
            transform: translateY(-10px);
        }

        .pricing {
            padding: 80px 20px;
            background-color: #ffffff;
            text-align: center;
        }

        .pricing h2 {
            margin-bottom: 40px;
            font-size: 2.5rem;
        }

        .pricing .card {
            border: none;
            box-shadow: 0 4px 8px rgba(0, 0, 0, 0.1);
            transition: transform 0.3s ease;
        }

        .pricing .card:hover {
            transform: scale(1.05);
        }

        .footer {
            background: #4caf50;
            color: #fff;
            text-align: center;
            padding: 30px 20px;
        }

        .footer a {
            color: #ffffff;
            margin: 0 10px;
        }
    </style>
</head>

<body>
    <!-- Hero Section -->
    <section class="hero">
        <h1>Welcome to Our Modern Platform</h1>
        <p>Boost your business with cutting-edge solutions and services.</p>
        <a href="#about" class="btn btn-light btn-lg">Learn More</a>
    </section>

    <!-- About Section -->
    <section class="about-section" id="about">
        <h2>About Us</h2>
        <p>We are dedicated to providing top-notch services that meet your needs and exceed your expectations.</p>
    </section>

    <!-- Customer Cards -->
    <section class="customers">
        <div class="container">
            <h2 class="text-center mb-4">Our Happy Customers</h2>
            <div class="row">
                <div class="col-md-4">
                    <div class="card">
                        <img src="https://via.placeholder.com/150" class="card-img-top" alt="Customer Image">
                        <div class="card-body">
                            <h5 class="card-title">John Doe</h5>
                            <p class="card-text">"This service is incredible. Highly recommended!"</p>
                        </div>
                    </div>
                </div>
                <div class="col-md-4">
                    <div class="card">
                        <img src="https://via.placeholder.com/150" class="card-img-top" alt="Customer Image">
                        <div class="card-body">
                            <h5 class="card-title">Jane Smith</h5>
                            <p class="card-text">"A game-changer for my business. Thank you!"</p>
                        </div>
                    </div>
                </div>
                <div class="col-md-4">
                    <div class="card">
                        <img src="https://via.placeholder.com/150" class="card-img-top" alt="Customer Image">
                        <div class="card-body">
                            <h5 class="card-title">Chris Brown</h5>
                            <p class="card-text">"Exceptional support and features. Love it!"</p>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- Pricing Section -->
    <section class="pricing">
        <h2>Pricing Plans</h2>
        <div class="row justify-content-center">
            <div class="col-md-4">
                <div class="card">
                    <div class="card-body">
                        <h5 class="card-title">Basic Plan</h5>
                        <h3 class="card-text">$19/month</h3>
                        <ul class="list-unstyled">
                            <li>5 Projects</li>
                            <li>24/7 Support</li>
                            <li>Access to basic features</li>
                        </ul>
                        <a href="#" class="btn btn-primary">Choose Plan</a>
                    </div>
                </div>
            </div>
            <div class="col-md-4">
                <div class="card">
                    <div class="card-body">
                        <h5 class="card-title">Pro Plan</h5>
                        <h3 class="card-text">$49/month</h3>
                        <ul class="list-unstyled">
                            <li>Unlimited Projects</li>
                            <li>Priority Support</li>
                            <li>Advanced analytics</li>
                        </ul>
                        <a href="#" class="btn btn-primary">Choose Plan</a>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- Footer Section -->
    <footer class="footer">
        <p>&copy; 2024 Modern Platform. All Rights Reserved.</p>
        <div>
            <a href="#"><i class="fab fa-facebook-f"></i></a>
            <a href="#"><i class="fab fa-twitter"></i></a>
            <a href="#"><i class="fab fa-linkedin-in"></i></a>
        </div>
    </footer>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>

</html>
