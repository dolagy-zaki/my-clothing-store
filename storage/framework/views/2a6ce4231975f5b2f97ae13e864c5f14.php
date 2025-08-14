<?php $__env->startSection('content'); ?>
<div class="page-container">
    <h1><?php echo e(ucfirst($categoryName ?? $category ?? $slug ?? 'Category')); ?> Category</h1>

    <div class="product-grid">
        <?php $__empty_1 = true; $__currentLoopData = $products; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $product): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
            <div class="product-card">
                <a href="<?php echo e(route('product.show', $product->id)); ?>">
                    <img
                        src="<?php echo e($product->image_url ? asset($product->image_url) : asset('images/placeholder.png')); ?>"
                        alt="<?php echo e($product->name); ?>"
                        onerror="this.onerror=null;this.src='<?php echo e(asset('images/placeholder.png')); ?>';">
                </a>
                <div class="card-content">
                    <h3><?php echo e($product->name); ?></h3>
                    <p>$<?php echo e(number_format($product->price, 2)); ?></p>

                    <?php if(Auth::check()): ?>
                        <form action="<?php echo e(route('cart.add', $product->id)); ?>" method="POST">
                            <?php echo csrf_field(); ?>
                            <button type="submit" class="add-to-cart-btn">Add to Cart</button>
                        </form>
                    <?php else: ?>
                        <button type="button" class="add-to-cart-btn"
                            onclick="Swal.fire('Login Required', 'Please log in to add items to your cart.', 'warning')">
                            Add to Cart
                        </button>
                    <?php endif; ?>
                </div>
            </div>
        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
            <p>No products found in this category.</p>
        <?php endif; ?>
    </div>
</div>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('layouts.app', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH D:\Projects\my-clothing-store\resources\views/products/category.blade.php ENDPATH**/ ?>