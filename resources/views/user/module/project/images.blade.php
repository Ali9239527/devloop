@extends('main.layout.main')

@section('content')
    <!-- Modern Header Section -->
    <div class="gallery-header mb-5">
        <div class="d-flex justify-content-between align-items-center">
            <h1 class="display-6 fw-bold text-gradient">Project Gallery</h1>
            <button type="button" class="btn-add-image" id="openAddPanel">
                <i class="bi bi-plus-circle me-2"></i>Add Image
            </button>
        </div>
        <p class="text-muted mt-2">Manage your project images in a beautiful gallery view</p>
    </div>

    <!-- Images Grid with Modern Layout -->
    <div class="row g-4" id="imageGallery">
        @forelse ($data as $image)
            <div class="col-xl-3 col-lg-4 col-md-6">
                <div class="gallery-card">
                    <div class="image-container">
                        <img src="{{ $image->image }}" class="gallery-image" alt="Project Image">
                        <div class="image-overlay">
                            <button class="btn-delete" onclick="event.preventDefault(); document.getElementById('delete-form-{{ $image->id }}').submit();">
                                <i class="bi bi-trash3"></i>
                            </button>
                        </div>
                    </div>
                    <form id="delete-form-{{ $image->id }}" action="{{ route('user.project.image.delete', $image->id) }}" method="POST" style="display: none;">
                        @csrf
                        @method('DELETE')
                    </form>
                </div>
            </div>
        @empty
            <div class="col-12 text-center py-5">
                <div class="empty-state">
                    <i class="bi bi-images display-1 text-light"></i>
                    <h3 class="mt-3">No images yet</h3>
                    <p class="text-muted">Add your first project image to get started</p>
                    <button class="btn-add-image mt-3" id="openAddPanelEmpty">
                        <i class="bi bi-plus-circle me-2"></i>Add Your First Image
                    </button>
                </div>
            </div>
        @endforelse
    </div>

    <!-- Slide-up Panel for Adding Images -->
    <div class="add-image-panel" id="addImagePanel">
        <div class="panel-header">
            <h3>Add New Image</h3>
            <button class="btn-close-panel" id="closeAddPanel">
                <i class="bi bi-x-lg"></i>
            </button>
        </div>
        <div class="panel-content">
            <form action="{{ route('user.project.image.add', $id) }}" method="POST" enctype="multipart/form-data" id="imageUploadForm">
                @csrf
                <div class="upload-area" id="uploadArea">
                    <i class="bi bi-cloud-upload"></i>
                    <p>Drag & drop your image here or click to browse</p>
                    <input type="file" id="image" name="image" accept="image/*" required>
                    <div class="file-info" id="fileInfo"></div>
                </div>
                <div class="preview-container mt-4" id="previewContainer">
                    <p>Image Preview</p>
                    <div class="image-preview" id="imagePreview"></div>
                </div>
                <div class="panel-actions mt-4">
                    <button type="button" class="btn-cancel" id="cancelUpload">Cancel</button>
                    <button type="submit" class="btn-upload" id="submitUpload" disabled>Upload Image</button>
                </div>
            </form>
        </div>
    </div>
    <div class="panel-overlay" id="panelOverlay"></div>

    <!-- Modern CSS Styling -->
    <style>
        :root {
            --primary: #4361ee;
            --primary-dark: #3a56d4;
            --secondary: #7209b7;
            --danger: #f72585;
            --light: #f8f9fa;
            --dark: #212529;
            --gray: #6c757d;
            --border-radius: 12px;
            --shadow: 0 10px 30px rgba(0, 0, 0, 0.08);
            --transition: all 0.3s ease;
        }

       

        .gallery-header {
            padding: 2rem 0;
            border-bottom: 1px solid rgba(0, 0, 0, 0.05);
        }

        .btn-add-image {
            background: linear-gradient(135deg, var(--primary), var(--secondary));
            color: white;
            border: none;
            padding: 12px 24px;
            border-radius: var(--border-radius);
            font-weight: 600;
            transition: var(--transition);
            box-shadow: var(--shadow);
            display: flex;
            align-items: center;
        }

        .btn-add-image:hover {
            transform: translateY(-2px);
            box-shadow: 0 15px 30px rgba(67, 97, 238, 0.3);
        }

        .gallery-card {
            background: white;
            border-radius: var(--border-radius);
            overflow: hidden;
            box-shadow: var(--shadow);
            transition: var(--transition);
            margin-bottom: 1.5rem;
        }

        .gallery-card:hover {
            transform: translateY(-5px);
            box-shadow: 0 15px 35px rgba(0, 0, 0, 0.1);
        }

        .image-container {
            position: relative;
            overflow: hidden;
            aspect-ratio: 1 / 1;
        }

        .gallery-image {
            width: 100%;
            height: 100%;
            object-fit: cover;
            transition: var(--transition);
        }

        .image-overlay {
            position: absolute;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            background: rgba(0, 0, 0, 0.7);
            display: flex;
            align-items: center;
            justify-content: center;
            opacity: 0;
            transition: var(--transition);
        }

        .gallery-card:hover .image-overlay {
            opacity: 1;
        }

        .btn-delete {
            background: var(--danger);
            color: white;
            border: none;
            width: 50px;
            height: 50px;
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 1.2rem;
            transition: var(--transition);
            cursor: pointer;
        }

        .btn-delete:hover {
            background: #e01a6f;
            transform: scale(1.1);
        }

        .empty-state {
            padding: 4rem 2rem;
            background: linear-gradient(135deg, #f5f7ff, #f0f2ff);
            border-radius: var(--border-radius);
        }

        .empty-state i {
            color: #d0d5ff !important;
        }

        /* Add Image Panel Styles */
        .add-image-panel {
            position: fixed;
            bottom: -100%;
            left: 0;
            width: 100%;
            background: white;
            border-radius: 20px 20px 0 0;
            box-shadow: 0 -5px 30px rgba(0, 0, 0, 0.15);
            z-index: 1050;
            transition: bottom 0.4s ease;
            max-height: 90vh;
            overflow-y: auto;
        }

        .add-image-panel.active {
            bottom: 0;
        }

        .panel-header {
            display: flex;
            justify-content: space-between;
            align-items: center;
            padding: 1.5rem;
            border-bottom: 1px solid rgba(0, 0, 0, 0.05);
        }

        .panel-header h3 {
            margin: 0;
            font-weight: 600;
        }

        .btn-close-panel {
            background: none;
            border: none;
            font-size: 1.5rem;
            color: var(--gray);
            cursor: pointer;
            transition: var(--transition);
        }

        .btn-close-panel:hover {
            color: var(--dark);
        }

        .panel-content {
            padding: 1.5rem;
        }

        .upload-area {
            border: 2px dashed #d0d5ff;
            border-radius: var(--border-radius);
            padding: 3rem 2rem;
            text-align: center;
            transition: var(--transition);
            cursor: pointer;
            position: relative;
        }

        .upload-area:hover {
            border-color: var(--primary);
            background: rgba(67, 97, 238, 0.03);
        }

        .upload-area i {
            font-size: 3rem;
            color: #d0d5ff;
            margin-bottom: 1rem;
        }

        .upload-area p {
            margin-bottom: 0;
            color: var(--gray);
        }

        .upload-area input[type="file"] {
            position: absolute;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            opacity: 0;
            cursor: pointer;
        }

        .file-info {
            margin-top: 1rem;
            font-size: 0.9rem;
            color: var(--primary);
            font-weight: 500;
        }

        .preview-container {
            display: none;
        }

        .preview-container p {
            font-weight: 600;
            margin-bottom: 0.5rem;
        }

        .image-preview {
            width: 100%;
            max-width: 300px;
            border-radius: var(--border-radius);
            overflow: hidden;
            margin: 0 auto;
        }

        .image-preview img {
            width: 100%;
            height: auto;
            display: block;
        }

        .panel-actions {
            display: flex;
            justify-content: flex-end;
            gap: 1rem;
        }

        .btn-cancel {
            background: white;
            color: var(--gray);
            border: 1px solid #dee2e6;
            padding: 10px 20px;
            border-radius: var(--border-radius);
            transition: var(--transition);
        }

        .btn-cancel:hover {
            background: #f8f9fa;
            color: var(--dark);
        }

        .btn-upload {
            background: var(--primary);
            color: white;
            border: none;
            padding: 10px 20px;
            border-radius: var(--border-radius);
            transition: var(--transition);
        }

        .btn-upload:hover:not(:disabled) {
            background: var(--primary-dark);
        }

        .btn-upload:disabled {
            background: #a0a5bd;
            cursor: not-allowed;
        }

        .panel-overlay {
            position: fixed;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            background: rgba(0, 0, 0, 0.5);
            z-index: 1049;
            opacity: 0;
            visibility: hidden;
            transition: var(--transition);
        }

        .panel-overlay.active {
            opacity: 1;
            visibility: visible;
        }

        /* Responsive adjustments */
        @media (min-width: 768px) {
            .add-image-panel {
                left: 50%;
                transform: translateX(-50%);
                width: 90%;
                max-width: 600px;
                border-radius: 20px;
                bottom: -100%;
            }
            
            .add-image-panel.active {
                bottom: 5%;
            }
        }
    </style>
<!-- Bootstrap 5 JS Bundle (Popper.js included) -->
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>

<!-- jQuery (optional, if you need it for other functionality) -->
<script src="https://code.jquery.com/jquery-3.7.1.min.js"></script>

<!-- Alpine.js (for reactive components, optional) -->
<script defer src="https://cdn.jsdelivr.net/npm/alpinejs@3.x.x/dist/cdn.min.js"></script>
    <!-- JavaScript for Panel Functionality -->
    <script>
        document.addEventListener('DOMContentLoaded', function() {
            const addImagePanel = document.getElementById('addImagePanel');
            const panelOverlay = document.getElementById('panelOverlay');
            const openAddPanelBtn = document.getElementById('openAddPanel');
            const openAddPanelEmptyBtn = document.getElementById('openAddPanelEmpty');
            const closeAddPanelBtn = document.getElementById('closeAddPanel');
            const cancelUploadBtn = document.getElementById('cancelUpload');
            const uploadArea = document.getElementById('uploadArea');
            const fileInput = document.getElementById('image');
            const fileInfo = document.getElementById('fileInfo');
            const previewContainer = document.getElementById('previewContainer');
            const imagePreview = document.getElementById('imagePreview');
            const submitUploadBtn = document.getElementById('submitUpload');
            const imageUploadForm = document.getElementById('imageUploadForm');

            // Open panel
            function openPanel() {
                addImagePanel.classList.add('active');
                panelOverlay.classList.add('active');
                document.body.style.overflow = 'hidden';
            }

            // Close panel
            function closePanel() {
                addImagePanel.classList.remove('active');
                panelOverlay.classList.remove('active');
                document.body.style.overflow = 'auto';
                resetForm();
            }

            // Reset form
            function resetForm() {
                fileInput.value = '';
                fileInfo.textContent = '';
                previewContainer.style.display = 'none';
                imagePreview.innerHTML = '';
                submitUploadBtn.disabled = true;
            }

            // Event listeners for opening panel
            if (openAddPanelBtn) {
                openAddPanelBtn.addEventListener('click', openPanel);
            }
            if (openAddPanelEmptyBtn) {
                openAddPanelEmptyBtn.addEventListener('click', openPanel);
            }

            // Event listeners for closing panel
            closeAddPanelBtn.addEventListener('click', closePanel);
            cancelUploadBtn.addEventListener('click', closePanel);
            panelOverlay.addEventListener('click', closePanel);

            // Handle file selection
            fileInput.addEventListener('change', function(e) {
                if (this.files && this.files[0]) {
                    const file = this.files[0];
                    
                    // Update file info
                    fileInfo.textContent = `Selected: ${file.name} (${(file.size / 1024 / 1024).toFixed(2)} MB)`;
                    
                    // Show preview
                    const reader = new FileReader();
                    reader.onload = function(e) {
                        imagePreview.innerHTML = `<img src="${e.target.result}" alt="Preview">`;
                        previewContainer.style.display = 'block';
                    };
                    reader.readAsDataURL(file);
                    
                    // Enable upload button
                    submitUploadBtn.disabled = false;
                }
            });

            // Drag and drop functionality
            uploadArea.addEventListener('dragover', function(e) {
                e.preventDefault();
                this.style.background = 'rgba(67, 97, 238, 0.05)';
            });

            uploadArea.addEventListener('dragleave', function() {
                this.style.borderColor = '#d0d5ff';
                this.style.background = 'transparent';
            });

            uploadArea.addEventListener('drop', function(e) {
                e.preventDefault();
                this.style.borderColor = '#d0d5ff';
                this.style.background = 'transparent';
                
                if (e.dataTransfer.files.length) {
                    fileInput.files = e.dataTransfer.files;
                    const event = new Event('change', { bubbles: true });
                    fileInput.dispatchEvent(event);
                }
            });

            // Form submission
            imageUploadForm.addEventListener('submit', function(e) {
                // You could add additional validation here if needed
                submitUploadBtn.disabled = true;
                submitUploadBtn.innerHTML = '<i class="bi bi-arrow-repeat spinner"></i> Uploading...';
            });
        });
    </script>
@endsection