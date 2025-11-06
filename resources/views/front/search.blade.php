
@extends('front.layouts.app')
@section('content')


<div class="wishlist-section section py-5 bg-light">
  <div class="container">
    <div class="row justify-content-center">
      <div class="col-12">

        <!-- Search Card -->
        <div class="card shadow-sm border-0 rounded-3">
          <div class="card-body p-4">
            <form id="liveSearchForm" class="d-flex mt-4" role="search">
                <input
                    id="searchInput"
                    class="form-control form-control-lg me-2 rounded-0"
                    type="search"
                    name="q"
                    placeholder="Please type products name for search ..."
                    aria-label="Search"
                >

            </form>

            <!-- Search Results -->
            <div id="searchResults" class="mt-4"></div>
          </div>
        </div>
        <!-- End Search Card -->

      </div>
    </div>
  </div>
</div>

<script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>

<script>
$(document).ready(function() {
    let typingTimer;
    const delay = 300; // milliseconds

    $('#searchInput').on('keyup', function() {
        clearTimeout(typingTimer);
        let query = $(this).val().trim();

        if (query.length > 1) {
            typingTimer = setTimeout(() => {
                $.ajax({
                    url: "{{ route('ajax.search') }}",
                    type: "GET",
                    data: { q: query },
                    success: function(data) {
                        let html = '';

                        if (data.length > 0) {
                            html += '<div class="row">';

                            data.forEach(function(product) {
                                const imageUrl = `/admin-assets/uploads/products/${product.image ?? 'no-image.png'}`;

                                html += `
                                <div class="col-lg-3 col-md-4 col-sm-6">
                                    <div class="single-grid-product mb-40 rounded-0 p-2">
                                        <div class="product-image">
                                            <div class="product-label">
                                                ${product.discount && product.discount > 0 ? `<span>${product.discount}%</span>` : ''}
                                            </div>

                                            <a href="/product/${product.slug}">
                                                <img src="${imageUrl}" class="img-fluid" alt="${product.name}">
                                            </a>

                                        </div>

                                        <div class="product-content">
                                            <h3 class="title">
                                                <a href="/product/${product.slug}">${product.name}</a>
                                            </h3>
                                            <p class="product-price">
                                                ${product.sale_price < product.regular_price
                                                    ? `<span class="discounted-price">RM${product.sale_price}</span>
                                                       <span class="main-price discounted">RM${product.regular_price}</span>`
                                                    : `<span class="discounted-price">RM${product.sale_price}</span>`}
                                            </p>
                                        </div>
                                    </div>
                                </div>`;
                            });

                            html += '</div>';
                        } else {
                            html = '<div class="alert alert-warning text-center">No products found.</div>';
                        }

                        $('#searchResults').html(html);
                    },
                    error: function() {
                        $('#searchResults').html('<div class="alert alert-danger text-center">Error fetching results.</div>');
                    }
                });
            }, delay);
        } else {
            $('#searchResults').html('');
        }
    });

    // Prevent form submission
    $('#liveSearchForm').on('submit', function(e) {
        e.preventDefault();
    });
});
</script>


@endsection

