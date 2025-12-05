<?= $this->extend('layout/main') ?>

<?= $this->section('content') ?>

<div class="container-fluid py-4">
    <!-- Lesson Header -->
    <div class="row mb-4">
        <div class="col-lg-8">
            <div class="d-flex align-items-center mb-3">
                <a href="<?= base_url('student/course/' . $lesson->course_id) ?>" class="btn btn-outline-secondary btn-sm me-3">
                    <i class="fas fa-arrow-left me-1"></i>Back to Course
                </a>
                <button class="btn btn-outline-primary btn-sm me-3" onclick="shareCourseFromLesson()" title="Share this course">
                    <i class="fas fa-share me-1"></i>Share Course
                </button>
                <h1 class="h3 fw-bold mb-0"><?= esc($lesson->title) ?></h1>
            </div>
            <p class="text-muted mb-0">Course: <?= esc($lesson->course_title) ?></p>
        </div>
        <div class="col-lg-4">
            <div class="card border-0 shadow-sm">
                <div class="card-body text-center">
                    <div class="row">
                        <div class="col-6">
                            <div class="fw-bold"><?= $lesson->duration ?? '10 min' ?></div>
                            <small class="text-muted">Duration</small>
                        </div>
                        <div class="col-6">
                            <div class="fw-bold"><?= $lesson->lesson_order ?? 1 ?></div>
                            <small class="text-muted">Lesson</small>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <div class="row">
        <!-- Main Content Area -->
        <div class="col-lg-8">
            <!-- Video Player Section -->
            <div class="card border-0 shadow-sm mb-4">
                <div class="card-body p-0">
                    <?php if (!empty($lesson->video_url)): ?>
                        <div class="ratio ratio-16x9">
                            <video controls class="w-100 h-100" style="object-fit: cover;">
                                <source src="<?= esc($lesson->video_url) ?>" type="video/mp4">
                                <source src="<?= esc($lesson->video_url) ?>" type="video/webm">
                                <source src="<?= esc($lesson->video_url) ?>" type="video/ogg">
                                Your browser does not support the video tag.
                            </video>
                        </div>
                    <?php else: ?>
                        <div class="ratio ratio-16x9 bg-light d-flex align-items-center justify-content-center">
                            <div class="text-center">
                                <i class="fas fa-play-circle fa-3x text-muted mb-3"></i>
                                <h6 class="text-muted">Video content will be available here</h6>
                            </div>
                        </div>
                    <?php endif; ?>
                </div>
            </div>

            <!-- Lesson Navigation Tabs -->
            <div class="card border-0 shadow-sm mb-4">
                <div class="card-header bg-transparent border-0 p-0">
                    <ul class="nav nav-tabs" id="lessonTabs" role="tablist">
                        <li class="nav-item" role="presentation">
                            <button class="nav-link active" id="overview-tab" data-bs-toggle="tab" data-bs-target="#overview" type="button" role="tab">
                                <i class="fas fa-info-circle me-2"></i>Overview
                            </button>
                        </li>
                        <li class="nav-item" role="presentation">
                            <button class="nav-link" id="qa-tab" data-bs-toggle="tab" data-bs-target="#qa" type="button" role="tab">
                                <i class="fas fa-question-circle me-2"></i>Q&A
                            </button>
                        </li>
                        <li class="nav-item" role="presentation">
                            <button class="nav-link" id="notes-tab" data-bs-toggle="tab" data-bs-target="#notes" type="button" role="tab">
                                <i class="fas fa-sticky-note me-2"></i>Notes
                            </button>
                        </li>
                        <li class="nav-item" role="presentation">
                            <button class="nav-link" id="announcements-tab" data-bs-toggle="tab" data-bs-target="#announcements" type="button" role="tab">
                                <i class="fas fa-bullhorn me-2"></i>Announcements
                            </button>
                        </li>
                        <li class="nav-item" role="presentation">
                            <button class="nav-link" id="reviews-tab" data-bs-toggle="tab" data-bs-target="#reviews" type="button" role="tab">
                                <i class="fas fa-star me-2"></i>Reviews
                            </button>
                        </li>
                        <li class="nav-item" role="presentation">
                            <button class="nav-link" id="tools-tab" data-bs-toggle="tab" data-bs-target="#tools" type="button" role="tab">
                                <i class="fas fa-tools me-2"></i>Learning Tools
                            </button>
                        </li>
                    </ul>
                </div>
                <div class="card-body">
                    <div class="tab-content" id="lessonTabContent">
                        <!-- Overview Tab -->
                        <div class="tab-pane fade show active" id="overview" role="tabpanel">
                            <div class="lesson-overview">
                                <h5 class="fw-bold mb-3">Lesson Overview</h5>
                                <p class="text-muted mb-4"><?= esc($lesson->description ?? 'No description available for this lesson.') ?></p>
                                
                                <?php if (!empty($lesson->content)): ?>
                                    <div class="lesson-content mb-4">
                                        <h6 class="fw-bold mb-3">What you'll learn in this lesson:</h6>
                                        <div class="content-html">
                                            <?= $lesson->content ?>
                                        </div>
                                    </div>
                                <?php endif; ?>

                                <?php if (!empty($lesson->resources)): ?>
                                    <div class="resources-section">
                                        <h6 class="fw-bold mb-3">Resources</h6>
                                        <div class="list-group">
                                            <?php foreach (json_decode($lesson->resources) as $resource): ?>
                                                <a href="<?= esc($resource->url) ?>" class="list-group-item list-group-item-action" target="_blank">
                                                    <i class="fas fa-download me-2"></i>
                                                    <?= esc($resource->name) ?>
                                                </a>
                                            <?php endforeach; ?>
                                        </div>
                                    </div>
                                <?php endif; ?>
                            </div>
                        </div>

                        <!-- Q&A Tab -->
                        <div class="tab-pane fade" id="qa" role="tabpanel">
                            <div class="qa-section">
                                <div class="d-flex justify-content-between align-items-center mb-3">
                                    <h5 class="fw-bold mb-0">Questions & Answers</h5>
                                    <button class="btn btn-primary btn-sm" onclick="showAskQuestionModal()">
                                        <i class="fas fa-plus me-2"></i>Ask a Question
                                    </button>
                                </div>
                                
                                <div id="qaList">
                                    <!-- Q&A items will be loaded here -->
                                    <div class="text-center py-4">
                                        <i class="fas fa-question-circle fa-2x text-muted mb-3"></i>
                                        <p class="text-muted">No questions yet. Be the first to ask!</p>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <!-- Notes Tab -->
                        <div class="tab-pane fade" id="notes" role="tabpanel">
                            <div class="notes-section">
                                <h5 class="fw-bold mb-3">Your Notes</h5>
                                <div class="mb-3">
                                    <textarea class="form-control" id="lessonNotes" rows="12" placeholder="Take your notes here... You can use markdown formatting."></textarea>
                                </div>
                                <div class="d-flex gap-2">
                                    <button class="btn btn-primary" onclick="saveNotes()">
                                        <i class="fas fa-save me-2"></i>Save Notes
                                    </button>
                                    <button class="btn btn-outline-secondary" onclick="exportNotes()">
                                        <i class="fas fa-download me-2"></i>Export
                                    </button>
                                </div>
                            </div>
                        </div>

                        <!-- Announcements Tab -->
                        <div class="tab-pane fade" id="announcements" role="tabpanel">
                            <div class="announcements-section">
                                <h5 class="fw-bold mb-3">Course Announcements</h5>
                                <div id="announcementsList">
                                    <!-- Announcements will be loaded here -->
                                    <div class="text-center py-4">
                                        <i class="fas fa-bullhorn fa-2x text-muted mb-3"></i>
                                        <p class="text-muted">No announcements yet.</p>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <!-- Reviews Tab -->
                        <div class="tab-pane fade" id="reviews" role="tabpanel">
                            <div class="reviews-section">
                                <div class="d-flex justify-content-between align-items-center mb-3">
                                    <h5 class="fw-bold mb-0">Lesson Reviews</h5>
                                    <button class="btn btn-primary btn-sm" onclick="showReviewModal()">
                                        <i class="fas fa-star me-2"></i>Write Review
                                    </button>
                                </div>
                                
                                <div id="reviewsList">
                                    <!-- Reviews will be loaded here -->
                                    <div class="text-center py-4">
                                        <i class="fas fa-star fa-2x text-muted mb-3"></i>
                                        <p class="text-muted">No reviews yet. Be the first to review this lesson!</p>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <!-- Learning Tools Tab -->
                        <div class="tab-pane fade" id="tools" role="tabpanel">
                            <div class="learning-tools-section">
                                <h5 class="fw-bold mb-3">Learning Tools</h5>
                                
                                <div class="row">
                                    <div class="col-md-6 mb-3">
                                        <div class="card border-0 shadow-sm h-100">
                                            <div class="card-body text-center">
                                                <i class="fas fa-bookmark fa-2x text-primary mb-3"></i>
                                                <h6 class="fw-bold">Bookmark</h6>
                                                <p class="text-muted small">Save this lesson for later</p>
                                                <button class="btn btn-outline-primary btn-sm" onclick="toggleBookmark()">
                                                    <i class="fas fa-bookmark me-2"></i>Bookmark
                                                </button>
                                            </div>
                                        </div>
                                    </div>
                                    
                                    <div class="col-md-6 mb-3">
                                        <div class="card border-0 shadow-sm h-100">
                                            <div class="card-body text-center">
                                                <i class="fas fa-download fa-2x text-success mb-3"></i>
                                                <h6 class="fw-bold">Download</h6>
                                                <p class="text-muted small">Download lesson materials</p>
                                                <button class="btn btn-outline-success btn-sm" onclick="downloadMaterials()">
                                                    <i class="fas fa-download me-2"></i>Download
                                                </button>
                                            </div>
                                        </div>
                                    </div>
                                    
                                    <div class="col-md-6 mb-3">
                                        <div class="card border-0 shadow-sm h-100">
                                            <div class="card-body text-center">
                                                <i class="fas fa-share fa-2x text-info mb-3"></i>
                                                <h6 class="fw-bold">Share Lesson</h6>
                                                <p class="text-muted small">Share this lesson</p>
                                                <button class="btn btn-outline-info btn-sm" onclick="shareLesson()">
                                                    <i class="fas fa-share me-2"></i>Share
                                                </button>
                                            </div>
                                        </div>
                                    </div>
                                    
                                    <div class="col-md-6 mb-3">
                                        <div class="card border-0 shadow-sm h-100">
                                            <div class="card-body text-center">
                                                <i class="fas fa-graduation-cap fa-2x text-primary mb-3"></i>
                                                <h6 class="fw-bold">Share Course</h6>
                                                <p class="text-muted small">Share the entire course</p>
                                                <button class="btn btn-outline-primary btn-sm" onclick="shareCourseFromLesson()">
                                                    <i class="fas fa-graduation-cap me-2"></i>Share Course
                                                </button>
                                            </div>
                                        </div>
                                    </div>
                                    
                                    <div class="col-md-6 mb-3">
                                        <div class="card border-0 shadow-sm h-100">
                                            <div class="card-body text-center">
                                                <i class="fas fa-print fa-2x text-warning mb-3"></i>
                                                <h6 class="fw-bold">Print</h6>
                                                <p class="text-muted small">Print lesson content</p>
                                                <button class="btn btn-outline-warning btn-sm" onclick="printLesson()">
                                                    <i class="fas fa-print me-2"></i>Print
                                                </button>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Sidebar -->
        <div class="col-lg-4">
            <!-- Course Curriculum -->
            <div class="card border-0 shadow-sm mb-4">
                <div class="card-header bg-transparent border-0">
                    <h6 class="fw-bold mb-0">Course Content</h6>
                    <small class="text-muted"><?= count($allLessons) ?> lessons</small>
                </div>
                <div class="card-body p-0">
                    <div class="curriculum-list" style="max-height: 400px; overflow-y: auto;">
                        <?php if (!empty($sections)): ?>
                            <?php foreach ($sections as $section): ?>
                                <div class="curriculum-section">
                                    <div class="section-header" data-bs-toggle="collapse" data-bs-target="#section<?= $section->id ?>" role="button">
                                        <div class="d-flex justify-content-between align-items-center p-3 border-bottom">
                                            <div>
                                                <h6 class="fw-bold mb-1"><?= esc($section->title) ?></h6>
                                                <small class="text-muted"><?= $section->lesson_count ?> lessons</small>
                                            </div>
                                            <i class="fas fa-chevron-down text-muted"></i>
                                        </div>
                                    </div>
                                    <div class="collapse show" id="section<?= $section->id ?>">
                                        <div class="section-lessons">
                                            <?php foreach ($allLessons as $courseLesson): ?>
                                                <?php if ($courseLesson->section_id == $section->id): ?>
                                                    <div class="lesson-item <?= $courseLesson->id == $lesson->id ? 'active' : '' ?>">
                                                        <a href="<?= base_url('student/lesson/' . $courseLesson->id) ?>" class="d-flex align-items-center p-3 text-decoration-none">
                                                            <div class="lesson-icon me-3">
                                                                <?php if (isset($progressLookup[$courseLesson->id]) && $progressLookup[$courseLesson->id] == 100): ?>
                                                                    <i class="fas fa-check-circle text-success"></i>
                                                                <?php elseif (isset($progressLookup[$courseLesson->id]) && $progressLookup[$courseLesson->id] > 0): ?>
                                                                    <i class="fas fa-play-circle text-warning"></i>
                                                                <?php else: ?>
                                                                    <i class="fas fa-circle text-muted"></i>
                                                                <?php endif; ?>
                                                            </div>
                                                            <div class="lesson-info flex-grow-1">
                                                                <div class="lesson-title <?= $courseLesson->id == $lesson->id ? 'fw-bold text-primary' : 'text-dark' ?>">
                                                                    <?= esc($courseLesson->title) ?>
                                                                </div>
                                                                <small class="text-muted"><?= $courseLesson->duration ?? '10 min' ?></small>
                                                            </div>
                                                            <?php if ($courseLesson->is_free_preview): ?>
                                                                <span class="badge bg-success ms-2">Free</span>
                                                            <?php endif; ?>
                                                        </a>
                                                    </div>
                                                <?php endif; ?>
                                            <?php endforeach; ?>
                                        </div>
                                    </div>
                                </div>
                            <?php endforeach; ?>
                        <?php else: ?>
                            <!-- No sections - show lessons directly -->
                            <div class="section-lessons">
                                <?php foreach ($allLessons as $courseLesson): ?>
                                    <div class="lesson-item <?= $courseLesson->id == $lesson->id ? 'active' : '' ?>">
                                        <a href="<?= base_url('student/lesson/' . $courseLesson->id) ?>" class="d-flex align-items-center p-3 text-decoration-none">
                                            <div class="lesson-icon me-3">
                                                <?php if (isset($progressLookup[$courseLesson->id]) && $progressLookup[$courseLesson->id] == 100): ?>
                                                    <i class="fas fa-check-circle text-success"></i>
                                                <?php elseif (isset($progressLookup[$courseLesson->id]) && $progressLookup[$courseLesson->id] > 0): ?>
                                                    <i class="fas fa-play-circle text-warning"></i>
                                                <?php else: ?>
                                                    <i class="fas fa-circle text-muted"></i>
                                                <?php endif; ?>
                                            </div>
                                            <div class="lesson-info flex-grow-1">
                                                <div class="lesson-title <?= $courseLesson->id == $lesson->id ? 'fw-bold text-primary' : 'text-dark' ?>">
                                                    <?= esc($courseLesson->title) ?>
                                                </div>
                                                <small class="text-muted"><?= $courseLesson->duration ?? '10 min' ?></small>
                                            </div>
                                            <?php if ($courseLesson->is_free_preview): ?>
                                                <span class="badge bg-success ms-2">Free</span>
                                            <?php endif; ?>
                                        </a>
                                    </div>
                                <?php endforeach; ?>
                            </div>
                        <?php endif; ?>
                    </div>
                </div>
            </div>

            <!-- Progress Tracking -->
            <div class="card border-0 shadow-sm mb-4">
                <div class="card-body">
                    <h6 class="fw-bold mb-3">Track Your Progress</h6>
                    <div class="d-grid gap-2">
                        <button type="button" class="btn btn-outline-warning btn-sm" onclick="markAsStarted()">
                            <i class="fas fa-play me-2"></i>Mark as Started
                        </button>
                        <button type="button" class="btn btn-success btn-sm" onclick="markAsCompleted()">
                            <i class="fas fa-check me-2"></i>Mark as Completed
                        </button>
                    </div>
                </div>
            </div>

            <!-- Navigation -->
            <div class="card border-0 shadow-sm mb-4">
                <div class="card-body">
                    <h6 class="fw-bold mb-3">Lesson Navigation</h6>
                    <div class="d-grid gap-2">
                        <?php if ($prevLesson): ?>
                            <a href="<?= base_url('student/lesson/' . $prevLesson->id) ?>" class="btn btn-outline-secondary btn-sm">
                                <i class="fas fa-chevron-left me-2"></i>Previous Lesson
                            </a>
                        <?php endif; ?>
                        
                        <?php if ($nextLesson): ?>
                            <a href="<?= base_url('student/lesson/' . $nextLesson->id) ?>" class="btn btn-primary btn-sm">
                                Next Lesson<i class="fas fa-chevron-right ms-2"></i>
                            </a>
                        <?php else: ?>
                            <a href="<?= base_url('student/course/' . $lesson->course_id) ?>" class="btn btn-success btn-sm">
                                <i class="fas fa-certificate me-2"></i>Course Complete
                            </a>
                        <?php endif; ?>
                    </div>
                </div>
            </div>

            <!-- Quick Actions -->
            <div class="card border-0 shadow-sm">
                <div class="card-body">
                    <h6 class="fw-bold mb-3">Quick Actions</h6>
                    <div class="d-grid gap-2">
                        <a href="<?= base_url('student/course/' . $lesson->course_id) ?>" class="btn btn-outline-primary btn-sm">
                            <i class="fas fa-list me-2"></i>Course Overview
                        </a>
                        <a href="<?= base_url('student/my-courses') ?>" class="btn btn-outline-secondary btn-sm">
                            <i class="fas fa-book me-2"></i>My Courses
                        </a>
                        <button type="button" class="btn btn-outline-info btn-sm" onclick="toggleNotes()">
                            <i class="fas fa-sticky-note me-2"></i>Take Notes
                        </button>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Notes Modal -->
