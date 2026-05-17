@extends('layouts.app')

@section('content')
<div x-data="posApp()" class="min-h-screen flex flex-col lg:flex-row bg-gradient-to-br from-indigo-50 via-purple-50 to-pink-50">

    <!-- ================= LEFT : PRODUCTS ================= -->
    <div class="flex-1 p-6 overflow-y-auto">

        <!-- Header -->
        <div class="mb-6">
            <h1 class="text-3xl font-bold text-indigo-900 flex items-center gap-2">
                <i class="bi bi-shop"></i> Point of Sale
            </h1>
            <p class="text-sm text-indigo-600">
                {{ now()->format('l, d F Y · g:i A') }}
            </p>
        </div>

        <!-- Barcode Scan -->
        <form method="POST" action="{{ route('pos.scan') }}" @submit.prevent="submitBarcode($event)" class="mb-6">
            @csrf
            <div class="relative">
                <i class="bi bi-upc-scan absolute left-4 top-1/2 -translate-y-1/2 text-indigo-500 text-xl"></i>
                <input
                    type="text"
                    name="barcode"
                    x-ref="barcode"
                    autofocus
                    placeholder="Scan barcode..."
                    class="w-full pl-12 pr-4 py-3 rounded-xl border focus:ring-2 focus:ring-indigo-300">
            </div>
        </form>

        <!-- Products Grid -->
        <div class="grid grid-cols-2 md:grid-cols-3 lg:grid-cols-4 gap-4">
            @foreach($products as $product)
                <form method="POST" action="{{ route('pos.add') }}">
                    @csrf
                    <input type="hidden" name="product_id" value="{{ $product->id }}">

                    <button type="submit"
                        {{ $product->stock_qty <= 0 ? 'disabled' : '' }}
                        class="w-full h-52 rounded-2xl border p-3 flex flex-col items-center justify-between
                               transition-all duration-200
                               {{ $product->stock_qty <= 0
                                   ? 'bg-gray-200 opacity-40 cursor-not-allowed'
                                   : 'bg-white hover:shadow-xl hover:border-indigo-400 hover:scale-[1.02]' }}">

                        <div class="h-20 flex items-center justify-center">
                            @if($product->image)
                                <img src="{{ asset('storage/'.$product->image) }}"
                                     class="h-16 object-contain"
                                     alt="{{ $product->name }}">
                            @else
                                <i class="bi bi-box-seam text-4xl text-gray-400"></i>
                            @endif
                        </div>

                        <div class="text-sm font-semibold text-indigo-900 text-center">
                            {{ $product->name }}
                        </div>

                        <div class="text-indigo-600 font-bold">
                            ${{ number_format($product->sell_price,2) }}
                        </div>

                        <div class="text-xs text-gray-500">
                            Stock: {{ $product->stock_qty }}
                        </div>
                    </button>
                </form>
            @endforeach
        </div>
    </div>

    <!-- ================= RIGHT : CART ================= -->
    <div class="w-full lg:w-[420px] bg-white shadow-2xl flex flex-col sticky top-0 h-screen">

        <!-- Cart Header -->
        <div class="bg-gradient-to-r from-indigo-600 to-purple-600 text-white px-6 py-5">
            <div class="flex justify-between items-center">
                <div>
                    <h2 class="text-2xl font-bold flex items-center gap-2">
                        <i class="bi bi-cart3"></i> Cart
                    </h2>
                    <p class="text-sm" x-text="cartCount + ' items'"></p>
                </div>

                <form method="GET" action="{{ route('pos.create') }}">
                    <input type="hidden" name="clear_cart" value="1">
                    <button class="text-xs underline">Clear</button>
                </form>
            </div>
        </div>

        <!-- Cart Items -->
        <div class="flex-1 overflow-y-auto p-4 space-y-3">
            @if(empty(session('cart')))
                <div class="text-center text-gray-400 mt-10">
                    Cart is empty
                </div>
            @endif

            @foreach(session('cart', []) as $id => $item)
                <div class="flex justify-between items-center border rounded-xl p-3">
                    <div>
                        <div class="font-semibold text-indigo-900">
                            {{ $item['name'] }}
                        </div>
                        <div class="text-xs text-gray-500">
                            ${{ number_format($item['price'],2) }} × {{ $item['qty'] }}
                        </div>
                    </div>

                    <div class="flex items-center gap-2">
                        <form method="POST" action="{{ route('pos.qty.decrease',$id) }}">
                            @csrf
                            <button class="w-8 h-8 rounded-full bg-red-500 text-white">
                                <i class="bi bi-dash-lg"></i>
                            </button>
                        </form>

                        <span class="font-bold">{{ $item['qty'] }}</span>

                        <form method="POST" action="{{ route('pos.qty.increase',$id) }}">
                            @csrf
                            <button class="w-8 h-8 rounded-full bg-green-500 text-white">
                                <i class="bi bi-plus-lg"></i>
                            </button>
                        </form>
                    </div>

                    <div class="font-bold text-indigo-700">
                        ${{ number_format($item['price'] * $item['qty'],2) }}
                    </div>
                </div>
            @endforeach
        </div>

        <!-- Footer / Checkout -->
        <form method="POST" action="{{ route('pos.checkout') }}" class="border-t p-5 space-y-4">
            @csrf

            <!-- Totals -->
            <div class="bg-indigo-50 rounded-xl p-4">
                <div class="flex justify-between text-sm">
                    <span>Subtotal</span>
                    <span x-text="'$' + total.toFixed(2)"></span>
                </div>
                <div class="flex justify-between font-bold text-lg border-t pt-2">
                    <span>Total</span>
                    <span x-text="'$' + total.toFixed(2)"></span>
                </div>
            </div>

            <!-- Payment -->
            <input type="hidden" name="payment_type" x-model="paymentType">

            <div class="grid grid-cols-3 gap-2">
                <button type="button" @click="paymentType='cash'"
                        :class="paymentType==='cash' ? 'bg-green-500 text-white' : 'border'"
                        class="py-3 rounded-xl font-bold">💵 Cash</button>
                <button type="button" @click="paymentType='qr'"
                        :class="paymentType==='qr' ? 'bg-purple-500 text-white' : 'border'"
                        class="py-3 rounded-xl font-bold">📱 QR</button>
                <button type="button" @click="paymentType='aba'"
                        :class="paymentType==='aba' ? 'bg-blue-500 text-white' : 'border'"
                        class="py-3 rounded-xl font-bold">🏦 ABA</button>
            </div>

            <!-- Cash Input -->
            <div x-show="paymentType === 'cash'" class="space-y-2">
                <input type="number"
                       name="paid_amount"
                       x-model.number="paid"
                       placeholder="Cash received"
                       class="w-full border rounded-lg px-3 py-2">
                <div class="text-right text-sm">
                    Change:
                    <span class="font-bold text-green-600" x-text="'$' + change.toFixed(2)"></span>
                </div>
            </div>

            <!-- Submit -->
            <button type="submit"
                    :disabled="cartCount === 0 || (paymentType==='cash' && paid < total)"
                    class="w-full py-4 rounded-xl bg-gradient-to-r from-indigo-600 to-purple-600
                           text-white font-bold text-lg disabled:opacity-50">
                ✔ Complete Sale
            </button>
        </form>
    </div>
