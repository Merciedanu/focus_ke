<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>FOCUS Kenya | Checkout</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700;800&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.7.2/css/all.min.css">
</head>

<body class="bg-gradient-to-br from-slate-900 to-slate-800">
    <div class="container mx-auto px-4 py-8">
        <div class="max-w-4xl mx-auto">
            <div class="flex justify-between items-center mb-6">
                <h1 class="text-3xl font-bold text-white">Checkout</h1>
                <a href="{{ route('products.index') }}" class="text-orange-500 hover:text-orange-400">← Continue Shopping</a>
            </div>

            <div class="grid md:grid-cols-2 gap-6">
                <!-- Cart Items -->
                <div class="bg-gray-800 rounded-lg p-6">
                    <h2 class="text-xl font-bold text-white mb-4">Order Summary</h2>
                    @foreach($cart as $item)
                    <div class="flex justify-between py-2 border-b border-gray-700">
                        <div>
                            <p class="text-white">{{ $item['name'] }}</p>
                            <p class="text-gray-400 text-sm">Qty: {{ $item['quantity'] }}</p>
                        </div>
                        <p class="text-orange-500">KES {{ number_format($item['price'] * $item['quantity'], 2) }}</p>
                    </div>
                    @endforeach
                    <div class="mt-4 pt-4 border-t border-gray-700">
                        <div class="flex justify-between text-white font-bold">
                            <span>Total</span>
                            <span class="text-orange-500">KES {{ number_format($cartTotal, 2) }}</span>
                        </div>
                    </div>
                </div>

                <!-- Checkout Form -->
                <div class="bg-gray-800 rounded-lg p-6">
                    <h2 class="text-xl font-bold text-white mb-4">Payment Details</h2>
                    <form action="{{ route('student.checkout.process') }}" method="POST">
                        @csrf
                        <div class="mb-4">
                            <label class="block text-gray-300 mb-2">Payment Method</label>
                            <select name="payment_method" class="w-full p-3 rounded-lg bg-gray-700 text-white border border-gray-600">
                                <option value="mpesa">M-Pesa</option>
                                <option value="cash">Cash on Pickup</option>
                            </select>
                        </div>
                        <div class="mb-4">
                            <label class="block text-gray-300 mb-2">M-Pesa Number (if M-Pesa)</label>
                            <input type="tel" name="phone" placeholder="0712345678" class="w-full p-3 rounded-lg bg-gray-700 text-white border border-gray-600">
                        </div>
                        <button type="submit" class="w-full bg-orange-500 hover:bg-orange-600 text-white py-3 rounded-lg font-semibold transition">
                            Place Order
                        </button>
                    </form>
                </div>
            </div>
        </div>
    </div>
</body>

</html>