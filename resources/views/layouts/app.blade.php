<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width,initial-scale=1.0" />
  <title>Modern Threads | @yield('title')</title>
        @if (file_exists(public_path('build/manifest.json')) || file_exists(public_path('hot')))
            @vite(['resources/css/app.css', 'resources/js/app.js'])
        @endif
  <style>
    * { font-family: "Inter", system-ui, sans-serif; }
    
    .toast {
      animation: slideIn 0.3s ease forwards;
    }
    @keyframes slideIn {
      from { transform: translateX(120%); opacity: 0; }
      to { transform: translateX(0); opacity: 1; }
    }
  </style>
</head>
<body class="bg-white text-stone-900 antialiased">

<nav class="fixed top-0 inset-x-0 z-50 bg-white/95 backdrop-blur-md border-b border-stone-200">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="flex items-center justify-between h-16 lg:h-20">
            
            <a href="{{ route('user.home') }}" class="text-xl lg:text-2xl font-bold tracking-tight text-stone-900">
                MODERN<span class="text-amber-600">THREADS</span>
            </a>

            <div class="hidden md:flex items-center gap-8 text-sm font-medium text-stone-600">
                <a href="{{ route('user.home') }}" class="hover:text-stone-900 transition-colors">Home</a>
                <a href="{{ route('user.shop') }}" class="hover:text-stone-900 transition-colors">Shop</a>
                <a href="{{ route('user.about') }}" class="hover:text-stone-900 transition-colors">About</a>
                <a href="{{ route('user.contact') }}" class="hover:text-stone-900 transition-colors">Contact</a>
            </div>

            <div class="flex items-center gap-5">
                
                <a href="{{ route('user.cart') }}" class="relative p-2 text-stone-600 hover:text-stone-900 transition-colors ">
                    <i class="fa-solid fa-cart-shopping text-xl"></i>
                    Cart
                </a>

                @auth
                <div class="relative">
                    <button onclick="toggleUserMenu()" 
                            class="flex items-center gap-2 text-stone-700 hover:text-stone-900 transition-colors focus:outline-none">
                        <span class="font-medium">{{ Auth::user()->name }}</span>
                        <i class="fa-solid fa-chevron-down text-xs"></i>
                    </button>

                    <ul id="userMenu" 
                        class="hidden absolute right-0 mt-2 w-48 bg-white rounded-2xl shadow-lg border border-stone-100 py-2 text-sm z-50">
                        <li>
                            <a href="{{ route('user.profile') }}" 
                               class="block px-5 py-3 hover:bg-stone-50 transition-colors">
                                Profile
                            </a>
                        </li>
                        <li>
                            <a href="{{ route('user.orders') }}" 
                               class="block px-5 py-3 hover:bg-stone-50 transition-colors">
                                 My Orders
                            </a>
                        </li>
                        <li class="border-t border-stone-100 mt-1 pt-1">
                            <a href="{{ route('user.logout') }}" 
                               class="block px-5 py-3 text-red-600 hover:bg-red-50 transition-colors">
                                ← Logout
                            </a>
                        </li>
                    </ul>
                </div>
                @else
                    <a href="{{ route('user.loginpage') }}" 
                       class="text-sm font-medium text-stone-700 hover:text-stone-900">
                        Login
                    </a>
                @endauth

            </div>
        </div>
    </div>
</nav>

  
  <div id="toast-container" class="fixed bottom-6 right-6 z-[100] flex flex-col gap-3"></div>

  @yield('content')

  <footer class="bg-stone-900 text-stone-300 mt-20">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-12 sm:py-16">
      <div class="grid grid-cols-2 md:grid-cols-4 gap-8 lg:gap-12">
      </div>
      <div class="mt-12 pt-8 border-t border-stone-800 text-center text-sm text-stone-500">
        <p>&copy; 2026 Modern Threads. All rights reserved.</p>
      </div>
    </div>
  </footer>

  @stack('scripts')

  <script>
    function toggleUserMenu() {
        const menu = document.getElementById('userMenu');
        menu.classList.toggle('hidden');
    }
    document.addEventListener('click', function(event) {
        const menu = document.getElementById('userMenu');
        const button = event.target.closest('button');
        if (!event.target.closest('#userMenu') && !button) {
            menu.classList.add('hidden');
        }
    });
    function showToast(message, type = 'success') {
      const container = document.getElementById('toast-container');
      
      const toast = document.createElement('div');
      toast.className = `toast flex items-center gap-3 px-5 py-4 rounded-2xl shadow-xl min-w-[280px] text-sm font-medium`;

      if (type === 'success') {
        toast.innerHTML = `
          <div class="w-8 h-8 bg-green-100 text-green-600 rounded-xl flex items-center justify-center">
            <i class="fa-solid fa-check"></i>
          </div>
          <div class="flex-1 text-stone-800">${message}</div>
        `;
        toast.style.backgroundColor = '#f0fdf4';
        toast.style.border = '1px solid #86efac';
      } else {
        toast.innerHTML = `
          <div class="w-8 h-8 bg-red-100 text-red-600 rounded-xl flex items-center justify-center">
            <i class="fa-solid fa-xmark"></i>
          </div>
          <div class="flex-1 text-stone-800">${message}</div>
        `;
        toast.style.backgroundColor = '#fef2f2';
        toast.style.border = '1px solid #fda4af';
      }

      container.appendChild(toast);

      setTimeout(() => {
        toast.style.transition = 'all 0.3s ease';
        toast.style.opacity = '0';
        toast.style.transform = 'translateY(20px)';
        setTimeout(() => toast.remove(), 300);
      }, 4000);
    }

    window.addEventListener('load', () => {
      @if(session('success'))
        showToast("{{ session('success') }}", 'success');
      @endif

      @if(session('error'))
        showToast("{{ session('error') }}", 'error');
      @endif

      @if($errors->any())
        @foreach($errors->all() as $error)
          showToast("{{ $error }}", 'error');
        @endforeach
      @endif
    });
  </script>
</body>
</html>