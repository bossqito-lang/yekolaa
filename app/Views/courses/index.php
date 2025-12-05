<?= $this->extend('layout/main') ?>

<?= $this->section('content') ?>

<div class="container-fluid py-4">
    <!-- Header -->
    <div class="row mb-4">
        <div class="col-12">
            <div class="d-flex justify-content-between align-items-center">
                <div>
                    <h1 class="fw-bold mb-2">Explore Courses</h1>
                    <p class="text-muted mb-0">Discover thousands of courses from expert instructors</p>
                </div>
                <div class="d-flex gap-2">
                    <button class="btn btn-outline-primary" data-bs-toggle="modal" data-bs-target="#filterModal">
                        <i class="fas fa-filter me-2"></i>Filters
                    </button>
                    <div class="dropdown">
                        <button class="btn btn-outline-secondary dropdown-toggle" type="button" data-bs-toggle="dropdown">
                            <i class="fas fa-sort me-2"></i>Sort
                        </button>
                        <ul class="dropdown-menu">
                            <li><a class="dropdown-item" href="?sort=relevance">Most Relevant</a></li>
                            <li><a class="dropdown-item" href="?sort=newest">Newest</a></li>
                            <li><a class="dropdown-item" href="?sort=popular">Most Popular</a></li>
                            <li><a class="dropdown-item" href="?sort=rating">Highest Rated</a></li>
                            <li><a class="dropdown-item" href="?sort=price_low">Price: Low to High</a></li>
                            <li><a class="dropdown-item" href="?sort=price_high">Price: High to Low</a></li>
                        </ul>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Search and Filters -->
    <div class="row mb-4">
        <div class="col-12">
            <div class="card border-0 shadow-sm">
                <div class="card-body">
                    <form method="GET" action="<?= base_url('courses') ?>" class="row g-3">
                        <div class="col-lg-6">
                            <div class="input-group">
                                <span class="input-group-text bg-light border-end-0">
                                    <i class="fas fa-search text-muted"></i>
                                </span>
                                <input type="text" class="form-control border-start-0" name="search" 
                                       placeholder="Search for courses..." value="<?= esc($search ?? '') ?>">
                            </div>
                        </div>
                        <div class="col-lg-3">
                            <select class="form-select" name="category">
                                <option value="">All Categories</option>
                                <option value="development" <?= ($category ?? '') === 'development' ? 'selected' : '' ?>>Development</option>
                                <option value="business" <?= ($category ?? '') === 'business' ? 'selected' : '' ?>>Business</option>
                                <option value="design" <?= ($category ?? '') === 'design' ? 'selected' : '' ?>>Design</option>
                                <option value="marketing" <?= ($category ?? '') === 'marketing' ? 'selected' : '' ?>>Marketing</option>
                                <option value="music" <?= ($category ?? '') === 'music' ? 'selected' : '' ?>>Music</option>
                                <option value="photography" <?= ($category ?? '') === 'photography' ? 'selected' : '' ?>>Photography</option>
                            </select>
                        </div>
                        <div class="col-lg-3">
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
    <div class="row mb-4">
        <div class="col-12">
            <div class="d-flex justify-content-between align-items-center">
                <p class="text-muted mb-0">
                    <?php if (!empty($search) || !empty($category)): ?>
                        Showing results for 
                        <?php if (!empty($search)): ?>
                            "<strong><?= esc($search) ?></strong>"
                        <?php endif; ?>
                        <?php if (!empty($category)): ?>
                            in <strong><?= ucfirst($category) ?></strong>
                        <?php endif; ?>
                    <?php else: ?>
                        All available courses
                    <?php endif; ?>
                </p>
                <p class="text-muted mb-0">
                    <?= count($courses) ?> course<?= count($courses) !== 1 ? 's' : '' ?> found
                </p>
            </div>
        </div>
    </div>

    <!-- Courses Grid -->
    <div class="row">
        <?php if (!empty($courses)): ?>
            <?php foreach ($courses as $course): ?>
                <div class="col-lg-4 col-md-6 mb-4">
                    <div class="card course-card h-100 border-0 shadow-sm">
                        <div class="position-relative">
                            <img src="<?= $course->thumbnail_url ?? 'https://via.placeholder.com/400x250/a435f0/ffffff?text=Course' ?>" 
                                 class="card-img-top" alt="<?= esc($course->title) ?>" 
                                 style="height: 200px; object-fit: cover;">
                            <div class="position-absolute top-0 end-0 m-2">
                                <span class="badge bg-primary"><?= esc($course->category_name ?? 'Uncategorized') ?></span>
                            </div>
                            <?php if ($course->price == 0): ?>
                                <div class="position-absolute top-0 start-0 m-2">
                                    <span class="badge bg-success">Free</span>
                                </div>
                            <?php endif; ?>
                        </div>
                        <div class="card-body d-flex flex-column">
                            <h5 class="card-title fw-semibold mb-2"><?= esc($course->title) ?></h5>
                            <p class="text-muted small mb-2">by <?= esc($course->instructor_name) ?></p>
                            
                            <div class="d-flex align-items-center mb-2">
                                <div class="course-rating me-2">
                                    <i class="fas fa-star"></i>
                                    <i class="fas fa-star"></i>
                                    <i class="fas fa-star"></i>
                                    <i class="fas fa-star"></i>
                                    <i class="fas fa-star"></i>
                                </div>
                                <small class="text-muted">(4.8)</small>
                                <small class="text-muted ms-2">• 1,234 students enrolled</small>
                            </div>
                            
                            <p class="card-text text-muted small flex-grow-1">
                                <?= esc(substr($course->description ?? 'Learn valuable skills with this comprehensive course.', 0, 100)) ?>...
                            </p>
                            
                            <div class="d-flex justify-content-between align-items-center mt-auto">
                                <div class="course-price fw-bold">
                                    <?php if ($course->price == 0): ?>
                                        Free
                                    <?php else: ?>
                                        $<?= number_format($course->price, 2) ?>
                                    <?php endif; ?>
                                </div>
                                <div class="d-flex gap-2">
                                    <a href="<?= base_url('courses/' . ($course->slug ?? $course->id)) ?>" class="btn btn-outline-primary btn-sm">
                                        Learn More
                                    </a>
                                    <button class="btn btn-outline-secondary btn-sm" onclick="shareCourseCard('<?= esc($course->title) ?>', '<?= esc(substr($course->description ?? '', 0, 100)) ?>', '<?= base_url('courses/' . ($course->slug ?? $course->id)) ?>', '<?= esc($course->instructor_name ?? '') ?>', '<?= $course->price == 0 ? "Free" : "$" . number_format($course->price, 2) ?>')" title="Share Course">
                                        <i class="fas fa-share"></i>
                                    </button>
                                    <?php if ($course->price > 0): ?>
                                        <form action="<?= base_url('cart/add/' . $course->id) ?>" method="post" class="d-inline">
                                            <?= csrf_field() ?>
                                            <button type="submit" class="btn btn-primary btn-sm">
                                                <i class="fas fa-cart-plus me-1"></i>Add to Cart
                                            </button>
                                        </form>
                                    <?php endif; ?>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            <?php endforeach; ?>
        <?php else: ?>
            <div class="col-12">
                <div class="text-center py-5">
                    <i class="fas fa-search fa-3x text-muted mb-3"></i>
                    <h4 class="text-muted mb-2">No courses found</h4>
                    <p class="text-muted mb-3">
                        <?php if (!empty($search) || !empty($category)): ?>
                            Try adjusting your search criteria or browse all courses.
                        <?php else: ?>
                            No courses are available at the moment.
                        <?php endif; ?>
                    </p>
                    <?php if (!empty($search) || !empty($category)): ?>
                        <a href="<?= base_url('courses') ?>" class="btn btn-primary">Browse All Courses</a>
                    <?php endif; ?>
                </div>
            </div>
        <?php endif; ?>
    </div>

    <!-- Pagination -->
    <?php if (isset($pager) && $pager->getPageCount() > 1): ?>
        <div class="row">
            <div class="col-12">
                <nav aria-label="Course pagination">
                    <?= $pager->links() ?>
                </nav>
            </div>
        </div>
    <?php endif; ?>
