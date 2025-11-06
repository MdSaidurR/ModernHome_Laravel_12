<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Slider;
use App\Models\Blog;
use App\Models\Offer;
use App\Models\Testimonial;
use App\Models\Product;
use App\Models\MainCategory;
use App\Models\SubCategory;
use App\Mail\ContactFromMail;
use Illuminate\Support\Facades\Mail;

class FrontController extends Controller
{
     public function index(){
        $sliderImg = Slider::where('position', 'home')->where('status', 'publish')->orderBy('id', 'desc')->limit(2)->get();
        $subCategory = SubCategory::where('status', 'publish')
        ->withCount('product')->orderBy('id', 'ASC')->get();
        $testimonials = Testimonial::where('status', 'publish')->orderBy('id', 'desc')->limit(2)->get();
        $offerImg = Offer::where('status', 'publish')->orderBy('id', 'desc')->limit(1)->get();
        $mainCate = MainCategory::where('status', 'publish')->orderBy('id', 'desc')->limit(2)->get();
        $bestseller = Product::where('status', 'publish')->where('type', 'Best-Seller')->orderBy('id', 'desc')->limit(8)->get();
        $newarrival = Product::where('status', 'publish')->where('type', 'New-Arrival')->orderBy('id', 'desc')->limit(8)->get();
        $trendingPro = Product::where('status', 'publish')->where('type', 'Trending')->orderBy('id', 'desc')->limit(8)->get();
        $offerPro = Product::where('status', 'publish')->where('type', 'Offer')->orderBy('id', 'desc')->limit(8)->get();
         $special_offers = Product::where('status', 'publish')->where('type', 'Offer')->orderBy('id', 'ASC')->limit(1)->get();
         $special_offer2 = Product::where('status', 'publish')->where('type', 'Offer')->orderBy('id', 'ASC')->skip(1)->take(3)->get();
        $blogs = Blog::where('status', 'publish')->orderBy('id', 'desc')->limit(3)->get();


        return view('front.home',compact('sliderImg','subCategory','mainCate','bestseller','newarrival','trendingPro','offerPro','special_offers','special_offer2','offerImg','blogs','testimonials'));
     }


    public function single_product($product_slug)
     {
        $productDetails = Product::with(['reviews' => function ($query) {
        $query->where('status', 'publish');
        }])
        ->where('slug', $product_slug)
        ->firstOrFail();

        $totalReviews = $productDetails->reviews->count();
        $ratings = [];


       $averageRating = $totalReviews > 0 ? round($productDetails->reviews->avg('rating'), 1) : 0;
       $singleProductImg = Slider::where('position', 'product_details')->where('status', 'publish')->orderBy('id', 'desc')->limit(1)->get();

        return view('front.single-product', compact('productDetails', 'ratings', 'totalReviews','averageRating','singleProductImg'));
     }

     public function blog_page()
        {
            $blogs = Blog::where('status', 'publish')
            ->where('category', 'Blog')->orderBy('id', 'desc')->get();
            $blogImg = Slider::where('position', 'blog')->where('status', 'publish')->orderBy('id', 'desc')->limit(1)->get();
            return view('front.blog', compact('blogs','blogImg'));
        }

    public function blog_details($blog_slug)
        {
            $blogindes = Blog::where('status', 'publish')
            ->where('category', 'Blog')->orderBy('id', 'desc')->limit(10)->get();
            $blogDetails = Blog::where('status', 'publish')
            ->where('slug', $blog_slug)
            ->firstOrFail();
            $blogDetailsImg = Slider::where('position', 'blog_details')->where('status', 'publish')->orderBy('id', 'desc')->limit(1)->get();
            return view('front.blog-details', compact('blogindes', 'blogDetails','blogDetailsImg'));
        }

    public function productByCategory($maincateslug)
        {

            $maincategory = MainCategory::where('maincateslug', $maincateslug)->firstOrFail();
            $products = Product::where('main_cate_id', $maincategory->id)
                                ->paginate(12);
            return view('front.furniture-by-category', compact('maincategory', 'products'));
        }
    public function productByName($subcateslug)
        {

            $subcategory = SubCategory::where('subcateslug', $subcateslug)->firstOrFail();
            $productwithsubcate = Product::where('sub_cate_id', $subcategory->id)
                                ->paginate(20);
            return view('front.furniture-by-name', compact('subcategory', 'productwithsubcate'));
        }




