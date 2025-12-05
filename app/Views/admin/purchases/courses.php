<?= $this->extend('layout/main') ?>

<?= $this->section('content') ?>

<div class="container-fluid py-4">
    <!-- Page Header -->
    <div class="row mb-4">
        <div class="col-12">
            <div class="d-flex justify-content-between align-items-center">
                <div>
                    <h1 class="h3 fw-bold mb-0">Course Sales Performance</h1>
                    <p class="text-muted mb-0">Detailed analytics and performance metrics for all courses</p>
                </div>
                <div class="d-flex gap-2">
                    <button class="btn btn-primary" data-bs-toggle="modal" data-bs-target="#courseReportModal">
                        <i class="fas fa-chart-bar me-2"></i>Generate Course Report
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
                            <i class="fas fa-book fa-2x text-primary"></i>
                        </div>
                        <div>
                            <h4 class="fw-bold mb-1"><?= count($courses) ?></h4>
                            <p class="text-muted mb-0">Total Courses</p>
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
                            <h4 class="fw-bold mb-1">$<?= number_format(array_sum(array_column($courses, 'total_revenue')), 2) ?></h4>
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
                            <h4 class="fw-bold mb-1"><?= number_format(array_sum(array_column($courses, 'total_purchases'))) ?></h4>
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
                            <h4 class="fw-bold mb-1">$<?= number_format(array_sum(array_column($courses, 'total_revenue')) / max(count($courses), 1), 2) ?></h4>
                            <p class="text-muted mb-0">Avg Revenue/Course</p>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Course Performance Table -->
    <div class="card border-0 shadow-sm">
        <div class="card-header bg-transparent border-0">
            <h5 class="fw-bold mb-0">Course Sales Performance</h5>
        </div>
        <div class="card-body p-0">
            <?php if (!empty($courses)): ?>
                <div class="table-responsive">
                    <table class="table table-hover mb-0">
                        <thead class="table-light">
                            <tr>
                                <th>Course</th>
                                <th>Instructor</th>
                                <th>Price</th>
                                <th>Sales</th>
                                <th>Revenue</th>
                                <th>Avg Sale</th>
                                <th>Performance</th>
                                <th>Actions</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php 
                            $totalRevenue = array_sum(array_column($courses, 'total_revenue'));
                            $totalSales = array_sum(array_column($courses, 'total_purchases'));
                            ?>
                            <?php foreach ($courses as $course): ?>
                                <?php 
                                $revenuePercentage = $totalRevenue > 0 ? ($course->total_revenue / $totalRevenue) * 100 : 0;
                                $salesPercentage = $totalSales > 0 ? ($course->total_purchases / $totalSales) * 100 : 0;
                                $avgSale = $course->total_purchases > 0 ? $course->total_revenue / $course->total_purchases : 0;
                                ?>
                                <tr>
                                    <td>
                                        <div class="d-flex align-items-center">
                                            <div class="bg-primary bg-opacity-10 rounded-circle p-2 me-3">
                                                <i class="fas fa-graduation-cap text-primary"></i>
                                            </div>
                                            <div>
                                                <div class="fw-semibold"><?= esc($course->title) ?></div>
                                                <small class="text-muted">ID: <?= $course->id ?></small>
                                            </div>
                                        </div>
                                    </td>
                                    <td>
                                        <div class="fw-semibold"><?= esc($course->instructor_name) ?></div>
                                        <a href="<?= base_url('admin/purchases/instructor/' . $course->instructor_id ?? '') ?>" class="text-decoration-none">
                                            <small class="text-primary">View Instructor</small>
                                        </a>
                                    </td>
                                    <td>
                                        <div class="fw-bold">$<?= number_format($course->price, 2) ?></div>
                                        <small class="text-muted">List Price</small>
                                    </td>
                                    <td>
                                        <div class="fw-bold"><?= number_format($course->total_purchases) ?></div>
                                        <div class="progress" style="height: 4px; width: 60px;">
                                            <div class="progress-bar bg-info" style="width: <?= min($salesPercentage, 100) ?>%"></div>
                                        </div>
                                        <small class="text-muted"><?= number_format($salesPercentage, 1) ?>% of total</small>
                                    </td>
                                    <td>
                                        <div class="fw-bold text-success">$<?= number_format($course->total_revenue, 2) ?></div>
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
                                        if ($revenuePercentage >= 10) {
                                            $performance = 'High';
                                            $performanceClass = 'bg-success';
                                        } elseif ($revenuePercentage >= 5) {
                                            $performance = 'Medium';
                                            $performanceClass = 'bg-warning';
                                        }
                                        ?>
                                        <span class="badge <?= $performanceClass ?>"><?= $performance ?></span>
                                        <br><small class="text-muted">Performance</small>
                                    </td>
                                    <td>
                                        <div class="btn-group" role="group">
                                            <a href="<?= base_url('admin/purchases/course/' . $course->id) ?>" 
                                               class="btn btn-sm btn-outline-primary" title="View Details">
                                                <i class="fas fa-eye"></i>
                                            </a>
                                            <a href="<?= base_url('admin/courses/' . $course->id . '/view') ?>" 
                                               class="btn btn-sm btn-outline-info" title="View Course">
                                                <i class="fas fa-external-link-alt"></i>
                                            </a>
                                            <button class="btn btn-sm btn-outline-success" 
                                                    onclick="generateCourseReport(<?= $course->id ?>)" 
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
                    <h5 class="text-muted mb-2">No course data found</h5>
                    <p class="text-muted">No courses have sales data available.</p>
                </div>
            <?php endif; ?>
        </div>
    </div>

    <!-- Performance Charts -->
    <div class="row mt-4">
        <div class="col-md-6 mb-4">
            <div class="card border-0 shadow-sm">
                <div class="card-header bg-transparent border-0">
                    <h6 class="fw-bold mb-0">Top Performing Courses</h6>
                </div>
                <div class="card-body">
                    <?php 
                    $topCourses = array_slice($courses, 0, 5);
                    if (!empty($topCourses)):
                    ?>
                        <?php foreach ($topCourses as $index => $course): ?>
                            <div class="d-flex justify-content-between align-items-center mb-3">
                                <div class="d-flex align-items-center">
                                    <span class="badge bg-primary me-2">#<?= $index + 1 ?></span>
                                    <div>
                                        <div class="fw-semibold"><?= esc(substr($course->title, 0, 30)) ?>...</div>
                                        <small class="text-muted"><?= esc($course->instructor_name) ?></small>
                                    </div>
                                </div>
                                <div class="text-end">
                                    <div class="fw-bold text-success">$<?= number_format($course->total_revenue, 2) ?></div>
                                    <small class="text-muted"><?= number_format($course->total_purchases) ?> sales</small>
                                </div>
                            </div>
                        <?php endforeach; ?>
                    <?php else: ?>
                        <p class="text-muted text-center">No data available</p>
                    <?php endif; ?>
                </div>
            </div>
        </div>
        <div class="col-md-6 mb-4">
            <div class="card border-0 shadow-sm">
                <div class="card-header bg-transparent border-0">
                    <h6 class="fw-bold mb-0">Revenue Distribution</h6>
                </div>
                <div class="card-body">
                    <?php 
                    $topRevenueCourses = array_slice($courses, 0, 5);
                    if (!empty($topRevenueCourses)):
                    ?>
                        <?php foreach ($topRevenueCourses as $course): ?>
                            <?php $percentage = $totalRevenue > 0 ? ($course->total_revenue / $totalRevenue) * 100 : 0; ?>
                            <div class="mb-3">
                                <div class="d-flex justify-content-between mb-1">
                                    <small class="fw-semibold"><?= esc(substr($course->title, 0, 25)) ?>...</small>
                                    <small class="text-muted"><?= number_format($percentage, 1) ?>%</small>
                                </div>
                                <div class="progress" style="height: 8px;">
                                    <div class="progress-bar bg-primary" style="width: <?= $percentage ?>%"></div>
                                </div>
                            </div>
                        <?php endforeach; ?>
                    <?php else: ?>
                        <p class="text-muted text-center">No data available</p>
                    <?php endif; ?>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Course Report Modal -->
