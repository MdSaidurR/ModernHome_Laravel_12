@extends('admin.layouts.app')

@section('content')

<section class="content-header">
    <div class="container-fluid my-2">
        <div class="row mb-2">
            <div class="col-md-12">
            <div class="card p-2 rounded-0">
                <div class="d-flex justify-content-between align-items-center">
                    <h5 class=" mb-0">TESTIMONIAL LIST</h5>
                    <a href="{{ route('admin.testimonial.create') }}" class="btn btn-primary">
                        ADD NEW
                    </a>
                </div>
            </div>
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
                        <button type="button" onClick="window.location.href='{{route('admin.testimonial.list')}}'"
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
                            <th>Product Image</th>
                            <th>Reviewer Image</th>
                            <th>Name</th>
                            <th>Designation</th>
                            <th>Comment</th>
                            <th>Status</th>
                            <th width="100">Action</th>
                        </tr>
                    </thead>
                    <tbody>
                        @if($testimonials->isNotEmpty())
                        @foreach($testimonials as $testimonial)
                        <tr>
                            <td>{{ $testimonial->id }}</td>
                            <td><img width="80" src="{{ asset('/admin-assets/uploads/testimonialImg/'.$testimonial->main_img)}}" alt=""></td>
                            <td><img width="50" src="{{ asset('/admin-assets/uploads/testimonialImg/'.$testimonial->reviewer_img)}}" alt=""></td>
                            <td>{{ $testimonial->name }}</td>
                            <td>{{ $testimonial->designation }}</td>
                            <td>{!! Str::words($testimonial->comment, 15) !!}</td>
                            <td>
                                @if( $testimonial->status == 'publish')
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

                                <a href="{{ route('admin.testimonial.edit',$testimonial->id)}}" title='Update Record'
                                    data-toggle='tooltip'><span class='fa fa-edit'></span></a>

                                <a href="javascript:void(0)" onClick="changeStatusToDraft({{ $testimonial->id }})" class="text-danger w-4 h-4 mr-1">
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
                {{ $testimonials->links('pagination::bootstrap-5') }}
            </div>
        </div>
    </div>
    <!-- /.card -->
</section>

@endsection

@section('customJs')

<script>
    function changeStatusToDraft(id) {
        var url = '{{ route("admin.testimonial.updateStatus", "ID") }}';
        var newUrl = url.replace("ID", id);
        if (confirm("Are you sure you want to delete the post?")) {
            $.ajax({
                url: newUrl,
                type: 'PATCH', // Use PATCH to update an existing resource
                data: {
                    status: 'draft' // Send status change data
                },
                dataType: 'json',
                headers: {
                    'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
                },
                success: function(response) {
                    if (response.status) {
                        alert(response.message);
                        setTimeout(function() {
                            window.location.href = "{{ route('admin.testimonial.list') }}";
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
