<?= $this->extend('layout/main') ?>

<?= $this->section('content') ?>

<div class="container-fluid py-4">
    <!-- Page Header -->
    <div class="row mb-4">
        <div class="col-12">
            <div class="d-flex justify-content-between align-items-center">
                <div>
                    <h1 class="h3 fw-bold mb-0">Purchase Management</h1>
                    <p class="text-muted mb-0">View and manage all paid course enrollments</p>
                </div>
                <div class="d-flex gap-2">
                    <a href="<?= base_url('admin/purchases/course') ?>" class="btn btn-outline-primary">
                        <i class="fas fa-graduation-cap me-2"></i>Course Performance
                    </a>
                    <a href="<?= base_url('admin/purchases/instructor') ?>" class="btn btn-outline-primary">
                        <i class="fas fa-user-tie me-2"></i>Instructor Performance
                    </a>
                    <button class="btn btn-primary" data-bs-toggle="modal" data-bs-target="#reportModal">
                        <i class="fas fa-chart-bar me-2"></i>Generate Report
                    </button>
                    <a href="<?= base_url('admin/purchases/statement') ?>" class="btn btn-outline-secondary">
                        <i class="fas fa-file-invoice me-2"></i>View Statement
                    </a>
                </div>
            </div>
        </div>
    </div>

    <!-- Statistics Cards -->
    <div class="row mb-4">
        <div class="col-md-4 mb-3">
            <div class="card border-0 shadow-sm">
                <div class="card-body">
                    <div class="d-flex align-items-center">
                        <div class="bg-primary bg-opacity-10 rounded-circle p-3 me-3">
                            <i class="fas fa-dollar-sign fa-2x text-primary"></i>
                        </div>
                        <div>
                            <h4 class="fw-bold mb-1">$<?= number_format($stats['total_revenue'], 2) ?></h4>
                            <p class="text-muted mb-0">Total Revenue</p>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        <div class="col-md-4 mb-3">
            <div class="card border-0 shadow-sm">
                <div class="card-body">
                    <div class="d-flex align-items-center">
                        <div class="bg-success bg-opacity-10 rounded-circle p-3 me-3">
                            <i class="fas fa-shopping-cart fa-2x text-success"></i>
                        </div>
                        <div>
                            <h4 class="fw-bold mb-1"><?= number_format($stats['total_purchases']) ?></h4>
                            <p class="text-muted mb-0">Total Purchases</p>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        <div class="col-md-4 mb-3">
            <div class="card border-0 shadow-sm">
                <div class="card-body">
                    <div class="d-flex align-items-center">
                        <div class="bg-info bg-opacity-10 rounded-circle p-3 me-3">
                            <i class="fas fa-calendar-alt fa-2x text-info"></i>
                        </div>
                        <div>
                            <h4 class="fw-bold mb-1">$<?= number_format($stats['this_month_revenue'], 2) ?></h4>
                            <p class="text-muted mb-0">This Month Revenue</p>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Filters -->
    <div class="card border-0 shadow-sm mb-4">
        <div class="card-body">
            <form method="GET" action="<?= base_url('admin/purchases') ?>" class="row g-3">
                <div class="col-md-3">
                    <label class="form-label">Instructor</label>
                    <select name="instructor" class="form-select">
                        <option value="">All Instructors</option>
                        <?php foreach ($instructors as $instructor): ?>
                            <option value="<?= $instructor->id ?>" <?= $filters['instructor'] == $instructor->id ? 'selected' : '' ?>>
                                <?= esc($instructor->name) ?>
                            </option>
                        <?php endforeach; ?>
                    </select>
                </div>
                <div class="col-md-3">
                    <label class="form-label">Course</label>
                    <select name="course" class="form-select">
                        <option value="">All Courses</option>
                        <?php foreach ($courses as $course): ?>
                            <option value="<?= $course->id ?>" <?= $filters['course'] == $course->id ? 'selected' : '' ?>>
                                <?= esc($course->title) ?>
                            </option>
                        <?php endforeach; ?>
                    </select>
                </div>
                <div class="col-md-2">
                    <label class="form-label">Date From</label>
                    <input type="date" name="date_from" class="form-control" value="<?= $filters['date_from'] ?>">
                </div>
                <div class="col-md-2">
                    <label class="form-label">Date To</label>
                    <input type="date" name="date_to" class="form-control" value="<?= $filters['date_to'] ?>">
                </div>
                <div class="col-md-2">
                    <label class="form-label">Status</label>
                    <select name="status" class="form-select">
                        <option value="">All Status</option>
                        <option value="active" <?= $filters['status'] == 'active' ? 'selected' : '' ?>>Active</option>
                        <option value="completed" <?= $filters['status'] == 'completed' ? 'selected' : '' ?>>Completed</option>
                        <option value="cancelled" <?= $filters['status'] == 'cancelled' ? 'selected' : '' ?>>Cancelled</option>
                    </select>
                </div>
                <div class="col-12">
                    <button type="submit" class="btn btn-primary me-2">
                        <i class="fas fa-filter me-2"></i>Apply Filters
                    </button>
                    <a href="<?= base_url('admin/purchases') ?>" class="btn btn-outline-secondary">
                        <i class="fas fa-times me-2"></i>Clear Filters
                    </a>
                </div>
            </form>
        </div>
    </div>

    <!-- Purchases Table -->
    <div class="card border-0 shadow-sm">
        <div class="card-header bg-transparent border-0">
            <h5 class="fw-bold mb-0">Paid Enrollments</h5>
        </div>
        <div class="card-body p-0">
            <?php if (!empty($purchases)): ?>
                <div class="table-responsive">
                    <table class="table table-hover mb-0">
                        <thead class="table-light">
                            <tr>
                                <th>Student</th>
                                <th>Course</th>
                                <th>Instructor</th>
                                <th>Amount</th>
                                <th>Payment Method</th>
                                <th>Date</th>
                                <th>Status</th>
                                <th>Actions</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php foreach ($purchases as $purchase): ?>
                                <tr>
                                    <td>
                                        <div class="d-flex align-items-center">
                                            <div class="bg-primary bg-opacity-10 rounded-circle p-2 me-3">
                                                <i class="fas fa-user text-primary"></i>
                                            </div>
                                            <div>
                                                <div class="fw-semibold"><?= esc($purchase->student_name) ?></div>
                                                <small class="text-muted"><?= esc($purchase->student_email) ?></small>
                                            </div>
                                        </div>
                                    </td>
                                    <td>
                                        <div class="fw-semibold"><?= esc($purchase->course_title) ?></div>
                                        <small class="text-muted">ID: <?= $purchase->course_id ?></small>
                                    </td>
                                    <td>
                                        <div class="fw-semibold"><?= esc($purchase->instructor_name) ?></div>
                                        <a href="<?= base_url('admin/purchases/instructor/' . $purchase->instructor_id) ?>" class="text-decoration-none">
                                            <small class="text-primary">View Instructor</small>
                                        </a>
                                    </td>
                                    <td>
                                        <div class="fw-bold text-success">$<?= number_format($purchase->amount_paid, 2) ?></div>
                                        <small class="text-muted"><?= $purchase->payment_method ?></small>
                                    </td>
                                    <td>
                                        <span class="badge bg-primary"><?= esc($purchase->payment_method) ?></span>
                                        <?php if ($purchase->transaction_id): ?>
                                            <br><small class="text-muted"><?= esc($purchase->transaction_id) ?></small>
                                        <?php endif; ?>
                                    </td>
                                    <td>
                                        <div class="fw-semibold"><?= date('M d, Y', strtotime($purchase->payment_date)) ?></div>
                                        <small class="text-muted"><?= date('H:i', strtotime($purchase->payment_date)) ?></small>
                                    </td>
                                    <td>
                                        <?php
                                        $statusClass = 'bg-success';
                                        $statusText = 'Active';
                                        if ($purchase->status == 'completed') {
                                            $statusClass = 'bg-info';
                                            $statusText = 'Completed';
                                        } elseif ($purchase->status == 'cancelled') {
                                            $statusClass = 'bg-danger';
                                            $statusText = 'Cancelled';
                                        }
                                        ?>
                                        <span class="badge <?= $statusClass ?>"><?= $statusText ?></span>
                                    </td>
                                    <td>
                                        <div class="btn-group" role="group">
                                            <a href="<?= base_url('admin/purchases/invoice/' . $purchase->id) ?>" 
                                               class="btn btn-sm btn-outline-primary" title="Download Invoice">
                                                <i class="fas fa-download"></i>
                                            </a>
                                            <button class="btn btn-sm btn-outline-success" 
                                                    onclick="sendPurchaseEmail(<?= $purchase->id ?>)" 
                                                    title="Send Email">
                                                <i class="fas fa-envelope"></i>
                                            </button>
                                            <a href="<?= base_url('admin/purchases/course/' . $purchase->course_id) ?>" 
                                               class="btn btn-sm btn-outline-info" title="View Course">
                                                <i class="fas fa-eye"></i>
                                            </a>
                                        </div>
                                    </td>
                                </tr>
                            <?php endforeach; ?>
                        </tbody>
                    </table>
                </div>
            <?php else: ?>
                <div class="text-center py-5">
                    <i class="fas fa-shopping-cart fa-3x text-muted mb-3"></i>
                    <h5 class="text-muted mb-2">No purchases found</h5>
                    <p class="text-muted">No paid enrollments match your current filters.</p>
                </div>
            <?php endif; ?>
        </div>
    </div>
