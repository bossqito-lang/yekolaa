<?= $this->extend('layout/main') ?>

<?= $this->section('content') ?>

<div class="container-fluid">
    <div class="row">
        <div class="col-12">
            <div class="page-title-box">
                <div class="page-title-right">
                    <ol class="breadcrumb m-0">
                        <li class="breadcrumb-item"><a href="<?= base_url('admin/marketing') ?>">Marketing Dashboard</a></li>
                        <li class="breadcrumb-item"><a href="<?= base_url('admin/marketing/promotional-offers') ?>">Promotional Offers</a></li>
                        <li class="breadcrumb-item active">Create Offer</li>
                    </ol>
                </div>
                <h4 class="page-title">Create Promotional Offer</h4>
            </div>
        </div>
    </div>

    <div class="row">
        <div class="col-lg-8">
            <div class="card">
                <div class="card-header">
                    <h4 class="header-title">Offer Details</h4>
                </div>
                <div class="card-body">
                    <form action="<?= base_url('admin/marketing/promotional-offers/create') ?>" method="POST">
                        <div class="row">
                            <div class="col-md-6 mb-3">
                                <label class="form-label">Offer Name <span class="text-danger">*</span></label>
                                <input type="text" name="name" class="form-control" value="<?= old('name') ?>" required>
                            </div>
                            <div class="col-md-6 mb-3">
                                <label class="form-label">Offer Type <span class="text-danger">*</span></label>
                                <select name="type" class="form-select" required>
                                    <option value="">Select Type</option>
                                    <option value="discount" <?= old('type') === 'discount' ? 'selected' : '' ?>>Discount</option>
                                    <option value="coupon" <?= old('type') === 'coupon' ? 'selected' : '' ?>>Coupon Code</option>
                                    <option value="free_course" <?= old('type') === 'free_course' ? 'selected' : '' ?>>Free Course</option>
                                    <option value="trial" <?= old('type') === 'trial' ? 'selected' : '' ?>>Free Trial</option>
                                </select>
                            </div>
                            <div class="col-md-6 mb-3">
                                <label class="form-label">Discount Type</label>
                                <select name="discount_type" class="form-select">
                                    <option value="percentage" <?= old('discount_type') === 'percentage' ? 'selected' : '' ?>>Percentage (%)</option>
                                    <option value="fixed" <?= old('discount_type') === 'fixed' ? 'selected' : '' ?>>Fixed Amount ($)</option>
                                </select>
                            </div>
                            <div class="col-md-6 mb-3">
                                <label class="form-label">Discount Value</label>
                                <input type="number" name="discount_value" class="form-control" value="<?= old('discount_value') ?>" step="0.01" min="0">
                            </div>
                            <div class="col-md-6 mb-3">
                                <label class="form-label">Coupon Code</label>
                                <input type="text" name="coupon_code" class="form-control" value="<?= old('coupon_code') ?>" placeholder="e.g., SPECIAL50">
                                <small class="text-muted">Leave empty for automatic generation</small>
                            </div>
                            <div class="col-md-6 mb-3">
                                <label class="form-label">Usage Limit</label>
                                <input type="number" name="usage_limit" class="form-control" value="<?= old('usage_limit') ?>" min="0" placeholder="0 for unlimited">
                            </div>
                            <div class="col-md-6 mb-3">
                                <label class="form-label">Start Date</label>
                                <input type="date" name="start_date" class="form-control" value="<?= old('start_date') ?>">
                            </div>
                            <div class="col-md-6 mb-3">
                                <label class="form-label">End Date</label>
                                <input type="date" name="end_date" class="form-control" value="<?= old('end_date') ?>">
                            </div>
                            <div class="col-12 mb-3">
                                <label class="form-label">Description</label>
                                <textarea name="description" class="form-control" rows="3" placeholder="Describe the offer details..."><?= old('description') ?></textarea>
                            </div>
                            <div class="col-md-6 mb-3">
                                <label class="form-label">Minimum Purchase Amount</label>
                                <input type="number" name="min_purchase" class="form-control" value="<?= old('min_purchase') ?>" step="0.01" min="0">
                            </div>
                            <div class="col-md-6 mb-3">
                                <label class="form-label">Maximum Discount Amount</label>
                                <input type="number" name="max_discount" class="form-control" value="<?= old('max_discount') ?>" step="0.01" min="0">
                            </div>
                            <div class="col-md-6 mb-3">
                                <label class="form-label">Target Audience</label>
                                <select name="target_audience" class="form-select">
                                    <option value="all" <?= old('target_audience') === 'all' ? 'selected' : '' ?>>All Users</option>
                                    <option value="new" <?= old('target_audience') === 'new' ? 'selected' : '' ?>>New Users Only</option>
                                    <option value="existing" <?= old('target_audience') === 'existing' ? 'selected' : '' ?>>Existing Users Only</option>
                                    <option value="premium" <?= old('target_audience') === 'premium' ? 'selected' : '' ?>>Premium Users Only</option>
                                </select>
                            </div>
                            <div class="col-md-6 mb-3">
                                <label class="form-label">Status</label>
                                <select name="status" class="form-select">
                                    <option value="active" <?= old('status') === 'active' ? 'selected' : '' ?>>Active</option>
                                    <option value="inactive" <?= old('status') === 'inactive' ? 'selected' : '' ?>>Inactive</option>
                                </select>
                            </div>
                        </div>
                        
                        <div class="d-flex gap-2">
                            <button type="submit" class="btn btn-primary">
                                <i class="mdi mdi-content-save me-2"></i>Create Offer
                            </button>
                            <a href="<?= base_url('admin/marketing/promotional-offers') ?>" class="btn btn-outline-secondary">Cancel</a>
                        </div>
                    </form>
                </div>
            </div>
        </div>
        
        <div class="col-lg-4">
            <!-- Offer Templates -->
            <div class="card">
                <div class="card-header">
                    <h5 class="header-title">Offer Templates</h5>
                </div>
                <div class="card-body">
                    <div class="mb-3">
                        <h6 class="fw-bold text-primary">Welcome Discount</h6>
                        <p class="text-muted small">20% off for new users</p>
                        <button type="button" class="btn btn-sm btn-outline-primary" onclick="loadTemplate('welcome')">Load Template</button>
                    </div>
                    <div class="mb-3">
                        <h6 class="fw-bold text-success">Flash Sale</h6>
                        <p class="text-muted small">50% off for 24 hours</p>
                        <button type="button" class="btn btn-sm btn-outline-success" onclick="loadTemplate('flash')">Load Template</button>
                    </div>
                    <div class="mb-3">
                        <h6 class="fw-bold text-warning">Loyalty Reward</h6>
                        <p class="text-muted small">$10 off for existing users</p>
                        <button type="button" class="btn btn-sm btn-outline-warning" onclick="loadTemplate('loyalty')">Load Template</button>
                    </div>
                    <div class="mb-3">
                        <h6 class="fw-bold text-info">Free Trial</h6>
                        <p class="text-muted small">7-day free trial</p>
                        <button type="button" class="btn btn-sm btn-outline-info" onclick="loadTemplate('trial')">Load Template</button>
                    </div>
                </div>
            </div>

            <!-- Offer Guidelines -->
            <div class="card mt-3">
                <div class="card-header">
                    <h5 class="header-title">Offer Guidelines</h5>
                </div>
                <div class="card-body">
                    <div class="mb-3">
                        <h6 class="fw-bold text-primary">Discount Limits</h6>
                        <ul class="text-muted small">
                            <li>Maximum 50% discount for new users</li>
                            <li>Maximum 30% discount for existing users</li>
                            <li>Set minimum purchase to prevent abuse</li>
                        </ul>
                    </div>
                    <div class="mb-3">
                        <h6 class="fw-bold text-success">Duration</h6>
                        <ul class="text-muted small">
                            <li>Flash sales: 1-3 days</li>
                            <li>Regular offers: 7-30 days</li>
                            <li>Seasonal offers: 30-90 days</li>
                        </ul>
                    </div>
                    <div class="mb-3">
                        <h6 class="fw-bold text-warning">Usage Limits</h6>
                        <ul class="text-muted small">
                            <li>Set reasonable usage limits</li>
                            <li>Monitor offer performance</li>
                            <li>Adjust based on response</li>
                        </ul>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<script>
