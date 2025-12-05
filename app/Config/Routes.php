<?php

use CodeIgniter\Router\RouteCollection;

/**
 * @var RouteCollection $routes
 */









// Profile routes (standalone for testing) - placed first to avoid conflicts
$routes->get('profile', 'Student::profile');
$routes->post('profile', 'Student::updateProfile');

// My Courses route (standalone for easier access)
$routes->get('my-courses', 'Student::myCourses');

// Public routes
$routes->get('/', 'Home::index');
$routes->get('courses', 'Home::courses');
$routes->get('courses/(:segment)', 'Home::course/$1');
$routes->get('instructors', 'Home::instructors');

// Legal document routes (public)
$routes->get('legal/terms', 'Legal::terms');
$routes->get('legal/privacy', 'Legal::privacy');
$routes->get('legal/refund', 'Legal::refund');
$routes->get('legal/report-issue', 'Legal::reportIssue');
$routes->post('legal/report-issue', 'Legal::reportIssue');

// Sharing routes
$routes->post('share/track', 'Share::track');
$routes->get('share/stats/(:num)?', 'Share::stats/$1');
$routes->get('share/link/(:num)', 'Share::link/$1');

// Authentication routes
$routes->group('auth', function($routes) {
    $routes->get('login', 'Auth::login');
    $routes->post('login', 'Auth::doLogin');
    $routes->get('register', 'Auth::register');
    $routes->post('register', 'Auth::doRegister');
    $routes->get('logout', 'Auth::logout');
    $routes->get('forgot-password', 'Auth::forgotPassword');
    $routes->post('forgot-password', 'Auth::sendResetLink');
    $routes->get('reset-password/(:segment)', 'Auth::resetPassword/$1');
    $routes->post('reset-password', 'Auth::doResetPassword');
    $routes->get('create-accounts', 'Auth::createDefaultAccounts');
    $routes->get('reset-admin-password', 'Auth::resetAdminPassword');
    $routes->get('reset-legal-admin-password', 'Auth::resetLegalAdminPassword');
    $routes->get('reset-marketing-admin-password', 'Auth::resetMarketingAdminPassword');
    $routes->get('switch-role/(:segment)', 'Auth::switchRole/$1');
});

// Dashboard routes
$routes->group('dashboard', ['filter' => 'auth'], function($routes) {
    $routes->get('/', 'Dashboard::index');
    $routes->get('student', 'Dashboard::student');
    $routes->get('instructor', 'Dashboard::instructor');
    $routes->get('admin', 'Dashboard::admin');
});

// Public course viewing route (for enrolled students)
$routes->get('course/(:num)', 'Student::course/$1');

// Student routes
$routes->group('student', ['filter' => 'auth:student'], function($routes) {
    $routes->get('dashboard', 'Dashboard::student');
    $routes->get('my-courses', 'Student::myCourses');
    $routes->get('course/(:num)', 'Student::course/$1');
    $routes->get('lesson/(:num)', 'Student::lesson/$1');
    $routes->post('progress', 'Student::updateProgress');
    $routes->get('certificates', 'Student::certificates');
    $routes->get('profile', 'Student::profile');
    $routes->post('profile', 'Student::updateProfile');
    $routes->get('wishlist', 'Student::wishlist');
    $routes->post('wishlist/add/(:num)', 'Student::addToWishlist/$1');
    $routes->post('wishlist/remove/(:num)', 'Student::removeFromWishlist/$1');
});

// Public instructor profile (must be before instructor group)
$routes->get('instructor/(:num)', 'Instructor::publicProfile/$1');

