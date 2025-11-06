
@extends('front.layouts.app')
@section('content')
  <!-- Page Banner Section Start -->

        @foreach ( $trackingImg as $cover )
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
            <h4>Order Tracking</h4>
            <p>We make it easy for you to track your orders from the moment they are shipped until they reach your
                doorstep:</p>

            <div class="mb-4">
                <h6>1. Tracking Number</h6>
                <p>
                    Once your order has been processed and shipped, you will receive a <strong>tracking number</strong>
                    via email or SMS.<br>
                    This number allows you to monitor your shipment’s journey.
                </p>
            </div>

            <div class="mb-4">
                <h6>2. How to Track</h6>
                <ul>
                    <li>Go to our <strong>Order Tracking page</strong> on the website.</li>
                    <li>Enter your <strong>Order ID</strong> (provided in your confirmation email) and your email
                        address.</li>
                    <li>Click <strong>Track</strong> to view the latest shipping status.</li>
                </ul>
            </div>

            <div class="mb-4">
                <h6>3. Courier Tracking</h6>
                <p>
                    You may also track directly on the courier’s website (e.g., <strong>PosLaju, J&T Express, Ninja Van,
                        DHL</strong>) using the tracking number provided.
                </p>
            </div>

            <div class="mb-4">
                <h6>4. Tracking Updates</h6>
                <p>
                    Tracking information is usually updated within <strong>24 hours</strong> after your order has been
                    dispatched.<br>
                    Please allow some time for the system to reflect your latest status.
                </p>
            </div>

            <div class="mb-4">
                <h6>5. Problems with Tracking</h6>
                <p>
                    If your tracking number does not show results after 48 hours, or if your package seems delayed,
                    please contact our support team at
                    <a href="mailto:support@yourstore.com">support@yourstore.com</a>.
                </p>
            </div>
        </div>
        </div>

@endsection
