
<div class="particles" id="particles"></div>
<div class="container">
    <div class="row align-items-center">
        <div class="col-lg-6 order-lg-1 order-2 animate__animated animate__fadeInLeft">
            <h1 class="hero-text mb-4">Hi, I'm <span>{{ $data->name }}</span></h1>
            
            <div class="description-section mb-4">
                <p class="lead text-muted short-description">
                    {{ Str::limit($data->resume->description ?? '', 120) }}
                </p>
                <button class="read-more-btn" data-bs-toggle="modal" data-bs-target="#descriptionModal">
                    Read more <i class="fas fa-arrow-right"></i>
                </button>
            </div>
            
            <div class="d-flex gap-3">
                <a href="#contact" class="btn btn-primary btn-lg px-4">Hire Me</a>
                <a href="#projects" class="btn btn-outline-primary btn-lg px-4">View Work</a>
            </div>
        </div>
        <div class="col-lg-6 order-lg-2 order-1 text-center animate__animated animate__fadeInRight">
            <img src="{{ $data->resume ? $data->resume->image : '' }}" alt="Alex Carter" class="profile-img">
        </div>
    </div>
</div>

<!-- Description Modal -->
<div class="modal fade" id="descriptionModal" tabindex="-1" aria-labelledby="descriptionModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title" id="descriptionModalLabel">About Me</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body">
                <p>{{ $data->resume->description ?? '' }}</p>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-primary" data-bs-dismiss="modal">Close</button>
            </div>
        </div>
    </div>
</div>

<style>
    .description-section {
        position: relative;
        padding-right: 20px;
    }
    
    .short-description {
        margin-bottom: 8px !important;
        line-height: 1.6;
    }
    
    .read-more-btn {
        background: none;
        border: none;
        color: #6c757d;
        font-size: 0.9rem;
        padding: 0;
        display: inline-flex;
        align-items: center;
        gap: 5px;
        transition: all 0.3s ease;
        cursor: pointer;
    }
    
    .read-more-btn:hover {
        color: #0d6efd;
        gap: 8px;
    }
    
    /* Modal Styles */
    .modal-content {
        border-radius: 12px;
        border: none;
        box-shadow: 0 10px 30px rgba(0, 0, 0, 0.15);
    }
    
    .modal-header {
        border-bottom: 1px solid #f0f0f0;
        padding: 20px 25px 15px;
    }
    
    .modal-title {
        font-weight: 600;
        color: #2d3748;
    }
    
    .modal-body {
        padding: 25px;
        line-height: 1.7;
        color: #4a5568;
    }
    
    .modal-footer {
        border-top: 1px solid #f0f0f0;
        padding: 15px 25px 20px;
    }
    
    .btn-close {
        background-size: 0.8rem;
        opacity: 0.6;
        transition: opacity 0.2s ease;
    }
    
    .btn-close:hover {
        opacity: 1;
    }
    
    /* Animation for modal */
    .modal.fade .modal-dialog {
        transform: translateY(30px);
        transition: transform 0.3s ease-out;
    }
    
    .modal.show .modal-dialog {
        transform: translateY(0);
    }
</style>

<script>
document.addEventListener('DOMContentLoaded', function() {
    // Optional: Add some simple particle effect
    const particlesContainer = document.getElementById('particles');
    if (particlesContainer) {
        for (let i = 0; i < 20; i++) {
            const particle = document.createElement('div');
            particle.style.position = 'absolute';
            particle.style.width = Math.random() * 5 + 2 + 'px';
            particle.style.height = particle.style.width;
            particle.style.background = 'rgba(13, 110, 253, 0.2)';
            particle.style.borderRadius = '50%';
            particle.style.opacity = Math.random() * 0.5;
            particle.style.left = Math.random() * 100 + 'vw';
            particle.style.top = Math.random() * 100 + 'vh';
            
            particlesContainer.appendChild(particle);
            
            // Animate the particle
            animateParticle(particle);
        }
        
        function animateParticle(el) {
            const duration = Math.random() * 10 + 5;
            
            el.animate([
                { transform: 'translateY(0px)', opacity: parseFloat(el.style.opacity) },
                { transform: `translateY(${Math.random() * 30 - 15}px) translateX(${Math.random() * 30 - 15}px)`, opacity: Math.random() * 0.3 }
            ], {
                duration: duration * 1000,
                iterations: Infinity,
                direction: 'alternate',
                easing: 'ease-in-out'
            });
        }
    }
});
</script>