// Instructor routes
$routes->group('instructor', ['filter' => 'auth:instructor'], function($routes) {
    $routes->get('dashboard', 'Dashboard::instructor');
    $routes->get('courses', 'Instructor::courses');
    $routes->get('courses/create', 'Instructor::createCourse');
    $routes->post('courses/create', 'Instructor::storeCourse');
    $routes->get('courses/(:num)/edit', 'Instructor::editCourse/$1');
    $routes->post('courses/(:num)/edit', 'Instructor::updateCourse/$1');
    $routes->post('courses/(:num)/delete', 'Instructor::deleteCourse/$1');
    
    // Course sections/chapters
    $routes->get('courses/(:num)/sections', 'Instructor\Sections::index/$1');
    $routes->get('courses/(:num)/sections/create', 'Instructor\Sections::create/$1');
    $routes->post('courses/(:num)/sections/create', 'Instructor\Sections::store/$1');
    $routes->get('courses/(:num)/sections/(:num)/edit', 'Instructor\Sections::edit/$1/$2');
    $routes->post('courses/(:num)/sections/(:num)/update', 'Instructor\Sections::update/$1/$2');
    $routes->get('courses/(:num)/sections/(:num)/delete', 'Instructor\Sections::delete/$1/$2');
    $routes->post('courses/(:num)/sections/reorder', 'Instructor\Sections::reorder/$1');
    
    // Lessons
    $routes->get('courses/(:num)/lessons', 'Instructor::lessons/$1');
    $routes->get('courses/(:num)/lessons/create', 'Instructor::createLesson/$1');
    $routes->post('courses/(:num)/lessons/create', 'Instructor::storeLesson/$1');
    $routes->get('lessons/(:num)/edit', 'Instructor::editLesson/$1');
    $routes->post('lessons/(:num)/edit', 'Instructor::updateLesson/$1');
    $routes->post('lessons/(:num)/delete', 'Instructor::deleteLesson/$1');
    
    // Lesson materials
    $routes->get('courses/(:num)/lessons/(:num)/materials', 'Instructor\Materials::index/$1/$2');
    $routes->get('courses/(:num)/lessons/(:num)/materials/create', 'Instructor\Materials::create/$1/$2');
    $routes->post('courses/(:num)/lessons/(:num)/materials/create', 'Instructor\Materials::store/$1/$2');
    $routes->get('courses/(:num)/lessons/(:num)/materials/(:num)/edit', 'Instructor\Materials::edit/$1/$2/$3');
    $routes->post('courses/(:num)/lessons/(:num)/materials/(:num)/update', 'Instructor\Materials::update/$1/$2/$3');
    $routes->get('courses/(:num)/lessons/(:num)/materials/(:num)/delete', 'Instructor\Materials::delete/$1/$2/$3');
    $routes->get('courses/(:num)/lessons/(:num)/materials/(:num)/download', 'Instructor\Materials::download/$1/$2/$3');
    
    // Quizzes
    $routes->get('courses/(:num)/quizzes', 'Instructor\Quizzes::index/$1');
    $routes->get('courses/(:num)/quizzes/create', 'Instructor\Quizzes::create/$1');
    $routes->post('courses/(:num)/quizzes/create', 'Instructor\Quizzes::store/$1');
    $routes->get('courses/(:num)/quizzes/(:num)/edit', 'Instructor\Quizzes::edit/$1/$2');
    $routes->post('courses/(:num)/quizzes/(:num)/update', 'Instructor\Quizzes::update/$1/$2');
    $routes->get('courses/(:num)/quizzes/(:num)/delete', 'Instructor\Quizzes::delete/$1/$2');
    $routes->get('courses/(:num)/quizzes/(:num)/questions', 'Instructor\Quizzes::questions/$1/$2');
    $routes->post('courses/(:num)/quizzes/(:num)/questions/add', 'Instructor\Quizzes::addQuestion/$1/$2');
    $routes->get('courses/(:num)/quizzes/(:num)/questions/(:num)/delete', 'Instructor\Quizzes::deleteQuestion/$1/$2/$3');
    
    $routes->get('profile', 'Instructor::profile');
    $routes->post('profile/update', 'Instructor::updateProfile');
    $routes->get('students', 'Instructor::students');
    $routes->get('analytics', 'Instructor::analytics');
    $routes->get('earnings', 'Instructor::earnings');
});

