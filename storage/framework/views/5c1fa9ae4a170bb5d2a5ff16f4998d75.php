

<?php $__env->startSection('content'); ?>
<div class="page-container">
    <h1>Your Shopping Cart</h1>

    <?php if(session('cart') && count(session('cart')) > 0): ?>
        <div class="cart-layout">
            <div class="cart-items-wrapper">
                <table class="cart-table">
                    <thead>
                        <tr>
                            <th colspan="2">Product</th>
                            <th>Price</th>
                            <th>Quantity</th>
                            <th class="text-right">Subtotal</th>
                            <th></th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php $total = 0; ?>
                        <?php $__currentLoopData = session('cart'); $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $id => $details): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                            <?php 
                                $subtotal = $details['price'] * $details['quantity']; 
                                $total += $subtotal; 
                            ?>
                            <tr>
                                <td style="width: 100px;">
                                    <img src="<?php echo e($details['image_url']); ?>" alt="<?php echo e($details['name']); ?>" class="cart-product-image">
                                </td>
                                <td>
                                    <p class="cart-product-name"><?php echo e($details['name']); ?></p>
                                </td>
                                <td data-th="Price">$<?php echo e(number_format($details['price'], 2)); ?></td>
                                <td data-th="Quantity">
                                    <form action="<?php echo e(route('cart.update', $id)); ?>" method="POST" class="update-form">
                                        <?php echo csrf_field(); ?>
                                        <input type="number" value="<?php echo e($details['quantity']); ?>" name="quantity" min="1" class="quantity-input">
                                        <button type="submit" class="update-btn">Update</button>
                                    </form>
                                </td>
                                <td data-th="Subtotal" class="text-right">$<?php echo e(number_format($subtotal, 2)); ?></td>
                                <td class="text-center">
                                    <form action="<?php echo e(route('cart.remove', $id)); ?>" method="POST" class="remove-form">
                                        <?php echo csrf_field(); ?>
                                        <button type="submit" class="trash-btn" aria-label="Remove item">
                                            <i class="fa-solid fa-trash"></i>
                                        </button>
                                    </form>
                                </td>
                            </tr>
                        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                    </tbody>
                </table>
            </div>

            <div class="order-summary-wrapper">
                <div class="order-summary">
                    <h3>Order Summary</h3>
                    <div class="summary-row">
                        <span>Subtotal</span>
                        <span>$<?php echo e(number_format($total, 2)); ?></span>
                    </div>
                    <div class="summary-row">
                        <span>Shipping</span>
                        <span>Free</span>
                    </div>
                    <div class="summary-total">
                        <span>Total</span>
                        <span>$<?php echo e(number_format($total, 2)); ?></span>
                    </div>
                    <a href="<?php echo e(route('checkout.show')); ?>" class="checkout-btn">Proceed to Checkout</a>
                </div>
            </div>
        </div>
    <?php else: ?>
        <div class="cart-empty">
            <p>Your cart is currently empty.</p>
            <a href="<?php echo e(route('home')); ?>" class="button-primary">Continue Shopping</a>
        </div>
    <?php endif; ?>
</div>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('layouts.app', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH D:\Projects\my-clothing-store\resources\views/cart/show.blade.php ENDPATH**/ ?>