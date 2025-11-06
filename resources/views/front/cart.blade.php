@php
   use Surfsidemedia\Shoppingcart\Facades\Cart;
@endphp
@extends('front.layouts.app')
@section('content')
@foreach ( $cartImg as $cover )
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
        <!--Cart section start-->
        <div class="cart-section section pt-90 pt-lg-70 pt-md-60 pt-sm-50 pt-xs-45  pb-70 pb-lg-50 pb-md-40 pb-sm-30 pb-xs-20">
            <div class="container">
                <div class="row">
                    @if($items->count() > 0)
                     <div class="col-md-8">
                         <div class="cart-table table-responsive mb-30">
                            <table class="table">
                                    <thead>
                                        <tr>
                                            <th class="pro-thumbnail">Image</th>
                                            <th class="pro-title">Product</th>
                                            <th class="pro-price">Price</th>
                                            <th class="pro-quantity">Quantity</th>
                                            <th class="pro-subtotal">Subtotal</th>
                                            <th class="pro-remove">Remove</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        @foreach($items as $item)
                                            <tr>
                                                <td class="pro-thumbnail">
                                                    <img src="{{asset('admin-assets/uploads/products')}}/{{$item->model->image}}"
                                                        alt="{{$item->name}}}" class="img-fluid">
                                                </td>
                                                <td class="pro-title"><a href="#">{{$item->name}}</a></td>
                                                <td class="pro-price"><span>RM{{$item->price}}</span></td>
                                                <td class="pro-quantity">
                                                    <div class="pro-qty">
                                                        <form method="POST" action="{{route('cart.qty.decrease',['rowId'=>$item->rowId])}}" id="dec-{{ $item->rowId }}">
                                                            @csrf
                                                            @method('PUT')
                                                             <div class="dec qtybtn pt-2" onclick="document.getElementById('dec-{{ $item->rowId }}').submit();">-</div>
                                                        </form>
                                                        <input type="number" class="cart-qty text-center" value="{{$item->qty}}" min="1" readonly>
                                                       <form method="POST" action="{{ route('cart.qty.increase', ['rowId' => $item->rowId]) }}" id="inc-{{ $item->rowId }}">
                                                        @csrf
                                                        @method('PUT')
                                                        <div class="inc qtybtn pt-2" onclick="document.getElementById('inc-{{ $item->rowId }}').submit();">+</div>
                                                    </form>
                                                    </div>
                                                </td>
                                                <td class="pro-subtotal"><span>RM{{$item->subtotal}} </span></td>
                                                <td class="pro-remove">
                                                    <form method="POST" action="{{ route('cart.item.remove', ['rowId' => $item->rowId]) }}">
                                                        @csrf
                                                        @method('DELETE')
                                                        <button type="submit" class="btn border">
                                                            <i class="fa fa-trash-o"></i>
                                                        </button>
                                                    </form>
                                                </td>
                                            </tr>
                                        @endforeach
                                    </tbody>
                                </table>
                         </div>
                     </div>

                     <div class="col-md-4">
                        <div class="cart-summary">
                                   @php
                                        $cart = Cart::instance('cart');
                                        $subTotal       = (float) str_replace(',', '', $cart->subtotal());
                                        $vat            = (float) str_replace(',', '', $cart->tax());
                                        $deliveryCharge = $cart->count() > 0 ? session('delivery_charge', 99) : 0;
                                        $grandTotal     = (float) str_replace(',', '', $cart->total()) + $deliveryCharge;
                                    @endphp

                                    <div class="cart-summary-wrap">
                                        <h4>Cart Summary</h4>
                                        <p>Sub Total <span>RM {{ number_format($subTotal, 2) }}</span></p>
                                        <p>Vat (8%) <span>RM {{ number_format($vat, 2) }}</span></p>
                                        <p>Delivery <span>RM {{ number_format($deliveryCharge, 2) }}</span></p>
                                        <h2>Grand Total <span>RM {{ number_format($grandTotal, 2) }}</span></h2>
                                    </div>
                                    <div class="cart-summary-button">
                                       <a href="{{route('cart.checkout')}}"> <button class="btn">Checkout</button></a>
                                    </div>
                                </div>
                     </div>
                      @else
                      <div class="col-12">
                                <div class="text-center py-5">
                                    <h4>Your cart is empty 🛒</h4>
                                    <p><a href="{{ route('front.home') }}" class="btn  mt-3">Continue Shopping</a></p>
                                </div>
                      </div>
                            @endif







                </div>
            </div>
        </div>
@endsection

