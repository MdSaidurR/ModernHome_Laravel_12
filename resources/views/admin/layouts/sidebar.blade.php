<aside class="main-sidebar sidebar-dark-primary elevation-4">
				<!-- Brand Logo -->
				<a href="{{route('dashboard')}}" class="brand-link">
					<img src="{{asset('front-assets/images/logo.jpg')}}" alt="Modern Home Lifestyle" class="brand-image img-circle elevation-3" style="opacity: .8">
					<span class="brand-text font-weight-light">MHOME4U</span>
				</a>
				<!-- Sidebar -->
				<div class="sidebar">
					<!-- Sidebar user (optional) -->
					<nav class="mt-2">
						<ul class="nav nav-pills nav-sidebar flex-column" data-widget="treeview" role="menu" data-accordion="false">
							<!-- Add icons to the links using the .nav-icon class
								with font-awesome or any other icon font library -->
							<li class="nav-item">
								<a href="{{route('dashboard')}}" class="nav-link">
									<i class="nav-icon fas fa-tachometer-alt"></i>
									<p>Dashboard</p>
								</a>
							</li>

                            <li class="nav-item">
								<a href="{{route('admin.users.list')}}" class="nav-link">
									<i class="nav-icon fas fa-user"></i>
									<p>User List</p>
								</a>
							</li>

                             <li class="nav-item">
								<a href="{{route('admin.email.list')}}" class="nav-link">
									<i class="nav-icon fas fa-envelope"></i>
									<p>Email Boost</p>
								</a>
							</li>


                            <li class="nav-item">
								<a href="{{route('admin.customer.list')}}" class="nav-link">
									<i class="nav-icon fas fa-users"></i>
									<p>Customer List</p>
								</a>
							</li>

							<li class="nav-item">
								<a href="{{route('admin.blog.list')}}" class="nav-link">
									<i class="nav-icon fas fa-newspaper"></i>
									<p>Blogs</p>
								</a>
							</li>

                            <li class="nav-item">
								<a href="{{route('admin.testimonial.list')}}" class="nav-link">
									<i class="nav-icon fas fa-comment-dots"></i>
									<p>Testimonial</p>
								</a>
							</li>

                            <li class="nav-item">
								<a href="{{route('admin.slider.list')}}" class="nav-link">
									<i class="nav-icon fas fa-images"></i>
									<p>Slider Image</p>
								</a>
							</li>

                            <li class="nav-item">
								<a href="{{route('admin.main-category.list')}}" class="nav-link">
									<i class="nav-icon fas fa-list"></i>
									<p>Main Category</p>
								</a>
							</li>
                            <li class="nav-item">
								<a href="{{route('admin.sub-category.list')}}" class="nav-link">
									<i class="nav-icon fas fa-folder-open"></i>
									<p>Sub Category</p>
								</a>
							</li>

                            <li class="nav-item">
								<a href="{{route('admin.product.list')}}" class="nav-link">
									<i class="nav-icon fas fa-shopping-cart"></i>
									<p>Products</p>
								</a>
							</li>

                            <li class="nav-item">
								<a href="{{route('admin.order.list')}}" class="nav-link">
									<i class="nav-icon fas fa-file-alt"></i>
									<p>Orders</p>
								</a>
							</li>

                            <li class="nav-item">
								<a href="{{route('admin.review.list')}}" class="nav-link">
									<i class="nav-icon fas fa-comments"></i>
									<p>Review</p>
								</a>
							</li>

                            <li class="nav-item">
								<a href="{{route('admin.offer.list')}}" class="nav-link">
									<i class="nav-icon fas fa-images"></i>
									<p>Offer Section</p>
								</a>
							</li>

						</ul>
					</nav>
					<!-- /.sidebar-menu -->
				</div>
				<!-- /.sidebar -->
         	</aside>
