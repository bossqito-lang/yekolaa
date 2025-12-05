<?= $this->extend('layout/main') ?>

<?= $this->section('content') ?>

<div class="container py-5">
    <div class="row justify-content-center">
        <div class="col-lg-6">
            <div class="card border-0 shadow-sm text-center">
                <div class="card-body p-5">
                    <div class="mb-4">
                        <div class="bg-success bg-opacity-10 rounded-circle d-inline-flex align-items-center justify-content-center mb-3" style="width: 100px; height: 100px;">
                            <i class="fas fa-check-circle fa-3x text-success"></i>
                        </div>
                        <h2 class="fw-bold text-success mb-2">Payment Successful!</h2>
                        <p class="text-muted">Your payment has been processed successfully.</p>
                    </div>

                    <?php if (session()->getFlashdata('success')): ?>
                        <div class="alert alert-success mb-4">
                            <i class="fas fa-check-circle me-2"></i>
                            <?= session()->getFlashdata('success') ?>
                        </div>
                    <?php endif; ?>

                    <div class="mb-4">
                        <h5 class="fw-bold mb-3">What's Next?</h5>
                        <div class="row text-start">
                            <div class="col-md-6 mb-3">
                                <div class="d-flex align-items-center">
                                    <div class="bg-primary bg-opacity-10 rounded-circle d-flex align-items-center justify-content-center me-3" style="width: 40px; height: 40px;">
                                        <i class="fas fa-play text-primary"></i>
                                    </div>
                                    <div>
                                        <h6 class="fw-semibold mb-1">Start Learning</h6>
                                        <small class="text-muted">Access your course content immediately</small>
                                    </div>
                                </div>
                            </div>
                            <div class="col-md-6 mb-3">
                                <div class="d-flex align-items-center">
                                    <div class="bg-warning bg-opacity-10 rounded-circle d-flex align-items-center justify-content-center me-3" style="width: 40px; height: 40px;">
                                        <i class="fas fa-certificate text-warning"></i>
                                    </div>
                                    <div>
                                        <h6 class="fw-semibold mb-1">Earn Certificate</h6>
                                        <small class="text-muted">Complete the course to get certified</small>
                                    </div>
                                </div>
                            </div>
                            <div class="col-md-6 mb-3">
                                <div class="d-flex align-items-center">
                                    <div class="bg-info bg-opacity-10 rounded-circle d-flex align-items-center justify-content-center me-3" style="width: 40px; height: 40px;">
                                        <i class="fas fa-download text-info"></i>
                                    </div>
                                    <div>
                                        <h6 class="fw-semibold mb-1">Download Resources</h6>
                                        <small class="text-muted">Access course materials offline</small>
                                    </div>
                                </div>
                            </div>
                            <div class="col-md-6 mb-3">
                                <div class="d-flex align-items-center">
                                    <div class="bg-success bg-opacity-10 rounded-circle d-flex align-items-center justify-content-center me-3" style="width: 40px; height: 40px;">
                                        <i class="fas fa-users text-success"></i>
                                    </div>
                                    <div>
                                        <h6 class="fw-semibold mb-1">Join Community</h6>
                                        <small class="text-muted">Connect with other learners</small>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>

                    <div class="d-grid gap-2">
                        <a href="<?= base_url('student/my-courses') ?>" class="btn btn-primary btn-lg">
                            <i class="fas fa-book me-2"></i>Go to My Courses
                        </a>
                        <a href="<?= base_url('courses') ?>" class="btn btn-outline-primary">
                            <i class="fas fa-search me-2"></i>Browse More Courses
                        </a>
                    </div>

                    <div class="mt-4 pt-4 border-top">
                        <small class="text-muted">
                            <i class="fas fa-envelope me-1"></i>
                            A confirmation email has been sent to your registered email address.
                        </small>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<?= $this->endSection() ?> 