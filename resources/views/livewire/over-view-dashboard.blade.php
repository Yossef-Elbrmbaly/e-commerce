<div class="p-4 md:p-8" dir="rtl">
    <div class="max-w-[1440px] mx-auto flex flex-col lg:flex-row-reverse gap-8">

        <div class="flex-1 order-2 lg:order-1">

            <div class="flex justify-between items-start mb-8">
                <div class="text-right">
                    <h1 class="text-4xl font-extrabold text-gray-900">نظرة عامة</h1>
                    <p class="text-gray-400 font-medium">ملخص أداء المتجر</p>
                </div>
            </div>

            <div class="space-y-6">

                <div class="w-full bg-[#007bff] rounded-[2rem] p-12 text-white flex flex-col items-end relative overflow-hidden shadow-xl shadow-blue-100">

                    <div class="absolute -left-10 -top-10 w-48 h-48 bg-white/5 rounded-full"></div>
                    <div class="absolute -left-4 bottom-4 w-28 h-28 bg-white/5 rounded-full"></div>

                    <div class="flex items-center gap-2 mb-2 opacity-90 font-bold">
                        <span>📈</span> إجمالي الإيرادات
                    </div>
                    <h2 class="text-5xl font-black">
                        {{ number_format($totalRevenue, 2) }} ج.م
                    </h2>
                    <p class="text-white/60 text-xs mt-2 font-medium">من الطلبات المكتملة والمشحونة</p>
                </div>

                <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-4">

                    <a wire:navigate href="{{ route('products-dashboard') }}"
                        class="bg-white p-8 rounded-3xl border border-gray-100 shadow-sm flex flex-col items-center text-center hover:shadow-md hover:-translate-y-1 transition-all cursor-pointer">
                        <span class="text-blue-500 text-3xl mb-3">📦</span>
                        <p class="text-gray-400 text-xs font-bold">إجمالي المنتجات</p>
                        <h4 class="text-2xl font-black text-gray-900">{{ $totalProducts }}</h4>
                    </a>

                    <a wire:navigate href="{{ route('category-dashboard') }}"
                        class="bg-white p-8 rounded-3xl border border-gray-100 shadow-sm flex flex-col items-center text-center hover:shadow-md hover:-translate-y-1 transition-all cursor-pointer">
                        <span class="text-purple-500 text-3xl mb-3">🏷️</span>
                        <p class="text-gray-400 text-xs font-bold">الفئات</p>
                        <h4 class="text-2xl font-black text-gray-900">{{ $totalCategories }}</h4>
                    </a>

                    <a wire:navigate href="{{ route('orders-dashboard') }}"
                        class="bg-white p-8 rounded-3xl border border-gray-100 shadow-sm flex flex-col items-center text-center hover:shadow-md hover:-translate-y-1 transition-all cursor-pointer">
                        <span class="text-orange-500 text-3xl mb-3">🛒</span>
                        <p class="text-gray-400 text-xs font-bold">الطلبات</p>
                        <h4 class="text-2xl font-black text-gray-900">{{ $totalOrders }}</h4>
                    </a>

                    <a wire:navigate href="{{ route('users-dashboard') }}"
                        class="bg-white p-8 rounded-3xl border border-gray-100 shadow-sm flex flex-col items-center text-center hover:shadow-md hover:-translate-y-1 transition-all cursor-pointer">
                        <span class="text-green-500 text-3xl mb-3">👥</span>
                        <p class="text-gray-400 text-xs font-bold">المستخدمين</p>
                        <h4 class="text-2xl font-black text-gray-900">{{ $totalUsers }}</h4>
                    </a>
                </div>

                <div class="bg-white rounded-[2rem] border border-gray-100 shadow-sm overflow-hidden">

                    <div class="px-8 py-5 border-b border-gray-50 flex justify-between items-center">
                        <a wire:navigate href="{{ route('orders-dashboard') }}"
                            class="text-xs font-bold text-[#007bff] hover:underline">
                            عرض الكل
                        </a>
                        <h3 class="font-black text-gray-900">آخر الطلبات</h3>
                    </div>

                    @if ($recentOrders->isEmpty())
                        <div class="py-16 text-center text-gray-400 font-bold">
                            لا توجد طلبات بعد
                        </div>
                    @else
                        <table class="w-full text-right border-collapse">
                            <thead>
                                <tr class="bg-gray-50/50 text-gray-400 text-xs font-bold">
                                    <th class="px-8 py-4">#</th>
                                    <th class="px-8 py-4">العميل</th>
                                    <th class="px-8 py-4 text-center">الإجمالي</th>
                                    <th class="px-8 py-4 text-center">الحالة</th>
                                    <th class="px-8 py-4 text-center">التاريخ</th>
                                </tr>
                            </thead>
                            <tbody class="font-medium">
                                @foreach ($recentOrders as $order)
                                    <tr class="border-b border-gray-50 hover:bg-gray-50/50 transition-all">

                                        <td class="px-8 py-4 font-mono text-gray-400 text-sm">#{{ $order->id }}</td>

                                        <td class="px-8 py-4">
                                            <p class="font-bold text-gray-900 text-sm">{{ $order->user->name }}</p>
                                            <p class="text-gray-400 text-xs">{{ $order->user->email }}</p>
                                        </td>

                                        <td class="px-8 py-4 text-center font-black text-gray-900 text-sm">
                                            {{ number_format($order->total_price, 2) }} ج.م
                                        </td>

                                        <td class="px-8 py-4 text-center">
                                            <span class="px-3 py-1 rounded-full text-xs font-black border {{ $order->status_color }}">
                                                {{ $order->status_label }}
                                            </span>
                                        </td>

                                        <td class="px-8 py-4 text-center text-gray-400 text-xs font-mono">
                                            {{ $order->created_at->format('Y/m/d') }}
                                        </td>
                                    </tr>
                                @endforeach
                            </tbody>
                        </table>
                    @endif
                </div>

            </div>
        </div>

        <aside class="w-full lg:w-72 order-1 lg:order-2">
            <div class="bg-white rounded-[2rem] p-6 shadow-sm border border-gray-50 sticky top-8">
                <div class="text-right mb-8 px-2 flex justify-between items-center">
                    <span class="text-gray-400 text-xs font-bold">لوحة التحكم</span>
                    <h2 class="text-xl font-black text-[#007bff]">AutoZone</h2>
                </div>
                <nav class="space-y-2">
                    <a wire:navigate href="{{ route('overview-dashboard') }}"
                        class="nav-btn w-full flex items-center justify-between p-4 rounded-2xl font-bold bg-[#007bff] text-white transition-all">
                        <span class="text-lg">📊</span> نظرة عامة
                    </a>
                    <a wire:navigate href="{{ route('products-dashboard') }}"
                        class="nav-btn w-full flex items-center justify-between p-4 rounded-2xl font-bold text-gray-500 hover:bg-gray-50 transition-all">
                        <span class="text-lg">📦</span> المنتجات
                    </a>
                    <a wire:navigate href="{{ route('category-dashboard') }}"
                        class="nav-btn w-full flex items-center justify-between p-4 rounded-2xl font-bold text-gray-500 hover:bg-gray-50 transition-all">
                        <span class="text-lg">🏷️</span> الفئات
                    </a>
                    <a wire:navigate href="{{ route('orders-dashboard') }}"
                        class="nav-btn w-full flex items-center justify-between p-4 rounded-2xl font-bold text-gray-500 hover:bg-gray-50 transition-all">
                        <span class="text-lg">🛒</span> الطلبات
                    </a>
                    <a wire:navigate href="{{ route('users-dashboard') }}"
                        class="nav-btn w-full flex items-center justify-between p-4 rounded-2xl font-bold text-gray-500 hover:bg-gray-50 transition-all">
                        <span class="text-lg">👥</span> المستخدمين
                    </a>
                </nav>
                <div class="mt-8 pt-6 border-t border-gray-50 text-center">
                    <p class="text-[10px] text-gray-400 font-bold tracking-tight">youssef.elbmbaly@gmail.com</p>
                </div>
            </div>
        </aside>

    </div>
</div>
