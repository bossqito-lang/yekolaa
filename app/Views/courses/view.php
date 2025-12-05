<?= $this->extend('layout/main') ?>

<?= $this->section('content') ?>

<div class="container-fluid py-4">
    <!-- Course Header -->
    <div class="row">
        <div class="col-lg-8">
            <!-- Breadcrumb -->
            <nav aria-label="breadcrumb" class="mb-3">
                <ol class="breadcrumb">
                    <li class="breadcrumb-item"><a href="<?= base_url() ?>">Home</a></li>
                    <li class="breadcrumb-item"><a href="<?= base_url('courses') ?>">Courses</a></li>
                    <li class="breadcrumb-item"><a href="<?= base_url('courses?category=' . ($course->category_name ?? '')) ?>"><?= esc($course->category_name ?? 'Uncategorized') ?></a></li>
                    <li class="breadcrumb-item active" aria-current="page"><?= esc($course->title) ?></li>
                </ol>
            </nav>

            <!-- Course Title and Instructor -->
            <h1 class="fw-bold mb-3"><?= esc($course->title) ?></h1>
            <p class="lead mb-3"><?= esc($course->description) ?></p>
            
            <div class="d-flex align-items-center mb-4">
                <div class="d-flex align-items-center me-4">
                    <img src="https://via.placeholder.com/50x50/a435f0/ffffff?text=<?= substr($course->instructor_name, 0, 1) ?>" 
                         alt="<?= esc($course->instructor_name) ?>" class="rounded-circle me-2" style="width: 40px; height: 40px;">
                    <div>
                        <small class="text-muted">Created by</small>
                        <div class="fw-semibold"><?= esc($course->instructor_name) ?></div>
                    </div>
                </div>
                <div class="d-flex align-items-center me-4">
                    <div class="course-rating me-2">
                        <i class="fas fa-star"></i>
                        <i class="fas fa-star"></i>
                        <i class="fas fa-star"></i>
                        <i class="fas fa-star"></i>
                        <i class="fas fa-star"></i>
                    </div>
                    <small class="text-muted">4.8 (1,234 ratings)</small>
                </div>
                <div class="d-flex align-items-center me-4">
                    <i class="fas fa-users me-2 text-muted"></i>
                    <small class="text-muted">5,678 students enrolled</small>
                </div>
                <!-- Share Button -->
                <div class="d-flex align-items-center">
                    <button class="btn btn-outline-primary btn-sm" onclick="openShareModal()">
                        <i class="fas fa-share me-1"></i>Share Course
                    </button>
                </div>
            </div>

            <!-- Course Image -->
            <div class="mb-4 position-relative">
                <img src="<?= $course->thumbnail_url ?? 'https://via.placeholder.com/800x400/a435f0/ffffff?text=Course+Image' ?>" 
                     alt="<?= esc($course->title) ?>" class="img-fluid rounded" style="width: 100%; height: 400px; object-fit: cover;">
                <!-- Quick Share Overlay -->
                <div class="position-absolute top-0 end-0 p-3">
                    <div class="btn-group-vertical">
                        <button class="btn btn-light btn-sm mb-2" onclick="shareOnFacebook()" title="Share on Facebook">
                            <i class="fab fa-facebook-f text-primary"></i>
                        </button>
                        <button class="btn btn-light btn-sm mb-2" onclick="shareOnTwitter()" title="Share on Twitter">
                            <i class="fab fa-twitter text-info"></i>
                        </button>
                        <button class="btn btn-light btn-sm mb-2" onclick="shareOnLinkedIn()" title="Share on LinkedIn">
                            <i class="fab fa-linkedin-in text-primary"></i>
                        </button>
                        <button class="btn btn-light btn-sm" onclick="copyCourseLink()" title="Copy Link">
                            <i class="fas fa-link text-secondary"></i>
                        </button>
                    </div>
                </div>
            </div>

            <!-- Course Content -->
            <div class="row">
                <div class="col-lg-8">
                    <!-- What you'll learn -->
                    <div class="card border-0 shadow-sm mb-4">
                        <div class="card-header bg-transparent border-0">
                            <h4 class="fw-bold mb-0">What you'll learn</h4>
                        </div>
                        <div class="card-body">
                            <div class="row">
                                <div class="col-md-6">
                                    <ul class="list-unstyled">
                                        <li class="mb-2"><i class="fas fa-check text-success me-2"></i>Master the fundamentals of the subject</li>
                                        <li class="mb-2"><i class="fas fa-check text-success me-2"></i>Build real-world projects</li>
                                        <li class="mb-2"><i class="fas fa-check text-success me-2"></i>Learn best practices and industry standards</li>
                                        <li class="mb-2"><i class="fas fa-check text-success me-2"></i>Get hands-on experience</li>
                                    </ul>
                                </div>
                                <div class="col-md-6">
                                    <ul class="list-unstyled">
                                        <li class="mb-2"><i class="fas fa-check text-success me-2"></i>Understand advanced concepts</li>
                                        <li class="mb-2"><i class="fas fa-check text-success me-2"></i>Prepare for certification exams</li>
                                        <li class="mb-2"><i class="fas fa-check text-success me-2"></i>Join a community of learners</li>
                                        <li class="mb-2"><i class="fas fa-check text-success me-2"></i>Lifetime access to course content</li>
                                    </ul>
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- Course Content -->
                    <div class="card border-0 shadow-sm mb-4">
                        <div class="card-header bg-transparent border-0">
                            <h4 class="fw-bold mb-0">Course Content</h4>
                        </div>
                        <div class="card-body">
                            <?php if (!empty($lessons)): ?>
                                <div class="accordion" id="courseContent">
                                    <?php foreach ($lessons as $index => $lesson): ?>
                                        <div class="accordion-item">
                                            <h2 class="accordion-header" id="heading<?= $index ?>">
                                                <button class="accordion-button <?= $index > 0 ? 'collapsed' : '' ?>" type="button" data-bs-toggle="collapse" data-bs-target="#collapse<?= $index ?>">
                                                    <div class="d-flex justify-content-between align-items-center w-100 me-3">
                                                        <span><?= esc($lesson->title) ?></span>
                                                        <small class="text-muted"><?= $lesson->duration ?? '10 min' ?></small>
                                                    </div>
                                                </button>
                                            </h2>
                                            <div id="collapse<?= $index ?>" class="accordion-collapse collapse <?= $index === 0 ? 'show' : '' ?>" data-bs-parent="#courseContent">
                                                <div class="accordion-body">
                                                    <p class="text-muted mb-0"><?= esc($lesson->description ?? 'Lesson content will be available after enrollment.') ?></p>
                                                </div>
                                            </div>
                                        </div>
                                    <?php endforeach; ?>
                                </div>
                            <?php else: ?>
                                <div class="text-center py-4">
                                    <i class="fas fa-book fa-2x text-muted mb-3"></i>
                                    <p class="text-muted">Course content will be available after enrollment.</p>
                                </div>
                            <?php endif; ?>
                        </div>
                    </div>

                    <!-- Requirements -->
                    <div class="card border-0 shadow-sm mb-4">
                        <div class="card-header bg-transparent border-0">
                            <h4 class="fw-bold mb-0">Requirements</h4>
                        </div>
                        <div class="card-body">
                            <ul class="list-unstyled">
                                <li class="mb-2"><i class="fas fa-circle text-muted me-2" style="font-size: 0.5rem;"></i>No prior experience required</li>
                                <li class="mb-2"><i class="fas fa-circle text-muted me-2" style="font-size: 0.5rem;"></i>Basic computer skills</li>
                                <li class="mb-2"><i class="fas fa-circle text-muted me-2" style="font-size: 0.5rem;"></i>Willingness to learn</li>
                            </ul>
                        </div>
                    </div>

                    <!-- Description -->
                    <div class="card border-0 shadow-sm mb-4">
                        <div class="card-header bg-transparent border-0">
                            <h4 class="fw-bold mb-0">Description</h4>
                        </div>
                        <div class="card-body">
                            <p><?= esc($course->description) ?></p>
                            <p>This comprehensive course will take you from beginner to advanced level. You'll learn through hands-on projects and real-world examples.</p>
                        </div>
                    </div>

                    <!-- Reviews -->
                    <div class="card border-0 shadow-sm">
                        <div class="card-header bg-transparent border-0">
                            <h4 class="fw-bold mb-0">Student Reviews</h4>
                        </div>
                        <div class="card-body">
                            <?php if (!empty($reviews)): ?>
                                <?php foreach ($reviews as $review): ?>
                                    <div class="border-bottom pb-3 mb-3">
                                        <div class="d-flex align-items-center mb-2">
                                            <img src="https://via.placeholder.com/40x40/a435f0/ffffff?text=<?= substr($review->user_name, 0, 1) ?>" 
                                                 alt="<?= esc($review->user_name) ?>" class="rounded-circle me-2" style="width: 32px; height: 32px;">
                                            <div class="flex-grow-1">
                                                <div class="fw-semibold"><?= esc($review->user_name) ?></div>
                                                <div class="course-rating">
                                                    <?php for ($i = 1; $i <= 5; $i++): ?>
                                                        <i class="fas fa-star <?= $i <= $review->rating ? '' : 'text-muted' ?>"></i>
                                                    <?php endfor; ?>
                                                </div>
                                            </div>
                                            <small class="text-muted"><?= date('M d, Y', strtotime($review->created_at)) ?></small>
                                        </div>
                                        <p class="mb-0"><?= esc($review->comment) ?></p>
                                    </div>
                                <?php endforeach; ?>
                            <?php else: ?>
                                <div class="text-center py-4">
                                    <i class="fas fa-star fa-2x text-muted mb-3"></i>
                                    <p class="text-muted">No reviews yet. Be the first to review this course!</p>
                                </div>
                            <?php endif; ?>
                        </div>
                    </div>
                </div>

                <!-- Sidebar -->
                <div class="col-lg-4">
                    <div class="sticky-top" style="top: 2rem;">
                        <!-- Course Card -->
                        <div class="card border-0 shadow-sm mb-4">
                            <div class="card-body">
                                <div class="position-relative mb-3">
                                    <img src="<?= $course->thumbnail_url ?? 'https://via.placeholder.com/400x250/a435f0/ffffff?text=Course+Image' ?>" 
                                         alt="<?= esc($course->title) ?>" class="img-fluid rounded" style="width: 100%; height: 200px; object-fit: cover;">
                                    <div class="position-absolute top-0 end-0 m-2">
                                        <span class="badge bg-primary"><?= esc($course->category_name ?? 'Uncategorized') ?></span>
                                    </div>
                                </div>
                                
                                <div class="course-price mb-3">
                                    <?php if ($course->price == 0): ?>
                                        <span class="h3 fw-bold text-success">Free</span>
                                        <div class="text-success mb-2">
                                            <small><i class="fas fa-gift me-1"></i>No payment required</small>
                                        </div>
                                    <?php else: ?>
                                        <span class="h3 fw-bold">$<?= number_format($course->price, 2) ?></span>
                                    <?php endif; ?>
                                </div>

                                <?php if ($isEnrolled): ?>
                                    <a href="<?= base_url('student/course/' . $course->id) ?>" class="btn btn-primary w-100 mb-2">
                                        <i class="fas fa-play me-2"></i>Continue Learning
                                    </a>
                                <?php else: ?>
                                    <?php if ($course->price == 0): ?>
                                        <!-- Free course enrollment -->
                                        <?php if ($isLoggedIn): ?>
                                            <form action="<?= base_url('enroll/course/' . $course->id) ?>" method="post" style="display: inline;">
                                                <?= csrf_field() ?>
                                                <button type="submit" class="btn btn-success w-100 mb-2" style="font-size: 1.1rem; padding: 12px;">
                                                    <i class="fas fa-graduation-cap me-2"></i>Enroll for Free
                                                </button>
                                            </form>
                                            <div class="text-center mb-2">
                                                <small class="text-muted">Start learning immediately!</small>
                                            </div>
                                        <?php else: ?>
                                            <a href="<?= base_url('auth/login') ?>" class="btn btn-success w-100 mb-2" style="font-size: 1.1rem; padding: 12px;">
                                                <i class="fas fa-sign-in-alt me-2"></i>Login to Enroll for Free
                                            </a>
                                            <div class="text-center mb-2">
                                                <small class="text-muted">Free course - Login required to enroll</small>
                                            </div>
                                        <?php endif; ?>
                                    <?php else: ?>
                                        <!-- Paid course enrollment -->
                                        <?php if ($isLoggedIn): ?>
                                            <form action="<?= base_url('enroll/course/' . $course->id) ?>" method="post" style="display: inline;">
                                                <?= csrf_field() ?>
                                                <button type="submit" class="btn btn-primary w-100 mb-2">
                                                    <i class="fas fa-shopping-cart me-2"></i>Enroll Now
                                                </button>
                                            </form>
                                        <?php else: ?>
                                            <a href="<?= base_url('auth/login') ?>" class="btn btn-primary w-100 mb-2">
                                                <i class="fas fa-sign-in-alt me-2"></i>Login to Enroll
                                            </a>
                                            <div class="text-center mb-2">
                                                <small class="text-muted">Login required to enroll in this course</small>
                                            </div>
                                        <?php endif; ?>
                                    <?php endif; ?>
                                <?php endif; ?>

                                <div class="text-center">
                                    <small class="text-muted">30-Day Money-Back Guarantee</small>
                                </div>
                            </div>
                        </div>

                        <!-- Course Includes -->
                        <div class="card border-0 shadow-sm mb-4">
                            <div class="card-header bg-transparent border-0">
                                <h5 class="fw-bold mb-0">This course includes:</h5>
                            </div>
                            <div class="card-body">
                                <ul class="list-unstyled">
                                    <li class="mb-2"><i class="fas fa-video text-primary me-2"></i>10 hours on-demand video</li>
                                    <li class="mb-2"><i class="fas fa-download text-primary me-2"></i>Downloadable resources</li>
                                    <li class="mb-2"><i class="fas fa-infinity text-primary me-2"></i>Full lifetime access</li>
                                    <li class="mb-2"><i class="fas fa-mobile-alt text-primary me-2"></i>Access on mobile and TV</li>
                                    <li class="mb-2"><i class="fas fa-certificate text-primary me-2"></i>Certificate of completion</li>
                                </ul>
                            </div>
                        </div>

                        <!-- Share Course Section -->
                        <div class="card border-0 shadow-sm mb-4">
                            <div class="card-header bg-transparent border-0">
                                <h5 class="fw-bold mb-0">Share this course</h5>
                            </div>
                            <div class="card-body">
                                <p class="text-muted mb-3">Help others discover this amazing course!</p>
                                <div class="row">
                                    <div class="col-md-6 mb-3">
                                        <button class="btn btn-outline-primary w-100" onclick="shareOnFacebook()">
                                            <i class="fab fa-facebook-f me-2"></i>Share on Facebook
                                        </button>
                                    </div>
                                    <div class="col-md-6 mb-3">
                                        <button class="btn btn-outline-info w-100" onclick="shareOnTwitter()">
                                            <i class="fab fa-twitter me-2"></i>Share on Twitter
                                        </button>
                                    </div>
                                    <div class="col-md-6 mb-3">
                                        <button class="btn btn-outline-primary w-100" onclick="shareOnLinkedIn()">
                                            <i class="fab fa-linkedin-in me-2"></i>Share on LinkedIn
                                        </button>
                                    </div>
                                    <div class="col-md-6 mb-3">
                                        <button class="btn btn-outline-success w-100" onclick="shareOnWhatsApp()">
                                            <i class="fab fa-whatsapp me-2"></i>Share on WhatsApp
                                        </button>
                                    </div>
                                    <div class="col-md-6 mb-3">
                                        <button class="btn btn-outline-secondary w-100" onclick="shareViaEmail()">
                                            <i class="fas fa-envelope me-2"></i>Share via Email
                                        </button>
                                    </div>
                                    <div class="col-md-6 mb-3">
                                        <button class="btn btn-outline-dark w-100" onclick="copyCourseLink()">
                                            <i class="fas fa-link me-2"></i>Copy Link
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

