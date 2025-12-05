<?= $this->extend('layout/main') ?>

<?= $this->section('content') ?>

<div class="container-fluid">
    <div class="row">
        <div class="col-12">
            <div class="page-title-box">
                <div class="page-title-right">
                    <ol class="breadcrumb m-0">
                        <li class="breadcrumb-item active">Marketing Staff Dashboard</li>
                    </ol>
                </div>
                <h4 class="page-title">Marketing Staff Dashboard</h4>
                <p class="text-muted">Welcome, <?= esc($currentUser->name) ?> (<?= esc($currentUser->role_name) ?>)</p>
            </div>
        </div>
    </div>

    <!-- Role-based Statistics -->
    <div class="row">
        <?php if (isset($permissions['marketing_campaigns']) && $permissions['marketing_campaigns']): ?>
            <div class="col-xl-3 col-md-6">
                <div class="card">
                    <div class="card-body">
                        <div class="d-flex justify-content-between">
                            <div>
                                <h5 class="text-muted fw-normal mt-0" title="Total Campaigns">Total Campaigns</h5>
                                <h3 class="mt-3 mb-3"><?= number_format($stats['total_campaigns'] ?? 0) ?></h3>
                                <p class="mb-0 text-muted">
                                    <span class="text-success me-2">
                                        <i class="mdi mdi-arrow-up-bold"></i> 12.5%
                                    </span>
                                    <span class="text-nowrap">Since last month</span>
                                </p>
                            </div>
                            <div class="avatar-sm">
                                <span class="avatar-title bg-soft-primary rounded">
                                    <i class="mdi mdi-bullhorn font-20 text-primary"></i>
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
                                <h5 class="text-muted fw-normal mt-0" title="Active Campaigns">Active Campaigns</h5>
                                <h3 class="mt-3 mb-3"><?= number_format($stats['active_campaigns'] ?? 0) ?></h3>
                                <p class="mb-0 text-muted">
                                    <span class="text-success me-2">
                                        <i class="mdi mdi-arrow-up-bold"></i> 8.2%
                                    </span>
                                    <span class="text-nowrap">Currently running</span>
                                </p>
                            </div>
                            <div class="avatar-sm">
                                <span class="avatar-title bg-soft-success rounded">
                                    <i class="mdi mdi-play-circle font-20 text-success"></i>
                                </span>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        <?php endif; ?>

        <?php if (isset($permissions['email_marketing']) && $permissions['email_marketing']): ?>
            <div class="col-xl-3 col-md-6">
                <div class="card">
                    <div class="card-body">
                        <div class="d-flex justify-content-between">
                            <div>
                                <h5 class="text-muted fw-normal mt-0" title="Total Subscribers">Total Subscribers</h5>
                                <h3 class="mt-3 mb-3"><?= number_format($stats['total_subscribers'] ?? 0) ?></h3>
                                <p class="mb-0 text-muted">
                                    <span class="text-success me-2">
                                        <i class="mdi mdi-arrow-up-bold"></i> 15.3%
                                    </span>
                                    <span class="text-nowrap">Email list growth</span>
                                </p>
                            </div>
                            <div class="avatar-sm">
                                <span class="avatar-title bg-soft-info rounded">
                                    <i class="mdi mdi-email-multiple font-20 text-info"></i>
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
                                <h5 class="text-muted fw-normal mt-0" title="Active Subscribers">Active Subscribers</h5>
                                <h3 class="mt-3 mb-3"><?= number_format($stats['active_subscribers'] ?? 0) ?></h3>
                                <p class="mb-0 text-muted">
                                    <span class="text-success me-2">
                                        <i class="mdi mdi-arrow-up-bold"></i> 5.1%
                                    </span>
                                    <span class="text-nowrap">Engaged users</span>
                                </p>
                            </div>
                            <div class="avatar-sm">
                                <span class="avatar-title bg-soft-warning rounded">
                                    <i class="mdi mdi-account-check font-20 text-warning"></i>
                                </span>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        <?php endif; ?>

        <?php if (isset($permissions['marketing_analytics']) && $permissions['marketing_analytics']): ?>
            <div class="col-xl-3 col-md-6">
                <div class="card">
                    <div class="card-body">
                        <div class="d-flex justify-content-between">
                            <div>
                                <h5 class="text-muted fw-normal mt-0" title="Total Revenue">Total Revenue</h5>
                                <h3 class="mt-3 mb-3">$<?= number_format($stats['total_revenue'] ?? 0, 2) ?></h3>
                                <p class="mb-0 text-muted">
                                    <span class="text-success me-2">
                                        <i class="mdi mdi-arrow-up-bold"></i> 18.7%
                                    </span>
                                    <span class="text-nowrap">Revenue growth</span>
                                </p>
                            </div>
                            <div class="avatar-sm">
                                <span class="avatar-title bg-soft-success rounded">
                                    <i class="mdi mdi-currency-usd font-20 text-success"></i>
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
                                <h3 class="mt-3 mb-3"><?= number_format($stats['total_enrollments'] ?? 0) ?></h3>
                                <p class="mb-0 text-muted">
                                    <span class="text-success me-2">
                                        <i class="mdi mdi-arrow-up-bold"></i> 22.1%
                                    </span>
                                    <span class="text-nowrap">Student growth</span>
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
        <?php endif; ?>

        <?php if (isset($permissions['promotional_offers']) && $permissions['promotional_offers']): ?>
            <div class="col-xl-3 col-md-6">
                <div class="card">
                    <div class="card-body">
                        <div class="d-flex justify-content-between">
                            <div>
                                <h5 class="text-muted fw-normal mt-0" title="Total Offers">Total Offers</h5>
                                <h3 class="mt-3 mb-3"><?= number_format($stats['total_offers'] ?? 0) ?></h3>
                                <p class="mb-0 text-muted">
                                    <span class="text-success me-2">
                                        <i class="mdi mdi-arrow-up-bold"></i> 9.3%
                                    </span>
                                    <span class="text-nowrap">Active promotions</span>
                                </p>
                            </div>
                            <div class="avatar-sm">
                                <span class="avatar-title bg-soft-warning rounded">
                                    <i class="mdi mdi-tag-multiple font-20 text-warning"></i>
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
                                <h5 class="text-muted fw-normal mt-0" title="Active Offers">Active Offers</h5>
                                <h3 class="mt-3 mb-3"><?= number_format($stats['active_offers'] ?? 0) ?></h3>
                                <p class="mb-0 text-muted">
                                    <span class="text-success me-2">
                                        <i class="mdi mdi-arrow-up-bold"></i> 6.8%
                                    </span>
                                    <span class="text-nowrap">Currently running</span>
                                </p>
                            </div>
                            <div class="avatar-sm">
                                <span class="avatar-title bg-soft-info rounded">
                                    <i class="mdi mdi-tag-check font-20 text-info"></i>
                                </span>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        <?php endif; ?>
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
                        <?php if (isset($permissions['marketing_campaigns']) && $permissions['marketing_campaigns']): ?>
                            <div class="col-md-3 mb-3">
                                <a href="<?= base_url('admin/marketing-staff/campaigns') ?>" class="btn btn-primary w-100">
                                    <i class="mdi mdi-bullhorn me-2"></i>
                                    View Campaigns
                                </a>
                            </div>
                        <?php endif; ?>

                        <?php if (isset($permissions['email_marketing']) && $permissions['email_marketing']): ?>
                            <div class="col-md-3 mb-3">
                                <a href="<?= base_url('admin/marketing-staff/email-marketing') ?>" class="btn btn-info w-100">
                                    <i class="mdi mdi-email-multiple me-2"></i>
                                    Email Marketing
                                </a>
                            </div>
                        <?php endif; ?>

                        <?php if (isset($permissions['marketing_analytics']) && $permissions['marketing_analytics']): ?>
                            <div class="col-md-3 mb-3">
                                <a href="<?= base_url('admin/marketing-staff/analytics') ?>" class="btn btn-success w-100">
                                    <i class="mdi mdi-chart-line me-2"></i>
                                    View Analytics
                                </a>
                            </div>
                        <?php endif; ?>

                        <?php if (isset($permissions['promotional_offers']) && $permissions['promotional_offers']): ?>
                            <div class="col-md-3 mb-3">
                                <a href="<?= base_url('admin/marketing-staff/promotional-offers') ?>" class="btn btn-warning w-100">
                                    <i class="mdi mdi-tag-multiple me-2"></i>
                                    Promotional Offers
                                </a>
                            </div>
                        <?php endif; ?>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Recent Activity -->
    <div class="row">
        <div class="col-12">
            <div class="card">
                <div class="card-header">
                    <h4 class="header-title">Recent Activity</h4>
                </div>
                <div class="card-body">
                    <div class="text-center py-4">
                        <div class="text-muted">
                            <i class="mdi mdi-chart-timeline-variant font-24 mb-2"></i>
                            <h5>No recent activity</h5>
                            <p>Your marketing activities will appear here.</p>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<?= $this->endSection() ?>
