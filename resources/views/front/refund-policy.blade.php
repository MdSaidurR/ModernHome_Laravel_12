
@extends('front.layouts.app')
@section('content')
  <!-- Page Banner Section Start -->

         @foreach ( $refundImg as $cover )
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
            <h4 class="mb-4">Refund & Return Policy</h4>
            <p>We want you to be satisfied with your purchase. Please read our Refund & Return Policy carefully:</p>

            <div class="mb-4">
                <h6>1. Return Period</h6>
                <p>We accept returns within 14 days of delivery.</p>
            </div>

            <div class="mb-4">
                <h6>2. Eligibility for Returns</h6>
                <ul>
                <li>Items must be unused, unwashed, unaltered, and in original packaging with tags still attached.</li>
                <li>Proof of purchase (order number or receipt) is required.</li>
                </ul>
            </div>

            <div class="mb-4">
                <h6>3. Non-Returnable Items</h6>
                <ul>
                <li>Sale or clearance items.</li>
                <li>Innerwear, lingerie, swimwear, and socks (for hygiene reasons).</li>
                <li>Digital products, gift cards, and perishable goods.</li>
                </ul>
            </div>

            <div class="mb-4">
                <h6>4. Exchanges (Size/Color Issues)</h6>
                <p>
                Clothing items can be exchanged for a different size or color (subject to availability).<br>
                If the desired size/color is not available, you may request a refund or store credit.
                </p>
            </div>

            <div class="mb-4">
                <h6>5. Damaged, Defective, or Wrong Items</h6>
                <p>
                If you receive a damaged, defective, or incorrect item, please contact us within 3 days of receiving the order.<br>
                We will arrange for a replacement or full refund at no additional cost to you.
                </p>
            </div>

            <div class="mb-4">
                <h6>6. Return Shipping Costs</h6>
                <p>
                Customers are responsible for return shipping costs.<br>
                If the item is faulty, defective, or the wrong item was sent, we cover the return shipping fee.
                </p>
            </div>

            <div class="mb-4">
                <h6>7. Refund Method & Processing Time</h6>
                <p>
                Refunds will be processed to your original payment method within 7 business days after receiving and inspecting the returned item.<br>
                If you paid via online banking or FPX, please allow additional time for bank processing.
                </p>
            </div>

            <div class="mb-4">
                <h6>8. Conditions for Rejection of Refund</h6>
                <ul>
                <li>The product shows signs of wear, washing, perfume, or stains (e.g., makeup, deodorant).</li>
                <li>The tags/labels are missing or tampered with.</li>
                <li>The request is made after the 14-day return window.</li>
                </ul>
            </div>

            <div class="mb-4">
                <h6>9. How to Request a Return</h6>
                <p>
                To initiate a return or exchange, please contact our support team at
                <a href="mailto:info@ainfashion.com">info@ainfashion.com</a>
                with your order number and reason for return.
                </p>
            </div>
        </div>

@endsection
