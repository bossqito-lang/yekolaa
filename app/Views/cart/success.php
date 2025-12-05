<?= $this->extend('layout/main') ?>

<?= $this->section('content') ?>

<div class="container py-5">
    <div class="row justify-content-center">
        <div class="col-lg-8">
            <div class="card border-0 shadow-sm">
                <div class="card-body text-center py-5">
                    <!-- Success Icon -->
                    <div class="mb-4">
                        <div class="bg-success rounded-circle d-inline-flex align-items-center justify-content-center" style="width: 80px; height: 80px;">
                            <i class="fas fa-check text-white fa-2x"></i>
                        </div>
                    </div>
                    
                    <!-- Success Message -->
                    <h2 class="fw-bold text-success mb-3">Order Completed Successfully!</h2>
                    <p class="text-muted fs-5 mb-4">Thank you for your purchase. You are now enrolled in your selected courses.</p>
                    
                    <?php if (session()->getFlashdata('success')): ?>
                        <div class="alert alert-success mb-4">
                            <i class="fas fa-check-circle me-2"></i>
                            <?= session()->getFlashdata('success') ?>
                        </div>
                    <?php endif; ?>
                    
                    <!-- What's Next -->
                    <div class="bg-light rounded p-4 mb-4">
                        <h5 class="fw-bold mb-3">What's Next?</h5>
                        <div class="row text-start">
                            <div class="col-md-6 mb-3">
                                <div class="d-flex align-items-start">
                                    <div class="bg-primary rounded-circle d-flex align-items-center justify-content-center me-3" style="width: 32px; height: 32px; min-width: 32px;">
                                        <i class="fas fa-play text-white fa-sm"></i>
                                    </div>
                                    <div>
                                        <h6 class="fw-bold mb-1">Start Learning</h6>
                                        <small class="text-muted">Access your courses immediately and begin your learning journey</small>
                                    </div>
                                </div>
                            </div>
                            <div class="col-md-6 mb-3">
                                <div class="d-flex align-items-start">
                                    <div class="bg-success rounded-circle d-flex align-items-center justify-content-center me-3" style="width: 32px; height: 32px; min-width: 32px;">
                                        <i class="fas fa-certificate text-white fa-sm"></i>
                                    </div>
                                    <div>
                                        <h6 class="fw-bold mb-1">Earn Certificates</h6>
                                        <small class="text-muted">Complete courses to earn certificates of completion</small>
                                    </div>
                                </div>
                            </div>
                            <div class="col-md-6 mb-3">
                                <div class="d-flex align-items-start">
                                    <div class="bg-info rounded-circle d-flex align-items-center justify-content-center me-3" style="width: 32px; height: 32px; min-width: 32px;">
                                        <i class="fas fa-download text-white fa-sm"></i>
                                    </div>
                                    <div>
                                        <h6 class="fw-bold mb-1">Download Resources</h6>
                                        <small class="text-muted">Access downloadable materials and resources</small>
                                    </div>
                                </div>
                            </div>
                            <div class="col-md-6 mb-3">
                                <div class="d-flex align-items-start">
                                    <div class="bg-warning rounded-circle d-flex align-items-center justify-content-center me-3" style="width: 32px; height: 32px; min-width: 32px;">
                                        <i class="fas fa-clock text-white fa-sm"></i>
                                    </div>
                                    <div>
                                        <h6 class="fw-bold mb-1">Lifetime Access</h6>
                                        <small class="text-muted">Enjoy lifetime access to all purchased courses</small>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                    
                    <!-- Action Buttons -->
                    <div class="d-grid gap-3 d-md-flex justify-content-md-center">
                        <a href="<?= base_url('student/my-courses') ?>" class="btn btn-primary btn-lg">
                            <i class="fas fa-play me-2"></i>Start Learning
                        </a>
                        <a href="<?= base_url('courses') ?>" class="btn btn-outline-primary btn-lg">
                            <i class="fas fa-search me-2"></i>Browse More Courses
                        </a>
                    </div>
                    
                    <!-- Additional Info -->
                    <div class="mt-4">
                        <small class="text-muted">
                            <i class="fas fa-envelope me-1"></i>
                            A confirmation email has been sent to your registered email address
                        </small>
                    </div>
                </div>
            </div>
            
            <!-- Support Section -->
            <div class="card border-0 shadow-sm mt-4">
                <div class="card-body">
                    <h5 class="fw-bold mb-3">Need Help?</h5>
                    <div class="row">
                        <div class="col-md-6 mb-3">
                            <div class="d-flex align-items-center">
                                <i class="fas fa-question-circle text-primary me-2"></i>
                                <div>
                                    <h6 class="fw-bold mb-1">FAQs</h6>
                                    <small class="text-muted">Find answers to common questions</small>
                                </div>
                            </div>
                        </div>
                        <div class="col-md-6 mb-3">
                            <div class="d-flex align-items-center">
                                <i class="fas fa-headset text-primary me-2"></i>
                                <div>
                                    <h6 class="fw-bold mb-1">Support</h6>
                                    <small class="text-muted">Contact our support team</small>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<?= $this->endSection() ?> 