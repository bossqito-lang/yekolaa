<?= $this->extend('layout/main') ?>

<?= $this->section('content') ?>

<div class="container-fluid py-4">
    <!-- Page Header -->
    <div class="d-flex justify-content-between align-items-center mb-4">
        <div>
            <h1 class="h3 fw-bold mb-1">Quality Metrics</h1>
            <p class="text-muted mb-0">Track and analyze platform quality performance</p>
        </div>
        <div class="d-flex gap-2">
            <a href="<?= base_url('admin/quality-assurance') ?>" class="btn btn-outline-secondary">
                <i class="fas fa-arrow-left me-2"></i>Back to QA Dashboard
            </a>
        </div>
    </div>

    <!-- Filters -->
    <div class="card border-0 shadow-sm mb-4">
        <div class="card-body">
            <form method="get" class="row g-3">
                <div class="col-md-4">
                    <label for="period" class="form-label">Time Period</label>
                    <select name="period" id="period" class="form-select">
                        <option value="week" <?= $period === 'week' ? 'selected' : '' ?>>Last Week</option>
                        <option value="month" <?= $period === 'month' ? 'selected' : '' ?>>This Month</option>
                        <option value="quarter" <?= $period === 'quarter' ? 'selected' : '' ?>>Last Quarter</option>
                    </select>
                </div>
                <div class="col-md-4">
                    <label for="category" class="form-label">Category</label>
                    <select name="category" id="category" class="form-select">
                        <option value="all" <?= $category === 'all' ? 'selected' : '' ?>>All Categories</option>
                        <option value="content" <?= $category === 'content' ? 'selected' : '' ?>>Content Quality</option>
                        <option value="video" <?= $category === 'video' ? 'selected' : '' ?>>Video Quality</option>
                        <option value="structure" <?= $category === 'structure' ? 'selected' : '' ?>>Course Structure</option>
                        <option value="accessibility" <?= $category === 'accessibility' ? 'selected' : '' ?>>Accessibility</option>
                        <option value="user_experience" <?= $category === 'user_experience' ? 'selected' : '' ?>>User Experience</option>
                    </select>
                </div>
                <div class="col-md-4">
                    <label class="form-label">&nbsp;</label>
                    <div class="d-grid">
                        <button type="submit" class="btn btn-primary">
                            <i class="fas fa-filter me-2"></i>Apply Filters
                        </button>
                    </div>
                </div>
            </form>
        </div>
    </div>

    <!-- Quality Trends Chart -->
    <div class="row mb-4">
        <div class="col-12">
            <div class="card border-0 shadow-sm">
                <div class="card-header bg-transparent border-0">
                    <h5 class="mb-0">Quality Trends (Last 6 Months)</h5>
                </div>
                <div class="card-body">
                    <canvas id="qualityTrendsChart" height="100"></canvas>
                </div>
            </div>
        </div>
    </div>

    <!-- Key Metrics -->
    <div class="row mb-4">
        <div class="col-md-3">
            <div class="card border-0 shadow-sm">
                <div class="card-body text-center">
                    <div class="bg-primary bg-opacity-10 rounded-circle d-inline-flex align-items-center justify-content-center mb-3" style="width: 60px; height: 60px;">
                        <i class="fas fa-star text-primary fa-2x"></i>
                    </div>
                    <h4 class="text-primary mb-1">
                        <?php 
                        $avgScore = array_reduce($trends, function($carry, $item) { 
                            return $carry + $item['avg_score']; 
                        }, 0) / max(count($trends), 1);
                        echo number_format($avgScore, 1);
                        ?>
                    </h4>
                    <p class="text-muted mb-0">Average Quality Score</p>
                </div>
            </div>
        </div>
        <div class="col-md-3">
            <div class="card border-0 shadow-sm">
                <div class="card-body text-center">
                    <div class="bg-success bg-opacity-10 rounded-circle d-inline-flex align-items-center justify-content-center mb-3" style="width: 60px; height: 60px;">
                        <i class="fas fa-trending-up text-success fa-2x"></i>
                    </div>
                    <h4 class="text-success mb-1">
                        <?php 
                        if (count($trends) >= 2) {
                            $recent = end($trends)['avg_score'];
                            $previous = prev($trends)['avg_score'];
                            $change = $recent - $previous;
                            echo ($change >= 0 ? '+' : '') . number_format($change, 1);
                        } else {
                            echo '0.0';
                        }
                        ?>
                    </h4>
                    <p class="text-muted mb-0">Score Change</p>
                </div>
            </div>
        </div>
        <div class="col-md-3">
            <div class="card border-0 shadow-sm">
                <div class="card-body text-center">
                    <div class="bg-info bg-opacity-10 rounded-circle d-inline-flex align-items-center justify-content-center mb-3" style="width: 60px; height: 60px;">
                        <i class="fas fa-chart-line text-info fa-2x"></i>
                    </div>
                    <h4 class="text-info mb-1"><?= count($metrics) ?></h4>
                    <p class="text-muted mb-0">Metrics Tracked</p>
                </div>
            </div>
        </div>
        <div class="col-md-3">
            <div class="card border-0 shadow-sm">
                <div class="card-body text-center">
                    <div class="bg-warning bg-opacity-10 rounded-circle d-inline-flex align-items-center justify-content-center mb-3" style="width: 60px; height: 60px;">
                        <i class="fas fa-target text-warning fa-2x"></i>
                    </div>
                    <h4 class="text-warning mb-1">
                        <?php 
                        $targetScore = 8.0;
                        $currentScore = $avgScore;
                        echo number_format(($currentScore / $targetScore) * 100, 0);
                        ?>%
                    </h4>
                    <p class="text-muted mb-0">Target Achievement</p>
                </div>
            </div>
        </div>
    </div>

    <!-- Metrics Table -->
    <div class="card border-0 shadow-sm">
        <div class="card-header bg-transparent border-0">
            <h5 class="mb-0">Quality Metrics Details</h5>
        </div>
        <div class="card-body">
            <?php if (empty($metrics)): ?>
                <div class="text-center py-5">
                    <i class="fas fa-chart-line text-muted fa-3x mb-3"></i>
                    <h5 class="text-muted">No metrics found</h5>
                    <p class="text-muted">No quality metrics match your current filters.</p>
                </div>
            <?php else: ?>
                <div class="table-responsive">
                    <table class="table table-hover">
                        <thead>
                            <tr>
                                <th>Metric Name</th>
                                <th>Category</th>
                                <th>Value</th>
                                <th>Type</th>
                                <th>Period</th>
                                <th>Recorded At</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php foreach ($metrics as $metric): ?>
                                <tr>
                                    <td>
                                        <h6 class="mb-1"><?= esc($metric->metric_name) ?></h6>
                                    </td>
                                    <td>
                                        <span class="badge bg-secondary"><?= ucfirst($metric->category) ?></span>
                                    </td>
                                    <td>
                                        <div class="d-flex align-items-center">
                                            <div class="me-2">
                                                <strong><?= number_format($metric->metric_value, 2) ?></strong>
                                            </div>
                                            <?php if ($metric->metric_type === 'percentage'): ?>
                                                <div class="progress flex-grow-1" style="height: 6px;">
                                                    <div class="progress-bar bg-primary" style="width: <?= $metric->metric_value ?>%"></div>
                                                </div>
                                            <?php endif; ?>
                                        </div>
                                    </td>
                                    <td>
                                        <span class="badge bg-info"><?= ucfirst($metric->metric_type) ?></span>
                                    </td>
                                    <td>
                                        <span class="text-muted"><?= ucfirst($metric->period) ?></span>
                                    </td>
                                    <td>
                                        <small class="text-muted">
                                            <?= date('M j, Y H:i', strtotime($metric->recorded_at)) ?>
                                        </small>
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

<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
<script>
document.addEventListener('DOMContentLoaded', function() {
    const ctx = document.getElementById('qualityTrendsChart').getContext('2d');
    
    const trends = <?= json_encode($trends) ?>;
    const labels = trends.map(item => item.month);
    const data = trends.map(item => item.avg_score);
    
    new Chart(ctx, {
        type: 'line',
        data: {
            labels: labels,
            datasets: [{
                label: 'Average Quality Score',
                data: data,
                borderColor: 'rgb(75, 192, 192)',
                backgroundColor: 'rgba(75, 192, 192, 0.2)',
                tension: 0.1,
                fill: true
            }]
        },
        options: {
            responsive: true,
            maintainAspectRatio: false,
            scales: {
                y: {
                    beginAtZero: true,
                    max: 10,
                    ticks: {
                        stepSize: 2
                    }
                }
            },
            plugins: {
                legend: {
                    display: true,
                    position: 'top'
                }
            }
        }
    });
});
</script>

<?= $this->endSection() ?>
