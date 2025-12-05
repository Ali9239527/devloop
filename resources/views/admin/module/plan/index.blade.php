@extends('main.layout.main')

@section('content')
    <div class="container">
        <h2 class="mb-4">All Plans</h2>

        <a href="{{ route('admin.plan.create') }}" class="btn btn-primary mb-3">Add New Plan</a>

        <div class="row">
            @foreach ($data as $plan)
                <div class="col-md-4 mb-4">
                    <div class="card shadow-sm border-light">
                        <div class="card-header text-center">
                            <h5 class="card-title text-primary">{{ $plan->name }}</h5>
                        </div>
                        <div class="card-body">
                            <p class="card-text"><strong>Price:</strong> {{ $plan->price }}</p>

                            <h6 class="mt-3"><strong>Features:</strong></h6>
                            <ul class="list-unstyled">
                                @foreach ($plan->features as $feature)
                                    <li class="d-flex align-items-center">
                                        <i class="bi bi-check-circle-fill text-success mr-2"></i>
                                        {{ $feature->name }}
                                    </li>
                                @endforeach
                            </ul>
                        </div>
                        <div class="card-footer text-right">
                            <a href="{{ route('admin.plan.edit', $plan->id) }}" class="btn btn-warning btn-sm">
                                <i class="bi bi-pencil-square"></i> Edit
                            </a>
                            <form action="{{ route('admin.plan.destroy', $plan->id) }}" method="POST"
                                style="display:inline;">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="btn btn-danger btn-sm">
                                    <i class="bi bi-trash"></i> Delete
                                </button>
                            </form>
                        </div>
                    </div>
                </div>
            @endforeach
        </div>
    </div>
@endsection
