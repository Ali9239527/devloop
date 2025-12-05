@extends('main.layout.main')

@section('content')
    <div class="container py-4  mb-4 pb-4">
        <!-- Header with Add Button -->
        <div class="d-flex justify-content-between align-items-center mb-4">
            <h2 class="mb-0">My Projects</h2>
            <a href="{{ route('user.project.create') }}" class="btn btn-primary">
                <i class="fas fa-plus me-2"></i> Add Project
            </a>
        </div>

        <!-- Projects Grid -->
        @if ($data->count() > 0)
            <div class="row g-4">
                @foreach ($data as $project)
                    <div class="col-md-6 col-lg-4">
                        <div class="project-card card h-100 border-0 shadow-sm overflow-hidden">
                            <!-- Project Image with Hover Effect -->
                            <div class="project-image-container">
                                <img src="{{ asset($project->banner_image) }}" class="card-img-top"
                                    alt="{{ $project->name }}" loading="lazy">
                                <div class="project-overlay"></div>
                            </div>

                            <!-- Project Content -->
                            <div class="card-body position-relative">
                                <div class="d-flex justify-content-between align-items-start mb-2">
                                    <h5 class="card-title mb-0">{{ $project->name }}</h5>
                                    @if ($project->link)
                                        <a href="{{ $project->link }}" target="_blank" class="project-link"
                                            title="Visit Project">
                                            <i class="fas fa-external-link-alt"></i>
                                        </a>
                                    @endif
                                </div>

                                <p class="card-text text-muted mb-3">
                                    {{ \Illuminate\Support\Str::limit($project->description, 120) }}
                                </p>

                                <!-- Action Buttons -->
                                <div class="d-flex flex-wrap gap-2">
                                    <a href="{{ route('user.project.edit', $project->id) }}"
                                        class="btn btn-sm btn-outline-primary" title="Edit Project">
                                        <i class="fas fa-edit"></i>
                                    </a>

                                    <a href="{{ route('user.project.images', $project->id) }}"
                                        class="btn btn-sm btn-outline-info" title="Manage Images">
                                        <i class="fas fa-images"></i>
                                    </a>

                                    <form action="{{ route('user.project.destroy', $project->id) }}" method="POST"
                                        class="d-inline">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="btn btn-sm btn-outline-danger" title="Delete Project"
                                            onclick="return confirm('Are you sure you want to delete this project?');">
                                            <i class="fas fa-trash"></i>
                                        </button>
                                    </form>
                                </div>
                            </div>
                        </div>
                    </div>
                @endforeach
            </div>

            <div class="d-flex justify-content-center mt-4">
                {!! $data->links('pagination::bootstrap-5') !!}
            </div>
        @else
            <!-- Empty State -->
            <div class="text-center py-5">
                <div class="empty-icon mb-4">
                    <i class="fas fa-project-diagram fa-4x text-muted"></i>
                </div>
                <h4 class="mb-3">No Projects Found</h4>
                <p class="text-muted mb-4">You haven't added any projects yet. Get started by adding your first project.</p>
                <a href="{{ route('user.project.create') }}" class="btn btn-primary px-4">
                    <i class="fas fa-plus me-2"></i> Add Project
                </a>
            </div>
        @endif
    </div>

    <style>
        /* Project Card Styles */
        .project-card {
            transition: transform 0.3s ease, box-shadow 0.3s ease;
            border-radius: 12px;
            overflow: hidden;
        }

        .project-card:hover {
            transform: translateY(-5px);
            box-shadow: 0 10px 20px rgba(0, 0, 0, 0.1);
        }

        /* Project Image Container */
        .project-image-container {
            position: relative;
            overflow: hidden;
            height: 200px;
        }

        .project-image-container img {
            width: 100%;
            height: 100%;
            object-fit: cover;
            transition: transform 0.5s ease;
        }

        .project-card:hover .project-image-container img {
            transform: scale(1.05);
        }

        .project-overlay {
            position: absolute;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            background: linear-gradient(to bottom, rgba(0, 0, 0, 0.1), rgba(0, 0, 0, 0.3));
        }

        /* Project Link */
        .project-link {
            color: #6c63ff;
            transition: color 0.3s ease;
        }

        .project-link:hover {
            color: #4a42d4;
        }

        /* Action Buttons */
        .btn-outline-primary {
            border-color: #6c63ff;
            color: #6c63ff;
        }

        .btn-outline-primary:hover {
            background-color: #6c63ff;
            color: white;
        }

        .btn-outline-info {
            border-color: #17a2b8;
            color: #17a2b8;
        }

        .btn-outline-info:hover {
            background-color: #17a2b8;
            color: white;
        }

        .btn-outline-danger {
            border-color: #dc3545;
            color: #dc3545;
        }

        .btn-outline-danger:hover {
            background-color: #dc3545;
            color: white;
        }


        /* Empty State */
        .empty-icon {
            opacity: 0.5;
        }
    </style>
@endsection
