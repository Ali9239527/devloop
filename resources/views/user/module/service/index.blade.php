@extends('main.layout.main')

@section('content')
    <div class="container py-4  mb-4 pb-4">
        <!-- Header with Add Button -->
        <div class="d-flex justify-content-between align-items-center mb-4">
            <h2 class="mb-0">My Services</h2>
            <a href="{{ route('user.service.create') }}" class="btn btn-primary">
                <i class="fas fa-plus me-2"></i> Add Service
            </a>
        </div>

        <!-- Services Grid -->
        @if ($data->count() > 0)
            <div class="row g-4">
                @foreach ($data as $service)
                    <div class="col-md-6 col-lg-4">
                        <div class="service-card card h-100 border-0 shadow-sm overflow-hidden">
                            <!-- Service Image with Hover Effect -->
                            <div class="service-image-container">
                                <img src="{{ asset($service->image) }}" class="card-img-top" alt="{{ $service->name }}"
                                    loading="lazy">
                                <div class="service-overlay"></div>
                            </div>

                            <!-- Service Content -->
                            <div class="card-body position-relative">
                                <div class="d-flex justify-content-between align-items-start mb-2">
                                    <h5 class="card-title mb-0">{{ $service->name }}</h5>
                                </div>

                                <p class="card-text text-muted mb-3">
                                    {{ \Illuminate\Support\Str::limit($service->description, 120) }}
                                </p>

                                <!-- Action Buttons -->
                                <div class="d-flex flex-wrap gap-2">
                                    <a href="{{ route('user.service.edit', $service->id) }}"
                                        class="btn btn-sm btn-outline-primary" title="Edit Service">
                                        <i class="fas fa-edit"></i>
                                    </a>

                                    <form action="{{ route('user.service.destroy', $service->id) }}" method="POST"
                                        class="d-inline">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="btn btn-sm btn-outline-danger" title="Delete Service"
                                            onclick="return confirm('Are you sure you want to delete this service?');">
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
                    <i class="fas fa-concierge-bell fa-4x text-muted"></i>
                </div>
                <h4 class="mb-3">No Services Found</h4>
                <p class="text-muted mb-4">You haven't added any services yet. Get started by adding your first service.</p>
                <a href="{{ route('user.service.create') }}" class="btn btn-primary px-4">
                    <i class="fas fa-plus me-2"></i> Add Service
                </a>
            </div>
        @endif
    </div>

    <style>
        /* Service Card Styles - Matching Projects Style */
        .service-card {
            transition: transform 0.3s ease, box-shadow 0.3s ease;
            border-radius: 12px;
            overflow: hidden;
        }

        .service-card:hover {
            transform: translateY(-5px);
            box-shadow: 0 10px 20px rgba(0, 0, 0, 0.1);
        }

        /* Service Image Container */
        .service-image-container {
            position: relative;
            overflow: hidden;
            height: 200px;
        }

        .service-image-container img {
            width: 100%;
            height: 100%;
            object-fit: cover;
            transition: transform 0.5s ease;
        }

        .service-card:hover .service-image-container img {
            transform: scale(1.05);
        }

        .service-overlay {
            position: absolute;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            background: linear-gradient(to bottom, rgba(0, 0, 0, 0.1), rgba(0, 0, 0, 0.3));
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
