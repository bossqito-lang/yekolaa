<?= $this->extend('layout/main') ?>

<?= $this->section('content') ?>

<div class="container-fluid">
    <div class="row">
        <div class="col-12">
            <div class="page-title-box">
                <div class="page-title-right">
                    <ol class="breadcrumb m-0">
                        <li class="breadcrumb-item"><a href="/admin/dashboard">Dashboard</a></li>
                        <li class="breadcrumb-item"><a href="/admin/staff">Staff Management</a></li>
                        <li class="breadcrumb-item active">View Staff</li>
                    </ol>
                </div>
                <h4 class="page-title">Staff Member Details</h4>
            </div>
        </div>
    </div>

    <div class="row">
        <div class="col-lg-8">
            <div class="card">
                <div class="card-header">
                    <h4 class="header-title"><?= esc($staff->name) ?></h4>
                    <p class="text-muted mb-0">Staff ID: #<?= $staff->admin_id ?></p>
                </div>
                <div class="card-body">
                    <div class="row">
                        <div class="col-md-6">
                            <h5>Personal Information</h5>
                            <table class="table table-borderless">
                                <tr>
                                    <td><strong>Name:</strong></td>
                                    <td><?= esc($staff->name) ?></td>
                                </tr>
                                <tr>
                                    <td><strong>Email:</strong></td>
                                    <td><?= esc($staff->email) ?></td>
                                </tr>
                                <tr>
                                    <td><strong>Status:</strong></td>
                                    <td>
                                        <span class="badge bg-<?= $staff->status === 'active' ? 'success' : 'danger' ?>">
                                            <?= ucfirst($staff->status) ?>
                                        </span>
                                    </td>
                                </tr>
                                <tr>
                                    <td><strong>Created:</strong></td>
                                    <td><?= date('M d, Y', strtotime($staff->created_at)) ?></td>
                                </tr>
                            </table>
                        </div>
                        <div class="col-md-6">
                            <h5>Role Information</h5>
                            <table class="table table-borderless">
                                <tr>
                                    <td><strong>Role:</strong></td>
                                    <td><?= esc($staff->role_name) ?></td>
                                </tr>
                                <tr>
                                    <td><strong>Department:</strong></td>
                                    <td><?= esc($staff->department_name ?? 'Not Assigned') ?></td>
                                </tr>
                                <tr>
                                    <td><strong>Reports To:</strong></td>
                                    <td>
                                        <?php if ($staff->parent_admin_id): ?>
                                            <?php 
                                            $db = \Config\Database::connect();
                                            $parent = $db->table('admin_hierarchy ah')
                                                ->select('u.name')
                                                ->join('users u', 'u.id = ah.admin_id')
                                                ->where('ah.admin_id', $staff->parent_admin_id)
                                                ->get()
                                                ->getRow();
                                            ?>
                                            <?= esc($parent->name ?? 'Unknown') ?>
                                        <?php else: ?>
                                            <span class="text-muted">No Supervisor</span>
                                        <?php endif; ?>
                                    </td>
                                </tr>
                                <tr>
                                    <td><strong>Permissions:</strong></td>
                                    <td>
                                        <?php if ($staff->permissions): ?>
                                            <?php 
                                            $permissions = json_decode($staff->permissions, true);
                                            if (is_array($permissions)): ?>
                                                <div class="permission-tags">
                                                    <?php foreach ($permissions as $permission): ?>
                                                        <span class="badge bg-info me-1"><?= esc($permission) ?></span>
                                                    <?php endforeach; ?>
                                                </div>
                                            <?php else: ?>
                                                <span class="text-muted"><?= esc($staff->permissions) ?></span>
                                            <?php endif; ?>
                                        <?php else: ?>
                                            <span class="text-muted">No specific permissions</span>
                                        <?php endif; ?>
                                    </td>
                                </tr>
                            </table>
                        </div>
                    </div>
                </div>
                <div class="card-footer">
                    <div class="d-flex justify-content-between">
                        <a href="/admin/staff" class="btn btn-secondary">
                            <i class="mdi mdi-arrow-left"></i> Back to Staff List
                        </a>
                        <div>
                                                         <a href="/admin/staff/edit/<?= $staff->admin_id ?>" class="btn btn-primary">
                                <i class="mdi mdi-pencil"></i> Edit Staff
                            </a>
                            <?php if ($staff->status === 'active'): ?>
                                <button type="button" class="btn btn-warning" onclick="deactivateStaff(<?= $staff->admin_id ?>)">
                                    <i class="mdi mdi-account-off"></i> Deactivate
                                </button>
                            <?php else: ?>
                                <button type="button" class="btn btn-success" onclick="activateStaff(<?= $staff->admin_id ?>)">
                                    <i class="mdi mdi-account-check"></i> Activate
                                </button>
                            <?php endif; ?>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <div class="col-lg-4">
            <!-- Subordinates -->
            <div class="card">
                <div class="card-header">
                    <h5 class="header-title">Subordinates (<?= count($subordinates) ?>)</h5>
                </div>
                <div class="card-body">
                    <?php if (empty($subordinates)): ?>
                        <p class="text-muted">No subordinates assigned</p>
                    <?php else: ?>
                        <div class="list-group list-group-flush">
                            <?php foreach ($subordinates as $subordinate): ?>
                                <div class="list-group-item d-flex justify-content-between align-items-center">
                                    <div>
                                        <h6 class="mb-1"><?= esc($subordinate->name) ?></h6>
                                        <small class="text-muted"><?= esc($subordinate->role_name) ?></small>
                                    </div>
                                    <span class="badge bg-<?= $subordinate->status === 'active' ? 'success' : 'danger' ?>">
                                        <?= ucfirst($subordinate->status) ?>
                                    </span>
                                </div>
                            <?php endforeach; ?>
                        </div>
                    <?php endif; ?>
                </div>
            </div>

            <!-- Recent Activity -->
            <div class="card mt-3">
                <div class="card-header">
                    <h5 class="header-title">Recent Activity</h5>
                </div>
                <div class="card-body">
                    <?php if (empty($recentActivity)): ?>
                        <p class="text-muted">No recent activity</p>
                    <?php else: ?>
                        <div class="timeline-alt pb-0">
                            <?php foreach ($recentActivity as $activity): ?>
                                <div class="timeline-item">
                                    <i class="mdi mdi-circle bg-info-lighten text-info timeline-icon"></i>
                                    <div class="timeline-item-info">
                                        <a href="#" class="text-info fw-bold mb-1 d-block"><?= esc($activity->action) ?></a>
                                        <small class="text-muted"><?= date('M d, Y H:i', strtotime($activity->created_at)) ?></small>
                                        <p class="text-muted mt-1 mb-0"><?= esc($activity->description) ?></p>
                                    </div>
                                </div>
                            <?php endforeach; ?>
                        </div>
                    <?php endif; ?>
                </div>
            </div>
        </div>
    </div>
</div>

<script>
function deactivateStaff(staffId) {
    if (confirm('Are you sure you want to deactivate this staff member?')) {
        window.location.href = `/admin/staff/update/${staffId}`;
        // You would need to implement the deactivation logic in the controller
    }
}

function activateStaff(staffId) {
    if (confirm('Are you sure you want to activate this staff member?')) {
        window.location.href = `/admin/staff/update/${staffId}`;
        // You would need to implement the activation logic in the controller
    }
}
</script>

<?= $this->endSection() ?>