</div>
@if (session('open_customer'))
<script>
(function () {
    const saleId = {{ session('open_customer') }};

    // Try to open on second screen
    const dualScreenLeft = window.screenLeft ?? window.screenX;
    const dualScreenTop  = window.screenTop ?? window.screenY;

    const width  = window.screen.availWidth;
    const height = window.screen.availHeight;

    // move window to right (2nd monitor)
    const left = width;

    const features = `
        width=1200,
        height=800,
        left=${left},
        top=${dualScreenTop}
    `;

    window.open(
        `/pos/customer/${saleId}`,
        'customer_display',
        features
    );
})();
</script>
@endif

<script src="https://cdn.jsdelivr.net/npm/alpinejs@3.x.x/dist/cdn.min.js" defer></script>
<script>
function posApp() {
    return {
        cart: @json(session('cart', [])),
        paymentType: 'cash',
        paid: 0,

        get cartCount() {
            return Object.values(this.cart).reduce((s,i)=>s+i.qty,0);
        },
        get total() {
            return Object.values(this.cart).reduce((s,i)=>s+(i.price*i.qty),0);
        },
        get change() {
            return Math.max(this.paid - this.total, 0);
        },
        submitBarcode(e) {
            if (this.$refs.barcode.value.trim() !== '') {
                e.target.submit();
            }
        }
    }
}
</script>
@endsection