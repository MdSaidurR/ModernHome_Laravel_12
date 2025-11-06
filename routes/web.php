<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Admin\BlogController;
use App\Http\Controllers\Admin\ProductController;
use App\Http\Controllers\Admin\SliderController;
use App\Http\Controllers\Admin\OfferController;
use App\Http\Controllers\Admin\MainCateController;
use App\Http\Controllers\Admin\TestimonialController;
use App\Http\Controllers\Admin\EmailController;
use App\Http\Controllers\Admin\SubCateController;
use App\Http\Controllers\Admin\SubscriptionController;
use App\Http\Controllers\Admin\UserController;
use App\Http\Controllers\Admin\CouponController;
use App\Http\Controllers\Admin\ReviewController;
use App\Http\Controllers\Admin\AdminController;
use App\Http\Controllers\Admin\OrderController;
use App\Http\Controllers\User\CustomerController;
use App\Http\Controllers\FrontController;
use App\Http\Controllers\WishlistController;
use App\Http\Controllers\CartController;
use Illuminate\Support\Facades\Auth;

// ================= FRONT ROUTE =================
Route::get('/', [FrontController::class, 'index'])->name('front.home');
Route::get('/product/{slug}', [FrontController::class, 'single_product'])->name('product.details');
Route::get('/category/{maincateslug}', [FrontController::class, 'productByCategory'])->name('category.products');
Route::get('/product/name/{subcateslug}', [FrontController::class, 'productByName'])->name('products.name');
Route::get('/blog/{blog_slug}', [FrontController::class, 'blog_details'])->name('blog.details');
Route::get('/blog/', [FrontController::class, 'blog_page'])->name('blog.page');
Route::get('/order-tracking/', [FrontController::class, 'order_tracking'])->name('order.tracking');
Route::get('/shipping-policy/', [FrontController::class, 'shipping_policy'])->name('shipping.policy');
Route::get('/taxes-fees/', [FrontController::class, 'taxes_fees'])->name('taxes.fees');
Route::get('/refund-policy/', [FrontController::class, 'refund_policy'])->name('refund.policy');
Route::get('/about/', [FrontController::class, 'about_page'])->name('front.about');
Route::get('/contact/', [FrontController::class, 'contact'])->name('front.contact');
Route::get('/search/', [FrontController::class, 'search_option'])->name('front.search');
Route::get('/ajax-search', [FrontController::class, 'ajaxSearch'])->name('ajax.search');
Route::post('/send-email', [FrontController::class, 'send'])->name('send.email');

Route::get('/shop', [FrontController::class, 'shopping_page'])->name('front.shop');
Route::post('/cart/add', [CartController::class, 'add_to_cart'])->name('cart.add');
Route::get('/cart/clear', [CartController::class, 'clearCart'])->name('cart.clear');
Route::get('/cart', [CartController::class, 'index'])->name('cart.index');
Route::put('/cart/increase-quantity/{rowId}', [CartController::class, 'increase_cart_quantity'])->name('cart.qty.increase');
Route::put('/cart/decrease-quantity/{rowId}', [CartController::class, 'decrease_cart_quantity'])->name('cart.qty.decrease');
Route::delete('/cart/remove/{rowId}', [CartController::class, 'remove_item'])->name('cart.item.remove');
Route::delete('/cart/clear', [CartController::class, 'clear_cart'])->name('cart.clear');
Route::get('/cart/remove/{id}', [CartController::class, 'remove_cart_item'])->name('cart.remove');
//Route::post('/cart-update', [CartController::class, 'cartUpdate'])->name('cart.update');
Route::post('/cart/apply-coupon', [CartController::class, 'apply_coupon_code'])->name('cart.coupon.apply');
Route::delete('cart/remove-coupon',[CartController::class, 'remove_coupon_code'])->name('cart.coupon.remove');

Route::post('/product/{id}/review', [ReviewController::class, 'storeReview'])->name('product.review');
Route::post('/subscribe', [SubscriptionController::class, 'storeSubscribe'])->name('user.subscribe');

Route::post('/wishlist/add', [WishlistController::class, 'add_to_wishlist'])->name('wishlist.add');
Route::get('/wishlist/', [WishlistController::class, 'index'])->name('wishlist.index');
Route::delete('/wishlist/remove/{rowId}', [WishlistController::class, 'remove_item'])->name('wishlist.item.remove');
Route::post('/wishlist/move-to-cart/{rowId}', [WishlistController::class, 'move_to_cart'])->name('wishlist.move.to.cart');
Route::get('/wishlist/clear', [WishlistController::class, 'clear_wishlist'])->name('wishlist.clear');