<div class="modal fade" id="notesModal" tabindex="-1">
    <div class="modal-dialog modal-lg">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title">Lesson Notes</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <div class="modal-body">
                <textarea class="form-control" id="lessonNotes" rows="10" placeholder="Take your notes here..."></textarea>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Close</button>
                <button type="button" class="btn btn-primary" onclick="saveNotes()">Save Notes</button>
            </div>
        </div>
    </div>
</div>

<!-- Q&A Modal -->
<div class="modal fade" id="qaModal" tabindex="-1">
    <div class="modal-dialog modal-lg">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title">Ask a Question</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <div class="modal-body">
                <form id="qaForm">
                    <div class="mb-3">
                        <label for="questionTitle" class="form-label">Question Title</label>
                        <input type="text" class="form-control" id="questionTitle" required placeholder="Brief title for your question">
                    </div>
                    <div class="mb-3">
                        <label for="questionContent" class="form-label">Question Details</label>
                        <textarea class="form-control" id="questionContent" rows="6" required placeholder="Describe your question in detail..."></textarea>
                    </div>
                </form>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
                <button type="button" class="btn btn-primary" onclick="submitQuestion()">Submit Question</button>
            </div>
        </div>
    </div>
</div>

<!-- Review Modal -->
<div class="modal fade" id="reviewModal" tabindex="-1">
    <div class="modal-dialog modal-lg">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title">Write a Review</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <div class="modal-body">
                <form id="reviewForm">
                    <div class="mb-3">
                        <label class="form-label">Rating</label>
                        <div class="rating-stars">
                            <i class="fas fa-star fa-2x text-muted me-2" data-rating="1"></i>
                            <i class="fas fa-star fa-2x text-muted me-2" data-rating="2"></i>
                            <i class="fas fa-star fa-2x text-muted me-2" data-rating="3"></i>
                            <i class="fas fa-star fa-2x text-muted me-2" data-rating="4"></i>
                            <i class="fas fa-star fa-2x text-muted me-2" data-rating="5"></i>
                        </div>
                        <input type="hidden" id="ratingValue" value="0">
                    </div>
                    <div class="mb-3">
                        <label for="reviewTitle" class="form-label">Review Title</label>
                        <input type="text" class="form-control" id="reviewTitle" required placeholder="Brief title for your review">
                    </div>
                    <div class="mb-3">
                        <label for="reviewContent" class="form-label">Review</label>
                        <textarea class="form-control" id="reviewContent" rows="6" required placeholder="Share your thoughts about this lesson..."></textarea>
                    </div>
                </form>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
                <button type="button" class="btn btn-primary" onclick="submitReview()">Submit Review</button>
            </div>
        </div>
    </div>
