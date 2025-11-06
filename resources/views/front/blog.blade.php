
@extends('front.layouts.app')
@section('content')
  <!-- Page Banner Section Start -->

        @foreach ( $blogImg as $cover )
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
            <div class="container">
                <div class="row gy-4">

                  @foreach($blogs as $blog)
                    <div class="blog col-lg-4 col-md-6">

                            <a href="{{ route('blog.details', $blog->slug) }}"><div class=" card blog-inner mb-5 h-100 rounded-0">
                                <div class="blog-media">
                                    <img src="{{ asset('admin-assets/uploads/blogImg/' . $blog->image) }}" alt="">
                                </div>
                                <div class="content px-2">
                                    <h3 class="title ">{{$blog->title}}</h3>
                                    <a class="read-more" href="{{ route('blog.details', $blog->slug) }}">Read more</a>
                                </div>
                            </div>
                        </a>

                    </div>

                   @endforeach
                </div>

            </div>
        </div>

@endsection
