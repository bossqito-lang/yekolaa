<?= $this->extend('layout/main') ?>

<?= $this->section('content') ?>

<div class="container-fluid py-4">
    <!-- Page Header -->
    <div class="d-flex justify-content-between align-items-center mb-4">
        <div>
            <h1 class="h3 fw-bold mb-1">Testing Reports</h1>
            <p class="text-muted mb-0">Manage and track platform testing activities</p>
        </div>
        <div class="d-flex gap-2">
            <a href="<?= base_url('admin/quality-assurance/testing-reports/create') ?>" class="btn btn-primary">
                <i class="fas fa-plus me-2"></i>Create Test Report
            </a>
            <a href="<?= base_url('admin/quality-assurance') ?>" class="btn btn-outline-secondary">
                <i class="fas fa-arrow-left me-2"></i>Back to QA Dashboard
            </a>
        </div>
    </div>

    <!-- Filters -->
    <div class="card border-0 shadow-sm mb-4">
        <div class="card-body">
            <form method="get" class="row g-3">
                <div class="col-md-4">
                    <label for="test_type" class="form-label">Test Type</label>
                    <select name="test_type" id="test_type" class="form-select">
                        <option value="">All Types</option>
                        <option value="functional" <?= $testType === 'functional' ? 'selected' : '' ?>>Functional</option>
                        <option value="performance" <?= $testType === 'performance' ? 'selected' : '' ?>>Performance</option>
                        <option value="usability" <?= $testType === 'usability' ? 'selected' : '' ?>>Usability</option>
                        <option value="accessibility" <?= $testType === 'accessibility' ? 'selected' : '' ?>>Accessibility</option>
                        <option value="security" <?= $testType === 'security' ? 'selected' : '' ?>>Security</option>
                    </select>
                </div>
                <div class="col-md-4">
                    <label for="status" class="form-label">Status</label>
                    <select name="status" id="status" class="form-select">
                        <option value="">All Statuses</option>
                        <option value="passed" <?= $status === 'passed' ? 'selected' : '' ?>>Passed</option>
                        <option value="failed" <?= $status === 'failed' ? 'selected' : '' ?>>Failed</option>
                        <option value="blocked" <?= $status === 'blocked' ? 'selected' : '' ?>>Blocked</option>
                        <option value="skipped" <?= $status === 'skipped' ? 'selected' : '' ?>>Skipped</option>
                    </select>
                </div>
                <div class="col-md-4">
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
                    <p class="text-muted mb-0">Total Tests</p>
                </div>
            </div>
        </div>
        <div class="col-md-3">
            <div class="card border-0 shadow-sm">
                <div class="card-body text-center">
                    <h4 class="text-success mb-1">
                        <?= array_reduce($reports, function($carry, $item) { 
                            return $carry + ($item->status === 'passed' ? 1 : 0); 
                        }, 0) ?>
                    </h4>
                    <p class="text-muted mb-0">Passed</p>
                </div>
            </div>
        </div>
        <div class="col-md-3">
            <div class="card border-0 shadow-sm">
                <div class="card-body text-center">
                    <h4 class="text-danger mb-1">
                        <?= array_reduce($reports, function($carry, $item) { 
                            return $carry + ($item->status === 'failed' ? 1 : 0); 
                        }, 0) ?>
                    </h4>
                    <p class="text-muted mb-0">Failed</p>
                </div>
            </div>
        </div>
        <div class="col-md-3">
            <div class="card border-0 shadow-sm">
                <div class="card-body text-center">
                    <h4 class="text-warning mb-1">
                        <?= array_reduce($reports, function($carry, $item) { 
                            return $carry + ($item->status === 'blocked' ? 1 : 0); 
                        }, 0) ?>
                    </h4>
                    <p class="text-muted mb-0">Blocked</p>
                </div>
            </div>
        </div>
    </div>

    <!-- Reports Table -->
    <div class="card border-0 shadow-sm">
        <div class="card-header bg-transparent border-0">
            <h5 class="mb-0">Testing Reports</h5>
        </div>
        <div class="card-body">
            <?php if (empty($reports)): ?>
                <div class="text-center py-5">
                    <i class="fas fa-bug text-muted fa-3x mb-3"></i>
                    <h5 class="text-muted">No test reports found</h5>
                    <p class="text-muted">No testing reports match your current filters.</p>
                    <a href="<?= base_url('admin/quality-assurance/testing-reports/create') ?>" class="btn btn-primary">
                        <i class="fas fa-plus me-2"></i>Create First Test Report
                    </a>
                </div>
            <?php else: ?>
                <div class="table-responsive">
                    <table class="table table-hover">
                        <thead>
                            <tr>
                                <th>Test Name</th>
                                <th>Type</th>
                                <th>Tester</th>
                                <th>Status</th>
                                <th>Severity</th>
                                <th>Duration</th>
                                <th>Date</th>
                                <th>Actions</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php foreach ($reports as $report): ?>
                                <tr>
                                    <td>
                                        <div>
                                            <h6 class="mb-1"><?= esc($report->test_name) ?></h6>
                                            <?php if ($report->test_environment): ?>
                                                <small class="text-muted"><?= esc($report->test_environment) ?></small>
                                            <?php endif; ?>
                                        </div>
                                    </td>
                                    <td>
                                        <span class="badge bg-info"><?= ucfirst($report->test_type) ?></span>
                                    </td>
                                    <td>
                                        <span class="text-muted"><?= esc($report->tester_name) ?></span>
                                    </td>
                                    <td>
                                        <span class="badge bg-<?= $report->status === 'passed' ? 'success' : ($report->status === 'failed' ? 'danger' : ($report->status === 'blocked' ? 'warning' : 'secondary')) ?>">
                                            <?= ucfirst($report->status) ?>
                                        </span>
                                    </td>
                                    <td>
                                        <span class="badge bg-<?= $report->severity === 'critical' ? 'danger' : ($report->severity === 'high' ? 'warning' : ($report->severity === 'medium' ? 'info' : 'secondary')) ?>">
                                            <?= ucfirst($report->severity) ?>
                                        </span>
                                    </td>
                                    <td>
                                        <?php if ($report->test_duration): ?>
                                            <span class="text-muted"><?= $report->test_duration ?> min</span>
                                        <?php else: ?>
                                            <span class="text-muted">-</span>
                                        <?php endif; ?>
                                    </td>
                                    <td>
                                        <small class="text-muted">
                                            <?= date('M j, Y', strtotime($report->created_at)) ?>
                                        </small>
                                    </td>
                                    <td>
                                        <button type="button" class="btn btn-outline-info btn-sm" 
                                                data-bs-toggle="modal" 
                                                data-bs-target="#reportModal<?= $report->id ?>">
                                            <i class="fas fa-eye"></i> View
                                        </button>
                                    </td>
                                </tr>

                                <!-- Report Details Modal -->
                                <div class="modal fade" id="reportModal<?= $report->id ?>" tabindex="-1">
                                    <div class="modal-dialog modal-xl">
                                        <div class="modal-content">
                                            <div class="modal-header">
                                                <h5 class="modal-title">Test Report Details</h5>
                                                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                                            </div>
                                            <div class="modal-body">
                                                <div class="row mb-3">
                                                    <div class="col-md-6">
                                                        <strong>Test Name:</strong> <?= esc($report->test_name) ?>
                                                    </div>
                                                    <div class="col-md-6">
                                                        <strong>Test Type:</strong> <?= ucfirst($report->test_type) ?>
                                                    </div>
                                                </div>
                                                
                                                <div class="row mb-3">
                                                    <div class="col-md-6">
                                                        <strong>Tester:</strong> <?= esc($report->tester_name) ?>
                                                    </div>
                                                    <div class="col-md-6">
                                                        <strong>Environment:</strong> <?= esc($report->test_environment) ?: 'Not specified' ?>
                                                    </div>
                                                </div>

                                                <div class="row mb-3">
                                                    <div class="col-md-4">
                                                        <strong>Status:</strong> 
                                                        <span class="badge bg-<?= $report->status === 'passed' ? 'success' : ($report->status === 'failed' ? 'danger' : ($report->status === 'blocked' ? 'warning' : 'secondary')) ?>">
                                                            <?= ucfirst($report->status) ?>
                                                        </span>
                                                    </div>
                                                    <div class="col-md-4">
                                                        <strong>Severity:</strong> 
                                                        <span class="badge bg-<?= $report->severity === 'critical' ? 'danger' : ($report->severity === 'high' ? 'warning' : ($report->severity === 'medium' ? 'info' : 'secondary')) ?>">
                                                            <?= ucfirst($report->severity) ?>
                                                        </span>
                                                    </div>
                                                    <div class="col-md-4">
                                                        <strong>Duration:</strong> <?= $report->test_duration ? $report->test_duration . ' min' : 'Not recorded' ?>
                                                    </div>
                                                </div>

                                                <?php if ($report->test_scenario): ?>
                                                    <div class="mb-3">
                                                        <strong>Test Scenario:</strong>
                                                        <p class="mb-0"><?= esc($report->test_scenario) ?></p>
                                                    </div>
                                                <?php endif; ?>

                                                <?php if ($report->test_steps): ?>
                                                    <div class="mb-3">
                                                        <strong>Test Steps:</strong>
                                                        <p class="mb-0"><?= esc($report->test_steps) ?></p>
                                                    </div>
                                                <?php endif; ?>

                                                <?php if ($report->expected_result): ?>
                                                    <div class="mb-3">
                                                        <strong>Expected Result:</strong>
                                                        <p class="mb-0"><?= esc($report->expected_result) ?></p>
                                                    </div>
                                                <?php endif; ?>

                                                <?php if ($report->actual_result): ?>
                                                    <div class="mb-3">
                                                        <strong>Actual Result:</strong>
                                                        <p class="mb-0"><?= esc($report->actual_result) ?></p>
                                                    </div>
                                                <?php endif; ?>

                                                <?php if ($report->bug_description): ?>
                                                    <div class="mb-3">
                                                        <strong>Bug Description:</strong>
                                                        <p class="mb-0"><?= esc($report->bug_description) ?></p>
                                                    </div>
                                                <?php endif; ?>

                                                <?php if ($report->screenshots): ?>
                                                    <div class="mb-3">
                                                        <strong>Screenshots:</strong>
                                                        <p class="mb-0"><?= esc($report->screenshots) ?></p>
                                                    </div>
                                                <?php endif; ?>
                                            </div>
                                            <div class="modal-footer">
                                                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Close</button>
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