// Admin routes
$routes->group('admin', ['filter' => 'auth:admin'], function($routes) {
    $routes->get('dashboard', 'Admin\Dashboard::index');
    $routes->get('users', 'Admin\Users::index');
    $routes->get('users/create', 'Admin\Users::create');
    $routes->post('users/create', 'Admin\Users::store');
    $routes->get('users/(:num)/edit', 'Admin\Users::edit/$1');
    $routes->post('users/(:num)/edit', 'Admin\Users::update/$1');
    $routes->post('users/(:num)/delete', 'Admin\Users::delete/$1');
    $routes->get('courses', 'Admin\Courses::index');
    $routes->get('courses/(:num)/view', 'Admin\Courses::view/$1');
    $routes->get('courses/(:num)/lessons', 'Admin\Courses::lessons/$1');
    $routes->get('courses/(:num)/approve', 'Admin\Courses::approve/$1');
    $routes->get('courses/(:num)/reject', 'Admin\Courses::reject/$1');
    $routes->get('categories', 'Admin\Categories::index');
    $routes->get('categories/create', 'Admin\Categories::create');
    $routes->post('categories/create', 'Admin\Categories::store');
    $routes->get('categories/(:num)/edit', 'Admin\Categories::edit/$1');
    $routes->post('categories/(:num)/edit', 'Admin\Categories::update/$1');
    $routes->post('categories/(:num)/delete', 'Admin\Categories::delete/$1');
    $routes->get('enrollments', 'Admin\Enrollments::index');
    $routes->get('payments', 'Admin\Payments::index');
    $routes->get('analytics', 'Admin\Analytics::index');
    $routes->get('settings', 'Admin\Settings::index');
    $routes->post('settings', 'Admin\Settings::update');
    
    // Quality Assurance routes
    $routes->get('quality-assurance', 'Admin\QualityAssurance::index');
    $routes->get('quality-assurance/course-reviews', 'Admin\QualityAssurance::courseReviews');
    $routes->get('quality-assurance/courses/(:num)/review', 'Admin\QualityAssurance::reviewCourse/$1');
    $routes->post('quality-assurance/courses/(:num)/review', 'Admin\QualityAssurance::submitReview/$1');
    $routes->get('quality-assurance/testing-reports', 'Admin\QualityAssurance::testingReports');
    
    // Legal & Compliance routes
    $routes->get('legal-compliance', 'Admin\LegalCompliance::index');
    $routes->get('legal-compliance/legal-issues', 'Admin\LegalCompliance::legalIssues');
    $routes->get('legal-compliance/legal-issues/(:num)', 'Admin\LegalCompliance::viewIssue/$1');
    $routes->post('legal-compliance/legal-issues/(:num)/update', 'Admin\LegalCompliance::updateIssue/$1');
    $routes->get('legal-compliance/terms-management', 'Admin\LegalCompliance::termsManagement');
    $routes->get('legal-compliance/terms-management/create', 'Admin\LegalCompliance::createTerms');
    $routes->post('legal-compliance/terms-management/create', 'Admin\LegalCompliance::createTerms');
    $routes->get('legal-compliance/privacy-management', 'Admin\LegalCompliance::privacyManagement');
    $routes->get('legal-compliance/privacy-management/create', 'Admin\LegalCompliance::createPrivacy');
    $routes->post('legal-compliance/privacy-management/create', 'Admin\LegalCompliance::createPrivacy');
    $routes->get('legal-compliance/copyright-management', 'Admin\LegalCompliance::copyrightManagement');
    $routes->get('legal-compliance/compliance-reports', 'Admin\LegalCompliance::complianceReports');
    $routes->get('legal-compliance/contract-management', 'Admin\LegalCompliance::contractManagement');
    $routes->get('legal-compliance/contract-management/create', 'Admin\LegalCompliance::createContract');
    $routes->post('legal-compliance/contract-management/create', 'Admin\LegalCompliance::createContract');
    
    // Marketing management routes
    $routes->get('marketing', 'Admin\Marketing::index');
    $routes->get('marketing/campaigns', 'Admin\Marketing::campaigns');
    $routes->get('marketing/campaigns/create', 'Admin\Marketing::createCampaign');
    $routes->post('marketing/campaigns/create', 'Admin\Marketing::createCampaign');
    $routes->get('marketing/analytics', 'Admin\Marketing::analytics');
    $routes->get('marketing/email-marketing', 'Admin\Marketing::emailMarketing');
    $routes->get('marketing/email-marketing/send', 'Admin\Marketing::sendEmailCampaign');
    $routes->post('marketing/email-marketing/send', 'Admin\Marketing::sendEmailCampaign');
    $routes->get('marketing/promotional-offers', 'Admin\Marketing::promotionalOffers');
    $routes->get('marketing/promotional-offers/create', 'Admin\Marketing::createOffer');
    $routes->post('marketing/promotional-offers/create', 'Admin\Marketing::createOffer');
    $routes->get('marketing/user-segmentation', 'Admin\Marketing::userSegmentation');

    // Marketing Staff routes
    $routes->group('marketing-staff', ['namespace' => 'App\Controllers\Admin'], function($routes) {
        $routes->get('/', 'MarketingStaff::index');
        $routes->get('campaigns', 'MarketingStaff::campaigns');
        $routes->get('email-marketing', 'MarketingStaff::emailMarketing');
        $routes->get('analytics', 'MarketingStaff::analytics');
        $routes->get('promotional-offers', 'MarketingStaff::promotionalOffers');
    });
    $routes->get('quality-assurance/testing-reports/create', 'Admin\QualityAssurance::createTestReport');
    $routes->post('quality-assurance/testing-reports/create', 'Admin\QualityAssurance::storeTestReport');
    $routes->get('quality-assurance/user-feedback', 'Admin\QualityAssurance::userFeedback');
    $routes->get('quality-assurance/user-feedback/(:num)', 'Admin\QualityAssurance::viewFeedback/$1');
    $routes->post('quality-assurance/user-feedback/(:num)/status', 'Admin\QualityAssurance::updateFeedbackStatus/$1');
    $routes->get('quality-assurance/quality-metrics', 'Admin\QualityAssurance::qualityMetrics');
    $routes->get('quality-assurance/quality-standards', 'Admin\QualityAssurance::qualityStandards');
    $routes->get('storage', 'Admin\Storage::index');
    $routes->post('storage/switch', 'Admin\Storage::switchStorage');
    
    // Purchase management routes
    $routes->get('purchases', 'Admin\Purchases::index');
    $routes->get('purchases/invoice/(:num)', 'Admin\Purchases::downloadInvoice/$1');
    $routes->post('purchases/report', 'Admin\Purchases::generateReport');
    $routes->get('purchases/statement/(:num)?/(:num)?', 'Admin\Purchases::statement/$1/$2');
    $routes->get('purchases/instructor/(:num)?', 'Admin\Purchases::byInstructor/$1');
    $routes->get('purchases/course/(:num)?', 'Admin\Purchases::byCourse/$1');
    $routes->post('purchases/email/(:num)', 'Admin\Purchases::sendPurchaseEmail/$1');
    
    // Staff management routes
    $routes->get('staff', 'Admin\Staff::index');
    $routes->get('staff/create', 'Admin\Staff::create');
    $routes->post('staff/store', 'Admin\Staff::store');
    $routes->get('staff/view/(:num)', 'Admin\Staff::view/$1');
    $routes->get('staff/edit/(:num)', 'Admin\Staff::edit/$1');
    $routes->post('staff/update/(:num)', 'Admin\Staff::update/$1');
    $routes->post('staff/delete/(:num)', 'Admin\Staff::delete/$1');
});