<div class="modal fade" id="courseReportModal" tabindex="-1">
    <div class="modal-dialog modal-lg">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title">Generate Course Performance Report</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <form action="<?= base_url('admin/purchases/report') ?>" method="POST">
                <input type="hidden" name="report_type" value="course_performance">
                <div class="modal-body">
                    <div class="row">
                        <div class="col-md-6 mb-3">
                            <label class="form-label">Format</label>
                            <select name="format" class="form-select">
                                <option value="pdf">PDF</option>
                                <option value="excel">Excel (CSV)</option>
                            </select>
                        </div>
                        <div class="col-md-6 mb-3">
                            <label class="form-label">Date From</label>
                            <input type="date" name="date_from" class="form-control" required>
                        </div>
                        <div class="col-md-6 mb-3">
                            <label class="form-label">Date To</label>
                            <input type="date" name="date_to" class="form-control" required>
                        </div>
                        <div class="col-md-6 mb-3">
                            <label class="form-label">Course (Optional)</label>
                            <select name="course" class="form-select">
                                <option value="">All Courses</option>
                                <?php foreach ($courses as $course): ?>
                                    <option value="<?= $course->id ?>"><?= esc($course->title) ?></option>
                                <?php endforeach; ?>
                            </select>
                        </div>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
                    <button type="submit" class="btn btn-primary">
                        <i class="fas fa-download me-2"></i>Generate Report
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>

<script>
function generateCourseReport(courseId) {
    // Pre-fill the modal with course-specific data
    document.querySelector('select[name="course"]').value = courseId;
    document.getElementById('courseReportModal').modal('show');
}
</script>

<?= $this->endSection() ?>
