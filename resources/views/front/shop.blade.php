@php
use Surfsidemedia\Shoppingcart\Facades\Cart;
@endphp
@extends('front.layouts.app')
@section('content')

@foreach ( $shopImg as $cover )
<div class="page-banner-section section bg-image" data-bg="{{ asset('admin-assets/uploads/sliderImg/' . $cover->image) }}">
    <div class="container">
        <div class="row">
            <div class="col">

                <div class="page-banner text-start">
                    <h2>{{ $cover->caption }}</h2>
                    <ul class="page-breadcrumb">
                        <li><a href="index.html">Home</a></li>
                        <li>{{ $cover->caption }}</li>
                    </ul>
                </div>

            </div>
        </div>
    </div>
</div>
@endforeach

<!-- Page Banner Section End -->
<!-- Shop Section Start -->
<div class="shop-section section pt-60 pt-lg-40 pt-md-30 pt-sm-20 pt-xs-30  pb-70 pb-lg-50 pb-md-40 pb-sm-20 pb-xs-20">
    <div class="container">

         @if (session('warning'))
            <div class="alert alert-warning alert-dismissible fade show text-center position-relative" role="alert">
                {{ session('warning') }}
                <button type="button" class="btn-close text-danger" data-bs-dismiss="alert" aria-label="Close" style="filter: invert(36%) sepia(95%) saturate(7481%) hue-rotate(355deg) brightness(92%) contrast(97%);"></button>
            </div>
        @endif

        <div class="row">
            <div class="col-12">
                <div class="shop-area">
                    <div class="row">
                        <div class="col-12">
                            <!-- Grid & List View Start -->
                            <div class="shop-topbar-wrapper d-flex justify-content-between align-items-center">
                                <div class="grid-list-option d-flex">
                                    <ul class="nav">
                                        <li>
                                            <a class="active show" data-bs-toggle="tab" href="#grid"><i
                                                    class="fa fa-th"></i></a>
                                        </li>
                                        <li>
                                            <a data-bs-toggle="tab" href="#list" class=""><i
                                                    class="fa fa-th-list"></i></a>
                                        </li>
                                    </ul>
                                    <p> Showing {{ $shopping->firstItem() }}–{{ $shopping->lastItem() }} of {{ $shopping->total() }} results</p>
                                </div>
                                <!--Toolbar Short Area Start-->
                                <div class="toolbar-short-area d-md-flex align-items-center">
                                    <div class="toolbar-shorter">
                                        <label>Sort By:</label>
                                        <form method="GET" action="{{ route('front.shop') }}">
                                             <select name="sort" class="wide" onchange="this.form.submit()">
                                                 <option value="">Default</option> <option value="latest" {{ request('sort') == 'latest' ? 'selected' : '' }}>Latest</option>
                                                 <option value="name_asc" {{ request('sort') == 'name_asc' ? 'selected' : '' }}>Name, A to Z</option>
                                                  <option value="name_desc" {{ request('sort') == 'name_desc' ? 'selected' : '' }}>Name, Z to A</option>
                                                  <option value="low_high" {{ request('sort') == 'low_high' ? 'selected' : '' }}>Price, low to high</option>
                                                  <option value="high_low" {{ request('sort') == 'high_low' ? 'selected' : '' }}>Price, high to low</option>
                                                </select>
                                        </form>
                                    </div>
                                </div>
                                <!--Toolbar Short Area End-->
                            </div>
                            <!-- Grid & List View End -->
                        </div>
                    </div>
                    <div class="row">

                     <div class="col-lg-3 mb-4">
                        <div class="make-me-sticky">
                            <h5 class="fw-bold mb-3">PRODUCTS TYPE</h5>
                             <ul class="list-unstyled mb-4">
                                @foreach($mainCategories as $main)
                                    <li>
                                        <a href="javascript:void(0)"
                                        class="category-link"
                                        data-type="main"
                                        data-slug="{{ $main->maincateslug }}">
                                        {{ $main->cate_name }}
                                        </a>
                                    </li>
                                @endforeach
                            </ul>

                            <h5 class="fw-bold mb-3">PRODUCTS CATEGORY</h5>
                             <ul class="list-unstyled">
                                @foreach($subCategories as $sub)
                                    <li>
                                        <a href="javascript:void(0)"
                                        class="category-link"
                                        data-type="sub"
                                        data-slug="{{ $sub->subcateslug }}">
                                        {{ $sub->sub_cate_name }}
                                        </a>
                                    </li>
                                @endforeach
                            </ul>
                        </div>
                      </div>

                        <div class="col-lg-9">
                            <div id="product-list">
                              <div class="row">
                                <div class="col-12">
                                    <div class="shop-product">
                                        <div id="myTabContent-2" class="tab-content">
                                            <div id="grid" class="tab-pane fade active show">
                                                <div class="product-grid-view">
                                                    <div class="row">
                                                        @foreach($shopping as $product)
                                                        <div class="col-lg-4 col-md-4 col-sm-6">
                                                            <div class="single-grid-product mb-40 p-2">
                                                                <div class="product-image">
                                                                    <div class="product-label">
                                                                        <span>-20%</span>
                                                                    </div>

                                                                    <a
                                                                        href="{{route('product.details', $product->slug)}}">
                                                                        <img src="{{ asset('admin-assets/uploads/products/' . $product->image) }}"
                                                                            class="img-fluid"
                                                                            alt="{{ $product->name }}">
                                                                    </a>

                                                                    <div class="product-action">
                                                                        <ul>
                                                                            <li>
                                                                                @if(Cart::instance('cart')->content()->where('id',
                                                                                $product->id)->count() > 0)
                                                                                {{-- Already in cart → red icon & link to cart --}}
                                                                                <a href="{{ route('cart.index') }}">
                                                                                    <i
                                                                                        class="fa fa-cart-plus text-danger"></i>
                                                                                </a>
                                                                                @else
                                                                                {{-- Not in cart → form submit when clicking --}}
                                                                                <form method="POST"
                                                                                    action="{{ route('cart.add') }}"
                                                                                    id="add-to-cart-{{ $product->id }}">
                                                                                    @csrf
                                                                                    <input type="hidden" name="id"
                                                                                        value="{{ $product->id }}">
                                                                                    <input type="hidden" name="quantity"
                                                                                        value="1">
                                                                                    <input type="hidden" name="name"
                                                                                        value="{{ $product->name }}">
                                                                                    <input type="hidden" name="price"
                                                                                        value="{{ $product->sale_price == '' ? $product->regular_price : $product->sale_price }}">
                                                                                    <a href="javascript:void(0);"
                                                                                        onclick="document.getElementById('add-to-cart-{{ $product->id }}').submit();">
                                                                                        <i class="fa fa-cart-plus"></i>
                                                                                    </a>
                                                                                </form>
                                                                                @endif
                                                                            </li>
                                                                            <li><a href=""><i class="fa fa-eye"></i></a>
                                                                            </li>

                                                                            <li>
                                                                                @if(Cart::instance('wishlist')->content()->where('id',$product->id)->count()
                                                                                > 0)
                                                                                <a href="{{ route('wishlist.index') }}">
                                                                                    <i
                                                                                        class="fa fa-heart-o text-danger"></i>
                                                                                </a>
                                                                                @else
                                                                                <form method="POST"
                                                                                    action="{{ route('wishlist.add') }}"
                                                                                    id="add-to-wishlist-{{ $product->id }}">
                                                                                    @csrf
                                                                                    <input type="hidden" name="id"
                                                                                        value="{{ $product->id }}">
                                                                                    <input type="hidden" name="quantity"
                                                                                        value="1">
                                                                                    <input type="hidden" name="name"
                                                                                        value="{{ $product->name }}">
                                                                                    <input type="hidden"
                                                                                        name="stock_status"
                                                                                        value="{{ $product->stock_status }}">
                                                                                    <input type="hidden" name="price"
                                                                                        value="{{ $product->sale_price == '' ? $product->regular_price : $product->sale_price }}">

                                                                                    <a href="javascript:void(0);"
                                                                                        onclick="document.getElementById('add-to-wishlist-{{ $product->id }}').submit();">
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
                                                                        <a
                                                                            href="{{route('product.details', $product->slug)}}">{{ $product->name }}</a>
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
                                            <div id="list" class="tab-pane fade">
                                                <div class="product-list-view">
                                                    <!-- Single List Product Start -->
                                                    <div class="product-list-item mb-40">
                                                        @foreach($shopping as $product)
                                                        <div class="row mt-2">
                                                            <div class="col-md-4 col-sm-6">
                                                                <div class="single-grid-product">
                                                                    <div class="product-image">
                                                                        <div class="product-label">
                                                                            <span class="sale">New</span>
                                                                        </div>
                                                                    <a href="{{route('product.details', $product->slug)}}">
                                                                        <img src="{{ asset('admin-assets/uploads/products/' . $product->image) }}"
                                                                            class="img-fluid"
                                                                            alt="{{ $product->name }}">
                                                                       </a>
                                                                        <div class="product-action">
                                                                          <ul>
                                                                            <li>
                                                                                @if(Cart::instance('cart')->content()->where('id',
                                                                                $product->id)->count() > 0)
                                                                                {{-- Already in cart → red icon & link to cart --}}
                                                                                <a href="{{ route('cart.index') }}">
                                                                                    <i
                                                                                        class="fa fa-cart-plus text-danger"></i>
                                                                                </a>
                                                                                @else
                                                                                {{-- Not in cart → form submit when clicking --}}
                                                                                <form method="POST"
                                                                                    action="{{ route('cart.add') }}"
                                                                                    id="add-to-cart-{{ $product->id }}">
                                                                                    @csrf
                                                                                    <input type="hidden" name="id"
                                                                                        value="{{ $product->id }}">
                                                                                    <input type="hidden" name="quantity"
                                                                                        value="1">
                                                                                    <input type="hidden" name="name"
                                                                                        value="{{ $product->name }}">
                                                                                    <input type="hidden" name="price"
                                                                                        value="{{ $product->sale_price == '' ? $product->regular_price : $product->sale_price }}">
                                                                                    <a href="javascript:void(0);"
                                                                                        onclick="document.getElementById('add-to-cart-{{ $product->id }}').submit();">
                                                                                        <i class="fa fa-cart-plus"></i>
                                                                                    </a>
                                                                                </form>
                                                                                @endif
                                                                            </li>
                                                                            <li><a href=""><i class="fa fa-eye"></i></a>
                                                                            </li>

                                                                            <li>
                                                                                @if(Cart::instance('wishlist')->content()->where('id',$product->id)->count()
                                                                                > 0)
                                                                                <a href="{{ route('wishlist.index') }}">
                                                                                    <i
                                                                                        class="fa fa-heart-o text-danger"></i>
                                                                                </a>
                                                                                @else
                                                                                <form method="POST"
                                                                                    action="{{ route('wishlist.add') }}"
                                                                                    id="add-to-wishlist-{{ $product->id }}">
                                                                                    @csrf
                                                                                    <input type="hidden" name="id"
                                                                                        value="{{ $product->id }}">
                                                                                    <input type="hidden" name="quantity"
                                                                                        value="1">
                                                                                    <input type="hidden" name="name"
                                                                                        value="{{ $product->name }}">
                                                                                    <input type="hidden"
                                                                                        name="stock_status"
                                                                                        value="{{ $product->stock_status }}">
                                                                                    <input type="hidden" name="price"
                                                                                        value="{{ $product->sale_price == '' ? $product->regular_price : $product->sale_price }}">

                                                                                    <a href="javascript:void(0);"
                                                                                        onclick="document.getElementById('add-to-wishlist-{{ $product->id }}').submit();">
                                                                                        <i class="fa fa-heart-o"></i>
                                                                                    </a>
                                                                                </form>
                                                                                @endif
                                                                            </li>
                                                                        </ul>
                                                                        </div>
                                                                    </div>
                                                                </div>
                                                            </div>
                                                            <div class="col-md-8 col-sm-6">
                                                                <div class="product-content-shop-list">
                                                                    <div class="product-content">
                                                                        <h3 class="title">
                                                                          <a
                                                                            href="{{route('product.details', $product->slug)}}">{{ $product->name }}</a>
                                                                        </h3>
                                                                        <div class="product-category-rating">
                                                                            <span class="rating">
                                                                                <i class="fa fa-star active"></i>
                                                                                <i class="fa fa-star active"></i>
                                                                                <i class="fa fa-star active"></i>
                                                                                <i class="fa fa-star active"></i>
                                                                                <i class="fa fa-star-o"></i>
                                                                            </span>
                                                                            <span class="review"><a href="#">(1
                                                                                    review)</a></span>
                                                                        </div>

                                                                        <p class="product-price"><span
                                                                                class="discounted-price">RM{{ $product->sale_price }}</span>
                                                                            <span
                                                                                class="main-price discounted">RM{{ $product->regular_price }}</span>
                                                                        </p>
                                                                        <p class="product-desc">{{ $product->short_description }}</p>
                                                                    </div>
                                                                </div>
                                                            </div>

                                                        </div>
                                                        <hr class="mt-2">
                                                        @endforeach
                                                    </div>

                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                            <div class="row mb-30 mb-sm-40 mb-xs-30">
                                <div class="col">
                                    <div class="card-footer clearfix">
                                        {{ $shopping->links('pagination::bootstrap-5') }}
                                    </div>
                                </div>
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
@section('scripts')
 <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
<script>
$(function() {
    // Function to load products dynamically
    function loadProducts(params = {}) {
        let url = "{{ route('front.shop') }}";

        $.ajax({
            url: url,
            data: params,
            beforeSend: function () {
                $('#product-list').html('<p class="text-center my-5">Loading...</p>');
            },
            success: function (data) {
                let content = $(data).find('#product-list').html();
                $('#product-list').html(content);
            },
            error: function () {
                alert('Failed to load products');
            }
        });
    }

    // 🔹 Handle category clicks (load products dynamically)
    $(document).on('click', '.category-link', function (e) {
        e.preventDefault();

        let type = $(this).data('type');
        let slug = $(this).data('slug');
        let params = {};

        if (type === 'main') params.maincateslug = slug;
        if (type === 'sub') params.subcateslug = slug;

        // Include current sort selection in AJAX request
        let sort = $('#sort-products').val();
        if (sort) params.sort = sort;

        loadProducts(params);
    });


    // 🔹 Highlight active category link
    $(document).on('click', '.category-link', function () {
        $('.category-link').removeClass('active');
        $(this).addClass('active');
    });
});
</script>
@endsection
