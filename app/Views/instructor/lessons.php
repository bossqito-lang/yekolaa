<?= $this->extend('layout/main') ?>

<?= $this->section('content') ?>
<div class="container-fluid py-4">
    <!-- Header -->
    <div class="d-flex justify-content-between align-items-center mb-4">
        <div>
            <h1 class="h3 mb-0">Course Lessons</h1>
            <p class="text-muted mb-0"><?= esc($course->title) ?></p>
        </div>
        <a href="<?= base_url("instructor/courses/{$course->id}/lessons/create") ?>" class="btn btn-primary">
            <i class="fas fa-plus me-2"></i>Add Lesson
        </a>
    </div>

    <!-- Course Info Card -->
    <div class="card border-0 shadow-sm mb-4">
        <div class="card-body">
            <div class="row">
                <div class="col-md-8">
                    <h5 class="card-title"><?= esc($course->title) ?></h5>
                    <p class="card-text text-muted"><?= esc($course->description) ?></p>
                </div>
                <div class="col-md-4 text-end">
                    <div class="d-flex flex-column">
                        <span class="badge bg-success mb-2">Published</span>
                        <small class="text-muted"><?= count($lessons) ?> lessons</small>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Lessons List -->
    <?php if (empty($lessons)): ?>
        <div class="card border-0 shadow-sm">
            <div class="card-body text-center py-5">
                <i class="fas fa-video fa-3x text-muted mb-3"></i>
                <h5 class="text-muted">No lessons yet</h5>
                <p class="text-muted mb-4">Start building your course by adding your first lesson.</p>
                <a href="<?= base_url("instructor/courses/{$course->id}/lessons/create") ?>" class="btn btn-primary">
                    <i class="fas fa-plus me-2"></i>Add Your First Lesson
                </a>
            </div>
        </div>
    <?php else: ?>
        <div class="card border-0 shadow-sm">
            <div class="card-header bg-transparent border-0">
                <h5 class="mb-0">Course Content</h5>
            </div>
            <div class="card-body p-0">
                <div class="list-group list-group-flush">
                    <?php foreach ($lessons as $index => $lesson): ?>
                        <div class="list-group-item border-0 py-3" data-lesson-id="<?= $lesson->id ?>" data-streaming-url="<?= esc($lesson->streaming_url ?? '') ?>">
                            <div class="row align-items-center">
                                <div class="col-auto">
                                    <div class="bg-primary text-white rounded-circle d-flex align-items-center justify-content-center" style="width: 40px; height: 40px;">
                                        <?= $index + 1 ?>
                                    </div>
                                </div>
                                <div class="col">
                                    <div class="d-flex justify-content-between align-items-start">
                                        <div class="flex-grow-1">
                                            <h6 class="mb-1"><?= esc($lesson->title) ?></h6>
                                            <p class="text-muted mb-1 small"><?= esc($lesson->description) ?></p>
                                            <div class="d-flex align-items-center gap-3">
                                                <small class="text-muted">
                                                    <i class="fas fa-clock me-1"></i>
                                                    <?= $lesson->video_duration ? gmdate('H:i:s', $lesson->video_duration) : 'Unknown duration' ?>
                                                </small>
                                                <small class="text-muted">
                                                    <i class="fas fa-file-video me-1"></i>
                                                    <?= $lesson->video_size ? round($lesson->video_size / 1024 / 1024, 1) . ' MB' : 'Unknown size' ?>
                                                </small>
                                                <?php if ($lesson->is_free_preview): ?>
                                                    <span class="badge bg-warning text-dark">Free Preview</span>
                                                <?php endif; ?>
                                            </div>
                                        </div>
                                        <div class="dropdown">
                                            <button class="btn btn-sm btn-outline-secondary dropdown-toggle" type="button" data-bs-toggle="dropdown">
                                                <i class="fas fa-ellipsis-v"></i>
                                            </button>
                                            <ul class="dropdown-menu">
                                                <li><a class="dropdown-item" href="<?= base_url("instructor/lessons/{$lesson->id}/edit") ?>">
                                                    <i class="fas fa-edit me-2"></i>Edit
                                                </a></li>
                                                <li><a class="dropdown-item" href="#" onclick="previewLesson(<?= $lesson->id ?>)">
                                                    <i class="fas fa-play me-2"></i>Preview
                                                </a></li>
                                                <li><hr class="dropdown-divider"></li>
                                                <li><a class="dropdown-item text-danger" href="#" onclick="deleteLesson(<?= $lesson->id ?>)">
                                                    <i class="fas fa-trash me-2"></i>Delete
                                                </a></li>
                                            </ul>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    <?php endforeach; ?>
                </div>
            </div>
        </div>
    <?php endif; ?>

    <!-- Pagination -->
    <?php if (isset($pager) && $total > 20): ?>
        <div class="d-flex justify-content-center mt-4">
            <nav aria-label="Lessons pagination">
                <?= $pager ?>
            </nav>
        </div>
    <?php endif; ?>

    <!-- Back to Courses -->
    <div class="mt-4">
        <a href="<?= base_url('instructor/courses') ?>" class="btn btn-outline-secondary">
            <i class="fas fa-arrow-left me-2"></i>Back to Courses
        </a>
    </div>
</div>

<!-- Preview Modal -->
<div class="modal fade" id="previewModal" tabindex="-1">
    <div class="modal-dialog modal-lg">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title">Lesson Preview</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <div class="modal-body">
                <div id="videoPlayer">
                    <video id="lessonVideo" controls class="w-100">
                        <source src="" type="video/mp4">
                        Your browser does not support the video tag.
                    </video>
                </div>
            </div>
        </div>
    </div>
</div>

<script>
function previewLesson(lessonId) {
    // Find the lesson data and get its streaming URL
    const lessonElement = document.querySelector(`[data-lesson-id="${lessonId}"]`);
    if (lessonElement) {
        const streamingUrl = lessonElement.dataset.streamingUrl;
        if (streamingUrl) {
            const video = document.getElementById('lessonVideo');
            video.src = streamingUrl;
            $('#previewModal').modal('show');
        } else {
            alert('No video available for preview');
        }
    } else {
        alert('Lesson not found');
    }
}

function deleteLesson(lessonId) {
    if (confirm('Are you sure you want to delete this lesson? This action cannot be undone.')) {
        // Submit delete form
        const form = document.createElement('form');
        form.method = 'POST';
        form.action = `<?= base_url('instructor/lessons') ?>/${lessonId}/delete`;
        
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