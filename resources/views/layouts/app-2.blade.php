<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width,initial-scale=1.0" />
  <title>Admin Panel | @yield('title')</title>
  
  @if (file_exists(public_path('build/manifest.json')) || file_exists(public_path('hot')))
    @vite(['resources/css/app.css', 'resources/js/app.js'])
  @endif

  <style>
    * {
      font-family: "Inter", system-ui, sans-serif;
    }
    .toast {
      animation: slideIn 0.3s ease forwards;
    }
    @keyframes slideIn {
      from { transform: translateX(120%); opacity: 0; }
      to { transform: translateX(0); opacity: 1; }
    }
  </style>
</head>
<body class="bg-gray-50 text-gray-900 antialiased">

  <div class="flex h-screen overflow-hidden">
    
    <nav class="w-64 bg-white border-r border-gray-200 flex flex-col h-full">
      <div class="p-6 border-b border-gray-200">
        <a href="" class="flex items-center gap-2 text-2xl font-bold tracking-tight text-gray-900">
          Modern Threads<span class="text-rose-600">IFY</span>
        </a>
        <p class="text-xs text-gray-500 mt-1">Admin Dashboard</p>
      </div>

      <div class="flex-1 overflow-y-auto p-4 space-y-1">
        <a href="{{ route('admin.dashboard') }}" class="flex items-center gap-3 px-4 py-3 text-sm font-medium rounded-xl hover:bg-gray-100 transition-colors">
          <svg xmlns="http://www.w3.org/2000/svg" class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 12l2-2m0 0l7-7 7 7M5 10v10a1 1 0 001 1v-5m10-10l2 2m-2-2v10a1 1 0 01-1 1v-5m-6 0a1 1 0 001-1v5" />
          </svg>
          Dashboard
        </a>

        <a href="{{ route('admin.products') }}" class="flex items-center gap-3 px-4 py-3 text-sm font-medium rounded-xl hover:bg-gray-100 transition-colors">
          <svg xmlns="http://www.w3.org/2000/svg" class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M20 7l-8-4-8 4m16 0l-8 4m8-4v10l-8 4m0-10L4 7m8 4v10M4 7v10l8 4" />
          </svg>
          Products
        </a>



        <a href="" class="flex items-center gap-3 px-4 py-3 text-sm font-medium rounded-xl hover:bg-gray-100 transition-colors">
          <svg xmlns="http://www.w3.org/2000/svg" class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 11V7a4 4 0 00-8 0v4M5 9h14l1 12H4L5 9z" />
          </svg>
          Orders
        </a>

      </div>

      <div class="p-4 border-t border-gray-200">
        <a href="{{ route('admin.logout') }}"  
           class="flex items-center gap-3 px-4 py-3 text-sm font-medium text-red-600 hover:bg-red-50 rounded-xl transition-colors">
          <svg xmlns="http://www.w3.org/2000/svg" class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 16l4-4m0 0l-4-4m4 4V7V4" />
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M7 8V4a2 2 0 012-2 2 2 0 01-2-2 2 2 0 01-2 2v4M3 12h18" />
          </svg>
          Logout
        </a>
      </div>
    </nav>

    <div class="flex-1 flex flex-col overflow-hidden">
      <header class="bg-white border-b border-gray-200 px-8 py-4 flex items-center justify-between">
        <h1 class="text-xl font-semibold text-gray-800">@yield('title')</h1>
        
        <div class="flex items-center gap-6">
          <a href="" class="text-sm font-medium px-5 py-2 hover:bg-gray-100 rounded-xl transition-colors">
            Profile
          </a>
          <div class="w-8 h-8 bg-gray-300 rounded-full flex items-center justify-center text-sm font-medium">
            A
          </div>
        </div>
      </header>

      <main class="flex-1 overflow-auto p-8">
        @yield('content')
      </main>
      <footer class="bg-white border-t border-gray-200 py-4 px-8 text-center text-sm text-gray-500">
        &copy; 2026 Modern Threads Admin. All rights reserved.
      </footer>
    </div>
  </div>

  <div id="toast-container" class="fixed bottom-6 right-6 z-[100] flex flex-col gap-3"></div>

  @stack('scripts')
</body>
</html>