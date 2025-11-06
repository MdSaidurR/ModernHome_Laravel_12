@php
   use Surfsidemedia\Shoppingcart\Facades\Cart;
@endphp

<!doctype html>
<html class="no-js" lang="zxx">

<head>
    <meta charset="utf-8">
    <meta http-equiv="x-ua-compatible" content="ie=edge">
    <title>Modern Home For Your</title>
    <meta name="description" content="">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <!-- Place favicon.ico in the root directory -->
    <link href="assets/images/favicon.ico" type="img/x-icon" rel="shortcut icon">
    <!-- All css files are included here. -->
    <link rel="stylesheet" href="{{asset('front-assets/css/vendor/bootstrap.min.css')}}">
    <link rel="stylesheet" href="{{asset('front-assets/css/vendor/iconfont.min.css')}}">
    <link rel="stylesheet" href="{{asset('front-assets/css/vendor/helper.css')}}">
    <link rel="stylesheet" href="{{asset('front-assets/css/plugins/plugins.css')}}">
    <link rel="stylesheet" href="{{asset('front-assets/css/style.css')}}">
    <!-- Modernizr JS -->
    <script src="{{asset('front-assets/js/vendor/modernizr-2.8.3.min.js')}}"></script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/jquery/3.7.1/jquery.min.js" integrity="sha512-v2CJ7UaYy4JwqLDIrZUI/4hqeoQieOmAZNXBeQyjo21dadnwR+8ZaIJVT8EE2iyI61OV8e6M8PP2/4hpQINQ/g==" crossorigin="anonymous" referrerpolicy="no-referrer"></script>
</head>

