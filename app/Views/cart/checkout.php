<?= $this->extend('layout/main') ?>

<?= $this->section('content') ?>

<div class="container py-5">
    <div class="row">
        <div class="col-lg-8">
            <!-- Checkout Header -->
            <div class="d-flex align-items-center mb-4">
                <a href="<?= base_url('cart') ?>" class="btn btn-outline-secondary btn-sm me-3">
                    <i class="fas fa-arrow-left me-1"></i>Back to Cart
                </a>
                <h1 class="h3 fw-bold mb-0">Checkout</h1>
            </div>

            <?php if (session()->getFlashdata('error')): ?>
                <div class="alert alert-danger alert-dismissible fade show" role="alert">
                    <i class="fas fa-exclamation-triangle me-2"></i>
                    <?= session()->getFlashdata('error') ?>
                    <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                </div>
            <?php endif; ?>

            <!-- Order Summary -->
            <div class="card border-0 shadow-sm mb-4">
                <div class="card-header bg-transparent border-0">
                    <h5 class="fw-bold mb-0">Order Summary</h5>
                </div>
                <div class="card-body p-0">
                    <div class="list-group list-group-flush">
                        <?php foreach ($cartItems as $item): ?>
                            <div class="list-group-item border-0 d-flex align-items-start p-4">
                                <div class="flex-shrink-0 me-3">
                                    <img src="<?= $item['course']->thumbnail ? base_url('writable/uploads/' . $item['course']->thumbnail) : 'https://via.placeholder.com/80x60/6c757d/ffffff?text=Course' ?>" 
                                         alt="<?= esc($item['course']->title) ?>" 
                                         class="rounded" 
                                         style="width: 80px; height: 60px; object-fit: cover;">
                                </div>
                                <div class="flex-grow-1">
                                    <h6 class="fw-bold mb-1"><?= esc($item['course']->title) ?></h6>
                                    <p class="text-muted mb-0">by <?= esc($item['course']->instructor_name) ?></p>
                                </div>
                                <div class="flex-shrink-0 text-end">
                                    <div class="fw-bold text-primary">$<?= number_format($item['subtotal'], 2) ?></div>
                                </div>
                            </div>
                        <?php endforeach; ?>
                    </div>
                </div>
            </div>

            <!-- Payment Method -->
            <div class="card border-0 shadow-sm mb-4">
                <div class="card-header bg-transparent border-0">
                    <h5 class="fw-bold mb-0">Payment Method</h5>
                </div>
                <div class="card-body">
                    <form action="<?= base_url('cart/processCheckout') ?>" method="post" id="checkout-form">
                        <?= csrf_field() ?>
                        
                        <!-- Payment Options -->
                        <div class="mb-4">
                            <div class="form-check mb-3">
                                <input class="form-check-input" type="radio" name="payment_method" id="maxicash_mobile" value="maxicash_mobile" checked>
                                <label class="form-check-label" for="maxicash_mobile">
                                    <i class="fas fa-mobile-alt me-2 text-primary"></i>
                                    <strong>MaxiCash Mobile Money</strong>
                                </label>
                            </div>
                            
                            <div class="form-check mb-3">
                                <input class="form-check-input" type="radio" name="payment_method" id="maxicash_card" value="maxicash_card">
                                <label class="form-check-label" for="maxicash_card">
                                    <i class="fas fa-credit-card me-2 text-success"></i>
                                    <strong>MaxiCash Credit Card</strong>
                                </label>
                            </div>
                            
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

                        <!-- Complete Order Button -->
                        <div class="d-grid">
                            <button type="submit" class="btn btn-primary btn-lg" id="complete-order-btn">
                                <i class="fas fa-lock me-2"></i>
                                Complete Order - $<?= number_format($total, 2) ?>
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

        <!-- Order Summary Sidebar -->
        <div class="col-lg-4">
            <div class="card border-0 shadow-sm sticky-top" style="top: 20px;">
                <div class="card-header bg-transparent border-0">
                    <h5 class="fw-bold mb-0">Order Summary</h5>
                </div>
                <div class="card-body">
                    <div class="mb-3">
                        <?php foreach ($cartItems as $item): ?>
                            <div class="d-flex justify-content-between align-items-center mb-2">
                                <span class="text-muted"><?= esc($item['course']->title) ?></span>
                                <span class="fw-semibold">$<?= number_format($item['subtotal'], 2) ?></span>
                            </div>
                        <?php endforeach; ?>
                    </div>
                    
                    <hr>
                    
                    <div class="d-flex justify-content-between align-items-center mb-3">
                        <span class="fw-bold">Subtotal</span>
                        <span class="fw-semibold">$<?= number_format($total, 2) ?></span>
                    </div>
                    
                    <div class="d-flex justify-content-between align-items-center mb-3">
                        <span class="text-muted">Tax</span>
                        <span class="text-muted">$0.00</span>
                    </div>
                    
                    <hr>
                    
                    <div class="d-flex justify-content-between align-items-center mb-3">
                        <span class="fw-bold fs-5">Total</span>
                        <span class="fw-bold text-primary fs-5">$<?= number_format($total, 2) ?></span>
                    </div>
                    
                    <div class="alert alert-info">
                        <i class="fas fa-info-circle me-2"></i>
                        <small>You'll get lifetime access to all purchased courses</small>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<script>
document.getElementById('checkout-form').addEventListener('submit', function(e) {
    const completeBtn = document.getElementById('complete-order-btn');
    completeBtn.disabled = true;
    completeBtn.innerHTML = '<i class="fas fa-spinner fa-spin me-2"></i>Processing...';
});
</script>

<?= $this->endSection() ?> 