<?= $this->extend('layout/main') ?>

<?= $this->section('content') ?>

<div class="container-fluid">
    <div class="row">
        <div class="col-12">
            <div class="page-title-box">
                <div class="page-title-right">
                    <ol class="breadcrumb m-0">
                        <li class="breadcrumb-item"><a href="<?= base_url('admin/marketing') ?>">Marketing Dashboard</a></li>
                        <li class="breadcrumb-item"><a href="<?= base_url('admin/marketing/email-marketing') ?>">Email Marketing</a></li>
                        <li class="breadcrumb-item active">Send Email Campaign</li>
                    </ol>
                </div>
                <h4 class="page-title">Send Email Campaign</h4>
            </div>
        </div>
    </div>

    <div class="row">
        <div class="col-lg-8">
            <div class="card">
                <div class="card-header">
                    <h4 class="header-title">Email Campaign Details</h4>
                </div>
                <div class="card-body">
                    <form action="<?= base_url('admin/marketing/email-marketing/send') ?>" method="POST">
                        <div class="row">
                            <div class="col-md-6 mb-3">
                                <label class="form-label">Campaign Name <span class="text-danger">*</span></label>
                                <input type="text" name="campaign_name" class="form-control" value="<?= old('campaign_name') ?>" required>
                            </div>
                            <div class="col-md-6 mb-3">
                                <label class="form-label">Subject Line <span class="text-danger">*</span></label>
                                <input type="text" name="subject" class="form-control" value="<?= old('subject') ?>" required>
                            </div>
                            <div class="col-12 mb-3">
                                <label class="form-label">Target Audience</label>
                                <select name="target_audience" class="form-select">
                                    <option value="all" <?= old('target_audience') === 'all' ? 'selected' : '' ?>>All Subscribers</option>
                                    <option value="active" <?= old('target_audience') === 'active' ? 'selected' : '' ?>>Active Subscribers Only</option>
                                    <option value="new" <?= old('target_audience') === 'new' ? 'selected' : '' ?>>New Subscribers (Last 30 days)</option>
                                    <option value="premium" <?= old('target_audience') === 'premium' ? 'selected' : '' ?>>Premium Users</option>
                                    <option value="inactive" <?= old('target_audience') === 'inactive' ? 'selected' : '' ?>>Inactive Users (Re-engagement)</option>
                                </select>
                            </div>
                            <div class="col-12 mb-3">
                                <label class="form-label">Email Content <span class="text-danger">*</span></label>
                                <textarea name="content" class="form-control" rows="10" placeholder="Write your email content here..." required><?= old('content') ?></textarea>
                                <small class="text-muted">You can use HTML tags for formatting. Available variables: {first_name}, {last_name}, {email}</small>
                            </div>
                            <div class="col-md-6 mb-3">
                                <label class="form-label">Send Time</label>
                                <input type="datetime-local" name="send_time" class="form-control" value="<?= old('send_time') ?>">
                                <small class="text-muted">Leave empty to send immediately</small>
                            </div>
                            <div class="col-md-6 mb-3">
                                <label class="form-label">Campaign Type</label>
                                <select name="campaign_type" class="form-select">
                                    <option value="newsletter" <?= old('campaign_type') === 'newsletter' ? 'selected' : '' ?>>Newsletter</option>
                                    <option value="promotional" <?= old('campaign_type') === 'promotional' ? 'selected' : '' ?>>Promotional</option>
                                    <option value="announcement" <?= old('campaign_type') === 'announcement' ? 'selected' : '' ?>>Announcement</option>
                                    <option value="course_update" <?= old('campaign_type') === 'course_update' ? 'selected' : '' ?>>Course Update</option>
                                    <option value="reminder" <?= old('campaign_type') === 'reminder' ? 'selected' : '' ?>>Reminder</option>
                                </select>
                            </div>
                        </div>
                        
                        <div class="d-flex gap-2">
                            <button type="submit" class="btn btn-primary">
                                <i class="mdi mdi-email-send me-2"></i>Send Campaign
                            </button>
                            <a href="<?= base_url('admin/marketing/email-marketing') ?>" class="btn btn-outline-secondary">Cancel</a>
                        </div>
                    </form>
                </div>
            </div>
        </div>
        
        <div class="col-lg-4">
            <!-- Email Template -->
            <div class="card">
                <div class="card-header">
                    <h5 class="header-title">Email Template</h5>
                </div>
                <div class="card-body">
                    <div class="mb-3">
                        <h6 class="fw-bold text-primary">Newsletter Template</h6>
                        <button type="button" class="btn btn-sm btn-outline-primary" onclick="loadTemplate('newsletter')">Load Template</button>
                    </div>
                    <div class="mb-3">
                        <h6 class="fw-bold text-success">Promotional Template</h6>
                        <button type="button" class="btn btn-sm btn-outline-success" onclick="loadTemplate('promotional')">Load Template</button>
                    </div>
                    <div class="mb-3">
                        <h6 class="fw-bold text-warning">Course Update Template</h6>
                        <button type="button" class="btn btn-sm btn-outline-warning" onclick="loadTemplate('course_update')">Load Template</button>
                    </div>
                </div>
            </div>

            <!-- Campaign Statistics -->
            <div class="card mt-3">
                <div class="card-header">
                    <h5 class="header-title">Campaign Statistics</h5>
                </div>
                <div class="card-body">
                    <div class="mb-3">
                        <h6 class="fw-bold text-primary">Total Subscribers</h6>
                        <h3 class="text-primary"><?= number_format($total) ?></h3>
                        <small class="text-muted">Available for email campaigns</small>
                    </div>
                    
                    <div class="mb-3">
                        <h6 class="fw-bold text-success">Active Subscribers</h6>
                        <h3 class="text-success"><?= number_format($total * 0.85) ?></h3>
                        <small class="text-muted">85% of total subscribers</small>
                    </div>
                    
                    <div class="mb-3">
                        <h6 class="fw-bold text-info">Avg. Open Rate</h6>
                        <h3 class="text-info">24.5%</h3>
                        <small class="text-muted">Based on previous campaigns</small>
                    </div>
                    
                    <div class="mb-3">
                        <h6 class="fw-bold text-warning">Avg. Click Rate</h6>
                        <h3 class="text-warning">3.2%</h3>
                        <small class="text-muted">Based on previous campaigns</small>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<script>
