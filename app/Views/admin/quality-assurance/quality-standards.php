<?= $this->extend('layout/main') ?>

<?= $this->section('content') ?>

<div class="container-fluid py-4">
    <!-- Page Header -->
    <div class="d-flex justify-content-between align-items-center mb-4">
        <div>
            <h1 class="h3 fw-bold mb-1">Quality Standards</h1>
            <p class="text-muted mb-0">Define and manage platform quality criteria</p>
        </div>
        <div class="d-flex gap-2">
            <a href="<?= base_url('admin/quality-assurance') ?>" class="btn btn-outline-secondary">
                <i class="fas fa-arrow-left me-2"></i>Back to QA Dashboard
            </a>
        </div>
    </div>

    <!-- Standards Overview -->
    <div class="row mb-4">
        <div class="col-md-3">
            <div class="card border-0 shadow-sm">
                <div class="card-body text-center">
                    <div class="bg-primary bg-opacity-10 rounded-circle d-inline-flex align-items-center justify-content-center mb-3" style="width: 60px; height: 60px;">
                        <i class="fas fa-cog text-primary fa-2x"></i>
                    </div>
                    <h4 class="text-primary mb-1"><?= count($standards) ?></h4>
                    <p class="text-muted mb-0">Active Standards</p>
                </div>
            </div>
        </div>
        <div class="col-md-3">
            <div class="card border-0 shadow-sm">
                <div class="card-body text-center">
                    <div class="bg-success bg-opacity-10 rounded-circle d-inline-flex align-items-center justify-content-center mb-3" style="width: 60px; height: 60px;">
                        <i class="fas fa-check-circle text-success fa-2x"></i>
                    </div>
                    <h4 class="text-success mb-1">
                        <?= count(array_filter($standards, function($s) { return $s->category === 'content'; })) ?>
                    </h4>
                    <p class="text-muted mb-0">Content Standards</p>
                </div>
            </div>
        </div>
        <div class="col-md-3">
            <div class="card border-0 shadow-sm">
                <div class="card-body text-center">
                    <div class="bg-info bg-opacity-10 rounded-circle d-inline-flex align-items-center justify-content-center mb-3" style="width: 60px; height: 60px;">
                        <i class="fas fa-video text-info fa-2x"></i>
                    </div>
                    <h4 class="text-info mb-1">
                        <?= count(array_filter($standards, function($s) { return $s->category === 'video'; })) ?>
                    </h4>
                    <p class="text-muted mb-0">Video Standards</p>
                </div>
            </div>
        </div>
        <div class="col-md-3">
            <div class="card border-0 shadow-sm">
                <div class="card-body text-center">
                    <div class="bg-warning bg-opacity-10 rounded-circle d-inline-flex align-items-center justify-content-center mb-3" style="width: 60px; height: 60px;">
                        <i class="fas fa-universal-access text-warning fa-2x"></i>
                    </div>
                    <h4 class="text-warning mb-1">
                        <?= count(array_filter($standards, function($s) { return $s->category === 'accessibility'; })) ?>
                    </h4>
                    <p class="text-muted mb-0">Accessibility Standards</p>
                </div>
            </div>
        </div>
    </div>

    <!-- Quality Standards -->
    <div class="row">
        <?php foreach ($standards as $standard): ?>
            <div class="col-lg-6 mb-4">
                <div class="card border-0 shadow-sm h-100">
                    <div class="card-header bg-transparent border-0">
                        <div class="d-flex justify-content-between align-items-center">
                            <h5 class="mb-0"><?= esc($standard->standard_name) ?></h5>
                            <span class="badge bg-<?= $standard->category === 'content' ? 'primary' : ($standard->category === 'video' ? 'info' : ($standard->category === 'accessibility' ? 'warning' : 'secondary')) ?>">
                                <?= ucfirst($standard->category) ?>
                            </span>
                        </div>
                    </div>
                    <div class="card-body">
                        <?php if ($standard->description): ?>
                            <p class="text-muted mb-3"><?= esc($standard->description) ?></p>
                        <?php endif; ?>

                        <?php if ($standard->criteria): ?>
                            <div class="mb-3">
                                <strong>Criteria:</strong>
                                <p class="mb-0"><?= esc($standard->criteria) ?></p>
                            </div>
                        <?php endif; ?>

                        <div class="row">
                            <div class="col-md-6">
                                <strong>Minimum Score:</strong>
                                <p class="mb-0">
                                    <?php if ($standard->minimum_score): ?>
                                        <span class="badge bg-success"><?= number_format($standard->minimum_score, 1) ?>/10</span>
                                    <?php else: ?>
                                        <span class="text-muted">Not specified</span>
                                    <?php endif; ?>
                                </p>
                            </div>
                            <div class="col-md-6">
                                <strong>Weight:</strong>
                                <p class="mb-0">
                                    <span class="badge bg-info"><?= number_format($standard->weight, 1) ?>x</span>
                                </p>
                            </div>
                        </div>
                    </div>
                    <div class="card-footer bg-transparent border-0">
                        <div class="d-flex justify-content-between align-items-center">
                            <small class="text-muted">
                                Created: <?= date('M j, Y', strtotime($standard->created_at)) ?>
                            </small>
                            <div class="btn-group btn-group-sm">
                                <button type="button" class="btn btn-outline-primary" 
                                        data-bs-toggle="modal" 
                                        data-bs-target="#standardModal<?= $standard->id ?>">
                                    <i class="fas fa-eye"></i> Details
                                </button>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Standard Details Modal -->
            <div class="modal fade" id="standardModal<?= $standard->id ?>" tabindex="-1">
                <div class="modal-dialog modal-lg">
                    <div class="modal-content">
                        <div class="modal-header">
                            <h5 class="modal-title">Quality Standard Details</h5>
                            <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                        </div>
                        <div class="modal-body">
                            <div class="row mb-3">
                                <div class="col-md-6">
                                    <strong>Standard Name:</strong> <?= esc($standard->standard_name) ?>
                                </div>
                                <div class="col-md-6">
                                    <strong>Category:</strong> 
                                    <span class="badge bg-<?= $standard->category === 'content' ? 'primary' : ($standard->category === 'video' ? 'info' : ($standard->category === 'accessibility' ? 'warning' : 'secondary')) ?>">
                                        <?= ucfirst($standard->category) ?>
                                    </span>
                                </div>
                            </div>

                            <?php if ($standard->description): ?>
                                <div class="mb-3">
                                    <strong>Description:</strong>
                                    <p class="mb-0"><?= esc($standard->description) ?></p>
                                </div>
                            <?php endif; ?>

                            <?php if ($standard->criteria): ?>
                                <div class="mb-3">
                                    <strong>Criteria:</strong>
                                    <p class="mb-0"><?= esc($standard->criteria) ?></p>
                                </div>
                            <?php endif; ?>

                            <div class="row mb-3">
                                <div class="col-md-6">
                                    <strong>Minimum Score:</strong>
                                    <p class="mb-0">
                                        <?php if ($standard->minimum_score): ?>
                                            <span class="badge bg-success"><?= number_format($standard->minimum_score, 1) ?>/10</span>
                                        <?php else: ?>
                                            <span class="text-muted">Not specified</span>
                                        <?php endif; ?>
                                    </p>
                                </div>
                                <div class="col-md-6">
                                    <strong>Weight:</strong>
                                    <p class="mb-0">
                                        <span class="badge bg-info"><?= number_format($standard->weight, 1) ?>x</span>
                                    </p>
                                </div>
                            </div>

                            <div class="row mb-3">
                                <div class="col-md-6">
                                    <strong>Status:</strong>
                                    <p class="mb-0">
                                        <span class="badge bg-<?= $standard->is_active ? 'success' : 'danger' ?>">
                                            <?= $standard->is_active ? 'Active' : 'Inactive' ?>
                                        </span>
                                    </p>
                                </div>
                                <div class="col-md-6">
                                    <strong>Created:</strong>
                                    <p class="mb-0"><?= date('M j, Y H:i', strtotime($standard->created_at)) ?></p>
                                </div>
                            </div>

                            <?php if ($standard->updated_at !== $standard->created_at): ?>
                                <div class="mb-3">
                                    <strong>Last Updated:</strong>
                                    <p class="mb-0"><?= date('M j, Y H:i', strtotime($standard->updated_at)) ?></p>
                                </div>
                            <?php endif; ?>
                        </div>
                        <div class="modal-footer">
                            <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Close</button>
                        </div>
                    </div>
                </div>
            </div>
        <?php endforeach; ?>
    </div>

    <!-- No Standards Message -->
    <?php if (empty($standards)): ?>
        <div class="text-center py-5">
            <i class="fas fa-cog text-muted fa-3x mb-3"></i>
            <h5 class="text-muted">No quality standards found</h5>
            <p class="text-muted">No quality standards have been defined yet.</p>
        </div>
    <?php endif; ?>
</div>

<?= $this->endSection() ?>
