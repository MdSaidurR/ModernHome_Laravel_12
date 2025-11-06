<?php

namespace App\Http\Controllers\Admin;
use App\Models\MainCategory;
use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Intervention\Image\ImageManager;
use Intervention\Image\Drivers\Gd\Driver;
use Illuminate\Support\Facades\File;
use Illuminate\Support\Facades\Auth;
use Carbon\Carbon;

class MainCateController extends Controller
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

        $query = MainCategory::query();
        if ($request->filled('keyword')) {
            $query->where('cate_name', 'like', '%' . $request->keyword . '%');
        }

        $mainCategory = $query->latest('id')->paginate(20);

        return view('admin.main-category.list', compact('mainCategory'));
    }

    public function create()
    {
        $this->authorizeAdmin();
        return view('admin.main-category.create');
    }

    public function store(Request $request)
    {
        $this->authorizeAdmin();

        $request->validate([
            'image' => 'required|image|mimes:png,jpg,jpeg,webp|max:2048',
            'cate_name' => 'required|string',
            'maincateslug' => 'required|unique:main_categories,maincateslug',
            'status' => 'required|string|in:draft,publish',
        ]);

        $mainCategory = new MainCategory();
        $mainCategory->cate_name = $request->cate_name;
        $mainCategory->maincateslug = $request->maincateslug;
        $mainCategory->status = $request->status;
        $mainCategory->user_id = auth()->id();

        if ($request->hasFile('image')) {
            $file_name = 'main_cate' . Carbon::now()->timestamp . '.' . $request->file('image')->getClientOriginalExtension();
            $this->GenerateImage($request->file('image'), $file_name);
            $mainCategory->image = $file_name;
        }

        $mainCategory->save();

        return redirect()->route('admin.main-category.list')->with('status', 'main Category image has been added successfully.');
    }

    public function edit($id)
    {
        $this->authorizeAdmin();
        $mainCategory = MainCategory::findOrFail($id);
        return view('admin.main-category.edit', compact('mainCategory'));
    }


    public function update(Request $request, $id)
    {
        $this->authorizeAdmin();

        $request->validate([
            'image' => 'nullable|image|mimes:png,jpg,jpeg,webp|max:2048',
            'status' => 'required|string|in:draft,publish',
            'cate_name' => 'nullable|string',
            'maincateslug' => 'required|string|unique:main_categories,maincateslug,' . $id,
        ]);

        $mainCategory = MainCategory::findOrFail($id);
        $mainCategory->cate_name = $request->cate_name;
        $mainCategory->maincateslug = $request->maincateslug;
        $mainCategory->status = $request->status;

        if ($request->hasFile('image')) {
            if ($mainCategory->image && File::exists(public_path('admin-assets/uploads/mainCateImg/' . $mainCategory->image))) {
                File::delete(public_path('admin-assets/uploads/mainCateImg/' . $mainCategory->image));
            }

            $file_name = Carbon::now()->timestamp . '.' . $request->file('image')->extension();
            $this->GenerateImage($request->file('image'), $file_name);
            $mainCategory->image = $file_name;
        }

        $mainCategory->save();
        return redirect()->route('admin.main-category.list')->with('status', 'Main Category has been updated successfully.');
    }

     public function GenerateImage($imageFile, $imageName)
        {
            $manager = new ImageManager(new Driver());
            $image = $manager->read($imageFile);

            $destination = public_path('admin-assets/uploads/mainCateImg');

            if (!is_dir($destination)) {
                mkdir($destination, 0755, true);
            }

            $size = [570, 350];

            $image->cover($size[0], $size[1])
                ->save($destination . '/' . $imageName);
        }
}
