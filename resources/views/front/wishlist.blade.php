@php
   use Surfsidemedia\Shoppingcart\Facades\Cart;
@endphp
@extends('front.layouts.app')
@section('content')

        <!-- Page Banner Section Start -->
        <div class="page-banner-section section bg-image" data-bg="{{asset('front-assets/images/cover/1.jpg')}}">
            <div class="container">
                <div class="row">
                    <div class="col">

                        <div class="page-banner text-start">
                            <h2>Wishlist</h2>
                            <ul class="page-breadcrumb">
                                <li><a href="index.html">Home</a></li>
                                <li>Wishlist</li>
                            </ul>
                        </div>

                    </div>
                </div>
            </div>
        </div>
        <!-- Page Banner Section End -->
        <!--Wishlist section start-->
        <div class="wishlist-section section pt-90 pt-lg-70 pt-md-60 pt-sm-50 pt-xs-45  pb-70 pb-lg-50 pb-md-40 pb-sm-30 pb-xs-20">
            <div class="container">
                <div class="row">

                    <div class="col-12">
                        <!-- Cart Table -->
                        <div class="cart-table table-responsive mb-30">
                         @if($wishitems->count() > 0)
                            <table class="table">
                                <thead>
                                    <tr>
                                        <th class="pro-thumbnail">Image</th>
                                        <th class="pro-title">Product</th>
                                        <th class="pro-price">Price</th>
                                        <th class="pro-stock">Stock Status</th>
                                        <th class="pro-addtocart">Add to cart</th>
                                        <th class="pro-remove">Remove</th>
                                    </tr>
                                </thead>
                                <tbody>
                                 @foreach($wishitems as $item)
                                    <tr>
                                        <td class="pro-thumbnail">
                                             <img src="{{asset('admin-assets/uploads/products')}}/{{$item->model->image}}"
                                                        alt="{{$item->name}}}" class="img-fluid">
                                        </td>
                                        <td class="pro-title"><a href="#">{{$item->name}}</a></td>
                                        <td class="pro-price"><span>RM{{$item->price}}</span></td>
                                        <td class="pro-stock"><span class="in-stock">{{ $item->options->stock_status }}</span></td>
                                        <td class="pro-addtocart">
                                        <form method="POST" action="{{ route('wishlist.move.to.cart', $item->rowId) }}">
                                         @csrf
                                         <button type="submit" class="btn">Add to cart</button>
                                        </form>

                                        </td>
                                        <td class="pro-remove">
                                            <form method="POST" action="{{ route('wishlist.item.remove', ['rowId' => $item->rowId]) }}">
                                                @csrf
                                                @method('DELETE')
                                                <button type="submit" class="btn btn-action  border-2 cart-product-btn-delete">
                                                    <i class="fa fa-trash-o"></i>
                                                </button>
                                            </form>

                                        </td>
                                    </tr>
                                 @endforeach
                                </tbody>
                            </table>
                         @else
                                <div class="text-center py-5">
                                    <h4>Your Wishlist is empty 🛒</h4>
                                    <p><a href="{{ route('front.home') }}" class="btn mt-3">Continue Shopping</a></p>
                                </div>
                            @endif
                        </div>
                    </div>

                </div>
            </div>
        </div>


        <!-- Page Banner Section End -->
        <!--Cart section sta
@endsection