</div>

<style>
.nav-tabs .nav-link {
    border: none;
    color: #6c757d;
    font-weight: 500;
    padding: 12px 20px;
}

.nav-tabs .nav-link.active {
    color: var(--primary-color);
    background-color: transparent;
    border-bottom: 3px solid var(--primary-color);
}

.nav-tabs .nav-link:hover {
    border: none;
    color: var(--primary-color);
}

.rating-stars i {
    cursor: pointer;
    transition: color 0.2s;
}

.rating-stars i:hover,
.rating-stars i.active {
    color: #ffc107 !important;
}

.tab-content {
    min-height: 400px;
}

.learning-tools-section .card {
    transition: transform 0.2s;
}

.learning-tools-section .card:hover {
    transform: translateY(-2px);
}

.qa-item, .review-item, .announcement-item {
    border-left: 4px solid var(--primary-color);
    padding-left: 15px;
    margin-bottom: 20px;
}

.qa-item .qa-meta, .review-item .review-meta {
    font-size: 0.875rem;
    color: #6c757d;
}

.qa-actions, .review-actions {
    margin-top: 10px;
}

.qa-actions button, .review-actions button {
    font-size: 0.875rem;
    padding: 4px 8px;
}

/* Course Curriculum Styles */
.curriculum-list {
    scrollbar-width: thin;
    scrollbar-color: #dee2e6 #f8f9fa;
}

