@extends('layouts.app')
@section('title', 'My Profile')

@section('content')
<section class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-12 my-40">
  <div class="mb-10">
    <h1 class="text-4xl font-bold tracking-tight text-stone-900">My Profile</h1>
    <p class="text-stone-600 mt-2">Manage your account and view order history</p>
  </div>

  <div class="grid grid-cols-1 lg:grid-cols-12 gap-10">
    
    <div class="lg:col-span-4">
      <div class="bg-white rounded-3xl shadow-sm border border-stone-100 p-8 sticky top-8">
        <div class="flex items-center gap-4 mb-8">
          <div class="w-20 h-20 bg-amber-100 text-amber-600 rounded-2xl flex items-center justify-center text-3xl font-semibold">
            {{ strtoupper(substr(Auth::user()->name ?? 'U', 0, 1)) }}
          </div>
          <div>
            <h2 class="text-2xl font-semibold">{{ Auth::user()->name }}</h2>
            <p class="text-stone-500">{{ Auth::user()->email }}</p>
          </div>
        </div>

        <div class="space-y-6">
          <div>
            <p class="text-xs font-medium uppercase tracking-widest text-stone-500 mb-1">Phone Number</p>
            <p class="text-stone-700">{{ Auth::user()->phone_number ?? 'Not provided' }}</p>
          </div>
          
          <div>
            <p class="text-xs font-medium uppercase tracking-widest text-stone-500 mb-1">Address</p>
            <p class="text-stone-700 leading-relaxed">
              {{ Auth::user()->address ?? 'No address saved yet' }}
            </p>
          </div>

          <div>
            <p class="text-xs font-medium uppercase tracking-widest text-stone-500 mb-1">Member Since</p>
            <p class="text-stone-700">{{ Auth::user()->created_at->format('F Y') }}</p>
          </div>
        </div>

      </div>
    </div>

    <div class="lg:col-span-8">
      <div class="bg-white rounded-3xl shadow-sm border border-stone-100 overflow-hidden">
        <div class="px-8 py-6 border-b border-stone-100 flex justify-between items-center bg-stone-50">
          <h3 class="text-xl font-semibold">Order History</h3>
          <span class="text-sm text-stone-500">{{ $orderItems->count() ?? 0 }} items</span>
        </div>

        @if($orderItems->isEmpty())
          <div class="p-16 text-center">
            <div class="mx-auto w-16 h-16 bg-stone-100 rounded-full flex items-center justify-center mb-4">
              <i class="fa-solid fa-bag-shopping text-3xl text-stone-400"></i>
            </div>
            <p class="text-stone-600">No orders found</p>
            <a href="{{ route('user.shop') }}" class="mt-4 inline-block text-amber-600 hover:text-amber-700 font-medium">
              Start Shopping →
            </a>
          </div>
        @else
          <div class="divide-y divide-stone-100">
            @foreach($orderItems as $item)
              <div class="p-8 hover:bg-stone-50 transition">
                <div class="flex justify-between items-start mb-6">
                  <div>
                    <p class="font-medium">
                      Order #{{ $item->order_id ? str_pad($item->order_id, 8, '0', STR_PAD_LEFT) : 'N/A' }}
                    </p>
                    <p class="text-sm text-stone-500">
                      {{ $item->created_at?->format('d M, Y • h:i A') ?? 'Date not available' }}
                    </p>
                  </div>
                  
                  <div class="text-right">
                    @php
                      $status = optional($item->order)->status ?? 'pending';
                    @endphp
                    <span class="inline-block px-4 py-1.5 text-xs font-medium rounded-2xl
                      @if($status == 'delivered') bg-green-100 text-green-700
                      @elseif($status == 'shipped') bg-blue-100 text-blue-700
                      @elseif($status == 'pending') bg-amber-100 text-amber-700
                      @else bg-stone-100 text-stone-600 @endif">
                      {{ ucfirst($status) }}
                    </span>
                  </div>
                </div>

                <div class="flex gap-6">
                  <div class="w-20 h-20 bg-stone-100 rounded-2xl overflow-hidden flex-shrink-0">
                    @if($item->cloth && $item->cloth->image)
                      <img src="{{ asset('uploads/clothes/' . $item->cloth->image) }}" 
                           alt="{{ $item->cloth->name }}" class="w-full h-full object-cover">
                    @else
                      <div class="w-full h-full flex items-center justify-center text-stone-400">
                        <i class="fa-solid fa-shirt text-2xl"></i>
                      </div>
                    @endif
                  </div>

                  <!-- Product Info -->
                  <div class="flex-1">
                    <p class="font-semibold text-lg">{{ optional($item->cloth)->name ?? 'Unknown Product' }}</p>
                    <div class="flex items-center gap-6 text-sm text-stone-600 mt-2">
                      <p>Size: <span class="font-medium">{{ $item->size }}</span></p>
                      <p>Price: <span class="font-medium">Rs.{{ number_format($item->price, 2) }}</span></p>
                    </div>
                  </div>

                  <div class="text-right">
                    <p class="text-xs text-stone-500">Total</p>
                    <p class="text-xl font-semibold">Rs.{{ number_format($item->price, 2) }}</p>
                  </div>
                </div>

                <div class="mt-6 pt-6 border-t border-stone-100 flex justify-end">
                  {{-- <a href="{{ route('order.details', $item->order_id) }}" 
                     class="text-amber-600 hover:text-amber-700 text-sm font-medium flex items-center gap-2">
                    View Full Order 
                    <i class="fa-solid fa-arrow-right text-xs"></i>
                  </a> --}}
                </div>
              </div>
            @endforeach
          </div>
        @endif
      </div>
    </div>
  </div>
</section>
@endsection