<?php $__env->startSection('content'); ?>
<div class="page-container">
    <h1>Checkout</h1>

    <?php if(session('message')): ?>
        <div class="flash-message"><?php echo e(session('message')); ?></div>
    <?php endif; ?>

    <div class="cart-layout">
        
        <form class="form-wrapper" action="<?php echo e(route('checkout.store')); ?>" method="POST" style="margin:0">
            <?php echo csrf_field(); ?>

            <h2 style="margin-bottom:10px;">Contact</h2>
            <div class="form-group">
                <label for="email">Email</label>
                <input id="email" name="email" value="<?php echo e(old('email', auth()->user()->email ?? '')); ?>" required>
                <?php $__errorArgs = ['email'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?> <div class="form-error"><?php echo e($message); ?></div> <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>
            </div>

            <div class="form-group">
                <label for="phone">Phone</label>
                <input id="phone" name="phone" value="<?php echo e(old('phone')); ?>" required>
                <?php $__errorArgs = ['phone'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?> <div class="form-error"><?php echo e($message); ?></div> <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>
            </div>

            <h2 style="margin:20px 0 10px;">Shipping address</h2>
            <div class="form-group" style="display:grid;grid-template-columns:1fr 1fr;gap:15px;">
                <div>
                    <label for="first_name">First name</label>
                    <input id="first_name" name="first_name" value="<?php echo e(old('first_name')); ?>" required>
                    <?php $__errorArgs = ['first_name'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?> <div class="form-error"><?php echo e($message); ?></div> <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>
                </div>
                <div>
                    <label for="last_name">Last name</label>
                    <input id="last_name" name="last_name" value="<?php echo e(old('last_name')); ?>" required>
                    <?php $__errorArgs = ['last_name'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?> <div class="form-error"><?php echo e($message); ?></div> <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>
                </div>
            </div>

            <div class="form-group">
                <label for="address">Address</label>
                <input id="address" name="address" value="<?php echo e(old('address')); ?>" required>
                <?php $__errorArgs = ['address'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?> <div class="form-error"><?php echo e($message); ?></div> <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>
            </div>

            <div class="form-group" style="display:grid;grid-template-columns:1fr 1fr 1fr;gap:15px;">
                <div>
                    <label for="city">City</label>
                    <input id="city" name="city" value="<?php echo e(old('city')); ?>" required>
                    <?php $__errorArgs = ['city'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?> <div class="form-error"><?php echo e($message); ?></div> <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>
                </div>
                <div>
                    <label for="state">State/Province</label>
                    <input id="state" name="state" value="<?php echo e(old('state')); ?>">
                    <?php $__errorArgs = ['state'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?> <div class="form-error"><?php echo e($message); ?></div> <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>
                </div>
                <div>
                    <label for="postal_code">Postal Code</label>
                    <input id="postal_code" name="postal_code" value="<?php echo e(old('postal_code')); ?>" required>
                    <?php $__errorArgs = ['postal_code'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?> <div class="form-error"><?php echo e($message); ?></div> <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>
                </div>
            </div>

            <div class="form-group">
                <label for="country">Country</label>
                <input id="country" name="country" value="<?php echo e(old('country', 'Egypt')); ?>" required>
                <?php $__errorArgs = ['country'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?> <div class="form-error"><?php echo e($message); ?></div> <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>
            </div>

            <button class="checkout-btn" type="submit">Place order</button>
        </form>

        
        <aside class="order-summary">
            <h3>Order Summary</h3>

            <?php $__currentLoopData = $cart; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $id => $item): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                <div class="summary-row">
                    <div>
                        <div class="cart-product-name"><?php echo e($item['name']); ?></div>
                        <div style="color:#666">Qty: <?php echo e($item['quantity']); ?></div>
                    </div>
                    <div class="text-right">$<?php echo e(number_format($item['price'] * $item['quantity'], 2)); ?></div>
                </div>
            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>

            <div class="summary-row">
                <span>Subtotal</span>
                <span class="text-right">$<?php echo e(number_format($subtotal, 2)); ?></span>
            </div>
            <div class="summary-row">
                <span>Shipping</span>
                <span class="text-right"><?php echo e($shipping == 0 ? 'Free' : '$'.number_format($shipping, 2)); ?></span>
            </div>
            <div class="summary-row">
                <span>Tax</span>
                <span class="text-right">$<?php echo e(number_format($tax, 2)); ?></span>
            </div>

            <div class="summary-total">
                <span>Total</span>
                <span class="text-right">$<?php echo e(number_format($total, 2)); ?></span>
            </div>
        </aside>
    </div>
</div>
<?php $__env->stopSection(); ?>
<?php echo $__env->make('layouts.app', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH D:\Projects\my-clothing-store\resources\views/checkout.blade.php ENDPATH**/ ?>