Route::get('/checkout', [CartController::class, 'checkout'])->name('cart.checkout');
Route::post('/place-an-order', [CartController::class, 'place_an_customer_order'])->name('cart.place.an.order');
Route::post('/payment/verify', [CartController::class, 'verify'])->name('payment.verify');
Route::get('/order-confirmation/{orderid}/{payid}', [CartController::class, 'confirmation'])->name('order.confirmation');
Route::get('/order/receipt', [CartController::class, 'downloadReceipt'])->name('order.receipt');
Route::get('/payment-failed', [CartController::class, 'failed'])->name('payment.failed');

// ================= DASHBOARD REDIRECT =================
Route::middleware(['auth:sanctum', config('jetstream.auth_session'), 'verified'])
    ->get('/dashboard', function () {
        if (Auth::user()->utype === 'Admin') {
            return redirect()->route('admin.dashboard');
        } elseif (Auth::user()->utype === 'User') {
            return redirect()->route('user.dashboard');
        }
        abort(403, 'Unauthorized access');
    })->name('dashboard');

// ================= ADMIN ROUTES =================
Route::middleware(['auth:sanctum', config('jetstream.auth_session'), 'verified', 'admin', 'admin.2fa'])
    ->prefix('admin')
    ->name('admin.')
    ->group(function () {

    Route::get('/dashboard', [AdminController::class, 'index'])->name('dashboard');

    // User
    Route::get('/users', [UserController::class, 'index'])->name('users.list');
    Route::get('/users/create', [UserController::class, 'create_account'])->name('users.add');
    Route::post('/admin/create', [UserController::class, 'account_store'])->name('users.store');
    Route::get('/users/edit/{id}', [UserController::class, 'edit'])->name('users.edit');
    Route::put('/users/{id}', [UserController::class, 'update'])->name('users.update');
    // Customer List
    Route::get('/customer/list', [SubscriptionController::class, 'index'])->name('customer.list');
    Route::get('/customer/create', [SubscriptionController::class, 'create'])->name('customer.create');
    Route::post('/customer', [SubscriptionController::class, 'storeCustomer'])->name('customer.store');
    Route::get('/customer/edit/{id}', [SubscriptionController::class, 'edit'])->name('customer.edit');
    Route::put('/customer/{id}', [SubscriptionController::class, 'updateCustomer'])->name('customer.update');


    // News
    Route::get('/blog/list', [BlogController::class, 'index'])->name('blog.list');
    Route::get('/blog/create', [BlogController::class, 'create'])->name('blog.create');
    Route::post('/blog', [BlogController::class, 'store'])->name('blog.store');
    Route::get('/blog/edit/{id}', [BlogController::class, 'edit'])->name('blog.edit');
    Route::get('/blog/{category}/{id}', [BlogController::class, 'show'])->name('blog.details');
    Route::put('/blog/{id}', [BlogController::class, 'update'])->name('blog.update');
    Route::patch('/blog/{id}', [BlogController::class, 'updateStatus'])->name('blog.updateStatus');

    // Testimonials
    Route::get('/testimonial/list', [TestimonialController::class, 'index'])->name('testimonial.list');
    Route::get('/testimonial/create', [TestimonialController::class, 'create'])->name('testimonial.create');
    Route::post('/testimonial', [TestimonialController::class, 'store'])->name('testimonial.store');
    Route::get('/testimonial/edit/{id}', [TestimonialController::class, 'edit'])->name('testimonial.edit');
    Route::get('/testimonial/{category}/{id}', [TestimonialController::class, 'show'])->name('testimonial.details');
    Route::put('/testimonial/{id}', [TestimonialController::class, 'update'])->name('testimonial.update');
    Route::patch('/testimonial/{id}', [TestimonialController::class, 'updateStatus'])->name('testimonial.updateStatus');

    // Slider
    Route::get('/slider/list', [SliderController::class, 'index'])->name('slider.list');
    Route::get('/slider/create', [SliderController::class, 'create'])->name('slider.create');
    Route::post('/slider', [SliderController::class, 'store'])->name('slider.store');
    Route::get('/slider/edit/{id}', [SliderController::class, 'edit'])->name('slider.edit');
    Route::put('/slider/{id}', [SliderController::class, 'update'])->name('slider.update');
    Route::patch('/slider-img/{id}', [SliderController::class, 'updateStatus'])->name('slider.updateStatus');

    // Slider
    Route::get('/offer/list', [OfferController::class, 'index'])->name('offer.list');
    Route::get('/offer/create', [OfferController::class, 'create'])->name('offer.create');
    Route::post('/offer', [OfferController::class, 'store'])->name('offer.store');
    Route::get('/offer/edit/{id}', [OfferController::class, 'edit'])->name('offer.edit');
    Route::put('/offer/{id}', [OfferController::class, 'update'])->name('offer.update');
    Route::patch('/offer-img/{id}', [OfferController::class, 'updateStatus'])->name('offer.updateStatus');

    Route::patch('/email/{id}', [EmailController::class, 'updateStatus'])->name('review.updateStatus');


    // Main Category
    Route::get('/main-category/list', [MainCateController::class, 'index'])->name('main-category.list');
    Route::get('/main-category/create', [MainCateController::class, 'create'])->name('main-category.create');
    Route::post('/main-category', [MainCateController::class, 'store'])->name('main-category.store');
    Route::get('/main-category/edit/{id}', [MainCateController::class, 'edit'])->name('main-category.edit');
    Route::put('/main-category/{id}', [MainCateController::class, 'update'])->name('main-category.update');

    // Sub Category
    Route::get('/sub-category/list', [SubCateController::class, 'index'])->name('sub-category.list');
    Route::get('/sub-category/create', [SubCateController::class, 'create'])->name('sub-category.create');
    Route::post('/sub-category', [SubCateController::class, 'store'])->name('sub-category.store');
    Route::get('/sub-category/edit/{id}', [SubCateController::class, 'edit'])->name('sub-category.edit');
    Route::put('/sub-category/{id}', [SubCateController::class, 'update'])->name('sub-category.update');

    // Product
    Route::get('/product/list', [ProductController::class, 'index'])->name('product.list');
    Route::get('/product/create', [ProductController::class, 'create'])->name('product.create');
    Route::post('/products', [ProductController::class, 'product_store'])->name('product.store');
    Route::get('/admin/product/edit/{id}', [ProductController::class, 'product_edit'])->name('product.edit');
    Route::put('/admin/product/update', [ProductController::class, 'product_update'])->name('product.update');

    Route::get('/product/review', [ReviewController::class, 'index'])->name('review.list');
    Route::get('/email/edit/{id}', [ReviewController::class, 'edit'])->name('review.edit');
    Route::put('/email/{id}', [ReviewController::class, 'update'])->name('review.update');

    Route::get('/email-list', [EmailController::class, 'index'])->name('email.list');
    Route::get('/send-email', [EmailController::class, 'send_email'])->name('email.form');
    Route::post('/email', [EmailController::class, 'sendEmail'])->name('customer.email');

    Route::get('/coupon/list', [CouponController::class, 'coupons'])->name('coupon.list');
    Route::get('/admin/coupon/add', [CouponController::class, 'add_coupon'])->name('coupon.add');
    Route::post('/admin/coupon/store', [CouponController::class, 'coupon_store'])->name('coupon.store');
    Route::get('/admin/coupon/edit/{id}', [CouponController::class, 'coupon_edit'])->name('coupon.edit');
    Route::put('/admin/coupon/update', [CouponController::class, 'coupon_update'])->name('coupon.update');
    Route::patch('/admin/coupon/{id}', [CouponController::class, 'updateStatus'])->name('coupon.updateStatus');

    Route::get('/admin/order/list', [OrderController::class, 'order_list'])->name('order.list');
    Route::get('/admin/order/{order_id}/details', [OrderController::class, 'order_details'])->name('order.details');
    Route::put('/admin/order/update-status', [OrderController::class, 'update_order_status'])->name('order.status.update');
});


// ================= USER ROUTES =================
Route::middleware(['auth:sanctum', config('jetstream.auth_session'), 'verified', 'user'])
    ->prefix('user')
    ->name('user.')
    ->group(function () {
        Route::get('/dashboard', [CustomerController::class, 'index'])->name('dashboard');
        Route::get('/account-dashboard', [CustomerController::class, 'index'])->name('index');
        Route::get('/{user_id}/order', [CustomerController::class, 'my_order'])->name('front.order');
        Route::get('/order/{order_id}/details', [CustomerController::class, 'order_details'])->name('order.details');
        Route::get('/{user_id}/address', [CustomerController::class, 'address'])->name('front.address');
        Route::get('/{id}/account', [CustomerController::class, 'my_account'])->name('front.account');
        Route::put('/profile/update/{id}', [CustomerController::class, 'update'])->name('user.update');
    });
