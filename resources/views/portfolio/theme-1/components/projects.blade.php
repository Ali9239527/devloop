<section id="projects" class="section">
    <div class="container">
        <div class="text-center mb-5">
            <h2 class="section-title animate__animated animate__fadeIn">My Projects</h2>
            <p class="section-subtitle animate__animated animate__fadeIn animate-delay-1">Some of my recent works</p>
        </div>

        <div class="row g-4">
            @foreach ($data->projects as $index => $project)
                <div class="col-md-6 col-lg-4 animate-on-scroll" data-animation="fadeInUp"
                    data-delay="{{ $index * 100 }}">
                    <div class="card project-card h-100">
                        <!-- Project Banner Image -->
                        <div class="card-banner" style="background-image: url('{{ $project->banner_image }}');">
                            <div class="banner-overlay"></div>
                            <h5>{{ $project->name }}</h5>
                            <div class="image-count-badge">
                                <i class="fas fa-images"></i> {{ count($project->images) + 1 }}
                            </div>
                        </div>



                        <!-- Project Description -->
                        <div class="card-body">
                            <p class="card-text">{{ Str::limit($project->description, 120, '...') }}</p>

                            <!-- Project Actions -->
                            <div class="d-flex justify-content-between align-items-center">
                                <button class="btn btn-sm btn-primary view-details"
                                    data-project-id="{{ $project->id }}" data-bs-toggle="modal"
                                    data-bs-target="#projectModal{{ $project->id }}">
                                    View Details
                                </button>
                                <div class="d-flex">
                                    @if ($project->link)
                                        <a href="{{ $project->link }}" class="btn btn-sm btn-outline-primary me-2"
                                            target="_blank">
                                            <i class="fas fa-external-link-alt"></i> Live Demo
                                        </a>
                                    @endif

                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Project Modal -->
                <div class="modal fade" id="projectModal{{ $project->id }}" tabindex="-1" aria-hidden="true">
                    <div class="modal-dialog modal-lg modal-dialog-centered">
                        <div class="modal-content">
                            <div class="modal-header border-0 pb-0">
                                <h5 class="modal-title">{{ $project->name }}</h5>
                                <button type="button" class="btn-close" data-bs-dismiss="modal"
                                    aria-label="Close"></button>
                            </div>
                            <div class="modal-body">
                                <!-- Project Gallery -->
                                <div class="project-gallery mb-4">
                                    <div class="main-image mb-3">
                                        <a href="{{ $project->banner_image }}" class="glightbox"
                                            data-gallery="gallery{{ $project->id }}">
                                            <img src="{{ $project->banner_image }}" class="img-fluid rounded-3"
                                                alt="{{ $project->name }}">
                                        </a>
                                    </div>
                                    @if (count($project->images) > 0)
                                        <div class="thumbnail-grid">
                                            @foreach ($project->images as $image)
                                                <div class="thumbnail-item">
                                                    <a href="{{ $image->image }}" class="glightbox"
                                                        data-gallery="gallery{{ $project->id }}">
                                                        <img src="{{ $image->image }}" class="img-fluid"
                                                            alt="{{ $project->name }} thumbnail">
                                                    </a>
                                                </div>
                                            @endforeach
                                        </div>
                                    @endif
                                </div>

                                <!-- Project Details -->
                                <div class="project-details">
                                    <div class="row">
                                        <div class="col-md-8">
                                            <h6 class="fw-bold">Project Description</h6>
                                            <p>{{ $project->description }}</p>

                                            @if ($project->features)
                                                <h6 class="fw-bold mt-4">Key Features</h6>
                                                <ul>
                                                    @foreach ($project->features as $feature)
                                                        <li>{{ $feature }}</li>
                                                    @endforeach
                                                </ul>
                                            @endif
                                        </div>
                                        <div class="col-md-4">
                                            <div class="card bg-light border-0 p-3">
                                                <h6 class="fw-bold">Project Info</h6>
                                                <ul class="list-unstyled">

                                                    @if ($project->link)
                                                        <li>
                                                            <strong>Live Demo:</strong>
                                                            <a href="{{ $project->link }}"
                                                                target="_blank">{{ parse_url($project->link, PHP_URL_HOST) }}</a>
                                                        </li>
                                                    @endif
                                                </ul>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                            <div class="modal-footer border-0">
                                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Close</button>
                                @if ($project->link)
                                    <a href="{{ $project->link }}" class="btn btn-primary" target="_blank">Visit
                                        Project</a>
                                @endif
                            </div>
                        </div>
                    </div>
                </div>
            @endforeach
        </div>
    </div>