</div>

<!-- Filter Modal -->
<div class="modal fade" id="filterModal" tabindex="-1">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title">Filter Courses</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <div class="modal-body">
                <form method="GET" action="<?= base_url('courses') ?>">
                    <div class="mb-3">
                        <label class="form-label fw-semibold">Price Range</label>
                        <div class="form-check">
                            <input class="form-check-input" type="radio" name="price" value="free" id="priceFree">
                            <label class="form-check-label" for="priceFree">Free</label>
                        </div>
                        <div class="form-check">
                            <input class="form-check-input" type="radio" name="price" value="paid" id="pricePaid">
                            <label class="form-check-label" for="pricePaid">Paid</label>
                        </div>
                    </div>
                    
                    <div class="mb-3">
                        <label class="form-label fw-semibold">Level</label>
                        <div class="form-check">
                            <input class="form-check-input" type="checkbox" name="level[]" value="beginner" id="levelBeginner">
                            <label class="form-check-label" for="levelBeginner">Beginner</label>
                        </div>
                        <div class="form-check">
                            <input class="form-check-input" type="checkbox" name="level[]" value="intermediate" id="levelIntermediate">
                            <label class="form-check-label" for="levelIntermediate">Intermediate</label>
                        </div>
                        <div class="form-check">
                            <input class="form-check-input" type="checkbox" name="level[]" value="advanced" id="levelAdvanced">
                            <label class="form-check-label" for="levelAdvanced">Advanced</label>
                        </div>
                    </div>
                    
                    <div class="mb-3">
                        <label class="form-label fw-semibold">Rating</label>
                        <div class="form-check">
                            <input class="form-check-input" type="checkbox" name="rating[]" value="4.5" id="rating45">
                            <label class="form-check-label" for="rating45">4.5 & up</label>
                        </div>
                        <div class="form-check">
                            <input class="form-check-input" type="checkbox" name="rating[]" value="4.0" id="rating40">
                            <label class="form-check-label" for="rating40">4.0 & up</label>
                        </div>
                        <div class="form-check">
                            <input class="form-check-input" type="checkbox" name="rating[]" value="3.5" id="rating35">
                            <label class="form-check-label" for="rating35">3.5 & up</label>
                        </div>
                    </div>
                    
                    <div class="d-grid gap-2">
                        <button type="submit" class="btn btn-primary">Apply Filters</button>
                        <a href="<?= base_url('courses') ?>" class="btn btn-outline-secondary">Clear All</a>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>

