<?php

namespace App\Http\Controllers\Admin;
use App\Models\Product;
use App\Models\MainCategory;
use App\Models\SubCategory;
use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Str;
use Intervention\Image\ImageManager;
use Intervention\Image\Drivers\Gd\Driver;
use Illuminate\Support\Facades\File;
use Illuminate\Support\Facades\Auth;
use Carbon\Carbon;


class ProductController extends Controller
{
    private function authorizeAdmin()
    {
        if (Auth::user()->utype !== 'Admin') {
            abort(403);
        }
    }

    public function index(Request $request)
    {
        $this->authorizeAdmin();

        $products = Product::query();

        if ($request->filled('keyword')) {
            $products->where('name', 'like', '%' . $request->keyword . '%');
        }

        $products = $products->latest('id')->paginate(20);

        return view('admin.product.list', compact('products'));
    }

    public function create()
        {
            $this->authorizeAdmin();
            $mainCategory = MainCategory::select('id', 'cate_name')->orderBy('cate_name')->get();
            $subCategory = SubCategory::select('id', 'sub_cate_name')->orderBy('sub_cate_name')->get();
            return view('admin.product.create',compact('mainCategory','subCategory'));
        }



    public function product_store(Request $request)
        {
            $request->validate([
                'name'              => 'required',
                'slug'              => 'required|unique:products,slug',
                'short_description' => 'required',
                'description'       => 'required',
                'regular_price'     => 'required|numeric|min:0',
                'discount'          => 'nullable|numeric|min:0',
                'sale_price'        => 'required|numeric|min:0|lte:regular_price',
                'sku'               => 'required|string|max:255',
                'stock_status'      => 'required|in:instock,outofstock',
                'status'            => 'required|in:draft,publish',
                'type'              => 'required|string',
                'quantity'          => 'required|integer|min:0',
                'image'             => 'required|image|mimes:jpeg,png,jpg,webp|max:2048',
                'offerImg'          => 'nullable|image|mimes:png,jpg,jpeg,webp|max:2048',
                'images.*'          => 'image|mimes:jpeg,png,jpg,webp|max:2048',
                'main_cate_id'      => 'required|exists:main_categories,id',
                'sub_cate_id'       => 'required|exists:sub_categories,id',
            ]);

            $product = new Product();
            $product->name             = $request->name;
            $product->slug             = $request->slug;
            $product->short_description = $request->short_description;
            $product->description      = $request->description;
            $product->regular_price    = $request->regular_price;
            $product->discount = $request->discount;
            $product->sale_price       = $request->sale_price;
            $product->sku              = $request->sku; // ✅ Fixed case
            $product->stock_status     = $request->stock_status;
            $product->status           = $request->status;
            $product->type             = $request->type;
            $product->quantity         = $request->quantity;
            $product->main_cate_id     = $request->main_cate_id;
            $product->sub_cate_id      = $request->sub_cate_id;
            $product->user_id          = auth()->id();

            $current_timestamp = Carbon::now()->timestamp;

            // ✅ Main image
            if ($request->hasFile('image')) {
                $image = $request->file('image');
                $mainImageName = time() . '.' . $image->extension();

                $this->GenerateProductThumbnailImage($image, $mainImageName, 'main');
                $product->image = $mainImageName;
            }

            // ✅ Offer image
             if ($request->hasFile('offerImg')) {
                    $offerImg = $request->file('offerImg');
                    $offerImageName = time() . '.' . $offerImg->extension();

                    // Use the same image generation method
                    $this->GenerateProductThumbnailImage($offerImg, $offerImageName, 'offer');

                    $product->offerImg = $offerImageName;
                }
            // ✅ Gallery images
            $gallery_arr = [];
            if ($request->hasFile('images')) {
                foreach ($request->file('images') as $key => $file) {
                    if ($file->isValid()) {
                        $gextension = $file->getClientOriginalExtension();
                        $gfileName = $current_timestamp . "-" . ($key + 1) . "." . $gextension;

                        $this->GenerateProductThumbnailImage($file, $gfileName, 'gallery');
                        $gallery_arr[] = $gfileName;
                    }
                }
                $product->images = implode(',', $gallery_arr);
            }

            $product->save();

            return redirect()->route('admin.product.list')->with('status', 'Product has been added successfully.');
        }

    public function product_edit($id)
        {
            $product = Product::find($id);

            $mainCategory = MainCategory::select('id', 'cate_name')->orderBy('cate_name')->get();
            $subCategory = SubCategory::select('id', 'sub_cate_name')->orderBy('sub_cate_name')->get();

            return view('admin.product.edit', compact('product','mainCategory', 'subCategory'));
        }