</section>

<style>
    /* Project Card Styles */
    .project-card {
        border: none;
        border-radius: 12px;
        overflow: hidden;
        background: #fff;
        box-shadow: 0 4px 20px rgba(0, 0, 0, 0.08);
        transition: all 0.3s ease;
    }

    .project-card:hover {
        transform: translateY(-8px);
        box-shadow: 0 12px 24px rgba(0, 0, 0, 0.15);
    }

    /* Banner Image Styles */
    .card-banner {
        height: 200px;
        background-size: cover;
        background-position: center;
        position: relative;
        display: flex;
        align-items: flex-end;
        padding: 20px;
    }

    .banner-overlay {
        position: absolute;
        top: 0;
        left: 0;
        right: 0;
        bottom: 0;
        background: linear-gradient(to bottom, rgba(0, 0, 0, 0), rgba(0, 0, 0, 0.7));
    }

    .card-banner h5 {
        color: white;
        z-index: 1;
        font-size: 1.5rem;
        margin: 0;
        font-weight: 600;
        text-shadow: 0 2px 4px rgba(0, 0, 0, 0.3);
    }

    .image-count-badge {
        position: absolute;
        top: 15px;
        right: 15px;
        background: rgba(0, 0, 0, 0.7);
        color: white;
        padding: 5px 10px;
        border-radius: 20px;
        font-size: 0.8rem;
        z-index: 1;
    }

    /* Card Body Styles */
    .card-body {
        padding: 20px;
    }

    .card-text {
        color: #555;
        font-size: 0.95rem;
        margin-bottom: 15px;
    }

    /* Thumbnail Grid */
    .thumbnail-grid {
        display: grid;
        grid-template-columns: repeat(4, 1fr);
        gap: 10px;
        margin-top: 10px;
    }

    .thumbnail-item {
        border-radius: 8px;
        overflow: hidden;
        cursor: pointer;
        transition: transform 0.3s ease;
    }

    .thumbnail-item:hover {
        transform: scale(1.05);
    }

    .thumbnail-item img {
        width: 100%;
        height: 80px;
        object-fit: cover;
    }

    /* Modal Styles */
    .modal-content {
        border-radius: 12px;
        border: none;
    }

    .modal-header {
        padding: 20px 20px 0;
    }

    .modal-body {
        padding: 20px;
    }

    .main-image img {
        width: 100%;
        max-height: 400px;
        object-fit: contain;
        border-radius: 8px;
    }

    /* Responsive Adjustments */
    @media (max-width: 768px) {
        .thumbnail-grid {
            grid-template-columns: repeat(3, 1fr);
        }

        .card-banner {
            height: 180px;
        }
    }

    @media (max-width: 576px) {
        .thumbnail-grid {
            grid-template-columns: repeat(2, 1fr);
        }
    }
</style>

<script>
    // Initialize GLightbox
    document.addEventListener('DOMContentLoaded', function() {
        // Initialize lightbox for all project galleries
        const lightbox = GLightbox({
            selector: '.glightbox',
            touchNavigation: true,
            loop: true,
        });

        // Toggle full description
        document.querySelectorAll('.toggle-description').forEach(button => {
            button.addEventListener('click', function(e) {
                e.preventDefault();
                const cardText = this.closest('.card-body').querySelector('.card-text');
                const fullText = cardText.getAttribute('data-full-text');

                if (!fullText) {
                    // Store full text if not already stored
                    const projectId = this.closest('.card').getAttribute('data-project-id');
                    const project = {!! json_encode($data->projects) !!}.find(p => p.id == projectId);
                    cardText.setAttribute('data-full-text', project.description);
                    cardText.textContent = project.description;
                    this.textContent = 'Read Less';
                } else {
                    // Toggle between short and full text
                    if (cardText.textContent.length > 120) {
                        cardText.textContent = cardText.textContent.substring(0, 120) + '...';
                        this.textContent = 'Read More';
                    } else {
                        cardText.textContent = fullText;
                        this.textContent = 'Read Less';
                    }
                }
            });
        });
    });
</script>
