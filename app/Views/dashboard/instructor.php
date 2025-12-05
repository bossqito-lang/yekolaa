<?= $this->extend('layout/main') ?>

<?= $this->section('content') ?>

<div class="container-fluid py-4">
    <!-- Page Header -->
    <div class="d-flex justify-content-between align-items-center mb-4">
        <div>
            <h1 class="h3 fw-bold mb-1">Instructor Dashboard</h1>
            <p class="text-muted mb-0">Welcome back, <?= esc($currentUser->name ?? 'Instructor') ?>!</p>
        </div>
        <div class="d-flex gap-2">
            <a href="<?= base_url('instructor/courses/create') ?>" class="btn btn-primary">
                <i class="fas fa-plus me-2"></i>Create Course
            </a>
            <a href="<?= base_url('instructor/analytics') ?>" class="btn btn-outline-primary">
                <i class="fas fa-chart-line me-2"></i>Analytics
            </a>
        </div>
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
                            <h3 class="fw-bold mb-1"><?= number_format($stats['total_courses']) ?></h3>
                            <p class="text-muted mb-0">Total Courses</p>
                            <small class="text-success">
                                <i class="fas fa-check-circle me-1"></i>
                                <?= $stats['published_courses'] ?> published
                            </small>
                            <?php if ($stats['pending_courses'] > 0): ?>
                                <br><small class="text-warning">
                                    <i class="fas fa-clock me-1"></i>
                                    <?= $stats['pending_courses'] ?> pending
                                </small>
                            <?php endif; ?>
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
                                <i class="fas fa-users fa-2x text-success"></i>
                            </div>
                        </div>
                        <div class="flex-grow-1 ms-3">
                            <h3 class="fw-bold mb-1"><?= number_format($stats['total_students']) ?></h3>
                            <p class="text-muted mb-0">Total Students</p>
                            <small class="text-info">
                                <i class="fas fa-user-graduate me-1"></i>
                                Active enrollments
                            </small>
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
                                <i class="fas fa-dollar-sign fa-2x text-warning"></i>
                            </div>
                        </div>
                        <div class="flex-grow-1 ms-3">
                            <h3 class="fw-bold mb-1">$<?= number_format($stats['total_revenue']) ?></h3>
                            <p class="text-muted mb-0">Total Revenue</p>
                            <small class="text-success">
                                <i class="fas fa-chart-line me-1"></i>
                                $<?= number_format($stats['monthly_revenue']) ?> this month
                            </small>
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
                                <i class="fas fa-star fa-2x text-info"></i>
                            </div>
                        </div>
                        <div class="flex-grow-1 ms-3">
                            <h3 class="fw-bold mb-1"><?= number_format($stats['average_rating'], 1) ?></h3>
                            <p class="text-muted mb-0">Average Rating</p>
                            <small class="text-warning">
                                <i class="fas fa-star me-1"></i>
                                Student feedback
                            </small>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Charts Row -->
    <div class="row mb-4">
        <!-- Revenue Chart -->
        <div class="col-lg-6 mb-4">
            <div class="card border-0 shadow-sm">
                <div class="card-header bg-transparent border-0">
                    <h5 class="fw-bold mb-0">Revenue Analytics (Last 6 Months)</h5>
                </div>
                <div class="card-body">
                    <canvas id="revenueChart" height="100"></canvas>
                </div>
            </div>
        </div>

        <!-- Enrollment Chart -->
        <div class="col-lg-6 mb-4">
            <div class="card border-0 shadow-sm">
                <div class="card-header bg-transparent border-0">
                    <h5 class="fw-bold mb-0">Enrollment Trends</h5>
                </div>
                <div class="card-body">
                    <canvas id="enrollmentChart" height="100"></canvas>
                </div>
            </div>
        </div>
    </div>

    <!-- Content Row -->
    <div class="row">
        <!-- Course Performance -->
        <div class="col-lg-4 mb-4">
            <div class="card border-0 shadow-sm">
                <div class="card-header bg-transparent border-0">
                    <h5 class="fw-bold mb-0">Top Performing Courses</h5>
                </div>
                <div class="card-body">
                    <?php if (!empty($coursePerformance)): ?>
                        <div class="list-group list-group-flush">
                            <?php foreach ($coursePerformance as $course): ?>
                                <div class="list-group-item border-0 px-0">
                                    <div class="d-flex justify-content-between align-items-start">
                                        <div class="flex-grow-1">
                                            <h6 class="fw-semibold mb-1"><?= esc($course->title) ?></h6>
                                            <small class="text-success">$<?= number_format($course->price, 2) ?></small>
                                            <br>
                                            <small class="text-muted">
                                                <?= number_format($course->enrollment_count) ?> enrollments
                                                <?php if ($course->avg_rating): ?>
                                                    • ⭐ <?= number_format($course->avg_rating, 1) ?>
                                                <?php endif; ?>
                                            </small>
                                        </div>
                                        <a href="<?= base_url('instructor/courses/' . $course->id . '/edit') ?>" 
                                           class="btn btn-sm btn-outline-primary">Edit</a>
                                    </div>
                                </div>
                            <?php endforeach; ?>
                        </div>
                    <?php else: ?>
                        <p class="text-muted text-center py-3">No courses yet</p>
                    <?php endif; ?>
                </div>
            </div>
        </div>

        <!-- Recent Enrollments -->
        <div class="col-lg-4 mb-4">
            <div class="card border-0 shadow-sm">
                <div class="card-header bg-transparent border-0">
                    <h5 class="fw-bold mb-0">Recent Enrollments</h5>
                </div>
                <div class="card-body">
                    <?php if (!empty($recentEnrollments)): ?>
                        <div class="list-group list-group-flush">
                            <?php foreach ($recentEnrollments as $enrollment): ?>
                                <div class="list-group-item border-0 px-0">
                                    <div class="d-flex justify-content-between align-items-start">
                                        <div class="flex-grow-1">
                                            <h6 class="fw-semibold mb-1"><?= esc($enrollment->student_name) ?></h6>
                                            <small class="text-muted">enrolled in</small>
                                            <br>
                                            <small class="text-primary"><?= esc($enrollment->course_title) ?></small>
                                        </div>
                                        <small class="text-muted"><?= date('M d', strtotime($enrollment->created_at)) ?></small>
                                    </div>
                                </div>
                            <?php endforeach; ?>
                        </div>
                    <?php else: ?>
                        <p class="text-muted text-center py-3">No recent enrollments</p>
                    <?php endif; ?>
                </div>
            </div>
        </div>

        <!-- Recent Reviews -->
        <div class="col-lg-4 mb-4">
            <div class="card border-0 shadow-sm">
                <div class="card-header bg-transparent border-0">
                    <h5 class="fw-bold mb-0">Recent Reviews</h5>
                </div>
                <div class="card-body">
                    <?php if (!empty($recentReviews)): ?>
                        <div class="list-group list-group-flush">
                            <?php foreach ($recentReviews as $review): ?>
                                <div class="list-group-item border-0 px-0">
                                    <div class="d-flex justify-content-between align-items-start">
                                        <div class="flex-grow-1">
                                            <div class="d-flex align-items-center mb-1">
                                                <h6 class="fw-semibold mb-0 me-2"><?= esc($review->student_name) ?></h6>
                                                <div class="text-warning">
                                                    <?php for ($i = 1; $i <= 5; $i++): ?>
                                                        <i class="fas fa-star<?= $i <= $review->rating ? '' : '-o' ?>"></i>
                                                    <?php endfor; ?>
                                                </div>
                                            </div>
                                            <small class="text-muted"><?= esc($review->course_title) ?></small>
                                            <?php if ($review->comment): ?>
                                                <br><small class="text-muted">"<?= esc(substr($review->comment, 0, 50)) ?>..."</small>
                                            <?php endif; ?>
                                        </div>
                                        <small class="text-muted"><?= date('M d', strtotime($review->created_at)) ?></small>
                                    </div>
                                </div>
                            <?php endforeach; ?>
                        </div>
                    <?php else: ?>
                        <p class="text-muted text-center py-3">No reviews yet</p>
                    <?php endif; ?>
                </div>
            </div>
        </div>
    </div>

    <!-- Quick Actions -->
    <div class="row">
        <div class="col-12">
            <div class="card border-0 shadow-sm">
                <div class="card-header bg-transparent border-0">
                    <h5 class="fw-bold mb-0">Quick Actions</h5>
                </div>
                <div class="card-body">
                    <div class="row g-3">
                        <div class="col-md-3">
                            <a href="<?= base_url('instructor/courses/create') ?>" class="btn btn-outline-primary w-100 h-100 d-flex flex-column align-items-center justify-content-center p-3">
                                <i class="fas fa-plus fa-2x mb-2"></i>
                                <span>Create Course</span>
                            </a>
                        </div>
                        <div class="col-md-3">
                            <a href="<?= base_url('instructor/analytics') ?>" class="btn btn-outline-info w-100 h-100 d-flex flex-column align-items-center justify-content-center p-3">
                                <i class="fas fa-chart-bar fa-2x mb-2"></i>
                                <span>View Analytics</span>
                            </a>
                        </div>
                        <div class="col-md-3">
                            <a href="<?= base_url('instructor/earnings') ?>" class="btn btn-outline-success w-100 h-100 d-flex flex-column align-items-center justify-content-center p-3">
                                <i class="fas fa-dollar-sign fa-2x mb-2"></i>
                                <span>Earnings Report</span>
                            </a>
                        </div>
                        <div class="col-md-3">
                            <a href="<?= base_url('instructor/profile') ?>" class="btn btn-outline-secondary w-100 h-100 d-flex flex-column align-items-center justify-content-center p-3">
                                <i class="fas fa-user-edit fa-2x mb-2"></i>
                                <span>Edit Profile</span>
                            </a>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Chart.js -->
