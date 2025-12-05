<?= $this->extend('layout/default') ?>

<?= $this->section('title') ?><?= $title ?? 'Compliance Reports' ?><?= $this->endSection() ?>

<?= $this->section('content') ?>
<div class="container-fluid">
    <!-- Page Header -->
    <div class="d-sm-flex align-items-center justify-content-between mb-4">
        <h1 class="h3 mb-0 text-gray-800">
            <i class="fas fa-chart-bar text-dark"></i> Compliance Reports
        </h1>
        <div>
            <a href="<?= base_url('admin/legal-compliance') ?>" class="btn btn-secondary btn-sm">
                <i class="fas fa-arrow-left"></i> Back to Dashboard
            </a>
        </div>
    </div>

    <!-- Compliance Statistics -->
    <div class="row">
        <div class="col-xl-3 col-md-6 mb-4">
            <div class="card border-left-primary shadow h-100 py-2">
                <div class="card-body">
                    <div class="row no-gutters align-items-center">
                        <div class="col mr-2">
                            <div class="text-xs font-weight-bold text-primary text-uppercase mb-1">
                                Courses Reviewed
                            </div>
                            <div class="h5 mb-0 font-weight-bold text-gray-800"><?= $complianceStats['total_courses_reviewed'] ?></div>
                        </div>
                        <div class="col-auto">
                            <i class="fas fa-search fa-2x text-gray-300"></i>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <div class="col-xl-3 col-md-6 mb-4">
            <div class="card border-left-info shadow h-100 py-2">
                <div class="card-body">
                    <div class="row no-gutters align-items-center">
                        <div class="col mr-2">
                            <div class="text-xs font-weight-bold text-info text-uppercase mb-1">
                                Privacy Complaints
                            </div>
                            <div class="h5 mb-0 font-weight-bold text-gray-800"><?= $complianceStats['total_privacy_complaints'] ?></div>
                        </div>
                        <div class="col-auto">
                            <i class="fas fa-shield-alt fa-2x text-gray-300"></i>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <div class="col-xl-3 col-md-6 mb-4">
            <div class="card border-left-warning shadow h-100 py-2">
                <div class="card-body">
                    <div class="row no-gutters align-items-center">
                        <div class="col mr-2">
                            <div class="text-xs font-weight-bold text-warning text-uppercase mb-1">
                                Terms Violations
                            </div>
                            <div class="h5 mb-0 font-weight-bold text-gray-800"><?= $complianceStats['total_terms_violations'] ?></div>
                        </div>
                        <div class="col-auto">
                            <i class="fas fa-exclamation-triangle fa-2x text-gray-300"></i>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <div class="col-xl-3 col-md-6 mb-4">
            <div class="card border-left-success shadow h-100 py-2">
                <div class="card-body">
                    <div class="row no-gutters align-items-center">
                        <div class="col mr-2">
                            <div class="text-xs font-weight-bold text-success text-uppercase mb-1">
                                Resolved This Month
                            </div>
                            <div class="h5 mb-0 font-weight-bold text-gray-800"><?= $complianceStats['resolved_this_month'] ?></div>
                        </div>
                        <div class="col-auto">
                            <i class="fas fa-check-circle fa-2x text-gray-300"></i>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Monthly Compliance Data -->
    <div class="row">
        <div class="col-12">
            <div class="card shadow">
                <div class="card-header py-3">
                    <h6 class="m-0 font-weight-bold text-primary">Monthly Compliance Overview</h6>
                </div>
                <div class="card-body">
                    <?php if (empty($monthlyData)): ?>
                        <div class="text-center py-4">
                            <i class="fas fa-chart-bar fa-3x text-muted mb-3"></i>
                            <h5>No Compliance Data Available</h5>
                            <p class="text-muted">No compliance data has been recorded yet.</p>
                        </div>
                    <?php else: ?>
                        <div class="table-responsive">
                            <table class="table table-bordered" width="100%" cellspacing="0">
                                <thead>
                                    <tr>
                                        <th>Month</th>
                                        <th>Total Issues</th>
                                        <th>Resolved Issues</th>
                                        <th>Resolution Rate</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <?php foreach ($monthlyData as $data): ?>
                                        <tr>
                                            <td><strong><?= date('F Y', strtotime($data->month . '-01')) ?></strong></td>
                                            <td><?= $data->total_issues ?></td>
                                            <td><?= $data->resolved_issues ?></td>
                                            <td>
                                                <?php 
                                                $rate = $data->total_issues > 0 ? ($data->resolved_issues / $data->total_issues) * 100 : 0;
                                                $rateColor = $rate >= 80 ? 'success' : ($rate >= 60 ? 'warning' : 'danger');
                                                ?>
                                                <span class="badge badge-<?= $rateColor ?>"><?= number_format($rate, 1) ?>%</span>
                                            </td>
                                        </tr>
                                    <?php endforeach; ?>
                                </tbody>
                            </table>
                        </div>
                    <?php endif; ?>
                </div>
            </div>
        </div>
    </div>
</div>
<?= $this->endSection() ?>