<!-- Share Course Modal -->
<div class="modal fade" id="shareModal" tabindex="-1" aria-labelledby="shareModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-lg">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title" id="shareModalLabel">
                    <i class="fas fa-share me-2"></i>Share Course
                </h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body">
                <div class="row">
                    <div class="col-md-8">
                        <h6 class="fw-bold mb-3"><?= esc($course->title) ?></h6>
                        <p class="text-muted mb-3"><?= esc(substr($course->description, 0, 150)) ?>...</p>
                        
                        <div class="mb-3">
                            <label for="shareMessage" class="form-label">Add a personal message (optional):</label>
                            <textarea class="form-control" id="shareMessage" rows="3" placeholder="Check out this amazing course I found!"></textarea>
                        </div>

                        <div class="mb-3">
                            <label for="courseLink" class="form-label">Course Link:</label>
                            <div class="input-group">
                                <input type="text" class="form-control" id="courseLink" value="<?= current_url() ?>" readonly>
                                <button class="btn btn-outline-secondary" type="button" onclick="copyCourseLink()">
                                    <i class="fas fa-copy"></i>
                                </button>
                            </div>
                        </div>
                    </div>
                    <div class="col-md-4">
                        <h6 class="fw-bold mb-3">Share via:</h6>
                        <div class="d-grid gap-2">
                            <button class="btn btn-primary" onclick="shareOnFacebook()">
                                <i class="fab fa-facebook-f me-2"></i>Facebook
                            </button>
                            <button class="btn btn-info text-white" onclick="shareOnTwitter()">
                                <i class="fab fa-twitter me-2"></i>Twitter
                            </button>
                            <button class="btn btn-primary" onclick="shareOnLinkedIn()">
                                <i class="fab fa-linkedin-in me-2"></i>LinkedIn
                            </button>
                            <button class="btn btn-success" onclick="shareOnWhatsApp()">
                                <i class="fab fa-whatsapp me-2"></i>WhatsApp
                            </button>
                            <button class="btn btn-secondary" onclick="shareViaEmail()">
                                <i class="fas fa-envelope me-2"></i>Email
                            </button>
                            <button class="btn btn-dark" onclick="shareViaTelegram()">
                                <i class="fab fa-telegram-plane me-2"></i>Telegram
                            </button>
                        </div>
                    </div>
                </div>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Close</button>
                <button type="button" class="btn btn-primary" onclick="shareViaNative()">
                    <i class="fas fa-share me-2"></i>Share
                </button>
            </div>
        </div>
    </div>
