@extends('front.layouts.app')
@section('content')

<main class="main-content">

  <div class="page-banner-section section bg-image" data-bg="{{asset('front-assets/images/cover/1.jpg')}}">
    <div class="container">
        <div class="row">
            <div class="col">

                <div class="page-banner text-start">
                    <h2>Checkout</h2>
                    <ul class="page-breadcrumb">
                        <li><a href="index.html">Home</a></li>
                        <li>Checkout</li>
                    </ul>
                </div>

            </div>
        </div>
    </div>
</div>


        <div class="container px-3">

            <div class="row">
                <div class="col-12">
                    <div class="order-complete">
                        <div class="text-center mt-3">
                            <svg width="80" height="80" viewBox="0 0 80 80" fill="none"
                                xmlns="http://www.w3.org/2000/svg">
                                <circle cx="40" cy="40" r="40" fill="#f56e00" />
                                <path
                                    d="M52.9743 35.7612C52.9743 35.3426 52.8069 34.9241 52.5056 34.6228L50.2288 32.346C49.9275 32.0446 49.5089 31.8772 49.0904 31.8772C48.6719 31.8772 48.2533 32.0446 47.952 32.346L36.9699 43.3449L32.048 38.4062C31.7467 38.1049 31.3281 37.9375 30.9096 37.9375C30.4911 37.9375 30.0725 38.1049 29.7712 38.4062L27.4944 40.683C27.1931 40.9844 27.0257 41.4029 27.0257 41.8214C27.0257 42.24 27.1931 42.6585 27.4944 42.9598L33.5547 49.0201L35.8315 51.2969C36.1328 51.5982 36.5513 51.7656 36.9699 51.7656C37.3884 51.7656 37.8069 51.5982 38.1083 51.2969L40.385 49.0201L52.5056 36.8996C52.8069 36.5982 52.9743 36.1797 52.9743 35.7612Z"
                                    fill="white" />
                            </svg>
                            <h3>Your order is completed!</h3>
                            <p>Thank you. Your order has been received.</p>
                        </div>

                       <!-- Order Info Section -->
                 <div class="mt-3">
                    <div class=" mb-4">
                        <div class="card-header text-white p-1 fw-bold" style="background-color:#f56e00;">
                            ORDER INFORMATION
                        </div>

                            <table class="table table-bordered table-striped ">
                                <tbody style="width:50%; margin:auto;">
                                    <tr>
                                        <th style="width:50%;">Order Number</th>
                                        <td>{{$order->transaction->order_id}}</td>
                                    </tr>
                                    <tr>
                                        <th style="width:50%;">Date</th>
                                        <td>{{$order->created_at}}</td>
                                    </tr>
                                    <tr>
                                        <th style="width:50%;">Total</th>
                                        <td>RM{{$order->total}}</td>
                                    </tr>
                                    <tr>
                                        <th style="width:50%;">Payment Method</th>
                                        <td>{{$order->transaction->mode}}</td>
                                    </tr>
                                </tbody>
                            </table>

                    </div>

                    <!-- Order Items Section -->
                    <div class=" mb-4">
                        <div class="card-header text-white p-1 fw-bold" style="background-color:#f56e00;">
                        ORDER ITEMS
                        </div>

                            <table class="table table-bordered table-striped">
                                <thead>
                                    <tr>
                                        <th class=" fs-7" style="width:50%;">PRODUCT</th>
                                        <th class="fs-7">SUBTOTAL</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @foreach($order->OrderItems as $item)
                                    <tr>
                                        <td style="width:50%;">{{$item->product->name}} ({{ $item->price}} × {{$item->quantity}})</td>
                                        <td>RM{{ $item->price * $item->quantity }}</td>
                                    </tr>
                                    @endforeach
                                </tbody>
                            </table>

                    </div>

                    <!-- Order Totals Section -->
                    <div class="mb-4">
                        <div class="card-header  text-white p-1 fw-bold" style="background-color:#f56e00;">
                            ORDER TOTALS
                        </div>

                            <table class="table table-bordered">
                                <tbody>
                                    <tr>
                                        <th style="width:50%;">SUBTOTAL</th>
                                        <td>RM{{$order->subtotal}}</td>
                                    </tr>
                                    <tr>
                                        <th style="width:50%;">DISCOUNT</th>
                                        <td>RM{{$order->discount}}</td>
                                    </tr>
                                    <tr>
                                        <th style="width:50%;">SHIPPING</th>
                                        <td>RM{{$order->delivery_charge}}</td>
                                    </tr>
                                    <tr>
                                        <th style="width:50%;">VAT</th>
                                        <td>RM{{$order->tax}}</td>
                                    </tr>
                                    <tr class="table-primary">
                                        <th style="width:50%;">TOTAL</th>
                                        <td><strong>RM{{$order->total}}</strong></td>
                                    </tr>
                                </tbody>
                            </table>

                    </div>
                 </div>


                    </div>
                    <div class="my-4">
                        <a href="{{ route('order.receipt', ['orderid' => $transaction->order_id, 'payid' => $transaction->payment_id]) }}"
                       class="fs-6 text-decoration-underline" style="color:#f56e00;">
                            Download Receipt (PDF)
                        </a>
                    </div>
                </div>
            </div>

        </div>

</main>

@endsection
