<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Testimonial;
use Intervention\Image\ImageManager;
use Intervention\Image\Drivers\Gd\Driver;
use Illuminate\Support\Facades\File;
use Illuminate\Support\Facades\Auth;
use Carbon\Carbon;
use Illuminate\Http\Request;

class TestimonialController extends Controller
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

        $query = Testimonial::query();
        if ($request->filled('keyword')) {
            $query->where('name', 'like', '%' . $request->keyword . '%');
        }

        $testimonials = $query->latest('id')->paginate(60);

        return view('admin.testimonial.list', compact('testimonials'));
    }

    public function create()
        {
            $this->authorizeAdmin();

            return view('admin.testimonial.create');
        }

    public function store(Request $request)
        {
            $this->authorizeAdmin();

            $request->validate([
                'main_img' => 'required|image|mimes:png,jpg,jpeg,webp|max:2048',
                'reviewer_img' => 'required|image|mimes:png,jpg,jpeg,webp|max:2048',
                'name' => 'required|string|max:255',
                'designation' => 'required|string|max:255',
                'comment' => 'required|string',
                'status' => 'required|string|in:draft,publish',
            ]);

            $testimonial = new Testimonial();
            $testimonial->name = $request->name;
            $testimonial->designation = $request->designation;
            $testimonial->comment = $request->comment;
            $testimonial->status = $request->status;
            $testimonial->user_id = auth()->id();

            // Upload main image
            if ($request->hasFile('main_img')) {
                $file_name = 'testimonial_main_' . now()->timestamp . '.' . $request->file('main_img')->getClientOriginalExtension();
                $this->GenerateImage($request->file('main_img'), $file_name, 'main_img');
                $testimonial->main_img = $file_name;
            }

            // Upload reviewer image
            if ($request->hasFile('reviewer_img')) {
                $file_name = 'testimonial_reviewer_' . now()->timestamp . '.' . $request->file('reviewer_img')->getClientOriginalExtension();
                $this->GenerateImage($request->file('reviewer_img'), $file_name, 'reviewer_img');
                $testimonial->reviewer_img = $file_name;
            }

            $testimonial->save();

            return redirect()->route('admin.testimonial.list')
                            ->with('status', 'Testimonial has been added successfully.');
        }


    public function edit($id)
    {
        $this->authorizeAdmin();

        $testimonial = Testimonial::findOrFail($id);

        return view('admin.testimonial.edit', compact('testimonial'));
    }

    public function update(Request $request, $id)
    {
        $this->authorizeAdmin();

        $request->validate([
                'main_img' => 'nullable|image|mimes:png,jpg,jpeg,webp|max:2048',
                'reviewer_img' => 'nullable|image|mimes:png,jpg,jpeg,webp|max:2048',
                'name' => 'required|string|max:255',
                'designation' => 'required|string|max:255',
                'comment' => 'required|string',
                'status' => 'required|string|in:draft,publish',
        ]);

            $testimonial = Testimonial::findOrFail($id);

            $testimonial->name = $request->name;
            $testimonial->designation = $request->designation;
            $testimonial->comment = $request->comment;
            $testimonial->status = $request->status;

           if ($request->hasFile('main_img')) {
            if ($testimonial->main_img && File::exists(public_path('admin-assets/uploads/testimonialImg/' . $testimonial->main_img))) {
                File::delete(public_path('admin-assets/uploads/testimonialImg/' . $testimonial->main_img));
            }

            $file_name = 'testimonial_main_' . now()->timestamp . '.' . $request->file('main_img')->getClientOriginalExtension();
            $this->GenerateImage($request->file('main_img'), $file_name, 'main_img');
            $testimonial->main_img = $file_name;
        }

        // Update reviewer image
        if ($request->hasFile('reviewer_img')) {
            if ($testimonial->reviewer_img && File::exists(public_path('admin-assets/uploads/testimonialImg/' . $testimonial->reviewer_img))) {
                File::delete(public_path('admin-assets/uploads/testimonialImg/' . $testimonial->reviewer_img));
            }

            $file_name = 'testimonial_reviewer_' . now()->timestamp . '.' . $request->file('reviewer_img')->getClientOriginalExtension();
            $this->GenerateImage($request->file('reviewer_img'), $file_name, 'reviewer_img');
            $testimonial->reviewer_img = $file_name;
        }

        $testimonial->save();

        return redirect()->route('admin.testimonial.list')->with('status', 'News post has been updated successfully.');
    }


     public function updateStatus($id)
        {
            $testimonial = Testimonial::find($id);

            if ($testimonial) {

                $testimonial->status = 'draft';
                $testimonial->save();

                return response()->json(['status' => true, 'message' => 'Testimonial has been deleted successfully']);
            }

            return response()->json(['status' => false, 'message' => 'Testimonial is not found']);
        }

    public function GenerateImage($imageFile, $imageName, $type)
        {
            $manager = new ImageManager(new Driver());
            $image = $manager->read($imageFile);

            $destination = match ($type) {
                'main_img'    => public_path('admin-assets/uploads/testimonialImg'),
                'reviewer_img' => public_path('admin-assets/uploads/testimonialImg'),
                default   => public_path('admin-assets/uploads/products/others'),
            };

            if (!is_dir($destination)) {
                mkdir($destination, 0755, true);
            }

            $size = match ($type) {
                'main_img'    => [572, 334],
                'reviewer_img' => [95, 95],
                 default   => [300, 300],
            };

            // Resize and save the image
            $image->cover($size[0], $size[1])
                ->save($destination . '/' . $imageName);
        }



}