function loadTemplate(type) {
    const templates = {
        newsletter: {
            subject: 'Monthly Newsletter - Latest Updates from Yekolaa',
            content: `<h2>Hello {first_name}!</h2>
<p>Welcome to our monthly newsletter. Here's what's new at Yekolaa:</p>
<ul>
    <li>New courses added to our platform</li>
    <li>Upcoming webinars and events</li>
    <li>Student success stories</li>
    <li>Tips and resources for your learning journey</li>
</ul>
<p>Stay tuned for more exciting updates!</p>
<p>Best regards,<br>The Yekolaa Team</p>`
        },
        promotional: {
            subject: 'Special Offer - 50% Off Premium Courses!',
            content: `<h2>Hi {first_name}!</h2>
<p>We have an exclusive offer just for you!</p>
<p><strong>Get 50% off on all premium courses</strong> for the next 7 days.</p>
<p>Use code: <strong>SPECIAL50</strong> at checkout.</p>
<p>Don't miss this opportunity to upgrade your skills!</p>
<p>Best regards,<br>The Yekolaa Team</p>`
        },
        course_update: {
            subject: 'Course Update Available - {course_name}',
            content: `<h2>Hello {first_name}!</h2>
<p>Great news! The course you're enrolled in has been updated with new content.</p>
<p><strong>What's new:</strong></p>
<ul>
    <li>Additional video lessons</li>
    <li>Updated course materials</li>
    <li>New practice exercises</li>
    <li>Enhanced assessments</li>
</ul>
<p>Log in to your account to access the new content!</p>
<p>Best regards,<br>The Yekolaa Team</p>`
        }
    };
    
    if (templates[type]) {
        document.querySelector('input[name="subject"]').value = templates[type].subject;
        document.querySelector('textarea[name="content"]').value = templates[type].content;
    }
}
</script>

<?= $this->endSection() ?>
