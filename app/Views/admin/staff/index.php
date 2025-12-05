<?= $this->extend('layout/main') ?>

<?= $this->section('content') ?>

<div class="container-fluid py-4">
    <div class="row mb-4">
        <div class="col-12">
            <div class="d-flex justify-content-between align-items-center">
                <div>
                    <h1 class="h3 fw-bold mb-0">Staff Management</h1>
                    <p class="text-muted mb-0">Manage your team members</p>
                </div>
                <div class="d-flex gap-2">
                    <a href="<?= base_url('admin/staff/create') ?>" class="btn btn-primary">
                        <i class="fas fa-plus me-2"></i>Add Staff
                    </a>
                    <a href="<?= base_url('admin/dashboard') ?>" class="btn btn-outline-secondary">
                        <i class="fas fa-arrow-left me-2"></i>Back
                    </a>
                </div>
            </div>
        </div>
    </div>

    <div class="card border-0 shadow-sm">
        <div class="card-header bg-transparent border-0">
            <h5 class="fw-bold mb-0">Staff Members</h5>
        </div>
        <div class="card-body">
            <?php if (!empty($staff)): ?>
                <div class="table-responsive">
                    <table class="table table-hover">
                        <thead class="table-light">
                            <tr>
                                <th>Name</th>
                                <th>Email</th>
                                <th>Role</th>
                                <th>Department</th>
                                <th>Status</th>
                                <th>Actions</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php foreach ($staff as $member): ?>
                                <tr>
                                    <td><?= esc($member->name) ?></td>
                                    <td><?= esc($member->email) ?></td>
                                    <td><span class="badge bg-primary"><?= esc($member->role_name) ?></span></td>
                                    <td><?= esc($member->department_name ?? 'N/A') ?></td>
                                    <td>
                                        <span class="badge <?= $member->status === 'active' ? 'bg-success' : 'bg-danger' ?>">
                                            <?= ucfirst($member->status) ?>
                                        </span>
                                    </td>
                                    <td>
                                        <div class="btn-group">
                                            <a href="<?= base_url('admin/staff/view/' . $member->admin_id) ?>" class="btn btn-sm btn-outline-primary">View</a>
                                            <a href="<?= base_url('admin/staff/edit/' . $member->admin_id) ?>" class="btn btn-sm btn-outline-info">Edit</a>
                                            <button onclick="deleteStaff(<?= $member->admin_id ?>)" class="btn btn-sm btn-outline-danger">Delete</button>
                                        </div>
                                    </td>
                                </tr>
                            <?php endforeach; ?>
                        </tbody>
                    </table>
                </div>
            <?php else: ?>
                <div class="text-center py-5">
                    <i class="fas fa-users fa-3x text-muted mb-3"></i>
                    <h5 class="text-muted">No staff members found</h5>
                    <p class="text-muted">Start by adding your first staff member.</p>
                </div>
            <?php endif; ?>
        </div>
    </div>
</div>

<script>
function deleteStaff(staffId) {
    if (confirm('Are you sure you want to delete this staff member?')) {
        fetch('<?= base_url('admin/staff/delete/') ?>' + staffId, {
            method: 'POST',
            headers: {
                'Content-Type': 'application/json',
                'X-Requested-With': 'XMLHttpRequest'
            }
        })
        .then(response => response.json())
        .then(data => {
            if (data.success) {
                location.reload();
            } else {
                alert('Error: ' + data.error);
            }
        });
    }
}
</script>

<?= $this->endSection() ?>
