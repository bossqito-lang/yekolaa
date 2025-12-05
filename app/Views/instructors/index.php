<?= $this->extend('layout/main') ?>

<?= $this->section('content') ?>

<div class="container-fluid py-4">
    <!-- Header -->
    <div class="row mb-4">
        <div class="col-12">
            <div class="d-flex justify-content-between align-items-center">
                <div>
                    <h1 class="fw-bold mb-2">Expert Instructors</h1>
                    <p class="text-muted mb-0">Learn from industry professionals and subject matter experts</p>
                </div>
                <div class="d-flex gap-2">
                    <button class="btn btn-outline-primary" data-bs-toggle="modal" data-bs-target="#filterModal">
                        <i class="fas fa-filter me-2"></i>Filter
                    </button>
                </div>
            </div>
        </div>
    </div>

    <!-- Search and Filter -->
    <div class="row mb-4">
        <div class="col-12">
            <div class="card border-0 shadow-sm">
                <div class="card-body">
                    <form method="GET" action="<?= base_url('instructors') ?>" class="row g-3">
                        <div class="col-md-8">
                            <div class="input-group">
                                <span class="input-group-text bg-transparent border-end-0">
                                    <i class="fas fa-search text-muted"></i>
                                </span>
                                <input type="text" class="form-control border-start-0" name="search" 
                                       placeholder="Search instructors by name or expertise..." 
                                       value="<?= esc($search ?? '') ?>">
                            </div>
                        </div>
                        <div class="col-md-4">
                            <button type="submit" class="btn btn-primary w-100">
                                <i class="fas fa-search me-2"></i>Search
                            </button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>

    <!-- Results Info -->
    <?php if (!empty($search) || !empty($instructors)): ?>
        <div class="row mb-4">
            <div class="col-12">
                <div class="d-flex justify-content-between align-items-center">
                    <div>
                        <span class="text-muted">
                            <?php if (!empty($search)): ?>
                                Showing results for "<strong><?= esc($search) ?></strong>"
                            <?php endif; ?>
                            <?= count($instructors) ?> instructor<?= count($instructors) !== 1 ? 's' : '' ?> found
                        </span>
                    </div>
                    <div class="d-flex gap-2">
                        <select class="form-select form-select-sm" style="width: auto;">
                            <option>Sort by: Name</option>
                            <option>Sort by: Rating</option>
                            <option>Sort by: Students</option>
                            <option>Sort by: Courses</option>
                        </select>
                    </div>
                </div>
            </div>
        </div>
    <?php endif; ?>

    <!-- Instructors Grid -->
    <div class="row">
        <?php if (!empty($instructors)): ?>
            <?php foreach ($instructors as $instructor): ?>
                <div class="col-lg-4 col-md-6 mb-4">
                    <div class="card border-0 shadow-sm h-100 instructor-card">
                        <div class="card-body">
                            <div class="text-center mb-3">
                                <img src="https://via.placeholder.com/120x120/a435f0/ffffff?text=<?= substr($instructor->name, 0, 1) ?>" 
                                     alt="<?= esc($instructor->name) ?>" 
                                     class="rounded-circle mb-3" 
                                     style="width: 120px; height: 120px; object-fit: cover;">
                                <h5 class="fw-bold mb-1"><?= esc($instructor->name) ?></h5>
                                <p class="text-muted mb-2"><?= esc($instructor->bio ?? 'Expert Instructor') ?></p>
                            </div>

                            <!-- Stats -->
                            <div class="row text-center mb-3">
                                <div class="col-4">
                                    <div class="fw-bold text-primary"><?= $instructor->total_courses ?? 0 ?></div>
                                    <small class="text-muted">Courses</small>
                                </div>
                                <div class="col-4">
                                    <div class="fw-bold text-primary"><?= number_format($instructor->total_students ?? 0) ?></div>
                                    <small class="text-muted">Students</small>
                                </div>
                                <div class="col-4">
                                    <div class="fw-bold text-primary">
                                        <?php 
                                        $rating = $instructor->avg_rating ?? 0;
                                        echo number_format($rating, 1);
                                        ?>
                                    </div>
                                    <small class="text-muted">Rating</small>
                                </div>
                            </div>

                            <!-- Rating Stars -->
                            <div class="text-center mb-3">
                                <div class="course-rating">
                                    <?php for ($i = 1; $i <= 5; $i++): ?>
                                        <i class="fas fa-star <?= $i <= $rating ? '' : 'text-muted' ?>"></i>
                                    <?php endfor; ?>
                                </div>
                            </div>

                            <!-- Action Buttons -->
                            <div class="d-grid gap-2">
                                <a href="<?= base_url('instructor/' . $instructor->id) ?>" class="btn btn-outline-primary">
                                    <i class="fas fa-user me-2"></i>View Profile
                                </a>
                                <a href="<?= base_url('courses?instructor=' . $instructor->id) ?>" class="btn btn-primary">
                                    <i class="fas fa-play me-2"></i>View Courses
                                </a>
                            </div>
                        </div>
                    </div>
                </div>
            <?php endforeach; ?>
        <?php else: ?>
            <div class="col-12">
                <div class="text-center py-5">
                    <i class="fas fa-users fa-3x text-muted mb-3"></i>
                    <h4 class="text-muted mb-2">No instructors found</h4>
                    <p class="text-muted mb-3">
                        <?php if (!empty($search)): ?>
                            No instructors match your search criteria. Try adjusting your search terms.
                        <?php else: ?>
                            We're working on adding more instructors to our platform.
                        <?php endif; ?>
                    </p>
                    <?php if (!empty($search)): ?>
                        <a href="<?= base_url('instructors') ?>" class="btn btn-primary">
                            <i class="fas fa-arrow-left me-2"></i>Clear Search
                        </a>
                    <?php endif; ?>
                </div>
            </div>
        <?php endif; ?>
    </div>

    <!-- Pagination -->
    <?php if (!empty($pager) && $pager->getPageCount() > 1): ?>
        <div class="row mt-4">
            <div class="col-12">
                <div class="d-flex justify-content-center">
                    <?= $pager->links() ?>
                </div>
            </div>
        </div>
    <?php endif; ?>
