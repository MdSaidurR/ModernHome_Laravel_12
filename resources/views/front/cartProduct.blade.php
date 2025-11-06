 <div class="col-12">
                        <!-- Cart Table -->
                        <div class="cart-table table-responsive mb-30">
                           @if(session('cart') && count(session('cart')) > 0)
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
                                        @foreach (session('cart') as $key => $value)
                                            <tr data-id="{{ $key }}">
                                                <td class="pro-thumbnail">
                                                    <img src="{{ asset('admin-assets/uploads/products/' . $value['image']) }}"
                                                        alt="{{ $value['name'] }}" class="img-fluid">
                                                </td>
                                                <td class="pro-title"><a href="#">{{ $value['name'] }}</a></td>
                                                <td class="pro-price"><span>RM{{ $value['price'] }}</span></td>
                                                <td class="pro-quantity">
                                                   <div class="pro-qty"><input type="number" class="quantity" name="quantity" value="{{ $value['quantity'] }}" min="1"></div>
                                                </td>
                                                <td class="pro-subtotal"><span>RM{{ $value['price'] * $value['quantity'] }} </span></td>
                                                <td class="pro-remove">
                                                    <a href="{{ route('cart.remove', $key) }}">
                                                        <i class="fa fa-trash-o"></i>
                                                    </a>
                                                </td>
                                            </tr>
                                        @endforeach
                                    </tbody>
                                </table>
                            @else
                                <div class="text-center py-5">
                                    <h4>Your cart is empty 🛒</h4>
                                    <p><a href="{{ route('front.home') }}" class="btn btn-primary mt-3">Continue Shopping</a></p>
                                </div>
                            @endif

                        </div>

                        <div class="row">

                            <div class="col-lg-6 col-12 mb-5">
                                <!-- Calculate Shipping -->
                                <div class="calculate-shipping">
                                    <h4>Calculate Shipping</h4>
                                    <form action="#">
                                        <div class="row">
                                            <div class="col-md-6 col-12 mb-25">
                                                <select class="nice-select">
                                                    <option>Bangladesh</option>
                                                    <option>China</option>
                                                    <option>country</option>
                                                    <option>India</option>
                                                    <option>Japan</option>
                                                </select>
                                            </div>
                                            <div class="col-md-6 col-12 mb-25">
                                                <select class="nice-select">
                                                    <option>Dhaka</option>
                                                    <option>Barisal</option>
                                                    <option>Khulna</option>
                                                    <option>Comilla</option>
                                                    <option>Chittagong</option>
                                                </select>
                                            </div>
                                            <div class="col-md-6 col-12 mb-25">
                                                <input type="text" placeholder="Postcode / Zip">
                                            </div>
                                            <div class="col-md-6 col-12 mb-25">
                                                <button class="btn">Estimate</button>
                                            </div>
                                        </div>
                                    </form>
                                </div>
                                <!-- Discount Coupon -->
                                <div class="discount-coupon">
                                    <h4>Discount Coupon Code</h4>
                                    <form action="#">
                                        <div class="row">
                                            <div class="col-md-6 col-12 mb-25">
                                                <input type="text" placeholder="Coupon Code">
                                            </div>
                                            <div class="col-md-6 col-12 mb-25">
                                                <button class="btn">Apply Code</button>
                                            </div>
                                        </div>
                                    </form>
                                </div>
                            </div>

                            <!-- Cart Summary -->
                            <div class="col-lg-6 col-12 mb-30 d-flex">
                                <div class="cart-summary">
                                    <div class="cart-summary-wrap">
                                        <h4>Cart Summary</h4>
                                        <p>Sub Total <span>RM{{ number_format(session('cart_subtotal', 0), 2) }}</span></p>
                                        <p>Vat (8%) <span>RM{{ number_format(session('cart_vat', 0), 2) }}</span></p>
                                        <h2>Grand Total <span>RM{{ number_format(session('cart_total', 0), 2) }}</span></h2>
                                    </div>
                                    <div class="cart-summary-button">
                                        <button class="btn">Checkout</button>
                                        <button class="btn">Update Cart</button>
                                    </div>
                                </div>
                            </div>

                        </div>

                    </div>
