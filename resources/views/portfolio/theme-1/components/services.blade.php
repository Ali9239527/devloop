<section id="services" class="section bg-light py-5">
    <div class="container">
        <h2 class="section-title text-center mb-5 animate__animated animate__fadeInUp">My Services</h2>

        <div class="row g-4">
            @if ($data->services->count() > 0)
                @foreach ($data->services as $service)
                    <div class="col-md-6 col-lg-4 animate__animated animate__fadeInUp">
                        <div class="card service-card h-100 border-0 shadow-sm hover-shadow transition p-4 text-center rounded-4 bg-white"
                             data-service-id="{{ $service->id }}">
                            
                            <!-- Image Container - Click to expand within card -->
                            <div class="image-container position-relative mb-4 overflow-hidden rounded-4"
                                 style="background-color: rgba(13, 110, 253, 0.1); min-height: 150px;">
                                
                                <img src="{{ $service->image }}" 
                                     alt="{{ $service->name }}"
                                     class="service-image w-100 h-100 object-fit-cover rounded-4"
                                     style="cursor: pointer; transition: all 0.4s ease;"
                                     onclick="toggleImageExpand(this, {{ $service->id }})">
                                
                                <!-- Expand/Collapse Indicator -->
                                <div class="image-expand-indicator position-absolute bottom-3 end-3 bg-white rounded-circle p-2 shadow-sm"
                                     style="width: 36px; height: 36px; display: flex; align-items: center; justify-content: center;"
                                     onclick="toggleImageExpand(this.previousElementSibling, {{ $service->id }})">
                                    <i class="fas fa-expand-alt text-primary"></i>
                                </div>
                                
                                <!-- Image State Text -->
                                <div class="image-state-text position-absolute top-3 start-3 bg-white px-3 py-1 rounded-pill shadow-sm"
                                     style="font-size: 0.8rem; opacity: 0; transition: opacity 0.3s;">
                                    Click to view full image
                                </div>
                            </div>
                            
                            <h5 class="fw-bold mb-2">{{ $service->name }}</h5>
                            
                            <!-- Description with expandable area -->
                            <div class="service-description">
                                <div class="short-description">
                                    <p class="text-muted mb-0">{{ Str::limit($service->description, 100, '...') }}</p>
                                    @if(strlen($service->description) > 100)
                                    <button class="btn btn-link btn-sm p-0 text-decoration-none mt-2 read-more-btn" 
                                            data-service-id="{{ $service->id }}">
                                        Read more <i class="fas fa-chevron-down ms-1"></i>
                                    </button>
                                    @endif
                                </div>
                                
                                <div class="full-description d-none" id="full-desc-{{ $service->id }}">
                                    <p class="text-muted mb-3">{{ $service->description }}</p>
                                    <button class="btn btn-link btn-sm p-0 text-decoration-none read-less-btn"
                                            data-service-id="{{ $service->id }}">
                                        Read less <i class="fas fa-chevron-up ms-1"></i>
                                    </button>
                                </div>
                            </div>
                        </div>
                    </div>
                @endforeach
            @else
                <p class="text-center">No Services Found</p>
            @endif
        </div>
    </div>
</section>

