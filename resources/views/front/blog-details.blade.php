
@extends('front.layouts.app')
@section('content')
  <!-- Page Banner Section Start -->
        @foreach ( $blogDetailsImg as $cover )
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
        <!-- Page Banner Section End -->
        <!--Blog section start-->
        <div class="blog-section section pt-90 pt-lg-70 pt-md-60 pt-sm-50 pt-xs-40 pb-20 pb-lg-20 pb-md-20 pb-sm-20 pb-xs-20">
            <div class="container">
                <div class="row">
                    <div class="col-lg-4 order-lg-1 order-2">
                        <div class="common-sidebar-widget make-me-sticky">
                        <h3 class="sidebar-title">Recent posts</h3>
                         @foreach ($blogindes as $blog)

                            <div class="sidebar-blog">
                            <a href="{{ route('blog.details', $blog->slug) }}" class="image">
                               <img src="{{ asset('admin-assets/uploads/blogImg/' . $blog->image) }}" alt="{{$blog->alt}}">
                              </a>
                                <div class="content">
                                    <a href="{{ route('blog.details', $blog->slug) }}"> <h5>{{$blog->title}}</h5></a>
                                </div>
                            </div>

                         @endforeach

                        </div>

                    </div>
                    <div class="col-lg-8 order-lg-2 order-1 mb-sm-40 mb-xs-30 pl-40 pl-md-15 pl-sm-15 pl-xs-15">
                        <div class="row">
                            <div class="blog-details col-12">
                                <div class="blog-inner">
                                    <div class="blog-media">
                                        <div class="image">
                                            <img src="{{ asset('admin-assets/uploads/blogImg/' . $blogDetails->image) }}" alt="{{$blogDetails->alt}}">
                                        </div>
                                    </div>
                                    <div class="content">
                                        <ul class="meta">
                                            <li>08 April, 2019</li>
                                            <li><a href="#">25 Likes</a></li>
                                            <li><a href="#">28 Views</a></li>
                                        </ul>
                                        <h2 class="title">{{$blogDetails->title}}</h2>
                                        <div class="desc mb-30">

                                          {!! $blogDetails->description !!}

                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
@endsection
