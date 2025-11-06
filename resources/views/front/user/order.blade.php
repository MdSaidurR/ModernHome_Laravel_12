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
                    <div class="myaccount-content">

                            <div class="p-2 rounded-0" style="background-color:#f56e00;">
                                <h4 class="text-white fw-bold">My Orders</h4>
                            </div>
                            <table class="table table-bordered">
                                <thead class="thead-light">
                                    <tr>
                                        <th>No</th>
                                        <th>Name</th>
                                        <th>Order Date</th>
                                        <th>Status</th>
                                        <th>Total</th>
                                        <th>Action</th>
                                    </tr>
                                </thead>

                                <tbody>
                                    @if($cusorders->isNotEmpty())
                                    @foreach($cusorders as $order)
                                    <tr>
                                        <td>{{ $cusorders->total() - ($cusorders->firstItem() + $loop->index) + 1 }}</td>
                                        <td>{{ $order->name }}</td>
                                        <td>{{ $order->created_at }}</td>
                                        <td>
                                            @if($order->status == 'pending')
                                            <span class="badge bg-secondary">Pending</span>
                                            @elseif($order->status == 'confirmed')
                                            <span class="badge bg-warning text-dark">Confirmed</span>
                                            @elseif($order->status == 'processing')
                                            <span class="badge bg-info text-dark">Processing</span>
                                            @elseif($order->status == 'shipped')
                                            <span class="badge bg-primary">Shipped</span>
                                            @elseif($order->status == 'delivered')
                                            <span class="badge bg-success">Delivered</span>
                                            @elseif($order->status == 'returned')
                                            <span class="badge bg-dark">Returned</span>
                                            @elseif($order->status == 'canceled')
                                            <span class="badge bg-danger">Canceled</span>
                                            @else
                                            <span class="badge bg-light text-dark">Unknown</span>
                                            @endif
                                        </td>
                                        <td>RM{{ $order->total }}</td>
                                        <td><a href="{{ route('user.order.details', ['order_id'=>$order->id]) }}" class="btn">View</a></td>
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
                    </div>

                </div>

            </div>
        </div>
    </div>
    @endsection
