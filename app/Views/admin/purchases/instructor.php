<?= $this->extend('layout/main') ?>

<?= $this->section('content') ?>

<div class="container-fluid py-4">
    <!-- Page Header -->
    <div class="row mb-4">
        <div class="col-12">
            <div class="d-flex justify-content-between align-items-center">
                <div>
                    <h1 class="h3 fw-bold mb-0">Instructor Performance: <?= esc($instructor->name) ?></h1>
                    <p class="text-muted mb-0">Detailed sales performance for this specific instructor</p>
                </div>
                <div class="d-flex gap-2">
                    <a href="<?= base_url('admin/purchases/instructor') ?>" class="btn btn-outline-secondary">
                        <i class="fas fa-arrow-left me-2"></i>Back to All Instructors
                    </a>
                    <a href="<?= base_url('admin/purchases') ?>" class="btn btn-outline-secondary">
                        <i class="fas fa-home me-2"></i>Purchases Dashboard
                    </a>
                </div>
            </div>
        </div>
    </div>

    <!-- Instructor Information -->
    <div class="row mb-4">
        <div class="col-md-8">
            <div class="card border-0 shadow-sm">
                <div class="card-body">
                    <div class="d-flex align-items-center mb-3">
                        <div class="bg-primary bg-opacity-10 rounded-circle p-3 me-3">
                            <i class="fas fa-user-tie fa-2x text-primary"></i>
                        </div>
                        <div>
                            <h4 class="fw-bold mb-1"><?= esc($instructor->name) ?></h4>
                            <p class="text-muted mb-0">Email: <?= esc($instructor->email) ?></p>
                        </div>
                    </div>
                    <div class="row">
                        <div class="col-md-3">
                            <div class="text-center">
                                <h5 class="fw-bold text-primary"><?= number_format($totalPurchases) ?></h5>
                                <small class="text-muted">Total Sales</small>
                            </div>
                        </div>
                        <div class="col-md-3">
                            <div class="text-center">
                                <h5 class="fw-bold text-success">$<?= number_format($totalRevenue, 2) ?></h5>
                                <small class="text-muted">Total Revenue</small>
                            </div>
                        </div>
                        <div class="col-md-3">
                            <div class="text-center">
                                <h5 class="fw-bold text-info">$<?= number_format($totalRevenue / max($totalPurchases, 1), 2) ?></h5>
                                <small class="text-muted">Avg Sale</small>
                            </div>
                        </div>
                        <div class="col-md-3">
                            <div class="text-center">
                                <h5 class="fw-bold text-warning"><?= count(array_unique(array_column($purchases, 'course_title'))) ?></h5>
                                <small class="text-muted">Courses Sold</small>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        <div class="col-md-4">
            <div class="card border-0 shadow-sm">
                <div class="card-body">
                    <h6 class="fw-bold mb-3">Quick Actions</h6>
                    <div class="d-grid gap-2">
                        <a href="<?= base_url('instructor/' . $instructor->id) ?>" class="btn btn-outline-primary btn-sm">
                            <i class="fas fa-eye me-2"></i>View Profile
                        </a>
                        <a href="<?= base_url('admin/users/' . $instructor->id . '/edit') ?>" class="btn btn-outline-info btn-sm">
                            <i class="fas fa-edit me-2"></i>Edit Instructor
                        </a>
                        <button class="btn btn-outline-success btn-sm" onclick="generateInstructorReport(<?= $instructor->id ?>)">
                            <i class="fas fa-chart-bar me-2"></i>Generate Report
                        </button>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Course Performance Summary -->
    <div class="card border-0 shadow-sm mb-4">
        <div class="card-header bg-transparent border-0">
            <h5 class="fw-bold mb-0">Course Performance Summary</h5>
        </div>
        <div class="card-body">
            <?php 
            $courseStats = [];
            foreach ($purchases as $purchase) {
                $courseTitle = $purchase->course_title;
                if (!isset($courseStats[$courseTitle])) {
                    $courseStats[$courseTitle] = [
                        'sales' => 0,
                        'revenue' => 0
                    ];
                }
                $courseStats[$courseTitle]['sales']++;
                $courseStats[$courseTitle]['revenue'] += $purchase->amount_paid;
            }
            ?>
            <div class="row">
                <?php foreach ($courseStats as $courseTitle => $stats): ?>
                    <div class="col-md-4 mb-3">
                        <div class="card border">
                            <div class="card-body">
                                <h6 class="fw-bold"><?= esc($courseTitle) ?></h6>
                                <div class="row">
                                    <div class="col-6">
                                        <div class="text-center">
                                            <div class="fw-bold text-primary"><?= $stats['sales'] ?></div>
                                            <small class="text-muted">Sales</small>
                                        </div>
                                    </div>
                                    <div class="col-6">
                                        <div class="text-center">
                                            <div class="fw-bold text-success">$<?= number_format($stats['revenue'], 2) ?></div>
                                            <small class="text-muted">Revenue</small>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                <?php endforeach; ?>
            </div>
        </div>
    </div>

    <!-- Purchases Table -->
    <div class="card border-0 shadow-sm">
        <div class="card-header bg-transparent border-0">
            <h5 class="fw-bold mb-0">Instructor Purchases</h5>
        </div>
        <div class="card-body p-0">
            <?php if (!empty($purchases)): ?>
                <div class="table-responsive">
                    <table class="table table-hover mb-0">
                        <thead class="table-light">
                            <tr>
                                <th>Student</th>
                                <th>Email</th>
                                <th>Course</th>
                                <th>Amount</th>
                                <th>Payment Method</th>
                                <th>Transaction ID</th>
                                <th>Purchase Date</th>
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
                                                <small class="text-muted">Student</small>
                                            </div>
                                        </div>
                                    </td>
                                    <td>
                                        <div class="fw-semibold"><?= esc($purchase->student_email) ?></div>
                                        <small class="text-muted">Contact</small>
                                    </td>
                                    <td>
                                        <div class="fw-semibold"><?= esc($purchase->course_title) ?></div>
                                        <small class="text-muted">Course</small>
                                    </td>
                                    <td>
                                        <div class="fw-bold text-success">$<?= number_format($purchase->amount_paid, 2) ?></div>
                                        <small class="text-muted">Paid</small>
                                    </td>
                                    <td>
                                        <span class="badge bg-primary"><?= esc($purchase->payment_method) ?></span>
                                    </td>
                                    <td>
                                        <div class="fw-semibold"><?= esc($purchase->transaction_id) ?></div>
                                        <small class="text-muted">Transaction</small>
                                    </td>
                                    <td>
                                        <div class="fw-semibold"><?= date('M d, Y', strtotime($purchase->payment_date)) ?></div>
                                        <small class="text-muted"><?= date('H:i', strtotime($purchase->payment_date)) ?></small>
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
                    <p class="text-muted">No students have purchased courses from this instructor yet.</p>
                </div>
            <?php endif; ?>
        </div>
    </div>
</div>

<script>
function generateInstructorReport(instructorId) {
    // Redirect to report generation with instructor filter
    window.location.href = '<?= base_url('admin/purchases/report') ?>?report_type=instructor_performance&instructor=' + instructorId;
}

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
