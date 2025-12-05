<div class="tab-pane fade" id="skills" role="tabpanel" aria-labelledby="skills-tab">
    <div id="skills-container">
        <!-- Skill Form Group -->
        <div class="skill-item form-group mb-3">
            <label for="skills_name">Skill Name</label>
            <input type="text" class="form-control" name="skills[name][]" >
            @error('skills.name')
                <div class="text-danger">{{ $message }}</div>
            @enderror
        </div>
        <div class="skill-item form-group mb-3">
            <label for="skills_rating">Skill Rating (1-5)</label><br>
            <input type="range" class="form-control-range" name="skills[rating][]" min="1" max="5"
              id="skillRating">
            <div class="skill-rating-value" id="ratingValue">3</div> <!-- Default value to display -->
            @error('skills.rating')
                <div class="text-danger">{{ $message }}</div>
            @enderror
        </div>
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

            newSkillForm.innerHTML = `
                <label for="skills_name">Skill Name</label>
                <input type="text" class="form-control" name="skills[name][]" >
                @error('skills.name')
                    <div class="text-danger">{{ $message }}</div>
                @enderror
            `;

            // Create the skill rating field
            const newRatingForm = document.createElement('div');
            newRatingForm.classList.add('skill-item', 'form-group', 'mb-3');
            newRatingForm.innerHTML = `
                <label for="skills_rating">Skill Rating (1-5)</label><br>
                <input type="range" class="form-control-range" name="skills[rating][]" min="1" max="5"
                    value="3" id="skillRating">
                <div class="skill-rating-value">3</div>
                @error('skills.rating')
                    <div class="text-danger">{{ $message }}</div>
                @enderror
            `;

            // Append new skill form group and rating form to the container
            skillsContainer.appendChild(newSkillForm);
            skillsContainer.appendChild(newRatingForm);

            // Add range slider functionality to dynamically update the rating value
            const newRange = newRatingForm.querySelector('input[type="range"]');
            const newRatingValue = newRatingForm.querySelector('.skill-rating-value');
            newRange.addEventListener('input', function() {
                newRatingValue.textContent = newRange.value;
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
    });
</script>
