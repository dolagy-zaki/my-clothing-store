<?php $__env->startSection('content'); ?>
<div class="page-container">
    <section class="hero-section">
        <div class="hero-content">
            <h1>Welcome to AURA</h1>
            <p>Discover our exclusive collection for men and women</p>
        </div>
    </section>

    <section class="category-showcase">
        <a href="<?php echo e(route('product.category', 'women')); ?>" class="category-card women">
            <div class="card-content">
                <h2>Women</h2>
                <span>Shop Now</span>
            </div>
        </a>

        <a href="<?php echo e(route('product.category', 'men')); ?>" class="category-card men">
            <div class="card-content">
                <h2>Men</h2>
                <span>Shop Now</span>
            </div>
        </a>
    </section>

    <h2 class="section-title">Our Latest Products</h2>

    <section class="product-grid">
        <?php $__currentLoopData = $products; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $product): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
            <div class="product-card">
                <a href="<?php echo e(route('product.show', $product->id)); ?>">
                    <img
                        src="<?php echo e($product->image_url ? asset($product->image_url) : asset('images/placeholder.png')); ?>"
                        alt="<?php echo e($product->name); ?>"
                        loading="lazy"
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
        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
    </section>
</div>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('layouts.app', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH D:\Projects\my-clothing-store\resources\views/products/index.blade.php ENDPATH**/ ?>