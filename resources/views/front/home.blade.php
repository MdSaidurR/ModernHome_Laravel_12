@php
   use Surfsidemedia\Shoppingcart\Facades\Cart;
@endphp
@extends('front.layouts.app')
@section('content')
        <!--slider section start-->
        <div class="hero-section section position-relative">
            <div class="hero-slider section">
                @foreach ($sliderImg as $slider)
                <div class="hero-item bg-image" data-bg="{{ asset('admin-assets/uploads/sliderImg/' . $slider->image) }}">
                    <div class="container">
                        <div class="row">
                            <div class="col-12">
                                <!--Hero Content start-->
                                <div class="hero-content-2 center">
                                   @php
                                    $words = explode(' ', $slider->caption);
                                    $firstLine = implode(' ', array_slice($words, 0, 2));
                                    $secondLine = implode(' ', array_slice($words, 2));
                                @endphp

                                <h2>{{ $firstLine }} <br> {{ $secondLine }}</h2>
                                    <a href="{{route('front.shop') }}" class="btn">SHOP NOW</a>
                                </div>
                                <!--Hero Content end-->
                            </div>
                        </div>
                    </div>
                </div>
            @endforeach

            </div>
        </div>
        <!--slider section end-->

        <div class="banner-section section pt-30">
            <div class="container">
                <div class="section-title text-center mb-30" style="background-color:#f99f1d;">
                    <h4 class="p-2">Products by Name</h4>
                </div>

                <div class="row">
                  @foreach ($subCategory as $category)
                    <div class="col-lg-3 col-md-4 col-sm-6">
                                    <div class="single-grid-product mb-40  rounded-0 p-2">
                                        <div class="product-image">
                                        <a href="{{ route('products.name', $category->subcateslug) }}">
                                           <img src="{{ asset('admin-assets/uploads/subCateImg/' . $category->image) }}" class="img-fluid" alt="{{ $category->name }}">
                                        </a>
                                        </div>

                                        <div class="product-content">
                                            <h3 class="title">
                                            <a href="{{ route('products.name', $category->subcateslug) }}">
                                               {{ $category->sub_cate_name }} ({{ $category->product_count }})
                                            </a>
                                            </h3>

                                        </div>
                                    </div>
                                    <!--  Single Grid product End -->
                                </div>
                  @endforeach
                </div>
            </div>
        </div>

        <!-- Banner section start -->
        <div class="banner-section section pt-30">
            <div class="container">
                <div class="section-title text-center mb-30" style="background-color:#f99f1d;">
                    <h4 class="p-2">Products by Usage</h4>
                </div>
                <div class="row">
                    @foreach ($mainCate as $main)
                    <div class="col-lg-6 col-md-6 col-sm-12">
                        <!-- Single Banner Start -->
                        <div class="single-banner-item mb-30">
                            <div class="banner-image">
                                <a href="{{ route('category.products', $main->maincateslug) }}">
                                    <img src="{{ asset('admin-assets/uploads/mainCateImg/' . $main->image) }}" alt="">
                                </a>
                            </div>
                            <div class="{{ $loop->first ? 'banner-content' : 'banner-content tr-right' }}">
                                <h3 class="title">
                                    @php
                                        $words = explode(' ', $main->cate_name, 2);
                                    @endphp
                                    {{ $words[0] }}<br>{{ $words[1] ?? '' }}
                                </h3>
                                <a href="{{ route('category.products', $main->maincateslug) }}" class="btn text-decoration-none py-1">SHOP NOW</a>
                            </div>
                        </div>
                        <!-- Single Banner End -->
                    </div>
                @endforeach
                </div>
            </div>
        </div>
        <!-- Banner section End -->
        <!--Product section start-->
        <div class="product-section section pt-70 pt-lg-50 pt-md-40 pt-sm-30 pt-xs-20 pb-55 pb-lg-35 pb-md-25 pb-sm-15 pb-xs-5">
            <div class="container">
                <div class="row">
                    <div class="col">
                        <div class="section-title text-center mb-30">
                            <h2>Popular Furniture</h2>
                        </div>
                       <div class="product-tab mb-20  mb-sm-30 mb-xs-20">
                        <ul class="nav justify-content-center gap-2" role="tablist">
                            <li role="presentation">
                                <button class="active show  px-2 py-1" type="button" id="best-tab" data-bs-toggle="tab" data-bs-target="#best-seller" role="tab">
                                    Best Seller
                                </button>
                            </li>

                            <li role="presentation">
                                <button class=" px-2 py-1" type="button" id="arrival-tab" data-bs-toggle="tab" data-bs-target="#new-arrival" role="tab">
                                    New Arrival
                                </button>
                            </li>

                            <li role="presentation">
                                <button class=" px-2 py-1" type="button" id="trending-tab" data-bs-toggle="tab" data-bs-target="#trending" role="tab">
                                    Trending
                                </button>
                            </li>

                            <li role="presentation">
                                <button class="px-2 py-1 " type="button" id="offer-tab" data-bs-toggle="tab" data-bs-target="#offer" role="tab">
                                    Offer
                                </button>
                            </li>
                        </ul>
                    </div>

                    </div>
                </div>
                <div class="tab-content">
                    <div id="best-seller" class="tab-pane fade active show" role="tabpanel" aria-labelledby="best-tab" tabindex="0">
                        <div class="row">
                            @foreach($bestseller as $product)
                                <div class="col-lg-3 col-md-4 col-sm-6">
                                    <div class="single-grid-product mb-40  rounded-0 p-2">
                                        <div class="product-image">
                                             <div class="product-label">
                                            @if(!empty($product->discount) && $product->discount > 0)
                                                <span >{{ $product->discount }}%</span>
                                             @endif
                                            </div>

                                            <a href="{{route('product.details', $product->slug)}}">
                                                <img src="{{ asset('admin-assets/uploads/products/' . $product->image) }}" class="img-fluid" alt="{{ $product->name }}">
                                            </a>

                                            <div class="product-action">
                                                <ul>
                                                 <li>
                                                        @if(Cart::instance('cart')->content()->where('id', $product->id)->count() > 0)
                                                            {{-- Already in cart → red icon & link to cart --}}
                                                            <a href="{{ route('cart.index') }}">
                                                                <i class="fa fa-cart-plus text-danger"></i>
                                                            </a>
                                                        @else
                                                            {{-- Not in cart → form submit when clicking --}}
                                                            <form method="POST" action="{{ route('cart.add') }}" id="add-to-cart-{{ $product->id }}">
                                                                @csrf
                                                                <input type="hidden" name="id" value="{{ $product->id }}">
                                                                <input type="hidden" name="quantity" value="1">
                                                                <input type="hidden" name="name" value="{{ $product->name }}">
                                                                <input type="hidden" name="price" value="{{ $product->sale_price == '' ? $product->regular_price : $product->sale_price }}">
                                                                <a href="javascript:void(0);" onclick="document.getElementById('add-to-cart-{{ $product->id }}').submit();">
                                                                    <i class="fa fa-cart-plus"></i>
                                                                </a>
                                                            </form>
                                                        @endif
                                                    </li>
                                                    <li><a href=""><i class="fa fa-eye"></i></a></li>

                                                    <li>
                                                        @if(Cart::instance('wishlist')->content()->where('id',$product->id)->count() > 0)
                                                            <a href="{{ route('wishlist.index') }}">
                                                                <i class="fa fa-heart-o text-danger"></i>
                                                            </a>
                                                        @else
                                                            <form method="POST" action="{{ route('wishlist.add') }}" id="add-to-wishlist-{{ $product->id }}">
                                                                @csrf
                                                                <input type="hidden" name="id" value="{{ $product->id }}">
                                                                <input type="hidden" name="quantity" value="1">
                                                                <input type="hidden" name="name" value="{{ $product->name }}">
                                                                <input type="hidden" name="stock_status" value="{{ $product->stock_status }}">
                                                                <input type="hidden" name="price"
                                                                    value="{{ $product->sale_price == '' ? $product->regular_price : $product->sale_price }}">

                                                                <a href="javascript:void(0);" onclick="document.getElementById('add-to-wishlist-{{ $product->id }}').submit();">
                                                                    <i class="fa fa-heart-o"></i>
                                                                </a>
                                                            </form>
                                                        @endif
                                                    </li>
                                                </ul>
                                            </div>
                                        </div>

                                        <div class="product-content">
                                            <h3 class="title">
                                                <a href="{{route('product.details', $product->slug)}}">{{ $product->name }}</a>
                                            </h3>
                                            <p class="product-price">
                                             @if($product->sale_price < $product->regular_price)
                                                <span class="discounted-price">RM{{ $product->sale_price }}</span>
                                                <span class="main-price discounted">RM{{ $product->regular_price }}</span>
                                             @else
                                              <span class="discounted-price">RM{{ $product->sale_price }}</span>
                                             @endif
                                            </p>
                                        </div>
                                    </div>
                                    <!--  Single Grid product End -->
                                </div>
                            @endforeach
                        </div>
                    </div>
                    <div id="new-arrival" class="tab-pane" role="tabpanel" aria-labelledby="arrival-tab" tabindex="0">
                        <div class="row">
                            @foreach($newarrival as $product)
                                <div class="col-lg-3 col-md-4 col-sm-6">
                                    <!--  Single Grid product Start -->
                                    <div class="single-grid-product mb-40 rounded-0 p-2">
                                        <div class="product-image">
                                             <div class="product-label">

                                                @if(!empty($product->discount) && $product->discount > 0)
                                                <span >{{ $product->discount }}%</span>
                                                @endif

                                            </div>

                                            <a href="#">
                                                <img src="{{ asset('admin-assets/uploads/products/' . $product->image) }}" class="img-fluid" alt="{{ $product->name }}">
                                            </a>

                                             <div class="product-action">
                                                <ul>
                                                 <li>
                                                        @if(Cart::instance('cart')->content()->where('id', $product->id)->count() > 0)
                                                            {{-- Already in cart → red icon & link to cart --}}
                                                            <a href="{{ route('cart.index') }}">
                                                                <i class="fa fa-cart-plus text-danger"></i>
                                                            </a>
                                                        @else
                                                            {{-- Not in cart → form submit when clicking --}}
                                                            <form method="POST" action="{{ route('cart.add') }}" id="add-to-cart-{{ $product->id }}">
                                                                @csrf
                                                                <input type="hidden" name="id" value="{{ $product->id }}">
                                                                <input type="hidden" name="quantity" value="1">
                                                                <input type="hidden" name="name" value="{{ $product->name }}">
                                                                <input type="hidden" name="price" value="{{ $product->sale_price == '' ? $product->regular_price : $product->sale_price }}">
                                                                <a href="javascript:void(0);" onclick="document.getElementById('add-to-cart-{{ $product->id }}').submit();">
                                                                    <i class="fa fa-cart-plus"></i>
                                                                </a>
                                                            </form>
                                                        @endif
                                                    </li>
                                                    <li><a href=""><i class="fa fa-eye"></i></a></li>

                                                    <li>
                                                        @if(Cart::instance('wishlist')->content()->where('id',$product->id)->count() > 0)
                                                            <a href="{{ route('wishlist.index') }}">
                                                                <i class="fa fa-heart-o text-danger"></i>
                                                            </a>
                                                        @else
                                                            <form method="POST" action="{{ route('wishlist.add') }}" id="add-to-wishlist-{{ $product->id }}">
                                                                @csrf
                                                                <input type="hidden" name="id" value="{{ $product->id }}">
                                                                <input type="hidden" name="quantity" value="1">
                                                                <input type="hidden" name="name" value="{{ $product->name }}">
                                                                <input type="hidden" name="stock_status" value="{{ $product->stock_status }}">
                                                                <input type="hidden" name="price"
                                                                    value="{{ $product->sale_price == '' ? $product->regular_price : $product->sale_price }}">

                                                                <a href="javascript:void(0);" onclick="document.getElementById('add-to-wishlist-{{ $product->id }}').submit();">
                                                                    <i class="fa fa-heart-o"></i>
                                                                </a>
                                                            </form>
                                                        @endif
                                                    </li>
                                                </ul>
                                            </div>
                                        </div>

                                        <div class="product-content">
                                            <h3 class="title">
                                                <a href="{{route('product.details', $product->slug)}}">{{ $product->name }}</a>
                                            </h3>
                                            <p class="product-price">
                                             @if($product->sale_price < $product->regular_price)
                                                <span class="discounted-price">RM{{ $product->sale_price }}</span>
                                                <span class="main-price discounted">RM{{ $product->regular_price }}</span>
                                             @else
                                              <span class="discounted-price">RM{{ $product->sale_price }}</span>
                                             @endif
                                            </p>
                                        </div>
                                    </div>
                                    <!--  Single Grid product End -->
                                </div>
                            @endforeach
                        </div>
                    </div>
                     <div id="trending" class="tab-pane" role="tabpanel" aria-labelledby="trending-tab" tabindex="0">
                        <div class="row">
                            @foreach($trendingPro as $product)
                                <div class="col-lg-3 col-md-4 col-sm-6">
                                    <!--  Single Grid product Start -->
                                    <div class="single-grid-product mb-40 rounded-0 p-2">
                                        <div class="product-image">
                                             <div class="product-label">

                                             @if(!empty($product->discount) && $product->discount > 0)
                                                <span >{{ $product->discount }}%</span>
                                             @endif

                                            </div>

                                            <a href="#">
                                                <img src="{{ asset('admin-assets/uploads/products/' . $product->image) }}" class="img-fluid" alt="{{ $product->name }}">
                                            </a>

                                            <div class="product-action">
                                                <ul>
                                                    <li><a href=""><i class="fa fa-cart-plus"></i></a></li>
                                                    <li><a href=""><i class="fa fa-eye"></i></a></li>
                                                    <li><a href=""><i class="fa fa-heart-o"></i></a></li>
                                                </ul>
                                            </div>
                                        </div>

                                        <div class="product-content">
                                            <h3 class="title">
                                                <a href="{{route('product.details', $product->slug)}}">{{ $product->name }}</a>
                                            </h3>
                                            <p class="product-price">
                                             @if($product->sale_price < $product->regular_price)
                                                <span class="discounted-price">RM{{ $product->sale_price }}</span>
                                                <span class="main-price discounted">RM{{ $product->regular_price }}</span>
                                             @else
                                              <span class="discounted-price">RM{{ $product->sale_price }}</span>
                                             @endif
                                            </p>
                                        </div>
                                    </div>
                                    <!--  Single Grid product End -->
                                </div>
                            @endforeach
                        </div>
                    </div>
                     <div id="offer" class="tab-pane" role="tabpanel" aria-labelledby="offer-tab" tabindex="0">
                        <div class="row">
                            @foreach($offerPro as $product)
                                <div class="col-lg-3 col-md-4 col-sm-6">
                                    <!--  Single Grid product Start -->
                                    <div class="single-grid-product mb-40 rounded-0 p-2">
                                        <div class="product-image">
                                             <div class="product-label">

                                              @if(!empty($product->discount) && $product->discount > 0)
                                                <span >{{ $product->discount }}%</span>
                                              @endif

                                            </div>

                                            <a href="#">
                                                <img src="{{ asset('admin-assets/uploads/products/' . $product->image) }}" class="img-fluid" alt="{{ $product->name }}">
                                            </a>

                                             <div class="product-action">
                                                <ul>
                                                 <li>
                                                        @if(Cart::instance('cart')->content()->where('id', $product->id)->count() > 0)
                                                            {{-- Already in cart → red icon & link to cart --}}
                                                            <a href="{{ route('cart.index') }}">
                                                                <i class="fa fa-cart-plus text-danger"></i>
                                                            </a>
                                                        @else
                                                            {{-- Not in cart → form submit when clicking --}}
                                                            <form method="POST" action="{{ route('cart.add') }}" id="add-to-cart-{{ $product->id }}">
                                                                @csrf
                                                                <input type="hidden" name="id" value="{{ $product->id }}">
                                                                <input type="hidden" name="quantity" value="1">
                                                                <input type="hidden" name="name" value="{{ $product->name }}">
                                                                <input type="hidden" name="price" value="{{ $product->sale_price == '' ? $product->regular_price : $product->sale_price }}">
                                                                <a href="javascript:void(0);" onclick="document.getElementById('add-to-cart-{{ $product->id }}').submit();">
                                                                    <i class="fa fa-cart-plus"></i>
                                                                </a>
                                                            </form>
                                                        @endif
                                                    </li>
                                                    <li><a href=""><i class="fa fa-eye"></i></a></li>

                                                    <li>
                                                        @if(Cart::instance('wishlist')->content()->where('id',$product->id)->count() > 0)
                                                            <a href="{{ route('wishlist.index') }}">
                                                                <i class="fa fa-heart-o text-danger"></i>
                                                            </a>
                                                        @else
                                                            <form method="POST" action="{{ route('wishlist.add') }}" id="add-to-wishlist-{{ $product->id }}">
                                                                @csrf
                                                                <input type="hidden" name="id" value="{{ $product->id }}">
                                                                <input type="hidden" name="quantity" value="1">
                                                                <input type="hidden" name="name" value="{{ $product->name }}">
                                                                <input type="hidden" name="stock_status" value="{{ $product->stock_status }}">
                                                                <input type="hidden" name="price"
                                                                    value="{{ $product->sale_price == '' ? $product->regular_price : $product->sale_price }}">

                                                                <a href="javascript:void(0);" onclick="document.getElementById('add-to-wishlist-{{ $product->id }}').submit();">
                                                                    <i class="fa fa-heart-o"></i>
                                                                </a>
                                                            </form>
                                                        @endif
                                                    </li>
                                                </ul>
                                            </div>
                                        </div>

                                        <div class="product-content">
                                            <h3 class="title">
                                                <a href="{{route('product.details', $product->slug)}}">{{ $product->name }}</a>
                                            </h3>
                                            <p class="product-price">
                                             @if($product->sale_price < $product->regular_price)
                                                <span class="discounted-price">RM{{ $product->sale_price }}</span>
                                                <span class="main-price discounted">RM{{ $product->regular_price }}</span>
                                             @else
                                              <span class="discounted-price">RM{{ $product->sale_price }}</span>
                                             @endif
                                            </p>
                                        </div>
                                    </div>
                                    <!--  Single Grid product End -->
                                </div>
                            @endforeach
                        </div>
                    </div>
                </div>


            </div>
        </div>
        <!--Product section end-->

        <!-- Banner section start -->
        <div class="banner-section section pb-40 pb-sm-30 pb-xs-0">
           <div class="container px-3">
            <div class="section-title text-center mb-30">
               <h2>Discount for you</h2>
            </div>
            <div class="row g-4">
                <div class="col-12 col-xl-6 d-flex">
                    <div class="single-grid-product rounded-0 p-2">
                        <div class="card-body">
                            <!-- Swiper -->

                                    @foreach($special_offers as $offer)
                                    <div class="swiper-slide">
                                        <div class="text-center position-relative">
                                            <div class="product-label">
                                                @if(!empty($product->discount) && $product->discount > 0)
                                                <span >{{ $product->discount }}%</span>
                                              @endif
                                            </div>
                                            <img src="{{ asset('admin-assets/uploads/products/offers/' . $offer->offerImg) }}"
                                                class="img-fluid" alt="">

                                            <div class=" product-content mt-4">
                                               <h4 class="fw-semibold">
                                                {{ $offer->name }}
                                            </h4>
                                              <p class="product-price">
                                                @if($product->sale_price < $product->regular_price)
                                                    <span class="discounted-price">RM{{ $offer->sale_price }}</span>
                                                    <span class="main-price discounted">RM{{ $offer->regular_price }}</span>
                                                @else
                                                <span class="discounted-price">RM{{ $offer->sale_price }}</span>
                                                @endif
                                              </p>
                                                <div class="mt-3">
                                                    <a href="{{route('product.details', $product->slug)}}"
                                                        class="btn px-4">Shop Now</a>
                                                </div>

                                            </div>
                                        </div>
                                    </div>
                                    @endforeach


                        </div>
                    </div>
                </div>
                <div class="col-12 col-xl-6 d-flex">
                    <div class="d-flex flex-column gap-4 w-100">

                        @foreach($special_offer2 as $product)
                        <div class="single-grid-product rounded-0 p-2">
                            <div class="card-body">
                                <div class="row g-2 align-items-center">

                                    @if($loop->iteration % 2 == 1)
                                    {{-- Odd: Text Left, Image Right --}}
                                    <div class="col-12 col-md-7 order-2 order-md-1 text-center text-md-start">

                                       <div class=" product-content text-md-start" >
                                               <h4 class="fw-semibold">
                                                {{ $product->name }}

                                             </h4>
                                            <h4 class="fw-semibold text-danger">
                                              @if(!empty($product->discount) && $product->discount > 0)
                                                <span >Discount {{ $product->discount }}%</span>
                                               @endif
                                            </h4>

                                              <p class="product-price">
                                                @if($product->sale_price < $product->regular_price)
                                                    <span class="discounted-price">RM{{ $product->sale_price }}</span>
                                                    <span class="main-price discounted">RM{{ $product->regular_price }}</span>
                                                @else
                                                <span class="discounted-price">RM{{ $product->sale_price }}</span>
                                                @endif
                                              </p>
                                                <div class="mt-3">
                                                    <a href="{{route('product.details', $product->slug)}}"
                                                        class="btn px-4">Shop Now</a>
                                                </div>

                                            </div>
                                    </div>
                                    <div class="col-12 col-md-5 order-1 order-md-2">
                                        <img src="{{ asset('admin-assets/uploads/products/offers/' . $product->offerImg) }}"
                                            class="img-fluid rounded-0" alt="{{ $product->name }}">
                                    </div>
                                    @else
                                    {{-- Even: Image Left, Text Right --}}
                                    <div class="col-12 col-md-5">
                                        <img src="{{ asset('admin-assets/uploads/products/offers/' . $product->offerImg) }}"
                                            class="img-fluid rounded-0" alt="{{ $product->name }}">
                                    </div>
                                    <div class="col-12 col-md-7 order-2">
                                        <div class=" product-content text-md-start" >
                                               <h4 class="fw-semibold">
                                                {{ $product->name }}
                                              </h4>
                                               <h4 class="fw-semibold text-danger">
                                                @if(!empty($product->discount) && $product->discount > 0)
                                                    <span >Discount {{ $product->discount }}%</span>
                                                @endif
                                              </h4>
                                              <p class="product-price">
                                                @if($product->sale_price < $product->regular_price)
                                                    <span class="discounted-price">RM{{ $product->sale_price }}</span>
                                                    <span class="main-price discounted">RM{{ $product->regular_price }}</span>
                                                @else
                                                <span class="discounted-price">RM{{ $product->sale_price }}</span>
                                                @endif
                                              </p>
                                                <div class="mt-3">
                                                    <a href="{{route('product.details', $product->slug)}}"
                                                        class="btn px-4">Shop Now</a>
                                                </div>

                                            </div>
                                    </div>
                                    @endif

                                </div><!-- end row -->
                            </div>
                        </div>
                        @endforeach

                    </div>
                </div>
            </div>
            <!--end row-->
        </div>
        </div>
        <!-- Banner section End -->


        <!--Features section start-->
        <div class="features-section section pt-30 pt-lg-15 pt-md-0 pt-sm-0 pt-xs-15">
            <div class="container">
                <div class="row">

                    <div class="col-lg-4 col-md-6">
                        <!-- Single Feature Start -->
                        <div class="single-feature mb-30">
                            <div class="feature-image">
                                <img src="./assets/images/icons/feature-1.png" class="img-fluid" alt="">
                            </div>
                            <div class="feature-content">
                                <h4 class="title">Free home delivery</h4>
                                <p class="short-desc">Provide free home delivery for the all product over RM100 </p>
                            </div>
                        </div>
                        <!-- Single Feature End -->
                    </div>
                    <div class="col-lg-4 col-md-6">
                        <!-- Single Feature Start -->
                        <div class="single-feature mb-30">
                            <div class="feature-image">
                                <img src="./assets/images/icons/feature-2.png" class="img-fluid" alt="">
                            </div>
                            <div class="feature-content">
                                <h4 class="title">Quality Products</h4>
                                <p class="short-desc">We ensure the product quality that is our main goal </p>
                            </div>
                        </div>
                        <!-- Single Feature End -->
                    </div>
                    <div class="col-lg-4 col-md-6">
                        <!-- Single Feature Start -->
                        <div class="single-feature mb-30">
                            <div class="feature-image">
                                <img src="./assets/images/icons/feature-3.png" class="img-fluid" alt="">
                            </div>
                            <div class="feature-content">
                                <h4 class="title">3 Days Return</h4>
                                <p class="short-desc">Provide free home delivery for the all product over RM100 </p>
                            </div>
                        </div>
                        <!-- Single Feature End -->
                    </div>

                </div>
            </div>
        </div>
        <!--Features section end-->

        <!--Blog section start-->
        <div class="blog-section section pt-65 pt-lg-45 pt-md-35 pt-sm-20 pt-xs-15 pb-65 pb-lg-45 pb-md-35 pb-sm-25 pb-xs-15">
            <div class="container">

                <div class="row mb-50 mb-xs-20">
                    <div class="col">
                        <div class="section-title text-center">
                            <h2>Latest Post From Blog</h2>
                            <span>OUR BLOG POST</span>
                        </div>
                    </div>
                </div>

                <div class="row gy-4">

                   @foreach($blogs as $blog)
                    <div class="blog col-lg-4 col-md-6">

                       <a href="{{ route('blog.details', $blog->slug) }}"><div class=" card blog-inner mb-10 h-100  rounded-0">
                            <div class="blog-media">
                                <img src="{{ asset('admin-assets/uploads/blogImg/' . $blog->image) }}" alt="">
                            </div>
                            <div class="content px-2">
                                <h3 class="title ">{{$blog->title}}</h3>
                                <a class="read-more" href="{{ route('blog.details', $blog->slug) }}">Read more</a>
                            </div>
                        </div>
                       </a>
                    </div>
                  @endforeach
                </div>

            </div>
        </div>
        <!--Blog section end-->

        <!-- Testimonial Area Start -->
        <div class="testimonial-section section pb-80 pb-lg-60 pb-md-50 pb-sm-40 pb-xs-40">
            <div class="container">
                <div class="row">
                    <div class="col-12">
                        <div class="testimonial-wrap bg-gray-two pt-45 pb-30">
                            <div class="row justify-content-center">
                                <div class="col-lg-12">
                                    <div class="testimonial-wrapper section-space--inner">
                                        <div class="testimonial-slider-content">
                                           @foreach ($testimonials as $testi)
                                               <div class="item">
                                                <div class="row align-items-center">
                                                    <div class="col-md-5">
                                                        <div class="testimonial-image">
                                                            <img src="{{ asset('admin-assets/uploads/testimonialImg/' . $testi->main_img) }}" alt="{{$testi->name}}">
                                                        </div>
                                                    </div>
                                                    <div class="col-md-7">
                                                        <div class="testimonial testimonial-style-2 gutter-item">
                                                            <div class="testimonial-inner">
                                                                <div class="testimonial-author">
                                                                    <div class="author-thumb">
                                                                        <img src="{{ asset('admin-assets/uploads/testimonialImg/' . $testi->reviewer_img) }}" alt="{{$testi->name}}">
                                                                    </div>
                                                                    <div class="author-info">
                                                                        <h4>{{$testi->name}}</h4>
                                                                        <span>{{$testi->designation}}</span>
                                                                    </div>
                                                                </div>
                                                                <div class="testimonial-description">
                                                                    <blockquote class="testimonials-text">
                                                                        <p>“ {{$testi->comment}} ”</p>
                                                                    </blockquote>
                                                                </div>
                                                            </div>
                                                        </div>
                                                    </div>
                                                </div>
                                            </div>
                                           @endforeach

                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>




@endsection
