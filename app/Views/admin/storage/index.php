<?= $this->extend('layout/main') ?>

<?= $this->section('content') ?>

<div class="container-fluid">
    <div class="row">
        <div class="col-12">
            <div class="page-title-box">
                <div class="page-title-right">
                    <ol class="breadcrumb m-0">
                        <li class="breadcrumb-item"><a href="<?= base_url('admin/dashboard') ?>">Dashboard</a></li>
                        <li class="breadcrumb-item active">Storage Management</li>
                    </ol>
                </div>
                <h4 class="page-title">Storage Management</h4>
                <p class="text-muted">Manage file storage configurations and monitor usage</p>
            </div>
        </div>
    </div>

    <!-- Storage Statistics -->
    <div class="row">
        <div class="col-xl-3 col-md-6">
            <div class="card">
                <div class="card-body">
                    <div class="d-flex justify-content-between">
                        <div>
                            <h5 class="text-muted fw-normal mt-0" title="Total Storage">Total Storage Used</h5>
                            <h3 class="mt-3 mb-3"><?= number_format($storageStats['total_usage'] / (1024 * 1024), 2) ?> MB</h3>
                            <p class="mb-0 text-muted">
                                <span class="text-success me-2">
                                    <i class="mdi mdi-arrow-up-bold"></i> 8.2%
                                </span>
                                <span class="text-nowrap">Since last month</span>
                            </p>
                        </div>
                        <div class="avatar-sm">
                            <span class="avatar-title bg-soft-primary rounded">
                                <i class="mdi mdi-harddisk font-20 text-primary"></i>
                            </span>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <div class="col-xl-3 col-md-6">
            <div class="card">
                <div class="card-body">
                    <div class="d-flex justify-content-between">
                        <div>
                            <h5 class="text-muted fw-normal mt-0" title="Total Files">Total Files</h5>
                            <h3 class="mt-3 mb-3"><?= number_format($fileStats['total_files'] ?? 0) ?></h3>
                            <p class="mb-0 text-muted">
                                <span class="text-success me-2">
                                    <i class="mdi mdi-arrow-up-bold"></i> 12.5%
                                </span>
                                <span class="text-nowrap">Files stored</span>
                            </p>
                        </div>
                        <div class="avatar-sm">
                            <span class="avatar-title bg-soft-success rounded">
                                <i class="mdi mdi-file-multiple font-20 text-success"></i>
                            </span>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <div class="col-xl-3 col-md-6">
            <div class="card">
                <div class="card-body">
                    <div class="d-flex justify-content-between">
                        <div>
                            <h5 class="text-muted fw-normal mt-0" title="Active Storage">Active Storage</h5>
                            <h3 class="mt-3 mb-3"><?= number_format($fileStats['active_storage'] ?? 0) ?></h3>
                            <p class="mb-0 text-muted">
                                <span class="text-success me-2">
                                    <i class="mdi mdi-check-circle font-20 text-success"></i>
                                </span>
                                <span class="text-nowrap">Storage systems</span>
                            </p>
                        </div>
                        <div class="avatar-sm">
                            <span class="avatar-title bg-soft-info rounded">
                                <i class="mdi mdi-cloud-check font-20 text-info"></i>
                            </span>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <div class="col-xl-3 col-md-6">
            <div class="card">
                <div class="card-body">
                    <div class="d-flex justify-content-between">
                        <div>
                            <h5 class="text-muted fw-normal mt-0" title="Failed Uploads">Failed Uploads</h5>
                            <h3 class="mt-3 mb-3"><?= number_format($fileStats['failed_uploads'] ?? 0) ?></h3>
                            <p class="mb-0 text-muted">
                                <span class="text-danger me-2">
                                    <i class="mdi mdi-arrow-down-bold"></i> 2.1%
                                </span>
                                <span class="text-nowrap">Upload errors</span>
                            </p>
                        </div>
                        <div class="avatar-sm">
                            <span class="avatar-title bg-soft-warning rounded">
                                <i class="mdi mdi-alert-circle font-20 text-warning"></i>
                            </span>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Storage Configuration -->
    <div class="row">
        <div class="col-12">
            <div class="card">
                <div class="card-header">
                    <h4 class="header-title">Storage Configuration</h4>
                    <p class="text-muted mb-0">Configure and manage storage providers</p>
                </div>
                <div class="card-body">
                    <div class="row">
                        <!-- pCloud Storage -->
                        <div class="col-md-6">
                            <div class="card border">
                                <div class="card-body">
                                    <div class="d-flex justify-content-between align-items-center mb-3">
                                        <h5 class="card-title mb-0">
                                            <i class="mdi mdi-cloud text-primary me-2"></i>
                                            pCloud Storage
                                        </h5>
                                        <div class="form-check form-switch">
                                            <input class="form-check-input" type="checkbox" id="pcloud-toggle" 
                                                   <?= ($storageStats['pcloud']['active'] ?? false) ? 'checked' : '' ?>>
                                            <label class="form-check-label" for="pcloud-toggle"></label>
                                        </div>
                                    </div>
                                    
                                    <div class="mb-3">
                                        <span class="badge bg-<?= ($storageStats['pcloud']['primary'] ?? false) ? 'success' : 'secondary' ?>">
                                            <?= ($storageStats['pcloud']['primary'] ?? false) ? 'Primary' : 'Backup' ?>
                                        </span>
                                    </div>
                                    
                                    <div class="row text-center">
                                        <div class="col-6">
                                            <h6 class="text-muted">Status</h6>
                                            <p class="mb-0">
                                                <span class="text-<?= ($storageStats['pcloud']['active'] ?? false) ? 'success' : 'danger' ?>">
                                                    <?= ($storageStats['pcloud']['active'] ?? false) ? 'Active' : 'Inactive' ?>
                                                </span>
                                            </p>
                                        </div>
                                        <div class="col-6">
                                            <h6 class="text-muted">Usage</h6>
                                            <p class="mb-0"><?= number_format($storageStats['pcloud']['usage'] / (1024 * 1024), 2) ?> MB</p>
                                        </div>
                                    </div>
                                    
                                    <div class="mt-3">
                                        <button class="btn btn-sm btn-outline-primary" onclick="setPrimaryStorage('pcloud')">
                                            Set as Primary
                                        </button>
                                        <button class="btn btn-sm btn-outline-info" onclick="viewPcloudConfig()">
                                            Configure
                                        </button>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <!-- Mega Storage -->
                        <div class="col-md-6">
                            <div class="card border">
                                <div class="card-body">
                                    <div class="d-flex justify-content-between align-items-center mb-3">
                                        <h5 class="card-title mb-0">
                                            <i class="mdi mdi-cloud text-info me-2"></i>
                                            Mega Storage
                                        </h5>
                                        <div class="form-check form-switch">
                                            <input class="form-check-input" type="checkbox" id="mega-toggle" 
                                                   <?= ($storageStats['mega']['active'] ?? false) ? 'checked' : '' ?>>
                                            <label class="form-check-label" for="mega-toggle"></label>
                                        </div>
                                    </div>
                                    
                                    <div class="mb-3">
                                        <span class="badge bg-<?= ($storageStats['mega']['primary'] ?? false) ? 'success' : 'secondary' ?>">
                                            <?= ($storageStats['mega']['primary'] ?? false) ? 'Primary' : 'Backup' ?>
                                        </span>
                                    </div>
                                    
                                    <div class="row text-center">
                                        <div class="col-6">
                                            <h6 class="text-muted">Status</h6>
                                            <p class="mb-0">
                                                <span class="text-<?= ($storageStats['mega']['active'] ?? false) ? 'success' : 'danger' ?>">
                                                    <?= ($storageStats['mega']['active'] ?? false) ? 'Active' : 'Inactive' ?>
                                                </span>
                                            </p>
                                        </div>
                                        <div class="col-6">
                                            <h6 class="text-muted">Usage</h6>
                                            <p class="mb-0"><?= number_format($storageStats['mega']['usage'] / (1024 * 1024), 2) ?> MB</p>
                                        </div>
                                    </div>
                                    
                                    <div class="mt-3">
                                        <button class="btn btn-sm btn-outline-primary" onclick="setPrimaryStorage('mega')">
                                            Set as Primary
                                        </button>
                                        <button class="btn btn-sm btn-outline-info" onclick="viewMegaConfig()">
                                            Configure
                                        </button>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- File Management -->
    <div class="row">
        <div class="col-12">
            <div class="card">
                <div class="card-header">
                    <div class="d-flex justify-content-between align-items-center">
                        <h4 class="header-title">File Management</h4>
                        <a href="<?= base_url('admin/storage/files') ?>" class="btn btn-primary btn-sm">
                            <i class="mdi mdi-file-multiple me-1"></i>
                            View All Files
                        </a>
                    </div>
                </div>
                <div class="card-body">
                    <div class="row">
                        <div class="col-md-3">
                            <div class="text-center">
                                <h5 class="text-muted">Course Videos</h5>
                                <h3 class="text-primary"><?= number_format($fileStats['course_videos'] ?? 0) ?></h3>
                                <p class="text-muted mb-0">Video files</p>
                            </div>
                        </div>
                        <div class="col-md-3">
                            <div class="text-center">
                                <h5 class="text-muted">Course Materials</h5>
                                <h3 class="text-success"><?= number_format($fileStats['course_materials'] ?? 0) ?></h3>
                                <p class="text-muted mb-0">PDFs & Documents</p>
                            </div>
                        </div>
                        <div class="col-md-3">
                            <div class="text-center">
                                <h5 class="text-muted">User Avatars</h5>
                                <h3 class="text-info"><?= number_format($fileStats['user_avatars'] ?? 0) ?></h3>
                                <p class="text-muted mb-0">Profile images</p>
                            </div>
                        </div>
                        <div class="col-md-3">
                            <div class="text-center">
                                <h5 class="text-muted">Course Thumbnails</h5>
                                <h3 class="text-warning"><?= number_format($fileStats['course_thumbnails'] ?? 0) ?></h3>
                                <p class="text-muted mb-0">Course images</p>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Quick Actions -->
    <div class="row">
        <div class="col-12">
            <div class="card">
                <div class="card-header">
                    <h4 class="header-title">Quick Actions</h4>
                </div>
                <div class="card-body">
                    <div class="row">
                        <div class="col-md-3 mb-3">
                            <button class="btn btn-outline-primary w-100" onclick="backupStorage()">
                                <i class="mdi mdi-backup-restore me-2"></i>
                                Backup Storage
                            </button>
                        </div>
                        <div class="col-md-3 mb-3">
                            <button class="btn btn-outline-success w-100" onclick="optimizeStorage()">
                                <i class="mdi mdi-tune me-2"></i>
                                Optimize Storage
                            </button>
                        </div>
                        <div class="col-md-3 mb-3">
                            <button class="btn btn-outline-info w-100" onclick="generateReport()">
                                <i class="mdi mdi-chart-bar me-2"></i>
                                Generate Report
                            </button>
                        </div>
                        <div class="col-md-3 mb-3">
                            <button class="btn btn-outline-warning w-100" onclick="cleanupFiles()">
                                <i class="mdi mdi-delete-sweep me-2"></i>
                                Cleanup Files
                            </button>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<script>
