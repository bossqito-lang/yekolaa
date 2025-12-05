<?= $this->extend('layout/default') ?>

<?= $this->section('title') ?><?= $title ?? 'Contract Management' ?><?= $this->endSection() ?>

<?= $this->section('content') ?>
<div class="container-fluid">
    <!-- Page Header -->
    <div class="d-sm-flex align-items-center justify-content-between mb-4">
        <h1 class="h3 mb-0 text-gray-800">
            <i class="fas fa-handshake text-success"></i> Contract Management
        </h1>
        <div>
            <a href="<?= base_url('admin/legal-compliance/contract-management/create') ?>" class="btn btn-primary btn-sm">
                <i class="fas fa-plus"></i> Create Contract
            </a>
            <a href="<?= base_url('admin/legal-compliance') ?>" class="btn btn-secondary btn-sm">
                <i class="fas fa-arrow-left"></i> Back to Dashboard
            </a>
        </div>
    </div>

    <!-- Contract Management -->
    <div class="row">
        <div class="col-12">
            <div class="card shadow">
                <div class="card-header py-3">
                    <h6 class="m-0 font-weight-bold text-primary">Contract Management</h6>
                </div>
                <div class="card-body">
                    <?php if (empty($contracts)): ?>
                        <div class="text-center py-4">
                            <i class="fas fa-handshake fa-3x text-success mb-3"></i>
                            <h5>No Contracts Found</h5>
                            <p class="text-muted">No contracts have been created yet.</p>
                            <a href="<?= base_url('admin/legal-compliance/contract-management/create') ?>" class="btn btn-primary">
                                <i class="fas fa-plus"></i> Create First Contract
                            </a>
                        </div>
                    <?php else: ?>
                        <div class="table-responsive">
                            <table class="table table-bordered" width="100%" cellspacing="0">
                                <thead>
                                    <tr>
                                        <th>Title</th>
                                        <th>Type</th>
                                        <th>Status</th>
                                        <th>Parties</th>
                                        <th>Start Date</th>
                                        <th>End Date</th>
                                        <th>Actions</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <?php foreach ($contracts as $contract): ?>
                                        <tr>
                                            <td><strong><?= esc($contract->title) ?></strong></td>
                                            <td>
                                                <span class="badge badge-info"><?= ucfirst(str_replace('_', ' ', $contract->type)) ?></span>
                                            </td>
                                            <td>
                                                <?php
                                                $statusColors = [
                                                    'draft' => 'secondary',
                                                    'active' => 'success',
                                                    'expired' => 'warning',
                                                    'terminated' => 'danger'
                                                ];
                                                $statusColor = $statusColors[$contract->status] ?? 'secondary';
                                                ?>
                                                <span class="badge badge-<?= $statusColor ?>"><?= ucfirst($contract->status) ?></span>
                                            </td>
                                            <td><?= esc($contract->parties ?? 'N/A') ?></td>
                                            <td><?= $contract->start_date ? date('M j, Y', strtotime($contract->start_date)) : 'N/A' ?></td>
                                            <td><?= $contract->end_date ? date('M j, Y', strtotime($contract->end_date)) : 'N/A' ?></td>
                                            <td>
                                                <button class="btn btn-sm btn-info" disabled>
                                                    <i class="fas fa-eye"></i> View
                                                </button>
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
