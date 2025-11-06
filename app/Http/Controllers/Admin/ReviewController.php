<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Review;
use Illuminate\Support\Facades\Auth;

class ReviewController extends Controller
{
    public function storeReview(Request $request, $productId)
        {
            $request->validate([
                'name'   => 'required|string|max:255',
                'email'  => 'required|email',
                'rating' => 'required|integer|min:1|max:5',
                'review' => 'required|string|max:2000',
            ]);

            $review = Review::create([
                'product_id' => $productId,
                'name'       => $request->name,
                'email'      => $request->email,
                'rating'     => $request->rating,
                'review'     => $request->review,
                'status'     => 'Draft',
            ]);

            if ($request->ajax()) {
                return response()->json([
                    'success' => true,
                    'message' => 'Review submitted successfully!',
                    'data' => $review,
                ]);
            }

            return redirect()->back()->with('success', 'Review submitted successfully!');
        }

     public function index()
        {
            $this->authorizeAdmin();
            $reviews = Review::orderBy('id','DESC')->paginate(20);
            return view('admin.review.list',compact('reviews'));
        }
     private function authorizeAdmin()
        {
            if (Auth::user()->utype !== 'Admin') {
                abort(403);
            }
        }

      public function edit($id)
        {
            $this->authorizeAdmin();
            $review = Review::findOrFail($id);
            return view('admin.review.edit', compact('review'));
        }

    public function update(Request $request, $id)
        {
            $this->authorizeAdmin();

            $request->validate([
                'name'   => 'required|string|max:255',
                'email'  => 'required|email',
                'rating' => 'required|integer|min:1|max:5',
                'review' => 'required|string|max:2000',
                'status' => 'required|string|in:draft,publish',
            ]);

            $review = Review::findOrFail($id);
            $review->name   = $request->name;
            $review->email  = $request->email;
            $review->rating = $request->rating;
            $review->review = $request->review;
            $review->status = $request->status;

            $review->save();

            return redirect()->route('admin.review.list')
                            ->with('status', 'Review has been updated successfully.');
        }

}
