<?= $this->extend('layout/main') ?>

<?= $this->section('content') ?>

<div class="container-fluid">
    <div class="row">
        <div class="col-12">
            <div class="page-title-box">
                <div class="page-title-right">
                    <ol class="breadcrumb m-0">
                        <li class="breadcrumb-item"><a href="<?= base_url('admin/marketing') ?>">Marketing Dashboard</a></li>
                        <li class="breadcrumb-item active">Campaigns</li>
                    </ol>
                </div>
                <h4 class="page-title">Marketing Campaigns</h4>
            </div>
        </div>
    </div>

    <div class="row">
        <div class="col-12">
            <div class="card">
                <div class="card-header">
                    <div class="d-flex justify-content-between align-items-center">
                        <h4 class="header-title">Campaign Management</h4>
                        <a href="<?= base_url('admin/marketing/campaigns/create') ?>" class="btn btn-primary">
                            <i class="mdi mdi-plus me-2"></i>Create Campaign
                        </a>
                    </div>
                </div>
                <div class="card-body">
                    <!-- Filters -->
                    <div class="row mb-3">
                        <div class="col-md-3">
                            <select class="form-select" id="status-filter">
                                <option value="">All Status</option>
                                <option value="draft">Draft</option>
                                <option value="active">Active</option>
                                <option value="paused">Paused</option>
                                <option value="completed">Completed</option>
                            </select>
                        </div>
                        <div class="col-md-3">
                            <select class="form-select" id="type-filter">
                                <option value="">All Types</option>
                                <option value="email">Email</option>
                                <option value="social_media">Social Media</option>
                                <option value="discount">Discount</option>
                                <option value="referral">Referral</option>
                                <option value="content">Content</option>
                            </select>
                        </div>
                        <div class="col-md-6">
                            <div class="input-group">
                                <input type="text" class="form-control" placeholder="Search campaigns..." id="search-campaigns">
                                <button class="btn btn-outline-secondary" type="button">
                                    <i class="mdi mdi-magnify"></i>
                                </button>
                            </div>
                        </div>
                    </div>

                    <!-- Campaigns Table -->
                    <div class="table-responsive">
                        <table class="table table-centered table-nowrap mb-0">
                            <thead>
                                <tr>
                                    <th>Campaign Name</th>
                                    <th>Type</th>
                                    <th>Target Audience</th>
                                    <th>Budget</th>
                                    <th>Duration</th>
                                    <th>Status</th>
                                    <th>Actions</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php if (!empty($campaigns)): ?>
                                    <?php foreach ($campaigns as $campaign): ?>
                                        <tr>
                                            <td>
                                                <div>
                                                    <h6 class="mb-0"><?= esc($campaign->name) ?></h6>
                                                    <small class="text-muted"><?= esc($campaign->description) ?></small>
                                                </div>
                                            </td>
                                            <td>
                                                <span class="badge bg-<?= $campaign->type === 'email' ? 'info' : ($campaign->type === 'social_media' ? 'primary' : 'success') ?>">
                                                    <?= ucfirst(str_replace('_', ' ', $campaign->type)) ?>
                                                </span>
                                            </td>
                                            <td><?= esc($campaign->target_audience) ?></td>
                                            <td>$<?= number_format($campaign->budget, 2) ?></td>
                                            <td>
                                                <?php if ($campaign->start_date && $campaign->end_date): ?>
                                                    <?= date('M d', strtotime($campaign->start_date)) ?> - 
                                                    <?= date('M d, Y', strtotime($campaign->end_date)) ?>
                                                <?php else: ?>
                                                    <span class="text-muted">Not set</span>
                                                <?php endif; ?>
                                            </td>
                                            <td>
                                                <?php
                                                $statusColors = [
                                                    'draft' => 'secondary',
                                                    'active' => 'success',
                                                    'paused' => 'warning',
                                                    'completed' => 'info'
                                                ];
                                                $statusColor = $statusColors[$campaign->status] ?? 'secondary';
                                                ?>
                                                <span class="badge bg-<?= $statusColor ?>">
                                                    <?= ucfirst($campaign->status) ?>
                                                </span>
                                            </td>
                                            <td>
                                                <div class="btn-group">
                                                    <button type="button" class="btn btn-sm btn-outline-primary dropdown-toggle" data-bs-toggle="dropdown">
                                                        Actions
                                                    </button>
                                                    <ul class="dropdown-menu">
                                                        <li><a class="dropdown-item" href="#"><i class="mdi mdi-eye me-2"></i>View</a></li>
                                                        <li><a class="dropdown-item" href="#"><i class="mdi mdi-pencil me-2"></i>Edit</a></li>
                                                        <?php if ($campaign->status === 'draft'): ?>
                                                            <li><a class="dropdown-item" href="#"><i class="mdi mdi-play me-2"></i>Activate</a></li>
                                                        <?php elseif ($campaign->status === 'active'): ?>
                                                            <li><a class="dropdown-item" href="#"><i class="mdi mdi-pause me-2"></i>Pause</a></li>
                                                        <?php endif; ?>
                                                        <li><hr class="dropdown-divider"></li>
                                                        <li><a class="dropdown-item text-danger" href="#"><i class="mdi mdi-delete me-2"></i>Delete</a></li>
                                                    </ul>
                                                </div>
                                            </td>
                                        </tr>
                                    <?php endforeach; ?>
                                <?php else: ?>
                                    <tr>
                                        <td colspan="7" class="text-center py-4">
                                            <div class="text-muted">
                                                <i class="mdi mdi-bullhorn-outline font-24 mb-2"></i>
                                                <h5>No campaigns found</h5>
                                                <p>Start by creating your first marketing campaign.</p>
                                                <a href="<?= base_url('admin/marketing/campaigns/create') ?>" class="btn btn-primary">
                                                    <i class="mdi mdi-plus me-2"></i>Create Campaign
                                                </a>
                                            </div>
                                        </td>
                                    </tr>
                                <?php endif; ?>
                            </tbody>
                        </table>
                    </div>

                    <!-- Pagination -->
                    <?php if ($total > 20): ?>
                        <div class="row mt-3">
                            <div class="col-12">
                                <nav>
                                    <ul class="pagination justify-content-center">
                                        <li class="page-item disabled">
                                            <a class="page-link" href="#" tabindex="-1">Previous</a>
                                        </li>
                                        <li class="page-item active"><a class="page-link" href="#">1</a></li>
                                        <li class="page-item"><a class="page-link" href="#">2</a></li>
                                        <li class="page-item"><a class="page-link" href="#">3</a></li>
                                        <li class="page-item">
                                            <a class="page-link" href="#">Next</a>
                                        </li>
                                    </ul>
                                </nav>
                            </div>
                        </div>
                    <?php endif; ?>
                </div>
            </div>
        </div>
    </div>