<style>
    .service-card {
        transition: all 0.4s cubic-bezier(0.4, 0, 0.2, 1);
        position: relative;
        z-index: 1;
    }
    
    /* Expanded state for text */
    .service-card.text-expanded {
        transform: scale(1.02);
        z-index: 10;
        box-shadow: 0 20px 40px rgba(0, 0, 0, 0.15);
        margin-bottom: 1.5rem !important;
    }
    
    /* Image container styling */
    .image-container {
        transition: all 0.4s ease;
        position: relative;
    }
    
    /* Default state - rounded image */
    .service-card:not(.image-expanded) .service-image {
        border-radius: 1rem;
        max-height: 200px;
    }
    
    /* Expanded image state */
    .service-card.image-expanded .service-image {
        border-radius: 0.5rem !important;
        max-height: 400px !important;
        object-fit: contain !important;
        background: rgba(0, 0, 0, 0.03);
        padding: 10px;
    }
    
    .service-card.image-expanded .image-container {
        margin-bottom: 2rem !important;
        border: 2px solid rgba(13, 110, 253, 0.2);
        background: white !important;
    }
    
    .service-card.image-expanded .image-expand-indicator i {
        transform: rotate(45deg);
    }
    
    .service-card.image-expanded .image-state-text {
        opacity: 1 !important;
        background: rgba(13, 110, 253, 0.1);
        color: #0d6efd;
    }
    
    /* Image hover effects */
    .service-image:hover {
        transform: scale(1.02);
        box-shadow: 0 5px 15px rgba(0, 0, 0, 0.1);
    }
    
    .image-container:hover .image-state-text {
        opacity: 1 !important;
    }
    
    .image-expand-indicator {
        transition: all 0.3s ease;
        cursor: pointer;
        opacity: 0.7;
        z-index: 2;
    }
    
    .image-expand-indicator:hover {
        opacity: 1;
        transform: scale(1.1);
    }
    
    /* Description Animation */
    .service-description {
        position: relative;
        overflow: hidden;
    }
    
    .short-description, .full-description {
        transition: all 0.4s ease;
    }
    
    .full-description.show {
        display: block !important;
        animation: slideDown 0.4s ease;
    }
    
    .short-description.hide {
        display: none;
    }
    
    .read-more-btn, .read-less-btn {
        transition: all 0.3s ease;
    }
    
    .read-more-btn:hover, .read-less-btn:hover {
        transform: translateY(-2px);
    }
    
    /* Responsive adjustments */
    @media (max-width: 768px) {
        /* Fix mobile scrolling issue */
        body:has(.service-card.text-expanded) {
            overflow: visible;
        }
        
        .service-card.text-expanded {
            position: relative !important;
            top: auto !important;
            left: auto !important;
            transform: scale(1.02) !important;
            width: 100% !important;
            max-height: none !important;
            overflow-y: visible !important;
            z-index: 10 !important;
            margin-bottom: 1.5rem !important;
        }
        
        .service-card.image-expanded .service-image {
            max-height: 300px !important;
        }
        
        /* Ensure expanded cards don't overlap */
        .row.g-4 {
            overflow: visible;
        }
    }
    
    @media (max-width: 576px) {
        .service-card.image-expanded .service-image {
            max-height: 250px !important;
        }
        
        .service-card.text-expanded {
            transform: scale(1.01) !important;
            margin-bottom: 1rem !important;
        }
    }
    
    /* For very small screens */
    @media (max-width: 375px) {
        .service-card.image-expanded .service-image {
            max-height: 200px !important;
        }
    }
    
    /* Animations */
    @keyframes slideDown {
        from {
            opacity: 0;
            transform: translateY(-10px);
        }
        to {
            opacity: 1;
            transform: translateY(0);
        }
    }
    
    /* Smooth card expansion */
    .service-card .service-description {
        transition: max-height 0.5s ease;
    }
    
    /* Prevent body scroll when image is expanded on mobile */
    body.image-expanded-active {
        overflow: hidden;
    }
</style>

