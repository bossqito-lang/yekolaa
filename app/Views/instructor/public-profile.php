<?= $this->extend('layout/main') ?>

<?= $this->section('content') ?>

<div class="container-fluid py-4">
    <!-- Instructor Header -->
    <div class="row mb-4">
        <div class="col-lg-8">
            <div class="d-flex align-items-center gap-4">
                <img src="<?= $instructor->avatar ? base_url('writable/uploads/' . $instructor->avatar) : 'https://via.placeholder.com/150x150/a435f0/ffffff?text=' . substr($instructor->name, 0, 1) ?>" 
                     alt="<?= esc($instructor->name) ?>" class="rounded-circle" style="width: 150px; height: 150px; object-fit: cover;">
                <div>
                    <h1 class="h2 fw-bold mb-2"><?= esc($instructor->name) ?></h1>
                    <?php if ($instructor->specialization): ?>
                        <p class="text-muted mb-2"><i class="fas fa-star me-2"></i><?= esc($instructor->specialization) ?></p>
                    <?php endif; ?>
                    <?php if ($instructor->experience_years): ?>
                        <p class="text-muted mb-2"><i class="fas fa-clock me-2"></i><?= $instructor->experience_years ?> years of teaching experience</p>
                    <?php endif; ?>
                    <?php if ($instructor->location): ?>
                        <p class="text-muted mb-3"><i class="fas fa-map-marker-alt me-2"></i><?= esc($instructor->location) ?></p>
                    <?php endif; ?>
                    
                    <!-- Social Links -->
                    <div class="d-flex gap-2">
                        <?php if ($instructor->linkedin_url): ?>
                            <a href="<?= esc($instructor->linkedin_url) ?>" target="_blank" class="btn btn-outline-primary btn-sm">
                                <i class="fab fa-linkedin"></i>
                            </a>
                        <?php endif; ?>
                        <?php if ($instructor->twitter_url): ?>
                            <a href="<?= esc($instructor->twitter_url) ?>" target="_blank" class="btn btn-outline-info btn-sm">
                                <i class="fab fa-twitter"></i>
                            </a>
                        <?php endif; ?>
                        <?php if ($instructor->github_url): ?>
                            <a href="<?= esc($instructor->github_url) ?>" target="_blank" class="btn btn-outline-dark btn-sm">
                                <i class="fab fa-github"></i>
                            </a>
                        <?php endif; ?>
                        <?php if ($instructor->youtube_url): ?>
                            <a href="<?= esc($instructor->youtube_url) ?>" target="_blank" class="btn btn-outline-danger btn-sm">
                                <i class="fab fa-youtube"></i>
                            </a>
                        <?php endif; ?>
                        <?php if ($instructor->website): ?>
                            <a href="<?= esc($instructor->website) ?>" target="_blank" class="btn btn-outline-secondary btn-sm">
                                <i class="fas fa-globe"></i> Website
                            </a>
                        <?php endif; ?>
                    </div>
                </div>
            </div>
        </div>
        
        <!-- Stats Card -->
        <div class="col-lg-4">
            <div class="card border-0 shadow-sm">
                <div class="card-body text-center">
                    <div class="row">
                        <div class="col-4">
                            <div class="fw-bold text-primary"><?= $stats['published_courses'] ?></div>
                            <small class="text-muted">Courses</small>
                        </div>
                        <div class="col-4">
                            <div class="fw-bold text-success"><?= $stats['total_students'] ?></div>
                            <small class="text-muted">Students</small>
                        </div>
                        <div class="col-4">
                            <div class="fw-bold text-warning"><?= $stats['avg_rating'] ?></div>
                            <small class="text-muted">Rating</small>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <div class="row">
        <!-- About Section -->
        <div class="col-lg-8">
            <?php if ($instructor->bio): ?>
                <div class="card border-0 shadow-sm mb-4">
                    <div class="card-header bg-transparent border-0">
                        <h5 class="fw-bold mb-0">About <?= esc($instructor->name) ?></h5>
                    </div>
                    <div class="card-body">
                        <p class="mb-0"><?= nl2br(esc($instructor->bio)) ?></p>
                    </div>
                </div>
            <?php endif; ?>

            <!-- Courses Section -->
            <div class="card border-0 shadow-sm mb-4">
                <div class="card-header bg-transparent border-0">
                    <h5 class="fw-bold mb-0">Courses by <?= esc($instructor->name) ?></h5>
                </div>
                <div class="card-body">
                    <?php if (empty($courses)): ?>
                        <p class="text-muted text-center py-4">No published courses yet.</p>
                    <?php else: ?>
                        <div class="row">
                            <?php foreach ($courses as $course): ?>
                                <div class="col-md-6 mb-3">
                                    <div class="card h-100 border-0 shadow-sm">
                                        <img src="<?= $course->thumbnail ? base_url('writable/uploads/' . $course->thumbnail) : 'https://via.placeholder.com/300x200/a435f0/ffffff?text=Course' ?>" 
                                             class="card-img-top" alt="<?= esc($course->title) ?>" style="height: 200px; object-fit: cover;">
                                        <div class="card-body">
                                            <h6 class="card-title fw-bold"><?= esc($course->title) ?></h6>
                                            <?php if ($course->category_name): ?>
                                                <p class="text-muted small mb-2"><?= esc($course->category_name) ?></p>
                                            <?php endif; ?>
                                            <div class="d-flex justify-content-between align-items-center">
                                                <span class="fw-bold text-primary">$<?= number_format($course->price, 2) ?></span>
                                                <small class="text-muted"><?= $course->enrollment_count ?> students</small>
                                            </div>
                                        </div>
                                        <div class="card-footer bg-transparent border-0">
                                            <a href="<?= base_url('courses/' . $course->slug) ?>" class="btn btn-primary btn-sm w-100">
                                                View Course
                                            </a>
                                        </div>
                                    </div>
                                </div>
                            <?php endforeach; ?>
                        </div>
                    <?php endif; ?>
                </div>
            </div>

            <!-- Reviews Section -->
            <?php if (!empty($reviews)): ?>
                <div class="card border-0 shadow-sm">
                    <div class="card-header bg-transparent border-0">
                        <h5 class="fw-bold mb-0">Student Reviews</h5>
                    </div>
                    <div class="card-body">
                        <?php foreach ($reviews as $review): ?>
                            <div class="border-bottom pb-3 mb-3">
                                <div class="d-flex justify-content-between align-items-start mb-2">
                                    <div>
                                        <h6 class="fw-bold mb-1"><?= esc($review->student_name) ?></h6>
                                        <small class="text-muted"><?= esc($review->course_title) ?></small>
                                    </div>
                                    <div class="text-warning">
                                        <?php for ($i = 1; $i <= 5; $i++): ?>
                                            <i class="fas fa-star<?= $i <= $review->rating ? '' : '-o' ?>"></i>
                                        <?php endfor; ?>
                                    </div>
                                </div>
                                <p class="mb-0"><?= esc($review->comment) ?></p>
                                <small class="text-muted"><?= date('M d, Y', strtotime($review->created_at)) ?></small>
                            </div>
                        <?php endforeach; ?>
                    </div>
                </div>
            <?php endif; ?>
        </div>

        <!-- Sidebar -->
        <div class="col-lg-4">
            <!-- Teaching Stats -->
            <div class="card border-0 shadow-sm mb-4">
                <div class="card-header bg-transparent border-0">
                    <h6 class="fw-bold mb-0">Teaching Statistics</h6>
                </div>
                <div class="card-body">
                    <div class="d-flex justify-content-between align-items-center mb-2">
                        <span class="text-muted">Total Students</span>
                        <span class="fw-semibold"><?= number_format($stats['total_students']) ?></span>
                    </div>
                    <div class="d-flex justify-content-between align-items-center mb-2">
                        <span class="text-muted">Published Courses</span>
                        <span class="fw-semibold"><?= $stats['published_courses'] ?></span>
                    </div>
                    <div class="d-flex justify-content-between align-items-center mb-2">
                        <span class="text-muted">Average Rating</span>
                        <span class="fw-semibold"><?= $stats['avg_rating'] ?>/5.0</span>
                    </div>
                    <div class="d-flex justify-content-between align-items-center">
                        <span class="text-muted">Completion Rate</span>
                        <span class="fw-semibold"><?= $stats['completion_rate'] ?>%</span>
                    </div>
                </div>
            </div>

            <!-- Contact Information -->
            <div class="card border-0 shadow-sm">
                <div class="card-header bg-transparent border-0">
                    <h6 class="fw-bold mb-0">Contact Information</h6>
                </div>
                <div class="card-body">
                    <div class="mb-2">
                        <i class="fas fa-envelope me-2 text-muted"></i>
                        <a href="mailto:<?= esc($instructor->email) ?>" class="text-decoration-none"><?= esc($instructor->email) ?></a>
                    </div>
                    <?php if ($instructor->phone): ?>
                        <div class="mb-2">
                            <i class="fas fa-phone me-2 text-muted"></i>
                            <a href="tel:<?= esc($instructor->phone) ?>" class="text-decoration-none"><?= esc($instructor->phone) ?></a>
                        </div>
                    <?php endif; ?>
                    <?php if ($instructor->location): ?>
                        <div class="mb-2">
                            <i class="fas fa-map-marker-alt me-2 text-muted"></i>
                            <span class="text-muted"><?= esc($instructor->location) ?></span>
                        </div>
                    <?php endif; ?>
                </div>
            </div>
        </div>
    </div>
</div>

<?= $this->endSection() ?> 