// Course enrollment and payment routes
$routes->group('enroll', ['filter' => 'auth:student'], function($routes) {
    $routes->post('course/(:num)', 'Enrollment::enroll/$1');
    $routes->get('course/(:num)', 'Enrollment::showEnrollmentForm/$1');
    $routes->get('success', 'Enrollment::success');
    $routes->get('cancel', 'Enrollment::cancel');
});

// Payment routes
$routes->group('payment', ['filter' => 'auth'], function($routes) {
    $routes->get('course/(:num)', 'Payment::course/$1');
    $routes->post('course/(:num)', 'Payment::processCoursePayment/$1');
    $routes->get('success', 'Payment::success');
    $routes->get('cancel', 'Payment::cancel');
    $routes->post('stripe/webhook', 'Payment::stripeWebhook');
    $routes->post('paypal/webhook', 'Payment::paypalWebhook');
    $routes->post('maxicash/webhook', 'Payment::maxicashWebhook');
    $routes->get('check-status/(:segment)', 'Payment::checkPaymentStatus/$1');
});

// API routes (public)
$routes->group('api', function($routes) {
    $routes->get('courses', 'Api\Courses::index');
    $routes->get('courses/(:num)', 'Api\Courses::show/$1');
    $routes->get('categories', 'Api\Categories::index');
    $routes->get('instructors', 'Api\Instructors::index');
});

// Search routes
$routes->get('search', 'Search::index');
$routes->get('search/courses', 'Search::courses');
$routes->get('search/instructors', 'Search::instructors');

// Test routes (remove in production)
$routes->get('test/video', 'TestVideo::index');
$routes->get('test/video/player', 'TestVideo::player');

// Static pages
$routes->get('about', 'Pages::about');
$routes->get('contact', 'Pages::contact');
$routes->get('terms', 'Pages::terms');
$routes->get('privacy', 'Pages::privacy');
$routes->get('help', 'Pages::help');
$routes->get('faq', 'Pages::faq');

// Cart and checkout routes
$routes->group('cart', ['filter' => 'auth'], function($routes) {
    $routes->get('/', 'Cart::index');
    $routes->post('add/(:num)', 'Cart::add/$1');
    $routes->post('remove/(:num)', 'Cart::remove/$1');
    $routes->post('clear', 'Cart::clear');
    $routes->get('checkout', 'Cart::checkout');
    $routes->post('checkout', 'Cart::processCheckout');
    $routes->get('success', 'Cart::success');
});

// File upload routes
$routes->post('upload/image', 'Upload::image');
$routes->post('upload/video', 'Upload::video');
$routes->post('upload/document', 'Upload::document');

// Feedback routes
$routes->group('feedback', ['filter' => 'auth'], function($routes) {
    $routes->get('/', 'Feedback::index');
    $routes->post('/', 'Feedback::submit');
    $routes->get('my-feedback', 'Feedback::myFeedback');
    $routes->get('(:num)', 'Feedback::view/$1');
    $routes->post('quick', 'Feedback::quickFeedback');
    $routes->get('bug-report', 'Feedback::bugReport');
    $routes->get('feature-request', 'Feedback::featureRequest');
});

// Error pages
$routes->set404Override(function() {
    return view('errors/html/error_404');
});
$routes->get('error/404', function() {
    return view('errors/html/error_404');
});
$routes->get('error/500', function() {
    return view('errors/html/error_500');
}); 