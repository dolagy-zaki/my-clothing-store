<?php $__env->startSection('content'); ?>
<div class="page-container">

    
    <div class="product-detail-container">

        
        <div class="product-detail-image">
            <img
                src="<?php echo e($product->image_url ? asset($product->image_url) : asset('images/placeholder.png')); ?>"
                alt="<?php echo e($product->name); ?>"
                loading="lazy"
                referrerpolicy="no-referrer"
                onerror="this.onerror=null;this.src='<?php echo e(asset('images/placeholder.png')); ?>';"
            >
        </div>

        
        <div class="product-detail-info">
            <h1><?php echo e($product->name ?? 'Unnamed Product'); ?></h1>
            <p class="price">$<?php echo e(number_format($product->price, 2)); ?></p>
            <p class="description"><?php echo e($product->description ?? 'No description available.'); ?></p>
            <p><strong>Category:</strong> <?php echo e(ucfirst($product->category ?? 'Uncategorized')); ?></p>
            <p><strong>In Stock:</strong> <?php echo e($product->stock ?? 0); ?></p>

            
            <?php if(Auth::check()): ?>
                <form action="<?php echo e(route('cart.add', $product->id)); ?>" method="POST" <?php if($product->stock <= 0): ?> disabled <?php endif; ?>>
                    <?php echo csrf_field(); ?>
                    <button type="submit" class="add-to-cart-btn" <?php if($product->stock <= 0): ?> disabled <?php endif; ?>>
                        Add to Cart
                    </button>
                </form>
            <?php else: ?>
                <button type="button" class="add-to-cart-btn"
                    <?php if($product->stock <= 0): ?> disabled <?php endif; ?>
                    onclick="Swal.fire('Login Required', 'Please log in to add items to your cart.', 'warning')">
                    Add to Cart
                </button>
            <?php endif; ?>
        </div>

    </div> 

</div>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('layouts.app', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH D:\Projects\my-clothing-store\resources\views/products/show.blade.php ENDPATH**/ ?>