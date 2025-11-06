<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Subscription;
use Illuminate\Support\Facades\Auth;

class SubscriptionController extends Controller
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

            $query = Subscription::query();
            if ($request->filled('keyword')) {
                $query->where('name', 'like', '%' . $request->keyword . '%');
            }

            $customers = $query->latest('id')->paginate(60);

            return view('admin.customer.list', compact('customers'));
        }

    public function create()
        {
            $this->authorizeAdmin();

            return view('admin.customer.create');
        }

    public function storeCustomer(Request $request)
        {
            $this->authorizeAdmin();

            $request->validate([
                'name'     => 'nullable|string|max:255',
                'email'    => 'required|email|unique:subscriptions,email',
                'phone'    => 'nullable|string|max:20|unique:subscriptions,phone',
                'category' => 'nullable|string|max:255',
            ]);

            $subscription = new Subscription();
            $subscription->name     = $request->name;
            $subscription->email    = $request->email;
            $subscription->phone    = $request->phone;
            $subscription->category = $request->category ?? 'Subscription';
            $subscription->save();

            return redirect()->route('admin.customer.list')
                ->with('status', ' Customer Name is Added Successfully');
        }
    public function edit($id)
        {
            $this->authorizeAdmin();

            $customer = Subscription::findOrFail($id);

            return view('admin.customer.edit', compact('customer'));
        }

     public function updateCustomer(Request $request, $id)
        {
            $this->authorizeAdmin();
            $subscription = Subscription::findOrFail($id);
            $request->validate([
                'name'     => 'nullable|string|max:255',
                'email'    => 'required|email|unique:subscriptions,email,' . $subscription->id,
                'phone'    => 'nullable|string|max:20|unique:subscriptions,phone,' . $subscription->id,
                'category' => 'nullable|string|max:255',
            ]);


            $subscription->name     = $request->name;
            $subscription->email    = $request->email;
            $subscription->phone    = $request->phone;
            $subscription->category = $request->category ?? 'Subscription';
            $subscription->save();

            return redirect()->route('admin.customer.list')
                ->with('status', ' Customer Name is Added Successfully');
        }





    public function storeSubscribe(Request $request)
        {
            $request->validate([
                'name'     => 'nullable|string|max:255',
                'email'    => 'required|email|unique:subscriptions,email',
                'phone'    => 'nullable|string|max:20|unique:subscriptions,phone',
                'category' => 'nullable|string|max:255',
            ]);

            $subscribe = Subscription::create([
                'name'     => $request->name,
                'email'    => $request->email,
                'phone'    => $request->phone,
                'category' => $request->category ?? 'Subscription',
            ]);

                    if ($request->ajax() || $request->wantsJson()) {
                return response()->json([
                    'success' => true,
                    'message' => 'Subscription submitted successfully!',
                    'data'    => $subscribe,
                ]);
            }

            return redirect()->back()->with('success', 'Subscription submitted successfully!');
        }
}
