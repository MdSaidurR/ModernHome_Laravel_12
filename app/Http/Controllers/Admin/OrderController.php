<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\CustomerOrder;
use App\Models\OrderItem;
use Carbon\Carbon;
use App\Models\Transaction;
use Illuminate\Support\Facades\Auth;

class OrderController extends Controller
{
    private function authorizeAdmin()
        {
            if (Auth::user()->utype !== 'Admin') {
                abort(403);
            }
        }
    public function order_list()
      {
         $this->authorizeAdmin();
         $orders = CustomerOrder::orderBy('created_at','DESC')->paginate(10);
         return view ('admin.order.list', compact('orders'));
      }

    public function order_details($customer_order_id)
        {
           $this->authorizeAdmin();
          $order = CustomerOrder::find($customer_order_id);
          $orderItems = OrderItem::where('customer_order_id', $customer_order_id)->orderBy('id')->paginate(12);
          $transaction = Transaction::where('customer_order_id', $customer_order_id)->first();

          return view('admin.order.details', compact('order','orderItems', 'transaction'));
        }

    public function update_order_status(Request $request)
        {
            $order = CustomerOrder::findOrFail($request->order_id);

          if ($order->status === 'delivered' && $request->order_status === 'canceled') {
               return back()->with('error', 'Delivered orders cannot be canceled.');
            }

            $order->status = $request->order_status;

            // Track status change dates
            if ($request->order_status == 'confirmed') {
                $order->confirmed_date = now();
            } elseif ($request->order_status == 'shipped') {
                $order->shipped_date = now();
            } elseif ($request->order_status == 'delivered') {
                $order->delivered_date = now();
            } elseif ($request->order_status == 'returned') {
                $order->returned_date = now();
            } elseif ($request->order_status == 'canceled') {
                $order->canceled_date = now();
            }

            $order->save();

            return back()->with('status', 'Order status updated successfully!');
        }

}
