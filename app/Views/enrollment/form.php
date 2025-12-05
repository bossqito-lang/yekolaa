<?= $this->extend('layout/main') ?>

<?= $this->section('content') ?>

<div class="container py-5">
    <div class="row justify-content-center">
        <div class="col-md-8">
            <div class="card border-0 shadow-sm">
                <div class="card-header bg-transparent border-0">
                    <h3 class="fw-bold mb-0">Enroll in Course</h3>
                </div>
                <div class="card-body">
                    <div class="row">
                        <div class="col-md-4">
                            <img src="<?= $course->thumbnail ?: 'https://via.placeholder.com/300x200/a435f0/ffffff?text=Course+Image' ?>" 
                                 alt="<?= esc($course->title) ?>" class="img-fluid rounded mb-3">
                        </div>
                        <div class="col-md-8">
                            <h4 class="fw-bold"><?= esc($course->title) ?></h4>
                            <p class="text-muted mb-3">by <?= esc($course->instructor_name) ?></p>
                            
                            <div class="course-price mb-4">
                                <?php if ($course->price == 0): ?>
                                    <span class="h3 fw-bold text-success">Free</span>
                                <?php else: ?>
                                    <span class="h3 fw-bold">$<?= number_format($course->price, 2) ?></span>
                                <?php endif; ?>
                            </div>

                            <form action="<?= base_url('enroll/course/' . $course->id) ?>" method="post">
                                <?= csrf_field() ?>
                                <button type="submit" class="btn btn-primary btn-lg w-100">
                                    <i class="fas fa-shopping-cart me-2"></i>
                                    <?= $course->price == 0 ? 'Enroll for Free' : 'Enroll Now' ?>
                                </button>
                            </form>

                            <div class="text-center mt-3">
                                <small class="text-muted">30-Day Money-Back Guarantee</small>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<?= $this->endSection() ?> 