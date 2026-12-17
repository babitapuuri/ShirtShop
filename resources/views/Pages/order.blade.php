@extends('layouts.app')  <!-- Your main customer layout -->

@section('title', 'My Orders')

@section('content')
<section class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-12 mt-40">
  <div class="mb-10">
    <h1 class="text-4xl font-bold text-gray-900">My Orders</h1>
    <p class="text-gray-600 mt-2">View and track all your orders</p>
  </div>

  @if($orders->isEmpty())
    <div class="text-center py-20 bg-white rounded-3xl border border-gray-100">
      <div class="mx-auto w-20 h-20 bg-gray-100 rounded-full flex items-center justify-center mb-6">
        📦
      </div>
      <h3 class="text-xl font-medium text-gray-900">No Orders Yet</h3>
      <p class="text-gray-500 mt-2">When you make a purchase, your orders will appear here.</p>
      <a href="{{ route('user.shop') }}" class="mt-6 inline-block bg-amber-600 text-white px-8 py-4 rounded-2xl font-medium hover:bg-amber-700">
        Start Shopping
      </a>
    </div>
  @else
    <div class="space-y-8">
      @foreach($os as $o)
      <div class="bg-white rounded-3xl border border-gray-100 shadow-sm overflow-hidden">
        <!-- Order Header -->
        <div class="px-8 py-5 bg-gray-50 border-b flex flex-wrap justify-between items-center gap-4">
          <div>
            <p class="text-sm text-gray-500">Order ID</p>
            <p class="font-semibold text-lg">#{{ $o->id }}</p>
          </div>
          <div>
            <p class="text-sm text-gray-500">Date</p>
            <p class="font-medium">{{ $o->created_at->format('d M, Y') }}</p>
          </div>
          <div>
            <p class="text-sm text-gray-500">Transaction ID</p>
            <p class="font-medium text-gray-700">{{ $o->transaction_id ?? 'N/A' }}</p>
          </div>
          <div>
            <p class="text-sm text-gray-500">Status</p>
            <span class="inline-flex px-4 py-1.5 text-sm font-medium rounded-2xl 
              @if($o->status === 'completed' || $o->status === 'delivered')
                bg-emerald-100 text-emerald-700
              @elseif($o->status === 'pending')
                bg-amber-100 text-amber-700
              @else
                bg-red-100 text-red-700
              @endif">
              {{ ucfirst($o->status ?? 'Pending') }}
            </span>
          </div>
          {{-- <div class="text-right">
            <p class="text-sm text-gray-500">Total</p>
            <p class="font-bold text-xl">₹{{ number_format($order->price) }}</p>
          </div></span>
          </div>
          <div class="text-right">
            <p class="text-sm text-gray-500">Total</p>
            <p class="font-bold text-xl">₹{{ number_format($order->price) }}</p>
          </div> --}}
        </div>
      </div>
       @foreach ($orders as $order )
         @if($order->order_id == $o->id)
         <div class="flex gap-5 border border-gray-100 rounded-2xl p-4">
              <div class="w-20 h-20 bg-gray-100 rounded-2xl overflow-hidden flex-shrink-0">
                @if($order->cloth && $order->cloth->image)
                  <img src="{{ asset('uploads/clothes/' . $order->cloth->image) }}" 
                       alt="{{ $order->cloth->name }}" 
                       class="w-full h-full object-cover">
                @else
                  <div class="w-full h-full flex items-center justify-center text-gray-400">
                    👕
                  </div>
                @endif
              </div>
              <div class="flex-1 min-w-0">
                <p class="font-medium leading-tight">{{ $order->cloth->name ?? 'Product' }}</p>
                <p class="text-sm text-gray-500 mt-1">Size: <span class="font-medium">{{ $order->size }}</span></p>
                <p class="text-sm text-gray-500">Qty: 1</p>
                <p class="mt-3 font-semibold">₹{{ number_format($order->price, 2) }}</p>
              </div>
            </div>
         @endif
       @endforeach
      @endforeach
    </div>
  @endif
</section>
@endsection