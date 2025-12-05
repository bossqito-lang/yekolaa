<?= $this->extend('layout/main') ?>

<?= $this->section('content') ?>

<div class="container-fluid">
    <div class="row">
        <div class="col-12">
            <div class="page-title-box">
                <div class="page-title-right">
                    <ol class="breadcrumb m-0">
                        <li class="breadcrumb-item"><a href="/admin/marketing">Marketing Dashboard</a></li>
                        <li class="breadcrumb-item active">Promotional Offers</li>
                    </ol>
                </div>
                <h4 class="page-title">Promotional Offers</h4>
            </div>
        </div>
    </div>

    <div class="row">
        <div class="col-12">
            <div class="card">
                <div class="card-header">
                    <div class="d-flex justify-content-between align-items-center">
                        <h4 class="header-title">Offer Management</h4>
                        <a href="/admin/marketing/promotional-offers/create" class="btn btn-primary">
                            <i class="mdi mdi-plus me-2"></i>Create Offer
                        </a>
                    </div>
                </div>
                <div class="card-body">
                    <?php if (!empty($offers)): ?>
                        <div class="table-responsive">
                            <table class="table table-centered table-nowrap mb-0">
                                <thead>
                                    <tr>
                                        <th>Offer Name</th>
                                        <th>Type</th>
                                        <th>Discount</th>
                                        <th>Usage</th>
                                        <th>Validity</th>
                                        <th>Status</th>
                                        <th>Actions</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <?php foreach ($offers as $offer): ?>
                                        <tr>
                                            <td>
                                                <h6 class="mb-0"><?= esc($offer->name) ?></h6>
                                            </td>
                                            <td>
                                                <span class="badge bg-<?= $offer->type === 'discount' ? 'success' : ($offer->type === 'coupon' ? 'info' : 'warning') ?>">
                                                    <?= ucfirst(str_replace('_', ' ', $offer->type)) ?>
                                                </span>
                                            </td>
                                            <td>
                                                <?php if ($offer->discount_type === 'percentage'): ?>
                                                    <?= $offer->discount_value ?>%
                                                <?php else: ?>
                                                    $<?= number_format($offer->discount_value, 2) ?>
                                                <?php endif; ?>
                                            </td>
                                            <td>
                                                <?= number_format($offer->used_count) ?> / 
                                                <?= $offer->usage_limit > 0 ? number_format($offer->usage_limit) : '∞' ?>
                                            </td>
                                            <td>
                                                <?php if ($offer->start_date && $offer->end_date): ?>
                                                    <?= date('M d', strtotime($offer->start_date)) ?> - 
                                                    <?= date('M d, Y', strtotime($offer->end_date)) ?>
                                                <?php else: ?>
                                                    <span class="text-muted">Not set</span>
                                                <?php endif; ?>
                                            </td>
                                            <td>
                                                <?php
                                                $statusColors = [
                                                    'active' => 'success',
                                                    'inactive' => 'secondary',
                                                    'expired' => 'danger'
                                                ];
                                                $statusColor = $statusColors[$offer->status] ?? 'secondary';
                                                ?>
                                                <span class="badge bg-<?= $statusColor ?>">
                                                    <?= ucfirst($offer->status) ?>
                                                </span>
                                            </td>
                                            <td>
                                                <div class="btn-group">
                                                    <button type="button" class="btn btn-sm btn-outline-primary dropdown-toggle" data-bs-toggle="dropdown">
                                                        Actions
                                                    </button>
                                                    <ul class="dropdown-menu">
                                                        <li><a class="dropdown-item" href="#"><i class="mdi mdi-eye me-2"></i>View Details</a></li>
                                                        <li><a class="dropdown-item" href="#"><i class="mdi mdi-pencil me-2"></i>Edit</a></li>
                                                        <?php if ($offer->status === 'inactive'): ?>
                                                            <li><a class="dropdown-item text-success" href="#"><i class="mdi mdi-check me-2"></i>Activate</a></li>
                                                        <?php elseif ($offer->status === 'active'): ?>
                                                            <li><a class="dropdown-item text-warning" href="#"><i class="mdi mdi-pause me-2"></i>Deactivate</a></li>
                                                        <?php endif; ?>
                                                        <li><hr class="dropdown-divider"></li>
                                                        <li><a class="dropdown-item text-danger" href="#"><i class="mdi mdi-delete me-2"></i>Delete</a></li>
                                                    </ul>
                                                </div>
                                            </td>
                                        </tr>
                                    <?php endforeach; ?>
                                </tbody>
                            </table>
                        </div>
                    <?php else: ?>
                        <div class="text-center py-4">
                            <div class="text-muted">
                                <i class="mdi mdi-tag-multiple-outline font-24 mb-2"></i>
                                <h5>No promotional offers found</h5>
                                <p>Start by creating your first promotional offer to boost sales.</p>
                                <a href="/admin/marketing/promotional-offers/create" class="btn btn-primary">
                                    <i class="mdi mdi-plus me-2"></i>Create Offer
                                </a>
                            </div>
                        </div>
                    <?php endif; ?>
                </div>
            </div>
        </div>
    </div>
</div>

<?= $this->endSection() ?>
