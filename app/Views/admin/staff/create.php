<?= $this->extend('layout/main') ?>

<?= $this->section('content') ?>

<div class="container-fluid py-4">
    <div class="row mb-4">
        <div class="col-12">
            <div class="d-flex justify-content-between align-items-center">
                <div>
                    <h1 class="h3 fw-bold mb-0">Add New Staff Member</h1>
                    <p class="text-muted mb-0">Create a new staff member</p>
                </div>
                <div class="d-flex gap-2">
                    <a href="<?= base_url('admin/staff') ?>" class="btn btn-outline-secondary">
                        <i class="fas fa-arrow-left me-2"></i>Back
                    </a>
                </div>
            </div>
        </div>
    </div>

    <div class="row">
        <div class="col-md-8">
            <div class="card border-0 shadow-sm">
                <div class="card-header bg-transparent border-0">
                    <h5 class="fw-bold mb-0">Staff Information</h5>
                    <?php if (isset($currentAdmin) && $currentAdmin->role_name === 'Legal & Compliance Administrator'): ?>
                        <div class="alert alert-info mt-2 mb-0">
                            <i class="fas fa-info-circle me-2"></i>
                            <strong>Note:</strong> Legal staff members will be automatically assigned to the Legal & Compliance department.
                        </div>
                    <?php endif; ?>
                </div>
                <div class="card-body">
                    <form action="<?= base_url('admin/staff/store') ?>" method="POST">
                        <div class="row">
                            <div class="col-md-6 mb-3">
                                <label class="form-label">Full Name <span class="text-danger">*</span></label>
                                <input type="text" name="name" class="form-control" value="<?= old('name') ?>" required>
                            </div>
                            <div class="col-md-6 mb-3">
                                <label class="form-label">Email Address <span class="text-danger">*</span></label>
                                <input type="email" name="email" class="form-control" value="<?= old('email') ?>" required>
                            </div>
                            <div class="col-md-6 mb-3">
                                <label class="form-label">Password <span class="text-danger">*</span></label>
                                <input type="password" name="password" class="form-control" required>
                            </div>
                            <div class="col-md-6 mb-3">
                                <label class="form-label">Role <span class="text-danger">*</span></label>
                                <select name="role_id" class="form-select" required>
                                    <option value="">Select Role</option>
                                    <?php foreach ($availableRoles as $role): ?>
                                        <option value="<?= $role->id ?>"><?= esc($role->name) ?></option>
                                    <?php endforeach; ?>
                                </select>
                            </div>
                            <div class="col-md-6 mb-3">
                                <label class="form-label">Department <span class="text-danger">*</span></label>
                                <?php if (isset($currentAdmin) && $currentAdmin->role_name === 'Legal & Compliance Administrator'): ?>
                                    <select name="department" class="form-select" required disabled>
                                        <option value="">Legal & Compliance (Auto-assigned)</option>
                                    </select>
                                    <?php 
                                    $legalDeptId = '';
                                    foreach ($departments as $dept) {
                                        if ($dept->name === 'Legal & Compliance') {
                                            $legalDeptId = $dept->id;
                                            break;
                                        }
                                    }
                                    ?>
                                    <input type="hidden" name="department" value="<?= $legalDeptId ?>">
                                <?php else: ?>
                                    <select name="department" class="form-select" required>
                                        <option value="">Select Department</option>
                                        <?php foreach ($departments as $dept): ?>
                                            <option value="<?= $dept->id ?>"><?= esc($dept->name) ?></option>
                                        <?php endforeach; ?>
                                    </select>
                                <?php endif; ?>
                            </div>
                        </div>
                        
                        <div class="d-flex gap-2">
                            <button type="submit" class="btn btn-primary">
                                <i class="fas fa-save me-2"></i>Create Staff Member
                            </button>
                            <a href="<?= base_url('admin/staff') ?>" class="btn btn-outline-secondary">Cancel</a>
                        </div>
                    </form>
                </div>
            </div>
        </div>
        
        <div class="col-md-4">
            <div class="card border-0 shadow-sm">
                <div class="card-header bg-transparent border-0">
                    <h6 class="fw-bold mb-0">Available Roles</h6>
                </div>
                <div class="card-body">
                    <?php foreach ($availableRoles as $role): ?>
                        <div class="mb-3">
                            <h6 class="fw-bold text-primary"><?= esc($role->name) ?></h6>
                            <p class="text-muted small"><?= esc($role->description) ?></p>
                        </div>
                    <?php endforeach; ?>
                </div>
            </div>
        </div>
    </div>
</div>

<?= $this->endSection() ?>