        public function product_update(Request $request)
        {
            $request->validate([
                'name' => 'required',
                'slug' => 'required|unique:products,slug,' . $request->id,
                'short_description' => 'required',
                'description' => 'required',
                'type'              => 'required|string',
                'regular_price' => 'required',
                 'discount'          => 'nullable|numeric|min:0',
                'sale_price'        => 'required|numeric|min:0|lte:regular_price',
                'sku' => 'required',
                'stock_status' => 'required',
                'quantity' => 'required|integer',
                'status' => 'required|string|in:draft,publish',
                'image'             => 'nullable|image|mimes:png,jpg,jpeg,webp|max:2048',
                'images.*'          => 'nullable|image|mimes:jpeg,png,jpg,webp|max:2048',
                'offerImg'             => 'nullable|image|mimes:png,jpg,jpeg,webp|max:2048',
                'main_cate_id'      => 'required|exists:main_categories,id',
                'sub_cate_id'       => 'required|exists:sub_categories,id',
            ]);

            // Find the product
            $product = Product::findOrFail($request->id);
            $product->name = $request->name;
            $product->slug = Str::slug($request->name);
            $product->short_description = $request->short_description;
            $product->description = $request->description;
            $product->regular_price = $request->regular_price;
            $product->discount = $request->discount;
            $product->sale_price = $request->sale_price;
            $product->sku = $request->sku;
            $product->stock_status = $request->stock_status;
            $product->quantity = $request->quantity;
            $product->status = $request->status;
            $product->type            = $request->type;
            $product->main_cate_id     = $request->main_cate_id;
            $product->sub_cate_id      = $request->sub_cate_id;

            $current_timestamp = Carbon::now()->timestamp;

            // Handle main image
            if ($request->hasFile('image')) {
                if (File::exists(public_path('admin-assets/uploads/products') . '/' . $product->image)) {
                    File::delete(public_path('admin-assets/uploads/products') . '/' . $product->image);
                }

                $image = $request->file('image');
                $imageName = $current_timestamp . '.' . $image->extension();
                $this->GenerateProductThumbnailImage($image, $imageName, 'main');
                $product->image = $imageName;
            }

            if ($request->hasFile('offerImg')) {
                if ( File::exists(public_path('admin-assets/uploads/products/offers/' . $product->offerImg))) {
                    File::delete(public_path('admin-assets/uploads/products/offers/' . $product->offerImg));
                }

                $offerImg = $request->file('offerImg');
                $offerImageName = $current_timestamp . '.' . $offerImg->extension();
                $this->GenerateProductThumbnailImage($offerImg, $offerImageName, 'offer');

                $product->offerImg = $offerImageName;
            }


            $gallery_arr = [];
            if ($request->hasFile('images')) {

                if (!empty($product->images)) {
                    foreach (explode(',', $product->images) as $existingImage) {
                        $imagePath = public_path('admin-assets/uploads/products/thumbnails') . '/' . $existingImage;
                        if (File::exists($imagePath)) {
                            File::delete($imagePath);
                        }
                    }
                }

                foreach ($request->file('images') as $key => $file) {
                    if ($file->isValid()) {
                        $gextension = $file->getClientOriginalExtension();
                        $gfileName = $current_timestamp . "-" . ($key + 1) . "-" . \Str::random(4) . "." . $gextension;
                        $this->GenerateProductThumbnailImage($file, $gfileName, 'gallery');
                        $gallery_arr[] = $gfileName;
                    }
                }

                $product->images = implode(',', $gallery_arr);
            }
            $product->save();
            return redirect()->route('admin.product.list')->with('status', 'Product has been updated successfully');
        }



    public function GenerateProductThumbnailImage($imageFile, $imageName, $type)
        {
            $manager = new ImageManager(new Driver());
            $image = $manager->read($imageFile);

            $destination = match ($type) {
                'main'    => public_path('admin-assets/uploads/products'),
                'gallery' => public_path('admin-assets/uploads/products/thumbnails'),
                'offer'   => public_path('admin-assets/uploads/products/offers'),
                default   => public_path('admin-assets/uploads/products/others'),
            };

            if (!is_dir($destination)) {
                mkdir($destination, 0755, true);
            }

            $size = match ($type) {
                'main'    => [1200, 1200],
                'gallery' => [720, 720],
                'offer'   => [1200, 800],
                default   => [300, 300],
            };

            // Resize and save the image
            $image->cover($size[0], $size[1])
                ->save($destination . '/' . $imageName);
        }

}
