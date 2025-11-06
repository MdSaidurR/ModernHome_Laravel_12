@php
use Surfsidemedia\Shoppingcart\Facades\Cart;
@endphp
@extends('front.layouts.app')
@section('content')

@foreach ( $checkOutImg as $cover )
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
<!--Checkout section start-->
<div
    class="checkout-section section pt-90 pt-lg-70 pt-md-60 pt-sm-50 pt-xs-40  pb-70 pb-lg-50 pb-md-40 pb-sm-30 pb-xs-20">
    <div class="container">
        <div class="row">
            <div class="col-12">

                <!-- Checkout Form Start-->
                <form action="{{ route('cart.place.an.order') }}" class="checkout-form" method="POST">
                     @csrf
                    <div class="row row-40">

                        <div class="col-lg-7">

                            <!-- Billing Address -->
                            <div id="billing-form" class="mb-10">
                                <h4 class="checkout-title">Shipping Address</h4>
                                  @if($address)
                            <!-- Existing Address -->
                                <div class="row">
                                    <div class="col-md-12">
                                        <div class="my-account_address-list-item">
                                            <div class="my-account_address-list_detail">
                                                <p><strong>{{ $address->name }}</strong></p>
                                                <p>{{ $address->address }}</p>
                                                <p>{{ $address->landmark }}</p>
                                                <p>{{ $address->city }}, {{ $address->state }}</p>
                                                <p>{{ $address->zip }}</p>
                                                <p>{{ $address->phone }}</p>
                                            </div>
                                        </div>
                                    </div>
                                    <div class="col-12 mt-3">

                                    <div class="check-box">
                                        <input type="checkbox" name="is_shipping_different" id="shiping_address" value="1" data-shipping
                                            class="@error('is_shipping_different') is-invalid @enderror"
                                            {{ old('is_shipping_different') ? 'checked' : '' }}>
                                        <label for="shiping_address">Ship to Different Address</label>
                                        @error('is_shipping_different')
                                            <span class="invalid-feedback"><strong>{{ $message }}</strong></span>
                                        @enderror
                                    </div>
                                </div>
                                </div>
                            @else
                                <div class="row">

                                    <div class="col-md-6 col-12">
                                        <label for="name">First Name*</label>
                                        <input type="text" name="name" id="name"
                                            class="form-control form-control-lg border-2 @error('name') is-invalid @enderror"
                                            placeholder="First Name" value="{{ old('name') }}">
                                        @error('name')
                                        <span class="invalid-feedback"><strong>{{ $message }}</strong></span>
                                        @enderror
                                    </div>

                                    <div class="col-md-6 col-12">
                                        <label for="phone">Phone no*</label>
                                        <input type="text" name="phone" id="phone"
                                            class="form-control form-control-lg border-2 @error('phone') is-invalid @enderror"
                                            placeholder="Phone number" value="{{ old('phone') }}">
                                        @error('phone')
                                        <span class="invalid-feedback"><strong>{{ $message }}</strong></span>
                                        @enderror
                                    </div>

                                    <div class="col-12">
                                        <label for="address">Address*</label>
                                        <input type="text" name="address" id="address"
                                            class="form-control form-control-lg border-2 @error('address') is-invalid @enderror"
                                            placeholder="Address line 1" value="{{ old('address') }}">
                                        @error('address')
                                        <span class="invalid-feedback"><strong>{{ $message }}</strong></span>
                                        @enderror
                                    </div>

                                    <div class="col-12">
                                        <label for="landmark">Landmark</label>
                                        <input type="text" name="landmark" id="landmark"
                                            class="form-control form-control-lg border-2 @error('landmark') is-invalid @enderror"
                                            placeholder="Address line 2" value="{{ old('landmark') }}">
                                        @error('landmark')
                                        <span class="invalid-feedback"><strong>{{ $message }}</strong></span>
                                        @enderror
                                    </div>

                                    <div class="col-md-6 col-12">
                                        <label for="city">Town/City*</label>
                                        <input type="text" name="city" id="city"
                                            class="form-control form-control-lg border-2 @error('city') is-invalid @enderror"
                                            placeholder="Town/City" value="{{ old('city') }}">
                                        @error('city')
                                        <span class="invalid-feedback"><strong>{{ $message }}</strong></span>
                                        @enderror
                                    </div>

                                    <div class="col-md-6 col-12">
                                        <label for="state">State*</label>
                                        <input type="text" name="state" id="state"
                                            class="form-control form-control-lg border-2 @error('state') is-invalid @enderror"
                                            placeholder="State" value="{{ old('state') }}">
                                        @error('state')
                                        <span class="invalid-feedback"><strong>{{ $message }}</strong></span>
                                        @enderror
                                    </div>

                                    <div class="col-md-6 col-12 mb-20">
                                        <label for="zip">Zip Code*</label>
                                        <input type="text" name="zip" id="zip"
                                            class="form-control form-control-lg border-2 @error('zip') is-invalid @enderror"
                                            placeholder="Zip Code" value="{{ old('zip') }}">
                                        @error('zip')
                                        <span class="invalid-feedback"><strong>{{ $message }}</strong></span>
                                        @enderror
                                    </div>

                                </div>
                            @endif

                            </div>

                            <!-- Shipping Address -->
                            <div id="shipping-form">
                             <h4 class="checkout-title">Shipping Address</h4>

                             <div class="row">

                                    <div class="col-md-6 col-12">
                                        <label for="name">First Name*</label>
                                        <input type="text" name="name" id="name"
                                            class="form-control form-control-lg border-2 @error('name') is-invalid @enderror"
                                            placeholder="First Name" value="{{ old('name') }}">
                                        @error('name')
                                        <span class="invalid-feedback"><strong>{{ $message }}</strong></span>
                                        @enderror
                                    </div>

                                    <div class="col-md-6 col-12">
                                        <label for="phone">Phone no*</label>
                                        <input type="text" name="phone" id="phone"
                                            class="form-control form-control-lg border-2 @error('phone') is-invalid @enderror"
                                            placeholder="Phone number" value="{{ old('phone') }}">
                                        @error('phone')
                                        <span class="invalid-feedback"><strong>{{ $message }}</strong></span>
                                        @enderror
                                    </div>

                                    <div class="col-12">
                                        <label for="address">Address*</label>
                                        <input type="text" name="address" id="address"
                                            class="form-control form-control-lg border-2 @error('address') is-invalid @enderror"
                                            placeholder="Address line 1" value="{{ old('address') }}">
                                        @error('address')
                                        <span class="invalid-feedback"><strong>{{ $message }}</strong></span>
                                        @enderror
                                    </div>

                                    <div class="col-12">
                                        <label for="landmark">Landmark</label>
                                        <input type="text" name="landmark" id="landmark"
                                            class="form-control form-control-lg border-2 @error('landmark') is-invalid @enderror"
                                            placeholder="Address line 2" value="{{ old('landmark') }}">
                                        @error('landmark')
                                        <span class="invalid-feedback"><strong>{{ $message }}</strong></span>
                                        @enderror
                                    </div>

                                    <div class="col-md-6 col-12">
                                        <label for="city">Town/City*</label>
                                        <input type="text" name="city" id="city"
                                            class="form-control form-control-lg border-2 @error('city') is-invalid @enderror"
                                            placeholder="Town/City" value="{{ old('city') }}">
                                        @error('city')
                                        <span class="invalid-feedback"><strong>{{ $message }}</strong></span>
                                        @enderror
                                    </div>

                                    <div class="col-md-6 col-12">
                                        <label for="state">State*</label>
                                        <input type="text" name="state" id="state"
                                            class="form-control form-control-lg border-2 @error('state') is-invalid @enderror"
                                            placeholder="State" value="{{ old('state') }}">
                                        @error('state')
                                        <span class="invalid-feedback"><strong>{{ $message }}</strong></span>
                                        @enderror
                                    </div>

                                    <div class="col-md-6 col-12 mb-20">
                                        <label for="zip">Zip Code*</label>
                                        <input type="text" name="zip" id="zip"
                                            class="form-control form-control-lg border-2 @error('zip') is-invalid @enderror"
                                            placeholder="Zip Code" value="{{ old('zip') }}">
                                        @error('zip')
                                        <span class="invalid-feedback"><strong>{{ $message }}</strong></span>
                                        @enderror
                                    </div>

                                </div>

                            </div>

                        </div>

                        <div class="col-lg-5">
                            <div class="row">

                                <!-- Cart Total -->
                                <div class="col-12 mb-60">

                                    <h4 class="checkout-title">Cart Total</h4>

                                    <div class="checkout-cart-total">

                                        <h4>Product <span>Total</span></h4>

                                        <ul>

                                         @foreach(Cart::instance('cart')->content() as $item)

                                           <li>{{ $item->name }} x {{ $item->qty }} <span>RM{{ number_format($item->subtotal, 2) }}</span> </td>

                                         @endforeach
                                        </ul>

                                        @php
                                            $cart = Cart::instance('cart');
                                            $subTotal       = (float) str_replace(',', '', $cart->subtotal());
                                            $vat            = (float) str_replace(',', '', $cart->tax());
                                            $deliveryCharge = $cart->count() > 0 ? session('delivery_charge', 99) : 0;
                                            $grandTotal     = (float) str_replace(',', '', $cart->total()) + $deliveryCharge;
                                        @endphp

                                        <p>Sub Total <span>RM {{ number_format($subTotal, 2) }}</span></p>
                                        <p>Vat (8%) <span>RM {{ number_format($vat, 2) }}</span></p>
                                        <p>Shipping Fee <span>RM {{ number_format($deliveryCharge, 2) }}</span></p>
                                        <h4>Grand Total <span>RM {{ number_format($grandTotal, 2) }}</span></h4>

                                    </div>
                                  <button class="place-order btn btn-lg btn-round" type="submit">Place order</button>
                                </div>

                            </div>
                        </div>

                    </div>
                </form>

            </div>
        </div>
    </div>
</div>

@endsection

<script>
document.addEventListener('DOMContentLoaded', function() {
    const checkbox = document.querySelector('input[name="is_shipping_different"]');
    const shippingForm = document.getElementById('shipping-form');

    // Hide by default
    shippingForm.style.display = 'none';

    // Show/hide when checkbox changes
    checkbox?.addEventListener('change', function() {
        if (this.checked) {
            shippingForm.style.display = 'block';
        } else {
            shippingForm.style.display = 'none';
        }
    });
});
</script>
