<div class="tab-pane fade" id="experience" role="tabpanel" aria-labelledby="experience-tab">
    <div id="experience-container">
        <!-- Single Experience Form Group -->
        <div class="experience-item">
            <div class="form-group mb-3">
                <label for="company">Company</label>
                <input type="text" class="form-control" name="experience[company][]"
                    >
                @error('experience.company')
                    <div class="text-danger">{{ $message }}</div>
                @enderror
            </div>
            <div class="form-group mb-3">
                <label for="role">Role</label>
                <input type="text" class="form-control" name="experience[role][]"
                    >
                @error('experience.role')
                    <div class="text-danger">{{ $message }}</div>
                @enderror
            </div>
            <div class="form-group mb-3">
                <label for="starting_date">Starting Date</label>
                <input type="date" class="form-control" name="experience[starting_date][]"
                    >
                @error('experience.starting_date')
                    <div class="text-danger">{{ $message }}</div>
                @enderror
            </div>
            <div class="form-group mb-3">
                <label for="ending_date">Ending Date</label>
                <input type="date" class="form-control" name="experience[ending_date][]"
                    >
                @error('experience.ending_date')
                    <div class="text-danger">{{ $message }}</div>
                @enderror
            </div>
            <div class="form-group mb-3">
                <label for="job_description">Job Description</label>
                <textarea class="form-control" name="experience[job_description][]"></textarea>
                @error('experience.job_description')
                    <div class="text-danger">{{ $message }}</div>
                @enderror
            </div>
            <div class="form-group mb-3">
                <label for="present">Present (check if ongoing)</label>
                <input type="checkbox" name="experience[present][]" >
                @error('experience.present')
                    <div class="text-danger">{{ $message }}</div>
                @enderror
            </div>
        </div>
    </div>

    <!-- Add More Experience Button -->
    <button type="button" class="btn btn-outline-primary" id="add-experience-btn">Add More Experience</button>
</div>
<script>
    document.addEventListener('DOMContentLoaded', function() {
        const addExperienceButton = document.getElementById('add-experience-btn');
        const experienceContainer = document.getElementById('experience-container');

        addExperienceButton.addEventListener('click', function() {
            // Create a new experience form group element
            const newExperienceForm = document.createElement('div');
            newExperienceForm.classList.add('experience-item');

            newExperienceForm.innerHTML = `
                <hr>
                 <h3>More Experience</h3>
                <div class="form-group mb-3">
                    <label for="company">Company</label>
                    <input type="text" class="form-control" name="experience[company][]" >
                    @error('experience.company')
                        <div class="text-danger">{{ $message }}</div>
                    @enderror
                </div>
                <div class="form-group mb-3">
                    <label for="role">Role</label>
                    <input type="text" class="form-control" name="experience[role][]" >
                    @error('experience.role')
                        <div class="text-danger">{{ $message }}</div>
                    @enderror
                </div>
                <div class="form-group mb-3">
                    <label for="starting_date">Starting Date</label>
                    <input type="date" class="form-control" name="experience[starting_date][]" >
                    @error('experience.starting_date')
                        <div class="text-danger">{{ $message }}</div>
                    @enderror
                </div>
                <div class="form-group mb-3">
                    <label for="ending_date">Ending Date</label>
                    <input type="date" class="form-control" name="experience[ending_date][]" >
                    @error('experience.ending_date')
                        <div class="text-danger">{{ $message }}</div>
                    @enderror
                </div>
                <div class="form-group mb-3">
                    <label for="job_description">Job Description</label>
                    <textarea class="form-control" name="experience[job_description][]"></textarea>
                    @error('experience.job_description')
                        <div class="text-danger">{{ $message }}</div>
                    @enderror
                </div>
                <div class="form-group mb-3">
                    <label for="present">Present (check if ongoing)</label>
                    <input type="checkbox" name="experience[present][]" >
                    @error('experience.present')
                        <div class="text-danger">{{ $message }}</div>
                    @enderror
                </div>
            `;

            // Append new experience form group to the container
            experienceContainer.appendChild(newExperienceForm);
        });
    });
</script>
