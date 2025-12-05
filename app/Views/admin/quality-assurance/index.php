<?= $this->extend('layout/main') ?>

<?= $this->section('content') ?>

<div class="container-fluid py-4">
    <!-- QA Administrator Access Notice -->
    <div class="alert alert-info alert-dismissible fade show mb-4" role="alert">
        <i class="fas fa-shield-alt me-2"></i>
        <strong>QA Administrator Access:</strong> You have restricted access to Quality Assurance features only. 
        <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
    </div>

    <!-- Page Header -->
    <div class="d-flex justify-content-between align-items-center mb-4">
        <div>
            <h1 class="h3 fw-bold mb-1">Quality Assurance Dashboard</h1>
            <p class="text-muted mb-0">Monitor and manage platform quality standards</p>
        </div>
        <div class="d-flex gap-2">
            <a href="<?= base_url('admin/quality-assurance/course-reviews') ?>" class="btn btn-primary">
                <i class="fas fa-clipboard-check me-2"></i>Course Reviews
            </a>
            <a href="<?= base_url('admin/quality-assurance/testing-reports') ?>" class="btn btn-outline-primary">
                <i class="fas fa-bug me-2"></i>Testing Reports
            </a>
            <a href="<?= base_url('admin/quality-assurance/user-feedback') ?>" class="btn btn-outline-success">
                <i class="fas fa-comments me-2"></i>User Feedback
            </a>
        </div>
    </div>

    <!-- Statistics Cards -->
    <div class="row mb-4">
        <!-- Course Reviews -->
        <div class="col-lg-3 col-md-6 mb-3">
            <div class="card border-0 shadow-sm">
                <div class="card-body">
                    <div class="d-flex align-items-center">
                        <div class="flex-shrink-0">
                            <div class="bg-primary bg-opacity-10 rounded-circle p-3">
                                <i class="fas fa-clipboard-check text-primary fa-2x"></i>
                            </div>
                        </div>
                        <div class="flex-grow-1 ms-3">
                            <h6 class="card-title text-muted mb-1">Course Reviews</h6>
                            <h4 class="mb-0 fw-bold"><?= $qaStats['reviews']['total'] ?></h4>
                            <small class="text-success">
                                <?= $qaStats['reviews']['approved'] ?> approved
                            </small>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Testing Reports -->
        <div class="col-lg-3 col-md-6 mb-3">
            <div class="card border-0 shadow-sm">
                <div class="card-body">
                    <div class="d-flex align-items-center">
                        <div class="flex-shrink-0">
                            <div class="bg-success bg-opacity-10 rounded-circle p-3">
                                <i class="fas fa-bug text-success fa-2x"></i>
                            </div>
                        </div>
                        <div class="flex-grow-1 ms-3">
                            <h6 class="card-title text-muted mb-1">Test Pass Rate</h6>
                            <h4 class="mb-0 fw-bold"><?= number_format($qaStats['tests']['pass_rate'], 1) ?>%</h4>
                            <small class="text-muted">
                                <?= $qaStats['tests']['passed'] ?>/<?= $qaStats['tests']['total'] ?> passed
                            </small>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- User Feedback -->
        <div class="col-lg-3 col-md-6 mb-3">
            <div class="card border-0 shadow-sm">
                <div class="card-body">
                    <div class="d-flex align-items-center">
                        <div class="flex-shrink-0">
                            <div class="bg-warning bg-opacity-10 rounded-circle p-3">
                                <i class="fas fa-comments text-warning fa-2x"></i>
                            </div>
                        </div>
                        <div class="flex-grow-1 ms-3">
                            <h6 class="card-title text-muted mb-1">Open Feedback</h6>
                            <h4 class="mb-0 fw-bold"><?= $qaStats['feedback']['open'] ?></h4>
                            <small class="text-warning">
                                <?= $qaStats['feedback']['resolved'] ?> resolved
                            </small>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Average Course Score -->
        <div class="col-lg-3 col-md-6 mb-3">
            <div class="card border-0 shadow-sm">
                <div class="card-body">
                    <div class="d-flex align-items-center">
                        <div class="flex-shrink-0">
                            <div class="bg-info bg-opacity-10 rounded-circle p-3">
                                <i class="fas fa-star text-info fa-2x"></i>
                            </div>
                        </div>
                        <div class="flex-grow-1 ms-3">
                            <h6 class="card-title text-muted mb-1">Avg Course Score</h6>
                            <h4 class="mb-0 fw-bold"><?= number_format($qaStats['avg_course_score'], 1) ?>/10</h4>
                            <small class="text-info">
                                Quality rating
                            </small>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Quick Actions -->
    <div class="row mb-4">
        <div class="col-12">
            <div class="card border-0 shadow-sm">
                <div class="card-header bg-transparent border-0">
                    <h5 class="mb-0">Quick Actions</h5>
                </div>
                <div class="card-body">
                    <div class="row">
                        <div class="col-md-3 mb-3">
                            <a href="<?= base_url('admin/quality-assurance/testing-reports/create') ?>" class="btn btn-outline-primary w-100">
                                <i class="fas fa-plus me-2"></i>Create Test Report
                            </a>
                        </div>
                        <div class="col-md-3 mb-3">
                            <a href="<?= base_url('admin/courses') ?>?status=pending" class="btn btn-outline-success w-100">
                                <i class="fas fa-eye me-2"></i>Review Pending Courses
                            </a>
                        </div>
                        <div class="col-md-3 mb-3">
                            <a href="<?= base_url('admin/quality-assurance/quality-metrics') ?>" class="btn btn-outline-info w-100">
                                <i class="fas fa-chart-line me-2"></i>View Quality Metrics
                            </a>
                        </div>
                        <div class="col-md-3 mb-3">
                            <a href="<?= base_url('admin/quality-assurance/quality-standards') ?>" class="btn btn-outline-secondary w-100">
                                <i class="fas fa-cog me-2"></i>Quality Standards
                            </a>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Recent Activities -->
    <div class="row">
        <!-- Recent Course Reviews -->
        <div class="col-lg-6 mb-4">
            <div class="card border-0 shadow-sm">
                <div class="card-header bg-transparent border-0 d-flex justify-content-between align-items-center">
                    <h5 class="mb-0">Recent Course Reviews</h5>
                    <a href="<?= base_url('admin/quality-assurance/course-reviews') ?>" class="btn btn-sm btn-outline-primary">View All</a>
                </div>
                <div class="card-body">
                    <?php if (empty($recentReviews)): ?>
                        <p class="text-muted text-center py-3">No recent reviews</p>
                    <?php else: ?>
                        <?php foreach ($recentReviews as $review): ?>
                            <div class="d-flex align-items-center mb-3">
                                <div class="flex-shrink-0">
                                    <div class="bg-light rounded-circle p-2">
                                        <i class="fas fa-clipboard-check text-primary"></i>
                                    </div>
                                </div>
                                <div class="flex-grow-1 ms-3">
                                    <h6 class="mb-1"><?= esc($review->course_title) ?></h6>
                                    <p class="mb-1 text-muted small">
                                        Reviewed by <?= esc($review->reviewer_name) ?> • 
                                        Score: <?= number_format($review->overall_score, 1) ?>/10
                                    </p>
                                    <span class="badge bg-<?= $review->status === 'approved' ? 'success' : ($review->status === 'rejected' ? 'danger' : 'warning') ?>">
                                        <?= ucfirst($review->status) ?>
                                    </span>
                                </div>
                                <div class="flex-shrink-0">
                                    <small class="text-muted">
                                        <?= date('M j', strtotime($review->created_at)) ?>
                                    </small>
                                </div>
                            </div>
                        <?php endforeach; ?>
                    <?php endif; ?>
                </div>
            </div>
        </div>

        <!-- Recent Testing Reports -->
        <div class="col-lg-6 mb-4">
            <div class="card border-0 shadow-sm">
                <div class="card-header bg-transparent border-0 d-flex justify-content-between align-items-center">
                    <h5 class="mb-0">Recent Testing Reports</h5>
                    <a href="<?= base_url('admin/quality-assurance/testing-reports') ?>" class="btn btn-sm btn-outline-primary">View All</a>
                </div>
                <div class="card-body">
                    <?php if (empty($recentTests)): ?>
                        <p class="text-muted text-center py-3">No recent test reports</p>
                    <?php else: ?>
                        <?php foreach ($recentTests as $test): ?>
                            <div class="d-flex align-items-center mb-3">
                                <div class="flex-shrink-0">
                                    <div class="bg-light rounded-circle p-2">
                                        <i class="fas fa-bug text-<?= $test->status === 'passed' ? 'success' : 'danger' ?>"></i>
                                    </div>
                                </div>
                                <div class="flex-grow-1 ms-3">
                                    <h6 class="mb-1"><?= esc($test->test_name) ?></h6>
                                    <p class="mb-1 text-muted small">
                                        <?= esc($test->tester_name) ?> • <?= ucfirst($test->test_type) ?>
                                    </p>
                                    <span class="badge bg-<?= $test->status === 'passed' ? 'success' : ($test->status === 'failed' ? 'danger' : 'warning') ?>">
                                        <?= ucfirst($test->status) ?>
                                    </span>
                                </div>
                                <div class="flex-shrink-0">
                                    <small class="text-muted">
                                        <?= date('M j', strtotime($test->created_at)) ?>
                                    </small>
                                </div>
                            </div>
                        <?php endforeach; ?>
                    <?php endif; ?>
                </div>
            </div>
        </div>
    </div>

    <!-- Pending Items -->
    <div class="row">
        <!-- Pending Reviews -->
        <div class="col-lg-6 mb-4">
            <div class="card border-0 shadow-sm">
                <div class="card-header bg-transparent border-0">
                    <h5 class="mb-0">Pending Course Reviews</h5>
                </div>
                <div class="card-body">
                    <?php if (empty($pendingReviews)): ?>
                        <p class="text-muted text-center py-3">No pending reviews</p>
                    <?php else: ?>
                        <?php foreach ($pendingReviews as $review): ?>
                            <div class="d-flex align-items-center mb-3">
                                <div class="flex-shrink-0">
                                    <div class="bg-warning bg-opacity-10 rounded-circle p-2">
                                        <i class="fas fa-clock text-warning"></i>
                                    </div>
                                </div>
                                <div class="flex-grow-1 ms-3">
                                    <h6 class="mb-1"><?= esc($review->course_title) ?></h6>
                                    <p class="mb-1 text-muted small">
                                        Reviewer: <?= esc($review->reviewer_name) ?>
                                    </p>
                                </div>
                                <div class="flex-shrink-0">
                                    <a href="<?= base_url('admin/quality-assurance/courses/' . $review->course_id . '/review') ?>" class="btn btn-sm btn-primary">
                                        Review
                                    </a>
                                </div>
                            </div>
                        <?php endforeach; ?>
                    <?php endif; ?>
                </div>
            </div>
        </div>

        <!-- Open Feedback -->
        <div class="col-lg-6 mb-4">
            <div class="card border-0 shadow-sm">
                <div class="card-header bg-transparent border-0">
                    <h5 class="mb-0">Open User Feedback</h5>
                </div>
                <div class="card-body">
                    <?php if (empty($openFeedback)): ?>
                        <p class="text-muted text-center py-3">No open feedback</p>
                    <?php else: ?>
                        <?php foreach ($openFeedback as $feedback): ?>
                            <div class="d-flex align-items-center mb-3">
                                <div class="flex-shrink-0">
                                    <div class="bg-danger bg-opacity-10 rounded-circle p-2">
                                        <i class="fas fa-exclamation-triangle text-danger"></i>
                                    </div>
                                </div>
                                <div class="flex-grow-1 ms-3">
                                    <h6 class="mb-1"><?= esc($feedback->subject) ?></h6>
                                    <p class="mb-1 text-muted small">
                                        <?= esc($feedback->user_name) ?> • <?= ucfirst($feedback->feedback_type) ?>
                                    </p>
                                    <span class="badge bg-<?= $feedback->severity === 'critical' ? 'danger' : ($feedback->severity === 'high' ? 'warning' : 'info') ?>">
                                        <?= ucfirst($feedback->severity) ?>
                                    </span>
                                </div>
                                <div class="flex-shrink-0">
                                    <a href="<?= base_url('admin/quality-assurance/user-feedback/' . $feedback->id) ?>" class="btn btn-sm btn-outline-primary">
                                        View
                                    </a>
                                </div>
                            </div>
                        <?php endforeach; ?>
                    <?php endif; ?>
                </div>
            </div>
        </div>
    </div>
</div>

<?= $this->endSection() ?>
