<?= $this->extend('layout/main') ?>

<?= $this->section('content') ?>

<div class="container-fluid py-4">
    <!-- Page Header -->
    <div class="d-flex justify-content-between align-items-center mb-4">
        <div>
            <h1 class="h3 fw-bold mb-1">Course Details</h1>
            <p class="text-muted mb-0">Review course information and take action</p>
        </div>
        <div class="d-flex gap-2">
            <a href="<?= base_url('admin/courses') ?>" class="btn btn-outline-secondary">
                <i class="fas fa-arrow-left me-2"></i>Back to Courses
            </a>
            <?php if ($course->status === 'pending'): ?>
                <a href="<?= base_url('admin/courses/' . $course->id . '/approve') ?>" 
                   class="btn btn-success"
                   onclick="return confirm('Are you sure you want to approve this course?')">
                    <i class="fas fa-check me-2"></i>Approve Course
                </a>
                <a href="<?= base_url('admin/courses/' . $course->id . '/reject') ?>" 
                   class="btn btn-danger"
                   onclick="return confirm('Are you sure you want to reject this course?')">
                    <i class="fas fa-times me-2"></i>Reject Course
                </a>
            <?php endif; ?>
        </div>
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

    <div class="row">
        <!-- Course Information -->
        <div class="col-lg-8">
            <div class="card border-0 shadow-sm mb-4">
                <div class="card-header bg-transparent border-0">
                    <h5 class="fw-bold mb-0">Course Information</h5>
                </div>
                <div class="card-body">
                    <div class="row">
                        <div class="col-md-4 mb-3">
                                            <img src="<?= $course->thumbnail_url ?? 'https://via.placeholder.com/300x200/6c757d/ffffff?text=No+Image' ?>"
                     alt="Course thumbnail" class="img-fluid rounded">
                        </div>
                        <div class="col-md-8">
                            <h4 class="fw-bold mb-2"><?= esc($course->title) ?></h4>
                            <p class="text-muted mb-3"><?= esc($course->description) ?></p>
                            
                            <div class="row">
                                <div class="col-sm-6 mb-2">
                                    <strong>Price:</strong>
                                    <span class="text-success fw-bold">$<?= number_format($course->price, 2) ?></span>
                                </div>
                                <div class="col-sm-6 mb-2">
                                    <strong>Category:</strong>
                                    <span class="badge bg-light text-dark">
                                        <?= esc($course->category_name ?? 'Uncategorized') ?>
                                    </span>
                                </div>
                                <div class="col-sm-6 mb-2">
                                    <strong>Status:</strong>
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
                                <div class="col-sm-6 mb-2">
                                    <strong>Created:</strong>
                                    <?= date('M d, Y H:i', strtotime($course->created_at)) ?>
                                </div>
                                <div class="col-sm-6 mb-2">
                                    <strong>Updated:</strong>
                                    <?= date('M d, Y H:i', strtotime($course->updated_at)) ?>
                                </div>
                                <div class="col-sm-6 mb-2">
                                    <strong>Slug:</strong>
                                    <code><?= esc($course->slug) ?></code>
                                </div>
                                <div class="col-sm-6 mb-2">
                                    <strong>Lessons:</strong>
                                    <span class="badge bg-info">
                                        <i class="fas fa-play-circle me-1"></i><?= $stats['lesson_count'] ?? count($lessons) ?> lessons
                                    </span>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Lessons Section -->
            <div class="card border-0 shadow-sm mb-4">
                <div class="card-header bg-transparent border-0 d-flex justify-content-between align-items-center">
                    <h5 class="fw-bold mb-0">Course Lessons</h5>
                    <a href="<?= base_url('admin/courses/' . $course->id . '/lessons') ?>" class="btn btn-outline-primary btn-sm">
                        <i class="fas fa-list me-2"></i>View All Lessons
                    </a>
                </div>
                <div class="card-body">
                    <?php if (empty($lessons)): ?>
                        <div class="text-center py-4">
                            <i class="fas fa-video fa-2x text-muted mb-3"></i>
                            <p class="text-muted mb-0">No lessons have been added to this course yet.</p>
                        </div>
                    <?php else: ?>
                        <div class="table-responsive">
                            <table class="table table-hover">
                                <thead>
                                    <tr>
                                        <th>#</th>
                                        <th>Title</th>
                                        <th>Duration</th>
                                        <th>Size</th>
                                        <th>Status</th>
                                        <th>Actions</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <?php foreach (array_slice($lessons, 0, 5) as $index => $lesson): ?>
                                        <tr data-lesson-id="<?= $lesson->id ?>" data-streaming-url="<?= esc($lesson->streaming_url ?? '') ?>">
                                            <td><?= $index + 1 ?></td>
                                            <td>
                                                <div>
                                                    <strong><?= esc($lesson->title) ?></strong>
                                                    <?php if ($lesson->is_free_preview): ?>
                                                        <span class="badge bg-success ms-2">Free Preview</span>
                                                    <?php endif; ?>
                                                </div>
                                                <?php if ($lesson->description): ?>
                                                    <small class="text-muted"><?= esc(substr($lesson->description, 0, 100)) ?>...</small>
                                                <?php endif; ?>
                                            </td>
                                            <td>
                                                <?php if ($lesson->video_duration): ?>
                                                    <?= gmdate('H:i:s', $lesson->video_duration) ?>
                                                <?php else: ?>
                                                    <span class="text-muted">-</span>
                                                <?php endif; ?>
                                            </td>
                                            <td>
                                                <?php if ($lesson->video_size): ?>
                                                    <span class="video-size" data-size="<?= $lesson->video_size ?>">
                                                        Loading...
                                                    </span>
                                                <?php else: ?>
                                                    <span class="text-muted">-</span>
                                                <?php endif; ?>
                                            </td>
                                            <td>
                                                <?php
                                                $statusColors = [
                                                    'draft' => 'secondary',
                                                    'published' => 'success',
                                                    'archived' => 'danger'
                                                ];
                                                $statusColor = $statusColors[$lesson->status] ?? 'secondary';
                                                ?>
                                                <span class="badge bg-<?= $statusColor ?>">
                                                    <?= ucfirst($lesson->status) ?>
                                                </span>
                                            </td>
                                            <td>
                                                <div class="btn-group btn-group-sm">
                                                    <button type="button" class="btn btn-outline-primary" 
                                                            onclick="previewLesson(<?= $lesson->id ?>)">
                                                        <i class="fas fa-play"></i>
                                                    </button>
                                                    <a href="<?= base_url('admin/lessons/' . $lesson->id . '/view') ?>" 
                                                       class="btn btn-outline-info">
                                                        <i class="fas fa-eye"></i>
                                                    </a>
                                                </div>
                                            </td>
                                        </tr>
                                    <?php endforeach; ?>
                                </tbody>
                            </table>
                        </div>
                        <?php if (count($lessons) > 5): ?>
                            <div class="text-center mt-3">
                                <a href="<?= base_url('admin/courses/' . $course->id . '/lessons') ?>" 
                                   class="btn btn-outline-primary">
                                    View All <?= count($lessons) ?> Lessons
                                </a>
                            </div>
                        <?php endif; ?>
                    <?php endif; ?>
                </div>
            </div>
        </div>

        <!-- Instructor Information -->
        <div class="col-lg-4">
            <div class="card border-0 shadow-sm mb-4">
                <div class="card-header bg-transparent border-0">
                    <h5 class="fw-bold mb-0">Instructor Information</h5>
                </div>
                <div class="card-body">
                    <div class="d-flex align-items-center mb-3">
                        <img src="https://via.placeholder.com/60x60/a435f0/ffffff?text=<?= substr($course->instructor_name, 0, 1) ?>" 
                             alt="Instructor avatar" class="rounded-circle me-3" style="width: 60px; height: 60px;">
                        <div>
                            <h6 class="fw-bold mb-1"><?= esc($course->instructor_name) ?></h6>
                            <small class="text-muted"><?= esc($course->instructor_email) ?></small>
                        </div>
                    </div>
                    
                    <div class="d-grid">
                        <a href="<?= base_url('admin/users') ?>" class="btn btn-outline-primary btn-sm">
                            <i class="fas fa-user me-2"></i>View Instructor Profile
                        </a>
                    </div>
                </div>
            </div>

            <!-- Course Actions -->
            <div class="card border-0 shadow-sm">
                <div class="card-header bg-transparent border-0">
                    <h5 class="fw-bold mb-0">Course Actions</h5>
                </div>
                <div class="card-body">
                    <?php if ($course->status === 'pending'): ?>
                        <div class="d-grid gap-2">
                            <a href="<?= base_url('admin/courses/' . $course->id . '/approve') ?>" 
                               class="btn btn-success"
                               onclick="return confirm('Are you sure you want to approve this course? This will make it available for purchase.')">
                                <i class="fas fa-check me-2"></i>Approve Course
                            </a>
                            <a href="<?= base_url('admin/courses/' . $course->id . '/reject') ?>" 
                               class="btn btn-danger"
                               onclick="return confirm('Are you sure you want to reject this course? The instructor will need to make changes and resubmit.')">
                                <i class="fas fa-times me-2"></i>Reject Course
                            </a>
                        </div>
                    <?php elseif ($course->status === 'published'): ?>
                        <div class="alert alert-success">
                            <i class="fas fa-check-circle me-2"></i>
                            This course is published and available for purchase.
                        </div>
                        <div class="d-grid">
                            <a href="<?= base_url('admin/courses/' . $course->id . '/reject') ?>" 
                               class="btn btn-outline-danger"
                               onclick="return confirm('Are you sure you want to reject this course? This will remove it from public view.')">
                                <i class="fas fa-times me-2"></i>Reject Course
                            </a>
                        </div>
                    <?php elseif ($course->status === 'rejected'): ?>
                        <div class="alert alert-danger">
                            <i class="fas fa-times-circle me-2"></i>
                            This course has been rejected.
                        </div>
                        <div class="d-grid">
                            <a href="<?= base_url('admin/courses/' . $course->id . '/approve') ?>" 
                               class="btn btn-outline-success"
                               onclick="return confirm('Are you sure you want to approve this course?')">
                                <i class="fas fa-check me-2"></i>Approve Course
                            </a>
                        </div>
                    <?php else: ?>
                        <div class="alert alert-secondary">
                            <i class="fas fa-edit me-2"></i>
                            This course is in draft status.
                        </div>
                    <?php endif; ?>
                </div>
            </div>
        </div>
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
    const lessonElement = document.querySelector(`tr[data-lesson-id="${lessonId}"]`);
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

// Helper function to format bytes
function formatBytes(bytes, decimals = 2) {
    if (bytes === 0) return '0 Bytes';
    
    const k = 1024;
    const dm = decimals < 0 ? 0 : decimals;
    const sizes = ['Bytes', 'KB', 'MB', 'GB', 'TB'];
    
    const i = Math.floor(Math.log(bytes) / Math.log(k));
    
    return parseFloat((bytes / Math.pow(k, i)).toFixed(dm)) + ' ' + sizes[i];
}

// Format file sizes on page load
document.addEventListener('DOMContentLoaded', function() {
    const sizeElements = document.querySelectorAll('.video-size');
    sizeElements.forEach(function(element) {
        const size = parseInt(element.getAttribute('data-size'));
        element.textContent = formatBytes(size);
    });
});
</script>

<?= $this->endSection() ?> 