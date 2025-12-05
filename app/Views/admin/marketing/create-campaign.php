<?= $this->extend('layout/main') ?>

<?= $this->section('content') ?>

<div class="container-fluid">
    <div class="row">
        <div class="col-12">
            <div class="page-title-box">
                <div class="page-title-right">
                    <ol class="breadcrumb m-0">
                        <li class="breadcrumb-item"><a href="<?= base_url('admin/marketing') ?>">Marketing Dashboard</a></li>
                        <li class="breadcrumb-item"><a href="<?= base_url('admin/marketing/campaigns') ?>">Campaigns</a></li>
                        <li class="breadcrumb-item active">Create Campaign</li>
                    </ol>
                </div>
                <h4 class="page-title">Create Marketing Campaign</h4>
            </div>
        </div>
    </div>

    <div class="row">
        <div class="col-lg-8">
            <div class="card">
                <div class="card-header">
                    <h4 class="header-title">Campaign Details</h4>
                </div>
                <div class="card-body">
                    <form action="<?= base_url('admin/marketing/campaigns/create') ?>" method="POST">
                        <div class="row">
                            <div class="col-md-6 mb-3">
                                <label class="form-label">Campaign Name <span class="text-danger">*</span></label>
                                <input type="text" name="name" class="form-control" value="<?= old('name') ?>" required>
                            </div>
                            <div class="col-md-6 mb-3">
                                <label class="form-label">Campaign Type <span class="text-danger">*</span></label>
                                <select name="type" class="form-select" required>
                                    <option value="">Select Type</option>
                                    <option value="email" <?= old('type') === 'email' ? 'selected' : '' ?>>Email Campaign</option>
                                    <option value="social_media" <?= old('type') === 'social_media' ? 'selected' : '' ?>>Social Media</option>
                                    <option value="discount" <?= old('type') === 'discount' ? 'selected' : '' ?>>Discount Campaign</option>
                                    <option value="referral" <?= old('type') === 'referral' ? 'selected' : '' ?>>Referral Program</option>
                                    <option value="content" <?= old('type') === 'content' ? 'selected' : '' ?>>Content Marketing</option>
                                </select>
                            </div>
                            <div class="col-12 mb-3">
                                <label class="form-label">Description</label>
                                <textarea name="description" class="form-control" rows="3" placeholder="Describe your campaign goals and strategy"><?= old('description') ?></textarea>
                            </div>
                            <div class="col-md-6 mb-3">
                                <label class="form-label">Target Audience</label>
                                <input type="text" name="target_audience" class="form-control" value="<?= old('target_audience') ?>" placeholder="e.g., New users, Premium users, Students">
                            </div>
                            <div class="col-md-6 mb-3">
                                <label class="form-label">Budget ($)</label>
                                <input type="number" name="budget" class="form-control" value="<?= old('budget') ?>" step="0.01" min="0" placeholder="0.00">
                            </div>
                            <div class="col-md-6 mb-3">
                                <label class="form-label">Start Date</label>
                                <input type="date" name="start_date" class="form-control" value="<?= old('start_date') ?>">
                            </div>
                            <div class="col-md-6 mb-3">
                                <label class="form-label">End Date</label>
                                <input type="date" name="end_date" class="form-control" value="<?= old('end_date') ?>">
                            </div>
                            <div class="col-md-6 mb-3">
                                <label class="form-label">Status</label>
                                <select name="status" class="form-select">
                                    <option value="draft" <?= old('status') === 'draft' ? 'selected' : '' ?>>Draft</option>
                                    <option value="active" <?= old('status') === 'active' ? 'selected' : '' ?>>Active</option>
                                    <option value="paused" <?= old('status') === 'paused' ? 'selected' : '' ?>>Paused</option>
                                </select>
                            </div>
                        </div>
                        
                        <div class="d-flex gap-2">
                            <button type="submit" class="btn btn-primary">
                                <i class="mdi mdi-content-save me-2"></i>Create Campaign
                            </button>
                            <a href="<?= base_url('admin/marketing/campaigns') ?>" class="btn btn-outline-secondary">Cancel</a>
                        </div>
                    </form>
                </div>
            </div>
        </div>
        
        <div class="col-lg-4">
            <div class="card">
                <div class="card-header">
                    <h5 class="header-title">Campaign Types Guide</h5>
                </div>
                <div class="card-body">
                    <div class="mb-3">
                        <h6 class="fw-bold text-primary">Email Campaign</h6>
                        <p class="text-muted small">Send promotional emails to subscribers and users</p>
                    </div>
                    <div class="mb-3">
                        <h6 class="fw-bold text-primary">Social Media</h6>
                        <p class="text-muted small">Promote on social media platforms</p>
                    </div>
                    <div class="mb-3">
                        <h6 class="fw-bold text-primary">Discount Campaign</h6>
                        <p class="text-muted small">Offer discounts and promotional codes</p>
                    </div>
                    <div class="mb-3">
                        <h6 class="fw-bold text-primary">Referral Program</h6>
                        <p class="text-muted small">Encourage users to refer friends</p>
                    </div>
                    <div class="mb-3">
                        <h6 class="fw-bold text-primary">Content Marketing</h6>
                        <p class="text-muted small">Create and promote educational content</p>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<?= $this->endSection() ?>
