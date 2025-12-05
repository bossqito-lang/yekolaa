<?= $this->extend('layout/main') ?>

<?= $this->section('content') ?>

<div class="container py-5">
    <div class="row">
        <div class="col-lg-8">
            <!-- Cart Header -->
            <div class="d-flex align-items-center justify-content-between mb-4">
                <h1 class="h3 fw-bold mb-0">Shopping Cart</h1>
                <span class="badge bg-primary fs-6"><?= $itemCount ?> item<?= $itemCount != 1 ? 's' : '' ?></span>
            </div>

            <?php if (session()->getFlashdata('error')): ?>
                <div class="alert alert-danger alert-dismissible fade show" role="alert">
                    <i class="fas fa-exclamation-triangle me-2"></i>
                    <?= session()->getFlashdata('error') ?>
                    <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                </div>
            <?php endif; ?>

            <?php if (session()->getFlashdata('success')): ?>
                <div class="alert alert-success alert-dismissible fade show" role="alert">
                    <i class="fas fa-check-circle me-2"></i>
                    <?= session()->getFlashdata('success') ?>
                    <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                </div>
            <?php endif; ?>

            <?php if (empty($cartItems)): ?>
                <!-- Empty Cart -->
                <div class="card border-0 shadow-sm">
                    <div class="card-body text-center py-5">
                        <i class="fas fa-shopping-cart fa-3x text-muted mb-3"></i>
                        <h4 class="text-muted mb-3">Your cart is empty</h4>
                        <p class="text-muted mb-4">Start exploring our courses and add them to your cart to begin learning!</p>
                        <a href="<?= base_url('courses') ?>" class="btn btn-primary">
                            <i class="fas fa-search me-2"></i>Browse Courses
                        </a>
                    </div>
                </div>
            <?php else: ?>
                <!-- Cart Items -->
                <div class="card border-0 shadow-sm">
                    <div class="card-body p-0">
                        <div class="list-group list-group-flush">
                            <?php foreach ($cartItems as $item): ?>
                                <div class="list-group-item border-0 d-flex align-items-start p-4">
                                    <div class="flex-shrink-0 me-3">
                                        <img src="<?= $item['course']->thumbnail ? base_url('writable/uploads/' . $item['course']->thumbnail) : 'https://via.placeholder.com/120x80/6c757d/ffffff?text=Course' ?>" 
                                             alt="<?= esc($item['course']->title) ?>" 
                                             class="rounded" 
                                             style="width: 120px; height: 80px; object-fit: cover;">
                                    </div>
                                    <div class="flex-grow-1 me-3">
                                        <h5 class="fw-bold mb-1"><?= esc($item['course']->title) ?></h5>
                                        <p class="text-muted mb-2">by <?= esc($item['course']->instructor_name) ?></p>
                                        <div class="d-flex align-items-center mb-2">
                                            <div class="text-warning me-2">
                                                <i class="fas fa-star"></i>
                                                <i class="fas fa-star"></i>
                                                <i class="fas fa-star"></i>
                                                <i class="fas fa-star"></i>
                                                <i class="fas fa-star"></i>
                                            </div>
                                            <small class="text-muted">(4.8 rating)</small>
                                        </div>
                                        <div class="row">
                                            <div class="col-md-6">
                                                <small class="text-muted d-block">Category</small>
                                                <span class="fw-semibold"><?= esc($item['course']->category_name ?? 'General') ?></span>
                                            </div>
                                            <div class="col-md-6">
                                                <small class="text-muted d-block">Duration</small>
                                                <span class="fw-semibold">6 hours</span>
                                            </div>
                                        </div>
                                    </div>
                                    <div class="flex-shrink-0 text-end">
                                        <div class="fw-bold text-primary fs-5 mb-2">$<?= number_format($item['subtotal'], 2) ?></div>
                                        <form action="<?= base_url('cart/remove/' . $item['course']->id) ?>" method="post" class="d-inline">
                                            <?= csrf_field() ?>
                                            <button type="submit" class="btn btn-outline-danger btn-sm" onclick="return confirm('Remove this course from cart?')">
                                                <i class="fas fa-trash me-1"></i>Remove
                                            </button>
                                        </form>
                                    </div>
                                </div>
                            <?php endforeach; ?>
                        </div>
                    </div>
                </div>

                <!-- Cart Actions -->
                <div class="d-flex justify-content-between align-items-center mt-4">
                    <form action="<?= base_url('cart/clear') ?>" method="post" class="d-inline">
                        <?= csrf_field() ?>
                        <button type="submit" class="btn btn-outline-secondary" onclick="return confirm('Clear all items from cart?')">
                            <i class="fas fa-trash me-2"></i>Clear Cart
                        </button>
                    </form>
                    <a href="<?= base_url('courses') ?>" class="btn btn-outline-primary">
                        <i class="fas fa-plus me-2"></i>Add More Courses
                    </a>
                </div>
            <?php endif; ?>
        </div>

        <!-- Cart Summary -->
        <div class="col-lg-4">
            <div class="card border-0 shadow-sm sticky-top" style="top: 20px;">
                <div class="card-header bg-transparent border-0">
                    <h5 class="fw-bold mb-0">Order Summary</h5>
                </div>
                <div class="card-body">
                    <?php if (!empty($cartItems)): ?>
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
                            <span class="fw-bold">Total</span>
                            <span class="fw-bold text-primary fs-5">$<?= number_format($total, 2) ?></span>
                        </div>
                        
                        <div class="d-grid">
                            <a href="<?= base_url('cart/checkout') ?>" class="btn btn-primary btn-lg">
                                <i class="fas fa-credit-card me-2"></i>Proceed to Checkout
                            </a>
                        </div>
                        
                        <div class="text-center mt-3">
                            <small class="text-muted">
                                <i class="fas fa-lock me-1"></i>
                                Secure checkout powered by MaxiCash
                            </small>
                        </div>
                    <?php else: ?>
                        <div class="text-center py-4">
                            <i class="fas fa-shopping-bag fa-2x text-muted mb-3"></i>
                            <p class="text-muted mb-0">No items in cart</p>
                        </div>
                    <?php endif; ?>
                </div>
            </div>
        </div>
    </div>
</div>

<?= $this->endSection() ?> 