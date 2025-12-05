<div class="tab-pane fade" id="certificates" role="tabpanel" aria-labelledby="certificates-tab">
    <div id="certificates-container">
        @foreach ($data->certificates as $index => $certificate)
            <div class="certificate-item" data-index="{{ $index }}">
                <div class="form-group mb-3">
                    <label for="name">Certificate Name</label>
                    <input type="text" class="form-control" name="certificates[name][]"
                        value="{{ $certificate->name }}">
                    @error('certificates.name')
                        <div class="text-danger">{{ $message }}</div>
                    @enderror
                </div>
                <div class="form-group mb-3">
                    <label for="organization">Organization</label>
                    <input type="text" class="form-control" name="certificates[organization][]"
                        value="{{ $certificate->organization }}">
                    @error('certificates.organization')
                        <div class="text-danger">{{ $message }}</div>
                    @enderror
                </div>
                <div class="form-group mb-3">
                    <label for="description">Description</label>
                    <textarea class="form-control" name="certificates[description][]">{{ $certificate->description }}</textarea>
                    @error('certificates.description')
                        <div class="text-danger">{{ $message }}</div>
                    @enderror
                </div>
                <div class="form-group mb-3">
                    <label for="complete_date">Completion Date</label>
                    <input type="date" class="form-control" name="certificates[complete_date][]"
                        value="{{ $certificate->complete_date }}">
                    @error('certificates.complete_date')
                        <div class="text-danger">{{ $message }}</div>
                    @enderror
                </div>
                <button type="button" class="btn btn-danger remove-certificate-btn mb-2">Remove</button>
            </div>
        @endforeach
    </div>

    <!-- Button to Add More Certificates -->
    <button type="button" id="add-certificate-btn" class="btn btn-outline-primary">Add Certificates</button>
</div>

<script>
    document.getElementById('add-certificate-btn').addEventListener('click', function() {
        var container = document.getElementById('certificates-container');

        // Create a new certificate item
        var newCertificateItem = document.createElement('div');
        newCertificateItem.classList.add('certificate-item');

        newCertificateItem.innerHTML = `
            <hr>
            <div class="form-group mb-3">
                <label for="name">Certificate Name</label>
                <input type="text" class="form-control" name="certificates[name][]">
            </div>
            <div class="form-group mb-3">
                <label for="organization">Organization</label>
                <input type="text" class="form-control" name="certificates[organization][]">
            </div>
            <div class="form-group mb-3">
                <label for="description">Description</label>
                <textarea class="form-control" name="certificates[description][]"></textarea>
            </div>
            <div class="form-group mb-3">
                <label for="complete_date">Completion Date</label>
                <input type="date" class="form-control" name="certificates[complete_date][]">
            </div>
            <button type="button" class="btn btn-danger remove-certificate-btn mb-2">Remove</button>
        `;

        container.appendChild(newCertificateItem);
    });

    // Remove certificate item functionality
    document.getElementById('certificates-container').addEventListener('click', function(event) {
        if (event.target.classList.contains('remove-certificate-btn')) {
            var certificateItem = event.target.closest('.certificate-item');
            certificateItem.remove();
        }
    });
</script>
