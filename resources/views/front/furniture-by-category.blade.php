@php
use Surfsidemedia\Shoppingcart\Facades\Cart;
@endphp
@extends('front.layouts.app')
@section('content')

<div class="page-banner-section section bg-image" data-bg="{{asset('front-assets/images/cover/7.jpg')}}">
    <div class="container">
        <div class="row">
            <div class="col">

                <div class="page-banner text-start">
                    <h2>Category</h2>
                    <ul class="page-breadcrumb">
                        <li><a href="index.html">Name</a></li>
                        <li>{{$maincategory->cate_name}}</li>
                    </ul>
                </div>

            </div>
        </div>
    </div>
</div>
<!-- Page Banner Section End -->
<!-- Shop Section Start -->
<div class="shop-section section pt-30 pt-lg-20 pt-md-15 pt-sm-10 pt-xs-30  pb-70 pb-lg-50 pb-md-40 pb-sm-20 pb-xs-20">
    <div class="container">

                                                    <div class="row">
                                                        @foreach($products as $product)
                                                        <div class="col-lg-3 col-md-4 col-sm-6">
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
                                                                        <span
                                                                            class="discounted-price">RM{{ $product->sale_price }}</span>
                                                                        <span
                                                                            class="main-price discounted">RM{{ $product->regular_price }}</span>
                                                                    </p>
                                                                </div>
                                                            </div>
                                                            <!--  Single Grid product End -->
                                                        </div>
                                                        @endforeach

                                                    </div>

    </div>
</div>
@endsection
