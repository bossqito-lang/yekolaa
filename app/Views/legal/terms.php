<?= $this->extend('layout/default') ?>

<?= $this->section('title') ?><?= $title ?? 'Terms of Service' ?><?= $this->endSection() ?>

<?= $this->section('content') ?>
<div class="container mt-5">
    <div class="row justify-content-center">
        <div class="col-lg-8">
            <div class="card shadow">
                <div class="card-header bg-primary text-white">
                    <h1 class="h3 mb-0">
                        <i class="fas fa-file-contract"></i> Terms of Service
                    </h1>
                    <small>Version <?= esc($terms->version) ?> - Last updated: <?= date('F j, Y', strtotime($terms->created_at)) ?></small>
                </div>
                <div class="card-body">
                    <div class="legal-content">
                        <?= nl2br(esc($terms->content)) ?>
                    </div>
                    
                    <hr class="my-4">
                    
                    <div class="text-center">
                        <p class="text-muted">
                            <small>
                                By using this platform, you agree to these terms of service. 
                                If you have any questions, please contact our support team.
                            </small>
                        </p>
                        <div class="mt-3">
                            <a href="<?= base_url('legal/privacy') ?>" class="btn btn-outline-primary btn-sm">
                                <i class="fas fa-shield-alt"></i> Privacy Policy
                            </a>
                            <a href="<?= base_url('legal/refund') ?>" class="btn btn-outline-secondary btn-sm">
                                <i class="fas fa-undo"></i> Refund Policy
                            </a>
                            <a href="<?= base_url('legal/report-issue') ?>" class="btn btn-outline-warning btn-sm">
                                <i class="fas fa-exclamation-triangle"></i> Report Issue
                            </a>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
<?= $this->endSection() ?>

<?= $this->section('styles') ?>
<style>
.legal-content {
    font-size: 1rem;
    line-height: 1.6;
    color: #333;
}

.legal-content h1, .legal-content h2, .legal-content h3, .legal-content h4, .legal-content h5 {
    color: #2c3e50;
    margin-top: 1.5rem;
    margin-bottom: 0.75rem;
}

.legal-content p {
    margin-bottom: 1rem;
}

.legal-content ul, .legal-content ol {
    margin-bottom: 1rem;
    padding-left: 2rem;
}

.legal-content li {
    margin-bottom: 0.5rem;
}
</style>
<?= $this->endSection() ?>
