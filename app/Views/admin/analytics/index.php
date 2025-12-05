<?= $this->extend('layout/main') ?>

<?= $this->section('content') ?>

<div class="container-fluid py-4">
    <!-- Page Header -->
    <div class="d-flex justify-content-between align-items-center mb-4">
        <div>
            <h1 class="h3 fw-bold mb-1">Platform Analytics</h1>
            <p class="text-muted mb-0">Comprehensive insights into platform performance</p>
        </div>
        <div class="d-flex gap-2">
            <button class="btn btn-outline-primary" onclick="exportData()">
                <i class="fas fa-download me-2"></i>Export Data
            </button>
            <button class="btn btn-outline-secondary" onclick="printReport()">
                <i class="fas fa-print me-2"></i>Print Report
            </button>
        </div>
    </div>

    <!-- Key Metrics -->
    <div class="row mb-4">
        <div class="col-lg-3 col-md-6 mb-3">
            <div class="card border-0 shadow-sm">
                <div class="card-body">
                    <div class="d-flex align-items-center">
                        <div class="flex-shrink-0">
                            <div class="bg-primary bg-opacity-10 rounded-circle p-3">
                                <i class="fas fa-users fa-2x text-primary"></i>
                            </div>
                        </div>
                        <div class="flex-grow-1 ms-3">
                            <h3 class="fw-bold mb-1"><?= number_format($platformStats['users']['total']) ?></h3>
                            <p class="text-muted mb-0">Total Users</p>
                            <small class="text-<?= $platformStats['users']['growth_rate'] >= 0 ? 'success' : 'danger' ?>">
                                <i class="fas fa-arrow-<?= $platformStats['users']['growth_rate'] >= 0 ? 'up' : 'down' ?> me-1"></i>
                                <?= $platformStats['users']['growth_rate'] ?>% this month
                            </small>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <div class="col-lg-3 col-md-6 mb-3">
            <div class="card border-0 shadow-sm">
                <div class="card-body">
                    <div class="d-flex align-items-center">
                        <div class="flex-shrink-0">
                            <div class="bg-success bg-opacity-10 rounded-circle p-3">
                                <i class="fas fa-book fa-2x text-success"></i>
                            </div>
                        </div>
                        <div class="flex-grow-1 ms-3">
                            <h3 class="fw-bold mb-1"><?= number_format($platformStats['courses']['total']) ?></h3>
                            <p class="text-muted mb-0">Total Courses</p>
                            <small class="text-success">
                                <i class="fas fa-check-circle me-1"></i>
                                <?= round($platformStats['courses']['approval_rate'], 1) ?>% approval rate
                            </small>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <div class="col-lg-3 col-md-6 mb-3">
            <div class="card border-0 shadow-sm">
                <div class="card-body">
                    <div class="d-flex align-items-center">
                        <div class="flex-shrink-0">
                            <div class="bg-warning bg-opacity-10 rounded-circle p-3">
                                <i class="fas fa-graduation-cap fa-2x text-warning"></i>
                            </div>
                        </div>
                        <div class="flex-grow-1 ms-3">
                            <h3 class="fw-bold mb-1"><?= number_format($platformStats['enrollments']['total']) ?></h3>
                            <p class="text-muted mb-0">Total Enrollments</p>
                            <small class="text-info">
                                <i class="fas fa-percentage me-1"></i>
                                <?= $platformStats['enrollments']['completion_rate'] ?>% completion rate
                            </small>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <div class="col-lg-3 col-md-6 mb-3">
            <div class="card border-0 shadow-sm">
                <div class="card-body">
                    <div class="d-flex align-items-center">
                        <div class="flex-shrink-0">
                            <div class="bg-info bg-opacity-10 rounded-circle p-3">
                                <i class="fas fa-dollar-sign fa-2x text-info"></i>
                            </div>
                        </div>
                        <div class="flex-grow-1 ms-3">
                            <h3 class="fw-bold mb-1">$<?= number_format($platformStats['revenue']['total']) ?></h3>
                            <p class="text-muted mb-0">Total Revenue</p>
                            <small class="text-<?= $platformStats['revenue']['growth_rate'] >= 0 ? 'success' : 'danger' ?>">
                                <i class="fas fa-arrow-<?= $platformStats['revenue']['growth_rate'] >= 0 ? 'up' : 'down' ?> me-1"></i>
                                <?= $platformStats['revenue']['growth_rate'] ?>% this month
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
                    <h5 class="fw-bold mb-0">Revenue Trends (Last 12 Months)</h5>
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

    <!-- Additional Charts -->
    <div class="row mb-4">
        <!-- Course Analytics -->
        <div class="col-lg-6 mb-4">
            <div class="card border-0 shadow-sm">
                <div class="card-header bg-transparent border-0">
                    <h5 class="fw-bold mb-0">Course Creation Trends</h5>
                </div>
                <div class="card-body">
                    <canvas id="courseChart" height="100"></canvas>
                </div>
            </div>
        </div>

        <!-- Enrollment Analytics -->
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

    <!-- Performance Tables -->
    <div class="row">
        <!-- Top Instructors -->
        <div class="col-lg-6 mb-4">
            <div class="card border-0 shadow-sm">
                <div class="card-header bg-transparent border-0">
                    <h5 class="fw-bold mb-0">Top Performing Instructors</h5>
                </div>
                <div class="card-body">
                    <?php if (!empty($topPerformers['instructors'])): ?>
                        <div class="table-responsive">
                            <table class="table table-hover">
                                <thead>
                                    <tr>
                                        <th>Instructor</th>
                                        <th>Revenue</th>
                                        <th>Courses</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <?php foreach ($topPerformers['instructors'] as $instructor): ?>
                                        <tr>
                                            <td>
                                                <div class="fw-semibold"><?= esc($instructor->instructor_name) ?></div>
                                            </td>
                                            <td>
                                                <span class="text-success fw-bold">
                                                    $<?= number_format($instructor->total_revenue, 2) ?>
                                                </span>
                                            </td>
                                            <td><?= $instructor->course_count ?></td>
                                        </tr>
                                    <?php endforeach; ?>
                                </tbody>
                            </table>
                        </div>
                    <?php else: ?>
                        <p class="text-muted text-center py-3">No instructor data available</p>
                    <?php endif; ?>
                </div>
            </div>
        </div>

        <!-- Top Courses -->
        <div class="col-lg-6 mb-4">
            <div class="card border-0 shadow-sm">
                <div class="card-header bg-transparent border-0">
                    <h5 class="fw-bold mb-0">Top Performing Courses</h5>
                </div>
                <div class="card-body">
                    <?php if (!empty($topPerformers['courses'])): ?>
                        <div class="table-responsive">
                            <table class="table table-hover">
                                <thead>
                                    <tr>
                                        <th>Course</th>
                                        <th>Instructor</th>
                                        <th>Enrollments</th>
                                        <th>Price</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <?php foreach ($topPerformers['courses'] as $course): ?>
                                        <tr>
                                            <td>
                                                <div class="fw-semibold"><?= esc($course->title) ?></div>
                                            </td>
                                            <td><?= esc($course->instructor_name) ?></td>
                                            <td>
                                                <span class="badge bg-success">
                                                    <?= number_format($course->enrollment_count) ?>
                                                </span>
                                            </td>
                                            <td>$<?= number_format($course->price, 2) ?></td>
                                        </tr>
                                    <?php endforeach; ?>
                                </tbody>
                            </table>
                        </div>
                    <?php else: ?>
                        <p class="text-muted text-center py-3">No course data available</p>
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
        labels: <?= json_encode(array_column($revenueAnalytics['monthly'], 'month')) ?>,
        datasets: [{
            label: 'Revenue ($)',
            data: <?= json_encode(array_column($revenueAnalytics['monthly'], 'amount')) ?>,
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
        labels: <?= json_encode(array_column($userAnalytics['growth'], 'month')) ?>,
        datasets: [{
            data: <?= json_encode(array_column($userAnalytics['growth'], 'users')) ?>,
            backgroundColor: [
                '#a435f0', '#667eea', '#764ba2', '#f093fb', '#f5576c', '#4facfe',
                '#00f2fe', '#4facfe', '#43e97b', '#38f9d7', '#fa709a', '#fee140'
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

// Course Chart
const courseCtx = document.getElementById('courseChart').getContext('2d');
const courseChart = new Chart(courseCtx, {
    type: 'bar',
    data: {
        labels: <?= json_encode(array_column($courseAnalytics['growth'], 'month')) ?>,
        datasets: [{
            label: 'Courses Created',
            data: <?= json_encode(array_column($courseAnalytics['growth'], 'courses')) ?>,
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

// Enrollment Chart
const enrollmentCtx = document.getElementById('enrollmentChart').getContext('2d');
const enrollmentChart = new Chart(enrollmentCtx, {
    type: 'bar',
    data: {
        labels: <?= json_encode(array_column($enrollmentAnalytics['trends'], 'month')) ?>,
        datasets: [{
            label: 'Enrollments',
            data: <?= json_encode(array_column($enrollmentAnalytics['trends'], 'enrollments')) ?>,
            backgroundColor: '#43e97b',
            borderColor: '#43e97b',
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

// Export functionality
function exportData() {
    // Implementation for data export
    alert('Export functionality would be implemented here');
}

// Print functionality
function printReport() {
    window.print();
}
</script>

<?= $this->endSection() ?> 