<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Address;
use App\Models\Product;
use App\Models\Slider;
use Illuminate\Support\Facades\Session;
use Surfsidemedia\Shoppingcart\Facades\Cart;
use Illuminate\Support\Facades\Auth;
use App\Models\CustomerOrder;
use App\Models\Transaction;
use App\Models\OrderItem;
use App\Models\Coupon;
use Carbon\Carbon;
use Razorpay\Api\Api;
use Barryvdh\DomPDF\Facade\Pdf;
use Illuminate\Support\Facades\Log;

class CartController extends Controller
{
    public function index()
    {
        $items = Cart::instance('cart')->content();
        $cartImg = Slider::where('position', 'cart')->where('status', 'publish')->orderBy('id', 'desc')->limit(1)->get();
        return view('front.cart', compact('items','cartImg'));
    }

    public function add_to_cart(Request $request)
    {
        $request->validate([
            'id' => 'required|numeric',
            'name' => 'required|string',
            'quantity' => 'required|integer|min:1',
            'price' => 'required|numeric|min:0',

        ]);

        // Remove from wishlist if exists
        $wishlist = Cart::instance('wishlist')->content();
        $wishlistItem = $wishlist->where('id', $request->id)->first();

        if ($wishlistItem) {
            Cart::instance('wishlist')->remove($wishlistItem->rowId);
        }

        // Add to cart with extra options (color & size)
        $cartItem = Cart::instance('cart')->add([
            'id' => $request->id,
            'name' => $request->name,
            'qty' => $request->quantity,
            'price' => $request->price,
        ])->associate('App\Models\Product');

        $cartItem->setTaxRate(8);
        session(['delivery_charge' => 99]);

        return redirect()->back()->with('success', 'Item added to cart (with color & size) and removed from wishlist');
    }

    public function increase_cart_quantity($rowId)
    {
        $product = Cart::instance('cart')->get($rowId);
        $qty = $product->qty + 1;
        Cart::instance('cart')->update($rowId, $qty);
        return redirect()->back();

    }

    public function decrease_cart_quantity($rowId)
    {
        $product = Cart::instance('cart')->get($rowId);
        $qty = $product->qty - 1;
        Cart::instance('cart')->update($rowId, $qty);
        return redirect()->back();

    }

    public function remove_item($rowId)
    {
        Cart::instance('cart')->remove($rowId);
        return redirect()->back();
    }

    public function clear_cart()
    {
        Cart::instance('cart')->destroy();
        return redirect()->back();
    }


    public function checkout()
        {
            if (!Auth::check()) {
                return redirect()->route('login');
            }

             if (Cart::instance('cart')->count() == 0) {
                    return redirect()->route('front.shop')->with('warning', 'Your cart is empty. Please add products before checkout.');
                }

            $address = Address::where('user_id', Auth::user()->id)->where('isdefault', 1)->first();
            $checkOutImg = Slider::where('position', 'cart')->where('status', 'publish')->orderBy('id', 'desc')->limit(1)->get();
            return view('front.checkout',compact('address','checkOutImg'));
        }