    public function shopping_page(Request $request)
{
    $products = Product::with(['mainCategory', 'subCategory'])
        ->where('status', 'publish');

     if ($request->filled('maincateslug')) {
        $mainCategory = MainCategory::where('maincateslug', $request->maincateslug)->first();
        if ($mainCategory) {
            $products->where('main_cate_id', $mainCategory->id);
        }
    }

    // 🔹 Filter by subcategory slug
    if ($request->filled('subcateslug')) {
        $subCategory = SubCategory::where('subcateslug', $request->subcateslug)->first();
        if ($subCategory) {
            $products->where('sub_cate_id', $subCategory->id);
        }
    }

    // 🔹 Sorting options
    if ($request->sort == 'latest') {
        $products->orderBy('created_at', 'desc');
    } elseif ($request->sort == 'name_asc') {
        $products->orderBy('name', 'asc');
    } elseif ($request->sort == 'name_desc') {
        $products->orderBy('name', 'desc');
    } elseif ($request->sort == 'low_high') {
        $products->orderBy('sale_price', 'asc');
    } elseif ($request->sort == 'high_low') {
        $products->orderBy('sale_price', 'desc');
    } else {
        $products->orderBy('id', 'desc'); // default
    }

    // 🔹 Get all categories and subcategories for sidebar
    $mainCategories = MainCategory::orderBy('cate_name', 'asc')->get();
    $subCategories = SubCategory::orderBy('sub_cate_name', 'asc')->get();

    $shopping = $products->paginate(12)->appends($request->query());
    $shopImg = Slider::where('position', 'shop')->where('status', 'publish')->orderBy('id', 'desc')->limit(1)->get();

    return view('front.shop', compact('shopping', 'mainCategories', 'subCategories','shopImg'));
}


         public function order_tracking()
            {
             $trackingImg = Slider::where('position', 'tracking')->where('status', 'publish')->orderBy('id', 'desc')->limit(1)->get();
             return view('front.order-tracking',compact('trackingImg'));
            }
        public function shipping_policy()
            {
                $shippingImg = Slider::where('position', 'shipping')->where('status', 'publish')->orderBy('id', 'desc')->limit(1)->get();
                return view('front.shipping-policy',compact('shippingImg'));
            }
        public function taxes_fees()
            {
                $taxImg = Slider::where('position', 'tax')->where('status', 'publish')->orderBy('id', 'desc')->limit(1)->get();
                return view('front.taxes-fees',compact('taxImg'));
            }
        public function refund_policy()
            {
                $refundImg = Slider::where('position', 'refund')->where('status', 'publish')->orderBy('id', 'desc')->limit(1)->get();
                return view('front.refund-policy',compact('refundImg'));
            }
         public function about_page()
            {
                $abouts = Blog::where('status', 'publish')
                ->where('category', 'About')->orderBy('id', 'desc')->limit(1)->get();
                $testimonials = Testimonial::where('status', 'publish')->orderBy('id', 'desc')->limit(2)->get();
                $special_offers = Product::where('status', 'publish')->where('type', 'Offer')->orderBy('id', 'ASC')->limit(1)->get();
                $special_offer2 = Product::where('status', 'publish')->where('type', 'Offer')->orderBy('id', 'ASC')->skip(1)->take(3)->get();
                $aboutImg = Slider::where('position', 'about')->where('status', 'publish')->orderBy('id', 'desc')->limit(1)->get();
                return view('front.about',compact('abouts','testimonials','aboutImg','special_offers','special_offer2'));
            }


            public function contact()
                {
                    $contactImg = Slider::where('position', 'contact')->where('status', 'publish')->orderBy('id', 'desc')->limit(1)->get();
                    return view('front.contact',compact('contactImg'));
                }

            public function send(Request $request)
            {
                $request->validate([
                    'name' => 'required',
                    'email' => 'required|email',
                    'subject' => 'required',
                    'description' => 'required',
                ]);

                Mail::to('saidurrahman.uia@gmail.com')->send(new ContactFromMail($request->all()));

                return back()->with('success', 'Email sent successfully!');
            }


            public function search_option(){

                    return view('front.search');
                }

            public function ajaxSearch(Request $request)
                {
                    $query = $request->get('q');

                    $products = Product::where('name', 'like', "%{$query}%")
                        ->take(10)
                        ->get();

                    return response()->json($products);
                }




}
