<?= $this->extend('layout/main') ?>

<?= $this->section('content') ?>

<div class="container py-5">
    <div class="row justify-content-center">
        <div class="col-lg-6">
            <div class="card border-0 shadow-sm text-center">
                <div class="card-body p-5">
                    <div class="mb-4">
                        <div class="bg-warning bg-opacity-10 rounded-circle d-inline-flex align-items-center justify-content-center mb-3" style="width: 100px; height: 100px;">
                            <i class="fas fa-times-circle fa-3x text-warning"></i>
                        </div>
                        <h2 class="fw-bold text-warning mb-2">Payment Cancelled</h2>
                        <p class="text-muted">Your payment was not completed. No charges were made to your account.</p>
                    </div>

                    <div class="mb-4">
                        <h5 class="fw-bold mb-3">What happened?</h5>
                        <div class="row text-start">
                            <div class="col-md-6 mb-3">
                                <div class="d-flex align-items-center">
                                    <div class="bg-info bg-opacity-10 rounded-circle d-flex align-items-center justify-content-center me-3" style="width: 40px; height: 40px;">
                                        <i class="fas fa-shield-alt text-info"></i>
                                    </div>
                                    <div>
                                        <h6 class="fw-semibold mb-1">No Charges</h6>
                                        <small class="text-muted">Your account was not charged</small>
                                    </div>
                                </div>
                            </div>
                            <div class="col-md-6 mb-3">
                                <div class="d-flex align-items-center">
                                    <div class="bg-primary bg-opacity-10 rounded-circle d-flex align-items-center justify-content-center me-3" style="width: 40px; height: 40px;">
                                        <i class="fas fa-undo text-primary"></i>
                                    </div>
                                    <div>
                                        <h6 class="fw-semibold mb-1">Try Again</h6>
                                        <small class="text-muted">You can attempt payment again</small>
                                    </div>
                                </div>
                            </div>
                            <div class="col-md-6 mb-3">
                                <div class="d-flex align-items-center">
                                    <div class="bg-success bg-opacity-10 rounded-circle d-flex align-items-center justify-content-center me-3" style="width: 40px; height: 40px;">
                                        <i class="fas fa-headset text-success"></i>
                                    </div>
                                    <div>
                                        <h6 class="fw-semibold mb-1">Need Help?</h6>
                                        <small class="text-muted">Contact our support team</small>
                                    </div>
                                </div>
                            </div>
                            <div class="col-md-6 mb-3">
                                <div class="d-flex align-items-center">
                                    <div class="bg-warning bg-opacity-10 rounded-circle d-flex align-items-center justify-content-center me-3" style="width: 40px; height: 40px;">
                                        <i class="fas fa-save text-warning"></i>
                                    </div>
                                    <div>
                                        <h6 class="fw-semibold mb-1">Save for Later</h6>
                                        <small class="text-muted">Add to wishlist for later</small>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>

                    <div class="d-grid gap-2">
                        <a href="<?= base_url('courses') ?>" class="btn btn-primary btn-lg">
                            <i class="fas fa-search me-2"></i>Browse Courses
                        </a>
                        <a href="<?= base_url('contact') ?>" class="btn btn-outline-primary">
                            <i class="fas fa-headset me-2"></i>Contact Support
                        </a>
                    </div>

                    <div class="mt-4 pt-4 border-top">
                        <small class="text-muted">
                            <i class="fas fa-info-circle me-1"></i>
                            If you're experiencing payment issues, please contact our support team for assistance.
                        </small>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<?= $this->endSection() ?> 