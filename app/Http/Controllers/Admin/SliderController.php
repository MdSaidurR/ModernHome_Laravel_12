<?php

namespace App\Http\Controllers\Admin;
use App\Models\Slider;
use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Intervention\Image\ImageManager;
use Intervention\Image\Drivers\Gd\Driver;
use Illuminate\Support\Facades\File;
use Illuminate\Support\Facades\Auth;
use Carbon\Carbon;

class SliderController extends Controller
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

        $query = Slider::query();
        if ($request->filled('keyword')) {
            $query->where('caption', 'like', '%' . $request->keyword . '%');
        }

        $slider = $query->latest('id')->paginate(20);

        return view('admin.slider.list', compact('slider'));
    }

    public function create()
    {
        $this->authorizeAdmin();
        return view('admin.slider.create');
    }

    public function store(Request $request)
    {
        $this->authorizeAdmin();

        $request->validate([
            'image' => 'required|image|mimes:png,jpg,jpeg,webp|max:2048',
            'caption' => 'required|string',
            'category' => 'required|string',
            'position' => 'required|string',
             'alt' => 'nullable|string',
            'status' => 'required|string|in:draft,publish',
        ]);

        $slider = new Slider();
        $slider->caption = $request->caption;
        $slider->alt = $request->alt;
        $slider->category = $request->category;
        $slider->position = $request->position;
        $slider->status = $request->status;
        $slider->user_id = auth()->id();

        if ($request->hasFile('image')) {
            $file_name = 'slider_' . Carbon::now()->timestamp . '.' . $request->file('image')->getClientOriginalExtension();
            $this->GenerateImage($request->file('image'), $file_name, $request->category); // ✅ pass category
            $slider->image = $file_name;
        }

        $slider->save();

        return redirect()->route('admin.slider.list')->with('status', 'Slider image has been added successfully.');
    }

    public function edit($id)
    {
        $this->authorizeAdmin();
        $slider = Slider::findOrFail($id);
        return view('admin.slider.edit', compact('slider'));
    }


    public function update(Request $request, $id)
    {
        $this->authorizeAdmin();

        $request->validate([
            'image' => 'nullable|image|mimes:png,jpg,jpeg,webp|max:2048',
            'status' => 'required|string|in:draft,publish',
            'caption' => 'required|string',
            'category' => 'nullable|string',
             'position' => 'required|string',
            'alt' => 'nullable|string',
        ]);

        $slider = Slider::findOrFail($id);
        $slider->caption = $request->caption;
        $slider->alt = $request->alt;
        $slider->category = $request->category;
        $slider->position = $request->position;
        $slider->status = $request->status;

       if ($request->hasFile('image')) {
            // ✅ Delete old image if it exists
            if ($slider->image && File::exists(public_path('admin-assets/uploads/sliderImg/' . $slider->image))) {
                File::delete(public_path('admin-assets/uploads/sliderImg/' . $slider->image));
            }

            // ✅ Generate new filename
            $file_name = Carbon::now()->timestamp . '.' . $request->file('image')->extension();

            // ✅ Pass category from request
            $this->GenerateImage($request->file('image'), $file_name, $request->category);

            // ✅ Save new image name
            $slider->image = $file_name;
        }
        $slider->save();
        return redirect()->route('admin.slider.list')->with('status', 'Slider has been updated successfully.');
    }

    public function GenerateImage_old($imageFile, $imageName)
        {
            $manager = new ImageManager(new Driver());
            $image = $manager->read($imageFile);

            $destination = public_path('admin-assets/uploads/sliderImg');

            if (!is_dir($destination)) {
                mkdir($destination, 0755, true);
            }

            $size = [1920, 800];

            $image->cover($size[0], $size[1])
                ->save($destination . '/' . $imageName);
        }
    public function GenerateImage($imageFile, $imageName, $category = 'slider')
        {
            $manager = new ImageManager(new Driver());
            $image = $manager->read($imageFile);

            $destination = public_path('admin-assets/uploads/sliderImg');

            if (!is_dir($destination)) {
                mkdir($destination, 0755, true);
            }

            $sizes = [
                'slider' => [1920, 800],
                'coverImg' => [1920, 330],
            ];

            $size = $sizes[$category] ?? [1920, 800]; // fallback to slider size

            // Save image with given size
            $image->cover($size[0], $size[1])
                ->save($destination . '/' . $imageName);
        }


    public function updateStatus($id)
        {
            $slider = Slider::find($id);

            if ($slider) {

                $slider->status = 'draft';
                $slider->save();

                return response()->json(['status' => true, 'message' => 'Slider has been deleted successfully']);
            }

            return response()->json(['status' => false, 'message' => 'Slider is not found']);
        }
}