.curriculum-list::-webkit-scrollbar {
    width: 6px;
}

.curriculum-list::-webkit-scrollbar-track {
    background: #f8f9fa;
}

.curriculum-list::-webkit-scrollbar-thumb {
    background: #dee2e6;
    border-radius: 3px;
}

.curriculum-list::-webkit-scrollbar-thumb:hover {
    background: #adb5bd;
}

.curriculum-section {
    border-bottom: 1px solid #f1f3f4;
}

.curriculum-section:last-child {
    border-bottom: none;
}

.section-header {
    cursor: pointer;
    transition: background-color 0.2s;
}

.section-header:hover {
    background-color: #f8f9fa;
}

.section-header h6 {
    font-size: 0.9rem;
    margin-bottom: 0;
}

.section-lessons {
    background-color: #f8f9fa;
}

.lesson-item {
    border-bottom: 1px solid #e9ecef;
    transition: background-color 0.2s;
}

.lesson-item:last-child {
    border-bottom: none;
}

.lesson-item:hover {
    background-color: #e9ecef;
}

.lesson-item.active {
    background-color: #e3f2fd;
    border-left: 3px solid var(--primary-color);
}

.lesson-item.active .lesson-title {
    color: var(--primary-color) !important;
}

.lesson-item a {
    color: inherit;
    transition: color 0.2s;
}

