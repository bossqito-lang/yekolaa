<?= $this->extend('layout/main') ?>

<?= $this->section('content') ?>

<div class="container-fluid py-4">
    <!-- Page Header -->
    <div class="d-flex justify-content-between align-items-center mb-4">
        <div>
            <h1 class="h3 fw-bold mb-1">My Courses</h1>
            <p class="text-muted mb-0">Track your learning progress and continue where you left off</p>
        </div>
        <a href="<?= base_url('courses') ?>" class="btn btn-primary">
            <i class="fas fa-plus me-2"></i>Find More Courses
        </a>
    </div>

    <?php if (session()->getFlashdata('success')): ?>
        <div class="alert alert-success alert-dismissible fade show" role="alert">
            <i class="fas fa-check-circle me-2"></i>
            <?= session()->getFlashdata('success') ?>
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
    <?php endif; ?>

    <?php if (session()->getFlashdata('error')): ?>
        <div class="alert alert-danger alert-dismissible fade show" role="alert">
            <i class="fas fa-exclamation-triangle me-2"></i>
            <?= session()->getFlashdata('error') ?>
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
    <?php endif; ?>

    <!-- Courses Grid -->
    <div class="row">
        <?php if (empty($courses)): ?>
            <div class="col-12">
                <div class="card border-0 shadow-sm">
                    <div class="card-body text-center py-5">
                        <i class="fas fa-book-open fa-3x text-muted mb-3"></i>
                        <h5 class="text-muted">No courses enrolled yet</h5>
                        <p class="text-muted mb-4">Start your learning journey by enrolling in your first course.</p>
                        <a href="<?= base_url('courses') ?>" class="btn btn-primary">
                            <i class="fas fa-search me-2"></i>Browse Courses
                        </a>
                    </div>
                </div>
            </div>
        <?php else: ?>
            <?php foreach ($courses as $course): ?>
                <div class="col-lg-4 col-md-6 mb-4">
                    <div class="card border-0 shadow-sm h-100">
                        <img src="<?= $course->thumbnail ?: 'https://via.placeholder.com/300x200/6c757d/ffffff?text=No+Image' ?>" 
                             class="card-img-top" alt="<?= esc($course->title) ?>" style="height: 200px; object-fit: cover;">
                        
                        <div class="card-body d-flex flex-column">
                            <div class="mb-3">
                                <h5 class="card-title fw-bold"><?= esc($course->title) ?></h5>
                                <p class="text-muted mb-2">by <?= esc($course->instructor_name) ?></p>
                                
                                <!-- Progress Bar -->
                                <div class="mb-3">
                                    <div class="d-flex justify-content-between align-items-center mb-2">
                                        <small class="text-muted">Progress</small>
                                        <small class="fw-semibold"><?= $course->progress ?>%</small>
                                    </div>
                                    <div class="progress" style="height: 6px;">
                                        <div class="progress-bar bg-success" style="width: <?= $course->progress ?>%"></div>
                                    </div>
                                </div>
                            </div>
                            
                            <div class="mt-auto">
                                <div class="d-flex gap-2">
                                    <a href="<?= base_url('student/course/' . $course->id) ?>" 
                                       class="btn btn-primary btn-sm flex-fill">
                                        <i class="fas fa-play me-1"></i>Continue Learning
                                    </a>
                                    <button class="btn btn-outline-secondary btn-sm" onclick="shareEnrolledCourse('<?= esc($course->title) ?>', '<?= esc(substr($course->description ?? '', 0, 100)) ?>', '<?= base_url('courses/' . ($course->slug ?? $course->id)) ?>', '<?= esc($course->instructor_name ?? '') ?>', '<?= $course->price == 0 ? "Free" : "$" . number_format($course->price, 2) ?>')" title="Share Course">
                                        <i class="fas fa-share"></i>
                                    </button>
                                    <a href="<?= base_url('student/certificates') ?>" 
                                       class="btn btn-outline-success btn-sm">
                                        <i class="fas fa-certificate"></i>
                                    </a>
                                </div>
                            </div>
                        </div>
                        
                        <div class="card-footer bg-transparent border-0">
                            <div class="row text-center">
                                <div class="col-4">
                                    <small class="text-muted d-block">Lessons</small>
                                    <span class="fw-semibold"><?= $course->total_lessons ?? 24 ?></span>
                                </div>
                                <div class="col-4">
                                    <small class="text-muted d-block">Duration</small>
                                    <span class="fw-semibold"><?= $course->duration ?? '6h 30m' ?></span>
                                </div>
                                <div class="col-4">
                                    <small class="text-muted d-block">Rating</small>
                                    <span class="fw-semibold"><?= $course->rating ?? '4.8' ?> ⭐</span>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            <?php endforeach; ?>
        <?php endif; ?>
    </div>

    <!-- Learning Statistics -->
    <?php if (!empty($courses)): ?>
        <div class="row mt-5">
            <div class="col-12">
                <div class="card border-0 shadow-sm">
                    <div class="card-header bg-transparent border-0">
                        <h5 class="fw-bold mb-0">Learning Statistics</h5>
                    </div>
                    <div class="card-body">
                        <div class="row">
                            <div class="col-md-3 mb-3">
                                <div class="text-center">
                                    <div class="bg-primary bg-opacity-10 rounded-circle d-inline-flex align-items-center justify-content-center mb-3" style="width: 80px; height: 80px;">
                                        <i class="fas fa-book fa-2x text-primary"></i>
                                    </div>
                                    <h4 class="fw-bold mb-1"><?= count($courses) ?></h4>
                                    <p class="text-muted mb-0">Enrolled Courses</p>
                                </div>
                            </div>
                            <div class="col-md-3 mb-3">
                                <div class="text-center">
                                    <div class="bg-success bg-opacity-10 rounded-circle d-inline-flex align-items-center justify-content-center mb-3" style="width: 80px; height: 80px;">
                                        <i class="fas fa-check-circle fa-2x text-success"></i>
                                    </div>
                                    <h4 class="fw-bold mb-1"><?= $completedCourses ?? 1 ?></h4>
                                    <p class="text-muted mb-0">Completed</p>
                                </div>
                            </div>
                            <div class="col-md-3 mb-3">
                                <div class="text-center">
                                    <div class="bg-warning bg-opacity-10 rounded-circle d-inline-flex align-items-center justify-content-center mb-3" style="width: 80px; height: 80px;">
                                        <i class="fas fa-clock fa-2x text-warning"></i>
                                    </div>
                                    <h4 class="fw-bold mb-1"><?= $totalHours ?? 15 ?></h4>
                                    <p class="text-muted mb-0">Hours Learned</p>
                                </div>
                            </div>
                            <div class="col-md-3 mb-3">
                                <div class="text-center">
                                    <div class="bg-info bg-opacity-10 rounded-circle d-inline-flex align-items-center justify-content-center mb-3" style="width: 80px; height: 80px;">
                                        <i class="fas fa-certificate fa-2x text-info"></i>
                                    </div>
                                    <h4 class="fw-bold mb-1"><?= $certificates ?? 1 ?></h4>
                                    <p class="text-muted mb-0">Certificates</p>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    <?php endif; ?>
