<?= $this->extend('layout/main') ?>

<?= $this->section('content') ?>

<div class="container-fluid py-4">
    <!-- Page Header -->
    <div class="d-flex justify-content-between align-items-center mb-4">
        <div>
            <h1 class="h3 fw-bold mb-1">Admin Dashboard</h1>
            <p class="text-muted mb-0">Welcome back, <?= esc($currentUser->name) ?>!</p>
        </div>
        <div class="d-flex gap-2">
            <a href="<?= base_url('admin/users') ?>" class="btn btn-primary">
                <i class="fas fa-users me-2"></i>Manage Users
            </a>
            <a href="<?= base_url('admin/courses') ?>" class="btn btn-outline-primary">
                <i class="fas fa-book me-2"></i>Manage Courses
            </a>
            <a href="<?= base_url('admin/analytics') ?>" class="btn btn-outline-success">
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
                                <i class="fas fa-users fa-2x text-primary"></i>
                            </div>
                        </div>
                        <div class="flex-grow-1 ms-3">
                            <h3 class="fw-bold mb-1"><?= number_format($stats['total_users']) ?></h3>
                            <p class="text-muted mb-0">Total Users</p>
                            <small class="text-success">
                                <i class="fas fa-arrow-up me-1"></i>
                                <?= $stats['total_students'] ?> students, <?= $stats['total_instructors'] ?> instructors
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
                            <div class="bg-success bg-opacity-10 rounded-circle p-3">
                                <i class="fas fa-book fa-2x text-success"></i>
                            </div>
                        </div>
                        <div class="flex-grow-1 ms-3">
                            <h3 class="fw-bold mb-1"><?= number_format($stats['total_courses']) ?></h3>
                            <p class="text-muted mb-0">Total Courses</p>
                            <small class="text-warning">
                                <i class="fas fa-clock me-1"></i>
                                <?= $stats['pending_courses'] ?> pending review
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
                                <i class="fas fa-graduation-cap fa-2x text-warning"></i>
                            </div>
                        </div>
                        <div class="flex-grow-1 ms-3">
                            <h3 class="fw-bold mb-1"><?= number_format($stats['total_enrollments']) ?></h3>
                            <p class="text-muted mb-0">Total Enrollments</p>
                            <small class="text-info">
                                <i class="fas fa-check-circle me-1"></i>
                                <?= $stats['active_enrollments'] ?> active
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
                                <i class="fas fa-dollar-sign fa-2x text-info"></i>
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
    </div>

    <!-- Charts Row -->
    <div class="row mb-4">
        <!-- Revenue Chart -->
        <div class="col-lg-8 mb-4">
            <div class="card border-0 shadow-sm">
                <div class="card-header bg-transparent border-0">
                    <h5 class="fw-bold mb-0">Revenue Analytics (Last 6 Months)</h5>
                </div>
                <div class="card-body">
                    <canvas id="revenueChart" height="100"></canvas>
                </div>
            </div>
        </div>

        <!-- User Growth Chart -->
        <div class="col-lg-4 mb-4">
            <div class="card border-0 shadow-sm">
                <div class="card-header bg-transparent border-0">
                    <h5 class="fw-bold mb-0">User Growth</h5>
                </div>
                <div class="card-body">
                    <canvas id="userGrowthChart" height="200"></canvas>
                </div>
            </div>
        </div>
    </div>

    <!-- Content Row -->
    <div class="row">
        <!-- Pending Courses -->
        <div class="col-lg-4 mb-4">
            <div class="card border-0 shadow-sm">
                <div class="card-header bg-transparent border-0 d-flex justify-content-between align-items-center">
                    <h5 class="fw-bold mb-0">Pending Review</h5>
                    <a href="<?= base_url('admin/courses?status=pending') ?>" class="btn btn-sm btn-outline-warning">View All</a>
                </div>
                <div class="card-body">
                    <?php if (!empty($pendingCourses)): ?>
                        <div class="list-group list-group-flush">
                            <?php foreach ($pendingCourses as $course): ?>
                                <div class="list-group-item border-0 px-0">
                                    <div class="d-flex justify-content-between align-items-start">
                                        <div class="flex-grow-1">
                                            <h6 class="fw-semibold mb-1"><?= esc($course->title) ?></h6>
                                            <small class="text-muted">by <?= esc($course->instructor_name) ?></small>
                                            <br>
                                            <small class="text-muted"><?= date('M d, Y', strtotime($course->created_at)) ?></small>
                                        </div>
                                        <a href="<?= base_url('admin/courses/' . $course->id . '/view') ?>" 
                                           class="btn btn-sm btn-outline-primary">Review</a>
                                    </div>
                                </div>
                            <?php endforeach; ?>
                        </div>
                    <?php else: ?>
                        <p class="text-muted text-center py-3">No pending courses</p>
                    <?php endif; ?>
                </div>
            </div>
        </div>

        <!-- Top Performing Courses -->
        <div class="col-lg-4 mb-4">
            <div class="card border-0 shadow-sm">
                <div class="card-header bg-transparent border-0">
                    <h5 class="fw-bold mb-0">Top Performing Courses</h5>
                </div>
                <div class="card-body">
                    <?php if (!empty($topCourses)): ?>
                        <div class="list-group list-group-flush">
                            <?php foreach ($topCourses as $course): ?>
                                <div class="list-group-item border-0 px-0">
                                    <div class="d-flex justify-content-between align-items-start">
                                        <div class="flex-grow-1">
                                            <h6 class="fw-semibold mb-1"><?= esc($course->title) ?></h6>
                                            <small class="text-muted">by <?= esc($course->instructor_name) ?></small>
                                            <br>
                                            <small class="text-success">$<?= number_format($course->price, 2) ?></small>
                                        </div>
                                        <div class="text-end">
                                            <span class="badge bg-success"><?= number_format($course->enrollment_count) ?> enrollments</span>
                                        </div>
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

// User Growth Chart
const userGrowthCtx = document.getElementById('userGrowthChart').getContext('2d');
const userGrowthChart = new Chart(userGrowthCtx, {
    type: 'doughnut',
    data: {
        labels: <?= json_encode(array_column($userGrowth, 'month')) ?>,
        datasets: [{
            data: <?= json_encode(array_column($userGrowth, 'users')) ?>,
            backgroundColor: [
                '#a435f0',
                '#667eea',
                '#764ba2',
                '#f093fb',
                '#f5576c',
                '#4facfe'
            ]
        }]
    },
    options: {
        responsive: true,
        maintainAspectRatio: false,
        plugins: {
            legend: {
                position: 'bottom',
                labels: {
                    usePointStyle: true
                }
            }
        }
    }
});
</script>

<?= $this->endSection() ?> 