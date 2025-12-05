<?= $this->extend('layout/main') ?>

<?= $this->section('content') ?>

<div class="container py-5">
    <div class="row justify-content-center">
        <div class="col-lg-8">
            <!-- Course Details Card -->
            <div class="card border-0 shadow-sm mb-4">
                <div class="card-body">
                    <div class="row">
                        <div class="col-md-4">
                            <img src="<?= $course->thumbnail ? base_url('writable/uploads/' . $course->thumbnail) : 'https://via.placeholder.com/300x200/6c757d/ffffff?text=Course' ?>" 
                                 alt="<?= esc($course->title) ?>" class="img-fluid rounded">
                        </div>
                        <div class="col-md-8">
                            <h3 class="fw-bold mb-2"><?= esc($course->title) ?></h3>
                            <p class="text-muted mb-3">by <?= esc($course->instructor_name) ?></p>
                            
                            <div class="row mb-3">
                                <div class="col-6">
                                    <small class="text-muted d-block">Category</small>
                                    <span class="fw-semibold"><?= esc($course->category_name ?? 'General') ?></span>
                                </div>
                                <div class="col-6">
                                    <small class="text-muted d-block">Duration</small>
                                    <span class="fw-semibold">6 hours</span>
                                </div>
                            </div>
                            
                            <div class="row mb-3">
                                <div class="col-6">
                                    <small class="text-muted d-block">Lessons</small>
                                    <span class="fw-semibold">24 lessons</span>
                                </div>
                                <div class="col-6">
                                    <small class="text-muted d-block">Level</small>
                                    <span class="fw-semibold">Beginner</span>
                                </div>
                            </div>
                            
                            <div class="d-flex align-items-center mb-3">
                                <div class="text-warning me-2">
                                    <i class="fas fa-star"></i>
                                    <i class="fas fa-star"></i>
                                    <i class="fas fa-star"></i>
                                    <i class="fas fa-star"></i>
                                    <i class="fas fa-star"></i>
                                </div>
                                <span class="text-muted">(4.8 rating)</span>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Payment Form -->
            <div class="card border-0 shadow-sm">
                <div class="card-header bg-transparent border-0">
                    <h4 class="fw-bold mb-0">Complete Your Purchase</h4>
                </div>
                <div class="card-body">
                    <?php if (session()->getFlashdata('error')): ?>
                        <div class="alert alert-danger alert-dismissible fade show" role="alert">
                            <i class="fas fa-exclamation-triangle me-2"></i>
                            <?= session()->getFlashdata('error') ?>
                            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                        </div>
                    <?php endif; ?>

                    <form action="<?= base_url('payment/course/' . $course->id) ?>" method="post" id="payment-form">
                        <?= csrf_field() ?>
                        
                        <!-- Payment Summary -->
                        <div class="row mb-4">
                            <div class="col-md-6">
                                <div class="bg-light p-3 rounded">
                                    <h6 class="fw-bold mb-3">Order Summary</h6>
                                    <div class="d-flex justify-content-between mb-2">
                                        <span>Course Price</span>
                                        <span><?= $maxiCashConfig->getCurrencySymbol($maxiCashConfig->defaultCurrency) ?><?= number_format($course->price, 2) ?></span>
                                    </div>
                                    <div class="d-flex justify-content-between mb-2">
                                        <span>Tax</span>
                                        <span><?= $maxiCashConfig->getCurrencySymbol($maxiCashConfig->defaultCurrency) ?>0.00</span>
                                    </div>
                                    <hr>
                                    <div class="d-flex justify-content-between fw-bold">
                                        <span>Total</span>
                                        <span class="text-primary"><?= $maxiCashConfig->getCurrencySymbol($maxiCashConfig->defaultCurrency) ?><?= number_format($course->price, 2) ?></span>
                                    </div>
                                </div>
                            </div>
                            
                            <div class="col-md-6">
                                <div class="bg-light p-3 rounded">
                                    <h6 class="fw-bold mb-3">What You'll Get</h6>
                                    <ul class="list-unstyled mb-0">
                                        <li class="mb-2"><i class="fas fa-check text-success me-2"></i>Lifetime access to course content</li>
                                        <li class="mb-2"><i class="fas fa-check text-success me-2"></i>Certificate of completion</li>
                                        <li class="mb-2"><i class="fas fa-check text-success me-2"></i>Downloadable resources</li>
                                        <li class="mb-2"><i class="fas fa-check text-success me-2"></i>30-day money-back guarantee</li>
                                    </ul>
                                </div>
                            </div>
                        </div>

                        <!-- Payment Method Selection -->
                        <div class="mb-4">
                            <h6 class="fw-bold mb-3">Select Payment Method</h6>
                            
                            <!-- MaxiCash Mobile Money -->
                            <div class="form-check mb-3">
                                <input class="form-check-input" type="radio" name="payment_method" id="maxicash_mobile" value="maxicash_mobile" checked>
                                <label class="form-check-label" for="maxicash_mobile">
                                    <i class="fas fa-mobile-alt me-2 text-primary"></i>
                                    <strong>MaxiCash Mobile Money</strong>
                                </label>
                            </div>
                            
                            <!-- Mobile Money Options (shown when MaxiCash Mobile is selected) -->
                            <div id="mobile-money-options" class="ms-4 mb-3">
                                <div class="row">
                                    <div class="col-md-6 mb-3">
                                        <label class="form-label fw-semibold">Mobile Money Provider</label>
                                        <select class="form-select" name="pay_type" id="pay_type" required>
                                            <option value="">Select Provider</option>
                                            <option value="1">Airtel Money</option>
                                            <option value="2">M-Pesa</option>
                                            <option value="3">Orange Money</option>
                                            <option value="51">RAKKACash</option>
                                            <option value="52">AfriMoney</option>
                                        </select>
                                    </div>
                                    <div class="col-md-6 mb-3">
                                        <label class="form-label fw-semibold">Phone Number</label>
                                        <input type="tel" class="form-control" name="phone" id="phone" 
                                               placeholder="e.g., 243824707127" required>
                                        <small class="text-muted">Enter your mobile money phone number</small>
                                    </div>
                                </div>
                            </div>
                            
                            <!-- MaxiCash Credit Card -->
                            <div class="form-check mb-3">
                                <input class="form-check-input" type="radio" name="payment_method" id="maxicash_card" value="maxicash_card">
                                <label class="form-check-label" for="maxicash_card">
                                    <i class="fas fa-credit-card me-2 text-success"></i>
                                    <strong>MaxiCash Credit Card</strong>
                                </label>
                            </div>
                            
                            <!-- Credit Card Options (shown when MaxiCash Card is selected) -->
                            <div id="credit-card-options" class="ms-4 mb-3" style="display: none;">
                                <div class="row">
                                    <div class="col-md-6 mb-3">
                                        <label class="form-label fw-semibold">First Name</label>
                                        <input type="text" class="form-control" name="first_name" id="first_name" 
                                               placeholder="Enter first name">
                                    </div>
                                    <div class="col-md-6 mb-3">
                                        <label class="form-label fw-semibold">Last Name</label>
                                        <input type="text" class="form-control" name="last_name" id="last_name" 
                                               placeholder="Enter last name">
                                    </div>
                                </div>
                                <div class="row">
                                    <div class="col-md-6 mb-3">
                                        <label class="form-label fw-semibold">Email</label>
                                        <input type="email" class="form-control" name="email" id="email" 
                                               placeholder="Enter email address">
                                    </div>
                                    <div class="col-md-6 mb-3">
                                        <label class="form-label fw-semibold">Phone Number</label>
                                        <input type="tel" class="form-control" name="card_phone" id="card_phone" 
                                               placeholder="Enter phone number">
                                    </div>
                                </div>
                                <div class="row">
                                    <div class="col-md-6 mb-3">
                                        <label class="form-label fw-semibold">Card Number</label>
                                        <input type="text" class="form-control" name="card_number" id="card_number" 
                                               placeholder="1234 5678 9012 3456" maxlength="19">
                                    </div>
                                    <div class="col-md-3 mb-3">
                                        <label class="form-label fw-semibold">Expiry Date</label>
                                        <input type="text" class="form-control" name="card_expiry" id="card_expiry" 
                                               placeholder="MM/YYYY" maxlength="7">
                                    </div>
                                    <div class="col-md-3 mb-3">
                                        <label class="form-label fw-semibold">CVV</label>
                                        <input type="text" class="form-control" name="card_cvv" id="card_cvv" 
                                               placeholder="123" maxlength="4">
                                    </div>
                                </div>
                            </div>
                            
                            <!-- Legacy Payment Methods -->
                            <div class="form-check mb-3">
                                <input class="form-check-input" type="radio" name="payment_method" id="credit_card" value="credit_card">
                                <label class="form-check-label" for="credit_card">
                                    <i class="fab fa-cc-visa me-2"></i>
                                    <i class="fab fa-cc-mastercard me-2"></i>
                                    <i class="fab fa-cc-amex me-2"></i>
                                    Credit Card (Legacy)
                                </label>
                            </div>
                            
                            <div class="form-check mb-3">
                                <input class="form-check-input" type="radio" name="payment_method" id="paypal" value="paypal">
                                <label class="form-check-label" for="paypal">
                                    <i class="fab fa-paypal me-2"></i>
                                    PayPal (Legacy)
                                </label>
                            </div>
                            
                            <div class="form-check">
                                <input class="form-check-input" type="radio" name="payment_method" id="stripe" value="stripe">
                                <label class="form-check-label" for="stripe">
                                    <i class="fas fa-credit-card me-2"></i>
                                    Stripe (Legacy)
                                </label>
                            </div>
                        </div>

                        <!-- Terms and Conditions -->
                        <div class="mb-4">
                            <div class="form-check">
                                <input class="form-check-input" type="checkbox" id="terms" required>
                                <label class="form-check-label" for="terms">
                                    I agree to the <a href="<?= base_url('terms') ?>" target="_blank">Terms of Service</a> and <a href="<?= base_url('privacy') ?>" target="_blank">Privacy Policy</a>
                                </label>
                            </div>
                        </div>

                        <!-- Payment Button -->
                        <div class="d-grid">
                            <button type="submit" class="btn btn-primary btn-lg" id="pay-button">
                                <i class="fas fa-lock me-2"></i>
                                Pay <?= $maxiCashConfig->getCurrencySymbol($maxiCashConfig->defaultCurrency) ?><?= number_format($course->price, 2) ?> - Enroll Now
                            </button>
                        </div>
                        
                        <div class="text-center mt-3">
                            <small class="text-muted">
                                <i class="fas fa-shield-alt me-1"></i>
                                Your payment is secure and encrypted
                            </small>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>

