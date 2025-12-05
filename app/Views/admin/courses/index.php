<?= $this->extend('layout/main') ?>

<?= $this->section('content') ?>

<div class="container-fluid py-4">
    <!-- Page Header -->
    <div class="d-flex justify-content-between align-items-center mb-4">
        <div>
            <h1 class="h3 fw-bold mb-1">Manage Courses</h1>
            <p class="text-muted mb-0">Review and approve instructor courses</p>
        </div>
        <div class="d-flex gap-2">
            <a href="<?= base_url('admin/courses?status=all') ?>" class="btn btn-outline-secondary">
                <i class="fas fa-list me-2"></i>All Courses
            </a>
            <a href="<?= base_url('admin/courses?status=pending') ?>" class="btn btn-warning">
                <i class="fas fa-clock me-2"></i>Pending Review
            </a>
        </div>
    </div>

    <?php if (session()->getFlashdata('success')): ?>
        <div class="alert alert-success">
            <?= session()->getFlashdata('success') ?>
        </div>
    <?php endif; ?>

    <?php if (session()->getFlashdata('error')): ?>
        <div class="alert alert-danger">
            <?= session()->getFlashdata('error') ?>
        </div>
    <?php endif; ?>

    <!-- Filters and Search -->
    <div class="card border-0 shadow-sm mb-4">
        <div class="card-body">
            <form method="GET" action="<?= base_url('admin/courses') ?>" class="row g-3">
                <div class="col-md-4">
                    <label for="status" class="form-label">Status</label>
                    <select name="status" id="status" class="form-select">
                        <option value="">All Statuses</option>
                        <option value="draft" <?= $status === 'draft' ? 'selected' : '' ?>>Draft</option>
                        <option value="pending" <?= $status === 'pending' ? 'selected' : '' ?>>Pending</option>
                        <option value="published" <?= $status === 'published' ? 'selected' : '' ?>>Published</option>
                        <option value="rejected" <?= $status === 'rejected' ? 'selected' : '' ?>>Rejected</option>
                    </select>
                </div>
                <div class="col-md-6">
                    <label for="search" class="form-label">Search</label>
                    <input type="text" name="search" id="search" class="form-control" 
                           placeholder="Search by title, description, or instructor..." 
                           value="<?= esc($search) ?>">
                </div>
                <div class="col-md-2">
                    <label class="form-label">&nbsp;</label>
                    <div class="d-grid">
                        <button type="submit" class="btn btn-primary">
                            <i class="fas fa-search me-2"></i>Search
                        </button>
                    </div>
                </div>
            </form>
        </div>
    </div>

    <!-- Courses Table -->
    <div class="card border-0 shadow-sm">
        <div class="card-header bg-transparent border-0">
            <div class="row align-items-center">
                <div class="col-md-6">
                    <h5 class="fw-bold mb-0">All Courses (<?= $total ?>)</h5>
                </div>
                <div class="col-md-6 text-end">
                    <small class="text-muted">
                        Showing <?= count($courses) ?> of <?= $total ?> courses
                    </small>
                </div>
            </div>
        </div>
        <div class="card-body">
            <?php if (empty($courses)): ?>
                <div class="text-center py-5">
                    <i class="fas fa-book-open fa-3x text-muted mb-3"></i>
                    <h5 class="text-muted">No courses found</h5>
                    <p class="text-muted">Try adjusting your search criteria or filters.</p>
                </div>
            <?php else: ?>
                <div class="table-responsive">
                    <table class="table table-hover">
                        <thead>
                            <tr>
                                <th>Course</th>
                                <th>Instructor</th>
                                <th>Category</th>
                                <th>Price</th>
                                <th>Status</th>
                                <th>Created</th>
                                <th>Actions</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php foreach ($courses as $course): ?>
                                <tr>
                                    <td>
                                        <div class="d-flex align-items-center">
                                                                        <img src="<?= $course->thumbnail_url ?? 'https://via.placeholder.com/60x40/6c757d/ffffff?text=No+Image' ?>"
                                 alt="Course thumbnail" class="rounded me-3" style="width: 60px; height: 40px; object-fit: cover;">
                                            <div>
                                                <div class="fw-semibold"><?= esc($course->title) ?></div>
                                                <small class="text-muted"><?= esc(substr($course->description, 0, 50)) ?>...</small>
                                            </div>
                                        </div>
                                    </td>
                                    <td>
                                        <div class="fw-semibold"><?= esc($course->instructor_name) ?></div>
                                    </td>
                                    <td>
                                        <span class="badge bg-light text-dark">
                                            <?= esc($course->category_name ?? 'Uncategorized') ?>
                                        </span>
                                    </td>
                                    <td>
                                        <span class="fw-semibold text-success">
                                            $<?= number_format($course->price, 2) ?>
                                        </span>
                                    </td>
                                    <td>
                                        <?php
                                        $statusColors = [
                                            'draft' => 'secondary',
                                            'pending' => 'warning',
                                            'published' => 'success',
                                            'rejected' => 'danger'
                                        ];
                                        $statusColor = $statusColors[$course->status] ?? 'secondary';
                                        ?>
                                        <span class="badge bg-<?= $statusColor ?>">
                                            <?= ucfirst($course->status) ?>
                                        </span>
                                    </td>
                                    <td><?= date('M d, Y', strtotime($course->created_at)) ?></td>
                                    <td>
                                        <div class="btn-group" role="group">
                                            <a href="<?= base_url('admin/courses/' . $course->id . '/view') ?>" 
                                               class="btn btn-sm btn-outline-primary" title="View Details">
                                                <i class="fas fa-eye"></i>
                                            </a>
                                            <?php if ($course->status === 'pending'): ?>
                                                <a href="<?= base_url('admin/courses/' . $course->id . '/approve') ?>" 
                                                   class="btn btn-sm btn-outline-success" title="Approve Course"
                                                   onclick="return confirm('Are you sure you want to approve this course?')">
                                                    <i class="fas fa-check"></i>
                                                </a>
                                                <a href="<?= base_url('admin/courses/' . $course->id . '/reject') ?>" 
                                                   class="btn btn-sm btn-outline-danger" title="Reject Course"
                                                   onclick="return confirm('Are you sure you want to reject this course?')">
                                                    <i class="fas fa-times"></i>
                                                </a>
                                            <?php endif; ?>
                                        </div>
                                    </td>
                                </tr>
                            <?php endforeach; ?>
                        </tbody>
                    </table>
                </div>

                <!-- Pagination -->
                <?php if (isset($pager) && $pager->getPageCount() > 1): ?>
                    <div class="d-flex justify-content-center mt-4">
                        <?= $pager->links() ?>
                    </div>
                <?php endif; ?>
            <?php endif; ?>
        </div>
    </div>
</div>

<script>
// Auto-submit form when status changes
document.getElementById('status').addEventListener('change', function() {
    this.form.submit();
});

// Search functionality
document.getElementById('search').addEventListener('keyup', function(e) {
    if (e.key === 'Enter') {
        this.form.submit();
    }
});
</script>

<?= $this->endSection() ?> 