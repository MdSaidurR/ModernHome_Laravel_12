<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Coupon;

class CouponController extends Controller
{
     public function coupons()
      {
         $coupons = Coupon::orderBy('expiry_date','DESC')->paginate(10);
         return view ('admin.coupon.list', compact('coupons'));
      }

    public function add_coupon()
        {
            return view('admin.coupon.add');
        }

    public function coupon_store(Request $request)
        {
            $request->validate([
                'code' => 'required|string|max:255|unique:coupons,code',
                'type' => 'required|in:fixed,percent',
                'value' => 'required|numeric',
                'cart_value' => 'required|numeric',
                'start_date' => 'required|date',
                'expiry_date' => 'required|date',
                'status' => 'required|string|in:draft,publish',
            ]);

            $coupon = new Coupon();
            $coupon->code = $request->code;
            $coupon->type = $request->type;
            $coupon->value = $request->value;
            $coupon->cart_value = $request->cart_value;
            $coupon->start_date = $request->start_date;
            $coupon->expiry_date = $request->expiry_date;
            $coupon->status = $request->status;
            $coupon->save();

            return redirect()->route('admin.coupon.list')->with('status', 'Coupon has been created successfully.');
        }

 public function coupon_edit($id)
     {
        $coupon =Coupon::find($id);
        return view('admin.coupon.edit', compact('coupon'));
     }


    public function coupon_update(Request $request)
        {
            $request->validate([
                'code'        => 'required|string|max:255|unique:coupons,code,' . $request->id,
                'type' => 'required|in:fixed,percent',
                'value' => 'required|numeric',
                'cart_value' => 'required|numeric',
                'start_date' => 'required|date',
                'expiry_date' => 'required|date',
                'status' => 'required|string|in:draft,publish',
            ]);

            $coupon = Coupon::findOrFail($request->id);
            $coupon->code = $request->code;
            $coupon->type = $request->type;
            $coupon->value = $request->value;
            $coupon->cart_value = $request->cart_value;
            $coupon->start_date = $request->start_date;
            $coupon->expiry_date = $request->expiry_date;
            $coupon->status = $request->status;
            $coupon->save();

            return redirect()->route('admin.coupon.list')->with('status', 'Coupon has been updated successfully.');
        }

    public function updateStatus($id)
        {
            $coupon = Coupon::find($id);

            if ($coupon) {

                $coupon->status = 'draft';
                $coupon->save();

                return response()->json(['status' => true, 'message' => 'Coupon has been deleted successfully']);
            }

            return response()->json(['status' => false, 'message' => 'Coupon is not found']);
        }
}