<script>
// Payment method toggle
document.querySelectorAll('input[name="payment_method"]').forEach(function(radio) {
    radio.addEventListener('change', function() {
        const mobileOptions = document.getElementById('mobile-money-options');
        const cardOptions = document.getElementById('credit-card-options');
        
        if (this.value === 'maxicash_mobile') {
            mobileOptions.style.display = 'block';
            cardOptions.style.display = 'none';
        } else if (this.value === 'maxicash_card') {
            mobileOptions.style.display = 'none';
            cardOptions.style.display = 'block';
        } else {
            mobileOptions.style.display = 'none';
            cardOptions.style.display = 'none';
        }
    });
});

// Card number formatting
document.getElementById('card_number').addEventListener('input', function(e) {
    let value = e.target.value.replace(/\s+/g, '').replace(/[^0-9]/gi, '');
    let formattedValue = value.match(/.{1,4}/g)?.join(' ') || value;
    e.target.value = formattedValue;
});

// Expiry date formatting
document.getElementById('card_expiry').addEventListener('input', function(e) {
    let value = e.target.value.replace(/\D/g, '');
    if (value.length >= 2) {
        value = value.substring(0, 2) + '/' + value.substring(2, 6);
    }
    e.target.value = value;
});

// CVV formatting
document.getElementById('card_cvv').addEventListener('input', function(e) {
    e.target.value = e.target.value.replace(/\D/g, '');
});

