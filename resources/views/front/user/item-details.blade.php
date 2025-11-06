<div class="card shadow-sm mb-4">
            <div class="card-header  text-white" style="background-color:#f56e00;">
                <h5 class="mb-0">Ordered Items</h5>
            </div>
            <div class="card-body p-0">
                <div class="table-responsive">
                    <table class="table table-hover table-bordered mb-0">
                        <thead class="table-light">
                            <tr>
                                <th>Name</th>
                                <th class="text-center">Price</th>
                                <th class="text-center">Quantity</th>
                                <th class="text-center">SKU</th>
                                <th class="text-center">Main Category</th>
                                <th class="text-center">Sub Category</th>
                                <th class="text-center">Options</th>
                                <th class="text-center">Return Status</th>
                                <th class="text-center">Action</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach($orderItems as $item)
                            <tr>
                                <td>

                                    <div class="d-flex align-items-center">
                                        <img src="{{ asset('admin-assets/uploads/products/'.$item->product->image) }}"
                                             alt="{{ $item->product->name }}"
                                             class="img-fluid me-2"
                                             style="width: 50px; height: 50px; object-fit: cover;">
                                        <a href=""
                                           target="_blank"
                                           class="fw-bold text-decoration-none">
                                           {{ $item->product->name }}
                                        </a>
                                    </div>
                                </td>
                                <td class="text-center">RM{{ $item->price }}</td>
                                <td class="text-center">{{ $item->quantity }}</td>
                                <td class="text-center">{{ $item->product->sku }}</td>
                                <td class="text-center">{{ $item->product->mainCategory->cate_name }}</td>
                                <td class="text-center">{{ $item->product->subCategory->sub_cate_name }}</td>
                                <td class="text-center">{{ $item->options }}</td>
                                <td class="text-center">
                                    <span class="badge {{ $item->rstatus == 0 ? 'bg-success' : 'danger' }}">
                                        {{ $item->rstatus == 0 ? 'No' : 'Yes' }}
                                    </span>
                                </td>
                                <td class="text-center">
                                    <button class="btn btn-sm btn-outline-primary">
                                        <i class="bi bi-eye"></i> View
                                    </button>
                                </td>
                            </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
