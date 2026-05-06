<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}" dir="rtl">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>{{ $title ?? config('app.name') }}</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>

<body class="bg-[#f8f9fc]">
    @php
        $isDashboard = request()->is([
            'overview-dashboard',
            'products-dashboard',
            'category-dashboard',
            'orders-dashboard',
            'users-dashboard',
        ]);
    @endphp

    @if (!$isDashboard)
        <nav class="bg-white border-b border-gray-100 sticky top-0 z-50">
            <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
                <div class="flex justify-between items-center h-20">

                    <!-- Logo-->
                    <div class="flex items-center gap-2">
                        <span class="text-xl font-bold">AutoZone</span>
                        <div
                            class="bg-[#0066ff] text-white w-8 h-8 flex items-center justify-center rounded-lg font-bold text-lg">
                            A
                        </div>
                    </div>

                    <!-- Links-->
                    <div class="hidden md:flex items-center gap-8">
                        <a wire:navigate href="{{ route('landing') }}"
                            class="font-semibold transition {{ request()->routeIs('landing') ? 'text-[#0066ff]' : 'text-gray-500 hover:text-[#0066ff]' }}">
                            الرئيسية
                        </a>
                        <a wire:navigate href="{{ route('categories') }}"
                            class="transition {{ request()->routeIs('categories') ? 'text-[#0066ff]' : 'text-gray-500 hover:text-[#0066ff]' }}">
                            الفئات
                        </a>
                        <a wire:navigate href="{{ route('products') }}"
                            class="transition {{ request()->routeIs('products') ? 'text-[#0066ff]' : 'text-gray-500 hover:text-[#0066ff]' }}">
                            المنتجات
                        </a>
                    </div>

                    <div class="flex items-center gap-4">
                        @auth
                            @if (!auth()->user()->isAdmin())
                                <a wire:navigate href="{{ route('cart') }}" class="relative group">
                                    <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24"
                                        stroke-width="1.5" stroke="currentColor"
                                        class="w-6 h-6 text-gray-600 cursor-pointer group-hover:text-[#0066ff] transition">
                                        <path stroke-linecap="round" stroke-linejoin="round"
                                            d="M2.25 3h1.386c.51 0 .955.343 1.087.835l.383 1.437M7.5 14.25a3 3 0 0 0-3 3h15.75m-12.75-3h11.218c1.121-2.3 2.1-4.684 2.924-7.138a60.114 60.114 0 0 0-16.536-1.84M7.5 14.25 5.106 5.272M6 20.25a.75.75 0 1 1-1.5 0 .75.75 0 0 1 1.5 0Zm12.75 0a.75.75 0 1 1-1.5 0 .75.75 0 0 1 1.5 0Z" />
                                    </svg>
                                </a>
                            @endif

                            @if (auth()->user()->isAdmin())
                                <a wire:navigate href="{{ route('overview-dashboard') }}"
                                    class="bg-[#0066ff] text-white px-6 py-2 rounded-lg font-semibold hover:bg-blue-700 transition shadow-md">
                                    لوحة التحكم
                                </a>
                            @endif

                            <form method="POST" action="{{ route('logout') }}" class="inline">
                                @csrf
                                <button type="submit"
                                    class="text-gray-500 hover:text-red-500 font-semibold transition text-sm cursor-pointer">
                                    خروج
                                </button>
                            </form>
                        @else

                            <a wire:navigate href="{{ route('cart') }}">
                                <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24"
                                    stroke-width="1.5" stroke="currentColor"
                                    class="w-6 h-6 text-gray-600 cursor-pointer hover:text-[#0066ff]">
                                    <path stroke-linecap="round" stroke-linejoin="round"
                                        d="M2.25 3h1.386c.51 0 .955.343 1.087.835l.383 1.437M7.5 14.25a3 3 0 0 0-3 3h15.75m-12.75-3h11.218c1.121-2.3 2.1-4.684 2.924-7.138a60.114 60.114 0 0 0-16.536-1.84M7.5 14.25 5.106 5.272M6 20.25a.75.75 0 1 1-1.5 0 .75.75 0 0 1 1.5 0Zm12.75 0a.75.75 0 1 1-1.5 0 .75.75 0 0 1 1.5 0Z" />
                                </svg>
                            </a>

                            <a wire:navigate href="{{ route('login') }}"
                                class="bg-[#0066ff] text-white px-6 py-2 rounded-lg font-semibold hover:bg-blue-700 transition shadow-md">
                                دخول
                            </a>
                        @endauth
                    </div>
                </div>
            </div>
        </nav>
    @else

    <nav class="bg-white border-b border-gray-100 sticky top-0 z-50">
            <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
                <div class="flex justify-between items-center h-20">
                    <div class="flex items-center gap-2">
                        <span class="text-xl font-medium">AutoZone
                            <span class="text-lg font-normal text-gray-400">/ لوحة التحكم</span>
                        </span>
                    </div>
                    <div class="flex items-center gap-6">
                        <a wire:navigate href="{{ route('landing') }}"
                            class="text-gray-500 hover:text-gray-800 flex items-center gap-2 text-sm font-bold transition">
                            <span>←</span> عودة للمتجر
                        </a>
                        <form method="POST" action="{{ route('logout') }}">
                            @csrf
                            <button type="submit"
                                class="text-gray-400 hover:text-red-500 text-sm font-bold transition cursor-pointer">
                                خروج
                            </button>
                        </form>
                    </div>
                </div>
            </div>
        </nav>
    @endif

    <main>
        {{ $slot }}
    </main>

    @if (!$isDashboard)
        <footer class="bg-white pt-16 pb-8 border-t border-gray-100">
            <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
                <div class="grid grid-cols-1 md:grid-cols-3 gap-12 text-right">
                    <div class="space-y-4">
                        <div class="flex items-center gap-2">
                            <span class="text-xl font-bold">AutoZone</span>
                            <div
                                class="bg-[#0066ff] text-white w-7 h-7 flex items-center justify-center rounded-md font-bold">
                                A
                            </div>
                        </div>
                        <p class="text-gray-400 text-sm leading-relaxed">
                            متجرك الأول لإكسسوارات السيارات الأصلية بأفضل الأسعار وبجودة مضمونة.
                        </p>
                    </div>

                    <div>
                        <h4 class="font-bold text-gray-900 mb-6">روابط سريعة</h4>
                        <ul class="space-y-3 text-gray-500 text-sm font-medium">
                            <li><a wire:navigate href="{{ route('categories') }}"
                                    class="hover:text-[#0066ff] transition">الفئات</a></li>
                            <li><a wire:navigate href="{{ route('products') }}"
                                    class="hover:text-[#0066ff] transition">المنتجات</a></li>
                        </ul>
                    </div>

                    <div>
                        <h4 class="font-bold text-gray-900 mb-6">تواصل معنا</h4>
                        <ul class="space-y-3 text-gray-500 text-sm font-medium">
                            <li dir="ltr" class="hover:text-gray-800 transition">autozone@gmail.com</li>
                            <li dir="ltr" class="hover:text-gray-800 transition">+20 109 006 1293</li>
                        </ul>
                    </div>
                </div>

                <div class="mt-12 pt-8 text-center text-gray-400 text-xs border-t border-gray-50">
                    © {{ date('Y') }} AutoZone. جميع الحقوق محفوظة.
                </div>
            </div>
        </footer>
    @endif

</body>

</html>
