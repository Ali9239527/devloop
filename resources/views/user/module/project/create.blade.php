@extends('main.layout.main')

@section('content')
<div class="container pb-4 mb-4">
    <form action="{{ route('user.project.store') }}" method="POST" enctype="multipart/form-data" clss=" mb-4 pb-4">
        @csrf
        <div class="form-group mb-3">
            <label for="name" class="form-label">Project Name</label>
            <input type="text" name="name" id="name" class="form-control @error('name') is-invalid @enderror"
                value="{{ old('name') }}" placeholder="Enter project name" required>
            @error('name')
                <div class="invalid-feedback">{{ $message }}</div>
            @enderror
        </div>

        <div class="form-group mb-3">
            <label for="link" class="form-label">Project Link <span>optional</span></label>
            <input type="text" name="link" id="link" class="form-control @error('link') is-invalid @enderror"
                value="{{ old('link') }}" placeholder="Enter project link">
            @error('link')
                <div class="invalid-feedback">{{ $message }}</div>
            @enderror
        </div>

        <div class="form-group mb-3">
            <label for="description" class="form-label">Project Description</label>
            <textarea name="description" id="description" class="form-control @error('description') is-invalid @enderror"
                rows="4" placeholder="Enter project description" required>{{ old('description') }}</textarea>
            @error('description')
                <div class="invalid-feedback">{{ $message }}</div>
            @enderror
        </div>

        <div class="form-group mb-3">
            <label for="banner_image" class="form-label">Banner Image</label>
            <input type="file" name="banner_image" id="banner_image"
                class="form-control @error('banner_image') is-invalid @enderror" required>
            @error('banner_image')
                <div class="invalid-feedback">{{ $message }}</div>
            @enderror
        </div>

        <div class="form-group mb-3">
            <label for="images" class="form-label">Project Images</label>
            <input type="file" name="images[]" id="images" class="form-control @error('images') is-invalid @enderror"
                multiple>
            <small class="text-muted">You can upload multiple images.</small>
            @error('images')
                <div class="invalid-feedback">{{ $message }}</div>
            @enderror
        </div>

        <button type="submit" class="btn btn-dark mb-5">Add Project</button>
    </form>
</div>
@endsection