<style>
.course-card {
    transition: transform 0.2s, box-shadow 0.2s;
}

.course-card:hover {
    transform: translateY(-4px);
    box-shadow: 0 12px 30px rgba(0,0,0,0.15) !important;
}

.course-rating {
    color: var(--warning-color);
}

.course-price {
    font-size: 1.1rem;
    color: var(--primary-color);
}

.pagination .page-link {
    color: var(--accent-color);
    border-color: var(--border-color);
}

.pagination .page-item.active .page-link {
    background-color: var(--accent-color);
    border-color: var(--accent-color);
}

.pagination .page-link:hover {
    color: var(--accent-color);
    background-color: var(--light-bg);
}
</style>

<script>
// Course card sharing functionality
function shareCourseCard(title, description, url, instructor, price) {
    const courseData = {
        title: title,
        description: description,
        url: url,
        instructor: instructor,
        price: price
    };

    // Try native sharing first (mobile devices)
    if (navigator.share) {
        navigator.share({
            title: courseData.title,
            text: `Check out this course: ${courseData.title} by ${courseData.instructor} - ${courseData.price}`,
            url: courseData.url
        }).then(() => {
            showToast('Course shared successfully!', 'success');
        }).catch((error) => {
            console.log('Error sharing:', error);
            // Fallback to copy link
            copyCourseLink(courseData.url);
        });
    } else {
        // Fallback: copy link to clipboard
        copyCourseLink(courseData.url);
    }
}

// Copy course link to clipboard
function copyCourseLink(url) {
    navigator.clipboard.writeText(url).then(function() {
        showToast('Course link copied to clipboard!', 'success');
    }).catch(function(err) {
        console.error('Could not copy text: ', err);
        showToast('Failed to copy link', 'error');
    });
}

// Show toast notification
function showToast(message, type = 'info') {
    // Create toast element
    const toastHtml = `
        <div class="toast align-items-center text-white bg-${type === 'success' ? 'success' : type === 'error' ? 'danger' : 'info'} border-0" role="alert" aria-live="assertive" aria-atomic="true">
            <div class="d-flex">
                <div class="toast-body">
                    ${message}
                </div>
                <button type="button" class="btn-close btn-close-white me-2 m-auto" data-bs-dismiss="toast" aria-label="Close"></button>
            </div>
        </div>
    `;
    
    // Add toast to page
    const toastContainer = document.getElementById('toastContainer') || createToastContainer();
    toastContainer.insertAdjacentHTML('beforeend', toastHtml);
    
    // Show the last added toast
    const toasts = toastContainer.querySelectorAll('.toast');
    const lastToast = toasts[toasts.length - 1];
    const bsToast = new bootstrap.Toast(lastToast);
    bsToast.show();
    
    // Remove toast after it's hidden
    lastToast.addEventListener('hidden.bs.toast', function() {
        lastToast.remove();
    });
}

// Create toast container if it doesn't exist
function createToastContainer() {
    const container = document.createElement('div');
    container.id = 'toastContainer';
    container.className = 'toast-container position-fixed top-0 end-0 p-3';
    container.style.zIndex = '9999';
    document.body.appendChild(container);
    return container;
}
</script>

<?= $this->endSection() ?> 