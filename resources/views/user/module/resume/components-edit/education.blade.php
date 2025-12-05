<div class="tab-pane fade" id="education" role="tabpanel" aria-labelledby="education-tab">
    <div id="education-container">
        <!-- Loop through existing educations if they are available -->
        @if (isset($data->educations) && count($data->educations) > 0)
            @foreach ($data->educations as $index => $education)
                <div class="education-item form-group mb-3" id="education-item-{{ $index }}">
                    <div class="form-group mb-3">
                        <label for="education_name_{{ $index }}">Degree/Course/Education Name</label>
                        <input type="text" class="form-control" name="education[name][]"
                            value="{{ old('education.name.' . $index, $education->name) }}">
                        @error('education.name.' . $index)
                            <div class="text-danger">{{ $message }}</div>
                        @enderror
                    </div>
                    <div class="form-group mb-3">
                        <label for="education_school_{{ $index }}">College/University Name</label>
                        <input type="text" class="form-control" name="education[school][]"
                            value="{{ old('education.school.' . $index, $education->school) }}">
                        @error('education.school.' . $index)
                            <div class="text-danger">{{ $message }}</div>
                        @enderror
                    </div>
                    <div class="form-group mb-3">
                        <label for="education_starting_date_{{ $index }}">Starting Date</label>
                        <input type="date" class="form-control" name="education[starting_date][]"
                            value="{{ old('education.starting_date.' . $index, $education->starting_date) }}">
                        @error('education.starting_date.' . $index)
                            <div class="text-danger">{{ $message }}</div>
                        @enderror
                    </div>
                    <div class="form-group mb-3">
                        <label for="education_ending_date_{{ $index }}">Ending Date</label>
                        <input type="date" class="form-control" name="education[ending_date][]"
                            value="{{ old('education.ending_date.' . $index, $education->ending_date) }}">
                        @error('education.ending_date.' . $index)
                            <div class="text-danger">{{ $message }}</div>
                        @enderror
                    </div>
                    <div class="form-group mb-3">
                        <label for="education_present_{{ $index }}">Present (check if ongoing)</label>
                        <input type="checkbox" name="education[present][]"
                            {{ old('education.present.' . $index, $education->present) ? 'checked' : '' }}>
                        @error('education.present.' . $index)
                            <div class="text-danger">{{ $message }}</div>
                        @enderror
                    </div>

                    <!-- Remove Button for each education -->
                    <button type="button" class="btn btn-danger btn-sm mt-2 remove-education-btn"
                        data-index="{{ $index }}">Remove</button>
                </div>
            @endforeach
        @else
            <!-- If no existing education, show an empty form -->
            <div class="education-item">
                <div class="form-group mb-3">
                    <label for="name">Degree/Course/Education Name</label>
                    <input type="text" class="form-control" name="education[name][]"
                        value="{{ old('education.name') }}">
                    @error('education.name')
                        <div class="text-danger">{{ $message }}</div>
                    @enderror
                </div>
                <div class="form-group mb-3">
                    <label for="school">College/University Name</label>
                    <input type="text" class="form-control" name="education[school][]"
                        value="{{ old('education.school') }}">
                    @error('education.school')
                        <div class="text-danger">{{ $message }}</div>
                    @enderror
                </div>
                <div class="form-group mb-3">
                    <label for="starting_date">Starting Date</label>
                    <input type="date" class="form-control" name="education[starting_date][]"
                        value="{{ old('education.starting_date') }}">
                    @error('education.starting_date')
                        <div class="text-danger">{{ $message }}</div>
                    @enderror
                </div>
                <div class="form-group mb-3">
                    <label for="ending_date">Ending Date</label>
                    <input type="date" class="form-control" name="education[ending_date][]"
                        value="{{ old('education.ending_date') }}">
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
        @endif
    </div>

    <!-- Add More Education Button -->
    <button type="button" class="btn btn-outline-primary" id="add-education-btn">Add Education</button>
</div>

<script>
    document.addEventListener('DOMContentLoaded', function() {
        const addEducationButton = document.getElementById('add-education-btn');
        const educationContainer = document.getElementById('education-container');

        // Event listener to add more education form groups
        addEducationButton.addEventListener('click', function() {
            // Create a new education form group element
            const newEducationForm = document.createElement('div');
            newEducationForm.classList.add('education-item');

            // Get the index for new education item
            const index = educationContainer.children.length;

            newEducationForm.innerHTML = `
                <hr>

                <div class="form-group mb-3">
                    <label for="education_name_${index}">Degree/Course/Education Name</label>
                    <input type="text" class="form-control" name="education[name][]" value="{{ old('education.name') }}">
                </div>
                <div class="form-group mb-3">
                    <label for="education_school_${index}">College/University Name</label>
                    <input type="text" class="form-control" name="education[school][]" value="{{ old('education.school') }}">
                </div>
                <div class="form-group mb-3">
                    <label for="education_starting_date_${index}">Starting Date</label>
                    <input type="date" class="form-control" name="education[starting_date][]" value="{{ old('education.starting_date') }}">
                </div>
                <div class="form-group mb-3">
                    <label for="education_ending_date_${index}">Ending Date</label>
                    <input type="date" class="form-control" name="education[ending_date][]" value="{{ old('education.ending_date') }}">
                </div>
                <div class="form-group mb-3">
                    <label for="education_present_${index}">Present (check if ongoing)</label>
                    <input type="checkbox" name="education[present][]" {{ old('education.present') ? 'checked' : '' }}>
                </div>
                <button type="button" class="btn btn-danger btn-sm mt-2 remove-education-btn mb-2" data-index="${index}">Remove</button>
            `;

            // Append the new education form to the container
            educationContainer.appendChild(newEducationForm);
        });

        // Event listener for removing an education form
        educationContainer.addEventListener('click', function(event) {
            if (event.target.classList.contains('remove-education-btn')) {
                const educationItem = event.target.closest('.education-item');
                educationItem.remove();
            }
        });
    });
</script>