// Form submission
document.getElementById('payment-form').addEventListener('submit', function(e) {
    const payButton = document.getElementById('pay-button');
    const selectedMethod = document.querySelector('input[name="payment_method"]:checked');
    
    if (!selectedMethod) {
        e.preventDefault();
        alert('Please select a payment method');
        return;
    }
    
    // Validate required fields based on payment method
    if (selectedMethod.value === 'maxicash_mobile') {
        const payType = document.getElementById('pay_type').value;
        const phone = document.getElementById('phone').value;
        
        if (!payType || !phone) {
            e.preventDefault();
            alert('Please select a mobile money provider and enter your phone number');
            return;
        }
    } else if (selectedMethod.value === 'maxicash_card') {
        const firstName = document.getElementById('first_name').value;
        const lastName = document.getElementById('last_name').value;
        const email = document.getElementById('email').value;
        const cardNumber = document.getElementById('card_number').value;
        const cardExpiry = document.getElementById('card_expiry').value;
        const cardCvv = document.getElementById('card_cvv').value;
        
        if (!firstName || !lastName || !email || !cardNumber || !cardExpiry || !cardCvv) {
            e.preventDefault();
            alert('Please fill in all credit card details');
            return;
        }
    }
    
    payButton.disabled = true;
    payButton.innerHTML = '<i class="fas fa-spinner fa-spin me-2"></i>Processing Payment...';
});
</script>

<?= $this->endSection() ?> 