</div>

<style>
.course-rating {
    color: var(--warning-color);
}

.course-price {
    color: var(--primary-color);
}

.accordion-button:not(.collapsed) {
    background-color: var(--light-bg);
    color: var(--primary-color);
}

.accordion-button:focus {
    box-shadow: 0 0 0 0.25rem rgba(164, 53, 240, 0.25);
}

.sticky-top {
    z-index: 1020;
}

/* Share overlay styles */
.btn-group-vertical .btn {
    border-radius: 50% !important;
    width: 40px;
    height: 40px;
    display: flex;
    align-items: center;
    justify-content: center;
    backdrop-filter: blur(10px);
    background-color: rgba(255, 255, 255, 0.9);
    border: 1px solid rgba(255, 255, 255, 0.2);
    transition: all 0.3s ease;
}

.btn-group-vertical .btn:hover {
    transform: scale(1.1);
    background-color: rgba(255, 255, 255, 1);
}

/* Share modal styles */
.share-option {
    transition: all 0.3s ease;
}

.share-option:hover {
    transform: translateY(-2px);
    box-shadow: 0 4px 8px rgba(0,0,0,0.1);
}
</style>

<script>
// Course sharing functionality
const courseData = {
    title: '<?= esc($course->title) ?>',
    description: '<?= esc(substr($course->description, 0, 200)) ?>',
    url: '<?= current_url() ?>',
    instructor: '<?= esc($course->instructor_name) ?>',
    price: '<?= $course->price == 0 ? "Free" : "$" . number_format($course->price, 2) ?>'
};

