@extends('admin.layouts.app')

@section('content')

<section class="content-header">
    <div class="container-fluid my-2">
        <div class="row mb-2">
            <div class="col-sm-6">
                <h1>Blog Details</h1>
            </div>
            <div class="col-sm-6 text-right">
                <a href="{{ route('admin.blog.list') }}" class="btn btn-primary">Back</a>
            </div>
        </div>
    </div>
    <!-- /.container-fluid -->
</section>
<!-- Main content -->
<section class="content">

    <!-- Default box -->
    <div class="container-fluid">

        <div>
            @if(!empty($singleNews->image))
            <div>
                <img class="img-fluid" src="{{ asset('admin-assets/uploads/blogImg/'.$singleNews->image)}}" alt="">
            </div>
            @endif
        </div>
        <div class="topTitle mb-20">
            {{$singleNews->title}}
        </div>

        <div class="topTitle mb-20">
            {{$singleNews->subtitle}}
        </div>

        <div class="topTitle mb-20">
            {{$singleNews->category}}
        </div>


        <div class="newsDescription">
            {!! $singleNews->description !!}
        </div>

    </div>
    <!-- /.card -->
</section>

@endsection