// Toggle storage providers
document.getElementById('pcloud-toggle').addEventListener('change', function() {
    toggleStorage('pcloud', this.checked ? 'enable' : 'disable');
});

document.getElementById('mega-toggle').addEventListener('change', function() {
    toggleStorage('mega', this.checked ? 'enable' : 'disable');
});

function toggleStorage(storageType, action) {
    fetch('<?= base_url('admin/storage/toggle') ?>', {
        method: 'POST',
        headers: {
            'Content-Type': 'application/x-www-form-urlencoded',
        },
        body: `storage_type=${storageType}&action=${action}`
    })
    .then(response => response.json())
    .then(data => {
        if (data.success) {
            // Show success message
            alert(data.message);
        } else {
            alert('Error: ' + data.message);
        }
    })
    .catch(error => {
        console.error('Error:', error);
        alert('An error occurred while updating storage configuration');
    });
}

function setPrimaryStorage(storageType) {
    fetch('<?= base_url('admin/storage/switch-primary') ?>', {
        method: 'POST',
        headers: {
            'Content-Type': 'application/x-www-form-urlencoded',
        },
        body: `primary_storage=${storageType}`
    })
    .then(response => response.json())
    .then(data => {
        if (data.success) {
            alert(data.message);
            location.reload();
        } else {
            alert('Error: ' + data.message);
        }
    })
    .catch(error => {
        console.error('Error:', error);
        alert('An error occurred while switching primary storage');
    });
}

function viewPcloudConfig() {
    alert('pCloud configuration modal would open here');
}

function viewMegaConfig() {
    alert('Mega configuration modal would open here');
}

function backupStorage() {
    alert('Storage backup process would start here');
}

function optimizeStorage() {
    alert('Storage optimization process would start here');
}

function generateReport() {
    alert('Storage report generation would start here');
}

function cleanupFiles() {
    if (confirm('Are you sure you want to cleanup unused files? This action cannot be undone.')) {
        alert('File cleanup process would start here');
    }
}
</script>

<?= $this->endSection() ?>
