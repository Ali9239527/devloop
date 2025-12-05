<div class="tab-pane fade" id="experience" role="tabpanel" aria-labelledby="experience-tab">
    <div id="experience-container">
        <!-- Loop through existing experiences if any -->
        @foreach ($data->experiences as $experience)
            <div class="experience-item">
                <div class="form-group mb-3">
                    <label for="company">Company</label>
                    <input type="text" class="form-control" name="experience[company][]"
                        value="{{ old('experience.company', $experience->company) }}">
                    @error('experience.company')
                        <div class="text-danger">{{ $message }}</div>
                    @enderror
                </div>
                <div class="form-group mb-3">
                    <label for="role">Role</label>
                    <input type="text" class="form-control" name="experience[role][]"
                        value="{{ old('experience.role', $experience->role) }}">
                    @error('experience.role')
                        <div class="text-danger">{{ $message }}</div>
                    @enderror
                </div>
                <div class="form-group mb-3">
                    <label for="starting_date">Starting Date</label>
                    <input type="date" class="form-control" name="experience[starting_date][]"
                        value="{{ old('experience.starting_date', $experience->starting_date) }}">
                    @error('experience.starting_date')
                        <div class="text-danger">{{ $message }}</div>
                    @enderror
                </div>
                <div class="form-group mb-3">
                    <label for="ending_date">Ending Date</label>
                    <input type="date" class="form-control" name="experience[ending_date][]"
                        value="{{ old('experience.ending_date', $experience->ending_date) }}">
                    @error('experience.ending_date')
                        <div class="text-danger">{{ $message }}</div>
                    @enderror
                </div>
                <div class="form-group mb-3">
                    <label for="job_description">Job Description</label>
                    <textarea class="form-control" name="experience[job_description][]">{{ old('experience.job_description', $experience->job_description) }}</textarea>
                    @error('experience.job_description')
                        <div class="text-danger">{{ $message }}</div>
                    @enderror
                </div>
                <div class="form-group mb-3">
                    <label for="present">Present (check if ongoing)</label>
                    <input type="checkbox" name="experience[present][]"
                        {{ old('experience.present', $experience->present) ? 'checked' : '' }}>
                    @error('experience.present')
                        <div class="text-danger">{{ $message }}</div>
                    @enderror
                </div>
                <!-- Add Remove Button -->
                <button type="button" class="btn btn-danger remove-experience-btn mb-2">Remove</button>
            </div>
        @endforeach
    </div>

    <!-- Add More Experience Button -->
    <button type="button" class="btn btn-outline-primary" id="add-experience-btn">Add Experience</button>
</div>

<script>
    document.addEventListener('DOMContentLoaded', function() {
        const addExperienceButton = document.getElementById('add-experience-btn');
        const experienceContainer = document.getElementById('experience-container');

        // Add new experience form dynamically
        addExperienceButton.addEventListener('click', function() {
            const newExperienceForm = document.createElement('div');
            newExperienceForm.classList.add('experience-item');

            newExperienceForm.innerHTML = `
                <hr>
                <div class="form-group mb-3">
                    <label for="company">Company</label>
                    <input type="text" class="form-control" name="experience[company][]" value="{{ old('experience.company') }}">
                    @error('experience.company')
                        <div class="text-danger">{{ $message }}</div>
                    @enderror
                </div>
                <div class="form-group mb-3">
                    <label for="role">Role</label>
                    <input type="text" class="form-control" name="experience[role][]" value="{{ old('experience.role') }}">
                    @error('experience.role')
                        <div class="text-danger">{{ $message }}</div>
                    @enderror
                </div>
                <div class="form-group mb-3">
                    <label for="starting_date">Starting Date</label>
                    <input type="date" class="form-control" name="experience[starting_date][]" value="{{ old('experience.starting_date') }}">
                    @error('experience.starting_date')
                        <div class="text-danger">{{ $message }}</div>
                    @enderror
                </div>
                <div class="form-group mb-3">
                    <label for="ending_date">Ending Date</label>
                    <input type="date" class="form-control" name="experience[ending_date][]" value="{{ old('experience.ending_date') }}">
                    @error('experience.ending_date')
                        <div class="text-danger">{{ $message }}</div>
                    @enderror
                </div>
                <div class="form-group mb-3">
                    <label for="job_description">Job Description</label>
                    <textarea class="form-control" name="experience[job_description][]">{{ old('experience.job_description') }}</textarea>
                    @error('experience.job_description')
                        <div class="text-danger">{{ $message }}</div>
                    @enderror
                </div>
                <div class="form-group mb-3">
                    <label for="present">Present (check if ongoing)</label>
                    <input type="checkbox" name="experience[present][]" {{ old('experience.present') ? 'checked' : '' }}>
                    @error('experience.present')
                        <div class="text-danger">{{ $message }}</div>
                    @enderror
                </div>
                <!-- Add Remove Button -->
                <button type="button" class="btn btn-danger remove-experience-btn mb-2">Remove Experience</button>
            `;

            // Append new experience form to the container
            experienceContainer.appendChild(newExperienceForm);

            // Add event listener to the remove button
            const removeButtons = experienceContainer.getElementsByClassName('remove-experience-btn');
            Array.from(removeButtons).forEach(function(button) {
                button.addEventListener('click', function(e) {
                    e.target.closest('.experience-item').remove();
                });
            });
        });

        // Add event listener to the remove buttons for the initially loaded experiences
        const removeButtons = experienceContainer.getElementsByClassName('remove-experience-btn');
        Array.from(removeButtons).forEach(function(button) {
            button.addEventListener('click', function(e) {
                e.target.closest('.experience-item').remove();
            });
        });
    });
</script>