.lesson-item a:hover {
    color: var(--primary-color);
}

.lesson-icon {
    width: 20px;
    text-align: center;
}

.lesson-title {
    font-size: 0.875rem;
    line-height: 1.3;
    margin-bottom: 2px;
}

.lesson-info small {
    font-size: 0.75rem;
}

/* Collapse animation */
.collapse {
    transition: all 0.3s ease;
}

.section-header[aria-expanded="true"] .fa-chevron-down {
    transform: rotate(180deg);
}

.section-header .fa-chevron-down {
    transition: transform 0.3s ease;
}

/* Responsive adjustments */
@media (max-width: 991.98px) {
    .curriculum-list {
        max-height: 300px !important;
    }
}
</style>

<script>
// Progress tracking functions
function markAsStarted() {
    updateProgress('started');
}

function markAsCompleted() {
    updateProgress('completed');
}

function updateProgress(status) {
    fetch('<?= base_url('student/progress') ?>', {
        method: 'POST',
        headers: {
            'Content-Type': 'application/x-www-form-urlencoded',
            'X-Requested-With': 'XMLHttpRequest'
        },
        body: new URLSearchParams({
            'lesson_id': '<?= $lesson->id ?>',
            'course_id': '<?= $lesson->course_id ?>',
            'status': status
        })
    })
    .then(response => response.json())
    .then(data => {
        if (data.success) {
            showAlert('success', `Lesson marked as ${status} successfully!`);
        }
    })
    .catch(error => {
        console.error('Error:', error);
        showAlert('error', 'Failed to update progress');
    });
}

