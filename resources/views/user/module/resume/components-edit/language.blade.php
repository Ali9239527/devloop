<div class="tab-pane fade" id="languages" role="tabpanel" aria-labelledby="languages-tab">
    <div id="languages-container">
        @foreach ($data->languages as $index => $language)
            <div class="language-item" data-index="{{ $index }}">
                <div class="form-group mb-3">
                    <label for="language">Language</label>
                    <input type="text" class="form-control" name="languages[language][]"
                        value="{{ $language->name }}">
                    @error('languages.language')
                        <div class="text-danger">{{ $message }}</div>
                    @enderror
                </div>
                <div class="form-group mb-3">
                    <label for="language_level">Language Level</label>
                    <select class="form-select" name="languages[rating][]">
                        <option value="beginner" {{ $language->rating == 'beginner' ? 'selected' : '' }}>Beginner
                        </option>
                        <option value="intermediate" {{ $language->rating == 'intermediate' ? 'selected' : '' }}>
                            Intermediate</option>
                        <option value="advanced" {{ $language->rating == 'advanced' ? 'selected' : '' }}>Advanced
                        </option>
                    </select>
                    @error('languages.rating')
                        <div class="text-danger">{{ $message }}</div>
                    @enderror
                </div>
                <button type="button" class="btn btn-danger remove-language-btn mb-2">Remove</button>
            </div>
        @endforeach
    </div>

    <!-- Button to Add More Languages -->
    <button type="button" id="add-language-btn" class="btn btn-outline-primary">Add Languages</button>
</div>

<script>
    document.getElementById('add-language-btn').addEventListener('click', function() {
        var container = document.getElementById('languages-container');

        // Create a new language item
        var newLanguageItem = document.createElement('div');
        newLanguageItem.classList.add('language-item');

        // Create a new language form with HTML content
        newLanguageItem.innerHTML = `
            <hr>
            <div class="form-group mb-3">
                <label for="language">Language</label>
                <input type="text" class="form-control" name="languages[language][]" value="{{ old('languages.language') }}">
                @error('languages.language')
                    <div class="text-danger">{{ $message }}</div>
                @enderror
            </div>
            <div class="form-group mb-3">
                <label for="language_level">Language Level</label>
                <select class="form-select" name="languages[rating][]">
                    <option value="beginner" {{ old('languages.rating') == 'beginner' ? 'selected' : '' }}>Beginner</option>
                    <option value="intermediate" {{ old('languages.rating') == 'intermediate' ? 'selected' : '' }}>Intermediate</option>
                    <option value="advanced" {{ old('languages.rating') == 'advanced' ? 'selected' : '' }}>Advanced</option>
                </select>
                @error('languages.rating')
                    <div class="text-danger">{{ $message }}</div>
                @enderror
            </div>
            <button type="button" class="btn btn-danger remove-language-btn mb-2">Remove</button>
        `;

        // Append the new language item to the container
        container.appendChild(newLanguageItem);
    });

    // Remove language item functionality
    document.getElementById('languages-container').addEventListener('click', function(event) {
        if (event.target.classList.contains('remove-language-btn')) {
            var languageItem = event.target.closest('.language-item');
            languageItem.remove();
        }
    });
</script>
