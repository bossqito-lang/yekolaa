<?= $this->extend('layout/default') ?>

<?= $this->section('title') ?><?= $title ?? 'Terms of Service Management' ?><?= $this->endSection() ?>

<?= $this->section('content') ?>
<div class="container-fluid">
    <!-- Page Header -->
    <div class="d-sm-flex align-items-center justify-content-between mb-4">
        <h1 class="h3 mb-0 text-gray-800">
            <i class="fas fa-file-contract text-secondary"></i> Terms of Service Management
        </h1>
        <div>
            <a href="<?= base_url('admin/legal-compliance/terms-management/create') ?>" class="btn btn-primary btn-sm">
                <i class="fas fa-plus"></i> Create New Terms
            </a>
            <a href="<?= base_url('admin/legal-compliance') ?>" class="btn btn-secondary btn-sm">
                <i class="fas fa-arrow-left"></i> Back to Dashboard
            </a>
        </div>
    </div>

    <!-- Terms of Service List -->
    <div class="row">
        <div class="col-12">
            <div class="card shadow">
                <div class="card-header py-3">
                    <h6 class="m-0 font-weight-bold text-primary">Terms of Service Versions</h6>
                </div>
                <div class="card-body">
                    <?php if (empty($terms)): ?>
                        <div class="text-center py-4">
                            <i class="fas fa-file-contract fa-3x text-muted mb-3"></i>
                            <h5>No Terms of Service Found</h5>
                            <p class="text-muted">No terms of service have been created yet.</p>
                            <a href="<?= base_url('admin/legal-compliance/terms-management/create') ?>" class="btn btn-primary">
                                <i class="fas fa-plus"></i> Create First Terms
                            </a>
                        </div>
                    <?php else: ?>
                        <div class="table-responsive">
                            <table class="table table-bordered" width="100%" cellspacing="0">
                                <thead>
                                    <tr>
                                        <th>Title</th>
                                        <th>Version</th>
                                        <th>Status</th>
                                        <th>Created By</th>
                                        <th>Created Date</th>
                                        <th>Actions</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <?php foreach ($terms as $term): ?>
                                        <tr>
                                            <td>
                                                <strong><?= esc($term->title) ?></strong>
                                            </td>
                                            <td>
                                                <span class="badge badge-info"><?= esc($term->version) ?></span>
                                            </td>
                                            <td>
                                                <?php if ($term->is_active): ?>
                                                    <span class="badge badge-success">Active</span>
                                                <?php else: ?>
                                                    <span class="badge badge-secondary">Inactive</span>
                                                <?php endif; ?>
                                            </td>
                                            <td><?= esc($term->created_by ?? 'System') ?></td>
                                            <td><?= date('M j, Y', strtotime($term->created_at)) ?></td>
                                            <td>
                                                <div class="btn-group" role="group">
                                                    <button type="button" class="btn btn-sm btn-info" data-toggle="modal" data-target="#viewModal<?= $term->id ?>">
                                                        <i class="fas fa-eye"></i> View
                                                    </button>
                                                    <?php if (!$term->is_active): ?>
                                                        <a href="<?= base_url('admin/legal-compliance/terms-management/activate/' . $term->id) ?>" class="btn btn-sm btn-success" onclick="return confirm('Are you sure you want to activate this version?')">
                                                            <i class="fas fa-check"></i> Activate
                                                        </a>
                                                    <?php endif; ?>
                                                </div>
                                            </td>
                                        </tr>
                                    <?php endforeach; ?>
                                </tbody>
                            </table>
                        </div>
                    <?php endif; ?>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- View Modals -->
<?php if (!empty($terms)): ?>
    <?php foreach ($terms as $term): ?>
        <div class="modal fade" id="viewModal<?= $term->id ?>" tabindex="-1" role="dialog" aria-labelledby="viewModalLabel<?= $term->id ?>" aria-hidden="true">
            <div class="modal-dialog modal-lg" role="document">
                <div class="modal-content">
                    <div class="modal-header">
                        <h5 class="modal-title" id="viewModalLabel<?= $term->id ?>"><?= esc($term->title) ?> - Version <?= esc($term->version) ?></h5>
                        <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                            <span aria-hidden="true">&times;</span>
                        </button>
                    </div>
                    <div class="modal-body">
                        <div class="mb-3">
                            <strong>Status:</strong>
                            <?php if ($term->is_active): ?>
                                <span class="badge badge-success">Active</span>
                            <?php else: ?>
                                <span class="badge badge-secondary">Inactive</span>
                            <?php endif; ?>
                        </div>
                        <div class="mb-3">
                            <strong>Created:</strong> <?= date('F j, Y \a\t g:i A', strtotime($term->created_at)) ?>
                        </div>
                        <div class="mb-3">
                            <strong>Content:</strong>
                            <div class="border p-3 mt-2" style="max-height: 400px; overflow-y: auto;">
                                <?= nl2br(esc($term->content)) ?>
                            </div>
                        </div>
                    </div>
                    <div class="modal-footer">
                        <button type="button" class="btn btn-secondary" data-dismiss="modal">Close</button>
                        <?php if (!$term->is_active): ?>
                            <a href="<?= base_url('admin/legal-compliance/terms-management/activate/' . $term->id) ?>" class="btn btn-success" onclick="return confirm('Are you sure you want to activate this version?')">
                                <i class="fas fa-check"></i> Activate This Version
                            </a>
                        <?php endif; ?>
                    </div>
                </div>
            </div>
        </div>
    <?php endforeach; ?>
<?php endif; ?>
<?= $this->endSection() ?>

<?= $this->section('scripts') ?>
<script>
$(document).ready(function() {
    // Add any JavaScript functionality here
});
</script>
<?= $this->endSection() ?>
