@extends('main.layout.main')

@section('content')
<div class="container pb-4 mb-4">
    <form action="{{ route('user.project.update', $project->id) }}" method="POST" enctype="multipart/form-data" class=" mb-4 pb-4">
        @csrf
        @method('PUT')
        <div class="form-group mb-3">
            <label for="name" class="form-label">Project Name</label>
            <input type="text" name="name" id="name" class="form-control" value="{{ $project->name }}" required>
        </div>
        <div class="form-group mb-3">
            <label for="link" class="form-label">Project Link <span>optional</span></label>
            <input type="text" name="link" id="link" class="form-control" placeholder="Enter project name"
                value="{{ $project->link }}" required>
        </div>
        <div class="form-group mb-3">
            <label for="description" class="form-label">Project Description</label>
            <textarea name="description" id="description" class="form-control" rows="4" required>{{ $project->description }}</textarea>
        </div>
        <div class="form-group mb-3">
            <label for="banner_image" class="form-label">Banner Image</label>
            <input type="file" name="banner_image" id="banner_image" class="form-control">
            <small class="text-muted">Leave blank if you don't want to change the image.</small>
            @if ($project->banner_image)
                <div class="mt-2">
                    <img src="{{ asset($project->banner_image) }}" alt="{{ $project->name }}" class="img-thumbnail"
                        style="max-height: 150px;">
                </div>
            @endif
        </div>


        <button type="submit" class="btn btn-dark mb-4">Update Project</button>
    </form>
</div>
@endsection
