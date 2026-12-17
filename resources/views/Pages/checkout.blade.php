@extends('layouts.app')
@section('title', 'Checkout')
@section('content')
<section class="py-5 my-40 mx-40">
    <div class="container mx-auto">
        <div class="max-w-2xl mx-auto">
            <div class="bg-white rounded-xl shadow-sm border border-gray-200">
                <div class="bg-primary text-white px-6 py-4 rounded-t-xl">
                    <h4 class="mb-0 text-xl font-semibold">Checkout</h4>
                </div>
                <div class="p-6">
                    <h5 class="mb-4 text-lg font-medium">Your Order Summary</h5>
                    <hr class="mb-4">

                    @foreach($cartItems as $item)
                        <div class="flex justify-between items-center mb-4">
                            <div>
                                <strong class="block">{{ $item['name'] }}</strong>
                                <small class="text-gray-500">Size: {{ $item['size'] ?? 'N/A' }}</small>
                            </div>
                            <div class="text-right font-medium">
                                Rs. {{ number_format($item['price'], 2) }}
                            </div>
                        </div>
                    @endforeach

                    <hr class="my-4">

                    <div class="flex justify-between items-center text-lg font-semibold">
                        <span>Total Amount:</span>
                        <span>Rs. {{ number_format(array_sum(array_column($cartItems, 'price')), 2) }}</span>
                    </div>

                    <!-- Pay Button -->
                    <button onclick="openPaymentModal()" 
                            class="mt-6 w-full bg-green-600 hover:bg-green-700 text-white font-medium py-4 rounded-xl flex items-center justify-center gap-2 transition">
                        <i class="fas fa-credit-card"></i>
                        Pay 
                    </button>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- Tailwind Modal -->
<div id="paymentModal" class="hidden fixed inset-0 z-50 flex items-center justify-center bg-black/60">
    <div class="bg-white rounded-2xl shadow-xl max-w-md w-full mx-4 overflow-hidden">
        <!-- Header -->
        <div class="px-6 py-4 border-b flex items-center justify-between">
            <h5 class="text-xl font-semibold">Payment Details</h5>
            <button onclick="closePaymentModal()" 
                    class="text-gray-400 hover:text-gray-600 text-3xl leading-none">&times;</button>
        </div>

        <!-- Body -->
        <div class="p-6">
            <form id="khaltiForm" action="{{ route('checkout.khalti') }}" method="POST">
                @csrf

                <div class="mb-5">
                    <label class="block text-sm font-medium text-gray-700 mb-1">Location <span class="text-red-500">*</span></label>
                    <input type="text" id="location" name="location" 
                           class="w-full px-4 py-3 border border-gray-300 rounded-xl focus:outline-none focus:border-green-500"
                           placeholder="Enter your delivery location" required>
                </div>

                <div class="mb-5">
                    <label class="block text-sm font-medium text-gray-700 mb-1">Transaction Type <span class="text-red-500">*</span></label>
                    <select id="transaction_type" name="transaction_type" required
                            class="w-full px-4 py-3 border border-gray-300 rounded-xl focus:outline-none focus:border-green-500">
                        <option value="">Select Transaction Type</option>
                        <option value="cash on delivery">Cash on Delivery</option>
                        <option value="Paid by khalti">Khalti</option>
                    </select>
                </div>
            </form>
        </div>

        <!-- Footer -->
        <div class="px-6 py-4 border-t bg-gray-50 flex gap-3">
            <button onclick="closePaymentModal()" 
                    class="flex-1 py-3 text-gray-700 font-medium border border-gray-300 rounded-xl hover:bg-gray-100 transition">
                Cancel
            </button>
            <button onclick="submitKhaltiForm()" 
                    class="flex-1 py-3 bg-green-600 hover:bg-green-700 text-white font-medium rounded-xl transition">
                Proceed to Pay
            </button>
        </div>
    </div>
</div>
@endsection

@push('scripts')
<script>
    function openPaymentModal() {
        document.getElementById('paymentModal').classList.remove('hidden');
        document.getElementById('paymentModal').classList.add('flex');
    }

    function closePaymentModal() {
        document.getElementById('paymentModal').classList.add('hidden');
        document.getElementById('paymentModal').classList.remove('flex');
    }

    function submitKhaltiForm() {
        const form = document.getElementById('khaltiForm');
        if (form.checkValidity()) {
            form.submit();
        } else {
            form.reportValidity();
        }
    }

    // Close modal when clicking outside
    document.getElementById('paymentModal').addEventListener('click', function(e) {
        if (e.target === this) {
            closePaymentModal();
        }
    });
</script>
@endpush