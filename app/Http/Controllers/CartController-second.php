<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Product;

class CartController extends Controller
{
     public function addToCart($id, Request $request)
        {
            $product = Product::find($id);
            $cart = session('cart', []);

            if (isset($cart[$id])) {
                // Increase quantity if product already exists
                $cart[$id]['quantity'] = $cart[$id]['quantity'] + 1;
            } else {
                // Add new product to cart
                $cart[$id] = [
                    "name" => $product->name,
                    "quantity" => 1,
                    "price" => $product->sale_price ?? $product->regular_price,
                    "image" => $product->image,
                    "short_description" => $product->short_description,
                ];
            }

             $this->updateCartSession($cart);

            return redirect()->back()->with("success", "Product added successfully");
        }

    public function increase_cart_quantity($id)
            {
                $cart = session('cart', []);

                if (isset($cart[$id])) {
                    $cart[$id]['quantity']++;
                }

                $this->updateCartSession($cart);

                return redirect()->back();
            }

    public function decrease_cart_quantity($id)
        {
            $cart = session('cart', []);

            if (isset($cart[$id]) && $cart[$id]['quantity'] > 1) {
                $cart[$id]['quantity']--;
            }

            $this->updateCartSession($cart);

            return redirect()->back();
        }
    public function remove_cart_item($id)
    {
        $cart = session('cart', []);

        if (isset($cart[$id])) {
            unset($cart[$id]);
        }

        $this->updateCartSession($cart);

        return redirect()->back();
    }


        private function updateCartSession($cart)
        {
            $subtotal = 0;
            foreach ($cart as $item) {
                $subtotal += $item['price'] * $item['quantity'];
            }

            $vat = $subtotal * 0.08;
            $total = $subtotal + $vat;

            session()->put("cart", $cart);
            session()->put("cart_subtotal", $subtotal);
            session()->put("cart_vat", $vat);
            session()->put("cart_total", $total);
        }

        public function cart(){
          return view('front.cart');
        }

  /*
        public function cartUpdate(Request $request)
            {
                info($request->all());

                $cart = session("cart");

                $cart[$request->product_id]["quantity"] = $request->quantity;

                session()->put("cart", $cart);
                $view = view("front.cartProduct")->render();
                return response()->json(["success"=> $view]);
            }

  */
        public function clearCart()
            {
                session()->forget('cart');
                session()->forget('cart_subtotal');
                session()->forget('cart_vat');
                session()->forget('cart_total');

                return redirect()->back()->with('success', 'Cart cleared successfully');
            }
}
