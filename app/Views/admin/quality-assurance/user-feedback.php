<?= $this->extend('layout/main') ?>

<?= $this->section('content') ?>

<div class="container-fluid py-4">
    <!-- Page Header -->
    <div class="d-flex justify-content-between align-items-center mb-4">
        <div>
            <h1 class="h3 fw-bold mb-1">User Experience Feedback</h1>
            <p class="text-muted mb-0">Manage and respond to user feedback and bug reports</p>
        </div>
        <div class="d-flex gap-2">
            <a href="<?= base_url('admin/quality-assurance') ?>" class="btn btn-outline-secondary">
                <i class="fas fa-arrow-left me-2"></i>Back to QA Dashboard
            </a>
        </div>
    </div>

    <!-- Filters -->
    <div class="card border-0 shadow-sm mb-4">
        <div class="card-body">
            <form method="get" class="row g-3">
                <div class="col-md-3">
                    <label for="feedback_type" class="form-label">Feedback Type</label>
                    <select name="feedback_type" id="feedback_type" class="form-select">
                        <option value="">All Types</option>
                        <option value="bug_report" <?= $feedbackType === 'bug_report' ? 'selected' : '' ?>>Bug Report</option>
                        <option value="feature_request" <?= $feedbackType === 'feature_request' ? 'selected' : '' ?>>Feature Request</option>
                        <option value="usability_issue" <?= $feedbackType === 'usability_issue' ? 'selected' : '' ?>>Usability Issue</option>
                        <option value="performance_issue" <?= $feedbackType === 'performance_issue' ? 'selected' : '' ?>>Performance Issue</option>
                        <option value="general" <?= $feedbackType === 'general' ? 'selected' : '' ?>>General</option>
                    </select>
                </div>
                <div class="col-md-3">
                    <label for="status" class="form-label">Status</label>
                    <select name="status" id="status" class="form-select">
                        <option value="">All Statuses</option>
                        <option value="open" <?= $status === 'open' ? 'selected' : '' ?>>Open</option>
                        <option value="in_progress" <?= $status === 'in_progress' ? 'selected' : '' ?>>In Progress</option>
                        <option value="resolved" <?= $status === 'resolved' ? 'selected' : '' ?>>Resolved</option>
                        <option value="closed" <?= $status === 'closed' ? 'selected' : '' ?>>Closed</option>
                    </select>
                </div>
                <div class="col-md-3">
                    <label for="severity" class="form-label">Severity</label>
                    <select name="severity" id="severity" class="form-select">
                        <option value="">All Severities</option>
                        <option value="low" <?= $severity === 'low' ? 'selected' : '' ?>>Low</option>
                        <option value="medium" <?= $severity === 'medium' ? 'selected' : '' ?>>Medium</option>
                        <option value="high" <?= $severity === 'high' ? 'selected' : '' ?>>High</option>
                        <option value="critical" <?= $severity === 'critical' ? 'selected' : '' ?>>Critical</option>
                    </select>
                </div>
                <div class="col-md-3">
                    <label class="form-label">&nbsp;</label>
                    <div class="d-grid">
                        <button type="submit" class="btn btn-primary">
                            <i class="fas fa-search me-2"></i>Filter
                        </button>
                    </div>
                </div>
            </form>
        </div>
    </div>

    <!-- Statistics -->
    <div class="row mb-4">
        <div class="col-md-3">
            <div class="card border-0 shadow-sm">
                <div class="card-body text-center">
                    <h4 class="text-primary mb-1"><?= $total ?></h4>
                    <p class="text-muted mb-0">Total Feedback</p>
                </div>
            </div>
        </div>
        <div class="col-md-3">
            <div class="card border-0 shadow-sm">
                <div class="card-body text-center">
                    <h4 class="text-warning mb-1">
                        <?= array_reduce($feedback, function($carry, $item) { 
                            return $carry + ($item->status === 'open' ? 1 : 0); 
                        }, 0) ?>
                    </h4>
                    <p class="text-muted mb-0">Open</p>
                </div>
            </div>
        </div>
        <div class="col-md-3">
            <div class="card border-0 shadow-sm">
                <div class="card-body text-center">
                    <h4 class="text-info mb-1">
                        <?= array_reduce($feedback, function($carry, $item) { 
                            return $carry + ($item->status === 'in_progress' ? 1 : 0); 
                        }, 0) ?>
                    </h4>
                    <p class="text-muted mb-0">In Progress</p>
                </div>
            </div>
        </div>
        <div class="col-md-3">
            <div class="card border-0 shadow-sm">
                <div class="card-body text-center">
                    <h4 class="text-success mb-1">
                        <?= array_reduce($feedback, function($carry, $item) { 
                            return $carry + ($item->status === 'resolved' ? 1 : 0); 
                        }, 0) ?>
                    </h4>
                    <p class="text-muted mb-0">Resolved</p>
                </div>
            </div>
        </div>
    </div>

    <!-- Feedback Table -->
    <div class="card border-0 shadow-sm">
        <div class="card-header bg-transparent border-0">
            <h5 class="mb-0">User Feedback</h5>
        </div>
        <div class="card-body">
            <?php if (empty($feedback)): ?>
                <div class="text-center py-5">
                    <i class="fas fa-comments text-muted fa-3x mb-3"></i>
                    <h5 class="text-muted">No feedback found</h5>
                    <p class="text-muted">No user feedback matches your current filters.</p>
                </div>
            <?php else: ?>
                <div class="table-responsive">
                    <table class="table table-hover">
                        <thead>
                            <tr>
                                <th>Subject</th>
                                <th>User</th>
                                <th>Type</th>
                                <th>Severity</th>
                                <th>Status</th>
                                <th>Assigned To</th>
                                <th>Date</th>
                                <th>Actions</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php foreach ($feedback as $item): ?>
                                <tr>
                                    <td>
                                        <div>
                                            <h6 class="mb-1"><?= esc($item->subject) ?></h6>
                                            <small class="text-muted">
                                                <?= esc(substr($item->description, 0, 100)) ?><?= strlen($item->description) > 100 ? '...' : '' ?>
                                            </small>
                                        </div>
                                    </td>
                                    <td>
                                        <span class="text-muted"><?= esc($item->user_name) ?></span>
                                    </td>
                                    <td>
                                        <span class="badge bg-<?= $item->feedback_type === 'bug_report' ? 'danger' : ($item->feedback_type === 'feature_request' ? 'warning' : 'info') ?>">
                                            <?= ucfirst(str_replace('_', ' ', $item->feedback_type)) ?>
                                        </span>
                                    </td>
                                    <td>
                                        <span class="badge bg-<?= $item->severity === 'critical' ? 'danger' : ($item->severity === 'high' ? 'warning' : ($item->severity === 'medium' ? 'info' : 'secondary')) ?>">
                                            <?= ucfirst($item->severity) ?>
                                        </span>
                                    </td>
                                    <td>
                                        <span class="badge bg-<?= $item->status === 'open' ? 'warning' : ($item->status === 'in_progress' ? 'info' : ($item->status === 'resolved' ? 'success' : 'secondary')) ?>">
                                            <?= ucfirst(str_replace('_', ' ', $item->status)) ?>
                                        </span>
                                    </td>
                                    <td>
                                        <span class="text-muted"><?= esc($item->assigned_to_name) ?: 'Unassigned' ?></span>
                                    </td>
                                    <td>
                                        <small class="text-muted">
                                            <?= date('M j, Y', strtotime($item->created_at)) ?>
                                        </small>
                                    </td>
                                    <td>
                                        <div class="btn-group btn-group-sm">
                                            <a href="<?= base_url('admin/quality-assurance/user-feedback/' . $item->id) ?>" 
                                               class="btn btn-outline-primary">
                                                <i class="fas fa-eye"></i>
                                            </a>
                                            <button type="button" class="btn btn-outline-info" 
                                                    data-bs-toggle="modal" 
                                                    data-bs-target="#feedbackModal<?= $item->id ?>">
                                                <i class="fas fa-info-circle"></i>
                                            </button>
                                        </div>
                                    </td>
                                </tr>

                                <!-- Feedback Details Modal -->
                                <div class="modal fade" id="feedbackModal<?= $item->id ?>" tabindex="-1">
                                    <div class="modal-dialog modal-lg">
                                        <div class="modal-content">
                                            <div class="modal-header">
                                                <h5 class="modal-title">Feedback Details</h5>
                                                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                                            </div>
                                            <div class="modal-body">
                                                <div class="row mb-3">
                                                    <div class="col-md-6">
                                                        <strong>Subject:</strong> <?= esc($item->subject) ?>
                                                    </div>
                                                    <div class="col-md-6">
                                                        <strong>User:</strong> <?= esc($item->user_name) ?>
                                                    </div>
                                                </div>
                                                
                                                <div class="row mb-3">
                                                    <div class="col-md-4">
                                                        <strong>Type:</strong> 
                                                        <span class="badge bg-<?= $item->feedback_type === 'bug_report' ? 'danger' : ($item->feedback_type === 'feature_request' ? 'warning' : 'info') ?>">
                                                            <?= ucfirst(str_replace('_', ' ', $item->feedback_type)) ?>
                                                        </span>
                                                    </div>
                                                    <div class="col-md-4">
                                                        <strong>Severity:</strong> 
                                                        <span class="badge bg-<?= $item->severity === 'critical' ? 'danger' : ($item->severity === 'high' ? 'warning' : ($item->severity === 'medium' ? 'info' : 'secondary')) ?>">
                                                            <?= ucfirst($item->severity) ?>
                                                        </span>
                                                    </div>
                                                    <div class="col-md-4">
                                                        <strong>Status:</strong> 
                                                        <span class="badge bg-<?= $item->status === 'open' ? 'warning' : ($item->status === 'in_progress' ? 'info' : ($item->status === 'resolved' ? 'success' : 'secondary')) ?>">
                                                            <?= ucfirst(str_replace('_', ' ', $item->status)) ?>
                                                        </span>
                                                    </div>
                                                </div>

                                                <div class="row mb-3">
                                                    <div class="col-md-6">
                                                        <strong>Device:</strong> <?= ucfirst($item->device_type) ?>
                                                    </div>
                                                    <div class="col-md-6">
                                                        <strong>Browser:</strong> <?= esc($item->browser) ?: 'Unknown' ?>
                                                    </div>
                                                </div>

                                                <?php if ($item->page_url): ?>
                                                    <div class="mb-3">
                                                        <strong>Page URL:</strong>
                                                        <p class="mb-0"><a href="<?= esc($item->page_url) ?>" target="_blank"><?= esc($item->page_url) ?></a></p>
                                                    </div>
                                                <?php endif; ?>

                                                <div class="mb-3">
                                                    <strong>Description:</strong>
                                                    <p class="mb-0"><?= esc($item->description) ?></p>
                                                </div>

                                                <?php if ($item->assigned_to_name): ?>
                                                    <div class="mb-3">
                                                        <strong>Assigned To:</strong> <?= esc($item->assigned_to_name) ?>
                                                    </div>
                                                <?php endif; ?>

                                                <?php if ($item->resolution_notes): ?>
                                                    <div class="mb-3">
                                                        <strong>Resolution Notes:</strong>
                                                        <p class="mb-0"><?= esc($item->resolution_notes) ?></p>
                                                    </div>
                                                <?php endif; ?>
                                            </div>
                                            <div class="modal-footer">
                                                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Close</button>
                                                <a href="<?= base_url('admin/quality-assurance/user-feedback/' . $item->id) ?>" 
                                                   class="btn btn-primary">View Full Details</a>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            <?php endforeach; ?>
                        </tbody>
                    </table>
                </div>

                <!-- Pagination -->
                <?php if (isset($pager)): ?>
                    <div class="d-flex justify-content-center mt-4">
                        <?= $pager->links() ?>
                    </div>
                <?php endif; ?>
            <?php endif; ?>
        </div>
    </div>
</div>

<?= $this->endSection() ?>
