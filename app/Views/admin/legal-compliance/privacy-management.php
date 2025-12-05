<?= $this->extend('layout/default') ?>

<?= $this->section('title') ?><?= $title ?? 'Privacy Policy Management' ?><?= $this->endSection() ?>

<?= $this->section('content') ?>
<div class="container-fluid">
    <!-- Page Header -->
    <div class="d-sm-flex align-items-center justify-content-between mb-4">
        <h1 class="h3 mb-0 text-gray-800">
            <i class="fas fa-shield-alt text-info"></i> Privacy Policy Management
        </h1>
        <div>
            <a href="<?= base_url('admin/legal-compliance') ?>" class="btn btn-secondary btn-sm">
                <i class="fas fa-arrow-left"></i> Back to Dashboard
            </a>
        </div>
    </div>

    <!-- Privacy Policy Management -->
    <div class="row">
        <div class="col-12">
            <div class="card shadow">
                <div class="card-header py-3 d-flex flex-row align-items-center justify-content-between">
                    <h6 class="m-0 font-weight-bold text-primary">Privacy Policy Management</h6>
                    <a href="<?= base_url('admin/legal-compliance/privacy-management/create') ?>" class="btn btn-primary btn-sm">
                        <i class="fas fa-plus"></i> Create Privacy Policy
                    </a>
                </div>
                <div class="card-body">
                    <?php if (empty($privacy)): ?>
                        <div class="text-center py-4">
                            <i class="fas fa-shield-alt fa-3x text-info mb-3"></i>
                            <h5>No Privacy Policies Found</h5>
                            <p class="text-muted">No privacy policies have been created yet.</p>
                            <a href="<?= base_url('admin/legal-compliance/privacy-management/create') ?>" class="btn btn-primary">
                                <i class="fas fa-plus"></i> Create First Privacy Policy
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
                                    <?php foreach ($privacy as $policy): ?>
                                        <tr>
                                            <td>
                                                <strong><?= esc($policy->title) ?></strong>
                                            </td>
                                            <td>
                                                <span class="badge badge-info"><?= esc($policy->version) ?></span>
                                            </td>
                                            <td>
                                                <?php if ($policy->is_active): ?>
                                                    <span class="badge badge-success">Active</span>
                                                <?php else: ?>
                                                    <span class="badge badge-secondary">Inactive</span>
                                                <?php endif; ?>
                                            </td>
                                            <td><?= esc($policy->created_by ?? 'System') ?></td>
                                            <td><?= date('M j, Y', strtotime($policy->created_at)) ?></td>
                                            <td>
                                                <div class="btn-group" role="group">
                                                    <button type="button" class="btn btn-sm btn-info" data-toggle="modal" data-target="#viewModal<?= $policy->id ?>">
                                                        <i class="fas fa-eye"></i> View
                                                    </button>
                                                    <?php if (!$policy->is_active): ?>
                                                        <a href="<?= base_url('admin/legal-compliance/privacy-management/activate/' . $policy->id) ?>" class="btn btn-sm btn-success" onclick="return confirm('Are you sure you want to activate this version?')">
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
<?= $this->endSection() ?>
