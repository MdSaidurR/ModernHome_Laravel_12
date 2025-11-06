<?php

namespace App\Http\Controllers\Admin;
use App\Models\SubCategory;
use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Intervention\Image\ImageManager;
use Intervention\Image\Drivers\Gd\Driver;
use Illuminate\Support\Facades\File;
use Illuminate\Support\Facades\Auth;
use Carbon\Carbon;

class SubCateController extends Controller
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

        $query = SubCategory::query();
        if ($request->filled('keyword')) {
            $query->where('sub_cate_name', 'like', '%' . $request->keyword . '%');
        }

        $subCategory = $query->latest('id')->paginate(20);

        return view('admin.sub-category.list', compact('subCategory'));
    }

    public function create()
    {
        $this->authorizeAdmin();
        return view('admin.sub-category.create');
    }

    public function store(Request $request)
    {
        $this->authorizeAdmin();

        $request->validate([
            'image' => 'required|image|mimes:png,jpg,jpeg,webp|max:2048',
            'sub_cate_name' => 'required|string',
            'subcateslug' => 'required|unique:sub_categories,subcateslug',
            'status' => 'required|string|in:draft,publish',
        ]);

        $subCategory = new SubCategory();
        $subCategory->sub_cate_name = $request->sub_cate_name;
        $subCategory->subcateslug = $request->subcateslug;
        $subCategory->status = $request->status;
        $subCategory->user_id = auth()->id();

        if ($request->hasFile('image')) {
            $file_name = 'sub_cate' . Carbon::now()->timestamp . '.' . $request->file('image')->getClientOriginalExtension();
            $this->GenerateImage($request->file('image'), $file_name);
            $subCategory->image = $file_name;
        }

        $subCategory->save();

        return redirect()->route('admin.sub-category.list')->with('status', 'Sub Category image has been added successfully.');
    }

    public function edit($id)
    {
        $this->authorizeAdmin();
        $subCategory = subCategory::findOrFail($id);
        return view('admin.sub-category.edit', compact('subCategory'));
    }


    public function update(Request $request, $id)
    {
        $this->authorizeAdmin();

        $request->validate([
            'image' => 'nullable|image|mimes:png,jpg,jpeg,webp|max:2048',
            'status' => 'required|string|in:draft,publish',
            'sub_cate_name' => 'nullable|string',
            'subcateslug' => 'required|string|unique:sub_categories,subcateslug,' . $id,
        ]);

        $subCategory = subCategory::findOrFail($id);
        $subCategory->sub_cate_name = $request->sub_cate_name;
        $subCategory->subcateslug = $request->subcateslug;
        $subCategory->status = $request->status;

        if ($request->hasFile('image')) {
            if ($subCategory->image && File::exists(public_path('admin-assets/uploads/subCateImg/' . $subCategory->image))) {
                File::delete(public_path('admin-assets/uploads/subCateImg/' . $subCategory->image));
            }

            $file_name = Carbon::now()->timestamp . '.' . $request->file('image')->extension();
            $this->GenerateImage($request->file('image'), $file_name);
            $subCategory->image = $file_name;
        }

        $subCategory->save();
        return redirect()->route('admin.sub-category.list')->with('status', 'Main Category has been updated successfully.');
    }

    public function GenerateImage($imageFile, $imageName)
        {
            $manager = new ImageManager(new Driver());
            $image = $manager->read($imageFile);

            $destination = public_path('admin-assets/uploads/subCateImg');

            if (!is_dir($destination)) {
                mkdir($destination, 0755, true);
            }

            $size = [570, 350];

            $image->cover($size[0], $size[1])
                ->save($destination . '/' . $imageName);
        }
}