// Open share modal
function openShareModal() {
    const modal = new bootstrap.Modal(document.getElementById('shareModal'));
    modal.show();
}

// Share on Facebook
function shareOnFacebook() {
    const url = encodeURIComponent(courseData.url);
    const text = encodeURIComponent(`Check out this amazing course: ${courseData.title} by ${courseData.instructor} - ${courseData.price}`);
    const shareUrl = `https://www.facebook.com/sharer/sharer.php?u=${url}&quote=${text}`;
    window.open(shareUrl, '_blank', 'width=600,height=400');
    trackShare('facebook');
}

// Share on Twitter/X
function shareOnTwitter() {
    const url = encodeURIComponent(courseData.url);
    const text = encodeURIComponent(`Check out this amazing course: ${courseData.title} by ${courseData.instructor} - ${courseData.price}`);
    const shareUrl = `https://twitter.com/intent/tweet?url=${url}&text=${text}&hashtags=learning,education`;
    window.open(shareUrl, '_blank', 'width=600,height=400');
    trackShare('twitter');
}

// Share on LinkedIn
function shareOnLinkedIn() {
    const url = encodeURIComponent(courseData.url);
    const title = encodeURIComponent(courseData.title);
    const summary = encodeURIComponent(courseData.description);
    const shareUrl = `https://www.linkedin.com/sharing/share-offsite/?url=${url}&title=${title}&summary=${summary}`;
    window.open(shareUrl, '_blank', 'width=600,height=400');
    trackShare('linkedin');
}

