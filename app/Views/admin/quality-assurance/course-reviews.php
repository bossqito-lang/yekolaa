<?= $this->extend('layout/main') ?>

<?= $this->section('content') ?>

<div class="container-fluid py-4">
    <!-- Page Header -->
    <div class="d-flex justify-content-between align-items-center mb-4">
        <div>
            <h1 class="h3 fw-bold mb-1">Course Quality Reviews</h1>
            <p class="text-muted mb-0">Manage and track course quality assessments</p>
        </div>
        <div class="d-flex gap-2">
            <a href="<?= base_url('admin/quality-assurance') ?>" class="btn btn-outline-secondary">
                <i class="fas fa-arrow-left me-2"></i>Back to QA Dashboard
            </a>
        </div>
    </div>

    <!-- Filters -->
    <div class="card border-0 shadow-sm mb-4">
        <div class="card-body">
            <form method="get" class="row g-3">
                <div class="col-md-4">
                    <label for="status" class="form-label">Status</label>
                    <select name="status" id="status" class="form-select">
                        <option value="">All Statuses</option>
                        <option value="pending" <?= $status === 'pending' ? 'selected' : '' ?>>Pending</option>
                        <option value="approved" <?= $status === 'approved' ? 'selected' : '' ?>>Approved</option>
                        <option value="rejected" <?= $status === 'rejected' ? 'selected' : '' ?>>Rejected</option>
                        <option value="needs_improvement" <?= $status === 'needs_improvement' ? 'selected' : '' ?>>Needs Improvement</option>
                    </select>
                </div>
                <div class="col-md-6">
                    <label for="search" class="form-label">Search</label>
                    <input type="text" name="search" id="search" class="form-control" 
                           value="<?= esc($search) ?>" 
                           placeholder="Search by course title, reviewer, or instructor...">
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

    <!-- Statistics -->
    <div class="row mb-4">
        <div class="col-md-3">
            <div class="card border-0 shadow-sm">
                <div class="card-body text-center">
                    <h4 class="text-primary mb-1"><?= $total ?></h4>
                    <p class="text-muted mb-0">Total Reviews</p>
                </div>
            </div>
        </div>
        <div class="col-md-3">
            <div class="card border-0 shadow-sm">
                <div class="card-body text-center">
                    <h4 class="text-warning mb-1">
                        <?= array_reduce($reviews, function($carry, $item) { 
                            return $carry + ($item->status === 'pending' ? 1 : 0); 
                        }, 0) ?>
                    </h4>
                    <p class="text-muted mb-0">Pending</p>
                </div>
            </div>
        </div>
        <div class="col-md-3">
            <div class="card border-0 shadow-sm">
                <div class="card-body text-center">
                    <h4 class="text-success mb-1">
                        <?= array_reduce($reviews, function($carry, $item) { 
                            return $carry + ($item->status === 'approved' ? 1 : 0); 
                        }, 0) ?>
                    </h4>
                    <p class="text-muted mb-0">Approved</p>
                </div>
            </div>
        </div>
        <div class="col-md-3">
            <div class="card border-0 shadow-sm">
                <div class="card-body text-center">
                    <h4 class="text-danger mb-1">
                        <?= array_reduce($reviews, function($carry, $item) { 
                            return $carry + ($item->status === 'rejected' ? 1 : 0); 
                        }, 0) ?>
                    </h4>
                    <p class="text-muted mb-0">Rejected</p>
                </div>
            </div>
        </div>
    </div>

    <!-- Reviews Table -->
    <div class="card border-0 shadow-sm">
        <div class="card-header bg-transparent border-0">
            <h5 class="mb-0">Course Quality Reviews</h5>
        </div>
        <div class="card-body">
            <?php if (empty($reviews)): ?>
                <div class="text-center py-5">
                    <i class="fas fa-clipboard-check text-muted fa-3x mb-3"></i>
                    <h5 class="text-muted">No reviews found</h5>
                    <p class="text-muted">No course quality reviews match your current filters.</p>
                </div>
            <?php else: ?>
                <div class="table-responsive">
                    <table class="table table-hover">
                        <thead>
                            <tr>
                                <th>Course</th>
                                <th>Instructor</th>
                                <th>Reviewer</th>
                                <th>Overall Score</th>
                                <th>Status</th>
                                <th>Review Date</th>
                                <th>Actions</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php foreach ($reviews as $review): ?>
                                <tr>
                                    <td>
                                        <div>
                                            <h6 class="mb-1"><?= esc($review->course_title) ?></h6>
                                            <small class="text-muted">Review Type: <?= ucfirst($review->review_type) ?></small>
                                        </div>
                                    </td>
                                    <td>
                                        <span class="text-muted"><?= esc($review->instructor_name) ?></span>
                                    </td>
                                    <td>
                                        <span class="text-muted"><?= esc($review->reviewer_name) ?></span>
                                    </td>
                                    <td>
                                        <div class="d-flex align-items-center">
                                            <div class="me-2">
                                                <strong><?= number_format($review->overall_score, 1) ?>/10</strong>
                                            </div>
                                            <div class="progress flex-grow-1" style="height: 6px;">
                                                <div class="progress-bar bg-<?= $review->overall_score >= 8 ? 'success' : ($review->overall_score >= 6 ? 'warning' : 'danger') ?>" 
                                                     style="width: <?= ($review->overall_score / 10) * 100 ?>%"></div>
                                            </div>
                                        </div>
                                    </td>
                                    <td>
                                        <span class="badge bg-<?= $review->status === 'approved' ? 'success' : ($review->status === 'rejected' ? 'danger' : ($review->status === 'needs_improvement' ? 'warning' : 'secondary')) ?>">
                                            <?= ucfirst(str_replace('_', ' ', $review->status)) ?>
                                        </span>
                                    </td>
                                    <td>
                                        <small class="text-muted">
                                            <?= date('M j, Y', strtotime($review->created_at)) ?>
                                        </small>
                                    </td>
                                    <td>
                                        <div class="btn-group btn-group-sm">
                                            <a href="<?= base_url('admin/quality-assurance/courses/' . $review->course_id . '/review') ?>" 
                                               class="btn btn-outline-primary">
                                                <i class="fas fa-eye"></i>
                                            </a>
                                            <button type="button" class="btn btn-outline-info" 
                                                    data-bs-toggle="modal" 
                                                    data-bs-target="#reviewModal<?= $review->id ?>">
                                                <i class="fas fa-info-circle"></i>
                                            </button>
                                        </div>
                                    </td>
                                </tr>

                                <!-- Review Details Modal -->
                                <div class="modal fade" id="reviewModal<?= $review->id ?>" tabindex="-1">
                                    <div class="modal-dialog modal-lg">
                                        <div class="modal-content">
                                            <div class="modal-header">
                                                <h5 class="modal-title">Review Details</h5>
                                                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                                            </div>
                                            <div class="modal-body">
                                                <div class="row mb-3">
                                                    <div class="col-md-6">
                                                        <strong>Course:</strong> <?= esc($review->course_title) ?>
                                                    </div>
                                                    <div class="col-md-6">
                                                        <strong>Reviewer:</strong> <?= esc($review->reviewer_name) ?>
                                                    </div>
                                                </div>
                                                
                                                <div class="row mb-3">
                                                    <div class="col-md-6">
                                                        <strong>Content Quality:</strong> <?= number_format($review->content_quality_score, 1) ?>/10
                                                    </div>
                                                    <div class="col-md-6">
                                                        <strong>Video Quality:</strong> <?= number_format($review->video_quality_score, 1) ?>/10
                                                    </div>
                                                </div>
                                                
                                                <div class="row mb-3">
                                                    <div class="col-md-6">
                                                        <strong>Audio Quality:</strong> <?= number_format($review->audio_quality_score, 1) ?>/10
                                                    </div>
                                                    <div class="col-md-6">
                                                        <strong>Structure Quality:</strong> <?= number_format($review->structure_quality_score, 1) ?>/10
                                                    </div>
                                                </div>
                                                
                                                <div class="row mb-3">
                                                    <div class="col-md-6">
                                                        <strong>Accessibility:</strong> <?= number_format($review->accessibility_score, 1) ?>/10
                                                    </div>
                                                    <div class="col-md-6">
                                                        <strong>Overall Score:</strong> <strong><?= number_format($review->overall_score, 1) ?>/10</strong>
                                                    </div>
                                                </div>

                                                <?php if ($review->notes): ?>
                                                    <div class="mb-3">
                                                        <strong>Notes:</strong>
                                                        <p class="mb-0"><?= esc($review->notes) ?></p>
                                                    </div>
                                                <?php endif; ?>

                                                <?php if ($review->recommendations): ?>
                                                    <div class="mb-3">
                                                        <strong>Recommendations:</strong>
                                                        <p class="mb-0"><?= esc($review->recommendations) ?></p>
                                                    </div>
                                                <?php endif; ?>
                                            </div>
                                            <div class="modal-footer">
                                                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Close</button>
                                                <a href="<?= base_url('admin/quality-assurance/courses/' . $review->course_id . '/review') ?>" 
                                                   class="btn btn-primary">View Full Review</a>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            <?php endforeach; ?>
                        </tbody>
                    </table>
                </div>

                <!-- Pagination -->
                <?php if (isset($pager)): ?>
                    <div class="d-flex justify-content-center mt-4">
                        <?= $pager->links() ?>
                    </div>
                <?php endif; ?>
            <?php endif; ?>
        </div>
    </div>
</div>

<?= $this->endSection() ?>
