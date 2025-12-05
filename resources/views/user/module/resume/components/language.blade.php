<div class="tab-pane fade" id="languages" role="tabpanel" aria-labelledby="languages-tab">
    <div id="languages-container">
        <!-- Single Language Form Group -->
        <div class="language-item">
            <div class="form-group mb-3">
                <label for="language">Language</label>
                <input type="text" class="form-control" name="languages[language][]"
                    >
                @error('languages.language')
                    <div class="text-danger">{{ $message }}</div>
                @enderror
            </div>
            <div class="form-group mb-3">
                <label for="language_level">Language Level</label>
                <select class="form-select" name="languages[rating][]">
                    <option value="beginner" >Beginner
                    </option>
                    <option value="intermediate">
                        Intermediate</option>
                    <option value="advanced" >Advanced
                    </option>
                </select>
                @error('languages.rating')
                    <div class="text-danger">{{ $message }}</div>
                @enderror
            </div>
        </div>
    </div>

    <!-- Button to Add More Languages -->
    <button type="button" id="add-language-btn" class="btn btn-outline-primary">Add More Languages</button>
</div>
<script>
    document.getElementById('add-language-btn').addEventListener('click', function() {
        var container = document.getElementById('languages-container');

        // Create a new language item
        var newLanguageItem = document.createElement('div');
        newLanguageItem.classList.add('language-item');

        newLanguageItem.innerHTML = `
            <hr>
            <h3>More Language</h3>
            <div class="form-group mb-3">
                <label for="language">Language</label>
                <input type="text" class="form-control" name="languages[language][]" >
                @error('languages.language')
                    <div class="text-danger">{{ $message }}</div>
                @enderror
            </div>
            <div class="form-group mb-3">
                <label for="language_level">Language Level</label>
                <select class="form-select" name="languages[rating][]">
                    <option value="beginner" >Beginner</option>
                    <option value="intermediate" >Intermediate</option>
                    <option value="advanced" >Advanced</option>
                </select>
                @error('languages.rating')
                    <div class="text-danger">{{ $message }}</div>
                @enderror
            </div>
        `;

        container.appendChild(newLanguageItem);
    });
</script>