function loadTemplate(type) {
    const templates = {
        welcome: {
            name: 'Welcome Discount',
            type: 'discount',
            discount_type: 'percentage',
            discount_value: '20',
            description: 'Welcome to Yekolaa! Get 20% off your first course purchase.',
            target_audience: 'new',
            usage_limit: '1'
        },
        flash: {
            name: 'Flash Sale - 50% Off',
            type: 'discount',
            discount_type: 'percentage',
            discount_value: '50',
            description: 'Limited time offer! Get 50% off all courses for the next 24 hours.',
            target_audience: 'all',
            usage_limit: '100'
        },
        loyalty: {
            name: 'Loyalty Reward',
            type: 'discount',
            discount_type: 'fixed',
            discount_value: '10',
            description: 'Thank you for being a loyal customer! Get $10 off your next purchase.',
            target_audience: 'existing',
            usage_limit: '1'
        },
        trial: {
            name: 'Free Trial',
            type: 'trial',
            description: 'Try our premium features free for 7 days. No credit card required.',
            target_audience: 'new',
            usage_limit: '1'
        }
    };
    
    if (templates[type]) {
        const template = templates[type];
        document.querySelector('input[name="name"]').value = template.name;
        document.querySelector('select[name="type"]').value = template.type;
        document.querySelector('select[name="discount_type"]').value = template.discount_type || '';
        document.querySelector('input[name="discount_value"]').value = template.discount_value || '';
        document.querySelector('textarea[name="description"]').value = template.description;
        document.querySelector('select[name="target_audience"]').value = template.target_audience;
        document.querySelector('input[name="usage_limit"]').value = template.usage_limit || '';
    }
}
</script>

<?= $this->endSection() ?>