// Notes functions
function saveNotes() {
    const notes = document.getElementById('lessonNotes').value;
    localStorage.setItem('lesson_notes_<?= $lesson->id ?>', notes);
    showAlert('success', 'Notes saved successfully!');
}

function exportNotes() {
    const notes = document.getElementById('lessonNotes').value;
    if (!notes.trim()) {
        showAlert('warning', 'No notes to export');
        return;
    }
    
    const blob = new Blob([notes], { type: 'text/plain' });
    const url = window.URL.createObjectURL(blob);
    const a = document.createElement('a');
    a.href = url;
    a.download = `lesson_<?= $lesson->id ?>_notes.txt`;
    a.click();
    window.URL.revokeObjectURL(url);
    showAlert('success', 'Notes exported successfully!');
}

// Q&A functions
function showAskQuestionModal() {
    const modal = new bootstrap.Modal(document.getElementById('qaModal'));
    modal.show();
}

function submitQuestion() {
    const title = document.getElementById('questionTitle').value;
    const content = document.getElementById('questionContent').value;
    
    if (!title.trim() || !content.trim()) {
        showAlert('warning', 'Please fill in all fields');
        return;
    }
    
    // Simulate API call
    setTimeout(() => {
        const modal = bootstrap.Modal.getInstance(document.getElementById('qaModal'));
        modal.hide();
        document.getElementById('qaForm').reset();
        showAlert('success', 'Question submitted successfully!');
        loadQA();
    }, 1000);
}

