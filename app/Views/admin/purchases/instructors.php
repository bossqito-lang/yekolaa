<?= $this->extend('layout/main') ?>

<?= $this->section('content') ?>

<div class="container-fluid py-4">
    <!-- Page Header -->
    <div class="row mb-4">
        <div class="col-12">
            <div class="d-flex justify-content-between align-items-center">
                <div>
                    <h1 class="h3 fw-bold mb-0">Instructor Sales Performance</h1>
                    <p class="text-muted mb-0">Detailed analytics and performance metrics for all instructors</p>
                </div>
                <div class="d-flex gap-2">
                    <button class="btn btn-primary" data-bs-toggle="modal" data-bs-target="#instructorReportModal">
                        <i class="fas fa-chart-bar me-2"></i>Generate Instructor Report
                    </button>
                    <a href="<?= base_url('admin/purchases') ?>" class="btn btn-outline-secondary">
                        <i class="fas fa-arrow-left me-2"></i>Back to Purchases
                    </a>
                </div>
            </div>
        </div>
    </div>

    <!-- Overall Statistics -->
    <div class="row mb-4">
        <div class="col-md-3 mb-3">
            <div class="card border-0 shadow-sm">
                <div class="card-body">
                    <div class="d-flex align-items-center">
                        <div class="bg-primary bg-opacity-10 rounded-circle p-3 me-3">
                            <i class="fas fa-users fa-2x text-primary"></i>
                        </div>
                        <div>
                            <h4 class="fw-bold mb-1"><?= count($instructors) ?></h4>
                            <p class="text-muted mb-0">Total Instructors</p>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        <div class="col-md-3 mb-3">
            <div class="card border-0 shadow-sm">
                <div class="card-body">
                    <div class="d-flex align-items-center">
                        <div class="bg-success bg-opacity-10 rounded-circle p-3 me-3">
                            <i class="fas fa-dollar-sign fa-2x text-success"></i>
                        </div>
                        <div>
                            <h4 class="fw-bold mb-1">$<?= number_format(array_sum(array_column($instructors, 'total_revenue')), 2) ?></h4>
                            <p class="text-muted mb-0">Total Revenue</p>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        <div class="col-md-3 mb-3">
            <div class="card border-0 shadow-sm">
                <div class="card-body">
                    <div class="d-flex align-items-center">
                        <div class="bg-info bg-opacity-10 rounded-circle p-3 me-3">
                            <i class="fas fa-shopping-cart fa-2x text-info"></i>
                        </div>
                        <div>
                            <h4 class="fw-bold mb-1"><?= number_format(array_sum(array_column($instructors, 'total_purchases'))) ?></h4>
                            <p class="text-muted mb-0">Total Sales</p>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        <div class="col-md-3 mb-3">
            <div class="card border-0 shadow-sm">
                <div class="card-body">
                    <div class="d-flex align-items-center">
                        <div class="bg-warning bg-opacity-10 rounded-circle p-3 me-3">
                            <i class="fas fa-chart-line fa-2x text-warning"></i>
                        </div>
                        <div>
                            <h4 class="fw-bold mb-1">$<?= number_format(array_sum(array_column($instructors, 'total_revenue')) / max(count($instructors), 1), 2) ?></h4>
                            <p class="text-muted mb-0">Avg Revenue/Instructor</p>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Instructor Performance Table -->
    <div class="card border-0 shadow-sm">
        <div class="card-header bg-transparent border-0">
            <h5 class="fw-bold mb-0">Instructor Sales Performance</h5>
        </div>
        <div class="card-body p-0">
            <?php if (!empty($instructors)): ?>
                <div class="table-responsive">
                    <table class="table table-hover mb-0">
                        <thead class="table-light">
                            <tr>
                                <th>Instructor</th>
                                <th>Email</th>
                                <th>Sales</th>
                                <th>Revenue</th>
                                <th>Avg Sale</th>
                                <th>Performance</th>
                                <th>Ranking</th>
                                <th>Actions</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php 
                            $totalRevenue = array_sum(array_column($instructors, 'total_revenue'));
                            $totalSales = array_sum(array_column($instructors, 'total_purchases'));
                            ?>
                            <?php foreach ($instructors as $index => $instructor): ?>
                                <?php 
                                $revenuePercentage = $totalRevenue > 0 ? ($instructor->total_revenue / $totalRevenue) * 100 : 0;
                                $salesPercentage = $totalSales > 0 ? ($instructor->total_purchases / $totalSales) * 100 : 0;
                                $avgSale = $instructor->total_purchases > 0 ? $instructor->total_revenue / $instructor->total_purchases : 0;
                                ?>
                                <tr>
                                    <td>
                                        <div class="d-flex align-items-center">
                                            <div class="bg-primary bg-opacity-10 rounded-circle p-2 me-3">
                                                <i class="fas fa-user-tie text-primary"></i>
                                            </div>
                                            <div>
                                                <div class="fw-semibold"><?= esc($instructor->name) ?></div>
                                                <small class="text-muted">ID: <?= $instructor->id ?></small>
                                            </div>
                                        </div>
                                    </td>
                                    <td>
                                        <div class="fw-semibold"><?= esc($instructor->email) ?></div>
                                        <small class="text-muted">Contact</small>
                                    </td>
                                    <td>
                                        <div class="fw-bold"><?= number_format($instructor->total_purchases) ?></div>
                                        <div class="progress" style="height: 4px; width: 60px;">
                                            <div class="progress-bar bg-info" style="width: <?= min($salesPercentage, 100) ?>%"></div>
                                        </div>
                                        <small class="text-muted"><?= number_format($salesPercentage, 1) ?>% of total</small>
                                    </td>
                                    <td>
                                        <div class="fw-bold text-success">$<?= number_format($instructor->total_revenue, 2) ?></div>
                                        <div class="progress" style="height: 4px; width: 60px;">
                                            <div class="progress-bar bg-success" style="width: <?= min($revenuePercentage, 100) ?>%"></div>
                                        </div>
                                        <small class="text-muted"><?= number_format($revenuePercentage, 1) ?>% of total</small>
                                    </td>
                                    <td>
                                        <div class="fw-semibold">$<?= number_format($avgSale, 2) ?></div>
                                        <small class="text-muted">Per sale</small>
                                    </td>
                                    <td>
                                        <?php
                                        $performance = 'Low';
                                        $performanceClass = 'bg-danger';
                                        if ($revenuePercentage >= 15) {
                                            $performance = 'High';
                                            $performanceClass = 'bg-success';
                                        } elseif ($revenuePercentage >= 8) {
                                            $performance = 'Medium';
                                            $performanceClass = 'bg-warning';
                                        }
                                        ?>
                                        <span class="badge <?= $performanceClass ?>"><?= $performance ?></span>
                                        <br><small class="text-muted">Performance</small>
                                    </td>
                                    <td>
                                        <?php
                                        $ranking = $index + 1;
                                        $rankingClass = 'bg-secondary';
                                        if ($ranking == 1) $rankingClass = 'bg-warning';
                                        elseif ($ranking == 2) $rankingClass = 'bg-secondary';
                                        elseif ($ranking == 3) $rankingClass = 'bg-danger';
                                        ?>
                                        <span class="badge <?= $rankingClass ?>">#<?= $ranking ?></span>
                                        <br><small class="text-muted">Rank</small>
                                    </td>
                                    <td>
                                        <div class="btn-group" role="group">
                                            <a href="<?= base_url('admin/purchases/instructor/' . $instructor->id) ?>" 
                                               class="btn btn-sm btn-outline-primary" title="View Details">
                                                <i class="fas fa-eye"></i>
                                            </a>
                                            <a href="<?= base_url('instructor/' . $instructor->id) ?>" 
                                               class="btn btn-sm btn-outline-info" title="View Profile">
                                                <i class="fas fa-external-link-alt"></i>
                                            </a>
                                            <button class="btn btn-sm btn-outline-success" 
                                                    onclick="generateInstructorReport(<?= $instructor->id ?>)" 
                                                    title="Generate Report">
                                                <i class="fas fa-chart-bar"></i>
                                            </button>
                                        </div>
                                    </td>
                                </tr>
                            <?php endforeach; ?>
                        </tbody>
                    </table>
                </div>
            <?php else: ?>
                <div class="text-center py-5">
                    <i class="fas fa-chart-bar fa-3x text-muted mb-3"></i>
                    <h5 class="text-muted mb-2">No instructor data found</h5>
                    <p class="text-muted">No instructors have sales data available.</p>
                </div>
            <?php endif; ?>
        </div>
    </div>
</div>

<script>
function generateInstructorReport(instructorId) {
    // Pre-fill the modal with instructor-specific data
    document.querySelector('select[name="instructor"]').value = instructorId;
    document.getElementById('instructorReportModal').modal('show');
}
</script>

<?= $this->endSection() ?>
