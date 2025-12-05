<?= $this->extend('layout/main') ?>

<?= $this->section('content') ?>

<div class="container-fluid py-4">
    <!-- Course Header -->
    <div class="row mb-4">
        <div class="col-lg-8">
            <div class="d-flex align-items-center mb-3">
                <a href="<?= base_url('student/my-courses') ?>" class="btn btn-outline-secondary btn-sm me-3">
                    <i class="fas fa-arrow-left me-1"></i>Back to My Courses
                </a>
                <h1 class="h3 fw-bold mb-0"><?= esc($course->title) ?></h1>
            </div>
            <p class="text-muted mb-2">by <?= esc($course->instructor_name) ?></p>
            <p class="text-muted mb-0"><?= esc($course->description) ?></p>
        </div>
        <div class="col-lg-4">
            <div class="card border-0 shadow-sm">
                <div class="card-body text-center">
                    <div class="mb-3">
                        <div class="progress" style="height: 8px;">
                            <div class="progress-bar bg-success" style="width: <?= $progressPercentage ?>%"></div>
                        </div>
                        <small class="text-muted"><?= $progressPercentage ?>% Complete</small>
                    </div>
                    <div class="row text-center">
                        <div class="col-4">
                            <div class="fw-bold"><?= count($lessons) ?></div>
                            <small class="text-muted">Lessons</small>
                        </div>
                        <div class="col-4">
                            <div class="fw-bold"><?= count($progress) ?></div>
                            <small class="text-muted">Completed</small>
                        </div>
                        <div class="col-4">
                            <div class="fw-bold"><?= count($lessons) - count($progress) ?></div>
                            <small class="text-muted">Remaining</small>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <div class="row">
        <!-- Course Content -->
        <div class="col-lg-8">
            <!-- Course Overview -->
            <div class="card border-0 shadow-sm mb-4">
                <div class="card-header bg-transparent border-0">
                    <h5 class="fw-bold mb-0">Course Overview</h5>
                </div>
                <div class="card-body">
                    <div class="row">
                        <div class="col-md-6 mb-3">
                            <small class="text-muted d-block">Category</small>
                            <span class="fw-semibold"><?= esc($course->category_name ?? 'General') ?></span>
                        </div>
                        <div class="col-md-6 mb-3">
                            <small class="text-muted d-block">Level</small>
                            <span class="fw-semibold">Beginner</span>
                        </div>
                        <div class="col-md-6 mb-3">
                            <small class="text-muted d-block">Duration</small>
                            <span class="fw-semibold">6 hours</span>
                        </div>
                        <div class="col-md-6 mb-3">
                            <small class="text-muted d-block">Enrolled</small>
                            <span class="fw-semibold"><?= date('M d, Y', strtotime($enrollment->enrolled_at)) ?></span>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Course Lessons -->
            <div class="card border-0 shadow-sm">
                <div class="card-header bg-transparent border-0">
                    <h5 class="fw-bold mb-0">Course Content</h5>
                </div>
                <div class="card-body p-0">
                    <?php if (empty($lessons)): ?>
                        <div class="text-center py-5">
                            <i class="fas fa-book-open fa-3x text-muted mb-3"></i>
                            <h6 class="text-muted">No lessons available yet</h6>
                            <p class="text-muted">The instructor is working on adding course content.</p>
                        </div>
                    <?php else: ?>
                        <div class="list-group list-group-flush">
                            <?php foreach ($lessons as $index => $lesson): ?>
                                <?php 
                                $isCompleted = false;
                                $isStarted = false;
                                foreach ($progress as $prog) {
                                    if ($prog->lesson_id == $lesson->id) {
                                        if ($prog->status === 'completed') {
                                            $isCompleted = true;
                                        } elseif ($prog->status === 'started') {
                                            $isStarted = true;
                                        }
                                    }
                                }
                                ?>
                                <div class="list-group-item border-0 d-flex align-items-center">
                                    <div class="flex-shrink-0 me-3">
                                        <?php if ($isCompleted): ?>
                                            <div class="bg-success rounded-circle d-flex align-items-center justify-content-center" style="width: 32px; height: 32px;">
                                                <i class="fas fa-check text-white fa-sm"></i>
                                            </div>
                                        <?php elseif ($isStarted): ?>
                                            <div class="bg-warning rounded-circle d-flex align-items-center justify-content-center" style="width: 32px; height: 32px;">
                                                <i class="fas fa-play text-white fa-sm"></i>
                                            </div>
                                        <?php else: ?>
                                            <div class="bg-light rounded-circle d-flex align-items-center justify-content-center" style="width: 32px; height: 32px;">
                                                <span class="text-muted fw-bold"><?= $index + 1 ?></span>
                                            </div>
                                        <?php endif; ?>
                                    </div>
                                    <div class="flex-grow-1">
                                        <h6 class="fw-semibold mb-1"><?= esc($lesson->title) ?></h6>
                                        <small class="text-muted"><?= $lesson->duration ?? '10 min' ?></small>
                                    </div>
                                    <div class="flex-shrink-0">
                                        <a href="<?= base_url('student/lesson/' . $lesson->id) ?>" 
                                           class="btn btn-sm <?= $isCompleted ? 'btn-success' : ($isStarted ? 'btn-warning' : 'btn-primary') ?>">
                                            <?php if ($isCompleted): ?>
                                                <i class="fas fa-check me-1"></i>Completed
                                            <?php elseif ($isStarted): ?>
                                                <i class="fas fa-play me-1"></i>Continue
                                            <?php else: ?>
                                                <i class="fas fa-play me-1"></i>Start
                                            <?php endif; ?>
                                        </a>
                                    </div>
                                </div>
                            <?php endforeach; ?>
                        </div>
                    <?php endif; ?>
                </div>
            </div>
        </div>

        <!-- Course Sidebar -->
        <div class="col-lg-4">
            <!-- Course Info -->
            <div class="card border-0 shadow-sm mb-4">
                <div class="card-body">
                    <h6 class="fw-bold mb-3">Course Information</h6>
                    <ul class="list-unstyled mb-0">
                        <li class="mb-2">
                            <i class="fas fa-clock text-muted me-2"></i>
                            <small class="text-muted">Last accessed: <?= date('M d, Y', strtotime($enrollment->enrolled_at)) ?></small>
                        </li>
                        <li class="mb-2">
                            <i class="fas fa-calendar text-muted me-2"></i>
                            <small class="text-muted">Enrolled: <?= date('M d, Y', strtotime($enrollment->enrolled_at)) ?></small>
                        </li>
                        <li class="mb-2">
                            <i class="fas fa-certificate text-muted me-2"></i>
                            <small class="text-muted">Certificate available upon completion</small>
                        </li>
                        <li>
                            <i class="fas fa-download text-muted me-2"></i>
                            <small class="text-muted">Downloadable resources available</small>
                        </li>
                    </ul>
                </div>
            </div>

            <!-- Learning Path -->
            <div class="card border-0 shadow-sm mb-4">
                <div class="card-body">
                    <h6 class="fw-bold mb-3">Your Learning Path</h6>
                    <div class="mb-3">
                        <div class="d-flex justify-content-between align-items-center mb-1">
                            <small class="text-muted">Progress</small>
                            <small class="fw-semibold"><?= $progressPercentage ?>%</small>
                        </div>
                        <div class="progress" style="height: 6px;">
                            <div class="progress-bar bg-success" style="width: <?= $progressPercentage ?>%"></div>
                        </div>
                    </div>
                    <div class="row text-center">
                        <div class="col-6">
                            <div class="fw-bold text-success"><?= count($progress) ?></div>
                            <small class="text-muted">Completed</small>
                        </div>
                        <div class="col-6">
                            <div class="fw-bold text-primary"><?= count($lessons) - count($progress) ?></div>
                            <small class="text-muted">Remaining</small>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Quick Actions -->
            <div class="card border-0 shadow-sm">
                <div class="card-body">
                    <h6 class="fw-bold mb-3">Quick Actions</h6>
                    <div class="d-grid gap-2">
                        <a href="<?= base_url('student/certificates') ?>" class="btn btn-outline-primary btn-sm">
                            <i class="fas fa-certificate me-2"></i>View Certificates
                        </a>
                        <a href="<?= base_url('student/profile') ?>" class="btn btn-outline-secondary btn-sm">
                            <i class="fas fa-user me-2"></i>My Profile
                        </a>
                        <a href="<?= base_url('courses') ?>" class="btn btn-outline-success btn-sm">
                            <i class="fas fa-search me-2"></i>Browse More Courses
                        </a>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<?= $this->endSection() ?> 