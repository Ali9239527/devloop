<div class="container">
    <div class="section-header">
        <span class="section-badge">My Work</span>
        <h2 class="section-title">Featured Projects</h2>
        <p class="section-subtitle">A collection of my recent creative work</p>
    </div>

    <!-- Projects Filter -->
    <div class="projects-filter">
        <button class="filter-btn active" data-filter="all">All Projects</button>
        <button class="filter-btn" data-filter="web">Web Development</button>
        <button class="filter-btn" data-filter="mobile">Mobile Apps</button>
        <button class="filter-btn" data-filter="design">UI/UX Design</button>
    </div>

    <!-- Projects Grid -->
    <div class="projects-grid">
        @foreach ($data->projects as $project)
        <div class="relative group rounded-2xl overflow-hidden shadow-lg backdrop-blur-xl">
  <img src="{{ $project->thumbnail }}" alt="{{ $project->title }}" 
       class="w-full h-64 object-cover transition-transform duration-500 group-hover:scale-110">
  
  <div class="absolute inset-0 bg-gradient-to-t from-black/70 via-black/30 to-transparent 
              opacity-0 group-hover:opacity-100 flex flex-col justify-end p-6 transition">
    <h3 class="text-white text-xl font-bold">{{ $project->title }}</h3>
    <button class="mt-3 px-4 py-2 bg-white/20 backdrop-blur-md rounded-full 
                   text-white hover:bg-white/40 transition"
            data-bs-toggle="modal" data-bs-target="#projectModal{{ $project->id }}">
      View Project
    </button>
  </div>
</div>


        <!-- Project Modal -->
        <div class="modal fade project-modal" id="projectModal{{ $project->id }}" tabindex="-1">
            <div class="modal-dialog modal-xl">
                <div class="modal-content">
                    <div class="modal-header">
                        <h5 class="modal-title">{{ $project->name }}</h5>
                        <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                    </div>
                    <div class="modal-body">
                        <div class="project-gallery">
                            <div class="main-gallery-image">
                                <img src="{{ $project->banner_image }}" alt="{{ $project->name }}">
                            </div>
                            @if (count($project->images) > 0)
                            <div class="gallery-thumbnails">
                                @foreach ($project->images as $image)
                                <div class="thumbnail">
                                    <img src="{{ $image->image }}" alt="Thumbnail">
                                </div>
                                @endforeach
                            </div>
                            @endif
                        </div>

                        <div class="project-details">
                            <div class="row">
                                <div class="col-md-8">
                                    <h4>Project Overview</h4>
                                    <p>{{ $project->description }}</p>

                                    @if ($project->features)
                                    <div class="project-features">
                                        <h5>Key Features</h5>
                                        <ul>
                                            @foreach ($project->features as $feature)
                                            <li>{{ $feature }}</li>
                                            @endforeach
                                        </ul>
                                    </div>
                                    @endif
                                </div>
                                <div class="col-md-4">
                                    <div class="project-info">
                                        <h5>Project Info</h5>
                                        <div class="info-item">
                                            <span class="info-label">Category:</span>
                                            <span class="info-value">Web Development</span>
                                        </div>
                                        @if ($project->link)
                                        <div class="info-item">
                                            <span class="info-label">Live Demo:</span>
                                            <a href="{{ $project->link }}" target="_blank" class="info-value">View Project</a>
                                        </div>
                                        @endif
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        @endforeach
    </div>
</div>