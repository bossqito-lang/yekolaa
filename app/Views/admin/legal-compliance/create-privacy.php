<?= $this->extend('layout/default') ?>

<?= $this->section('title') ?><?= $title ?? 'Create Privacy Policy' ?><?= $this->endSection() ?>

<?= $this->section('content') ?>
<div class="container-fluid">
    <!-- Page Header -->
    <div class="d-sm-flex align-items-center justify-content-between mb-4">
        <h1 class="h3 mb-0 text-gray-800">
            <i class="fas fa-plus text-primary"></i> Create Privacy Policy
        </h1>
        <div>
            <a href="<?= base_url('admin/legal-compliance/privacy-management') ?>" class="btn btn-secondary btn-sm">
                <i class="fas fa-arrow-left"></i> Back to Privacy Management
            </a>
        </div>
    </div>

    <!-- Create Privacy Policy Form -->
    <div class="row">
        <div class="col-12">
            <div class="card shadow">
                <div class="card-header py-3">
                    <h6 class="m-0 font-weight-bold text-primary">New Privacy Policy</h6>
                </div>
                <div class="card-body">
                    <form method="POST" action="<?= base_url('admin/legal-compliance/privacy-management/create') ?>">
                        <div class="row">
                            <div class="col-md-6">
                                <div class="form-group">
                                    <label for="title">Title <span class="text-danger">*</span></label>
                                    <input type="text" class="form-control" id="title" name="title" required 
                                           placeholder="e.g., Privacy Policy v2.0">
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
                                      placeholder="Enter the privacy policy content here..."></textarea>
                            <small class="form-text text-muted">
                                Include GDPR compliance, data collection practices, and user rights.
                            </small>
                        </div>

                        <div class="form-group">
                            <div class="custom-control custom-checkbox">
                                <input type="checkbox" class="custom-control-input" id="is_active" name="is_active" value="1">
                                <label class="custom-control-label" for="is_active">
                                    Make this version active immediately
                                </label>
                                <small class="form-text text-muted">
                                    If checked, this version will become the active privacy policy and all other versions will be deactivated.
                                </small>
                            </div>
                        </div>

                        <div class="form-group">
                            <button type="submit" class="btn btn-primary">
                                <i class="fas fa-save"></i> Create Privacy Policy
                            </button>
                            <a href="<?= base_url('admin/legal-compliance/privacy-management') ?>" class="btn btn-secondary">
                                <i class="fas fa-times"></i> Cancel
                            </a>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>

    <!-- Sample Privacy Policy Template -->
    <div class="row mt-4">
        <div class="col-12">
            <div class="card shadow">
                <div class="card-header py-3">
                    <h6 class="m-0 font-weight-bold text-primary">Sample Privacy Policy Template</h6>
                </div>
                <div class="card-body">
                    <p class="text-muted">You can use this GDPR-compliant template as a starting point:</p>
                    <div class="border p-3 bg-light" style="max-height: 300px; overflow-y: auto;">
                        <h4>Privacy Policy</h4>
                        <p><strong>Last updated:</strong> [Date]</p>
                        
                        <h5>1. Information We Collect</h5>
                        <p>We collect information you provide directly to us, such as when you create an account, enroll in courses, or contact us.</p>
                        
                        <h5>2. How We Use Your Information</h5>
                        <p>We use the information we collect to provide, maintain, and improve our services, process transactions, and communicate with you.</p>
                        
                        <h5>3. Information Sharing</h5>
                        <p>We do not sell, trade, or otherwise transfer your personal information to third parties without your consent.</p>
                        
                        <h5>4. Data Security</h5>
                        <p>We implement appropriate security measures to protect your personal information against unauthorized access, alteration, disclosure, or destruction.</p>
                        
                        <h5>5. Your Rights (GDPR)</h5>
                        <p>You have the right to access, update, or delete your personal information at any time through your account settings.</p>
                        
                        <h5>6. Cookies</h5>
                        <p>We use cookies to enhance your experience on our platform and to collect information about how you use our services.</p>
                        
                        <h5>7. Changes to This Policy</h5>
                        <p>We may update this privacy policy from time to time. We will notify you of any changes by posting the new policy on this page.</p>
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
    const template = `Privacy Policy

Last updated: ${new Date().toLocaleDateString()}

1. Information We Collect
We collect information you provide directly to us, such as when you create an account, enroll in courses, or contact us.

2. How We Use Your Information
We use the information we collect to provide, maintain, and improve our services, process transactions, and communicate with you.

3. Information Sharing
We do not sell, trade, or otherwise transfer your personal information to third parties without your consent.

4. Data Security
We implement appropriate security measures to protect your personal information against unauthorized access, alteration, disclosure, or destruction.

5. Your Rights (GDPR)
You have the right to access, update, or delete your personal information at any time through your account settings.

6. Cookies
We use cookies to enhance your experience on our platform and to collect information about how you use our services.

7. Changes to This Policy
We may update this privacy policy from time to time. We will notify you of any changes by posting the new policy on this page.`;

    document.getElementById('content').value = template;
    document.getElementById('title').value = 'Privacy Policy v1.0';
    document.getElementById('version').value = '1.0';
}

$(document).ready(function() {
    // Add any additional JavaScript functionality here
});
</script>
<?= $this->endSection() ?>
