<?= $this->extend('layout/main') ?>

<?= $this->section('content') ?>

<div class="container-fluid py-4">
    <!-- Page Header -->
    <div class="d-flex justify-content-between align-items-center mb-4">
        <div>
            <h1 class="h3 fw-bold mb-1">Instructor Profile</h1>
            <p class="text-muted mb-0">Manage your instructor profile and settings</p>
        </div>
        <div class="d-flex gap-2">
            <a href="<?= base_url('instructor/courses') ?>" class="btn btn-primary">
                <i class="fas fa-book me-2"></i>My Courses
            </a>
            <a href="<?= base_url('instructor/dashboard') ?>" class="btn btn-outline-primary">
                <i class="fas fa-chart-line me-2"></i>Dashboard
            </a>
        </div>
    </div>

    <?php if (session()->getFlashdata('success')): ?>
        <div class="alert alert-success">
            <?= session()->getFlashdata('success') ?>
        </div>
    <?php endif; ?>

    <div class="row">
        <!-- Profile Information -->
        <div class="col-lg-8">
            <div class="card border-0 shadow-sm">
                <div class="card-header bg-transparent border-0">
                    <h5 class="fw-bold mb-0">Profile Information</h5>
                </div>
                <div class="card-body">
                    <form action="<?= base_url('instructor/profile/update') ?>" method="post" enctype="multipart/form-data">
                        <?= csrf_field() ?>
                        
                        <!-- Avatar Upload -->
                        <div class="row mb-4">
                            <div class="col-md-12">
                                <label for="avatar" class="form-label fw-semibold">Profile Picture</label>
                                <div class="d-flex align-items-center gap-3">
                                                                    <img src="<?= isset($currentUser->avatar) && $currentUser->avatar ? base_url('writable/uploads/' . $currentUser->avatar) : 'https://via.placeholder.com/100x100/a435f0/ffffff?text=' . substr($currentUser->name, 0, 1) ?>" 
                                     alt="Profile" class="rounded-circle" style="width: 100px; height: 100px; object-fit: cover;">
                                    <div class="flex-grow-1">
                                        <input type="file" class="form-control" id="avatar" name="avatar" accept="image/*">
                                        <small class="text-muted">Upload a square image (recommended: 400x400px)</small>
                                    </div>
                                </div>
                            </div>
                        </div>
                        
                        <div class="row">
                            <div class="col-md-6 mb-3">
                                <label for="name" class="form-label fw-semibold">Full Name</label>
                                <input type="text" class="form-control" id="name" name="name" 
                                       value="<?= esc($currentUser->name) ?>" required>
                            </div>
                            
                            <div class="col-md-6 mb-3">
                                <label for="email" class="form-label fw-semibold">Email Address</label>
                                <input type="email" class="form-control" id="email" name="email" 
                                       value="<?= esc($currentUser->email) ?>" required>
                            </div>
                        </div>

                        <div class="row">
                            <div class="col-md-6 mb-3">
                                <label for="phone" class="form-label fw-semibold">Phone Number</label>
                                <input type="tel" class="form-control" id="phone" name="phone" 
                                       value="<?= esc($currentUser->phone ?? '') ?>">
                            </div>
                            
                            <div class="col-md-6 mb-3">
                                <label for="location" class="form-label fw-semibold">Location</label>
                                <input type="text" class="form-control" id="location" name="location" 
                                       value="<?= esc($currentUser->location ?? '') ?>">
                            </div>
                        </div>

                        <div class="mb-3">
                            <label for="bio" class="form-label fw-semibold">Bio</label>
                            <textarea class="form-control" id="bio" name="bio" rows="4" 
                                      placeholder="Tell students about your teaching experience and expertise..."><?= esc($currentUser->bio ?? '') ?></textarea>
                        </div>

                        <div class="row">
                            <div class="col-md-6 mb-3">
                                <label for="specialization" class="form-label fw-semibold">Specialization</label>
                                <input type="text" class="form-control" id="specialization" name="specialization" 
                                       value="<?= esc($currentUser->specialization ?? '') ?>" placeholder="e.g., Web Development, Data Science">
                            </div>
                            
                            <div class="col-md-6 mb-3">
                                <label for="experience" class="form-label fw-semibold">Years of Experience</label>
                                <input type="number" class="form-control" id="experience" name="experience" 
                                       value="<?= esc($currentUser->experience_years ?? '') ?>" min="0" max="50">
                            </div>
                        </div>

                        <div class="mb-3">
                            <label for="website" class="form-label fw-semibold">Website (Optional)</label>
                            <input type="url" class="form-control" id="website" name="website" 
                                   value="<?= esc($currentUser->website ?? '') ?>" placeholder="https://yourwebsite.com">
                        </div>

                        <div class="mb-3">
                            <label for="social_links" class="form-label fw-semibold">Social Media Links</label>
                            <div class="row">
                                <div class="col-md-6 mb-2">
                                    <input type="url" class="form-control" name="linkedin" 
                                           value="<?= esc($currentUser->linkedin_url ?? '') ?>" placeholder="LinkedIn URL">
                                </div>
                                <div class="col-md-6 mb-2">
                                    <input type="url" class="form-control" name="twitter" 
                                           value="<?= esc($currentUser->twitter_url ?? '') ?>" placeholder="Twitter URL">
                                </div>
                                <div class="col-md-6 mb-2">
                                    <input type="url" class="form-control" name="github" 
                                           value="<?= esc($currentUser->github_url ?? '') ?>" placeholder="GitHub URL">
                                </div>
                                <div class="col-md-6 mb-2">
                                    <input type="url" class="form-control" name="youtube" 
                                           value="<?= esc($currentUser->youtube_url ?? '') ?>" placeholder="YouTube URL">
                                </div>
                            </div>
                        </div>

                        <div class="d-flex gap-2">
                            <button type="submit" class="btn btn-primary">
                                <i class="fas fa-save me-2"></i>Save Changes
                            </button>
                            <button type="reset" class="btn btn-outline-secondary">
                                <i class="fas fa-undo me-2"></i>Reset
                            </button>
                        </div>
                    </form>
                </div>
            </div>
        </div>

        <!-- Profile Summary -->
        <div class="col-lg-4">
            <!-- Profile Card -->
            <div class="card border-0 shadow-sm mb-4">
                <div class="card-body text-center">
                    <div class="mb-3">
                                            <img src="<?= isset($currentUser->avatar) && $currentUser->avatar ? base_url('writable/uploads/' . $currentUser->avatar) : 'https://via.placeholder.com/120x120/a435f0/ffffff?text=' . substr($currentUser->name, 0, 1) ?>" 
                         alt="Profile" class="rounded-circle" style="width: 120px; height: 120px; object-fit: cover;">
                    </div>
                    <h5 class="fw-bold mb-1"><?= esc($currentUser->name) ?></h5>
                    <p class="text-muted mb-2"><?= esc($currentUser->email) ?></p>
                    <span class="badge bg-warning mb-3">Instructor</span>
                    
                    <?php if (isset($currentUser->specialization) && $currentUser->specialization): ?>
                        <p class="text-muted mb-2"><i class="fas fa-star me-1"></i><?= esc($currentUser->specialization) ?></p>
                    <?php endif; ?>
                    
                    <?php if (isset($currentUser->experience_years) && $currentUser->experience_years): ?>
                        <p class="text-muted mb-3"><i class="fas fa-clock me-1"></i><?= $currentUser->experience_years ?> years experience</p>
                    <?php endif; ?>
                    
                    <div class="row text-center">
                        <div class="col-4">
                            <div class="fw-bold"><?= $stats['total_courses'] ?></div>
                            <small class="text-muted">Courses</small>
                        </div>
                        <div class="col-4">
                            <div class="fw-bold"><?= $stats['total_students'] ?></div>
                            <small class="text-muted">Students</small>
                        </div>
                        <div class="col-4">
                            <div class="fw-bold"><?= $stats['avg_rating'] ?></div>
                            <small class="text-muted">Rating</small>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Quick Stats -->
            <div class="card border-0 shadow-sm mb-4">
                <div class="card-header bg-transparent border-0">
                    <h6 class="fw-bold mb-0">Teaching Stats</h6>
                </div>
                <div class="card-body">
                    <div class="d-flex justify-content-between align-items-center mb-2">
                        <span class="text-muted">Published Courses</span>
                        <span class="fw-semibold"><?= $stats['published_courses'] ?></span>
                    </div>
                    <div class="d-flex justify-content-between align-items-center mb-2">
                        <span class="text-muted">Total Revenue</span>
                        <span class="fw-semibold">$<?= number_format($stats['total_revenue'], 2) ?></span>
                    </div>
                    <div class="d-flex justify-content-between align-items-center mb-2">
                        <span class="text-muted">Completion Rate</span>
                        <span class="fw-semibold"><?= $stats['completion_rate'] ?>%</span>
                    </div>
                    <div class="d-flex justify-content-between align-items-center">
                        <span class="text-muted">Average Rating</span>
                        <span class="fw-semibold"><?= $stats['avg_rating'] ?>/5.0</span>
                    </div>
                </div>
            </div>

            <!-- Quick Actions -->
            <div class="card border-0 shadow-sm">
                <div class="card-header bg-transparent border-0">
                    <h6 class="fw-bold mb-0">Quick Actions</h6>
                </div>
                <div class="card-body">
                    <div class="d-grid gap-2">
                        <a href="<?= base_url('instructor/courses/create') ?>" class="btn btn-outline-primary btn-sm">
                            <i class="fas fa-plus me-2"></i>Create New Course
                        </a>
                        <a href="<?= base_url('instructor/analytics') ?>" class="btn btn-outline-info btn-sm">
                            <i class="fas fa-chart-bar me-2"></i>View Analytics
                        </a>
                        <a href="<?= base_url('instructor/earnings') ?>" class="btn btn-outline-success btn-sm">
                            <i class="fas fa-dollar-sign me-2"></i>Earnings Report
                        </a>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<?= $this->endSection() ?> 