<?= $this->extend('layout/default') ?>

<?= $this->section('title') ?><?= $title ?? 'Copyright Management' ?><?= $this->endSection() ?>

<?= $this->section('content') ?>
<div class="container-fluid">
    <!-- Page Header -->
    <div class="d-sm-flex align-items-center justify-content-between mb-4">
        <h1 class="h3 mb-0 text-gray-800">
            <i class="fas fa-copyright text-warning"></i> Copyright Management
        </h1>
        <div>
            <a href="<?= base_url('admin/legal-compliance') ?>" class="btn btn-secondary btn-sm">
                <i class="fas fa-arrow-left"></i> Back to Dashboard
            </a>
        </div>
    </div>

    <!-- Copyright Management -->
    <div class="row">
        <div class="col-12">
            <div class="card shadow">
                <div class="card-header py-3">
                    <h6 class="m-0 font-weight-bold text-primary">Copyright Management</h6>
                </div>
                <div class="card-body">
                    <div class="text-center py-4">
                        <i class="fas fa-copyright fa-3x text-warning mb-3"></i>
                        <h5>Copyright Management</h5>
                        <p class="text-muted">This feature allows you to manage copyright claims, DMCA notices, and intellectual property issues.</p>
                        <div class="mt-3">
                            <button class="btn btn-primary" disabled>
                                <i class="fas fa-plus"></i> Create Copyright Notice
                            </button>
                            <button class="btn btn-info" disabled>
                                <i class="fas fa-eye"></i> View Claims
                            </button>
                            <button class="btn btn-warning" disabled>
                                <i class="fas fa-edit"></i> Process Claims
                            </button>
                        </div>
                        <div class="mt-3">
                            <small class="text-muted">This feature is coming soon. It will include:</small>
                            <ul class="list-unstyled text-muted">
                                <li>• Copyright infringement reports</li>
                                <li>• DMCA takedown notices</li>
                                <li>• Intellectual property verification</li>
                                <li>• Content rights management</li>
                                <li>• Trademark protection</li>
                            </ul>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
<?= $this->endSection() ?>
