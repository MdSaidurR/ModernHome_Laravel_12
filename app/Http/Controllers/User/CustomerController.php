<?php

namespace App\Http\Controllers\User;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use App\Models\CustomerOrder;
use App\Models\OrderItem;
use App\Models\Address;
use App\Models\User;
use App\Models\Transaction;

class CustomerController extends Controller

{

    private function authorizeAdmin()
        {
            if (Auth::user()->utype !== 'User') {
                abort(403);
            }
        }


    public function index()
     {
        $this->authorizeAdmin();
        return view ('front.user.index');
     }

    public function my_order($user_id)
     {
        $this->authorizeAdmin();
        $cusorders = CustomerOrder::where('user_id', $user_id)
        ->orderBy('created_at', 'DESC')
        ->paginate(20);

        return view ('front.user.order', compact('cusorders'));
     }

    public function order_details($customer_order_id)
        {
           $this->authorizeAdmin();
          $order = CustomerOrder::find($customer_order_id);
          $cusOrderItems = OrderItem::where('customer_order_id', $customer_order_id)->orderBy('id')->paginate(12);
          $transaction = Transaction::where('customer_order_id', $customer_order_id)->first();
          return view('front.user.order-details', compact('order','cusOrderItems','transaction'));
        }

    public function address($user_id)
        {
            $address = Address::where('user_id', $user_id)
                ->latest()
                ->first();

            return view('front.user.address', compact('address'));
        }

     public function my_account($id)
        {
            $this->authorizeAdmin();
            $user = User::findOrFail($id);
            return view ('front.user.account',compact('user'));
        }

        public function update(Request $request, $id)
            {
                $this->authorizeAdmin();

                $request->validate([
                    'name'   => 'required|string|max:255',
                    'email'          => 'required|email|max:255|unique:users,email,' . $id,
                    'current_pwd'    => 'nullable|string',
                    'new_pwd'        => 'nullable|string|min:8|confirmed',
                ]);

                $user = User::findOrFail($id);

                // Update basic info
                $user->name = $request->name;
                $user->email        = $request->email;

                // Update password only if entered
                if ($request->filled('new_pwd')) {
                    if (!Hash::check($request->current_pwd, $user->password)) {
                        return back()->withErrors(['current_pwd' => 'Current password does not match our records.']);
                    }
                    $user->password = Hash::make($request->new_pwd);
                }

                $user->save();

                return redirect()->back()->with('status', 'Profile updated successfully.');
            }

}