</div>

<!-- Report Generation Modal -->
<div class="modal fade" id="reportModal" tabindex="-1">
    <div class="modal-dialog modal-lg">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title">Generate Purchase Report</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <form action="<?= base_url('admin/purchases/report') ?>" method="POST">
                <div class="modal-body">
                    <div class="row">
                        <div class="col-md-6 mb-3">
                            <label class="form-label">Report Type</label>
                            <select name="report_type" class="form-select" required>
                                <option value="">Select Report Type</option>
                                <option value="sales_summary">Sales Summary</option>
                                <option value="instructor_performance">Instructor Performance</option>
                                <option value="course_performance">Course Performance</option>
                                <option value="detailed">Detailed Report</option>
                            </select>
                        </div>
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
                        <div class="col-12 mb-3">
                            <label class="form-label">Instructor (Optional)</label>
                            <select name="instructor" class="form-select">
                                <option value="">All Instructors</option>
                                <?php foreach ($instructors as $instructor): ?>
                                    <option value="<?= $instructor->id ?>"><?= esc($instructor->name) ?></option>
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
function sendPurchaseEmail(enrollmentId) {
    if (confirm('Send purchase confirmation email to the student?')) {
        fetch('<?= base_url('admin/purchases/email/') ?>' + enrollmentId, {
            method: 'POST',
            headers: {
                'Content-Type': 'application/json',
                'X-Requested-With': 'XMLHttpRequest'
            }
        })
        .then(response => response.json())
        .then(data => {
            if (data.success) {
                alert('Email sent successfully!');
            } else {
                alert('Failed to send email: ' + data.error);
            }
        })
        .catch(error => {
            console.error('Error:', error);
            alert('Failed to send email');
        });
    }
}
</script>

<?= $this->endSection() ?>
