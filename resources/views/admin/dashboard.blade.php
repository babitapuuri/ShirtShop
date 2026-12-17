@extends('layouts.app-2')  <!-- Your admin layout from previous messages -->

@section('title', 'Dashboard')

@section('content')
<div class="space-y-8">

  <div>
    <h1 class="text-3xl font-bold text-gray-900">Dashboard</h1>
    <p class="text-gray-600 mt-1">Welcome back! Here's what's happening today.</p>
  </div>

  <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-6">
    
    <div class="bg-white rounded-2xl shadow-sm p-6 border border-gray-100">
      <div class="flex items-center justify-between">
        <div>
          <p class="text-sm text-gray-500">Total Users</p>
          <p class="text-3xl font-bold text-gray-900 mt-2">{{ number_format($totalUsers) }}</p>
        </div>
      </div>
      <p class="text-sm text-emerald-600 mt-4">↑ 12% from last month</p>
    </div>

    <div class="bg-white rounded-2xl shadow-sm p-6 border border-gray-100">
      <div class="flex items-center justify-between">
        <div>
          <p class="text-sm text-gray-500">Total Orders</p>
          <p class="text-3xl font-bold text-gray-900 mt-2">{{ number_format($totalOrders) }}</p>
        </div>
      </div>
      <p class="text-sm text-emerald-600 mt-4">↑ 8% from last month</p>
    </div>

    <div class="bg-white rounded-2xl shadow-sm p-6 border border-gray-100">
      <div class="flex items-center justify-between">
        <div>
          <p class="text-sm text-gray-500">Total Products</p>
          <p class="text-3xl font-bold text-gray-900 mt-2">{{ number_format($totalProducts) }}</p>
        </div>
      </div>
      <p class="text-sm text-gray-500 mt-4">Across {{ $totalCategories }} categories</p>
    </div>

    <div class="bg-white rounded-2xl shadow-sm p-6 border border-gray-100">
      <div class="flex items-center justify-between">
        <div>
          <p class="text-sm text-gray-500">Total Revenue</p>
          <p class="text-3xl font-bold text-gray-900 mt-2">₹{{ number_format($totalRevenue, 2) }}</p>
        </div>
        <div class="w-12 h-12 bg-emerald-100 text-emerald-600 rounded-xl flex items-center justify-center">
          ₹
        </div>
      </div>
      <p class="text-sm text-emerald-600 mt-4">↑ 18% from last month</p>
    </div>
  </div>

  <div class="bg-white rounded-2xl shadow-sm border border-gray-100">
    <div class="px-8 py-5 border-b flex justify-between items-center">
      <h2 class="text-lg font-semibold">Recent Orders</h2>
      <a href="{{ route('admin.orders') }}" class="text-blue-600 hover:text-blue-700 text-sm font-medium">View All →</a>
    </div>

    <div class="overflow-x-auto">
      <table class="w-full">
        <thead>
          <tr class="bg-gray-50 border-b">
            <th class="px-8 py-4 text-left text-sm font-medium text-gray-500">Order ID</th>
            <th class="px-8 py-4 text-left text-sm font-medium text-gray-500">Customer</th>
            <th class="px-8 py-4 text-left text-sm font-medium text-gray-500">Amount</th>
            <th class="px-8 py-4 text-left text-sm font-medium text-gray-500">Date</th>
            <th class="px-8 py-4 text-center text-sm font-medium text-gray-500">Status</th>
          </tr>
        </thead>
        <tbody class="divide-y">
          @foreach($recentOrders as $order)
            @if ($order->transaction_id != '' && $order->transaction_type == "Paid by khalti")
           
            @else
            <tr class="hover:bg-gray-50 transition-colors">
            <td class="px-8 py-5 font-medium">#{{ $order->id }}</td>
            <td class="px-8 py-5">{{ $order->users->name ?? 'N/A' }}</td>
            <td class="px-8 py-5 font-medium">₹{{ number_format($order->price) }}</td>
            <td class="px-8 py-5 text-gray-500">{{ $order->created_at->format('d M, Y') }}</td>
            <td class="px-8 py-5 text-center">
              {{-- <span class="inline-block px-3 py-1 text-xs font-medium rounded-full bg-emerald-100 text-emerald-700">
                Completed
              </span> --}}
            </td>
          </tr>
            @endif
          @endforeach
        </tbody>
      </table>
    </div>
  </div>

</div>
@endsection