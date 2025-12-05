@extends('main.layout.main')

@section('content')
<div class="container pb-4 mb-4">
    <div class="page-title mb-4">
        <h3 class="text-primary">Edit Service</h3>
    </div>
    <form action="{{ route('user.service.update', $service->id) }}" method="POST" enctype="multipart/form-data" class=" mb-4 pb-4">
        @csrf
        @method('PUT')

        <div class="form-group mb-3">
            <label for="name" class="form-label">Service Name</label>
            <input type="text" name="name" id="name" class="form-control @error('name') is-invalid @enderror"
                value="{{ old('name', $service->name) }}" required>
            @error('name')
                <div class="invalid-feedback">{{ $message }}</div>
            @enderror
        </div>

        <div class="form-group mb-3">
            <label for="description" class="form-label">Service Description</label>
            <textarea name="description" id="description" class="form-control @error('description') is-invalid @enderror"
                rows="4" required>{{ old('description', $service->description) }}</textarea>
            @error('description')
                <div class="invalid-feedback">{{ $message }}</div>
            @enderror
        </div>

        <div class="form-group mb-3">
            <label for="image" class="form-label">Banner Image</label>
            <input type="file" name="image" id="image" class="form-control @error('image') is-invalid @enderror">
            <small class="text-muted">Leave blank if you don't want to change the image.</small>
            @error('image')
                <div class="invalid-feedback">{{ $message }}</div>
            @enderror
            @if ($service->image)
                <div class="mt-2">
                    <img src="{{ asset($service->image) }}" alt="{{ $service->name }}" class="img-thumbnail"
                        style="max-height: 150px;">
                </div>
            @endif
        </div>

        <button type="submit" class="btn btn-dark mb-4">Update Service</button>
    </form>
</div>
@endsection
