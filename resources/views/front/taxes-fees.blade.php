
@extends('front.layouts.app')
@section('content')
  <!-- Page Banner Section Start -->

        @foreach ( $taxImg as $cover )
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
            <h4 class="mb-4">Taxes & Fees</h4>
            <p>Please review our Taxes & Fees policy carefully to understand how charges are applied to your purchases:
            </p>

            <div class="mb-4">
                <h6>1. Prices & Tax Inclusion</h6>
                <p>
                    All prices displayed on our website are in <strong>Malaysian Ringgit (MYR)</strong>.<br>
                    Unless otherwise stated, prices are <strong>exclusive of 8% Sales & Service Tax (SST)</strong>,
                    shipping fees, and other applicable charges.
                </p>
            </div>

            <div class="mb-4">
                <h6>2. Sales & Service Tax (SST)</h6>
                <p>
                    Purchases delivered within Malaysia are subject to an <strong>8% SST</strong> in accordance with
                    Malaysian law.<br>
                    The applicable tax amount will be automatically calculated at checkout and shown before you confirm
                    payment.
                </p>
            </div>

            <div class="mb-4">
                <h6>4. Shipping Fees</h6>
                <p>
                    Shipping costs are calculated separately and will be displayed at checkout.<br>
                    Free shipping may be offered during promotions or for orders above a specified amount.
                </p>
            </div>

            <div class="mb-4">
                <h6>5. Currency Conversion</h6>
                <p>
                    If you are purchasing from outside Malaysia, your bank or payment provider may charge additional
                    fees for <strong>currency conversion</strong> or international transactions.<br>
                    We are not responsible for such charges.
                </p>
            </div>
        </div>
        </div>

@endsection
