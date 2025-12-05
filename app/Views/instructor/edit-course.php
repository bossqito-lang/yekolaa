<?= $this->extend('layout/main') ?>

<?= $this->section('content') ?>

<div class="container-fluid py-4">
    <!-- Page Header -->
    <div class="d-flex justify-content-between align-items-center mb-4">
        <div>
            <h1 class="h3 fw-bold mb-1">Edit Course</h1>
            <p class="text-muted mb-0">Update your course information</p>
        </div>
        <a href="<?= base_url('instructor/courses') ?>" class="btn btn-outline-secondary">
            <i class="fas fa-arrow-left me-2"></i>Back to Courses
        </a>
    </div>

    <?php if (session()->getFlashdata('error')): ?>
        <div class="alert alert-danger">
            <?= session()->getFlashdata('error') ?>
        </div>
    <?php endif; ?>

    <!-- Course Edit Form -->
    <div class="row">
        <div class="col-lg-8">
            <div class="card border-0 shadow-sm">
                <div class="card-header bg-transparent border-0">
                    <h5 class="fw-bold mb-0">Course Information</h5>
                </div>
                <div class="card-body">
                    <form action="<?= base_url('instructor/courses/' . $course->id . '/edit') ?>" method="POST" enctype="multipart/form-data">
                        <?= csrf_field() ?>
                        
                        <div class="row">
                            <div class="col-md-8 mb-3">
                                <label for="title" class="form-label">Course Title *</label>
                                <input type="text" class="form-control" id="title" name="title" 
                                       value="<?= old('title', $course->title) ?>" required>
                                <div class="form-text">Choose a clear, descriptive title for your course</div>
                            </div>
                            
                            <div class="col-md-4 mb-3">
                                <label for="category_id" class="form-label">Category</label>
                                <select class="form-select" id="category_id" name="category_id">
                                    <option value="">Select Category</option>
                                    <?php foreach ($categories as $category): ?>
                                        <option value="<?= $category->id ?>" 
                                                <?= (old('category_id', $course->category_id) == $category->id) ? 'selected' : '' ?>>
                                            <?= esc($category->name) ?>
                                        </option>
                                    <?php endforeach; ?>
                                </select>
                            </div>
                        </div>

                        <div class="mb-3">
                            <label for="description" class="form-label">Course Description *</label>
                            <textarea class="form-control" id="description" name="description" rows="6" required><?= old('description', $course->description) ?></textarea>
                            <div class="form-text">Provide a detailed description of what students will learn</div>
                        </div>

                        <div class="row">
                            <div class="col-md-6 mb-3">
                                <label for="price" class="form-label">Price ($)</label>
                                <input type="number" class="form-control" id="price" name="price" 
                                       value="<?= old('price', $course->price) ?>" step="0.01" min="0">
                                <div class="form-text">Set to 0 for free courses</div>
                            </div>
                            
                            <div class="col-md-6 mb-3">
                                <label for="thumbnail" class="form-label">Course Thumbnail</label>
                                <input type="file" class="form-control" id="thumbnail" name="thumbnail" 
                                       accept="image/*">
                                <div class="form-text">Leave empty to keep current thumbnail</div>
                            </div>
                        </div>

                        <?php if ($course->thumbnail): ?>
                            <div class="mb-3">
                                <label class="form-label">Current Thumbnail</label>
                                <div>
                                    <img src="<?= base_url('uploads/' . $course->thumbnail) ?>" 
                                         alt="Current thumbnail" class="img-thumbnail" style="max-width: 200px;">
                                </div>
                            </div>
                        <?php endif; ?>

                        <div class="alert alert-warning">
                            <i class="fas fa-exclamation-triangle me-2"></i>
                            <strong>Note:</strong> After editing, your course will be resubmitted for admin review. 
                            The current status will be reset to "pending".
                        </div>

                        <div class="d-flex gap-2">
                            <button type="submit" class="btn btn-primary">
                                <i class="fas fa-save me-2"></i>Update Course
                            </button>
                            <a href="<?= base_url('instructor/courses') ?>" class="btn btn-outline-secondary">
                                Cancel
                            </a>
                        </div>
                    </form>
                </div>
            </div>
        </div>

        <!-- Sidebar -->
        <div class="col-lg-4">
            <div class="card border-0 shadow-sm mb-4">
                <div class="card-header bg-transparent border-0">
                    <h5 class="fw-bold mb-0">Course Status</h5>
                </div>
                <div class="card-body">
                    <?php
                    $statusColors = [
                        'draft' => 'secondary',
                        'pending' => 'warning',
                        'published' => 'success',
                        'rejected' => 'danger'
                    ];
                    $statusColor = $statusColors[$course->status] ?? 'secondary';
                    ?>
                    <div class="d-flex align-items-center mb-3">
                        <span class="badge bg-<?= $statusColor ?> fs-6">
                            <?= ucfirst($course->status) ?>
                        </span>
                    </div>
                    
                    <div class="mb-3">
                        <small class="text-muted">
                            <strong>Created:</strong> <?= date('M d, Y', strtotime($course->created_at)) ?>
                        </small>
                    </div>
                    
                    <div class="mb-3">
                        <small class="text-muted">
                            <strong>Last Updated:</strong> <?= date('M d, Y', strtotime($course->updated_at)) ?>
                        </small>
                    </div>
                </div>
            </div>

            <div class="card border-0 shadow-sm">
                <div class="card-header bg-transparent border-0">
                    <h5 class="fw-bold mb-0">Editing Guidelines</h5>
                </div>
                <div class="card-body">
                    <ul class="list-unstyled mb-0">
                        <li class="mb-2">
                            <i class="fas fa-info-circle text-info me-2"></i>
                            Changes require admin approval
                        </li>
                        <li class="mb-2">
                            <i class="fas fa-info-circle text-info me-2"></i>
                            Course will be temporarily unavailable
                        </li>
                        <li class="mb-2">
                            <i class="fas fa-info-circle text-info me-2"></i>
                            Students will be notified of updates
                        </li>
                        <li class="mb-2">
                            <i class="fas fa-info-circle text-info me-2"></i>
                            Keep existing students in mind
                        </li>
                    </ul>
                </div>
            </div>
        </div>
    </div>
</div>

<script>
// Preview new thumbnail
document.getElementById('thumbnail').addEventListener('change', function(e) {
    const file = e.target.files[0];
    if (file) {
        const reader = new FileReader();
        reader.onload = function(e) {
            // You can add thumbnail preview functionality here
            console.log('New thumbnail selected:', file.name);
        };
        reader.readAsDataURL(file);
    }
});

// Auto-generate slug from title
document.getElementById('title').addEventListener('input', function(e) {
    const title = e.target.value;
    const slug = title.toLowerCase()
        .replace(/[^a-z0-9 -]/g, '')
        .replace(/\s+/g, '-')
        .replace(/-+/g, '-')
        .trim('-');
    // You can add a hidden slug field if needed
});
</script>

<?= $this->endSection() ?> 