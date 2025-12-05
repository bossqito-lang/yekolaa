<?= $this->extend('layout/main') ?>

<?= $this->section('content') ?>

<div class="container py-5">
    <div class="row justify-content-center">
        <div class="col-lg-8">
            <!-- Page Header -->
            <div class="text-center mb-5">
                <h1 class="h2 fw-bold mb-3">Submit Feedback</h1>
                <p class="text-muted">Help us improve Yekolaa by sharing your thoughts, reporting bugs, or requesting new features.</p>
            </div>

            <!-- Feedback Form -->
            <div class="card border-0 shadow-sm">
                <div class="card-body p-4">
                    <?php if (session()->getFlashdata('success')): ?>
                        <div class="alert alert-success alert-dismissible fade show" role="alert">
                            <i class="fas fa-check-circle me-2"></i>
                            <?= session()->getFlashdata('success') ?>
                            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                        </div>
                    <?php endif; ?>

                    <?php if (session()->getFlashdata('error')): ?>
                        <div class="alert alert-danger alert-dismissible fade show" role="alert">
                            <i class="fas fa-exclamation-circle me-2"></i>
                            <?= session()->getFlashdata('error') ?>
                            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                        </div>
                    <?php endif; ?>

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

                    <form action="<?= base_url('feedback') ?>" method="post">
                        <?= csrf_field() ?>

                        <!-- Feedback Type -->
                        <div class="mb-4">
                            <label for="feedback_type" class="form-label fw-semibold">Feedback Type *</label>
                            <select name="feedback_type" id="feedback_type" class="form-select" required>
                                <option value="">Select feedback type</option>
                                <option value="bug_report" <?= old('feedback_type') === 'bug_report' ? 'selected' : '' ?>>Bug Report</option>
                                <option value="feature_request" <?= old('feedback_type') === 'feature_request' ? 'selected' : '' ?>>Feature Request</option>
                                <option value="usability_issue" <?= old('feedback_type') === 'usability_issue' ? 'selected' : '' ?>>Usability Issue</option>
                                <option value="performance_issue" <?= old('feedback_type') === 'performance_issue' ? 'selected' : '' ?>>Performance Issue</option>
                                <option value="general" <?= old('feedback_type') === 'general' ? 'selected' : '' ?>>General Feedback</option>
                            </select>
                        </div>

                        <!-- Subject -->
                        <div class="mb-4">
                            <label for="subject" class="form-label fw-semibold">Subject *</label>
                            <input type="text" name="subject" id="subject" class="form-control" 
                                   value="<?= old('subject') ?>" 
                                   placeholder="Brief description of your feedback" 
                                   required>
                        </div>

                        <!-- Description -->
                        <div class="mb-4">
                            <label for="description" class="form-label fw-semibold">Description *</label>
                            <textarea name="description" id="description" class="form-control" rows="6" 
                                      placeholder="Please provide detailed information about your feedback..." 
                                      required><?= old('description') ?></textarea>
                            <div class="form-text">
                                <strong>For bug reports:</strong> Include steps to reproduce, expected vs actual behavior, and any error messages.<br>
                                <strong>For feature requests:</strong> Explain the problem you're trying to solve and how this feature would help.<br>
                                <strong>For usability issues:</strong> Describe what was confusing or difficult to use.
                            </div>
                        </div>

                        <!-- Severity -->
                        <div class="mb-4">
                            <label for="severity" class="form-label fw-semibold">Severity *</label>
                            <select name="severity" id="severity" class="form-select" required>
                                <option value="">Select severity level</option>
                                <option value="low" <?= old('severity') === 'low' ? 'selected' : '' ?>>Low - Minor issue or suggestion</option>
                                <option value="medium" <?= old('severity') === 'medium' ? 'selected' : '' ?>>Medium - Moderate impact on usability</option>
                                <option value="high" <?= old('severity') === 'high' ? 'selected' : '' ?>>High - Significant impact on functionality</option>
                                <option value="critical" <?= old('severity') === 'critical' ? 'selected' : '' ?>>Critical - Blocks core functionality</option>
                            </select>
                        </div>

                        <!-- Page URL (hidden field) -->
                        <input type="hidden" name="page_url" value="<?= current_url() ?>">

                        <!-- Submit Button -->
                        <div class="d-grid">
                            <button type="submit" class="btn btn-primary btn-lg">
                                <i class="fas fa-paper-plane me-2"></i>Submit Feedback
                            </button>
                        </div>
                    </form>
                </div>
            </div>

            <!-- Quick Links -->
            <div class="row mt-5">
                <div class="col-md-4 mb-3">
                    <div class="card border-0 shadow-sm h-100">
                        <div class="card-body text-center">
                            <i class="fas fa-bug text-danger fa-2x mb-3"></i>
                            <h5>Report a Bug</h5>
                            <p class="text-muted small">Found a technical issue? Let us know!</p>
                            <a href="<?= base_url('feedback/bug-report') ?>" class="btn btn-outline-danger btn-sm">Report Bug</a>
                        </div>
                    </div>
                </div>
                <div class="col-md-4 mb-3">
                    <div class="card border-0 shadow-sm h-100">
                        <div class="card-body text-center">
                            <i class="fas fa-lightbulb text-warning fa-2x mb-3"></i>
                            <h5>Request Feature</h5>
                            <p class="text-muted small">Have an idea for improvement? Share it!</p>
                            <a href="<?= base_url('feedback/feature-request') ?>" class="btn btn-outline-warning btn-sm">Request Feature</a>
                        </div>
                    </div>
                </div>
                <div class="col-md-4 mb-3">
                    <div class="card border-0 shadow-sm h-100">
                        <div class="card-body text-center">
                            <i class="fas fa-history text-info fa-2x mb-3"></i>
                            <h5>My Feedback</h5>
                            <p class="text-muted small">View your previous feedback submissions</p>
                            <a href="<?= base_url('feedback/my-feedback') ?>" class="btn btn-outline-info btn-sm">View History</a>
                        </div>
                    </div>
                </div>
            </div>

            <!-- FAQ Section -->
            <div class="mt-5">
                <h3 class="h4 mb-4">Frequently Asked Questions</h3>
                <div class="accordion" id="feedbackFAQ">
                    <div class="accordion-item">
                        <h2 class="accordion-header">
                            <button class="accordion-button" type="button" data-bs-toggle="collapse" data-bs-target="#faq1">
                                How long does it take to get a response?
                            </button>
                        </h2>
                        <div id="faq1" class="accordion-collapse collapse show" data-bs-parent="#feedbackFAQ">
                            <div class="accordion-body">
                                We typically respond to feedback within 24-48 hours. Critical issues are prioritized and addressed as quickly as possible.
                            </div>
                        </div>
                    </div>
                    <div class="accordion-item">
                        <h2 class="accordion-header">
                            <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#faq2">
                                What information should I include in a bug report?
                            </button>
                        </h2>
                        <div id="faq2" class="accordion-collapse collapse" data-bs-parent="#feedbackFAQ">
                            <div class="accordion-body">
                                Please include: steps to reproduce the issue, what you expected to happen, what actually happened, your browser/device information, and any error messages you saw.
                            </div>
                        </div>
                    </div>
                    <div class="accordion-item">
                        <h2 class="accordion-header">
                            <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#faq3">
                                How do I track the status of my feedback?
                            </button>
                        </h2>
                        <div id="faq3" class="accordion-collapse collapse" data-bs-parent="#feedbackFAQ">
                            <div class="accordion-body">
                                You can view the status of all your feedback submissions in the "My Feedback" section. We'll also send you email updates when there are status changes.
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<?= $this->endSection() ?>
