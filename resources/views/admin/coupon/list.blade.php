
@extends('admin.layouts.app')

@section('content')

<section class="content-header">
    <div class="container-fluid my-2">
        <div class="row mb-2">
            <div class="col-sm-6">
                <h3 class="listTitle">COUPON LIST</h3>
            </div>
            <div class="col-sm-6 text-right">
                <a href="{{route('admin.coupon.add')}}" class="btn btn-primary">ADD NEW COUPON</a>
            </div>
        </div>

        @if (session('status'))
            <div class="alert alert-success alert-dismissible fade show" role="alert">
                {{ session('status') }}
                <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
            </div>
        @endif

    </div>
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
                            <th>Code</th>
                            <th>Type</th>
                            <th>Value</th>
                            <th>Cart Value</th>
                            <th> Starting Date</th>
                            <th> Expiry Date</th>
                            <th>Status</th>
                            <th width="100">Action</th>
                        </tr>
                    </thead>
                    <tbody>
                        @if($coupons->isNotEmpty())
                        @foreach($coupons as $coupon)
                        <tr>
                            <td>{{ $coupon->id }}</td>
                            <td>{{ $coupon->code }}</td>
                            <td>{{ $coupon->type }}</td>
                            <td>{{ $coupon->value }}</td>
                            <td>{{ $coupon->cart_value }}</td>
                            <td>{{ $coupon->start_date }}</td>
                            <td>{{ $coupon->expiry_date }}</td>
                            <td>
                                @if( $coupon->status == 'publish')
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

                                <a href="{{ route('admin.coupon.edit',$coupon->id)}}" title='Update Record'
                                    data-toggle='tooltip'><span class='fa fa-edit'></span></a>

                                <a href="#" onClick="changeStatusToDraft({{ $coupon->id }})" class="text-danger w-4 h-4 mr-1">
                                    <span class="fa fa-trash"></span>
                                </a>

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
                {{ $coupons->links('pagination::bootstrap-5') }}
            </div>
        </div>
    </div>
    <!-- /.card -->
</section>

@endsection

@section('customJs')

<script>
    function changeStatusToDraft(id) {
        var url = '{{ route("admin.coupon.updateStatus", "ID") }}';
        var newUrl = url.replace("ID", id);
        if (confirm("Are you sure you want to change the status to Draft?")) {
            $.ajax({
                url: newUrl,
                type: 'PATCH', // Use PATCH to update an existing resource
                data: {
                    status: 'Draft' // Send status change data
                },
                dataType: 'json',
                headers: {
                    'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
                },
                success: function(response) {
                    if (response.status) {
                        alert(response.message);
                        setTimeout(function() {
                            window.location.href = "{{ route('admin.coupon.list') }}";
                        }, 1000);
                    } else {
                        alert(response.message);
                    }
                },
                error: function(xhr, status, error) {
                    alert("There was an error processing the request.");
                }
            });
        }
    }
</script>

@endsection