</div>

<script>
// Share enrolled course functionality
function shareEnrolledCourse(title, description, url, instructor, price) {
    const courseData = {
        title: title,
        description: description,
        url: url,
        instructor: instructor,
        price: price
    };

    // Try native sharing first (mobile devices)
    if (navigator.share) {
        navigator.share({
            title: courseData.title,
            text: `I'm learning this amazing course: ${courseData.title} by ${courseData.instructor} - ${courseData.price}. Check it out!`,
            url: courseData.url
        }).then(() => {
            showToast('Course shared successfully!', 'success');
        }).catch((error) => {
            console.log('Error sharing:', error);
            // Fallback to copy link
            copyCourseLink(courseData.url);
        });
    } else {
        // Fallback: copy link to clipboard
        copyCourseLink(courseData.url);
    }
}

// Copy course link to clipboard
function copyCourseLink(url) {
    navigator.clipboard.writeText(url).then(function() {
        showToast('Course link copied to clipboard!', 'success');
    }).catch(function(err) {
        console.error('Could not copy text: ', err);
        showToast('Failed to copy link', 'error');
    });
}

// Show toast notification
function showToast(message, type = 'info') {
    // Create toast element
    const toastHtml = `
        <div class="toast align-items-center text-white bg-${type === 'success' ? 'success' : type === 'error' ? 'danger' : 'info'} border-0" role="alert" aria-live="assertive" aria-atomic="true">
            <div class="d-flex">
                <div class="toast-body">
                    ${message}
                </div>
                <button type="button" class="btn-close btn-close-white me-2 m-auto" data-bs-dismiss="toast" aria-label="Close"></button>
            </div>
        </div>
    `;
    
    // Add toast to page
    const toastContainer = document.getElementById('toastContainer') || createToastContainer();
    toastContainer.insertAdjacentHTML('beforeend', toastHtml);
    
    // Show the last added toast
    const toasts = toastContainer.querySelectorAll('.toast');
    const lastToast = toasts[toasts.length - 1];
    const bsToast = new bootstrap.Toast(lastToast);
    bsToast.show();
    
    // Remove toast after it's hidden
    lastToast.addEventListener('hidden.bs.toast', function() {
        lastToast.remove();
    });
}

// Create toast container if it doesn't exist
function createToastContainer() {
    const container = document.createElement('div');
    container.id = 'toastContainer';
    container.className = 'toast-container position-fixed top-0 end-0 p-3';
    container.style.zIndex = '9999';
    document.body.appendChild(container);
    return container;
}
</script>

<?= $this->endSection() ?> 