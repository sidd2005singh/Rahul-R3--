<?php

use App\Http\Controllers\Api;
use Illuminate\Support\Facades\Route;

// use Illuminate\Http\Request;

Route::namespace('Api')->group(function () {

    // Homepage
    Route::get('announcement', [Api\HomeController::class, 'announcement']);
    Route::get('sliders', [Api\HomeController::class, 'sliders']);
    Route::get('banners', [Api\HomeController::class, 'banners']);
    Route::get('page/{slug}', [Api\HomeController::class, 'page']);

    // Plugins
    Route::get('plugin/{slug}', [Api\PackageController::class, 'isLoaded']);

    // Blogs
    Route::get('blogs', [Api\BlogController::class, 'index']);
    Route::get('blog/{slug}', [Api\BlogController::class, 'show']);

    // Categories
    Route::get('featured-categories', [Api\CategoryController::class, 'featuredCategories']);
    Route::get('trending-categories', [Api\CategoryController::class, 'trendingCategories']);
    Route::get('category-grps', [Api\CategoryController::class, 'categoryGroup']);
    Route::get('category-subgrps/{group?}', [Api\CategoryController::class, 'categorySubGroup']);
    Route::get('categories/{sub_group?}', [Api\CategoryController::class, 'index']);

    // Shops
    Route::get('shops', [Api\HomeController::class, 'allShops']);
    Route::get('shop/{slug}', [Api\HomeController::class, 'shop']);
    Route::get('shop/{slug}/listings', [Api\ListingController::class, 'shop']);
    Route::get('shop/{slug}/feedbacks', [Api\FeedbackController::class, 'show_shop_feedbacks']);

    // Brands
    Route::get('brands', [Api\HomeController::class, 'allBrands']);
    Route::get('brands/featured', [Api\HomeController::class, 'featuredBrands']);
    Route::get('brand/{slug}', [Api\HomeController::class, 'brand']);
    Route::get('brand/{slug}/listings', [Api\ListingController::class, 'brand']);

    // Listings
    Route::get('search/{term}', [Api\ListingController::class, 'search']);
    Route::get('offers/{slug}', [Api\ListingController::class, 'offers']);
    Route::get('listings/{list?}', [Api\ListingController::class, 'index']);
    Route::get('listing/{slug}', [Api\ListingController::class, 'item']);
    Route::post('variant/{slug}', [Api\ListingController::class, 'variant']);
    Route::get('listing/category/{slug}', [Api\ListingController::class, 'category']);
    Route::get('listing/category-subgrp/{slug}', [Api\ListingController::class, 'categorySubGroup']);
    Route::get('listing/category-grp/{slug}', [Api\ListingController::class, 'categoryGroup']);
    Route::post('listing/{item}/shipTo', [Api\ListingController::class, 'shipTo']);
    Route::get('listing/{slug}/feedbacks', [Api\FeedbackController::class, 'show_item_feedbacks']);
    Route::get('recently_viewed_items', [Api\ListingController::class, 'recently_viewed']);

    // Deals
    Route::prefix('deals')->group(function () {
        Route::get('flash-deals', [Api\DealController::class, 'flashDeals']);
        Route::get('under-the-price', [Api\DealController::class, 'underPrice']);
        Route::get('deal-of-the-day', [Api\DealController::class, 'dealOfTheDay']);
        Route::get('tagline', [Api\DealController::class, 'tagline']);
    });

    // CART
    Route::post('addToCart/{slug}', [Api\CartController::class, 'addToCart']);
    Route::delete('cart/removeItem', [Api\CartController::class, 'remove']);
    Route::get('carts', [Api\CartController::class, 'index']);
    Route::get('cart/{cart}', [Api\CartController::class, 'show']);
    Route::put('cart/{cart}/update', [Api\CartController::class, 'update']);
    Route::post('cart/{cart}/shipping', [Api\CartController::class, 'shipping']);
    Route::post('cart/{cart}/checkout', [Api\CheckoutController::class, 'checkout']);
    Route::get('cart/{cart}/paymentOptions', [Api\CheckoutController::class, 'paymentOptions']);


    // Stripe
    Route::post('cart/{cart}/stripePaymentIntent', [Api\CheckoutController::class, 'stripePaymentIntent']);

    // Shipping and packaging
    Route::get('packaging/{shop}', [Api\HomeController::class, 'packaging']);
    Route::post('shipping/{shop}', [Api\HomeController::class, 'shipping']);
    Route::get('paymentOptions/{shop}', [Api\HomeController::class, 'paymentOptions']);
    Route::get('countries', [Api\HomeController::class, 'countries']);
    Route::get('states/{country}', [Api\HomeController::class, 'states']);

    // Route::get('cart/{expressId?}', [Api\CartController::class, 'index'])->name('cart.index');
    // Route::get('checkout/{slug}', [Api\CheckoutController::class, 'directCheckout']);

    // Auth
    Route::prefix('auth')->group(function () {
        Route::post('register', [Api\AuthController::class, 'register']);
        Route::post('login', [Api\AuthController::class, 'login']);
        Route::post('logout', [Api\AuthController::class, 'logout'])->middleware(['auth:api']);
        Route::post('forgot', [Api\AuthController::class, 'forgot']);
        Route::get('reset/{token}', [Api\AuthController::class, 'token']);
        Route::post('reset', [Api\AuthController::class, 'reset']);
        Route::post('social/{provider}', [Api\AuthSocialController::class, 'socialLgin']);
    });

    // Customer
    Route::middleware('auth:api')->group(function () {
        Route::get('dashboard', [Api\AccountController::class, 'index']);
        Route::get('account/update', [Api\AccountController::class, 'edit']);
        Route::put('account/update', [Api\AccountController::class, 'update']);
        Route::put('password/update', [Api\AccountController::class, 'password_update']);
        Route::get('conversations', [Api\ConversationController::class, 'conversations']);

        // Address
        Route::get('addresses', [Api\AddressController::class, 'index']);
        Route::get('address/create', [Api\AddressController::class, 'create']);
        Route::post('address/store', [Api\AddressController::class, 'store']);
        Route::get('address/{address}', [Api\AddressController::class, 'edit']);
        Route::put('address/{address}', [Api\AddressController::class, 'update']);
        Route::delete('address/{address}', [Api\AddressController::class, 'delete']);

        // Coupons
        Route::get('coupons', [Api\AccountController::class, 'coupons']);
        Route::post('cart/{cart}/applyCoupon', [Api\CartController::class, 'validateCoupon']);

        // Wishlist
        Route::get('wishlist', [Api\WishlistController::class, 'index']);
        Route::get('wishlist/{slug}/add', [Api\WishlistController::class, 'add']);
        Route::delete('wishlist/{wishlist}/remove', [Api\WishlistController::class, 'remove']);

        // Orders
        Route::get('orders', [Api\OrderController::class, 'index']);
        Route::get('order/{order}', [Api\OrderController::class, 'show']);
        Route::get('order/{order}/conversation', [Api\OrderController::class, 'conversation']);
        Route::post('order/{order}/conversation', [Api\OrderController::class, 'save_conversation']);
        Route::get('order/{order}/track', [Api\OrderController::class, 'track']);
        Route::post('order/{order}/feedback', [Api\FeedbackController::class, 'save_product_feedbacks']);
        Route::post('order/{order}/goodsReceived', [Api\OrderController::class, 'goods_received']);

        Route::post('shop/{order}/feedback', [Api\FeedbackController::class, 'save_shop_feedbacks']);
        Route::get('shop/{shop}/contact', [Api\ConversationController::class, 'conversation']);
        Route::post('shop/{shop}/contact', [Api\ConversationController::class, 'save_conversation']);

        // Disputes
        Route::get('disputes', [Api\DisputeController::class, 'index']);
        Route::get('order/{order}/dispute', [Api\DisputeController::class, 'create']);
        Route::post('order/{order}/dispute', [Api\DisputeController::class, 'store']);
        Route::get('dispute/{dispute}', [Api\DisputeController::class, 'show']);
        Route::get('dispute/{dispute}/response', [Api\DisputeController::class, 'response_form']);
        Route::post('dispute/{dispute}/response', [Api\DisputeController::class, 'response']);
        Route::post('dispute/{dispute}/appeal', [Api\DisputeController::class, 'appeal']);
        Route::put('dispute/{dispute}/solved', [Api\DisputeController::class, 'mark_as_solved']);
        Route::get('attachment/{attachment}/download', [Api\AttachmentController::class, 'download']);
    });
});
