<?= $this->extend('layout/main') ?>

<?= $this->section('content') ?>

<div class="container-fluid py-4">
    <!-- Page Header -->
    <div class="d-flex justify-content-between align-items-center mb-4">
        <div>
            <h1 class="h3 fw-bold mb-1">Create Test Report</h1>
            <p class="text-muted mb-0">Document testing activities and findings</p>
        </div>
        <div class="d-flex gap-2">
            <a href="<?= base_url('admin/quality-assurance/testing-reports') ?>" class="btn btn-outline-secondary">
                <i class="fas fa-arrow-left me-2"></i>Back to Testing Reports
            </a>
        </div>
    </div>

    <!-- Test Report Form -->
    <div class="row justify-content-center">
        <div class="col-lg-8">
            <div class="card border-0 shadow-sm">
                <div class="card-body p-4">
                    <?php if (session()->getFlashdata('errors')): ?>
                        <div class="alert alert-danger alert-dismissible fade show" role="alert">
                            <i class="fas fa-exclamation-circle me-2"></i>
                            <strong>Please fix the following errors:</strong>
                            <ul class="mb-0 mt-2">
                                <?php foreach (session()->getFlashdata('errors') as $error): ?>
                                    <li><?= $error ?></li>
                                <?php endforeach; ?>
                            </ul>
                            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                        </div>
                    <?php endif; ?>

                    <form action="<?= base_url('admin/quality-assurance/testing-reports/create') ?>" method="post">
                        <?= csrf_field() ?>

                        <!-- Test Name -->
                        <div class="mb-4">
                            <label for="test_name" class="form-label fw-semibold">Test Name *</label>
                            <input type="text" name="test_name" id="test_name" class="form-control" 
                                   value="<?= old('test_name') ?>" 
                                   placeholder="Enter test name" 
                                   required>
                        </div>

                        <!-- Test Type -->
                        <div class="mb-4">
                            <label for="test_type" class="form-label fw-semibold">Test Type *</label>
                            <select name="test_type" id="test_type" class="form-select" required>
                                <option value="">Select test type</option>
                                <option value="functional" <?= old('test_type') === 'functional' ? 'selected' : '' ?>>Functional</option>
                                <option value="performance" <?= old('test_type') === 'performance' ? 'selected' : '' ?>>Performance</option>
                                <option value="usability" <?= old('test_type') === 'usability' ? 'selected' : '' ?>>Usability</option>
                                <option value="accessibility" <?= old('test_type') === 'accessibility' ? 'selected' : '' ?>>Accessibility</option>
                                <option value="security" <?= old('test_type') === 'security' ? 'selected' : '' ?>>Security</option>
                            </select>
                        </div>

                        <!-- Test Environment -->
                        <div class="mb-4">
                            <label for="test_environment" class="form-label fw-semibold">Test Environment</label>
                            <input type="text" name="test_environment" id="test_environment" class="form-control" 
                                   value="<?= old('test_environment') ?>" 
                                   placeholder="e.g., Chrome 120, Windows 11, Desktop">
                        </div>

                        <!-- Test Scenario -->
                        <div class="mb-4">
                            <label for="test_scenario" class="form-label fw-semibold">Test Scenario *</label>
                            <textarea name="test_scenario" id="test_scenario" class="form-control" rows="3" 
                                      placeholder="Describe the test scenario..." 
                                      required><?= old('test_scenario') ?></textarea>
                        </div>

                        <!-- Test Steps -->
                        <div class="mb-4">
                            <label for="test_steps" class="form-label fw-semibold">Test Steps *</label>
                            <textarea name="test_steps" id="test_steps" class="form-control" rows="4" 
                                      placeholder="List the steps to reproduce the test..." 
                                      required><?= old('test_steps') ?></textarea>
                        </div>

                        <!-- Expected Result -->
                        <div class="mb-4">
                            <label for="expected_result" class="form-label fw-semibold">Expected Result *</label>
                            <textarea name="expected_result" id="expected_result" class="form-control" rows="3" 
                                      placeholder="What should happen when the test is executed..." 
                                      required><?= old('expected_result') ?></textarea>
                        </div>

                        <!-- Actual Result -->
                        <div class="mb-4">
                            <label for="actual_result" class="form-label fw-semibold">Actual Result *</label>
                            <textarea name="actual_result" id="actual_result" class="form-control" rows="3" 
                                      placeholder="What actually happened when the test was executed..." 
                                      required><?= old('actual_result') ?></textarea>
                        </div>

                        <!-- Status -->
                        <div class="mb-4">
                            <label for="status" class="form-label fw-semibold">Test Status *</label>
                            <select name="status" id="status" class="form-select" required>
                                <option value="">Select status</option>
                                <option value="passed" <?= old('status') === 'passed' ? 'selected' : '' ?>>Passed</option>
                                <option value="failed" <?= old('status') === 'failed' ? 'selected' : '' ?>>Failed</option>
                                <option value="blocked" <?= old('status') === 'blocked' ? 'selected' : '' ?>>Blocked</option>
                                <option value="skipped" <?= old('status') === 'skipped' ? 'selected' : '' ?>>Skipped</option>
                            </select>
                        </div>

                        <!-- Severity -->
                        <div class="mb-4">
                            <label for="severity" class="form-label fw-semibold">Severity</label>
                            <select name="severity" id="severity" class="form-select">
                                <option value="low" <?= old('severity') === 'low' ? 'selected' : '' ?>>Low</option>
                                <option value="medium" <?= old('severity') === 'medium' ? 'selected' : '' ?>>Medium</option>
                                <option value="high" <?= old('severity') === 'high' ? 'selected' : '' ?>>High</option>
                                <option value="critical" <?= old('severity') === 'critical' ? 'selected' : '' ?>>Critical</option>
                            </select>
                        </div>

                        <!-- Bug Description -->
                        <div class="mb-4">
                            <label for="bug_description" class="form-label fw-semibold">Bug Description</label>
                            <textarea name="bug_description" id="bug_description" class="form-control" rows="3" 
                                      placeholder="If the test failed, describe the bug in detail..."><?= old('bug_description') ?></textarea>
                        </div>

                        <!-- Screenshots -->
                        <div class="mb-4">
                            <label for="screenshots" class="form-label fw-semibold">Screenshots</label>
                            <textarea name="screenshots" id="screenshots" class="form-control" rows="2" 
                                      placeholder="URLs or descriptions of screenshots..."><?= old('screenshots') ?></textarea>
                        </div>

                        <!-- Test Duration -->
                        <div class="mb-4">
                            <label for="test_duration" class="form-label fw-semibold">Test Duration (minutes)</label>
                            <input type="number" name="test_duration" id="test_duration" class="form-control" 
                                   value="<?= old('test_duration') ?>" 
                                   placeholder="How long did the test take?">
                        </div>

                        <!-- Submit Button -->
                        <div class="d-grid">
                            <button type="submit" class="btn btn-primary btn-lg">
                                <i class="fas fa-save me-2"></i>Create Test Report
                            </button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>

<?= $this->endSection() ?>
