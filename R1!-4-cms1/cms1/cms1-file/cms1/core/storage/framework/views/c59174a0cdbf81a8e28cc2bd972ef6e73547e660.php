

<?php $__env->startSection('meta-keywords', "$product->meta_tags"); ?>
<?php $__env->startSection('meta-description', "$product->meta_description"); ?>
<?php $__env->startSection('content'); ?>

	<!--Main Breadcrumb Area Start -->
	<div class="main-breadcrumb-area" style="background-image : url('<?php echo e(asset('assets/front/img/' . $commonsetting->breadcrumb_image)); ?>');">
        <div class="overlay"></div>
		<div class="container">
			<div class="row">
				<div class="col-lg-12">
					<h1 class="pagetitle">
						<?php echo e($product->title); ?>

					</h1>
					<ul class="pages">
						<li>
							<a href="<?php echo e(route('front.index')); ?>">
								<?php echo e(__('Home')); ?>

							</a>
						</li>
						<li class="active">
							<a href="<?php echo e(route('front.products')); ?>">
								<?php echo e(__('Shop')); ?>

							</a>
						</li>
						<li class="active">
							<a href="#">
								<?php echo e($product->title); ?>

							</a>
						</li>
					</ul>
				</div>
			</div>
		</div>
	</div>
	<!--Main Breadcrumb Area End -->

  <!-- Product Details Section Start -->
  <section class="product-details-section">
    <div class="container">
      <div class="row">
        <div class="col-lg-5">
          <div class="product-image">
              <img src="<?php echo e(asset('assets/front/img/'.$product->image)); ?>" alt="">
          </div>
        </div>
        <div class="col-lg-7">
          <div class="right-area">
            <div class="product-info">
              <div class="product-title-area">
                <h1 class="product-title"><?php echo e($product->title); ?></h1>
              </div>
              <?php if($product->stock >0): ?>
              <span class="badge badge-success">
                <i class="far fa-check-circle"></i> <?php echo e(__('In Stock')); ?>

              </span>
            <?php else: ?>
            <span class="badge badge-danger">
              <i class="far fa-times-circle"></i> <?php echo e(__('Out of Stock')); ?>

              </span>
            <?php endif; ?>
              <div class="product-price">
                <p class="price"><?php echo e(Helper::showCurrencyPrice($product->current_price)); ?> <small><del><?php echo e(Helper::showCurrencyPrice($product->previous_price)); ?></del></small></p>
              </div>

              <div class="short-info">
                <p>
                    <?php echo $product->short_description; ?>

                </p>
              </div>

              <div class="qtySelector">
                <i class="fas fa-minus decreaseQty subclick"></i>
                <input type="text" class="qtyValue cart-amount" value="1" />
                <i class="fas fa-plus increaseQty addclick"></i>
                <input type="hidden" value="<?php echo e($product->stock); ?>" id="current_stock">
              </div>

              <div class="cart-buttons">
                <?php if(Auth::user()): ?>
                    <a data-href="<?php echo e(route('add.cart',$product->id)); ?>" href="#" class="mybtn1 add-cart-btn first cart-link"> <?php echo e(__('Add to Cart')); ?> <i class="fas fa-shopping-cart"></i></a>
                <?php else: ?>
                    <a href="<?php echo e(route('user.login')); ?>" class="mybtn1"><?php echo e(__('Add to Cart')); ?></a>
                <?php endif; ?>
              </div>
              <?php if($commonsetting->is_blog_share_links): ?>
              <div class="share-product">
                <h4><?php echo e(__('Social Share :')); ?></h4>
                <div class="tag-social-link ">
                  <!-- AddToAny BEGIN -->
                  <div class="a2a_kit a2a_kit_size_32 a2a_default_style d-inline-block">
                  <a class="a2a_button_facebook"></a>
                  <a class="a2a_button_twitter"></a>
                  <a class="a2a_button_email"></a>
                  <a class="a2a_dd" href="https://www.addtoany.com/share"></a>
                  </div>
                  <script async src="https://static.addtoany.com/menu/page.js"></script>
                  <!-- AddToAny END -->
                </div>
              </div>
              <?php endif; ?>
            </div>
          </div>
        </div>
      </div>
      <div class="row">
        <div class="col-lg-12">
            <div class="product-desc">
                <h4 class="heading-title"><?php echo e(__("Description :")); ?></h4>
                <?php echo $product->description; ?>

            </div>
        </div>
        <div class="col-lg-12">
          <div class="discus-comment-box">
						<?php if($commonsetting->is_disqus	== 1): ?>
						<div id="disqus_thread" class="mt-5"></div>
						<script>
							(function() { // DON'T EDIT BELOW THIS LINE
							var d = document, s = d.createElement('script');
							s.src = '//<?php echo e($commonsetting->disqus); ?>.disqus.com/embed.js';
							s.setAttribute('data-timestamp', +new Date());
							(d.head || d.body).appendChild(s);
							})();
						</script>
					<?php endif; ?> 
						</div> 
        </div>
      </div>
    </div>
  </section>
  <!-- Product Details Section Start -->

<?php $__env->stopSection(); ?>

<?php echo $__env->make('front.layout', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?><?php /**PATH /home/softwarestore22/public_html/cms1/core/resources/views/front/product-details.blade.php ENDPATH**/ ?>