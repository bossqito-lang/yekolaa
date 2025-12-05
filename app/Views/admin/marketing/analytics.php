<?= $this->extend('layout/main') ?>

<?= $this->section('content') ?>

<div class="container-fluid">
    <div class="row">
        <div class="col-12">
            <div class="page-title-box">
                <div class="page-title-right">
                    <ol class="breadcrumb m-0">
                        <li class="breadcrumb-item"><a href="/admin/marketing">Marketing Dashboard</a></li>
                        <li class="breadcrumb-item active">Analytics</li>
                    </ol>
                </div>
                <h4 class="page-title">Marketing Analytics</h4>
            </div>
        </div>
    </div>

    <!-- Period Filter -->
    <div class="row mb-3">
        <div class="col-12">
            <div class="card">
                <div class="card-body">
                    <form method="GET" class="row align-items-center">
                        <div class="col-md-3">
                            <label class="form-label">Time Period</label>
                            <select name="period" class="form-select" onchange="this.form.submit()">
                                <option value="7" <?= $period == 7 ? 'selected' : '' ?>>Last 7 days</option>
                                <option value="30" <?= $period == 30 ? 'selected' : '' ?>>Last 30 days</option>
                                <option value="90" <?= $period == 90 ? 'selected' : '' ?>>Last 90 days</option>
                                <option value="365" <?= $period == 365 ? 'selected' : '' ?>>Last year</option>
                            </select>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>

    <!-- Conversion Rates -->
    <div class="row">
        <div class="col-xl-4 col-md-6">
            <div class="card">
                <div class="card-body">
                    <div class="d-flex justify-content-between">
                        <div>
                            <h5 class="text-muted fw-normal mt-0" title="Signup to Enrollment">Signup to Enrollment</h5>
                            <h3 class="mt-3 mb-3"><?= $conversionRates['signup_to_enrollment'] ?>%</h3>
                            <p class="mb-0 text-muted">
                                <span class="text-success me-2">
                                    <i class="mdi mdi-arrow-up-bold"></i> 2.1%
                                </span>
                                <span class="text-nowrap">Since last period</span>
                            </p>
                        </div>
                        <div class="avatar-sm">
                            <span class="avatar-title bg-soft-primary rounded">
                                <i class="mdi mdi-account-plus font-20 text-primary"></i>
                            </span>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <div class="col-xl-4 col-md-6">
            <div class="card">
                <div class="card-body">
                    <div class="d-flex justify-content-between">
                        <div>
                            <h5 class="text-muted fw-normal mt-0" title="Enrollment to Completion">Enrollment to Completion</h5>
                            <h3 class="mt-3 mb-3"><?= $conversionRates['enrollment_to_completion'] ?>%</h3>
                            <p class="mb-0 text-muted">
                                <span class="text-success me-2">
                                    <i class="mdi mdi-arrow-up-bold"></i> 1.8%
                                </span>
                                <span class="text-nowrap">Since last period</span>
                            </p>
                        </div>
                        <div class="avatar-sm">
                            <span class="avatar-title bg-soft-success rounded">
                                <i class="mdi mdi-check-circle font-20 text-success"></i>
                            </span>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <div class="col-xl-4 col-md-6">
            <div class="card">
                <div class="card-body">
                    <div class="d-flex justify-content-between">
                        <div>
                            <h5 class="text-muted fw-normal mt-0" title="Free to Paid">Free to Paid</h5>
                            <h3 class="mt-3 mb-3"><?= $conversionRates['free_to_paid'] ?>%</h3>
                            <p class="mb-0 text-muted">
                                <span class="text-success me-2">
                                    <i class="mdi mdi-arrow-up-bold"></i> 3.2%
                                </span>
                                <span class="text-nowrap">Since last period</span>
                            </p>
                        </div>
                        <div class="avatar-sm">
                            <span class="avatar-title bg-soft-warning rounded">
                                <i class="mdi mdi-currency-usd font-20 text-warning"></i>
                            </span>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Charts -->
    <div class="row">
        <!-- User Acquisition Chart -->
        <div class="col-xl-6">
            <div class="card">
                <div class="card-header">
                    <h4 class="header-title">User Acquisition</h4>
                </div>
                <div class="card-body">
                    <div id="user-acquisition-chart" style="height: 300px;"></div>
                </div>
            </div>
        </div>

        <!-- Revenue Chart -->
        <div class="col-xl-6">
            <div class="card">
                <div class="card-header">
                    <h4 class="header-title">Revenue Trends</h4>
                </div>
                <div class="card-body">
                    <div id="revenue-chart" style="height: 300px;"></div>
                </div>
            </div>
        </div>
    </div>

    <!-- Course Performance -->
    <div class="row">
        <div class="col-12">
            <div class="card">
                <div class="card-header">
                    <h4 class="header-title">Top Performing Courses</h4>
                </div>
                <div class="card-body">
                    <?php if (!empty($coursePerformance)): ?>
                        <div class="table-responsive">
                            <table class="table table-centered table-nowrap mb-0">
                                <thead>
                                    <tr>
                                        <th>Course</th>
                                        <th>Enrollments</th>
                                        <th>Revenue</th>
                                        <th>Avg. Revenue per Enrollment</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <?php foreach ($coursePerformance as $course): ?>
                                        <tr>
                                            <td>
                                                <h6 class="mb-0"><?= esc($course->title) ?></h6>
                                            </td>
                                            <td><?= number_format($course->enrollments) ?></td>
                                            <td>$<?= number_format($course->revenue, 2) ?></td>
                                            <td>$<?= number_format($course->revenue / max($course->enrollments, 1), 2) ?></td>
                                        </tr>
                                    <?php endforeach; ?>
                                </tbody>
                            </table>
                        </div>
                    <?php else: ?>
                        <p class="text-muted text-center">No course performance data available</p>
                    <?php endif; ?>
                </div>
            </div>
        </div>
    </div>
</div>

<script>
document.addEventListener('DOMContentLoaded', function() {
    // User Acquisition Chart
    const userAcquisitionData = <?= json_encode($userAcquisition) ?>;
    if (userAcquisitionData.length > 0) {
        const dates = userAcquisitionData.map(item => item.date);
        const users = userAcquisitionData.map(item => parseInt(item.new_users));
        
        const ctx1 = document.getElementById('user-acquisition-chart').getContext('2d');
        new Chart(ctx1, {
            type: 'line',
            data: {
                labels: dates,
                datasets: [{
                    label: 'New Users',
                    data: users,
                    borderColor: '#3bafda',
                    backgroundColor: 'rgba(59, 175, 218, 0.1)',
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
                            stepSize: 1
                        }
                    }
                }
            }
        });
    }

    // Revenue Chart
    const revenueData = <?= json_encode($revenueData) ?>;
    if (revenueData.length > 0) {
        const dates = revenueData.map(item => item.date);
        const revenue = revenueData.map(item => parseFloat(item.revenue));
        
        const ctx2 = document.getElementById('revenue-chart').getContext('2d');
        new Chart(ctx2, {
            type: 'bar',
            data: {
                labels: dates,
                datasets: [{
                    label: 'Revenue',
                    data: revenue,
                    backgroundColor: '#28a745',
                    borderColor: '#28a745',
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
                            callback: function(value) {
                                return '$' + value.toLocaleString();
                            }
                        }
                    }
                }
            }
        });
    }
});
</script>

<?= $this->endSection() ?>
