@extends('admin.layouts.app')

@section('content')

<section class="content-header">
    <div class="container-fluid my-2">
        <div class="row mb-2">
            <div class="col-sm-6">
                <h6 class="listTitle">EMAIL BOOSTING LIST</h6>
            </div>
            <div class="col-sm-6 text-right">
                <a href="{{route('admin.email.form')}}" class="btn btn-primary">SEND NEW EMAIL</a>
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
                        <button type="button" onClick="window.location.href='{{ route('admin.customer.list') }}'"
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
                            <th>Subject</th>
                            <th>Category</th>
                            <th>Email Body</th>
                            <th>Sender Name</th>
                            <th>File</th>

                        </tr>
                    </thead>
                    <tbody>
                        @if($emails->isNotEmpty())
                        @foreach($emails as $email)
                        <tr>
                            <td>{{ $email->id }}</td>
                            <td>{{ $email->subject }}</td>
                            <td>{{ $email->category }}</td>
                            <td class="pb-0">{!! Str::words($email->email_body, 15) !!}</td>
                            <td>{{ $email->admin_name }}</td>
                            <td>
                                <a href="#" data-bs-toggle="modal" data-bs-target="#cvModal{{ $email->id }}">View File</a>

                                <!-- CV Modal -->
                                <div class="modal fade" id="cvModal{{ $email->id }}" tabindex="-1"
                                    aria-labelledby="cvModalLabel{{ $email->id }}" aria-hidden="true">
                                    <div class="modal-dialog modal-xl modal-dialog-centered">
                                        <div class="modal-content">

                                            <div class="modal-header">
                                                <h5 class="modal-title" id="cvModalLabel{{ $email->id }}">
                                                    CV: {{ $email->name }}
                                                </h5>
                                                <button type="button" class="btn-close text-danger" data-bs-dismiss="modal"
                                                    aria-label="Close"></button>
                                            </div>

                                            <!-- Modal Body -->
                                            <div class="modal-body">
                                                @if (!empty($email->file) &&
                                                file_exists(public_path('admin-assets/uploads/emailImg/' . $email->file)))
                                                <a href="{{ asset('admin-assets/uploads/emailImg/' . $email->file) }}"
                                                    target="_blank" class="btn btn-sm btn-primary mb-3">
                                                    Download CV
                                                </a>

                                                <div class="border rounded">
                                                    <embed src="{{ asset('admin-assets/uploads/emailImg/' . $email->file) }}"
                                                        type="application/pdf" width="100%" height="600px" />
                                                </div>
                                                @else
                                                <div class="alert alert-warning mb-0">
                                                    No CV uploaded or file not found.
                                                </div>
                                                @endif
                                            </div>

                                            <!-- Modal Footer -->
                                            <div class="modal-footer">
                                                <button type="button" class="btn btn-secondary bg-danger"
                                                    data-bs-dismiss="modal">Close</button>
                                            </div>

                                        </div>
                                    </div>
                                </div>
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
                {{ $emails->links('pagination::bootstrap-5') }}
            </div>
        </div>
    </div>
    <!-- /.card -->
</section>

@endsection