<script>
document.addEventListener('DOMContentLoaded', function() {
    // Description expand/collapse
    const readMoreBtns = document.querySelectorAll('.read-more-btn');
    const readLessBtns = document.querySelectorAll('.read-less-btn');
    
    readMoreBtns.forEach(btn => {
        btn.addEventListener('click', function(e) {
            e.stopPropagation(); // Prevent event bubbling
            const serviceId = this.getAttribute('data-service-id');
            const card = this.closest('.service-card');
            
            // First, collapse image if expanded
            if (card.classList.contains('image-expanded')) {
                card.classList.remove('image-expanded');
                document.body.classList.remove('image-expanded-active');
            }
            
            // Toggle text expansion
            if (card.classList.contains('text-expanded')) {
                collapseText(card, serviceId);
            } else {
                expandText(card, serviceId);
            }
        });
    });
    
    readLessBtns.forEach(btn => {
        btn.addEventListener('click', function(e) {
            e.stopPropagation();
            const serviceId = this.getAttribute('data-service-id');
            const card = this.closest('.service-card');
            collapseText(card, serviceId);
        });
    });
    
    // Function to expand text
    function expandText(card, serviceId) {
        const shortDesc = card.querySelector('.short-description');
        const fullDesc = document.getElementById(`full-desc-${serviceId}`);
        
        // Remove text-expanded from all cards first
        document.querySelectorAll('.service-card.text-expanded').forEach(otherCard => {
            if (otherCard !== card) {
                const otherId = otherCard.getAttribute('data-service-id');
                collapseText(otherCard, otherId);
            }
        });
        
        // Expand current card
        card.classList.add('text-expanded');
        shortDesc.classList.add('hide');
        fullDesc.classList.remove('d-none');
        fullDesc.classList.add('show');
        
        // Scroll to card smoothly (but not too far on mobile)
        if (window.innerWidth > 768) {
            card.scrollIntoView({ behavior: 'smooth', block: 'center' });
        } else {
            // On mobile, scroll just enough to see the card
            const cardRect = card.getBoundingClientRect();
            const isInView = cardRect.top >= 0 && cardRect.bottom <= window.innerHeight;
            
            if (!isInView) {
                card.scrollIntoView({ behavior: 'smooth', block: 'nearest' });
            }
        }
    }
    
    // Function to collapse text
    function collapseText(card, serviceId) {
        const fullDesc = document.getElementById(`full-desc-${serviceId}`);
        const shortDesc = card.querySelector('.short-description');
        
        card.classList.remove('text-expanded');
        fullDesc.classList.remove('show');
        setTimeout(() => {
            fullDesc.classList.add('d-none');
            shortDesc.classList.remove('hide');
        }, 300);
    }
    
    // Close expanded card when clicking outside
    document.addEventListener('click', function(e) {
        // Handle text expansion
        const textExpandedCards = document.querySelectorAll('.service-card.text-expanded');
        
        textExpandedCards.forEach(card => {
            if (!card.contains(e.target) && 
                !e.target.classList.contains('read-more-btn') &&
                !e.target.classList.contains('read-less-btn')) {
                
                const serviceId = card.getAttribute('data-service-id');
                collapseText(card, serviceId);
            }
        });
        
        // Handle image expansion
        const imageExpandedCards = document.querySelectorAll('.service-card.image-expanded');
        
        imageExpandedCards.forEach(card => {
            if (!card.contains(e.target) && 
                !e.target.classList.contains('service-image') &&
                !e.target.classList.contains('image-expand-indicator')) {
                
                card.classList.remove('image-expanded');
                document.body.classList.remove('image-expanded-active');
            }
        });
    });
    
    // Handle escape key
    document.addEventListener('keydown', function(e) {
        if (e.key === 'Escape') {
            // Collapse all expanded cards
            document.querySelectorAll('.service-card.text-expanded').forEach(card => {
                const serviceId = card.getAttribute('data-service-id');
                collapseText(card, serviceId);
            });
            
            document.querySelectorAll('.service-card.image-expanded').forEach(card => {
                card.classList.remove('image-expanded');
                document.body.classList.remove('image-expanded-active');
            });
        }
    });
});

// Function to toggle image expand within the card
function toggleImageExpand(imgElement, serviceId) {
    const card = imgElement.closest('.service-card');
    const isCurrentlyExpanded = card.classList.contains('image-expanded');
    
    // Close all other expanded images first
    if (!isCurrentlyExpanded) {
        document.querySelectorAll('.service-card.image-expanded').forEach(otherCard => {
            if (otherCard !== card) {
                otherCard.classList.remove('image-expanded');
                document.body.classList.remove('image-expanded-active');
            }
        });
    }
    
    // Collapse text if expanded
    if (card.classList.contains('text-expanded')) {
        const fullDesc = document.getElementById(`full-desc-${serviceId}`);
        const shortDesc = card.querySelector('.short-description');
        
        card.classList.remove('text-expanded');
        fullDesc.classList.remove('show');
        setTimeout(() => {
            fullDesc.classList.add('d-none');
            shortDesc.classList.remove('hide');
        }, 300);
    }
    
    // Toggle image expansion
    card.classList.toggle('image-expanded');
    
    // Handle body scroll on mobile
    if (window.innerWidth <= 768) {
        if (card.classList.contains('image-expanded')) {
            document.body.classList.add('image-expanded-active');
            // Scroll to the card
            card.scrollIntoView({ behavior: 'smooth', block: 'center' });
        } else {
            document.body.classList.remove('image-expanded-active');
        }
    }
    
    // Update the expand indicator icon
    const indicator = card.querySelector('.image-expand-indicator i');
    if (card.classList.contains('image-expanded')) {
        indicator.style.transform = 'rotate(45deg)';
    } else {
        indicator.style.transform = 'rotate(0deg)';
    }
}
</script>