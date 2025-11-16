<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class CartController extends Controller
{
    // Product data
    private $products = [
        1 => [
            'id' => 1,
            'name' => 'M75 75% Wireless Gaming Keyboard',
            'price' => 3600.00,
            'image' => 'https://rkgamingstore.com/cdn/shop/files/RKROYALKLUDGEM7575_GasketMountWirelessGamingKeyboard_2.png?v=1758185283&width=713',
        ],
        2 => [
            'id' => 2,
            'name' => 'Airpod Pro Gen 2',
            'price' => 5000.00,
            'image' => 'https://images.offerup.com/MxMGeSPx918vQ4l4h4a-bmMU_EI=/865x573/23c1/23c15f32de244c75833e169dec1f62ee.jpg',
        ],
        3 => [
            'id' => 3,
            'name' => 'DELL Optiplex 7040 Desktop Computer PC',
            'price' => 7500.00,
            'image' => 'https://images-cdn.ubuy.co.in/65f1abea6f15032e663e11fe-dell-optiplex-7040-desktop-computer-pc.jpg',
        ],
        4 => [
            'id' => 4,
            'name' => 'Logitech G502 Lightspeed Wireless Gaming Mouse',
            'price' => 5000.00,
            'image' => 'https://www.itech.ph/wp-content/uploads/2020/09/LOGITECH-G502-LIGHTSPEED-WIRELESS-GAMING-MOUSE.png',
        ],
        5 => [
            'id' => 5,
            'name' => 'MSI MPG B550 Gaming Plus AMD B550 Socket AM4 ATX',
            'price' => 8200.00,
            'image' => 'https://boxxe.com/media/catalog/product/1/4/1455dcd08cc9fbea7d9bada13ffe38865da6b640.jpg?optimize=medium&bg-color=255,255,255&fit=bounds&height=&width=&canvas=:',
        ],
        6 => [
            'id' => 6,
            'name' => 'Sony PlayStation PS5 Pro Console Digital Version 2TB',
            'price' => 44150.00,
            'image' => 'https://ecommerce.datablitz.com.ph/cdn/shop/files/zdgnzxfdgnxdfghnm_700x.jpg?v=1732255069',
        ],
        7 => [
            'id' => 7,
            'name' => 'Asus ROG Strix Scar 16 Gaming Laptop | 16" 2.5K | Core Ultra 9 275HX | 32GB RAM | 2TB SSD | RTX 5080',
            'price' => 243995.00,
            'image' => 'https://ecommerce.datablitz.com.ph/cdn/shop/files/h732_8_529430f6-6425-4bab-b18d-d46b5c3b4889_700x.jpg?v=1747620252',
        ],
    ];

    public function index()
    {
        $cart = session()->get('cart', []);
        $cartItems = [];
        $cartTotal = 0;

        foreach ($cart as $productId => $quantity) {
            if (isset($this->products[$productId])) {
                $product = $this->products[$productId];
                $subtotal = $product['price'] * $quantity;
                $cartItems[$productId] = [
                    'product' => (object) $product,
                    'quantity' => $quantity,
                    'subtotal' => $subtotal,
                ];
                $cartTotal += $subtotal;
            }
        }

        return view('cart.index', [
            'cartItems' => $cartItems,
            'cartTotal' => $cartTotal,
        ]);
    }

    public function add(Request $request)
    {
        $productId = $request->input('product_id');
        $quantity = $request->input('quantity', 1);

        if (!isset($this->products[$productId])) {
            return redirect()->back()->with('error', 'Product not found.');
        }

        $cart = session()->get('cart', []);

        if (isset($cart[$productId])) {
            $cart[$productId] += $quantity;
        } else {
            $cart[$productId] = $quantity;
        }

        session()->put('cart', $cart);

        return redirect()->route('cart.index')->with('success', 'Product added to cart!');
    }

    public function update(Request $request, $productId)
    {
        $quantity = $request->input('quantity');

        if (!isset($this->products[$productId])) {
            return redirect()->back()->with('error', 'Product not found.');
        }

        $cart = session()->get('cart', []);

        if ($quantity > 0) {
            $cart[$productId] = $quantity;
        } else {
            unset($cart[$productId]);
        }

        session()->put('cart', $cart);

        return redirect()->route('cart.index')->with('success', 'Cart updated!');
    }

    public function remove(Request $request, $productId)
    {
        $cart = session()->get('cart', []);
        unset($cart[$productId]);
        session()->put('cart', $cart);

        return redirect()->route('cart.index')->with('success', 'Product removed from cart!');
    }

    public function clear(Request $request)
    {
        session()->forget('cart');
        return redirect()->route('cart.index')->with('success', 'Cart cleared!');
    }
}