        public function place_an_customer_order(Request $request)
        {
            $user_id = Auth::user()->id;
            $user = Auth::user();

            $defaultAddress = Address::where('user_id', $user_id)
                ->where('isdefault', true)
                ->first();

            $address = null;

            $is_shipping_different = $request->has('is_shipping_different') && $request->is_shipping_different == 1;

            if ($is_shipping_different || !$defaultAddress) {

                $request->validate([
                    'name'      => 'required|max:100',
                    'phone'     => 'required|numeric|digits:10',
                    'zip'       => 'required|numeric|digits_between:4,8',
                    'state'     => 'required',
                    'city'      => 'required',
                    'address'   => 'required',
                    'landmark'  => 'required',
                ]);

                $shippingAddress = new Address();
                $shippingAddress->name      = $request->name;
                $shippingAddress->phone     = $request->phone;
                $shippingAddress->zip       = $request->zip;
                $shippingAddress->state     = $request->state;
                $shippingAddress->city      = $request->city;
                $shippingAddress->address   = $request->address;
                $shippingAddress->landmark  = $request->landmark;
                $shippingAddress->user_id   = $user_id;
                $shippingAddress->isdefault = !$defaultAddress;
                $shippingAddress->save();

                $address = $shippingAddress;

            } else {

                $address = $defaultAddress;
            }

            if (!$address) {
                return back()->with('error', 'A valid shipping address could not be determined. Please re-enter your details.')->withInput();
            }

            $this->setAmountForCheckout();

            $deliveryCharge = session('delivery_charge', 0);
            $checkout = Session::get('checkout');

            $subtotal = (float) str_replace(',', '', $checkout['subtotal'] ?? 0);
            $discount = (float) str_replace(',', '', $checkout['discount'] ?? 0);
            $tax      = (float) str_replace(',', '', $checkout['tax'] ?? 0);
            $total    = (float) str_replace(',', '', $checkout['total'] ?? 0);

            // Create Customer Order
            $customerorder = new CustomerOrder();
            $customerorder->user_id             = $user_id;
            $customerorder->subtotal            = $subtotal;
            $customerorder->discount            = $discount;
            $customerorder->tax                 = $tax;
            $customerorder->delivery_charge     = (float) $deliveryCharge;
            $customerorder->total               = $total + (float) $deliveryCharge;
            $customerorder->name                = $address->name;
            $customerorder->phone               = $address->phone;
            $customerorder->address             = $address->address;
            $customerorder->city                = $address->city;
            $customerorder->state               = $address->state;
            $customerorder->landmark            = $address->landmark;
            $customerorder->zip                 = $address->zip;
            $customerorder->status              = "pending";
            // This value is true only if the checkbox was explicitly checked.
            $customerorder->is_shipping_different = $is_shipping_different;
            $customerorder->save();

            // Create Order Items
            foreach (Cart::instance('cart')->content() as $item) {
                $customerorderItem = new OrderItem();
                $customerorderItem->product_id        = $item->id;
                $customerorderItem->customer_order_id = $customerorder->id;
                $customerorderItem->price             = $item->price;
                $customerorderItem->quantity          = $item->qty;
                $customerorderItem->save();
            }

            // Create Razorpay order
            $api = new Api(env('RAZORPAY_KEY'), env('RAZORPAY_SECRET'));
            $amount = $customerorder->total;

            $order = $api->order->create([
                'receipt'         => 'order_' . rand(1000, 9999),
                // Razorpay expects amount in the smallest currency unit (cents/sen)
                'amount'          => intval(round($amount * 100)),
                'currency'        => 'MYR',
                'payment_capture' => 1,
            ]);

            // Save Transaction (pending until payment success)
            $transaction = new Transaction();
            $transaction->user_id           = $user_id;
            $transaction->customer_order_id = $customerorder->id;
            $transaction->order_id          = $order['id'];
            $transaction->mode              = 'razorpay';
            $transaction->status            = "pending";
            $transaction->save();

            // clear cart + sessions
            Cart::instance('cart')->destroy();
            Session::forget('checkout');
            Session::forget('coupon');
            Session::forget('discounts');

            // send to razorpay checkout blade
            return view('front.payment', [
                'orderId' => $order['id'],
                'amount'  => $order['amount'],
                'name'    => $address->name,
                'email'   => $user->email,
                'phone'   => $address->phone,
            ]);
        }
public function verify(Request $request)
{

    $input = $request->json()->all();

    try {

        if (!isset($input['razorpay_order_id'], $input['razorpay_payment_id'], $input['razorpay_signature'])) {
            throw new \Exception('Missing payment parameters');
        }


        $generated_signature = hash_hmac(
            'sha256',
            $input['razorpay_order_id'] . '|' . $input['razorpay_payment_id'],
            env('RAZORPAY_SECRET')
        );

        if ($generated_signature !== $input['razorpay_signature']) {
            throw new \Exception('Signature verification failed');
        }

        $transaction = Transaction::where('order_id', $input['razorpay_order_id'])->first();
        if ($transaction) {
            $transaction->update([
                'payment_id' => $input['razorpay_payment_id'],
                'signature'  => $input['razorpay_signature'],
                'status'     => 'success',
            ]);
        }

        return response()->json([
            'status' => 'success',
            'redirect_url' => route('order.confirmation', [
                'orderid' => $input['razorpay_order_id'],
                'payid'   => $input['razorpay_payment_id']
            ])
        ]);

    } catch (\Exception $e) {
        Log::error('Razorpay Verification Failed: ' . $e->getMessage(), $input);

        if (isset($input['razorpay_order_id'])) {
            $transaction = Transaction::where('order_id', $input['razorpay_order_id'])->first();
            if ($transaction) {
                $transaction->update([
                    'status' => 'failed',
                ]);
            }
        }

        return response()->json([
            'status' => 'Failed',
            'redirect_url' => route('payment.failed')
        ]);
    }
}

public function confirmation($orderid, $payid)
    {

        $transaction = Transaction::where('order_id', $orderid)
                                ->where('payment_id', $payid)
                                ->firstOrFail();

        $order = $transaction->customerOrder()->with('OrderItems.product')->first();

        return view('front.order-confirmation', compact('transaction', 'order'));
    }

public function downloadReceipt(Request $request)
    {
        $orderId = $request->query('orderid'); // Razorpay order ID
        $payId   = $request->query('payid');   // Razorpay payment ID

        $transaction = Transaction::where('order_id', $orderId)
                                ->where('payment_id', $payId)
                                ->firstOrFail();

        $order = $transaction->CustomerOrder()->with('OrderItems.product')->first();

        $pdf = Pdf::loadView('front.receipt', compact('order', 'transaction'));
        return $pdf->download('front.receipt_'.$transaction->order_id.'.pdf');
    }

    public function failed()
{
    return view('front.payment-failed')->with('error', session('error'));
}


    public function setAmountForCheckout()
        {
            if (!Cart::instance('cart')->content()->count() > 0) {
                Session::forget('checkout');
                return;
            }

            if (Session::has('coupon')) {
                Session::put('checkout', [
                    'discount' => Session::get('discounts')['discount'],
                    'subtotal' => Session::get('discounts')['subtotal'],
                    'tax' => Session::get('discounts')['tax'],
                    'total' => Session::get('discounts')['total'],
                ]);
            } else {
                Session::put('checkout', [
                    'discount' => 0,
                    'subtotal' => Cart::instance('cart')->subtotal(),
                    'tax' => Cart::instance('cart')->tax(),
                    'total' => Cart::instance('cart')->total(),
                ]);
            }
        }
}
