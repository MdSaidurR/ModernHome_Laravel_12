@extends('admin.layouts.app')

@section('content')

<section class="content-header">
    <div class="container-fluid my-2">
        <div class="row mb-2 align-items-center">
            <div class="col-sm-6">
                <h3 class="mb-0">ORDER DETAILS</h3>
            </div>
            <div class="col-sm-6 text-end">
                <a href="{{ route('admin.order.list') }}" class="btn btn-primary">
                    <i class="bi bi-arrow-left"></i> BACK
                </a>
            </div>
        </div>
    </div>
</section>

<section class="content">
    <div class="container-fluid">

        {{-- Order Summary --}}
        <div class="card shadow-sm mb-4">
            <div class="card-header text-white" style="background-color: #343a40;">
                <h5 class="mb-0">Order Summary</h5>
            </div>
            <div class="card-body p-0">
                <div class="table-responsive">
                    @if(Session::has('status'))
                        <div class="alert alert-success alert-dismissible fade show" role="alert">
                            {{ Session::get('status') }}
                            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                        </div>
                    @endif

                    @if(Session::has('error'))
                        <div class="alert alert-danger alert-dismissible fade show" role="alert">
                            {{ Session::get('error') }}
                            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                        </div>
                    @endif
                    <table class="table table-hover table-bordered mb-0">
                        <thead class="table-light">
                            <tr>
                                <th>Order No</th>
                                <th>Mobile</th>
                                <th>Zip Code</th>
                                <th>Order Date</th>
                                <th>Delivered Date</th>
                                <th>Canceled Date</th>
                                <th>Order Status</th>
                            </tr>
                        </thead>
                        <tbody>
                            <tr>
                                <td>{{ $order->id }}</td>
                                <td>{{ $order->phone }}</td>
                                <td>{{ $order->zip }}</td>
                                <td>{{ $order->created_at }}</td>
                                <td>{{ $order->delivered_date }}</td>
                                <td>{{ $order->canceled_date }}</td>
                                <td>
                                    @if($order->status == 'pending')
                                        <span class="badge bg-secondary">Pending</span>
                                    @elseif($order->status == 'confirmed')
                                        <span class="badge bg-info text-dark">Confirmed</span>
                                    @elseif($order->status == 'shipped')
                                        <span class="badge bg-warning text-dark">Shipped</span>
                                    @elseif($order->status == 'delivered')
                                        <span class="badge bg-success">Delivered</span>
                                    @elseif($order->status == 'returned')
                                        <span class="badge bg-dark">Returned</span>
                                    @elseif($order->status == 'canceled')
                                        <span class="badge bg-danger">canceled</span>
                                    @else
                                        <span class="badge bg-light text-dark">Unknown</span>
                                    @endif
                                </td>
                            </tr>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>

        <div class="card shadow-sm">
            <div class="card-header  text-white" style="background-color: #343a40;">
                <h5 class="mb-0">Update Status</h5>
            </div>

            <form action="{{route('admin.order.status.update')}}" method="POST">
                @csrf
                @method('PUT')
                <input type="hidden" name="order_id" value="{{$order->id}}" />
                <div class="row my-3">
                    <div class="col-md-3">
                        <div class="select ml-3">
                        <select class="form-select" id="order_status" name="order_status">
                            <option value="pending"   {{ ($order->status == 'pending') ? 'selected' : '' }}>Pending</option>
                            <option value="confirmed" {{ ($order->status == 'confirmed') ? 'selected' : '' }}>Confirmed</option>
                            <option value="shipped"   {{ ($order->status == 'shipped') ? 'selected' : '' }}>Shipped</option>
                            <option value="delivered" {{ ($order->status == 'delivered') ? 'selected' : '' }}>Delivered</option>
                            <option value="returned"  {{ ($order->status == 'returned') ? 'selected' : '' }}>Returned</option>
                            <option value="canceled"  {{ ($order->status == 'canceled') ? 'selected' : '' }}>Canceled</option>
                        </select>
                        </div>
                    </div>
                    <div class="col-md-3">
                        <button type="submit" class="btn btn-primary tf-button w208"
                            {{ $order->status == 'delivered' ? 'disabled' : '' }}>
                            Update Status
                        </button>
                    </div>
                </div>
            </form>

        </div>


        {{-- Ordered Items --}}
        <div class="card shadow-sm mb-4">
            <div class="card-header  text-white" style="background-color: #343a40;">
                <h5 class="mb-0">Ordered Items</h5>
            </div>
            <div class="card-body p-0">
                <div class="table-responsive">
                    <table class="table table-hover table-bordered mb-0">
                        <thead class="table-light">
                            <tr>
                                <th>Name</th>
                                <th class="text-center">Price</th>
                                <th class="text-center">Quantity</th>
                                <th class="text-center">SKU</th>
                                <th class="text-center">Main Category</th>
                                <th class="text-center">Sub Category</th>
                                <th class="text-center">Options</th>
                                <th class="text-center">Return Status</th>
                                <th class="text-center">Action</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach($orderItems as $item)
                            <tr>
                                <td>

                                    <div class="d-flex align-items-center">
                                        <img src="{{ asset('admin-assets/uploads/products/'.$item->product->image) }}"
                                             alt="{{ $item->product->name }}"
                                             class="img-fluid me-2"
                                             style="width: 50px; height: 50px; object-fit: cover;">
                                        <a href=""
                                           target="_blank"
                                           class="fw-bold text-decoration-none">
                                           {{ $item->product->name }}
                                        </a>
                                    </div>
                                </td>
                                <td class="text-center">RM{{ $item->price }}</td>
                                <td class="text-center">{{ $item->quantity }}</td>
                                <td class="text-center">{{ $item->product->sku }}</td>
                                <td class="text-center">{{ $item->product->mainCategory->cate_name }}</td>
                                <td class="text-center">{{ $item->product->subCategory->sub_cate_name }}</td>
                                <td class="text-center">{{ $item->options }}</td>
                                <td class="text-center">
                                    <span class="badge {{ $item->rstatus == 0 ? 'bg-success' : 'danger' }}">
                                        {{ $item->rstatus == 0 ? 'No' : 'Yes' }}
                                    </span>
                                </td>
                                <td class="text-center">
                                    <button class="btn btn-sm btn-outline-primary">
                                        <i class="bi bi-eye"></i> View
                                    </button>
                                </td>
                            </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            </div>
        </div>

        {{-- Shipping Address --}}
        <div class="card shadow-sm mb-4">
            <div class="card-header text-white" style="background-color: #343a40;">
                <h5 class="mb-0">Shipping Address</h5>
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

        {{-- Transactions --}}
        <div class="card shadow-sm">
            <div class="card-header  text-white" style="background-color: #343a40;">
                <h5 class="mb-0">Transactions</h5>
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
</section>

@endsection
