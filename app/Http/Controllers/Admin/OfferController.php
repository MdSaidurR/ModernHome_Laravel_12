<?php

namespace App\Http\Controllers\Admin;
use App\Models\Offer;
use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Intervention\Image\ImageManager;
use Intervention\Image\Drivers\Gd\Driver;
use Illuminate\Support\Facades\File;
use Illuminate\Support\Facades\Auth;
use Carbon\Carbon;

class OfferController extends Controller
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

        $query = Offer::query();
        if ($request->filled('keyword')) {
            $query->where('title', 'like', '%' . $request->keyword . '%');
        }

        $offers = $query->latest('id')->paginate(20);

        return view('admin.offer.list', compact('offers'));
    }

    public function create()
    {
        $this->authorizeAdmin();
        return view('admin.offer.create');
    }

    public function store(Request $request)
    {
        $this->authorizeAdmin();

        $request->validate([
            'image' => 'required|image|mimes:png,jpg,jpeg,webp|max:2048',
            'title' => 'required|string',
            'caption' => 'required|string',
            'offertime' => 'required|date',
            'status' => 'required|string|in:draft,publish',
        ]);

        $offer = new offer();
        $offer->title = $request->title;
        $offer->caption = $request->caption;
        $offer->offertime = $request->offertime;
        $offer->status = $request->status;
        $offer->user_id = auth()->id();

        if ($request->hasFile('image')) {
            $file_name = 'offer_' . Carbon::now()->timestamp . '.' . $request->file('image')->getClientOriginalExtension();
            $this->GenerateImage($request->file('image'), $file_name);
            $offer->image = $file_name;
        }

        $offer->save();

        return redirect()->route('admin.offer.list')->with('status', 'offer image has been added successfully.');
    }

    public function edit($id)
    {
        $this->authorizeAdmin();
        $offer = offer::findOrFail($id);
        return view('admin.offer.edit', compact('offer'));
    }


    public function update(Request $request, $id)
    {
        $this->authorizeAdmin();

        $request->validate([
            'image' => 'nullable|image|mimes:png,jpg,jpeg,webp|max:2048',
            'title' => 'required|string',
            'caption' => 'required|string',
            'offertime' => 'required|date',
            'status' => 'required|string|in:draft,publish',
        ]);

        $offer = offer::findOrFail($id);
        $offer->title = $request->title;
        $offer->caption = $request->caption;
        $offer->offertime = $request->offertime;
        $offer->status = $request->status;

        if ($request->hasFile('image')) {
            if ($offer->image && File::exists(public_path('admin-assets/uploads/sliderImg/' . $offer->image))) {
                File::delete(public_path('admin-assets/uploads/sliderImg/' . $offer->image));
            }

            $file_name = Carbon::now()->timestamp . '.' . $request->file('image')->extension();
            $this->GenerateImage($request->file('image'), $file_name);
            $offer->image = $file_name;
        }

        $offer->save();
        return redirect()->route('admin.offer.list')->with('status', 'offer has been updated successfully.');
    }

    public function GenerateImage($imageFile, $imageName)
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

    public function updateStatus($id)
        {
            $offer = offer::find($id);

            if ($offer) {

                $offer->status = 'draft';
                $offer->save();

                return response()->json(['status' => true, 'message' => 'offer has been deleted successfully']);
            }

            return response()->json(['status' => false, 'message' => 'offer is not found']);
        }
}