function loadQA() {
    // Simulate loading Q&A data
    const qaList = document.getElementById('qaList');
    qaList.innerHTML = `
        <div class="qa-item">
            <h6 class="fw-bold">How do I implement this feature?</h6>
            <p class="text-muted">I'm having trouble understanding the implementation steps...</p>
            <div class="qa-meta">
                <small>Asked by John Student • 2 hours ago</small>
            </div>
            <div class="qa-actions">
                <button class="btn btn-sm btn-outline-primary me-2">Answer</button>
                <button class="btn btn-sm btn-outline-secondary">Follow</button>
            </div>
        </div>
    `;
}

// Review functions
function showReviewModal() {
    const modal = new bootstrap.Modal(document.getElementById('reviewModal'));
    modal.show();
}

function submitReview() {
    const rating = document.getElementById('ratingValue').value;
    const title = document.getElementById('reviewTitle').value;
    const content = document.getElementById('reviewContent').value;
    
    if (rating == 0 || !title.trim() || !content.trim()) {
        showAlert('warning', 'Please fill in all fields and select a rating');
        return;
    }
    
    // Simulate API call
    setTimeout(() => {
        const modal = bootstrap.Modal.getInstance(document.getElementById('reviewModal'));
        modal.hide();
        document.getElementById('reviewForm').reset();
        document.getElementById('ratingValue').value = 0;
        resetRatingStars();
        showAlert('success', 'Review submitted successfully!');
        loadReviews();
    }, 1000);
}

function loadReviews() {
    // Simulate loading reviews data
    const reviewsList = document.getElementById('reviewsList');
    reviewsList.innerHTML = `
        <div class="review-item">
            <div class="d-flex justify-content-between align-items-start">
                <h6 class="fw-bold">Great lesson!</h6>
                <div class="text-warning">
                    <i class="fas fa-star"></i>
                    <i class="fas fa-star"></i>
                    <i class="fas fa-star"></i>
                    <i class="fas fa-star"></i>
                    <i class="fas fa-star"></i>
                </div>
            </div>
            <p class="text-muted">This lesson was very helpful and well explained...</p>
            <div class="review-meta">
                <small>By John Student • 1 day ago</small>
            </div>
            <div class="review-actions">
                <button class="btn btn-sm btn-outline-primary me-2">Helpful</button>
                <button class="btn btn-sm btn-outline-secondary">Reply</button>
            </div>
        </div>
    `;
}

// Learning tools functions
function toggleBookmark() {
    const isBookmarked = localStorage.getItem('lesson_bookmark_<?= $lesson->id ?>');
    if (isBookmarked) {
        localStorage.removeItem('lesson_bookmark_<?= $lesson->id ?>');
        showAlert('success', 'Bookmark removed');
    } else {
        localStorage.setItem('lesson_bookmark_<?= $lesson->id ?>', 'true');
        showAlert('success', 'Lesson bookmarked');
    }
}

function downloadMaterials() {
    showAlert('info', 'Download feature coming soon!');
}

function shareLesson() {
    if (navigator.share) {
        navigator.share({
            title: '<?= esc($lesson->title) ?>',
            text: 'Check out this lesson: <?= esc($lesson->title) ?>',
            url: window.location.href
        });
    } else {
        // Fallback: copy to clipboard
        navigator.clipboard.writeText(window.location.href);
        showAlert('success', 'Link copied to clipboard!');
    }
}

function printLesson() {
    window.print();
}

