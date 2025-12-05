<?= $this->extend('layout/main') ?>

<?= $this->section('content') ?>
<div class="container-fluid py-4">
    <!-- Header -->
    <div class="d-flex justify-content-between align-items-center mb-4">
        <div>
            <h1 class="h3 mb-0">Add New Lesson</h1>
            <p class="text-muted mb-0"><?= esc($course->title) ?></p>
        </div>
        <a href="<?= base_url("instructor/courses/{$course->id}/lessons") ?>" class="btn btn-outline-secondary">
            <i class="fas fa-arrow-left me-2"></i>Back to Lessons
        </a>
    </div>

    <div class="row">
        <!-- Lesson Form -->
        <div class="col-lg-8">
            <div class="card border-0 shadow-sm">
                <div class="card-header bg-transparent border-0">
                    <h5 class="fw-bold mb-0">Lesson Information</h5>
                </div>
                <div class="card-body">
                    <form action="<?= base_url("instructor/courses/{$course->id}/lessons/create") ?>" method="POST" enctype="multipart/form-data">
                        <?= csrf_field() ?>
                        
                        <div class="mb-3">
                            <label for="title" class="form-label">Lesson Title *</label>
                            <input type="text" class="form-control" id="title" name="title" 
                                   value="<?= old('title') ?>" required>
                            <div class="form-text">Choose a clear, descriptive title for your lesson</div>
                        </div>

                        <div class="mb-3">
                            <label for="description" class="form-label">Lesson Description</label>
                            <textarea class="form-control" id="description" name="description" rows="4"><?= old('description') ?></textarea>
                            <div class="form-text">Provide a brief description of what students will learn in this lesson</div>
                        </div>

                        <div class="mb-3">
                            <label for="video" class="form-label">Video File *</label>
                            <input type="file" class="form-control" id="video" name="video" 
                                   accept="video/*" required>
                            <div class="form-text">
                                Supported formats: MP4, WebM, MOV, AVI. Maximum size: 500MB
                            </div>
                        </div>

                        <div class="mb-3">
                            <div class="form-check">
                                <input class="form-check-input" type="checkbox" id="is_free_preview" name="is_free_preview" value="1">
                                <label class="form-check-label" for="is_free_preview">
                                    Make this lesson available for free preview
                                </label>
                            </div>
                            <div class="form-text">Students can watch this lesson without enrolling in the course</div>
                        </div>

                        <div class="alert alert-info">
                            <i class="fas fa-info-circle me-2"></i>
                            <strong>Note:</strong> Your video will be uploaded to secure cloud storage and automatically backed up for reliability.
                        </div>

                        <div class="d-flex gap-2">
                            <button type="submit" class="btn btn-primary">
                                <i class="fas fa-save me-2"></i>Create Lesson
                            </button>
                            <a href="<?= base_url("instructor/courses/{$course->id}/lessons") ?>" class="btn btn-outline-secondary">
                                Cancel
                            </a>
                        </div>
                    </form>
                </div>
            </div>
        </div>

        <!-- Sidebar -->
        <div class="col-lg-4">
            <!-- Course Info -->
            <div class="card border-0 shadow-sm mb-4">
                <div class="card-header bg-transparent border-0">
                    <h5 class="fw-bold mb-0">Course Info</h5>
                </div>
                <div class="card-body">
                    <h6 class="card-title"><?= esc($course->title) ?></h6>
                    <p class="card-text text-muted small"><?= esc($course->description) ?></p>
                    <div class="d-flex justify-content-between align-items-center">
                        <span class="badge bg-success">Published</span>
                        <small class="text-muted">Ready for lessons</small>
                    </div>
                </div>
            </div>

            <!-- Video Guidelines -->
            <div class="card border-0 shadow-sm mb-4">
                <div class="card-header bg-transparent border-0">
                    <h5 class="fw-bold mb-0">Video Guidelines</h5>
                </div>
                <div class="card-body">
                    <ul class="list-unstyled mb-0">
                        <li class="mb-2">
                            <i class="fas fa-check-circle text-success me-2"></i>
                            Use high-quality video (720p or higher)
                        </li>
                        <li class="mb-2">
                            <i class="fas fa-check-circle text-success me-2"></i>
                            Keep lessons under 2 hours
                        </li>
                        <li class="mb-2">
                            <i class="fas fa-check-circle text-success me-2"></i>
                            Use clear audio and good lighting
                        </li>
                        <li class="mb-2">
                            <i class="fas fa-check-circle text-success me-2"></i>
                            Include practical examples
                        </li>
                        <li class="mb-2">
                            <i class="fas fa-check-circle text-success me-2"></i>
                            Test your video before uploading
                        </li>
                    </ul>
                </div>
            </div>

            <!-- Upload Progress (Hidden by default) -->
            <div class="card border-0 shadow-sm" id="uploadProgress" style="display: none;">
                <div class="card-header bg-transparent border-0">
                    <h5 class="fw-bold mb-0">Upload Progress</h5>
                </div>
                <div class="card-body">
                    <div class="progress mb-3">
                        <div class="progress-bar" role="progressbar" style="width: 0%"></div>
                    </div>
                    <small class="text-muted">Uploading to secure cloud storage...</small>
                </div>
            </div>
        </div>
    </div>
</div>

<script>
// Show upload progress when form is submitted
document.querySelector('form').addEventListener('submit', function() {
    document.getElementById('uploadProgress').style.display = 'block';
    
    // Simulate progress (you can implement real progress tracking)
    const progressBar = document.querySelector('.progress-bar');
    let progress = 0;
    const interval = setInterval(() => {
        progress += Math.random() * 10;
        if (progress >= 100) {
            progress = 100;
            clearInterval(interval);
        }
        progressBar.style.width = progress + '%';
        progressBar.textContent = Math.round(progress) + '%';
    }, 500);
});

// File size validation
document.getElementById('video').addEventListener('change', function() {
    const file = this.files[0];
    const maxSize = 500 * 1024 * 1024; // 500MB
    
    if (file && file.size > maxSize) {
        alert('File size exceeds 500MB limit. Please choose a smaller file.');
        this.value = '';
    }
});
</script>
<?= $this->endSection() ?> 