<?= $this->extend('layout/default') ?>

<?= $this->section('title') ?><?= $title ?? 'Create Terms of Service' ?><?= $this->endSection() ?>

<?= $this->section('content') ?>
<div class="container-fluid">
    <!-- Page Header -->
    <div class="d-sm-flex align-items-center justify-content-between mb-4">
        <h1 class="h3 mb-0 text-gray-800">
            <i class="fas fa-plus text-primary"></i> Create Terms of Service
        </h1>
        <div>
            <a href="<?= base_url('admin/legal-compliance/terms-management') ?>" class="btn btn-secondary btn-sm">
                <i class="fas fa-arrow-left"></i> Back to Terms Management
            </a>
        </div>
    </div>

    <!-- Create Terms Form -->
    <div class="row">
        <div class="col-12">
            <div class="card shadow">
                <div class="card-header py-3">
                    <h6 class="m-0 font-weight-bold text-primary">New Terms of Service</h6>
                </div>
                <div class="card-body">
                    <form method="POST" action="<?= base_url('admin/legal-compliance/terms-management/create') ?>">
                        <div class="row">
                            <div class="col-md-6">
                                <div class="form-group">
                                    <label for="title">Title <span class="text-danger">*</span></label>
                                    <input type="text" class="form-control" id="title" name="title" required 
                                           placeholder="e.g., Terms of Service v2.0">
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="form-group">
                                    <label for="version">Version <span class="text-danger">*</span></label>
                                    <input type="text" class="form-control" id="version" name="version" required 
                                           placeholder="e.g., 2.0">
                                </div>
                            </div>
                        </div>

                        <div class="form-group">
                            <label for="content">Content <span class="text-danger">*</span></label>
                            <textarea class="form-control" id="content" name="content" rows="20" required 
                                      placeholder="Enter the terms of service content here..."></textarea>
                            <small class="form-text text-muted">
                                You can use basic HTML formatting. The content will be displayed to users.
                            </small>
                        </div>

                        <div class="form-group">
                            <div class="custom-control custom-checkbox">
                                <input type="checkbox" class="custom-control-input" id="is_active" name="is_active" value="1">
                                <label class="custom-control-label" for="is_active">
                                    Make this version active immediately
                                </label>
                                <small class="form-text text-muted">
                                    If checked, this version will become the active terms of service and all other versions will be deactivated.
                                </small>
                            </div>
                        </div>

                        <div class="form-group">
                            <button type="submit" class="btn btn-primary">
                                <i class="fas fa-save"></i> Create Terms of Service
                            </button>
                            <a href="<?= base_url('admin/legal-compliance/terms-management') ?>" class="btn btn-secondary">
                                <i class="fas fa-times"></i> Cancel
                            </a>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>

    <!-- Sample Terms Template -->
    <div class="row mt-4">
        <div class="col-12">
            <div class="card shadow">
                <div class="card-header py-3">
                    <h6 class="m-0 font-weight-bold text-primary">Sample Terms of Service Template</h6>
                </div>
                <div class="card-body">
                    <p class="text-muted">You can use this template as a starting point for your terms of service:</p>
                    <div class="border p-3 bg-light" style="max-height: 300px; overflow-y: auto;">
                        <h4>Terms of Service</h4>
                        <p><strong>Last updated:</strong> [Date]</p>
                        
                        <h5>1. Acceptance of Terms</h5>
                        <p>By accessing and using this platform, you accept and agree to be bound by the terms and provision of this agreement.</p>
                        
                        <h5>2. Use License</h5>
                        <p>Permission is granted to temporarily access the materials on this platform for personal, non-commercial transitory viewing only.</p>
                        
                        <h5>3. Disclaimer</h5>
                        <p>The materials on this platform are provided on an 'as is' basis. We make no warranties, expressed or implied, and hereby disclaim and negate all other warranties including without limitation, implied warranties or conditions of merchantability, fitness for a particular purpose, or non-infringement of intellectual property or other violation of rights.</p>
                        
                        <h5>4. Limitations</h5>
                        <p>In no event shall this platform or its suppliers be liable for any damages (including, without limitation, damages for loss of data or profit, or due to business interruption) arising out of the use or inability to use the materials on this platform.</p>
                        
                        <h5>5. Revisions and Errata</h5>
                        <p>The materials appearing on this platform could include technical, typographical, or photographic errors. We do not warrant that any of the materials on this platform are accurate, complete or current.</p>
                        
                        <h5>6. Links</h5>
                        <p>We have not reviewed all of the sites linked to this platform and are not responsible for the contents of any such linked site.</p>
                        
                        <h5>7. Modifications</h5>
                        <p>We may revise these terms of service at any time without notice. By using this platform you are agreeing to be bound by the then current version of these Terms of Service.</p>
                    </div>
                    <button type="button" class="btn btn-outline-primary mt-3" onclick="loadTemplate()">
                        <i class="fas fa-copy"></i> Use This Template
                    </button>
                </div>
            </div>
        </div>
    </div>
</div>
<?= $this->endSection() ?>

<?= $this->section('scripts') ?>
<script>
function loadTemplate() {
    const template = `Terms of Service

Last updated: ${new Date().toLocaleDateString()}

1. Acceptance of Terms
By accessing and using this platform, you accept and agree to be bound by the terms and provision of this agreement.

2. Use License
Permission is granted to temporarily access the materials on this platform for personal, non-commercial transitory viewing only.

3. Disclaimer
The materials on this platform are provided on an 'as is' basis. We make no warranties, expressed or implied, and hereby disclaim and negate all other warranties including without limitation, implied warranties or conditions of merchantability, fitness for a particular purpose, or non-infringement of intellectual property or other violation of rights.

4. Limitations
In no event shall this platform or its suppliers be liable for any damages (including, without limitation, damages for loss of data or profit, or due to business interruption) arising out of the use or inability to use the materials on this platform.

5. Revisions and Errata
The materials appearing on this platform could include technical, typographical, or photographic errors. We do not warrant that any of the materials on this platform are accurate, complete or current.

6. Links
We have not reviewed all of the sites linked to this platform and are not responsible for the contents of any such linked site.

7. Modifications
We may revise these terms of service at any time without notice. By using this platform you are agreeing to be bound by the then current version of these Terms of Service.`;

    document.getElementById('content').value = template;
    document.getElementById('title').value = 'Terms of Service v1.0';
    document.getElementById('version').value = '1.0';
}

$(document).ready(function() {
    // Add any additional JavaScript functionality here
});
</script>
<?= $this->endSection() ?>