</div>

<script>
document.addEventListener('DOMContentLoaded', function() {
    // Filter functionality
    const statusFilter = document.getElementById('status-filter');
    const typeFilter = document.getElementById('type-filter');
    const searchInput = document.getElementById('search-campaigns');

    function filterCampaigns() {
        const status = statusFilter.value;
        const type = typeFilter.value;
        const search = searchInput.value.toLowerCase();

        const rows = document.querySelectorAll('tbody tr');
        
        rows.forEach(row => {
            const statusCell = row.querySelector('td:nth-child(6) .badge');
            const typeCell = row.querySelector('td:nth-child(2) .badge');
            const nameCell = row.querySelector('td:nth-child(1) h6');

            const rowStatus = statusCell ? statusCell.textContent.toLowerCase() : '';
            const rowType = typeCell ? typeCell.textContent.toLowerCase() : '';
            const rowName = nameCell ? nameCell.textContent.toLowerCase() : '';

            const statusMatch = !status || rowStatus === status;
            const typeMatch = !type || rowType.includes(type.replace('_', ' '));
            const searchMatch = !search || rowName.includes(search);

            row.style.display = statusMatch && typeMatch && searchMatch ? '' : 'none';
        });
    }

    statusFilter.addEventListener('change', filterCampaigns);
    typeFilter.addEventListener('change', filterCampaigns);
    searchInput.addEventListener('input', filterCampaigns);
});
</script>

<?= $this->endSection() ?>
