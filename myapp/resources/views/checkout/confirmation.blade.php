<x-app-layout>
    <x-slot name="header">
        <div class="flex justify-between items-center">
            <div>
                <h1 class="font-script gold-accent text-5xl mb-2">TechHub</h1>
                <h2 class="section-title mb-1">Order Confirmation</h2>
                <p class="text-sm text-yellow-600 font-semibold">Thank You!</p>
            </div>
        </div>
    </x-slot>

    <div class="py-16">
        <div class="max-w-4xl mx-auto sm:px-6 lg:px-8">
            <!-- Success Message -->
            <div class="card-luxury rounded-2xl p-8 text-center mb-8 border-l-8 border-green-500">
                <div class="text-6xl mb-4">✓</div>
                <h3 class="text-3xl font-bold text-gray-900 mb-2">Order Placed Successfully!</h3>
                <p class="text-gray-600 text-lg mb-4">Your gaming gear is being prepared for shipment</p>
                <p class="text-2xl gold-accent font-bold">Order #{{ $order->id }}</p>
            </div>

            <!-- Order Details -->
            <div class="grid grid-cols-1 md:grid-cols-2 gap-8 mb-8">
                <!-- Order Info -->
                <div class="card-luxury rounded-2xl p-6">
                    <h3 class="text-xl font-bold text-gray-900 mb-4">Order Details</h3>
                    <div class="space-y-3 text-gray-700">
                        <div>
                            <p class="text-sm font-semibold text-gray-600">Order Date</p>
                            <p>{{ $order->created_at->format('M d, Y \a\t h:i A') }}</p>
                        </div>
                        <div>
                            <p class="text-sm font-semibold text-gray-600">Status</p>
                            <span class="inline-block px-3 py-1 bg-gradient-to-r from-blue-400 to-blue-500 text-white rounded-full text-sm font-semibold">
                                {{ ucfirst($order->status) }}
                            </span>
                        </div>
                        <div>
                             <p class="text-sm font-semibold text-gray-600">Total Amount</p>
                             <p class="text-2xl gold-accent font-bold">₱{{ number_format($order->total_price, 2) }}</p>
                         </div>
                    </div>
                </div>

                <!-- Shipping Address -->
                <div class="card-luxury rounded-2xl p-6">
                    <h3 class="text-xl font-bold text-gray-900 mb-4">Shipping Address</h3>
                    <div class="text-gray-700 space-y-1">
                        <p class="font-semibold">{{ $order->shipping_name }}</p>
                        <p>{{ $order->shipping_address }}</p>
                        <p>{{ $order->shipping_city }}</p>
                        <p>{{ $order->shipping_phone }}</p>
                    </div>
                </div>
            </div>

            <!-- Items -->
            <div class="card-luxury rounded-2xl p-6 mb-8">
                <h3 class="text-xl font-bold text-gray-900 mb-4">Your Items</h3>
                <div class="space-y-4">
                    @php
                        $items = $order->items_data;
                        if (is_string($items)) {
                            $items = json_decode($items, true);
                        }
                        $items = $items ?? [];
                    @endphp
                    @forelse($items as $item)
                         <div class="flex justify-between items-center border-b border-gray-200 pb-4 last:border-0">
                             <div>
                                 <p class="font-semibold text-gray-900">{{ $item['product_name'] }}</p>
                                 <p class="text-sm text-gray-600">Quantity: {{ $item['quantity'] }}</p>
                                 <p class="text-sm text-gray-600">Price per unit: ₱{{ number_format($item['price'], 2) }}</p>
                             </div>
                             <p class="font-bold gold-accent">₱{{ number_format($item['price'] * $item['quantity'], 2) }}</p>
                         </div>
                     @empty
                         <p class="text-gray-600">No items in this order.</p>
                     @endforelse
                </div>
            </div>

            <!-- Actions -->
            <div class="flex gap-4 justify-center flex-wrap">
                <a href="{{ route('shop.index') }}" class="px-8 py-3 border-2 border-blue-500 text-blue-600 rounded-lg font-bold hover:border-blue-600">
                    Continue Shopping
                </a>
                <a href="{{ route('orders.my') }}" class="px-8 py-3 border-2 border-yellow-500 text-yellow-600 rounded-lg font-bold hover:border-yellow-600">
                    View All Orders
                </a>
                <a href="{{ route('dashboard') }}" class="px-8 py-3 bg-gradient-to-r from-yellow-500 to-orange-500 text-white rounded-lg font-bold hover:shadow-lg transition-all">
                    Back to Dashboard
                </a>
            </div>

            <!-- Message -->
            <div class="mt-12 text-center p-8 bg-gradient-to-r from-yellow-50 to-orange-50 rounded-2xl border border-yellow-200">
                <p class="text-gray-700 text-lg mb-2">🎮 Your premium gaming equipment is being carefully packed and will ship shortly</p>
                <p class="text-gray-600">You'll receive tracking updates via email shortly</p>
            </div>
        </div>
    </div>
</x-app-layout>