<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>

<script>
// Revenue Chart
const revenueCtx = document.getElementById('revenueChart').getContext('2d');
const revenueChart = new Chart(revenueCtx, {
    type: 'line',
    data: {
        labels: <?= json_encode(array_column($revenueData, 'month')) ?>,
        datasets: [{
            label: 'Revenue ($)',
            data: <?= json_encode(array_column($revenueData, 'amount')) ?>,
            borderColor: '#a435f0',
            backgroundColor: 'rgba(164, 53, 240, 0.1)',
            tension: 0.4,
            fill: true
        }]
    },
    options: {
        responsive: true,
        maintainAspectRatio: false,
        plugins: {
            legend: {
                display: false
            }
        },
        scales: {
            y: {
                beginAtZero: true,
                ticks: {
                    callback: function(value) {
                        return '$' + value.toLocaleString();
                    }
                }
            }
        }
    }
});

// Enrollment Chart
const enrollmentCtx = document.getElementById('enrollmentChart').getContext('2d');
const enrollmentChart = new Chart(enrollmentCtx, {
    type: 'bar',
    data: {
        labels: <?= json_encode(array_column($enrollmentData, 'month')) ?>,
        datasets: [{
            label: 'Enrollments',
            data: <?= json_encode(array_column($enrollmentData, 'count')) ?>,
            backgroundColor: '#667eea',
            borderColor: '#667eea',
            borderWidth: 1
        }]
    },
    options: {
        responsive: true,
        maintainAspectRatio: false,
        plugins: {
            legend: {
                display: false
            }
        },
        scales: {
            y: {
                beginAtZero: true,
                ticks: {
                    stepSize: 1
                }
            }
        }
    }
});
</script>

<?= $this->endSection() ?> 