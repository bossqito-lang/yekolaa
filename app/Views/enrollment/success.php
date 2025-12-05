<?= $this->extend('layout/main') ?>

<?= $this->section('content') ?>

<div class="container py-5">
    <div class="row justify-content-center">
        <div class="col-md-8">
            <div class="card border-0 shadow-sm">
                <div class="card-body text-center py-5">
                    <div class="mb-4">
                        <i class="fas fa-check-circle text-success" style="font-size: 4rem;"></i>
                    </div>
                    <h2 class="fw-bold mb-3">Enrollment Successful!</h2>
                    <p class="text-muted mb-4">You have been successfully enrolled in the course. You can now start learning!</p>
                    <div class="d-grid gap-2 d-md-flex justify-content-md-center">
                        <a href="<?= base_url('student/dashboard') ?>" class="btn btn-primary me-md-2">
                            <i class="fas fa-graduation-cap me-2"></i>Go to My Courses
                        </a>
                        <a href="<?= base_url('courses') ?>" class="btn btn-outline-primary">
                            <i class="fas fa-search me-2"></i>Browse More Courses
                        </a>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<?= $this->endSection() ?> 