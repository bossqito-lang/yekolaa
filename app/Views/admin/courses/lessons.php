<?= $this->extend('layout/main') ?>

<?= $this->section('content') ?>

<div class="container-fluid py-4">
    <!-- Page Header -->
    <div class="d-flex justify-content-between align-items-center mb-4">
        <div>
            <h1 class="h3 fw-bold mb-1">Course Lessons</h1>
            <p class="text-muted mb-0"><?= esc($course->title) ?></p>
        </div>
        <div class="d-flex gap-2">
            <a href="<?= base_url('admin/courses/' . $course->id . '/view') ?>" class="btn btn-outline-secondary">
                <i class="fas fa-arrow-left me-2"></i>Back to Course
            </a>
            <a href="<?= base_url('admin/courses') ?>" class="btn btn-outline-primary">
                <i class="fas fa-list me-2"></i>All Courses
            </a>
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
                        <?php
                        $statusColors = [
                            'draft' => 'secondary',
                            'pending' => 'warning',
                            'published' => 'success',
                            'rejected' => 'danger'
                        ];
                        $statusColor = $statusColors[$course->status] ?? 'secondary';
                        ?>
                        <span class="badge bg-<?= $statusColor ?> mb-2"><?= ucfirst($course->status) ?></span>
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
                <p class="text-muted mb-4">This course doesn't have any lessons added yet.</p>
            </div>
        </div>
    <?php else: ?>
        <div class="card border-0 shadow-sm">
            <div class="card-header bg-transparent border-0">
                <h5 class="fw-bold mb-0">All Lessons (<?= count($lessons) ?>)</h5>
            </div>
            <div class="card-body p-0">
                <div class="table-responsive">
                    <table class="table table-hover mb-0">
                        <thead class="table-light">
                            <tr>
                                <th style="width: 50px;">#</th>
                                <th>Title & Description</th>
                                <th style="width: 100px;">Duration</th>
                                <th style="width: 100px;">Size</th>
                                <th style="width: 100px;">Status</th>
                                <th style="width: 120px;">Created</th>
                                <th style="width: 150px;">Actions</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php foreach ($lessons as $index => $lesson): ?>
                                <tr data-lesson-id="<?= $lesson->id ?>" data-streaming-url="<?= esc($lesson->streaming_url ?? '') ?>">
                                    <td class="text-center">
                                        <span class="badge bg-primary"><?= $index + 1 ?></span>
                                    </td>
                                    <td>
                                        <div>
                                            <strong><?= esc($lesson->title) ?></strong>
                                            <?php if ($lesson->is_free_preview): ?>
                                                <span class="badge bg-success ms-2">Free Preview</span>
                                            <?php endif; ?>
                                        </div>
                                        <?php if ($lesson->description): ?>
                                            <small class="text-muted"><?= esc(substr($lesson->description, 0, 150)) ?><?= strlen($lesson->description) > 150 ? '...' : '' ?></small>
                                        <?php endif; ?>
                                    </td>
                                    <td>
                                        <?php if ($lesson->video_duration): ?>
                                            <span class="text-muted"><?= gmdate('H:i:s', $lesson->video_duration) ?></span>
                                        <?php else: ?>
                                            <span class="text-muted">-</span>
                                        <?php endif; ?>
                                    </td>
                                    <td>
                                        <?php if ($lesson->video_size): ?>
                                            <span class="video-size text-muted" data-size="<?= $lesson->video_size ?>">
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
                                        <small class="text-muted">
                                            <?= date('M d, Y', strtotime($lesson->created_at)) ?>
                                        </small>
                                    </td>
                                    <td>
                                        <div class="btn-group btn-group-sm">
                                            <button type="button" class="btn btn-outline-primary" 
                                                    onclick="previewLesson(<?= $lesson->id ?>, '<?= esc($lesson->title) ?>')"
                                                    title="Preview Lesson">
                                                <i class="fas fa-play"></i>
                                            </button>
                                            <a href="<?= base_url('admin/lessons/' . $lesson->id . '/view') ?>" 
                                               class="btn btn-outline-info"
                                               title="View Details">
                                                <i class="fas fa-eye"></i>
                                            </a>
                                            <button type="button" class="btn btn-outline-secondary" 
                                                    onclick="showLessonInfo(<?= $lesson->id ?>)"
                                                    title="Lesson Info">
                                                <i class="fas fa-info-circle"></i>
                                            </button>
                                        </div>
                                    </td>
                                </tr>
                            <?php endforeach; ?>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
        
        <!-- Pagination -->
        <?php if (isset($pager) && $total > 50): ?>
            <div class="d-flex justify-content-center mt-4">
                <nav aria-label="Lessons pagination">
                    <?= $pager ?>
                </nav>
            </div>
        <?php endif; ?>
    <?php endif; ?>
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

<!-- Lesson Info Modal -->
<div class="modal fade" id="lessonInfoModal" tabindex="-1">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title">Lesson Information</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <div class="modal-body">
                <div id="lessonInfo">
                    <p class="text-muted">Loading lesson information...</p>
                </div>
            </div>
        </div>
    </div>
</div>

<script>
function previewLesson(lessonId, lessonTitle) {
    // Update modal title
    document.querySelector('#previewModal .modal-title').textContent = 'Preview: ' + lessonTitle;
    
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

function showLessonInfo(lessonId) {
    // This would load detailed lesson information
    // For now, just show the modal
    $('#lessonInfoModal').modal('show');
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