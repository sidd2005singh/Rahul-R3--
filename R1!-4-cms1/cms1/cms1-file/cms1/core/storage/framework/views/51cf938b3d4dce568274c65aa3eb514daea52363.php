

<?php $__env->startSection('meta-keywords', "$setting->meta_keywords"); ?>
<?php $__env->startSection('meta-description', "$setting->meta_description"); ?>
<?php $__env->startSection('content'); ?>

	<!--Main Breadcrumb Area Start -->
	<div class="main-breadcrumb-area" style="background-image : url('<?php echo e(asset('assets/front/img/' . $commonsetting->breadcrumb_image)); ?>');">
        <div class="overlay"></div>
		<div class="container">
			<div class="row">
				<div class="col-lg-12">
					<h1 class="pagetitle">
						<?php echo e(__('Register')); ?>

					</h1>
					<ul class="pages">
						<li>
							<a href="<?php echo e(route('front.index')); ?>">
								<?php echo e(__('Home')); ?>

							</a>
						</li>
						<li class="active">
							<a href="#">
								<?php echo e(__('About')); ?>

							</a>
						</li>
					</ul>
				</div>
			</div>
		</div>
	</div>
	<!--Main Breadcrumb Area End -->

        <!-- Register Area Start -->
        <section class="auth">
            <div class="container">
                <div class="row justify-content-center">
                    <div class="col-lg-6 col-md-10">
                        <div class="sign-form">
                            <div class="heading">
                                <h4 class="title">
                                       <?php echo e(__('Register')); ?>

                                </h4>
                                <p class="subtitle">
                                    <?php echo e(__('Register your account to continue.')); ?>

                                </p>
                            </div>
                            <form class="form-group mb-0" action="<?php echo e(route('user.register.submit')); ?>" method="POST">
                                <?php echo csrf_field(); ?>
                                <input class="form-control" type="text" value="<?php echo e(old('name')); ?>" name="name" placeholder="<?php echo e(__('Full Name')); ?>">
                                <?php if($errors->has('name')): ?>
                                <p  class="m-1 text-danger"><?php echo e($errors->first('name')); ?></p>
                                <?php endif; ?>
                                <input class="form-control" type="text" value="<?php echo e(old('username')); ?>" name="username" placeholder="<?php echo e(__('Enter Username')); ?>">
                                <?php if($errors->has('username')): ?>
                                <p  class="m-1 text-danger"><?php echo e($errors->first('username')); ?></p>
                                <?php endif; ?>
                                <input class="form-control" type="number" value="<?php echo e(old('phone')); ?>" name="phone" placeholder="<?php echo e(__('Enter Phone Number')); ?>">
                                <?php if($errors->has('phone')): ?>
                                <p  class="m-1 text-danger"><?php echo e($errors->first('phone')); ?></p>
                                <?php endif; ?>
                                <input class="form-control " type="email" name="email" value="<?php echo e(old('email')); ?>" placeholder="<?php echo e(__('Enter Email')); ?>">
                                <?php if($errors->has('email')): ?>
                                <p  class="m-1 text-danger"><?php echo e($errors->first('email')); ?></p>
                                <?php endif; ?>
                                <input class="form-control" type="text" value="<?php echo e(old('address')); ?>" name="address" placeholder="<?php echo e(__('Enter Full Address')); ?>">
                                <?php if($errors->has('address')): ?>
                                <p  class="m-1 text-danger"><?php echo e($errors->first('address')); ?></p>
                                <?php endif; ?>
                                <input class="form-control" type="text" value="<?php echo e(old('country')); ?>" name="country" placeholder="<?php echo e(__('Enter Country')); ?>">
                                <?php if($errors->has('country')): ?>
                                <p  class="m-1 text-danger"><?php echo e($errors->first('country')); ?></p>
                                <?php endif; ?>
                                <input class="form-control" type="text" value="<?php echo e(old('city')); ?>" name="city" placeholder="<?php echo e(__('Enter City')); ?>">
                                <?php if($errors->has('city')): ?>
                                <p  class="m-1 text-danger"><?php echo e($errors->first('city')); ?></p>
                                <?php endif; ?>
                                <input class="form-control" type="number" value="<?php echo e(old('zipcode')); ?>" name="zipcode" placeholder="<?php echo e(__('Enter Zip Code')); ?>">
                                <?php if($errors->has('zipcode')): ?>
                                <p  class="m-1 text-danger"><?php echo e($errors->first('zipcode')); ?></p>
                                <?php endif; ?>
                                <input class="form-control" type="password" name="password" placeholder="<?php echo e(__('Enter Password')); ?>">
                                <?php if($errors->has('password')): ?>
                                <p  class="m-1 text-danger"><?php echo e($errors->first('password')); ?></p>
                                <?php endif; ?>
                                <input class="form-control" type="password" name="password_confirmation" placeholder="<?php echo e(__('Confirm Password')); ?>">

                                <button class="mybtn1" type="submit"><?php echo e(__('Create Account')); ?></button>
                                <p class="reg-text text-center mb-0"><?php echo e(__('Already have an acocunt?')); ?> <a href="<?php echo e(route('user.login')); ?>"><?php echo e(__('Login')); ?></a></p>
                            </form>
                            </div>
                    </div>
                </div>
            </div>
        </section>
        <!-- Register Area End -->

<?php $__env->stopSection(); ?>

<?php echo $__env->make('front.layout', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?><?php /**PATH /home/softwarestore22/public_html/cms1/core/resources/views/user/register.blade.php ENDPATH**/ ?>