// Share on WhatsApp
function shareOnWhatsApp() {
    const text = encodeURIComponent(`Check out this amazing course: ${courseData.title} by ${courseData.instructor} - ${courseData.price}\n\n${courseData.url}`);
    const shareUrl = `https://wa.me/?text=${text}`;
    window.open(shareUrl, '_blank');
    trackShare('whatsapp');
}

// Share via Email
function shareViaEmail() {
    const subject = encodeURIComponent(`Check out this course: ${courseData.title}`);
    const body = encodeURIComponent(`Hi there!

I found this amazing course that I think you might be interested in:

${courseData.title}
by ${courseData.instructor}
Price: ${courseData.price}

${courseData.description}

Check it out here: ${courseData.url}

Best regards!`);
    const shareUrl = `mailto:?subject=${subject}&body=${body}`;
    window.location.href = shareUrl;
    trackShare('email');
}

// Share via Telegram
function shareViaTelegram() {
    const text = encodeURIComponent(`Check out this amazing course: ${courseData.title} by ${courseData.instructor} - ${courseData.price}\n\n${courseData.url}`);
    const shareUrl = `https://t.me/share/url?url=${encodeURIComponent(courseData.url)}&text=${text}`;
    window.open(shareUrl, '_blank');
    trackShare('telegram');
}

