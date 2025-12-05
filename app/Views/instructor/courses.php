<?= $this->extend('layout/main') ?>

<?= $this->section('content') ?>

<div class="container-fluid py-4">
    <!-- Page Header -->
    <div class="d-flex justify-content-between align-items-center mb-4">
        <div>
            <h1 class="h3 fw-bold mb-1">My Courses</h1>
            <p class="text-muted mb-0">Manage your courses and track their status</p>
        </div>
        <a href="<?= base_url('instructor/courses/create') ?>" class="btn btn-primary">
            <i class="fas fa-plus me-2"></i>Create New Course
        </a>
    </div>

    <?php if (session()->getFlashdata('success')): ?>
        <div class="alert alert-success">
            <?= session()->getFlashdata('success') ?>
        </div>
    <?php endif; ?>

    <?php if (session()->getFlashdata('error')): ?>
        <div class="alert alert-danger">
            <?= session()->getFlashdata('error') ?>
        </div>
    <?php endif; ?>

    <!-- Courses Grid -->
    <div class="row">
        <?php if (empty($courses)): ?>
            <div class="col-12">
                <div class="card border-0 shadow-sm">
                    <div class="card-body text-center py-5">
                        <i class="fas fa-book-open fa-3x text-muted mb-3"></i>
                        <h5 class="text-muted">No courses yet</h5>
                        <p class="text-muted mb-4">Start creating your first course to share your knowledge with students.</p>
                        <a href="<?= base_url('instructor/courses/create') ?>" class="btn btn-primary">
                            <i class="fas fa-plus me-2"></i>Create Your First Course
                        </a>
                    </div>
                </div>
            </div>
        <?php else: ?>
            <?php foreach ($courses as $course): ?>
                <div class="col-lg-4 col-md-6 mb-4">
                    <div class="card border-0 shadow-sm h-100">
                                                    <img src="<?= $course->thumbnail_url ?? 'https://via.placeholder.com/300x200/6c757d/ffffff?text=No+Image' ?>"  
                             class="card-img-top" alt="<?= esc($course->title) ?>" style="height: 200px; object-fit: cover;">
                        
                        <div class="card-body d-flex flex-column">
                            <div class="mb-3">
                                <h5 class="card-title fw-bold"><?= esc($course->title) ?></h5>
                                <p class="card-text text-muted"><?= esc(substr($course->description, 0, 100)) ?>...</p>
                            </div>
                            
                            <div class="mt-auto">
                                <!-- Course Stats -->
                                <div class="d-flex justify-content-between align-items-center mb-2">
                                    <span class="fw-semibold text-success">$<?= number_format($course->price, 2) ?></span>
                                    <div class="d-flex align-items-center gap-2">
                                        <span class="badge bg-info">
                                            <i class="fas fa-play-circle me-1"></i><?= $course->lesson_count ?? 0 ?> lessons
                                        </span>
                                        <?php
                                        $statusColors = [
                                            'draft' => 'secondary',
                                            'pending' => 'warning',
                                            'published' => 'success',
                                            'rejected' => 'danger'
                                        ];
                                        $statusColor = $statusColors[$course->status] ?? 'secondary';
                                        ?>
                                        <span class="badge bg-<?= $statusColor ?>">
                                            <?= ucfirst($course->status) ?>
                                        </span>
                                    </div>
                                </div>
                                
                                <!-- Action Buttons -->
                                <div class="d-flex gap-1 mb-2">
                                    <a href="<?= base_url('instructor/courses/' . $course->id . '/edit') ?>" 
                                       class="btn btn-outline-primary btn-sm flex-fill">
                                        <i class="fas fa-edit me-1"></i>Edit
                                    </a>
                                    <button type="button" class="btn btn-outline-danger btn-sm" 
                                            onclick="deleteCourse(<?= $course->id ?>)">
                                        <i class="fas fa-trash"></i>
                                    </button>
                                </div>
                                
                                <!-- Lesson Management Buttons -->
                                <div class="d-flex gap-1">
                                    <?php if ($course->status === 'published'): ?>
                                        <a href="<?= base_url('instructor/courses/' . $course->id . '/lessons/create') ?>" 
                                           class="btn btn-success btn-sm flex-fill">
                                            <i class="fas fa-plus me-1"></i>Add Lesson
                                        </a>
                                    <?php endif; ?>
                                    
                                    <a href="<?= base_url('instructor/courses/' . $course->id . '/lessons') ?>" 
                                       class="btn btn-outline-info btn-sm flex-fill">
                                        <i class="fas fa-list me-1"></i>Manage Lessons
                                    </a>
                                </div>
                                
                                <!-- View Course Button -->
                                <?php if ($course->status === 'published'): ?>
                                    <div class="mt-2">
                                        <a href="<?= base_url('course/' . $course->id) ?>" 
                                           class="btn btn-outline-secondary btn-sm w-100" target="_blank">
                                            <i class="fas fa-eye me-1"></i>View Course
                                        </a>
                                    </div>
                                <?php endif; ?>
                            </div>
                        </div>
                        
                        <div class="card-footer bg-transparent border-0">
                            <small class="text-muted">
                                Created: <?= date('M d, Y', strtotime($course->created_at)) ?>
                            </small>
                        </div>
                    </div>
                </div>
            <?php endforeach; ?>
        <?php endif; ?>
    </div>
</div>

<script>
function deleteCourse(courseId) {
    if (confirm('Are you sure you want to delete this course? This action cannot be undone.')) {
        const form = document.createElement('form');
        form.method = 'POST';
        form.action = '<?= base_url('instructor/courses') ?>/' + courseId + '/delete';
        
        const csrfToken = document.createElement('input');
        csrfToken.type = 'hidden';
        csrfToken.name = '<?= csrf_token() ?>';
        csrfToken.value = '<?= csrf_hash() ?>';
        
        form.appendChild(csrfToken);
        document.body.appendChild(form);
        form.submit();
    }
}
</script>

<?= $this->endSection() ?> 