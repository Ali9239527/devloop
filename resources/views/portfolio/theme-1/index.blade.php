<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>{{ $data->name }} | Portfolio</title>
    <!-- Favicons -->
    <link href="{{ asset('landing/assets/img/icon.ico') }}" rel="icon">
    <link href="{{ asset('landing/assets/img/icon.ico') }}" rel="apple-touch-icon">
    <!-- Bootstrap 5 CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0-alpha1/dist/css/bootstrap.min.css" rel="stylesheet">
    <!-- Font Awesome -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <!-- Animate.css -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/animate.css/4.1.1/animate.min.css">
    <!-- Google Fonts -->
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700&display=swap"
        rel="stylesheet">
    <link href="{{ asset('portfolio/theme-1/css/styles.css') }}" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Orbitron:wght@400;700;900&display=swap" rel="stylesheet">
    <!-- Google tag (gtag.js) -->
  <!-- Google tag (gtag.js) -->
<script async src="https://www.googletagmanager.com/gtag/js?id=G-WJJC9YM9CH"></script>
<script>
  window.dataLayer = window.dataLayer || [];
  function gtag(){dataLayer.push(arguments);}
  gtag('js', new Date());

  gtag('config', 'G-WJJC9YM9CH');
</script>
    
</head>

<body>
    <!-- Navigation -->
    <nav class="navbar main-nav navbar-expand-lg fixed-top animate__animated animate__fadeInDown">
        @include('portfolio.theme-1.components.nav')
    </nav>

    <!-- Home Section -->
    <section id="home" class="section">
        @include('portfolio.theme-1.components.home')
    </section>

    <!-- Resume Section -->
    @include('portfolio.theme-1.components.resume')

    <!-- Projects Section -->
    @include('portfolio.theme-1.components.projects')

    <!-- Services Section -->
    @include('portfolio.theme-1.components.services')

    <!-- Contact Section -->
    @include('portfolio.theme-1.components.contact')

    <!-- Footer -->
    <footer class="animate__animated animate__fadeInUp">
        <div class="container">
            <p>&copy; 2023 My Portfolio. All rights reserved.</p>
        </div>
    </footer>

    <!-- Floating Chat Button -->
    <div class="chat-btn animate__animated animate__bounceIn">
        <i class="fas fa-comment-dots fs-4"></i>
        <div class="chat-options">
            @if ($data->resume && $data->resume->phone1)
                <a href="https://wa.me/{{ $data->resume->phone1 }}"
                    style="text-decoration: none !important;text-color:black">
                    <div class="chat-option text-dark" data-option="whatsapp">
                        <i class="fab fa-whatsapp"></i> WhatsApp
                    </div>
                </a>
            @elseif($data->resume && $data->resume->phone2)
                <a href="https://wa.me/{{ $data->resume->phone2 }}"
                    style="text-decoration: none !important;text-color:black">
                    <div class="chat-option text-dark" data-option="whatsapp">
                        <i class="fab fa-whatsapp"></i> WhatsApp
                    </div>
                </a>
            @else
                <div class="chat-option text-dark" data-option="whatsapp">
                    <i class="fab fa-whatsapp"></i> WhatsApp
                </div>
            @endif
            <div class="chat-option" data-option="live-chat">
                <i class="fas fa-comments"></i> Live Chat
            </div>
            <div class="chat-option" data-option="contact">
                <i class="fas fa-envelope"></i> Contact Us
            </div>
        </div>
    </div>

    <!-- Live Chat Modal -->
    <div class="modal fade" id="liveChatModal" tabindex="-1" aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title">Live Chat</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body text-center p-5">
                    <i class="fas fa-comments fs-1 text-primary mb-4"></i>
                    <h4>Coming Soon!</h4>
                    <p class="text-muted">Our live chat feature is under development and will be available soon.</p>
                </div>
                <div class="modal-footer justify-content-center">
                    <button type="button" class="btn btn-primary" data-bs-dismiss="modal">OK</button>
                </div>
            </div>
        </div>
    </div>

    <!-- Bootstrap JS Bundle with Popper -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0-alpha1/dist/js/bootstrap.bundle.min.js"></script>
    <script>
        // Activate navbar item on scroll
        const sections = document.querySelectorAll('section');
        const navItems = document.querySelectorAll('.nav-link');

        window.addEventListener('scroll', () => {
            let current = '';

            sections.forEach(section => {
                const sectionTop = section.offsetTop;
                const sectionHeight = section.clientHeight;

                if (pageYOffset >= (sectionTop - sectionHeight / 3)) {
                    current = section.getAttribute('id');
                }
            });

            navItems.forEach(item => {
                item.classList.remove('active');
                if (item.getAttribute('href') === `#${current}`) {
                    item.classList.add('active');
                }
            });
        });

        // Chat button functionality
        const chatBtn = document.querySelector('.chat-btn');
        const chatOptions = document.querySelector('.chat-options');

        chatBtn.addEventListener('click', () => {
            chatOptions.classList.toggle('show');
        });

        // Chat options functionality
        document.querySelectorAll('.chat-option').forEach(option => {
            option.addEventListener('click', function() {
                const optionType = this.getAttribute('data-option');
                chatOptions.classList.remove('show');

                switch (optionType) {
                    case 'whatsapp':

                        break;
                    case 'live-chat':
                        const liveChatModal = new bootstrap.Modal(document.getElementById('liveChatModal'));
                        liveChatModal.show();
                        break;
                    case 'contact':
                        document.querySelector('.nav-link[href="#contact"]').click();
                        break;
                }
            });
        });

        // Close chat options when clicking outside
        document.addEventListener('click', function(e) {
            if (!chatBtn.contains(e.target) && !chatOptions.contains(e.target)) {
                chatOptions.classList.remove('show');
            }
        });

        // Add animation classes when elements come into view
        const animateOnScroll = () => {
            const elements = document.querySelectorAll('.animate__animated');

            elements.forEach(element => {
                const elementPosition = element.getBoundingClientRect().top;
                const screenPosition = window.innerHeight / 1.3;

                if (elementPosition < screenPosition) {
                    const animationClass = element.classList[1];
                    element.classList.add('animate__animated', animationClass);
                }
            });
        };

        window.addEventListener('scroll', animateOnScroll);
        // Initial check in case elements are already in view
        animateOnScroll();
    </script>
</body>

</html>
