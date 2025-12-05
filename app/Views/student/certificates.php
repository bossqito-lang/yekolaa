<?= $this->extend('layout/main') ?>

<?= $this->section('content') ?>

<div class="container-fluid py-4">
    <!-- Page Header -->
    <div class="d-flex justify-content-between align-items-center mb-4">
        <div>
            <h1 class="h3 fw-bold mb-1">My Certificates</h1>
            <p class="text-muted mb-0">View and download your earned certificates</p>
        </div>
        <a href="<?= base_url('courses') ?>" class="btn btn-primary">
            <i class="fas fa-plus me-2"></i>Earn More Certificates
        </a>
    </div>

    <?php if (session()->getFlashdata('success')): ?>
        <div class="alert alert-success alert-dismissible fade show" role="alert">
            <i class="fas fa-check-circle me-2"></i>
            <?= session()->getFlashdata('success') ?>
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
    <?php endif; ?>

    <!-- Certificates Grid -->
    <div class="row">
        <?php if (empty($certificates)): ?>
            <div class="col-12">
                <div class="card border-0 shadow-sm">
                    <div class="card-body text-center py-5">
                        <i class="fas fa-certificate fa-3x text-muted mb-3"></i>
                        <h5 class="text-muted">No certificates yet</h5>
                        <p class="text-muted mb-4">Complete courses to earn certificates and showcase your skills.</p>
                        <a href="<?= base_url('courses') ?>" class="btn btn-primary">
                            <i class="fas fa-search me-2"></i>Browse Courses
                        </a>
                    </div>
                </div>
            </div>
        <?php else: ?>
            <?php foreach ($certificates as $certificate): ?>
                <div class="col-lg-4 col-md-6 mb-4">
                    <div class="card border-0 shadow-sm h-100">
                        <div class="card-body text-center">
                            <div class="mb-3">
                                <div class="bg-success bg-opacity-10 rounded-circle d-inline-flex align-items-center justify-content-center mb-3" style="width: 80px; height: 80px;">
                                    <i class="fas fa-certificate fa-2x text-success"></i>
                                </div>
                                <h5 class="fw-bold"><?= esc($certificate->course_title) ?></h5>
                                <p class="text-muted mb-3">Certificate of Completion</p>
                            </div>
                            
                            <div class="mb-3">
                                <div class="row text-center">
                                    <div class="col-6">
                                        <small class="text-muted d-block">Issued Date</small>
                                        <span class="fw-semibold"><?= date('M d, Y', strtotime($certificate->issued_date)) ?></span>
                                    </div>
                                    <div class="col-6">
                                        <small class="text-muted d-block">Status</small>
                                        <span class="badge bg-success">Verified</span>
                                    </div>
                                </div>
                            </div>
                            
                            <div class="d-grid gap-2">
                                <a href="<?= $certificate->certificate_url ?>" 
                                   class="btn btn-primary btn-sm" target="_blank">
                                    <i class="fas fa-download me-1"></i>Download Certificate
                                </a>
                                <a href="<?= base_url('certificate/' . $certificate->id . '/share') ?>" 
                                   class="btn btn-outline-secondary btn-sm">
                                    <i class="fas fa-share me-1"></i>Share
                                </a>
                            </div>
                        </div>
                        
                        <div class="card-footer bg-transparent border-0">
                            <small class="text-muted">
                                <i class="fas fa-shield-alt me-1"></i>
                                This certificate is verified and can be shared on LinkedIn
                            </small>
                        </div>
                    </div>
                </div>
            <?php endforeach; ?>
        <?php endif; ?>
    </div>

    <!-- Certificate Statistics -->
    <?php if (!empty($certificates)): ?>
        <div class="row mt-5">
            <div class="col-12">
                <div class="card border-0 shadow-sm">
                    <div class="card-header bg-transparent border-0">
                        <h5 class="fw-bold mb-0">Certificate Statistics</h5>
                    </div>
                    <div class="card-body">
                        <div class="row">
                            <div class="col-md-3 mb-3">
                                <div class="text-center">
                                    <div class="bg-success bg-opacity-10 rounded-circle d-inline-flex align-items-center justify-content-center mb-3" style="width: 80px; height: 80px;">
                                        <i class="fas fa-certificate fa-2x text-success"></i>
                                    </div>
                                    <h4 class="fw-bold mb-1"><?= count($certificates) ?></h4>
                                    <p class="text-muted mb-0">Total Certificates</p>
                                </div>
                            </div>
                            <div class="col-md-3 mb-3">
                                <div class="text-center">
                                    <div class="bg-primary bg-opacity-10 rounded-circle d-inline-flex align-items-center justify-content-center mb-3" style="width: 80px; height: 80px;">
                                        <i class="fas fa-calendar fa-2x text-primary"></i>
                                    </div>
                                    <h4 class="fw-bold mb-1"><?= date('Y') ?></h4>
                                    <p class="text-muted mb-0">This Year</p>
                                </div>
                            </div>
                            <div class="col-md-3 mb-3">
                                <div class="text-center">
                                    <div class="bg-warning bg-opacity-10 rounded-circle d-inline-flex align-items-center justify-content-center mb-3" style="width: 80px; height: 80px;">
                                        <i class="fas fa-star fa-2x text-warning"></i>
                                    </div>
                                    <h4 class="fw-bold mb-1">4.8</h4>
                                    <p class="text-muted mb-0">Average Rating</p>
                                </div>
                            </div>
                            <div class="col-md-3 mb-3">
                                <div class="text-center">
                                    <div class="bg-info bg-opacity-10 rounded-circle d-inline-flex align-items-center justify-content-center mb-3" style="width: 80px; height: 80px;">
                                        <i class="fas fa-share fa-2x text-info"></i>
                                    </div>
                                    <h4 class="fw-bold mb-1">12</h4>
                                    <p class="text-muted mb-0">Times Shared</p>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    <?php endif; ?>
</div>

<?= $this->endSection() ?> 