</div>

<!-- Filter Modal -->
<div class="modal fade" id="filterModal" tabindex="-1">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title">Filter Instructors</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <div class="modal-body">
                <form id="filterForm">
                    <div class="mb-3">
                        <label class="form-label">Rating</label>
                        <div class="form-check">
                            <input class="form-check-input" type="checkbox" value="4" id="rating4">
                            <label class="form-check-label" for="rating4">
                                4+ stars
                            </label>
                        </div>
                        <div class="form-check">
                            <input class="form-check-input" type="checkbox" value="3" id="rating3">
                            <label class="form-check-label" for="rating3">
                                3+ stars
                            </label>
                        </div>
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Experience Level</label>
                        <div class="form-check">
                            <input class="form-check-input" type="checkbox" value="expert" id="expert">
                            <label class="form-check-label" for="expert">
                                Expert (10+ years)
                            </label>
                        </div>
                        <div class="form-check">
                            <input class="form-check-input" type="checkbox" value="intermediate" id="intermediate">
                            <label class="form-check-label" for="intermediate">
                                Intermediate (5-10 years)
                            </label>
                        </div>
                        <div class="form-check">
                            <input class="form-check-input" type="checkbox" value="beginner" id="beginner">
                            <label class="form-check-label" for="beginner">
                                Beginner (1-5 years)
                            </label>
                        </div>
                    </div>
                </form>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
                <button type="button" class="btn btn-primary" onclick="applyFilters()">Apply Filters</button>
            </div>
        </div>
    </div>
</div>

<style>
.instructor-card {
    transition: transform 0.2s ease-in-out, box-shadow 0.2s ease-in-out;
}

.instructor-card:hover {
    transform: translateY(-5px);
    box-shadow: 0 10px 25px rgba(0, 0, 0, 0.1) !important;
}

.course-rating {
    color: var(--warning-color);
}

.pagination .page-link {
    color: var(--primary-color);
    border-color: var(--light-border);
}

.pagination .page-item.active .page-link {
    background-color: var(--primary-color);
    border-color: var(--primary-color);
}

.pagination .page-link:hover {
    color: var(--primary-color);
    background-color: var(--light-bg);
}
</style>

<script>
function applyFilters() {
    // Get selected filters
    const ratingFilters = Array.from(document.querySelectorAll('input[type="checkbox"]:checked'))
        .map(cb => cb.value);
    
    // Build query string
    const params = new URLSearchParams();
    if (ratingFilters.length > 0) {
        params.append('rating', ratingFilters.join(','));
    }
    
    // Redirect with filters
    const url = '<?= base_url('instructors') ?>' + (params.toString() ? '?' + params.toString() : '');
    window.location.href = url;
}
</script>

<?= $this->endSection() ?> 