// Share course from lesson page
function shareCourseFromLesson() {
    const courseData = {
        title: '<?= esc($lesson->course_title) ?>',
        description: '<?= esc(substr($lesson->course_description ?? '', 0, 200)) ?>',
        url: '<?= base_url('courses/' . ($lesson->course_slug ?? $lesson->course_id)) ?>',
        instructor: '<?= esc($lesson->instructor_name ?? '') ?>',
        price: '<?= $lesson->course_price == 0 ? "Free" : "$" . number_format($lesson->course_price, 2) ?>'
    };

    // Try native sharing first (mobile devices)
    if (navigator.share) {
        navigator.share({
            title: courseData.title,
            text: `I'm learning this amazing course: ${courseData.title} by ${courseData.instructor} - ${courseData.price}. Check it out!`,
            url: courseData.url
        }).then(() => {
            showAlert('success', 'Course shared successfully!');
            trackCourseShare('native');
        }).catch((error) => {
            console.log('Error sharing:', error);
            // Fallback to copy link
            copyCourseLink(courseData.url);
        });
    } else {
        // Fallback: copy link to clipboard
        copyCourseLink(courseData.url);
    }
}

// Copy course link to clipboard
function copyCourseLink(url) {
    navigator.clipboard.writeText(url).then(function() {
        showAlert('success', 'Course link copied to clipboard!');
        trackCourseShare('copy_link');
    }).catch(function(err) {
        console.error('Could not copy text: ', err);
        showAlert('error', 'Failed to copy link');
    });
}

// Track course sharing analytics
function trackCourseShare(platform) {
    console.log(`Course shared via ${platform}`);
    
    // Send to analytics service
    fetch('<?= base_url('share/track') ?>', {
        method: 'POST',
        headers: { 
            'Content-Type': 'application/x-www-form-urlencoded',
            'X-Requested-With': 'XMLHttpRequest'
        },
        body: new URLSearchParams({
            course_id: <?= $lesson->course_id ?>,
            platform: platform
        })
    }).then(response => response.json())
    .then(data => {
        if (data.success) {
            console.log('Course share tracked successfully');
        }
    }).catch(error => {
        console.error('Error tracking course share:', error);
    });
}

// Rating stars functionality
document.addEventListener('DOMContentLoaded', function() {
    const stars = document.querySelectorAll('.rating-stars i');
    const ratingInput = document.getElementById('ratingValue');
    
    stars.forEach(star => {
        star.addEventListener('click', function() {
            const rating = this.dataset.rating;
            ratingInput.value = rating;
            resetRatingStars();
            
            stars.forEach((s, index) => {
                if (index < rating) {
                    s.classList.add('active');
                    s.classList.remove('text-muted');
                }
            });
        });
        
        star.addEventListener('mouseenter', function() {
            const rating = this.dataset.rating;
            resetRatingStars();
            
            stars.forEach((s, index) => {
                if (index < rating) {
                    s.classList.add('active');
                    s.classList.remove('text-muted');
                }
            });
        });
        
        star.addEventListener('mouseleave', function() {
            const currentRating = ratingInput.value;
            resetRatingStars();
            
            stars.forEach((s, index) => {
                if (index < currentRating) {
                    s.classList.add('active');
                    s.classList.remove('text-muted');
                }
            });
        });
    });
});

function resetRatingStars() {
    const stars = document.querySelectorAll('.rating-stars i');
    stars.forEach(star => {
        star.classList.remove('active');
        star.classList.add('text-muted');
    });
}

// Load saved notes when notes tab is clicked
document.getElementById('notes-tab').addEventListener('click', function() {
    const savedNotes = localStorage.getItem('lesson_notes_<?= $lesson->id ?>');
    if (savedNotes) {
        document.getElementById('lessonNotes').value = savedNotes;
    }
});

// Load data when tabs are clicked
document.getElementById('qa-tab').addEventListener('click', function() {
    loadQA();
});

document.getElementById('reviews-tab').addEventListener('click', function() {
    loadReviews();
});

// Utility function to show alerts
function showAlert(type, message) {
    const alert = document.createElement('div');
    alert.className = `alert alert-${type} alert-dismissible fade show position-fixed`;
    alert.style.top = '20px';
    alert.style.right = '20px';
    alert.style.zIndex = '9999';
    alert.innerHTML = `
        <i class="fas fa-${type === 'success' ? 'check' : type === 'error' ? 'exclamation-triangle' : type === 'warning' ? 'exclamation' : 'info'}-circle me-2"></i>
        ${message}
        <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
    `;
    document.body.appendChild(alert);
    
    setTimeout(() => {
        alert.remove();
    }, 3000);
}
</script>

<?= $this->endSection() ?> 