// Copy course link to clipboard
function copyCourseLink() {
    const linkInput = document.getElementById('courseLink');
    if (linkInput) {
        linkInput.select();
        linkInput.setSelectionRange(0, 99999); // For mobile devices
    }
    
    navigator.clipboard.writeText(courseData.url).then(function() {
        showToast('Link copied to clipboard!', 'success');
        trackShare('copy_link');
    }).catch(function(err) {
        console.error('Could not copy text: ', err);
        showToast('Failed to copy link', 'error');
    });
}

// Native sharing (for mobile devices)
function shareViaNative() {
    if (navigator.share) {
        const message = document.getElementById('shareMessage')?.value || '';
        const shareText = message ? `${message}\n\n` : '';
        
        navigator.share({
            title: courseData.title,
            text: `${shareText}Check out this course: ${courseData.title} by ${courseData.instructor} - ${courseData.price}`,
            url: courseData.url
        }).then(() => {
            trackShare('native');
            const modal = bootstrap.Modal.getInstance(document.getElementById('shareModal'));
            modal.hide();
        }).catch((error) => {
            console.log('Error sharing:', error);
            showToast('Sharing failed', 'error');
        });
    } else {
        showToast('Native sharing not supported on this device', 'info');
    }
}

// Track sharing analytics
function trackShare(platform) {
    console.log(`Course shared via ${platform}`);
    
    // Send to analytics service
    fetch('<?= base_url('share/track') ?>', {
        method: 'POST',
        headers: { 
            'Content-Type': 'application/x-www-form-urlencoded',
            'X-Requested-With': 'XMLHttpRequest'
        },
        body: new URLSearchParams({
            course_id: <?= $course->id ?>,
            platform: platform
        })
    }).then(response => response.json())
    .then(data => {
        if (data.success) {
            console.log('Share tracked successfully');
        }
    }).catch(error => {
        console.error('Error tracking share:', error);
    });
}

