<?= $this->extend('layout/default') ?>

<?= $this->section('title') ?><?= $title ?? 'Legal Issues Management' ?><?= $this->endSection() ?>

<?= $this->section('content') ?>
<div class="container-fluid">
    <!-- Page Header -->
    <div class="d-sm-flex align-items-center justify-content-between mb-4">
        <h1 class="h3 mb-0 text-gray-800">
            <i class="fas fa-exclamation-triangle text-warning"></i> Legal Issues Management
        </h1>
        <div>
            <a href="<?= base_url('admin/legal-compliance') ?>" class="btn btn-secondary btn-sm">
                <i class="fas fa-arrow-left"></i> Back to Dashboard
            </a>
        </div>
    </div>

    <!-- Filters -->
    <div class="row mb-4">
        <div class="col-12">
            <div class="card shadow">
                <div class="card-header py-3">
                    <h6 class="m-0 font-weight-bold text-primary">Filters</h6>
                </div>
                <div class="card-body">
                    <form method="GET" class="row">
                        <div class="col-md-4">
                            <label for="status">Status</label>
                            <select name="status" id="status" class="form-control">
                                <option value="all" <?= $currentStatus === 'all' ? 'selected' : '' ?>>All Status</option>
                                <option value="pending" <?= $currentStatus === 'pending' ? 'selected' : '' ?>>Pending</option>
                                <option value="under_review" <?= $currentStatus === 'under_review' ? 'selected' : '' ?>>Under Review</option>
                                <option value="resolved" <?= $currentStatus === 'resolved' ? 'selected' : '' ?>>Resolved</option>
                                <option value="dismissed" <?= $currentStatus === 'dismissed' ? 'selected' : '' ?>>Dismissed</option>
                            </select>
                        </div>
                        <div class="col-md-4">
                            <label for="type">Type</label>
                            <select name="type" id="type" class="form-control">
                                <option value="all" <?= $currentType === 'all' ? 'selected' : '' ?>>All Types</option>
                                <option value="copyright" <?= $currentType === 'copyright' ? 'selected' : '' ?>>Copyright</option>
                                <option value="privacy" <?= $currentType === 'privacy' ? 'selected' : '' ?>>Privacy</option>
                                <option value="terms" <?= $currentType === 'terms' ? 'selected' : '' ?>>Terms</option>
                                <option value="defamation" <?= $currentType === 'defamation' ? 'selected' : '' ?>>Defamation</option>
                                <option value="other" <?= $currentType === 'other' ? 'selected' : '' ?>>Other</option>
                            </select>
                        </div>
                        <div class="col-md-4">
                            <label>&nbsp;</label>
                            <div>
                                <button type="submit" class="btn btn-primary">
                                    <i class="fas fa-filter"></i> Filter
                                </button>
                                <a href="<?= base_url('admin/legal-compliance/legal-issues') ?>" class="btn btn-secondary">
                                    <i class="fas fa-times"></i> Clear
                                </a>
                            </div>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>

    <!-- Legal Issues Table -->
    <div class="row">
        <div class="col-12">
            <div class="card shadow">
                <div class="card-header py-3">
                    <h6 class="m-0 font-weight-bold text-primary">Legal Issues</h6>
                </div>
                <div class="card-body">
                    <?php if (empty($issues)): ?>
                        <div class="text-center py-4">
                            <i class="fas fa-check-circle fa-3x text-success mb-3"></i>
                            <h5>No Legal Issues Found</h5>
                            <p class="text-muted">No legal issues match your current filters.</p>
                        </div>
                    <?php else: ?>
                        <div class="table-responsive">
                            <table class="table table-bordered" width="100%" cellspacing="0">
                                <thead>
                                    <tr>
                                        <th>Issue</th>
                                        <th>Type</th>
                                        <th>Priority</th>
                                        <th>Status</th>
                                        <th>Reported By</th>
                                        <th>Course</th>
                                        <th>Date</th>
                                        <th>Actions</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <?php foreach ($issues as $issue): ?>
                                        <tr>
                                            <td>
                                                <strong><?= esc($issue->title) ?></strong>
                                                <?php if (strlen($issue->description) > 50): ?>
                                                    <br><small class="text-muted"><?= esc(substr($issue->description, 0, 50)) ?>...</small>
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
                                                $priorityColors = [
                                                    'urgent' => 'danger',
                                                    'high' => 'warning',
                                                    'medium' => 'info',
                                                    'low' => 'secondary'
                                                ];
                                                $priorityColor = $priorityColors[$issue->priority] ?? 'secondary';
                                                ?>
                                                <span class="badge badge-<?= $priorityColor ?>"><?= ucfirst($issue->priority) ?></span>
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
    // Auto-submit form when filters change
    $('#status, #type').change(function() {
        $(this).closest('form').submit();
    });
});
</script>
<?= $this->endSection() ?>