<body>

    <div id="main-wrapper">

        <!--Header section start-->
        <header class="header header-transparent header-sticky  d-lg-block d-none">
            <div class="header-deafult-area">
                <div class="container">
                    <div class="row align-items-center">
                        <div class="col-xl-3 col-lg-2 col-md-4 col-12">
                            <!--Logo Area Start-->
                            <div class="logo-area">
                                <a href="index.html"><img src="./assets/images/logo.png" alt=""></a>
                            </div>
                            <!--Logo Area End-->
                        </div>
                        <div class="col-xl-6 col-lg-6 col-md-4 d-none d-lg-block col-12">
                            <!--Header Menu Area Start-->
                            <div class="header-menu-area text-center">
                                <nav class="main-menu">
                                    <ul>
                                     <li><a href="{{route('front.home')}}">Home</a></li>
                                        <li><a href="{{route('front.shop')}}">Shop</a></li>
                                        <li><a href="{{route('blog.page')}}">Blog</a>
                                        </li>
                                        <li><a href="{{ route('front.about') }}">About</a></li>
                                        <li><a href="{{ route('front.contact') }}">Contact</a></li>
                                    </ul>
                                </nav>
                            </div>
                            <!--Header Menu Area End-->
                        </div>
                        <div class="col-xl-3 col-lg-4 col-md-5 col-12">
                            <!--Header Search And Mini Cart Area Start-->
                            <div class="header-search-cart-area">
                                <ul>

                                   <li class="position-relative">
                                            <a href="{{ route('wishlist.index') }}" class="d-inline-block position-relative" data-toggle="tooltip" title="My Wishlist">
                                                <i class="fa fa-heart-o" style="padding-left:20px;"></i>
                                                <span class="wishlist-count">
                                                    {{ Cart::instance('wishlist')->count() }}
                                                </span>
                                            </a>
                                        </li>
                                     <li class="currency-menu"><a href="{{ route('login') }}" data-toggle="tooltip" title="My Account"><i class="flaticon-user"></i></a></li>

                                    <li class="mini-cart"><a href="#"><i class="flaticon-shopping-cart"></i> <span class="mini-cart-total">RM
                                        {{ (float) str_replace(',', '', Cart::instance('cart')->total())
                                        + (Cart::instance('cart')->count() > 0 ? session('delivery_charge', 10) : 0) }}
                                        ({{ Cart::instance('cart')->count() }})
                                        </span></a>
                                        <!--Mini Cart Dropdown Start-->
                                        <div class="header-cart">
                                            <ul class="cart-items">
                                            @foreach($items as $item)
                                              <li class="single-cart-item">
                                                <div class="d-flex align-items-center justify-content-between">

                                                    <!-- Left Side: Image + Content -->
                                                    <div class="d-flex align-items-center">
                                                        <!-- Product Image -->
                                                        <div class="cart-img">
                                                            <a href="cart.html">
                                                                <img src="{{asset('admin-assets/uploads/products')}}/{{$item->model->image}}"
                                                                    alt="{{$item->name}}"
                                                                    class="img-fluid"
                                                                    style="width:60px; height:60px; object-fit:cover;">
                                                            </a>
                                                        </div>

                                                        <!-- Product Content -->
                                                        <div class="cart-content ms-2">
                                                            <h5 class="product-name mb-1">
                                                                <a href="single-product.html">{{$item->name}}</a>
                                                            </h5>
                                                            <span class="product-quantity">{{$item->qty}} ×</span>
                                                            <span class="product-price">RM{{$item->price}}</span>
                                                        </div>
                                                    </div>

                                                    <!-- Right Side: Remove Button -->
                                                    <div class="cart-item-remove">
                                                        <form method="POST" action="{{ route('cart.item.remove', ['rowId' => $item->rowId]) }}">
                                                            @csrf
                                                            @method('DELETE')
                                                            <button type="submit" class="btn border">
                                                                <i class="fa fa-trash-o"></i>
                                                            </button>
                                                        </form>
                                                    </div>

                                                </div>
                                            </li>
                                             @endforeach
                                            </ul>
                                            <div class="cart-total">
                                             @php
                                                $cart = Cart::instance('cart');
                                                $subTotal       = (float) str_replace(',', '', $cart->subtotal());
                                                $vat            = (float) str_replace(',', '', $cart->tax());
                                                $deliveryCharge = $cart->count() > 0 ? session('delivery_charge', 10) : 0;
                                                $grandTotal     = (float) str_replace(',', '', $cart->total()) + $deliveryCharge;
                                              @endphp
                                                <h5>Subtotal : <span class="float-right">RM {{ number_format($subTotal, 2) }}</span></h5>
                                                <h5>Delivery : <span class="float-right">RM {{ number_format($deliveryCharge, 2) }}</span></h5>
                                                <h5>VAT (8%) : <span class="float-right">RM {{ number_format($vat, 2) }}</span></h5>
                                                <h5>Total : <span class="float-right">RM {{ number_format($grandTotal, 2) }}</span></h5>
                                            </div>
                                            <div class="cart-btn">
                                                <a href="{{route('cart.index')}}">View Cart</a>
                                                <a href="checkout.html">checkout</a>
                                            </div>
                                        </div>
                                        <!--Mini Cart Dropdown End-->
                                    </li>
                                </ul>
                            </div>
                            <!--Header Search And Mini Cart Area End-->
                        </div>
                    </div>
                </div>
            </div>
        </header>
        <!--Header section end-->

        <!--Header Mobile section start-->
        <header class="header-mobile d-block d-lg-none">
            <div class="header-bottom menu-right">
                <div class="container">
                    <div class="row">
                        <div class="col-12">
                            <div class="header-mobile-navigation d-block d-lg-none">
                                <div class="row align-items-center">
                                    <div class="col-6 col-md-6">
                                        <div class="header-logo">
                                            <a href="index.html">
                                                <img src="./assets/images/logo.png" class="img-fluid" alt="">
                                            </a>
                                        </div>
                                    </div>
                                    <div class="col-6 col-md-6">
                                        <div class="mobile-navigation text-end">
                                            <div class="header-icon-wrapper">
                                                <ul class="icon-list justify-content-end">
                                                    <li>
                                                        <div class="header-cart-icon">
                                                            <a href="{{route('cart.index')}}"><i class="flaticon-shopping-cart"></i></a>
                                                        </div>
                                                    </li>
                                                    <li>
                                                        <a href="javascript:void(0)" class="mobile-menu-icon" id="mobile-menu-trigger"><i class="fa fa-bars"></i></a>
                                                    </li>
                                                </ul>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>

                    <!--Mobile Menu start-->
                    <div class="row">
                        <div class="col-12 d-flex d-lg-none">
                            <div class="mobile-menu"></div>
                        </div>
                    </div>
                    <!--Mobile Menu end-->

                </div>
            </div>
        </header>
        <!--Header Mobile section end-->

        <!-- Offcanvas Menu Start -->
        <div class="offcanvas-mobile-menu d-block d-lg-none" id="offcanvas-mobile-menu">
            <a href="javascript:void(0)" class="offcanvas-menu-close" id="offcanvas-menu-close-trigger">
                <i class="fa fa-times"></i>
            </a>

            <div class="offcanvas-wrapper">

                <div class="offcanvas-inner-content">
                    <div class="offcanvas-mobile-search-area">
                        <form action="#">
                            <input type="search" placeholder="Search ...">
                            <button type="submit"><i class="fa fa-search"></i></button>
                        </form>
                    </div>
                    <nav class="offcanvas-navigation">
                        <ul>
                            <li><a href="{{route('front.home')}}">Home</a></li>

                            <li class="menu-item-has-children"><a href="{{route('front.shop')}}">Shop</a>

                            </li>
                            <li><a href="{{route('blog.page')}}">Blog</a>

                            </li>
                            <li class="menu-item-has-children"><a href="{{ route('front.contact') }}">Contact</a>
                            </li>
                            <li class="menu-item-has-children"><a href="{{ route('login') }}">Login</a>
                            </li>

                        </ul>
                    </nav>


                </div>
            </div>

        </div>
        <!-- Offcanvas Menu End -->

        <!-- main-search start -->
        <div class="main-search-active">
            <div class="sidebar-search-icon">
                <button class="search-close"><i class="fa fa-times"></i></button>
            </div>
            <div class="sidebar-search-input">
                <form action="#">
                    <div class="form-search">
                        <input id="search" class="input-text" value="" placeholder="" type="search">
                        <button>
                            <i class="fa fa-search"></i>
                        </button>
                    </div>
                </form>
                <p class="form-description">Hit enter to search or ESC to close</p>
            </div>
        </div>
        <!-- main-search start -->
         <main>
            @yield('content')
         </main>

        <!-- main-search start -->
        <div class="newsletter-section section bg-gray-two pt-100 pt-lg-80 pt-md-70 pt-sm-60 pt-xs-50 pb-95 pb-lg-75 pb-md-65 pb-sm-60 pb-xs-50">
            <div class="container">
                <div class="row align-items-center">
                    <div class="col-lg-6">
                        <div class="newsletter-content">
                            <h2>Subscribe Our Newsletter</h2>
                            <p>Subscribe Today for free and save 10% on your first purchase.</p>
                        </div>
                    </div>
                    <div class="col-lg-6">
                       <div class="newsletter-wrap">


                            <!-- Newsletter Form -->
                            <div class="newsletter-form">
                                <form id="subscribeForm" class="mc-form" action="{{ route('user.subscribe') }}" method="POST">
                                    @csrf
                                    <input type="email" id="email" name="email"
                                        class="form-control @error('email') is-invalid @enderror"
                                        value="{{ old('email') }}"
                                        placeholder="Enter Your Email Address Here..." required>


                                    <button type="submit">SUBSCRIBE!</button>
                                </form>
                                <script>
                                $(document).ready(function() {
                                    $('#subscribeForm').submit(function(e) {
                                        e.preventDefault(); // Prevent default page reload

                                        var formData = $(this).serialize(); // Serialize form data

                                        $.ajax({
                                            url: $(this).attr('action'),
                                            method: 'POST',
                                            data: formData,
                                            dataType: 'json',
                                            success: function(response) {
                                                // Always show the message
                                                alert(response.message);

                                                if (response.success) {
                                                    $('#subscribeForm')[0].reset(); // Reset only on success
                                                }
                                            },
                                            error: function(xhr) {
                                                let errorMessage = "An error occurred. Please try again.";

                                                if (xhr.responseJSON && xhr.responseJSON.message) {
                                                    errorMessage = xhr.responseJSON.message;
                                                } else if (xhr.responseJSON && xhr.responseJSON.errors) {
                                                    let errors = xhr.responseJSON.errors;
                                                    errorMessage = Object.values(errors).flat().join('\n');
                                                }

                                                alert(errorMessage);
                                            }
                                        });
                                    });
                                });
                                </script>
                            </div>

                            <!-- Mailchimp Alerts (Optional, not used here but kept for design) -->
                            <div class="mailchimp-alerts">
                                <div class="mailchimp-submitting"></div>
                                <div class="mailchimp-success"></div>
                                <div class="mailchimp-error"></div>
                            </div>
                        </div>

                    </div>
                </div>
            </div>
        </div>
        <!-- Newsletter Section End -->
        <!--Footer section start-->
        <footer class="footer-section section bg-gray">

            <!--Footer Top start-->
            <div class="footer-top section pt-100 pt-lg-80 pt-md-70 pt-sm-60 pt-xs-50 pb-55 pb-lg-35 pb-md-25 pb-sm-15 pb-xs-10">
                <div class="container">
                    <div class="row">

                        <!--Footer Widget start-->
                        <div class="footer-widget col-xl-3 col-lg-3 col-md-6 col-sm-6 col-12 mb-40 mb-xs-35">
                            <h4 class="title"><span class="text">Opening Time</span></h4>
                            <p class="mb-15">Mon – Fri: 8AM – 10PM</p>
                            <p class="mb-15">Sat: 9AM-8PM</p>
                            <p class="mb-15">Sun: Closed</p>
                            <h4 class="opeaning-title">We Work All The Holidays</h4>
                        </div>
                        <!--Footer Widget end-->


                        <!--Footer Widget start-->
                        <div class="footer-widget col-xl-3 col-lg-3 col-md-6 col-sm-6 col-12 mb-40 mb-xs-35">
                            <h4 class="title"><span class="text">Quick Link</span></h4>
                            <ul class="ft-menu">
                                <li><a href="{{ route('login') }}">My account</a></li>
                                <li><a href="{{ route('order.tracking') }}">Order Tracking</a></li>
                                <li><a href="{{ route('shipping.policy') }}">Shipping Policy</a></li>
                            </ul>
                        </div>
                        <!--Footer Widget end-->

                        <!--Footer Widget start-->
                        <div class="footer-widget col-xl-3 col-lg-3 col-md-6 col-sm-6 col-12 mb-40 mb-xs-35">
                            <h4 class="title"><span class="text">Information</span></h4>
                            <ul class="ft-menu">
                                <li><a href="{{ route('front.about') }}">About Us</a></li>
                                <li><a href="{{ route('taxes.fees') }}">Taxes & Fees</a></li>
                                <li><a href="{{ route('refund.policy') }}">Refund Policy</a></li>
                            </ul>
                        </div>
                        <!--Footer Widget end-->

                        <!--Footer Widget start-->
                        <div class="footer-widget text-lg-end text-start col-xl-3 col-lg-3 col-md-6 col-sm-6 col-12 mb-40 mb-xs-35">
                            <h2>Modern Home <br>Life Style</h2>
                            <p class="contact-text">info@modernhome4u.com</p>
                            <p class="contact-text">+012-508 3433</p>
                        </div>
                        <!--Footer Widget end-->
                    </div>
                </div>
            </div>
            <!--Footer Top end-->

            <!--Footer bottom start-->
            <div class="footer-bottom section">
                <div class="container">
                    <div class="row no-gutters">
                        <div class="col-12 ft-border pt-25 pb-25">
                            <div class="row justify-content-between align-items-center">
                                <div class="col-lg-6 col-md-6 col-sm-12">
                                    <div class="copyright text-start">
                                        <p class="copyright">&copy; 2025 <strong>Modern Home4u</strong> </p>
                                    </div>
                                </div>
                                <div class="col-lg-6 col-md-6 col-sm-12">
                                    <div class="payment-getway text-lg-end text-center">
                                        <img src="./assets/images/payment.png" alt="">
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            <!--Footer bottom end-->

        </footer>
        <!--Footer section end-->
        <!-- Modal Area Strat -->
        <div class="modal fade quick-view-modal-container" id="quick-view-modal-container" tabindex="-1" role="dialog" aria-hidden="true">
            <div class="modal-dialog modal-dialog-centered" role="document">
                <div class="modal-content">
                    <div class="modal-header">
                        <button type="button" class="close" data-bs-dismiss="modal" aria-label="Close">
                            <span aria-hidden="true">&times;</span>
                        </button>
                    </div>
                    <div class="modal-body">
                        <div class="col-xl-12 col-lg-12">
                            <div class="row">
                                <div class="col-lg-4 col-md-6">
                                    <!-- Product Details Left -->
                                    <div class="product-details-left">
                                        <div class="product-details-images">
                                            <div class="lg-image">
                                                <img src="./assets/images/product/large-product/1.jpg" alt="">
                                            </div>
                                            <div class="lg-image">
                                                <img src="./assets/images/product/large-product/2.jpg" alt="">
                                            </div>
                                            <div class="lg-image">
                                                <img src="./assets/images/product/large-product/3.jpg" alt="">
                                            </div>
                                            <div class="lg-image">
                                                <img src="./assets/images/product/large-product/4.jpg" alt="">
                                            </div>
                                            <div class="lg-image">
                                                <img src="./assets/images/product/large-product/5.jpg" alt="">
                                            </div>
                                        </div>
                                        <div class="product-details-thumbs">
                                            <div class="sm-image"><img src="./assets/images/product/small-product/1.jpg" alt="product image thumb"></div>
                                            <div class="sm-image"><img src="./assets/images/product/small-product/2.jpg" alt="product image thumb"></div>
                                            <div class="sm-image"><img src="./assets/images/product/small-product/3.jpg" alt="product image thumb"></div>
                                            <div class="sm-image"><img src="./assets/images/product/small-product/4.jpg" alt="product image thumb"></div>
                                            <div class="sm-image"><img src="./assets/images/product/small-product/5.jpg" alt="product image thumb"></div>
                                        </div>
                                    </div>
                                    <!--Product Details Left -->
                                </div>
                                <div class="col-lg-8 col-md-6">
                                    <!--Product Details Content Start-->
                                    <div class="product-details-content">
                                        <!--Product Nav Start-->
                                        <div class="product-nav">
                                            <a href="#"><i class="fa fa-angle-left"></i></a>
                                            <a href="#"><i class="fa fa-angle-right"></i></a>
                                        </div>
                                        <!--Product Nav End-->
                                        <h2>Aliquam lobortis est turpis mauris egestas eget</h2>
                                        <div class="single-product-reviews">
                                            <i class="fa fa-star active"></i>
                                            <i class="fa fa-star active"></i>
                                            <i class="fa fa-star active"></i>
                                            <i class="fa fa-star active"></i>
                                            <i class="fa fa-star-o"></i>
                                            <a class="review-link" href="#">(1 customer review)</a>
                                        </div>
                                        <div class="single-product-price">
                                            <span class="price new-price">RM66.00</span>
                                            <span class="regular-price">RM77.00</span>
                                        </div>
                                        <div class="product-description">
                                            <p>Lorem ipsum dolor sit amet, consectetur adipisicing elit, sed do eiusmod tempor incididunt ut labore et dolore magna aliqua. Ut enim ad minim veniam, quis nostrud exercitation ullamco,Proin lectus ipsum, gravida et mattis vulputate, tristique ut lectus</p>
                                        </div>
                                        <div class="single-product-quantity">
                                            <form class="add-quantity" action="#">
                                                <div class="product-quantity">
                                                    <input value="1" type="number">
                                                </div>
                                                <div class="add-to-link">
                                                    <button class="btn"><i class="ion-bag"></i>add to cart</button>
                                                </div>
                                            </form>
                                        </div>
                                        <div class="wishlist-compare-btn">
                                            <a href="#" class="wishlist-btn">Add to Wishlist</a>
                                            <a href="#" class="add-compare">Compare</a>
                                        </div>
                                        <div class="product-meta">
                                            <span class="posted-in">
                                            Categories:
                                            <a href="#">Accessories</a>,
                                            <a href="#">Electronics</a>
                                        </span>
                                        </div>
                                        <div class="single-product-sharing">
                                            <h3>Share this product</h3>
                                            <ul>
                                                <li><a href="#"><i class="fa fa-twitter"></i></a></li>
                                                <li><a href="#"><i class="fa fa-facebook"></i></a></li>
                                                <li><a href="#"><i class="fa fa-google-plus"></i></a></li>
                                                <li><a href="#"><i class="fa fa-pinterest"></i></a></li>
                                                <li><a href="#"><i class="fa fa-instagram"></i></a></li>
                                                <li><a href="#"><i class="fa fa-vimeo"></i></a></li>
                                            </ul>
                                        </div>
                                    </div>
                                    <!--Product Details Content End-->
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

            </div>
        </div>
        <!-- Modal Area End -->
    </div>

    <!-- Placed js at the end of the document so the pages load faster -->

    <!-- All jquery file included here -->
    <script src="{{asset('front-assets/js/vendor/jquery-1.12.4.min.js')}}"></script>
    <script src="https://maps.google.com/maps/api/js?sensor=false&libraries=geometry&v=3.22&key=AIzaSyDAq7MrCR1A2qIShmjbtLHSKjcEIEBEEwM"></script>
    <script src="{{asset('front-assets/js/vendor/bootstrap.min.js')}}"></script>
    <script src="{{asset('front-assets/js/plugins/plugins.js')}}"></script>
    <script src="{{asset('front-assets/js/main.js')}}"></script>
    <script>
    $(document).ready(function(){
    $('[data-toggle="tooltip"]').tooltip();
    });
    </script>

</body>
@yield('scripts')
</html>
