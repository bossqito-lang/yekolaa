<?= $this->extend('layout/main') ?>

<?= $this->section('content') ?>

<div class="container-fluid">
    <div class="row">
        <div class="col-12">
            <div class="page-title-box">
                <div class="page-title-right">
                    <ol class="breadcrumb m-0">
                        <li class="breadcrumb-item"><a href="<?= base_url('admin/marketing') ?>">Marketing Dashboard</a></li>
                        <li class="breadcrumb-item active">Overview</li>
                    </ol>
                </div>
                <h4 class="page-title">Marketing Dashboard</h4>
                <p class="text-muted mb-0">Welcome back, <?= esc($currentAdmin->name) ?>! Here's your marketing overview.</p>
            </div>
        </div>
    </div>

    <!-- Statistics Cards -->
    <div class="row">
        <div class="col-xl-3 col-md-6">
            <div class="card">
                <div class="card-body">
                    <div class="d-flex justify-content-between">
                        <div>
                            <h5 class="text-muted fw-normal mt-0" title="Total Users">Total Users</h5>
                            <h3 class="mt-3 mb-3"><?= number_format($stats['total_users']) ?></h3>
                            <p class="mb-0 text-muted">
                                <span class="text-success me-2">
                                    <i class="mdi mdi-arrow-up-bold"></i> 5.27%
                                </span>
                                <span class="text-nowrap">Since last month</span>
                            </p>
                        </div>
                        <div class="avatar-sm">
                            <span class="avatar-title bg-soft-primary rounded">
                                <i class="mdi mdi-account-group font-20 text-primary"></i>
                            </span>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <div class="col-xl-3 col-md-6">
            <div class="card">
                <div class="card-body">
                    <div class="d-flex justify-content-between">
                        <div>
                            <h5 class="text-muted fw-normal mt-0" title="Total Courses">Total Courses</h5>
                            <h3 class="mt-3 mb-3"><?= number_format($stats['total_courses']) ?></h3>
                            <p class="mb-0 text-muted">
                                <span class="text-success me-2">
                                    <i class="mdi mdi-arrow-up-bold"></i> 3.27%
                                </span>
                                <span class="text-nowrap">Since last month</span>
                            </p>
                        </div>
                        <div class="avatar-sm">
                            <span class="avatar-title bg-soft-primary rounded">
                                <i class="mdi mdi-book-open-page-variant font-20 text-primary"></i>
                            </span>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <div class="col-xl-3 col-md-6">
            <div class="card">
                <div class="card-body">
                    <div class="d-flex justify-content-between">
                        <div>
                            <h5 class="text-muted fw-normal mt-0" title="Total Enrollments">Total Enrollments</h5>
                            <h3 class="mt-3 mb-3"><?= number_format($stats['total_enrollments']) ?></h3>
                            <p class="mb-0 text-muted">
                                <span class="text-success me-2">
                                    <i class="mdi mdi-arrow-up-bold"></i> 8.1%
                                </span>
                                <span class="text-nowrap">Since last month</span>
                            </p>
                        </div>
                        <div class="avatar-sm">
                            <span class="avatar-title bg-soft-primary rounded">
                                <i class="mdi mdi-school font-20 text-primary"></i>
                            </span>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <div class="col-xl-3 col-md-6">
            <div class="card">
                <div class="card-body">
                    <div class="d-flex justify-content-between">
                        <div>
                            <h5 class="text-muted fw-normal mt-0" title="Total Revenue">Total Revenue</h5>
                            <h3 class="mt-3 mb-3">$<?= number_format($stats['total_revenue'], 2) ?></h3>
                            <p class="mb-0 text-muted">
                                <span class="text-success me-2">
                                    <i class="mdi mdi-arrow-up-bold"></i> 12.5%
                                </span>
                                <span class="text-nowrap">Since last month</span>
                            </p>
                        </div>
                        <div class="avatar-sm">
                            <span class="avatar-title bg-soft-primary rounded">
                                <i class="mdi mdi-currency-usd font-20 text-primary"></i>
                            </span>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Marketing Metrics -->
    <div class="row">
        <div class="col-xl-6 col-md-6">
            <div class="card">
                <div class="card-body">
                    <div class="d-flex justify-content-between">
                        <div>
                            <h5 class="text-muted fw-normal mt-0" title="Active Campaigns">Active Campaigns</h5>
                            <h3 class="mt-3 mb-3"><?= number_format($stats['active_campaigns']) ?></h3>
                            <p class="mb-0 text-muted">
                                <span class="text-info me-2">
                                    <i class="mdi mdi-trending-up"></i> Running
                                </span>
                                <span class="text-nowrap">Marketing campaigns</span>
                            </p>
                        </div>
                        <div class="avatar-sm">
                            <span class="avatar-title bg-soft-info rounded">
                                <i class="mdi mdi-bullhorn font-20 text-info"></i>
                            </span>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <div class="col-xl-6 col-md-6">
            <div class="card">
                <div class="card-body">
                    <div class="d-flex justify-content-between">
                        <div>
                            <h5 class="text-muted fw-normal mt-0" title="Email Subscribers">Email Subscribers</h5>
                            <h3 class="mt-3 mb-3"><?= number_format($stats['email_subscribers']) ?></h3>
                            <p class="mb-0 text-muted">
                                <span class="text-success me-2">
                                    <i class="mdi mdi-arrow-up-bold"></i> 2.1%
                                </span>
                                <span class="text-nowrap">This week</span>
                            </p>
                        </div>
                        <div class="avatar-sm">
                            <span class="avatar-title bg-soft-success rounded">
                                <i class="mdi mdi-email-multiple font-20 text-success"></i>
                            </span>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Charts and Analytics -->
    <div class="row">
        <!-- User Growth Chart -->
        <div class="col-xl-8">
            <div class="card">
                <div class="card-header">
                    <h4 class="header-title">User Growth (Last 30 Days)</h4>
                </div>
                <div class="card-body">
                    <div id="user-growth-chart" style="height: 300px;"></div>
                </div>
            </div>
        </div>

        <!-- Top Performing Courses -->
        <div class="col-xl-4">
            <div class="card">
                <div class="card-header">
                    <h4 class="header-title">Top Performing Courses</h4>
                </div>
                <div class="card-body">
                    <?php if (!empty($topCourses)): ?>
                        <div class="table-responsive">
                            <table class="table table-sm table-centered mb-0">
                                <thead>
                                    <tr>
                                        <th>Course</th>
                                        <th>Enrollments</th>
                                        <th>Revenue</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <?php foreach ($topCourses as $course): ?>
                                        <tr>
                                            <td>
                                                <div class="d-flex align-items-center">
                                                    <div class="flex-shrink-0">
                                                        <div class="avatar-sm rounded">
                                                            <span class="avatar-title bg-soft-primary text-primary font-16">
                                                                <?= strtoupper(substr($course->title, 0, 2)) ?>
                                                            </span>
                                                        </div>
                                                    </div>
                                                    <div class="flex-grow-1 ms-2">
                                                        <h6 class="mb-0"><?= esc($course->title) ?></h6>
                                                    </div>
                                                </div>
                                            </td>
                                            <td><?= number_format($course->enrollment_count) ?></td>
                                            <td>$<?= number_format($course->avg_revenue, 2) ?></td>
                                        </tr>
                                    <?php endforeach; ?>
                                </tbody>
                            </table>
                        </div>
                    <?php else: ?>
                        <p class="text-muted text-center">No course data available</p>
                    <?php endif; ?>
                </div>
            </div>
        </div>
    </div>

    <!-- Quick Actions -->
    <div class="row">
        <div class="col-12">
            <div class="card">
                <div class="card-header">
                    <h4 class="header-title">Quick Actions</h4>
                </div>
                <div class="card-body">
                    <div class="row">
                        <div class="col-md-3 mb-3">
                            <a href="<?= base_url('admin/marketing/campaigns/create') ?>" class="btn btn-primary w-100">
                                <i class="mdi mdi-plus-circle me-2"></i>
                                Create Campaign
                            </a>
                        </div>
                        <div class="col-md-3 mb-3">
                            <a href="<?= base_url('admin/marketing/email-marketing/send') ?>" class="btn btn-info w-100">
                                <i class="mdi mdi-email-send me-2"></i>
                                Send Email Campaign
                            </a>
                        </div>
                        <div class="col-md-3 mb-3">
                            <a href="<?= base_url('admin/marketing/promotional-offers/create') ?>" class="btn btn-success w-100">
                                <i class="mdi mdi-tag-multiple me-2"></i>
                                Create Offer
                            </a>
                        </div>
                        <div class="col-md-3 mb-3">
                            <a href="<?= base_url('admin/marketing/analytics') ?>" class="btn btn-warning w-100">
                                <i class="mdi mdi-chart-line me-2"></i>
                                View Analytics
                            </a>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Recent Marketing Activities -->
    <div class="row">
        <div class="col-12">
            <div class="card">
                <div class="card-header">
                    <h4 class="header-title">Recent Marketing Activities</h4>
                </div>
                <div class="card-body">
                    <?php if (!empty($recentActivities)): ?>
                        <div class="table-responsive">
                            <table class="table table-centered table-nowrap mb-0">
                                <thead>
                                    <tr>
                                        <th>Activity</th>
                                        <th>Description</th>
                                        <th>Date</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <?php foreach ($recentActivities as $activity): ?>
                                        <tr>
                                            <td>
                                                <span class="badge bg-primary"><?= esc($activity->activity_type) ?></span>
                                            </td>
                                            <td><?= esc($activity->description) ?></td>
                                            <td><?= date('M d, Y H:i', strtotime($activity->created_at)) ?></td>
                                        </tr>
                                    <?php endforeach; ?>
                                </tbody>
                            </table>
                        </div>
                    <?php else: ?>
                        <p class="text-muted text-center">No recent activities</p>
                    <?php endif; ?>
                </div>
            </div>
        </div>
    </div>
</div>

<script>
// User Growth Chart
document.addEventListener('DOMContentLoaded', function() {
    const userGrowthData = <?= json_encode($userGrowth) ?>;
    
    if (userGrowthData.length > 0) {
        const dates = userGrowthData.map(item => item.date);
        const users = userGrowthData.map(item => parseInt(item.new_users));
        
        const ctx = document.getElementById('user-growth-chart').getContext('2d');
        new Chart(ctx, {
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
});
</script>

<?= $this->endSection() ?>
