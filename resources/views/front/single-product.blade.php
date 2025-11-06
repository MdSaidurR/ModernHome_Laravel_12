@php
   use Surfsidemedia\Shoppingcart\Facades\Cart;
@endphp
@extends('front.layouts.app')
@section('content')

 <!-- Page Banner Section Start -->
        @foreach ( $singleProductImg as $cover )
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
        <!-- Single Product Section Start -->
        <div class="single-product-section section pt-60 pt-lg-40 pt-md-30 pt-sm-20 pt-xs-25 pb-100 pb-lg-80 pb-md-70 pb-sm-30 pb-xs-20">
            <div class="container">
                <div class="row">
                    <div class="col-12">
                        <div class="shop-area">
                            <div class="row">
                                <div class="col-md-6 pr-35 pr-lg-15 pr-md-15 pr-sm-15 pr-xs-15">
                                    <!-- Product Details Left -->
                                     <div class="product-details-left">
                                        <div class="product-details-images">
                                           @foreach ( explode (',', $productDetails->images) as $gimg )
                                                <div class="lg-image">
                                                    <img src="{{ asset('admin-assets/uploads/products/thumbnails/') }}/{{$gimg}}" alt="{{ $productDetails->name }}">
                                                    <a href="{{ asset('admin-assets/uploads/products/thumbnails/') }}/{{$gimg}}"
                                                    class="popup-img venobox"
                                                    data-gall="myGallery">
                                                    <i class="fa fa-expand"></i>
                                                    </a>
                                                </div>
                                            @endforeach
                                        </div>

                                        <div class="product-details-thumbs">
                                            @foreach ( explode (',', $productDetails->images) as $gimg )
                                                <div class="sm-image">
                                                    <img src="{{ asset('admin-assets/uploads/products/thumbnails/') }}/{{$gimg}}" alt="{{ $productDetails->name }}">
                                                </div>
                                            @endforeach
                                        </div>
                                    </div>
                                    <!--Product Details Left -->
                                </div>
                                <div class="col-md-6">
                                    <!--Product Details Content Start-->
                                    <div class="product-details-content">

                                        <!--Product Nav End-->
                                        <h2>{{$productDetails->name}}</h2>
                                        <div class="single-product-reviews">
                                            @for ($i = 1; $i <= 5; $i++)
                                                @if ($i <= floor($averageRating))
                                                    <!-- Full Star -->
                                                    <i class="fa fa-star active"></i>
                                                @elseif ($i - $averageRating < 1)
                                                    <!-- Half Star -->
                                                    <i class="fa fa-star-half-o active"></i>
                                                @else
                                                    <!-- Empty Star -->
                                                    <i class="fa fa-star-o"></i>
                                                @endif
                                            @endfor
                                            <a class="review-link" href="#">({{ $totalReviews }} customer review)</a>
                                        </div>
                                        <div class="single-product-price">
                                         @if($productDetails->sale_price < $productDetails->regular_price)
                                            <span class="price new-price text-danger">RM{{ $productDetails->sale_price }}</span>
                                            <span class="regular-price ">RM{{ $productDetails->regular_price }}</span>
                                         @else
                                         <span class="price new-price text-danger">RM{{ $productDetails->sale_price }}</span>
                                          @endif
                                        </div>
                                        <div class="product-description">
                                            <p>{{ $productDetails->short_description }}</p>
                                        </div>

                                        <div class="single-product-quantity">
                                          @if(Cart::instance('cart')->content()->where('id',$productDetails->id)->count() > 0)
                                           <div class="add-to-link">
                                             <a href="{{route('cart.index')}}"> <button class="btn"><i class="fa fa-shopping-bag"></i>Go to cart</button></a>
                                          </div>
                                           @else
                                            <form method="POST" action="{{ route('cart.add') }}" id="add-to-cart-{{ $productDetails->id }}" class="d-flex align-items-center">
                                                @csrf
                                                <input type="hidden" name="id" value="{{ $productDetails->id }}">
                                                <input type="hidden" name="name" value="{{ $productDetails->name }}">
                                                <input type="hidden" name="price" value="{{ $productDetails->sale_price == '' ? $productDetails->regular_price : $productDetails->sale_price }}">

                                                <!-- Quantity Input -->
                                                <div class="product-quantity me-2">
                                                    <input type="number" name="quantity" value="1" min="1" class="form-control" style="width:70px;">
                                                </div>

                                                <!-- Add to Cart Button -->
                                                <button type="submit" class="btn">
                                                    <i class="fa fa-shopping-bag"></i> Add to Cart
                                                </button>
                                            </form>
                                            @endif
                                        </div>
                                        <div class="wishlist-compare-btn">
                                            @php
                                                $inWishlist = Cart::instance('wishlist')->content()->where('id', $productDetails->id)->count() > 0;
                                                $inCart = Cart::instance('cart')->content()->where('id', $productDetails->id)->count() > 0;
                                            @endphp

                                            @if($inCart)
                                                {{-- Do nothing: product already in cart --}}
                                            @elseif($inWishlist)
                                                {{-- Show heart if in wishlist --}}
                                                <a href="{{ route('wishlist.index') }}">
                                                    <i class="fa fa-heart-o text-danger"></i>
                                                </a>
                                            @else
                                                {{-- Show add to wishlist form --}}
                                                <form method="POST" action="{{ route('wishlist.add') }}" id="add-to-wishlist-{{ $productDetails->id }}">
                                                    @csrf
                                                    <input type="hidden" name="id" value="{{ $productDetails->id }}">
                                                    <input type="hidden" name="quantity" value="1">
                                                    <input type="hidden" name="name" value="{{ $productDetails->name }}">
                                                    <input type="hidden" name="stock_status" value="{{ $productDetails->stock_status }}">
                                                    <input type="hidden" name="price"
                                                        value="{{ $productDetails->sale_price == '' ? $productDetails->regular_price : $productDetails->sale_price }}">

                                                    <a href="javascript:void(0);" onclick="document.getElementById('add-to-wishlist-{{ $productDetails->id }}').submit();">
                                                        Add to Wishlist
                                                    </a>
                                                </form>
                                            @endif
                                        </div>
                                        <div class="product-meta">
                                            <span class="posted-in">
                                                Categories:
                                                <a href="#">{{ $productDetails->mainCategory->cate_name }}</a>,
                                            </span>
                                        </div>
                                    </div>
                                    <!--Product Details Content End-->
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        <!-- Single Product Section End -->

        <!--Product Description Review Section Start-->
        <div class="product-description-review-section section">
            <div class="container">
                <div class="row">
                    <div class="col-md-12">
                        <div class="product-review-tab section">
                            <!--Review And Description Tab Menu Start-->
                            <ul class="nav dec-and-review-menu">
                                <li>
                                    <a class="active" data-bs-toggle="tab" href="#description">Description</a>
                                </li>
                                <li>
                                    <a data-bs-toggle="tab" href="#reviews">Reviews ({{ $totalReviews }})</a>
                                </li>
                            </ul>
                            <!--Review And Description Tab Menu End-->
                            <!--Review And Description Tab Content Start-->
                            <div class="tab-content product-review-content-tab" id="myTabContent-4">
                                <div class="tab-pane fade active show" id="description">
                                    <div class="single-product-description">
                                        <p> {!! $productDetails->description !!}</p>
                                    </div>
                                </div>
                                <div class="tab-pane fade" id="reviews">
                                    <div class="review-page-comment">
                                        <h2> {{ $totalReviews }} review form our valuable customers</h2>
                                        <ul>
                                            <li>
                                                <div class="product-comment">
                                                 @forelse($productDetails->reviews as $review)
                                                    <div class="product-comment-content">
                                                        <div class="product-reviews">
                                                        @for($i = 1; $i <= 5; $i++)
                                                        <i class="fa fa-star active{{ $i <= $review->rating ? '-fill text-warning' : '' }}"></i>
                                                        @endfor
                                                        </div>
                                                        <p class="meta">
                                                            <strong>{{ $review->name }}</strong> - <span>{{ $review->created_at->format('d F Y') }}</span>
                                                            <div class="description">
                                                                <p>{{ $review->review }}</p>
                                                            </div>
                                                    </div>
                                                    @empty
                                                        <p class="text-muted">No reviews yet. Be the first to write one!</p>
                                                    @endforelse
                                                </div>
                                            </li>
                                        </ul>
                                        <div class="review-form-wrapper">
                                            <div class="review-form">
                                                <span class="comment-reply-title"><strong>Add a review </strong></span>
                                                <form id="reviewForm" action="{{ route('product.review', $productDetails->id) }}" method="POST">
                                                @csrf
                                                <div class="row g-4">
                                                    <!-- Name -->
                                                    <div class="col-12">
                                                        <label for="name" class="form-label">Name <span class="text-danger">*</span></label>
                                                        <input type="text" name="name" class="form-control py-2 border-2"
                                                            id="name" placeholder="Enter Your Name" required>
                                                    </div>

                                                    <!-- Email -->
                                                    <div class="col-12">
                                                        <label for="email" class="form-label">Email <span class="text-danger">*</span></label>
                                                        <input type="email" name="email" class="form-control py-2 border-2"
                                                            id="email" placeholder="Enter Your Email" required>
                                                    </div>

                                                    <!-- Rating -->
                                                     <div class="col-12">
                                                        <label for="rating" class="form-label">Choose Rating</label>
                                                        <select class=" form-control w-100" id="rating" name="rating" required>
                                                            <option> Select Rating</option>
                                                            <option value="1">1</option>
                                                            <option value="2">2</option>
                                                            <option value="3">3</option>
                                                            <option value="4">4</option>
                                                            <option value="5">5</option>
                                                        </select>
                                                    </div>

                                                    <!-- Review -->
                                                    <div class="col-12">
                                                        <label for="Review" class="form-label">Review <span class="text-danger">*</span></label>
                                                        <textarea name="review" class="form-control py-2 border-2" rows="4"
                                                                id="Review" placeholder="Write your comment" required></textarea>
                                                    </div>

                                                    <!-- Submit -->
                                                    <div class="col-12">
                                                        <div class="d-grid">
                                                            <button type="submit" class="btn btn-dark py-2 border-2">Submit Review</button>
                                                        </div>
                                                    </div>
                                                </div>
                                            </form>
                                            <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
                                    <script>
                                    $(document).ready(function() {
                                        $('#reviewForm').submit(function(e) {
                                            e.preventDefault();

                                            $.ajax({
                                                url: $(this).attr('action'),
                                                method: 'POST',
                                                data: $(this).serialize(),
                                                dataType: 'json',
                                                success: function(response) {
                                                    console.log(response); // Debug
                                                    if (response.success) {
                                                        alert(response.message); // Should pop up
                                                        $('#reviewForm')[0].reset();
                                                        $('#reviewModal').modal('hide'); // Close modal after success
                                                    }
                                                },
                                                error: function(xhr) {
                                                    console.log(xhr.responseText); // Debug error response
                                                    let errorMessage = "An error occurred. Please try again.";
                                                    if (xhr.responseJSON && xhr.responseJSON.errors) {
                                                        let errors = xhr.responseJSON.errors;
                                                        errorMessage = Object.values(errors).flat().join('\n');
                                                    }
                                                    alert(errorMessage);
                                                }
                                            });
                                        });
                                    });
                                    </script>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                            <!--Review And Description Tab Content End-->
                        </div>
                    </div>
                </div>
            </div>
        </div>
        <!--Product Description Review Section Start-->

@endsection
