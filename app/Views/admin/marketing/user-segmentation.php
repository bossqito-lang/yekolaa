<?= $this->extend('layout/main') ?>

<?= $this->section('content') ?>

<div class="container-fluid">
    <div class="row">
        <div class="col-12">
            <div class="page-title-box">
                <div class="page-title-right">
                    <ol class="breadcrumb m-0">
                        <li class="breadcrumb-item"><a href="/admin/marketing">Marketing Dashboard</a></li>
                        <li class="breadcrumb-item active">User Segmentation</li>
                    </ol>
                </div>
                <h4 class="page-title">User Segmentation</h4>
            </div>
        </div>
    </div>

    <!-- User Segments -->
    <div class="row">
        <div class="col-xl-3 col-md-6">
            <div class="card">
                <div class="card-body">
                    <div class="d-flex justify-content-between">
                        <div>
                            <h5 class="text-muted fw-normal mt-0" title="New Users">New Users</h5>
                            <h3 class="mt-3 mb-3"><?= number_format($segments['new_users']) ?></h3>
                            <p class="mb-0 text-muted">
                                <span class="text-success me-2">
                                    <i class="mdi mdi-arrow-up-bold"></i> 12.5%
                                </span>
                                <span class="text-nowrap">Last 7 days</span>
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

        <div class="col-xl-3 col-md-6">
            <div class="card">
                <div class="card-body">
                    <div class="d-flex justify-content-between">
                        <div>
                            <h5 class="text-muted fw-normal mt-0" title="Active Users">Active Users</h5>
                            <h3 class="mt-3 mb-3"><?= number_format($segments['active_users']) ?></h3>
                            <p class="mb-0 text-muted">
                                <span class="text-success me-2">
                                    <i class="mdi mdi-arrow-up-bold"></i> 8.2%
                                </span>
                                <span class="text-nowrap">Last 30 days</span>
                            </p>
                        </div>
                        <div class="avatar-sm">
                            <span class="avatar-title bg-soft-success rounded">
                                <i class="mdi mdi-account-check font-20 text-success"></i>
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
                            <h5 class="text-muted fw-normal mt-0" title="Premium Users">Premium Users</h5>
                            <h3 class="mt-3 mb-3"><?= number_format($segments['premium_users']) ?></h3>
                            <p class="mb-0 text-muted">
                                <span class="text-success me-2">
                                    <i class="mdi mdi-arrow-up-bold"></i> 15.3%
                                </span>
                                <span class="text-nowrap">Paid enrollments</span>
                            </p>
                        </div>
                        <div class="avatar-sm">
                            <span class="avatar-title bg-soft-warning rounded">
                                <i class="mdi mdi-crown font-20 text-warning"></i>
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
                            <h5 class="text-muted fw-normal mt-0" title="Inactive Users">Inactive Users</h5>
                            <h3 class="mt-3 mb-3"><?= number_format($segments['inactive_users']) ?></h3>
                            <p class="mb-0 text-muted">
                                <span class="text-danger me-2">
                                    <i class="mdi mdi-arrow-down-bold"></i> 5.1%
                                </span>
                                <span class="text-nowrap">90+ days inactive</span>
                            </p>
                        </div>
                        <div class="avatar-sm">
                            <span class="avatar-title bg-soft-danger rounded">
                                <i class="mdi mdi-account-off font-20 text-danger"></i>
                            </span>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Geographic Distribution -->
    <div class="row">
        <div class="col-xl-8">
            <div class="card">
                <div class="card-header">
                    <h4 class="header-title">Geographic Distribution</h4>
                </div>
                <div class="card-body">
                    <?php if (!empty($geographicData)): ?>
                        <div class="table-responsive">
                            <table class="table table-centered table-nowrap mb-0">
                                <thead>
                                    <tr>
                                        <th>Country</th>
                                        <th>Users</th>
                                        <th>Percentage</th>
                                        <th>Trend</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <?php 
                                    $totalUsers = array_sum(array_column($geographicData, 'user_count'));
                                    foreach ($geographicData as $geo): 
                                        $percentage = $totalUsers > 0 ? round(($geo->user_count / $totalUsers) * 100, 1) : 0;
                                    ?>
                                        <tr>
                                            <td>
                                                <div class="d-flex align-items-center">
                                                    <div class="flex-shrink-0">
                                                        <div class="avatar-sm rounded">
                                                            <span class="avatar-title bg-soft-primary text-primary font-16">
                                                                <?= strtoupper(substr($geo->country, 0, 2)) ?>
                                                            </span>
                                                        </div>
                                                    </div>
                                                    <div class="flex-grow-1 ms-2">
                                                        <h6 class="mb-0"><?= esc($geo->country) ?></h6>
                                                    </div>
                                                </div>
                                            </td>
                                            <td><?= number_format($geo->user_count) ?></td>
                                            <td>
                                                <div class="d-flex align-items-center">
                                                    <div class="flex-grow-1 me-2">
                                                        <div class="progress" style="height: 6px;">
                                                            <div class="progress-bar" role="progressbar" style="width: <?= $percentage ?>%"></div>
                                                        </div>
                                                    </div>
                                                    <span class="text-muted small"><?= $percentage ?>%</span>
                                                </div>
                                            </td>
                                            <td>
                                                <span class="text-success">
                                                    <i class="mdi mdi-trending-up"></i> +2.1%
                                                </span>
                                            </td>
                                        </tr>
                                    <?php endforeach; ?>
                                </tbody>
                            </table>
                        </div>
                    <?php else: ?>
                        <p class="text-muted text-center">No geographic data available</p>
                    <?php endif; ?>
                </div>
            </div>
        </div>

        <!-- User Behavior Insights -->
        <div class="col-xl-4">
            <div class="card">
                <div class="card-header">
                    <h4 class="header-title">User Behavior Insights</h4>
                </div>
                <div class="card-body">
                    <div class="mb-3">
                        <h6 class="fw-bold text-primary">Engagement Rate</h6>
                        <div class="d-flex align-items-center">
                            <div class="flex-grow-1 me-2">
                                <div class="progress" style="height: 8px;">
                                    <div class="progress-bar bg-primary" role="progressbar" style="width: 75%"></div>
                                </div>
                            </div>
                            <span class="text-primary fw-bold">75%</span>
                        </div>
                        <small class="text-muted">Users who completed at least one course</small>
                    </div>

                    <div class="mb-3">
                        <h6 class="fw-bold text-success">Retention Rate</h6>
                        <div class="d-flex align-items-center">
                            <div class="flex-grow-1 me-2">
                                <div class="progress" style="height: 8px;">
                                    <div class="progress-bar bg-success" role="progressbar" style="width: 68%"></div>
                                </div>
                            </div>
                            <span class="text-success fw-bold">68%</span>
                        </div>
                        <small class="text-muted">Users who returned within 30 days</small>
                    </div>

                    <div class="mb-3">
                        <h6 class="fw-bold text-warning">Conversion Rate</h6>
                        <div class="d-flex align-items-center">
                            <div class="flex-grow-1 me-2">
                                <div class="progress" style="height: 8px;">
                                    <div class="progress-bar bg-warning" role="progressbar" style="width: 42%"></div>
                                </div>
                            </div>
                            <span class="text-warning fw-bold">42%</span>
                        </div>
                        <small class="text-muted">Free users who upgraded to paid</small>
                    </div>

                    <div class="mb-3">
                        <h6 class="fw-bold text-info">Referral Rate</h6>
                        <div class="d-flex align-items-center">
                            <div class="flex-grow-1 me-2">
                                <div class="progress" style="height: 8px;">
                                    <div class="progress-bar bg-info" role="progressbar" style="width: 23%"></div>
                                </div>
                            </div>
                            <span class="text-info fw-bold">23%</span>
                        </div>
                        <small class="text-muted">Users who referred friends</small>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<?= $this->endSection() ?>
