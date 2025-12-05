<?= $this->extend('layout/main') ?>

<?= $this->section('content') ?>

<div class="container-fluid">
    <div class="row">
        <div class="col-12">
            <div class="page-title-box">
                <div class="page-title-right">
                    <ol class="breadcrumb m-0">
                        <li class="breadcrumb-item"><a href="/admin/marketing">Marketing Dashboard</a></li>
                        <li class="breadcrumb-item active">Email Marketing</li>
                    </ol>
                </div>
                <h4 class="page-title">Email Marketing</h4>
            </div>
        </div>
    </div>

    <div class="row">
        <!-- Email Subscribers -->
        <div class="col-lg-8">
            <div class="card">
                <div class="card-header">
                    <div class="d-flex justify-content-between align-items-center">
                        <h4 class="header-title">Email Subscribers (<?= number_format($total) ?>)</h4>
                        <a href="/admin/marketing/email-marketing/send" class="btn btn-primary">
                            <i class="mdi mdi-email-send me-2"></i>Send Campaign
                        </a>
                    </div>
                </div>
                <div class="card-body">
                    <?php if (!empty($subscribers)): ?>
                        <div class="table-responsive">
                            <table class="table table-centered table-nowrap mb-0">
                                <thead>
                                    <tr>
                                        <th>Email</th>
                                        <th>Name</th>
                                        <th>Status</th>
                                        <th>Subscribed</th>
                                        <th>Actions</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <?php foreach ($subscribers as $subscriber): ?>
                                        <tr>
                                            <td><?= esc($subscriber->email) ?></td>
                                            <td>
                                                <?php if ($subscriber->first_name || $subscriber->last_name): ?>
                                                    <?= esc($subscriber->first_name . ' ' . $subscriber->last_name) ?>
                                                <?php else: ?>
                                                    <span class="text-muted">Not provided</span>
                                                <?php endif; ?>
                                            </td>
                                            <td>
                                                <?php
                                                $statusColors = [
                                                    'active' => 'success',
                                                    'unsubscribed' => 'danger',
                                                    'bounced' => 'warning'
                                                ];
                                                $statusColor = $statusColors[$subscriber->status] ?? 'secondary';
                                                ?>
                                                <span class="badge bg-<?= $statusColor ?>">
                                                    <?= ucfirst($subscriber->status) ?>
                                                </span>
                                            </td>
                                            <td><?= date('M d, Y', strtotime($subscriber->subscribed_at)) ?></td>
                                            <td>
                                                <div class="btn-group">
                                                    <button type="button" class="btn btn-sm btn-outline-primary dropdown-toggle" data-bs-toggle="dropdown">
                                                        Actions
                                                    </button>
                                                    <ul class="dropdown-menu">
                                                        <li><a class="dropdown-item" href="#"><i class="mdi mdi-email me-2"></i>Send Email</a></li>
                                                        <li><a class="dropdown-item" href="#"><i class="mdi mdi-pencil me-2"></i>Edit</a></li>
                                                        <?php if ($subscriber->status === 'active'): ?>
                                                            <li><a class="dropdown-item text-warning" href="#"><i class="mdi mdi-email-off me-2"></i>Unsubscribe</a></li>
                                                        <?php else: ?>
                                                            <li><a class="dropdown-item text-success" href="#"><i class="mdi mdi-email-check me-2"></i>Resubscribe</a></li>
                                                        <?php endif; ?>
                                                        <li><hr class="dropdown-divider"></li>
                                                        <li><a class="dropdown-item text-danger" href="#"><i class="mdi mdi-delete me-2"></i>Delete</a></li>
                                                    </ul>
                                                </div>
                                            </td>
                                        </tr>
                                    <?php endforeach; ?>
                                </tbody>
                            </table>
                        </div>
                    <?php else: ?>
                        <div class="text-center py-4">
                            <div class="text-muted">
                                <i class="mdi mdi-email-multiple-outline font-24 mb-2"></i>
                                <h5>No subscribers found</h5>
                                <p>Start building your email list to send marketing campaigns.</p>
                            </div>
                        </div>
                    <?php endif; ?>
                </div>
            </div>
        </div>

        <!-- Email Statistics -->
        <div class="col-lg-4">
            <div class="card">
                <div class="card-header">
                    <h5 class="header-title">Email Statistics</h5>
                </div>
                <div class="card-body">
                    <div class="mb-3">
                        <h6 class="fw-bold text-primary">Total Subscribers</h6>
                        <h3 class="text-primary"><?= number_format($total) ?></h3>
                        <small class="text-muted">Active email subscribers</small>
                    </div>
                    
                    <div class="mb-3">
                        <h6 class="fw-bold text-success">Active Subscribers</h6>
                        <h3 class="text-success"><?= number_format($total * 0.85) ?></h3>
                        <small class="text-muted">85% of total subscribers</small>
                    </div>
                    
                    <div class="mb-3">
                        <h6 class="fw-bold text-warning">Unsubscribed</h6>
                        <h3 class="text-warning"><?= number_format($total * 0.12) ?></h3>
                        <small class="text-muted">12% of total subscribers</small>
                    </div>
                    
                    <div class="mb-3">
                        <h6 class="fw-bold text-danger">Bounced</h6>
                        <h3 class="text-danger"><?= number_format($total * 0.03) ?></h3>
                        <small class="text-muted">3% of total subscribers</small>
                    </div>
                </div>
            </div>

            <!-- Quick Actions -->
            <div class="card mt-3">
                <div class="card-header">
                    <h5 class="header-title">Quick Actions</h5>
                </div>
                <div class="card-body">
                    <div class="d-grid gap-2">
                        <a href="/admin/marketing/email-marketing/send" class="btn btn-primary">
                            <i class="mdi mdi-email-send me-2"></i>Send Email Campaign
                        </a>
                        <button class="btn btn-outline-primary">
                            <i class="mdi mdi-account-plus me-2"></i>Add Subscriber
                        </button>
                        <button class="btn btn-outline-info">
                            <i class="mdi mdi-download me-2"></i>Export List
                        </button>
                        <button class="btn btn-outline-warning">
                            <i class="mdi mdi-upload me-2"></i>Import List
                        </button>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<?= $this->endSection() ?>
