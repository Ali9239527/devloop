<div class="container-fluid">
    <div class="row align-items-center min-vh-100">
        <div class="col-lg-6">
            <div class="hero-content">
                <div class="badge-section">
                    <span class="welcome-badge">Welcome to My World</span>
                </div>
                
                <h1 class="hero-title">
                    <span class="title-line">Hello, I'm</span>
                    <span class="title-name">{{ $data->name }}</span>
                    <span class="title-role">{{ $data->resume->designation ?? 'Digital Creator' }}</span>
                </h1>

                <p class="hero-description">
                    {{ $data->resume->description ?? 'Passionate about creating amazing digital experiences that make a difference.' }}
                </p>

                <div class="hero-stats">
                    <div class="stat-item">
                        <div class="stat-number" data-count="{{ $data->projects->count() }}">0</div>
                        <div class="stat-label">Projects</div>
                    </div>
                    <div class="stat-item">
                        <div class="stat-number" data-count="{{ $data->resume->certificates->count() ?? 5 }}">0</div>
                        <div class="stat-label">Certificates</div>
                    </div>
                    <div class="stat-item">
                        <div class="stat-number" data-count="2">0</div>
                        <div class="stat-label">Years Exp</div>
                    </div>
                </div>

                <div class="hero-actions">
                    <a href="#contact" class="btn btn-primary btn-lg">
                        <i class="fas fa-paper-plane"></i>
                        Start Project
                    </a>
                    <a href="#projects" class="btn btn-outline-secondary btn-lg">
                        <i class="fas fa-eye"></i>
                        View Work
                    </a>
                </div>
            </div>
        </div>

        <div class="col-lg-6">
            <div class="hero-visual">
                <div class="floating-card card-1">
                    <i class="fab fa-html5"></i>
                    <span>Frontend</span>
                </div>
                <div class="floating-card card-2">
                    <i class="fab fa-js"></i>
                    <span>JavaScript</span>
                </div>
                <div class="floating-card card-3">
                    <i class="fab fa-react"></i>
                    <span>React</span>
                </div>
                
                <div class="main-profile">
                    <img src="{{ $data->resume->image ?? '' }}" alt="{{ $data->name }}" class="profile-image">
                    <div class="profile-glow"></div>
                </div>
            </div>
        </div>
    </div>
</div>