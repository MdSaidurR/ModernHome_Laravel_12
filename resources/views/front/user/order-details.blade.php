@extends('front.layouts.app')
@section('content')
<!-- Page Banner Section Start -->
<div class="page-banner-section section bg-image" data-bg="assets/images/bg/breadcrumb.png">
    <div class="container">
        <div class="row">
            <div class="col">

                <div class="page-banner text-start">
                    <h2>My Account</h2>
                    <ul class="page-breadcrumb">
                        <li><a href="index.html">Home</a></li>
                        <li>My Account</li>
                    </ul>
                </div>

            </div>
        </div>
    </div>
</div>
<!-- Page Banner Section End -->
<!--My Account section start-->
<div
    class="my-account-section section pt-90 pt-lg-70 pt-md-60 pt-sm-50 pt-xs-45  pb-100 pb-lg-80 pb-md-70 pb-sm-60 pb-xs-50">
    <div class="container">
        <div class="row">

            <div class="col-12">
                <div class="row">
                    <!-- My Account Tab Menu Start -->
                    <div class="col-lg-3 col-12">
                        @include('front.layouts.sidebar')
                    </div>
                    <!-- My Account Tab Menu End -->

                    <!-- My Account Tab Content Start -->
                    <div class="col-lg-9 col-12">
                        <div class="myaccount-table table-responsive">
                          <div class="card-header">
                             <h4 class="p-2 text-white" style="background-color:#f56e00;">My Order Items</h4>
                          </div>
                            <table class="table table-bordered">
                                <thead class="thead-light">
                                    <tr>
                                        <th>Id</th>
                                        <th>Name</th>
                                        <th>Price</th>
                                        <th>Qty</th>
                                        <th>Category</th>

                                    </tr>
                                </thead>

                                <tbody>
                                    @if($cusOrderItems->isNotEmpty())
                                    @foreach($cusOrderItems as $item)
                                    <tr>
                                        <td>{{ $loop->iteration }}</td>
                                        <td> <div class="d-flex align-items-center">
                                        <img src="{{ asset('admin-assets/uploads/products/'.$item->product->image) }}"
                                             alt="{{ $item->product->name }}"
                                             class="img-fluid me-2"
                                             style="width: 50px; height: 50px; object-fit: cover;">
                                        <a href=""
                                           target="_blank"
                                           class="fw-bold text-decoration-none">
                                           {{ $item->product->name }}
                                        </a>
                                    </div></td>
                                        <td>RM{{ $item->price }}</td>
                                        <td>{{ $item->quantity }}</td>
                                        <td> {{ $item->product->subCategory->sub_cate_name }}</td>

                                    </tr>
                                    @endforeach
                                    @else
                                    <tr>
                                        <td colspan="5"> Records Not Found</td>
                                    </tr>
                                    @endif

                                </tbody>
                            </table>

                        </div>

                        <div class="card shadow-sm mb-4">
                            <div class="card-header rounded-0" style="background-color:#f56e00;">
                                <h4 class="mb-0  text-white">Shipping Address</h4>
                            </div>
                            <div class="card-body">
                                <p class="fw-bold mb-1">{{ $order->name }}</p>
                                <p class="mb-1">{{ $order->address }}</p>
                                <p class="mb-1">{{ $order->locality }}</p>
                                <p class="mb-1">{{ $order->city }}, {{ $order->country }}</p>
                                <p class="mb-1">{{ $order->landmark }}</p>
                                <p class="mb-3">{{ $order->zip }}</p>
                                <p class="mb-0"><strong>Mobile:</strong> {{ $order->phone }}</p>
                            </div>
                        </div>

                        <div class="card shadow-sm">
                            <div class="card-header rounded-0" style="background-color:#f56e00;">
                                <h4 class="mb-0 text-white">Transactions</h4>
                            </div>
                            <div class="card-body p-0">
                                <div class="table-responsive">
                                    <table class="table table-striped table-bordered mb-0">
                                        <tbody>
                                            <tr>
                                                <th>Subtotal</th>
                                                <td>RM{{ $order->subtotal }}</td>
                                                <th>Tax</th>
                                                <td>RM{{ $order->tax }}</td>
                                                <th>Delivery Charge</th>
                                                <td>RM{{ $order->delivery_charge }}</td>
                                            </tr>
                                            <tr>
                                                <th>Total</th>
                                                <td>RM{{ $order->total }}</td>
                                                <th>Payment Mode</th>
                                                <td>{{ $transaction->mode }}</td>
                                                <th>Status</th>
                                                <td>
                                                    @if($transaction->status == 'success')
                                                        <span class="badge bg-success">Success</span>
                                                    @elseif($transaction->status == 'failed')
                                                        <span class="badge bg-danger">Failed</span>
                                                    @elseif($transaction->status == 'refunded')
                                                        <span class="badge bg-secondary">Refunded</span>
                                                    @else
                                                        <span class="badge bg-warning text-dark">Pending</span>
                                                    @endif
                                                </td>
                                            </tr>
                                        </tbody>
                                    </table>
                                </div>
                            </div>
                        </div>

                    </div>

                </div>

            </div>
        </div>
    </div>
    @endsection
