@extends('admin.layouts.app')

@section('content')

<section class="content-header">
    <div class="container-fluid my-2">
        <div class="row mb-2">
            <div class="col-sm-6">
                <h3 class="listTitle">SLIDER IMAGE LIST</h3>
            </div>
            <div class="col-sm-6 text-right">
                <a href="{{route('admin.product.create')}}" class="btn btn-primary">ADD NEW PRODUCT</a>
            </div>
        </div>
    </div>
    <!-- /.container-fluid -->
</section>
<!-- Main content -->
<section class="content">
    <!-- Default box -->
    <div class="container-fluid">

        <div class="card">
            <form action="" method="get">
                <div class="card-header">
                    <div class="card-title">
                        <button type="button" onClick="window.location.href=''"
                            class="btn btn-danger btn-sm">Reset</button>
                    </div>
                    <div class="card-tools">
                        <div class="input-group input-group" style="width: 250px;">
                            <input value="{{ Request::get('keyword')}}" type="text" name="keyword"
                                class="form-control float-right" placeholder="Search">

                            <div class="input-group-append">
                                <button type="submit" class="btn btn-default">
                                    <i class="fas fa-search"></i>
                                </button>
                            </div>
                        </div>
                    </div>
                </div>
            </form>
            <div class="card-body table-responsive p-0">
                <table class="table table-hover text-nowrap">
                    <thead>
                        <tr>
                            <th width="60">ID</th>
                            <th>Image</th>
                            <th>Name</th>
                            <th>Price</th>
                            <th>Discount</th>
                            <th>SalePrice</th>
                            <th>SKU</th>
                            <th>Category</th>
                            <th>Sub Category</th>
                            <th>Used For</th>
                            <th>Stock</th>
                            <th>Quantity</th>
                            <th>Uploaded By</th>
                            <th>Status</th>
                            <th width="100">Action</th>
                        </tr>
                    </thead>
                    <tbody>
                        @if($products->isNotEmpty())
                        @foreach($products as $product)
                        <tr>
                            <td>{{ $product->id }}</td>
                            <td><img width="40" src="{{ asset('/admin-assets/uploads/products/'.$product->image)}}" alt=""></td>
                            <td>{{$product->name}}</td>
                            <td>{{$product->regular_price}}</td>
                            <td>{{$product->discount}}</td>
                            <td>{{$product->sale_price}}</td>
                            <td>{{$product->sku}}</td>
                            <td>{{$product->mainCategory->cate_name}}</td>
                            <td>{{$product->subCategory->sub_cate_name}}</td>
                            <td>{{$product->type}}</td>
                            <td>{{$product->stock_status}}</td>
                            <td>{{$product->quantity}}</td>
                            <td>{{$product->user->name}}</td>

                            <td>
                                @if( $product->status == 'publish')
                                <svg class="text-success-500 h-6 w-6 text-success" xmlns="http://www.w3.org/2000/svg"
                                    fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor"
                                    aria-hidden="true">
                                    <path stroke-linecap="round" stroke-linejoin="round" d="M9 12l2 2 4-4m6 2a9 9 0
                                                 11-18 0 9 9 0 0118 0z"></path>
                                </svg>

                                @else
                                <svg class="text-danger h-6 w-6" xmlns="http://www.w3.org/2000/svg" fill="none"
                                    viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" aria-hidden="true">
                                    <path stroke-linecap="round" stroke-linejoin="round"
                                        d="M10 14l2-2m0 0l2-2m-2 2l-2-2m2 2l2 2m7-2a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                                </svg>
                                @endif
                            </td>

                            <td>

                                <a href=""
                                    title="View Details"
                                    data-toggle="tooltip">
                                    <span class="fa fa-eye"></span></a>
                                <a href="{{ route('admin.product.edit',$product->id)}}" title='Update Record'
                                    data-toggle='tooltip'><span class='fa fa-edit'></span></a>

                            </td>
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
            <div class="card-footer clearfix">
                {{ $products->links('pagination::bootstrap-5') }}
            </div>
        </div>
    </div>
    <!-- /.card -->
</section>

@endsection
