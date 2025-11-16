<?php

namespace App\Http\Controllers;

use App\Models\Order;
use App\Models\Product;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;

class OrderController extends Controller
{
     // Hardcoded products (same as CartController)
     private $products = [
         1 => ['id' => 1, 'name' => 'M75 75% Wireless Gaming Keyboard', 'price' => 3600.00, 'currency' => '₱'],
         2 => ['id' => 2, 'name' => 'Airpod Pro Gen 2', 'price' => 5000.00, 'currency' => '₱'],
         3 => ['id' => 3, 'name' => 'DELL Optiplex 7040 Desktop Computer PC', 'price' => 7500.00, 'currency' => '₱'],
         4 => ['id' => 4, 'name' => 'Logitech G502 Lightspeed Wireless Gaming Mouse', 'price' => 5000.00, 'currency' => '₱'],
         5 => ['id' => 5, 'name' => 'MSI MPG B550 Gaming Plus AMD B550 Socket AM4 ATX', 'price' => 8200.00, 'currency' => '₱'],
         6 => ['id' => 6, 'name' => 'Sony PlayStation PS5 Pro Console Digital Version 2TB', 'price' => 44150.00, 'currency' => '₱'],
         7 => ['id' => 7, 'name' => 'Asus ROG Strix Scar 16 Gaming Laptop', 'price' => 243995.00, 'currency' => '₱'],
     ];

     /**
      * Show the checkout form
      */
     public function checkout()
     {
         // If cart is empty, redirect back to shop
         $cart = session()->get('cart', []);
         if (empty($cart)) {
             return redirect()->route('shop.index')->with('error', 'Your cart is empty.');
         }

         // Calculate cart total
         $cartTotal = 0;
         foreach ($cart as $productId => $quantity) {
             if (isset($this->products[$productId])) {
                 $cartTotal += $this->products[$productId]['price'] * $quantity;
             }
         }

         return view('checkout.index', compact('cartTotal'));
     }

    /**
     * Place an order with database transaction
     */
    public function place(Request $request)
    {
        // 1. Validate the form data
        $request->validate([
            'shipping_name' => 'required|string|max:255',
            'shipping_address' => 'required|string|max:255',
            'shipping_city' => 'required|string|max:255',
            'shipping_phone' => 'required|string|max:20',
        ]);

        // Get cart from session
         $cart = session()->get('cart', []);
         if (empty($cart)) {
             return redirect()->route('cart.index')->with('error', 'Your cart is empty.');
         }

         // 2. Check stock one last time and start a database transaction
         try {
             DB::beginTransaction();

             // Check stock for every item in cart
             foreach ($cart as $productId => $quantity) {
                 if (!isset($this->products[$productId])) {
                     DB::rollBack();
                     return redirect()->route('cart.index')->with('error', 'One or more products in your cart are no longer available. Please update your cart.');
                 }
             }

            // Calculate total
            $totalPrice = 0;
            foreach ($cart as $productId => $quantity) {
                if (isset($this->products[$productId])) {
                    $totalPrice += $this->products[$productId]['price'] * $quantity;
                }
            }

            // 3. Create the Order
            $order = Order::create([
                'user_id' => Auth::id(),
                'status' => 'pending',
                'total_price' => $totalPrice,
                'shipping_name' => $request->shipping_name,
                'shipping_address' => $request->shipping_address,
                'shipping_city' => $request->shipping_city,
                'shipping_phone' => $request->shipping_phone,
            ]);

            // 4. Create order items metadata (stored in order but not linked to product table)
             $orderItems = [];
             foreach ($cart as $productId => $quantity) {
                 if (!isset($this->products[$productId])) {
                     DB::rollBack();
                     return redirect()->route('cart.index')->with('error', 'One or more products in your cart are no longer available.');
                 }
                 
                 $productData = $this->products[$productId];
                 $orderItems[] = [
                     'product_id' => $productId,
                     'product_name' => $productData['name'],
                     'quantity' => $quantity,
                     'price' => $productData['price'],
                 ];
             }
             
             // Store items as JSON in the order (since products don't exist in DB)
             $order->update(['items_data' => json_encode($orderItems)]);
             

            // 5. Commit the transaction
            DB::commit();

            // 6. Clear the cart
            session()->forget('cart');

            // 7. Redirect to confirmation page
            return redirect()->route('orders.show', $order->id)->with('success', 'Order placed successfully! Thank you for your purchase.');

        } catch (\Exception $e) {
            // If anything goes wrong, roll back
            DB::rollBack();
            return redirect()->route('cart.index')->with('error', 'An error occurred while placing your order. Please try again. Error: ' . $e->getMessage());
        }
    }

    /**
     * Show order confirmation
     */
    public function show($id)
    {
        $order = Order::with('products')->find($id);

        if (!$order || $order->user_id !== Auth::id()) {
            abort(403);
        }

        return view('checkout.confirmation', ['order' => $order]);
    }

    /**
     * Show user's orders
     */
    public function myOrders()
    {
        /** @var \App\Models\User $user */
        $user = Auth::user();
        $orders = $user->orders()->with('products')->get();
        return view('checkout.orders', ['orders' => $orders]);
    }
}
