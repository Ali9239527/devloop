<div class="tab-pane fade" id="education" role="tabpanel" aria-labelledby="education-tab">
    <div id="education-container">
        <!-- Single Education Form Group -->
        <div class="education-item">
            <div class="form-group mb-3">
                <label for="name">Degree/Course/Education Name</label>
                <input type="text" class="form-control" name="education[name][]" >
                @error('education.name')
                    <div class="text-danger">{{ $message }}</div>
                @enderror
            </div>
            <div class="form-group mb-3">
                <label for="school">College/University Name</label>
                <input type="text" class="form-control" name="education[school][]"
                    >
                @error('education.school')
                    <div class="text-danger">{{ $message }}</div>
                @enderror
            </div>
            <div class="form-group mb-3">
                <label for="starting_date">Starting Date</label>
                <input type="date" class="form-control" name="education[starting_date][]"
                    >
                @error('education.starting_date')
                    <div class="text-danger">{{ $message }}</div>
                @enderror
            </div>
            <div class="form-group mb-3">
                <label for="ending_date">Ending Date</label>
                <input type="date" class="form-control" name="education[ending_date][]"
                    >
                @error('education.ending_date')
                    <div class="text-danger">{{ $message }}</div>
                @enderror
            </div>
            <div class="form-group mb-3">
                <label for="present">Present (check if ongoing)</label>
                <input type="checkbox" name="education[present][]" {{ old('education.present') ? 'checked' : '' }}>
                @error('education.present')
                    <div class="text-danger">{{ $message }}</div>
                @enderror
            </div>
        </div>
    </div>


    <!-- Add More Education Button -->
    <button type="button" class="btn btn-outline-primary" id="add-education-btn">Add More Education</button>
</div>
<script>
    document.addEventListener('DOMContentLoaded', function() {
        const addEducationButton = document.getElementById('add-education-btn');
        const educationContainer = document.getElementById('education-container');

        addEducationButton.addEventListener('click', function() {
            // Create a new education form group element
            const newEducationForm = document.createElement('div');
            newEducationForm.classList.add('education-item');

            newEducationForm.innerHTML = `
                <hr>
                 <h3>More Education</h3>
                <div class="form-group mb-3">
                    <label for="name">Degree/Course/Education Name</label>
                    <input type="text" class="form-control" name="education[name][]" >
                    @error('education.name')
                        <div class="text-danger">{{ $message }}</div>
                    @enderror
                </div>
                <div class="form-group mb-3">
                    <label for="school">College/University Name</label>
                    <input type="text" class="form-control" name="education[school][]" >
                    @error('education.school')
                        <div class="text-danger">{{ $message }}</div>
                    @enderror
                </div>
                <div class="form-group mb-3">
                    <label for="starting_date">Starting Date</label>
                    <input type="date" class="form-control" name="education[starting_date][]" >
                    @error('education.starting_date')
                        <div class="text-danger">{{ $message }}</div>
                    @enderror
                </div>
                <div class="form-group mb-3">
                    <label for="ending_date">Ending Date</label>
                    <input type="date" class="form-control" name="education[ending_date][]" >
                    @error('education.ending_date')
                        <div class="text-danger">{{ $message }}</div>
                    @enderror
                </div>
                <div class="form-group mb-3">
                    <label for="present">Present (check if ongoing)</label>
                    <input type="checkbox" name="education[present][]" {{ old('education.present') ? 'checked' : '' }}>
                    @error('education.present')
                        <div class="text-danger">{{ $message }}</div>
                    @enderror
                </div>
            `;

            // Append new education form group to the container
            educationContainer.appendChild(newEducationForm);
        });
    });
</script>
