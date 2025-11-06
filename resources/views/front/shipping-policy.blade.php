
@extends('front.layouts.app')
@section('content')
  <!-- Page Banner Section Start -->

     @foreach ( $shippingImg as $cover )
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
        <div class="blog-section section pt-40 pt-lg-40 pt-md-40 pt-sm-40 pt-xs-40  pb-40 pb-lg-40 pb-md-40 pb-sm-40 pb-xs-40">
           <div class="container pt-3">
            <h4 class="mb-4">Shipping Policy</h4>
            <p>Thank you for shopping with us. Please review our Shipping Policy to understand how your orders are
                processed and delivered:</p>

            <div class="mb-4">
                <h6>1. Order Processing</h6>
                <p>
                    Orders are processed within <strong>1–3 business days</strong> (excluding weekends and public
                    holidays).<br>
                    You will receive an email confirmation with tracking details once your order has been shipped.
                </p>
            </div>

            <div class="mb-4">
                <h6>2. Domestic Shipping (Malaysia)</h6>
                <p>
                    <strong>West Malaysia:</strong> Delivery within 3–5 business days.<br>
                    <strong>East Malaysia (Sabah & Sarawak):</strong> Delivery within 5–7 business days.<br>
                    Shipping fees: RM8 (West Malaysia), RM12 (East Malaysia).<br>
                    <strong>Free shipping</strong> is available for orders above RM150.
                </p>
            </div>
            <div class="mb-4">
                <h6>4. Courier Partners</h6>
                <p>
                    We work with trusted couriers such as <strong>PosLaju, J&T Express, Ninja Van, DHL</strong>, and
                    other reliable partners to ensure safe and timely delivery.
                </p>
            </div>

            <div class="mb-4">
                <h6>5. Order Tracking</h6>
                <p>
                    Once your order has been dispatched, a <strong>tracking number</strong> will be sent to your email
                    or SMS.<br>
                    You can track your order via our website or the courier’s tracking page.
                </p>
            </div>

            <div class="mb-4">
                <h6>6. Shipping Delays</h6>
                <p>
                    Delivery times are estimates and may be affected by factors beyond our control, such as weather,
                    festive seasons, or customs inspections.<br>
                    We appreciate your patience and understanding in such cases.
                </p>
            </div>

            <div class="mb-4">
                <h6>7. Incorrect Shipping Information</h6>
                <p>
                    Please ensure that your shipping details are accurate at checkout.<br>
                    We are not responsible for delays or failed deliveries caused by incorrect or incomplete addresses
                    provided by the customer.
                </p>
            </div>
        </div>
        </div>

@endsection
