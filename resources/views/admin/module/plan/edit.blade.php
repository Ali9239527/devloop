@extends('main.layout.main')

@section('content')
    <div class="container">
        <h2>Edit Plan</h2>

        <form method="POST" action="{{ route('admin.plan.update', $plan->id) }}" enctype="multipart/form-data">
            @csrf
            @method('PUT')

            <div class="form-group">
                <label for="name">Plan Name</label>
                <input type="text" class="form-control" id="name" name="name" value="{{ old('name', $plan->name) }}"
                    required>
            </div>

            <div class="form-group">
                <label for="price">Price</label>
                <input type="number" class="form-control" id="price" name="price"
                    value="{{ old('price', $plan->price) }}" required>
            </div>

            <div class="form-group">
                <label for="features">Features</label>
                <div id="features-container">
                    @foreach ($plan->features as $feature)
                        <div class="feature-group mb-2">
                            <input type="text" class="form-control mb-2" name="features[]" value="{{ $feature->name }}"
                                required>
                            <button type="button" class="btn btn-danger remove-feature">Remove</button>
                        </div>
                    @endforeach
                </div>
                <button type="button" id="add-feature" class="btn btn-secondary mt-2">Add More Features</button>
            </div>

            <button type="submit" class="btn btn-primary mt-3">Update Plan</button>
        </form>
    </div>
    <script>
        document.getElementById('add-feature').addEventListener('click', function() {
            var featureContainer = document.createElement('div');
            featureContainer.classList.add('feature-group', 'mb-2');
            featureContainer.innerHTML = `
                <input type="text" class="form-control mb-2" name="features[]" required>
                <button type="button" class="btn btn-danger remove-feature">Remove</button>
            `;
            document.getElementById('features-container').appendChild(featureContainer);
        });

        document.addEventListener('click', function(event) {
            if (event.target && event.target.classList.contains('remove-feature')) {
                event.target.parentElement.remove();
            }
        });
    </script>
@endsection
