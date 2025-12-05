<?= $this->extend('layout/default') ?>

<?= $this->section('title') ?><?= $title ?? 'Legal & Compliance Dashboard' ?><?= $this->endSection() ?>

<?= $this->section('content') ?>
<div class="container-fluid">
    <!-- Page Header -->
    <div class="d-sm-flex align-items-center justify-content-between mb-4">
        <h1 class="h3 mb-0 text-gray-800">
            <i class="fas fa-balance-scale text-primary"></i> Legal & Compliance Dashboard
        </h1>
        <div>
            <a href="<?= base_url('admin/legal-compliance/legal-issues') ?>" class="btn btn-primary btn-sm">
                <i class="fas fa-exclamation-triangle"></i> View All Issues
            </a>
        </div>
    </div>

    <!-- Statistics Cards -->
    <div class="row">
        <div class="col-xl-3 col-md-6 mb-4">
            <div class="card border-left-primary shadow h-100 py-2">
                <div class="card-body">
                    <div class="row no-gutters align-items-center">
                        <div class="col mr-2">
                            <div class="text-xs font-weight-bold text-primary text-uppercase mb-1">
                                Total Legal Issues
                            </div>
                            <div class="h5 mb-0 font-weight-bold text-gray-800"><?= $stats['total_legal_issues'] ?></div>
                        </div>
                        <div class="col-auto">
                            <i class="fas fa-exclamation-triangle fa-2x text-gray-300"></i>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <div class="col-xl-3 col-md-6 mb-4">
            <div class="card border-left-warning shadow h-100 py-2">
                <div class="card-body">
                    <div class="row no-gutters align-items-center">
                        <div class="col mr-2">
                            <div class="text-xs font-weight-bold text-warning text-uppercase mb-1">
                                Pending Issues
                            </div>
                            <div class="h5 mb-0 font-weight-bold text-gray-800"><?= $stats['pending_legal_issues'] ?></div>
                        </div>
                        <div class="col-auto">
                            <i class="fas fa-clock fa-2x text-gray-300"></i>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <div class="col-xl-3 col-md-6 mb-4">
            <div class="card border-left-success shadow h-100 py-2">
                <div class="card-body">
                    <div class="row no-gutters align-items-center">
                        <div class="col mr-2">
                            <div class="text-xs font-weight-bold text-success text-uppercase mb-1">
                                Resolved Issues
                            </div>
                            <div class="h5 mb-0 font-weight-bold text-gray-800"><?= $stats['resolved_legal_issues'] ?></div>
                        </div>
                        <div class="col-auto">
                            <i class="fas fa-check-circle fa-2x text-gray-300"></i>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <div class="col-xl-3 col-md-6 mb-4">
            <div class="card border-left-info shadow h-100 py-2">
                <div class="card-body">
                    <div class="row no-gutters align-items-center">
                        <div class="col mr-2">
                            <div class="text-xs font-weight-bold text-info text-uppercase mb-1">
                                Copyright Claims
                            </div>
                            <div class="h5 mb-0 font-weight-bold text-gray-800"><?= $stats['copyright_claims'] ?></div>
                        </div>
                        <div class="col-auto">
                            <i class="fas fa-copyright fa-2x text-gray-300"></i>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Quick Actions -->
    <div class="row mb-4">
        <div class="col-12">
            <div class="card shadow">
                <div class="card-header py-3">
                    <h6 class="m-0 font-weight-bold text-primary">Quick Actions</h6>
                </div>
                <div class="card-body">
                    <div class="row">
                        <div class="col-md-3 mb-3">
                            <a href="<?= base_url('admin/legal-compliance/legal-issues') ?>" class="btn btn-outline-primary btn-block">
                                <i class="fas fa-exclamation-triangle"></i><br>
                                Legal Issues
                            </a>
                        </div>
                        <div class="col-md-3 mb-3">
                            <a href="<?= base_url('admin/legal-compliance/terms-management') ?>" class="btn btn-outline-secondary btn-block">
                                <i class="fas fa-file-contract"></i><br>
                                Terms of Service
                            </a>
                        </div>
                        <div class="col-md-3 mb-3">
                            <a href="<?= base_url('admin/legal-compliance/privacy-management') ?>" class="btn btn-outline-info btn-block">
                                <i class="fas fa-shield-alt"></i><br>
                                Privacy Policy
                            </a>
                        </div>
                        <div class="col-md-3 mb-3">
                            <a href="<?= base_url('admin/legal-compliance/copyright-management') ?>" class="btn btn-outline-warning btn-block">
                                <i class="fas fa-copyright"></i><br>
                                Copyright Management
                            </a>
                        </div>
                    </div>
                    <div class="row">
                        <div class="col-md-3 mb-3">
                            <a href="<?= base_url('admin/legal-compliance/contract-management') ?>" class="btn btn-outline-success btn-block">
                                <i class="fas fa-handshake"></i><br>
                                Contracts
                            </a>
                        </div>
                        <div class="col-md-3 mb-3">
                            <a href="<?= base_url('admin/legal-compliance/compliance-reports') ?>" class="btn btn-outline-dark btn-block">
                                <i class="fas fa-chart-bar"></i><br>
                                Compliance Reports
                            </a>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Recent Legal Issues -->
    <div class="row">
        <div class="col-12">
            <div class="card shadow">
                <div class="card-header py-3 d-flex flex-row align-items-center justify-content-between">
                    <h6 class="m-0 font-weight-bold text-primary">Recent Legal Issues</h6>
                    <a href="<?= base_url('admin/legal-compliance/legal-issues') ?>" class="btn btn-primary btn-sm">
                        View All
                    </a>
                </div>
                <div class="card-body">
                    <?php if (empty($recentIssues)): ?>
                        <div class="text-center py-4">
                            <i class="fas fa-check-circle fa-3x text-success mb-3"></i>
                            <h5>No Legal Issues</h5>
                            <p class="text-muted">All legal matters are currently resolved.</p>
                        </div>
                    <?php else: ?>
                        <div class="table-responsive">
                            <table class="table table-bordered" width="100%" cellspacing="0">
                                <thead>
                                    <tr>
                                        <th>Issue</th>
                                        <th>Type</th>
                                        <th>Status</th>
                                        <th>Reported By</th>
                                        <th>Course</th>
                                        <th>Date</th>
                                        <th>Actions</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <?php foreach ($recentIssues as $issue): ?>
                                        <tr>
                                            <td>
                                                <strong><?= esc($issue->title) ?></strong>
                                                <?php if ($issue->priority === 'urgent'): ?>
                                                    <span class="badge badge-danger">Urgent</span>
                                                <?php elseif ($issue->priority === 'high'): ?>
                                                    <span class="badge badge-warning">High</span>
                                                <?php endif; ?>
                                            </td>
                                            <td>
                                                <?php
                                                $typeColors = [
                                                    'copyright' => 'danger',
                                                    'privacy' => 'info',
                                                    'terms' => 'warning',
                                                    'defamation' => 'dark',
                                                    'other' => 'secondary'
                                                ];
                                                $typeColor = $typeColors[$issue->type] ?? 'secondary';
                                                ?>
                                                <span class="badge badge-<?= $typeColor ?>"><?= ucfirst($issue->type) ?></span>
                                            </td>
                                            <td>
                                                <?php
                                                $statusColors = [
                                                    'pending' => 'warning',
                                                    'under_review' => 'info',
                                                    'resolved' => 'success',
                                                    'dismissed' => 'secondary'
                                                ];
                                                $statusColor = $statusColors[$issue->status] ?? 'secondary';
                                                ?>
                                                <span class="badge badge-<?= $statusColor ?>"><?= ucfirst(str_replace('_', ' ', $issue->status)) ?></span>
                                            </td>
                                            <td><?= esc($issue->reported_by_name ?? 'Anonymous') ?></td>
                                            <td><?= esc($issue->course_title ?? 'N/A') ?></td>
                                            <td><?= date('M j, Y', strtotime($issue->created_at)) ?></td>
                                            <td>
                                                <a href="<?= base_url('admin/legal-compliance/legal-issues/' . $issue->id) ?>" class="btn btn-sm btn-primary">
                                                    <i class="fas fa-eye"></i> View
                                                </a>
                                            </td>
                                        </tr>
                                    <?php endforeach; ?>
                                </tbody>
                            </table>
                        </div>
                    <?php endif; ?>
                </div>
            </div>
        </div>
    </div>
</div>
<?= $this->endSection() ?>

<?= $this->section('scripts') ?>
<script>
$(document).ready(function() {
    // Add any JavaScript functionality here
});
</script>
<?= $this->endSection() ?>