// Show toast notification
function showToast(message, type = 'info') {
    // Create toast element
    const toastHtml = `
        <div class="toast align-items-center text-white bg-${type === 'success' ? 'success' : type === 'error' ? 'danger' : 'info'} border-0" role="alert" aria-live="assertive" aria-atomic="true">
            <div class="d-flex">
                <div class="toast-body">
                    ${message}
                </div>
                <button type="button" class="btn-close btn-close-white me-2 m-auto" data-bs-dismiss="toast" aria-label="Close"></button>
            </div>
        </div>
    `;
    
    // Add toast to page
    const toastContainer = document.getElementById('toastContainer') || createToastContainer();
    toastContainer.insertAdjacentHTML('beforeend', toastHtml);
    
    // Show the last added toast
    const toasts = toastContainer.querySelectorAll('.toast');
    const lastToast = toasts[toasts.length - 1];
    const bsToast = new bootstrap.Toast(lastToast);
    bsToast.show();
    
    // Remove toast after it's hidden
    lastToast.addEventListener('hidden.bs.toast', function() {
        lastToast.remove();
    });
}

// Create toast container if it doesn't exist
function createToastContainer() {
    const container = document.createElement('div');
    container.id = 'toastContainer';
    container.className = 'toast-container position-fixed top-0 end-0 p-3';
    container.style.zIndex = '9999';
    document.body.appendChild(container);
    return container;
}

// Initialize sharing functionality
document.addEventListener('DOMContentLoaded', function() {
    // Add click event listeners for quick share buttons
    document.querySelectorAll('[onclick*="shareOn"]').forEach(button => {
        button.addEventListener('click', function(e) {
            e.preventDefault();
            const onclick = this.getAttribute('onclick');
            if (onclick.includes('shareOnFacebook')) shareOnFacebook();
            else if (onclick.includes('shareOnTwitter')) shareOnTwitter();
            else if (onclick.includes('shareOnLinkedIn')) shareOnLinkedIn();
            else if (onclick.includes('shareOnWhatsApp')) shareOnWhatsApp();
            else if (onclick.includes('shareViaEmail')) shareViaEmail();
            else if (onclick.includes('shareViaTelegram')) shareViaTelegram();
            else if (onclick.includes('copyCourseLink')) copyCourseLink();
        });
    });
});
</script>

<?= $this->endSection() ?> 