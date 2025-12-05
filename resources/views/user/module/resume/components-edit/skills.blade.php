<div class="tab-pane fade" id="skills" role="tabpanel" aria-labelledby="skills-tab">
    <div id="skills-container">
        @if (isset($data->skills) && count($data->skills) > 0)
            <!-- Loop through existing skills and display them -->
            @foreach ($data->skills as $index => $skill)
                <div class="skill-item form-group mb-3" id="skill-item-{{ $index }}">
                    <label for="skills_name_{{ $index }}">Skill Name</label>
                    <input type="text" class="form-control" name="skills[name][]"
                        value="{{ old('skills.name.' . $index, $skill->name) }}">
                    @error('skills.name.' . $index)
                        <div class="text-danger">{{ $message }}</div>
                    @enderror
                    <label for="skills_rating_{{ $index }}">Skill Rating (1-5)</label><br>
                    <input type="range" class="form-control-range" name="skills[rating][]" min="1"
                        max="5" value="{{ old('skills.rating.' . $index, $skill->rating) }}"
                        id="skillRating_{{ $index }}">
                    <div class="skill-rating-value" id="ratingValue_{{ $index }}">
                        {{ old('skills.rating.' . $index, $skill->rating) }}</div>
                    @error('skills.rating.' . $index)
                        <div class="text-danger">{{ $message }}</div>
                    @enderror

                    <!-- Remove Skill Button -->
                    <button type="button" class="btn btn-danger btn-sm mt-2 remove-skill-btn"
                        data-index="{{ $index }}">Remove Skill</button>
                </div>
            @endforeach
        @else
            <!-- Default skill form group -->
            <div class="skill-item form-group mb-3" id="skill-item-0">
                <label for="skills_name">Skill Name</label>
                <input type="text" class="form-control" name="skills[name][]" value="{{ old('skills.name') }}">
                @error('skills.name')
                    <div class="text-danger">{{ $message }}</div>
                @enderror
                <label for="skills_rating">Skill Rating (1-5)</label><br>
                <input type="range" class="form-control-range" name="skills[rating][]" min="1" max="5"
                    value="{{ old('skills.rating', 3) }}" id="skillRating">
                <div class="skill-rating-value" id="ratingValue">3</div>
                @error('skills.rating')
                    <div class="text-danger">{{ $message }}</div>
                @enderror

                <!-- Remove Skill Button -->
                <button type="button" class="btn btn-danger btn-sm mt-2 remove-skill-btn" data-index="0">Remove
                    Skill</button>
            </div>
        @endif
    </div>

    <!-- Button to add more skills -->
    <button type="button" class="btn btn-outline-primary" id="add-skill-btn">Add More Skills</button>
</div>

<script>
    document.addEventListener('DOMContentLoaded', function() {
        const addSkillButton = document.getElementById('add-skill-btn');
        const skillsContainer = document.getElementById('skills-container');

        addSkillButton.addEventListener('click', function() {
            // Create a new skill form group element
            const newSkillForm = document.createElement('div');
            newSkillForm.classList.add('skill-item', 'form-group', 'mb-3');
            const index = skillsContainer.children.length; // Get index for new skill

            newSkillForm.innerHTML = `
                <label for="skills_name_${index}">Skill Name</label>
                <input type="text" class="form-control" name="skills[name][]" value="{{ old('skills.name') }}">
                @error('skills.name')
                    <div class="text-danger">{{ $message }}</div>
                @enderror
                <label for="skills_rating_${index}">Skill Rating (1-5)</label><br>
                <input type="range" class="form-control-range" name="skills[rating][]" min="1" max="5" value="3" id="skillRating_${index}">
                <div class="skill-rating-value" id="ratingValue_${index}">3</div>
                @error('skills.rating')
                    <div class="text-danger">{{ $message }}</div>
                @enderror

                <!-- Remove Skill Button -->
                <button type="button" class="btn btn-danger btn-sm mt-2 remove-skill-btn" data-index="${index}">Remove Skill</button>
            `;

            // Append new skill form group to the container
            skillsContainer.appendChild(newSkillForm);

            // Add range slider functionality to dynamically update the rating value
            const newRange = newSkillForm.querySelector('input[type="range"]');
            const newRatingValue = newSkillForm.querySelector('.skill-rating-value');
            newRange.addEventListener('input', function() {
                newRatingValue.textContent = newRange.value;
            });

            // Add event listener to remove the skill form
            newSkillForm.querySelector('.remove-skill-btn').addEventListener('click', function() {
                newSkillForm.remove();
            });
        });

        // Initialize range slider value display
        const rangeInputs = document.querySelectorAll('.form-control-range');
        rangeInputs.forEach(function(rangeInput) {
            const valueDisplay = rangeInput.nextElementSibling;
            valueDisplay.textContent = rangeInput.value;

            rangeInput.addEventListener('input', function() {
                valueDisplay.textContent = rangeInput.value;
            });
        });

        // Remove skill functionality for existing skills
        const removeButtons = document.querySelectorAll('.remove-skill-btn');
        removeButtons.forEach(function(button) {
            button.addEventListener('click', function() {
                const skillItem = button.closest('.skill-item');
                skillItem.remove();
            });
        });
    });
</script>
