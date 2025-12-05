<?= $this->extend('layout/main') ?>

<?= $this->section('content') ?>

<div class="container-fluid py-4">
    <div class="row">
        <!-- Sidebar -->
        <div class="col-lg-3 col-md-4 mb-4">
            <div class="card shadow-sm">
                <div class="card-body text-center">
                    <div class="mb-3">
                        <img src="https://via.placeholder.com/100x100/a435f0/ffffff?text=<?= substr($currentUser->name ?? 'S', 0, 1) ?>" 
                             alt="Profile" class="rounded-circle" style="width: 80px; height: 80px; object-fit: cover;">
                    </div>
                    <h5 class="fw-bold mb-1"><?= esc($currentUser->name ?? 'Student') ?></h5>
                    <p class="text-muted mb-3">Student</p>
                    
                    <div class="d-grid gap-2">
                        <a href="<?= base_url('profile') ?>" class="btn btn-outline-primary btn-sm">
                            <i class="fas fa-user me-2"></i>Edit Profile
                        </a>
                        <a href="<?= base_url('my-courses') ?>" class="btn btn-outline-secondary btn-sm">
                            <i class="fas fa-book me-2"></i>My Courses
                        </a>
                        <a href="<?= base_url('certificates') ?>" class="btn btn-outline-success btn-sm">
                            <i class="fas fa-certificate me-2"></i>Certificates
                        </a>
                    </div>
                </div>
            </div>
        </div>

        <!-- Main Content -->
        <div class="col-lg-9 col-md-8">
            <!-- Welcome Section -->
            <div class="d-flex justify-content-between align-items-center mb-4">
                <div>
                    <h2 class="fw-bold mb-1">Welcome back, <?= esc(explode(' ', $currentUser->name ?? 'Student')[0]) ?>!</h2>
                    <p class="text-muted mb-0">Continue your learning journey</p>
                </div>
                <a href="<?= base_url('courses') ?>" class="btn btn-primary">
                    <i class="fas fa-plus me-2"></i>Find Courses
                </a>
            </div>

            <!-- Statistics Cards -->
            <div class="row mb-4">
                <div class="col-lg-3 col-md-6 mb-3">
                    <div class="card border-0 shadow-sm h-100">
                        <div class="card-body">
                            <div class="d-flex align-items-center">
                                <div class="flex-shrink-0">
                                    <div class="bg-primary bg-opacity-10 rounded-circle p-3">
                                        <i class="fas fa-book fa-2x text-primary"></i>
                                    </div>
                                </div>
                                <div class="flex-grow-1 ms-3">
                                    <h3 class="fw-bold mb-1"><?= $stats['enrolled_courses'] ?></h3>
                                    <p class="text-muted mb-0">Enrolled Courses</p>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="col-lg-3 col-md-6 mb-3">
                    <div class="card border-0 shadow-sm h-100">
                        <div class="card-body">
                            <div class="d-flex align-items-center">
                                <div class="flex-shrink-0">
                                    <div class="bg-success bg-opacity-10 rounded-circle p-3">
                                        <i class="fas fa-check-circle fa-2x text-success"></i>
                                    </div>
                                </div>
                                <div class="flex-grow-1 ms-3">
                                    <h3 class="fw-bold mb-1"><?= $stats['completed_courses'] ?></h3>
                                    <p class="text-muted mb-0">Completed</p>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="col-lg-3 col-md-6 mb-3">
                    <div class="card border-0 shadow-sm h-100">
                        <div class="card-body">
                            <div class="d-flex align-items-center">
                                <div class="flex-shrink-0">
                                    <div class="bg-warning bg-opacity-10 rounded-circle p-3">
                                        <i class="fas fa-play-circle fa-2x text-warning"></i>
                                    </div>
                                </div>
                                <div class="flex-grow-1 ms-3">
                                    <h3 class="fw-bold mb-1"><?= $stats['total_lessons_watched'] ?></h3>
                                    <p class="text-muted mb-0">Lessons Watched</p>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="col-lg-3 col-md-6 mb-3">
                    <div class="card border-0 shadow-sm h-100">
                        <div class="card-body">
                            <div class="d-flex align-items-center">
                                <div class="flex-shrink-0">
                                    <div class="bg-info bg-opacity-10 rounded-circle p-3">
                                        <i class="fas fa-certificate fa-2x text-info"></i>
                                    </div>
                                </div>
                                <div class="flex-grow-1 ms-3">
                                    <h3 class="fw-bold mb-1"><?= $stats['certificates_earned'] ?></h3>
                                    <p class="text-muted mb-0">Certificates</p>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <div class="row">
                <!-- Recent Enrollments -->
                <div class="col-lg-8 mb-4">
                    <div class="card border-0 shadow-sm">
                        <div class="card-header bg-transparent border-0">
                            <div class="d-flex justify-content-between align-items-center">
                                <h5 class="fw-bold mb-0">Recent Enrollments</h5>
                                <a href="<?= base_url('my-courses') ?>" class="btn btn-sm btn-outline-primary">View All</a>
                            </div>
                        </div>
                        <div class="card-body">
                            <?php if (!empty($recentEnrollments)): ?>
                                <div class="row">
                                    <?php foreach ($recentEnrollments as $enrollment): ?>
                                        <div class="col-md-6 mb-3">
                                            <div class="card border h-100">
                                                <img src="<?= $enrollment->thumbnail ?: 'https://via.placeholder.com/300x200/a435f0/ffffff?text=Course' ?>" 
                                                     class="card-img-top" alt="<?= esc($enrollment->course_title) ?>" 
                                                     style="height: 120px; object-fit: cover;">
                                                <div class="card-body">
                                                    <h6 class="card-title fw-semibold"><?= esc($enrollment->course_title) ?></h6>
                                                    <p class="text-muted small mb-2">by <?= esc($enrollment->instructor_name) ?></p>
                                                    <div class="d-flex justify-content-between align-items-center">
                                                        <span class="badge bg-<?= $enrollment->status === 'completed' ? 'success' : 'primary' ?>">
                                                            <?= ucfirst($enrollment->status) ?>
                                                        </span>
                                                        <a href="<?= base_url('course/' . $enrollment->course_id) ?>" class="btn btn-sm btn-outline-primary">
                                                            Continue
                                                        </a>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                    <?php endforeach; ?>
                                </div>
                            <?php else: ?>
                                <div class="text-center py-4">
                                    <i class="fas fa-book fa-3x text-muted mb-3"></i>
                                    <h6 class="text-muted">No enrollments yet</h6>
                                    <p class="text-muted">Start your learning journey by enrolling in a course</p>
                                    <a href="<?= base_url('courses') ?>" class="btn btn-primary">Browse Courses</a>
                                </div>
                            <?php endif; ?>
                        </div>
                    </div>
                </div>

                <!-- Recommended Courses -->
                <div class="col-lg-4 mb-4">
                    <div class="card border-0 shadow-sm">
                        <div class="card-header bg-transparent border-0">
                            <h5 class="fw-bold mb-0">Recommended for You</h5>
                        </div>
                        <div class="card-body">
                            <?php if (!empty($recommendedCourses)): ?>
                                <?php foreach ($recommendedCourses as $course): ?>
                                    <div class="d-flex mb-3">
                                        <img src="<?= $course->thumbnail ?: 'https://via.placeholder.com/80x60/a435f0/ffffff?text=Course' ?>" 
                                             alt="<?= esc($course->title) ?>" 
                                             class="rounded me-3" style="width: 80px; height: 60px; object-fit: cover;">
                                        <div class="flex-grow-1">
                                            <h6 class="fw-semibold mb-1"><?= esc($course->title) ?></h6>
                                            <p class="text-muted small mb-1">by <?= esc($course->instructor_name) ?></p>
                                            <div class="d-flex align-items-center">
                                                <div class="course-rating me-2">
                                                    <i class="fas fa-star fa-xs"></i>
                                                    <i class="fas fa-star fa-xs"></i>
                                                    <i class="fas fa-star fa-xs"></i>
                                                    <i class="fas fa-star fa-xs"></i>
                                                    <i class="fas fa-star fa-xs"></i>
                                                </div>
                                                <small class="text-muted">(<?= $course->enrollment_count ?> students)</small>
                                            </div>
                                        </div>
                                    </div>
                                <?php endforeach; ?>
                                <div class="text-center">
                                    <a href="<?= base_url('courses') ?>" class="btn btn-outline-primary btn-sm">View More</a>
                                </div>
                            <?php else: ?>
                                <div class="text-center py-3">
                                    <i class="fas fa-lightbulb fa-2x text-muted mb-2"></i>
                                    <p class="text-muted small">Complete a course to get personalized recommendations</p>
                                </div>
                            <?php endif; ?>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Learning Progress -->
            <div class="row">
                <div class="col-12">
                    <div class="card border-0 shadow-sm">
                        <div class="card-header bg-transparent border-0">
                            <h5 class="fw-bold mb-0">Learning Progress</h5>
                        </div>
                        <div class="card-body">
                            <div class="row">
                                <div class="col-md-6 mb-3">
                                    <div class="d-flex justify-content-between align-items-center mb-2">
                                        <span class="fw-semibold">Course Completion</span>
                                        <span class="text-muted"><?= $stats['completed_courses'] ?>/<?= $stats['enrolled_courses'] ?></span>
                                    </div>
                                    <div class="progress" style="height: 8px;">
                                        <div class="progress-bar bg-success" style="width: <?= $stats['enrolled_courses'] > 0 ? ($stats['completed_courses'] / $stats['enrolled_courses']) * 100 : 0 ?>%"></div>
                                    </div>
                                </div>
                                <div class="col-md-6 mb-3">
                                    <div class="d-flex justify-content-between align-items-center mb-2">
                                        <span class="fw-semibold">Learning Streak</span>
                                        <span class="text-muted">7 days</span>
                                    </div>
                                    <div class="progress" style="height: 8px;">
                                        <div class="progress-bar bg-warning" style="width: 70%"></div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<style>
.card {
    transition: transform 0.2s, box-shadow 0.2s;
}

.card:hover {
    transform: translateY(-2px);
    box-shadow: 0 8px 25px rgba(0,0,0,0.1) !important;
}

.progress {
    border-radius: 10px;
}

.progress-bar {
    border-radius: 10px;
}

.course-rating {
    color: var(--warning-color);
}
</style>

<?= $this->endSection() ?> 