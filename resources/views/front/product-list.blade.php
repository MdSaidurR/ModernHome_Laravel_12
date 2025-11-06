 <div class="row">
                                <div class="col-12">
                                    <div class="shop-product">
                                        <div id="myTabContent-2" class="tab-content">
                                            <div id="grid" class="tab-pane fade active show">
                                                <div class="product-grid-view">
                                                    <div class="row">
                                                        @foreach($shopping as $product)
                                                        <div class="col-lg-4 col-md-4 col-sm-6">
                                                            <div class="single-grid-product mb-40 p-2">
                                                                <div class="product-image">
                                                                    <div class="product-label">
                                                                        <span>-20%</span>
                                                                    </div>

                                                                    <a
                                                                        href="{{route('product.details', $product->slug)}}">
                                                                        <img src="{{ asset('admin-assets/uploads/products/' . $product->image) }}"
                                                                            class="img-fluid"
                                                                            alt="{{ $product->name }}">
                                                                    </a>

                                                                    <div class="product-action">
                                                                        <ul>
                                                                            <li>
                                                                                @if(Cart::instance('cart')->content()->where('id',
                                                                                $product->id)->count() > 0)
                                                                                {{-- Already in cart → red icon & link to cart --}}
                                                                                <a href="{{ route('cart.index') }}">
                                                                                    <i
                                                                                        class="fa fa-cart-plus text-danger"></i>
                                                                                </a>
                                                                                @else
                                                                                {{-- Not in cart → form submit when clicking --}}
                                                                                <form method="POST"
                                                                                    action="{{ route('cart.add') }}"
                                                                                    id="add-to-cart-{{ $product->id }}">
                                                                                    @csrf
                                                                                    <input type="hidden" name="id"
                                                                                        value="{{ $product->id }}">
                                                                                    <input type="hidden" name="quantity"
                                                                                        value="1">
                                                                                    <input type="hidden" name="name"
                                                                                        value="{{ $product->name }}">
                                                                                    <input type="hidden" name="price"
                                                                                        value="{{ $product->sale_price == '' ? $product->regular_price : $product->sale_price }}">
                                                                                    <a href="javascript:void(0);"
                                                                                        onclick="document.getElementById('add-to-cart-{{ $product->id }}').submit();">
                                                                                        <i class="fa fa-cart-plus"></i>
                                                                                    </a>
                                                                                </form>
                                                                                @endif
                                                                            </li>
                                                                            <li><a href=""><i class="fa fa-eye"></i></a>
                                                                            </li>

                                                                            <li>
                                                                                @if(Cart::instance('wishlist')->content()->where('id',$product->id)->count()
                                                                                > 0)
                                                                                <a href="{{ route('wishlist.index') }}">
                                                                                    <i
                                                                                        class="fa fa-heart-o text-danger"></i>
                                                                                </a>
                                                                                @else
                                                                                <form method="POST"
                                                                                    action="{{ route('wishlist.add') }}"
                                                                                    id="add-to-wishlist-{{ $product->id }}">
                                                                                    @csrf
                                                                                    <input type="hidden" name="id"
                                                                                        value="{{ $product->id }}">
                                                                                    <input type="hidden" name="quantity"
                                                                                        value="1">
                                                                                    <input type="hidden" name="name"
                                                                                        value="{{ $product->name }}">
                                                                                    <input type="hidden"
                                                                                        name="stock_status"
                                                                                        value="{{ $product->stock_status }}">
                                                                                    <input type="hidden" name="price"
                                                                                        value="{{ $product->sale_price == '' ? $product->regular_price : $product->sale_price }}">

                                                                                    <a href="javascript:void(0);"
                                                                                        onclick="document.getElementById('add-to-wishlist-{{ $product->id }}').submit();">
                                                                                        <i class="fa fa-heart-o"></i>
                                                                                    </a>
                                                                                </form>
                                                                                @endif
                                                                            </li>
                                                                        </ul>
                                                                    </div>
                                                                </div>

                                                                <div class="product-content">
                                                                    <h3 class="title">
                                                                        <a
                                                                            href="{{route('product.details', $product->slug)}}">{{ $product->name }}</a>
                                                                    </h3>
                                                                    <p class="product-price">
                                                                        <span
                                                                            class="discounted-price">RM{{ $product->sale_price }}</span>
                                                                        <span
                                                                            class="main-price discounted">RM{{ $product->regular_price }}</span>
                                                                    </p>
                                                                </div>
                                                            </div>
                                                            <!--  Single Grid product End -->
                                                        </div>
                                                        @endforeach

                                                    </div>
                                                </div>
                                            </div>
                                            <div id="list" class="tab-pane fade">
                                                <div class="product-list-view">
                                                    <!-- Single List Product Start -->
                                                    <div class="product-list-item mb-40">
                                                        @foreach($shopping as $product)
                                                        <div class="row mt-2">
                                                            <div class="col-md-4 col-sm-6">
                                                                <div class="single-grid-product">
                                                                    <div class="product-image">
                                                                        <div class="product-label">
                                                                            <span class="sale">New</span>
                                                                        </div>
                                                                    <a href="{{route('product.details', $product->slug)}}">
                                                                        <img src="{{ asset('admin-assets/uploads/products/' . $product->image) }}"
                                                                            class="img-fluid"
                                                                            alt="{{ $product->name }}">
                                                                       </a>
                                                                        <div class="product-action">
                                                                          <ul>
                                                                            <li>
                                                                                @if(Cart::instance('cart')->content()->where('id',
                                                                                $product->id)->count() > 0)
                                                                                {{-- Already in cart → red icon & link to cart --}}
                                                                                <a href="{{ route('cart.index') }}">
                                                                                    <i
                                                                                        class="fa fa-cart-plus text-danger"></i>
                                                                                </a>
                                                                                @else
                                                                                {{-- Not in cart → form submit when clicking --}}
                                                                                <form method="POST"
                                                                                    action="{{ route('cart.add') }}"
                                                                                    id="add-to-cart-{{ $product->id }}">
                                                                                    @csrf
                                                                                    <input type="hidden" name="id"
                                                                                        value="{{ $product->id }}">
                                                                                    <input type="hidden" name="quantity"
                                                                                        value="1">
                                                                                    <input type="hidden" name="name"
                                                                                        value="{{ $product->name }}">
                                                                                    <input type="hidden" name="price"
                                                                                        value="{{ $product->sale_price == '' ? $product->regular_price : $product->sale_price }}">
                                                                                    <a href="javascript:void(0);"
                                                                                        onclick="document.getElementById('add-to-cart-{{ $product->id }}').submit();">
                                                                                        <i class="fa fa-cart-plus"></i>
                                                                                    </a>
                                                                                </form>
                                                                                @endif
                                                                            </li>
                                                                            <li><a href=""><i class="fa fa-eye"></i></a>
                                                                            </li>

                                                                            <li>
                                                                                @if(Cart::instance('wishlist')->content()->where('id',$product->id)->count()
                                                                                > 0)
                                                                                <a href="{{ route('wishlist.index') }}">
                                                                                    <i
                                                                                        class="fa fa-heart-o text-danger"></i>
                                                                                </a>
                                                                                @else
                                                                                <form method="POST"
                                                                                    action="{{ route('wishlist.add') }}"
                                                                                    id="add-to-wishlist-{{ $product->id }}">
                                                                                    @csrf
                                                                                    <input type="hidden" name="id"
                                                                                        value="{{ $product->id }}">
                                                                                    <input type="hidden" name="quantity"
                                                                                        value="1">
                                                                                    <input type="hidden" name="name"
                                                                                        value="{{ $product->name }}">
                                                                                    <input type="hidden"
                                                                                        name="stock_status"
                                                                                        value="{{ $product->stock_status }}">
                                                                                    <input type="hidden" name="price"
                                                                                        value="{{ $product->sale_price == '' ? $product->regular_price : $product->sale_price }}">

                                                                                    <a href="javascript:void(0);"
                                                                                        onclick="document.getElementById('add-to-wishlist-{{ $product->id }}').submit();">
                                                                                        <i class="fa fa-heart-o"></i>
                                                                                    </a>
                                                                                </form>
                                                                                @endif
                                                                            </li>
                                                                        </ul>
                                                                        </div>
                                                                    </div>
                                                                </div>
                                                            </div>
                                                            <div class="col-md-8 col-sm-6">
                                                                <div class="product-content-shop-list">
                                                                    <div class="product-content">
                                                                        <h3 class="title">
                                                                          <a
                                                                            href="{{route('product.details', $product->slug)}}">{{ $product->name }}</a>
                                                                        </h3>
                                                                        <div class="product-category-rating">
                                                                            <span class="rating">
                                                                                <i class="fa fa-star active"></i>
                                                                                <i class="fa fa-star active"></i>
                                                                                <i class="fa fa-star active"></i>
                                                                                <i class="fa fa-star active"></i>
                                                                                <i class="fa fa-star-o"></i>
                                                                            </span>
                                                                            <span class="review"><a href="#">(1
                                                                                    review)</a></span>
                                                                        </div>

                                                                        <p class="product-price"><span
                                                                                class="discounted-price">RM{{ $product->sale_price }}</span>
                                                                            <span
                                                                                class="main-price discounted">RM{{ $product->regular_price }}</span>
                                                                        </p>
                                                                        <p class="product-desc">{{ $product->short_description }}</p>
                                                                    </div>
                                                                </div>
                                                            </div>

                                                        </div>
                                                        <hr class="mt-2">
                                                        @endforeach
                                                    </div>

                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                            <div class="row mb-30 mb-sm-40 mb-xs-30">
                                <div class="col">
                                    <div class="card-footer clearfix">
                                        {{ $shopping->links('pagination::bootstrap-5') }}
                                    </div>
                                </div>
                            </div>
