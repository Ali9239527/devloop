<div class="tab-pane fade" id="certificates" role="tabpanel" aria-labelledby="certificates-tab">
    <div id="certificates-container">
        <!-- Single Certificate Form Group -->
        <div class="certificate-item">
            <div class="form-group mb-3">
                <label for="name">Certificate Name</label>
                <input type="text" class="form-control" name="certificates[name][]"
                    >
                @error('certificates.name')
                    <div class="text-danger">{{ $message }}</div>
                @enderror
            </div>
            <div class="form-group mb-3">
                <label for="organization">Organization</label>
                <input type="text" class="form-control" name="certificates[organization][]"
                   >
                @error('certificates.organization')
                    <div class="text-danger">{{ $message }}</div>
                @enderror
            </div>
            <div class="form-group mb-3">
                <label for="description">Description</label>
                <textarea class="form-control" name="certificates[description][]"></textarea>
                @error('certificates.description')
                    <div class="text-danger">{{ $message }}</div>
                @enderror
            </div>
            <div class="form-group mb-3">
                <label for="complete_date">Completion Date</label>
                <input type="date" class="form-control" name="certificates[complete_date][]"
                    >
                @error('certificates.complete_date')
                    <div class="text-danger">{{ $message }}</div>
                @enderror
            </div>
        </div>
    </div>

    <!-- Button to Add More Certificates -->
    <button type="button" id="add-certificate-btn" class="btn btn-outline-primary">Add More Certificates</button>
</div>

<script>
    document.getElementById('add-certificate-btn').addEventListener('click', function() {
        var container = document.getElementById('certificates-container');

        // Create a new certificate item
        var newCertificateItem = document.createElement('div');
        newCertificateItem.classList.add('certificate-item');

        newCertificateItem.innerHTML = `
            <hr>
            <h3>More Certificate</h3>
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
        `;

        container.appendChild(newCertificateItem);
    });
</script>
