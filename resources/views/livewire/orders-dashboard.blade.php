<div class="p-4 md:p-8" dir="rtl">
    <div class="max-w-[1440px] mx-auto flex flex-col lg:flex-row-reverse gap-8">

        <div class="flex-1 order-2 lg:order-1">

            <div class="flex justify-start items-center mb-8">
                <h1 class="text-3xl font-extrabold text-gray-900">الطلبات</h1>
            </div>

            @if (session()->has('message'))
                <div
                    class="mb-4 px-5 py-3 bg-green-50 border border-green-200 text-green-700 rounded-2xl font-bold text-sm">
                    {{ session('message') }}
                </div>
            @endif

            @if ($detailsModal && $selectedOrder)
                <div class="fixed inset-0 z-[100] overflow-y-auto" role="dialog" aria-modal="true">
                    <div class="flex items-center justify-center min-h-screen px-4">
                        <div class="fixed inset-0 bg-gray-900/60 backdrop-blur-sm" wire:click="closeDetailsModal"></div>

                        <div class="relative bg-white rounded-[2rem] overflow-hidden shadow-2xl z-[101] max-w-lg w-full"
                            dir="rtl">
                            <div class="px-8 py-6 flex justify-between items-center border-b border-gray-50">
                                <h3 class="text-xl font-black text-gray-900">تفاصيل الطلب #{{ $selectedOrder->id }}</h3>
                                <button wire:click="closeDetailsModal"
                                    class="text-gray-400 hover:text-red-500 transition-colors">
                                    <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                            d="M6 18L18 6M6 6l12 12" />
                                    </svg>
                                </button>
                            </div>

                            <div class="px-8 py-6 space-y-5 max-h-[70vh] overflow-y-auto">

                                <!-- معلومات العميل -->
                                <div class="bg-gray-50 rounded-2xl p-4 space-y-2">
                                    <p class="text-xs font-black text-gray-400 mb-3">معلومات العميل</p>
                                    <div class="flex justify-between text-sm">
                                        <span class="text-gray-400">الاسم</span>
                                        <span class="font-bold text-gray-900">{{ $selectedOrder->user->name }}</span>
                                    </div>
                                    <div class="flex justify-between text-sm">
                                        <span class="text-gray-400">الإيميل</span>
                                        <span class="font-bold text-gray-700">{{ $selectedOrder->user->email }}</span>
                                    </div>
                                    <div class="flex justify-between text-sm">
                                        <span class="text-gray-400">العنوان</span>
                                        <span class="font-bold text-gray-700">{{ $selectedOrder->address }}</span>
                                    </div>
                                    <div class="flex justify-between text-sm">
                                        <span class="text-gray-400">طريقة الدفع</span>
                                        <span class="font-bold text-gray-700">
                                            {{ $selectedOrder->payment_method === 'cash' ? '💵 كاش' : '💳 أونلاين' }}
                                        </span>
                                    </div>
                                </div>

                                <!-- المنتجات -->
                                <div>
                                    <p class="text-xs font-black text-gray-400 mb-3">المنتجات</p>
                                    <div class="space-y-3">
                                        @foreach ($selectedOrder->items as $item)
                                            <div class="flex items-center justify-between bg-gray-50 rounded-2xl p-3">
                                                <div class="flex items-center gap-3">
                                                    @if ($item->product && $item->product->image)
                                                        <img src="{{ asset('storage/' . $item->product->image) }}"
                                                            class="h-10 w-10 object-cover rounded-xl border border-gray-100">
                                                    @else
                                                        <div
                                                            class="h-10 w-10 bg-gray-200 rounded-xl flex items-center justify-center">
                                                            <span class="text-lg">📦</span>
                                                        </div>
                                                    @endif
                                                    <div>
                                                        <p class="font-bold text-gray-900 text-sm">
                                                            {{ $item->product->name ?? 'منتج محذوف' }}</p>
                                                        <p class="text-gray-400 text-xs">× {{ $item->quantity }}</p>
                                                    </div>
                                                </div>
                                                <span class="font-black text-gray-900 text-sm">
                                                    {{ number_format($item->subtotal, 2) }} ج.م
                                                </span>
                                            </div>
                                        @endforeach
                                    </div>
                                </div>

                                <!-- الإجمالي -->
                                <div class="flex justify-between items-center border-t border-gray-100 pt-4">
                                    <span class="font-black text-gray-900">الإجمالي</span>
                                    <span class="font-black text-[#007bff] text-lg">
                                        {{ number_format($selectedOrder->total_price, 2) }} ج.م
                                    </span>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            @endif

            <!-- ══════════════════════════════════════ -->
            <!-- مودال تغيير الحالة                     -->
            <!-- ══════════════════════════════════════ -->
            @if ($statusModal)
                <div class="fixed inset-0 z-[100] overflow-y-auto" role="dialog" aria-modal="true">
                    <div class="flex items-center justify-center min-h-screen px-4">
                        <div class="fixed inset-0 bg-gray-900/60 backdrop-blur-sm" wire:click="closeStatusModal"></div>

                        <div class="relative bg-white rounded-[2rem] p-8 shadow-2xl z-[101] max-w-sm w-full"
                            dir="rtl">
                            <div class="flex justify-between items-center mb-6">
                                <h3 class="text-xl font-black text-gray-900">تغيير حالة الطلب</h3>
                                <button wire:click="closeStatusModal"
                                    class="text-gray-400 hover:text-red-500 transition-colors">
                                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                            d="M6 18L18 6M6 6l12 12" />
                                    </svg>
                                </button>
                            </div>

                            <select wire:model="newStatus"
                                class="w-full px-4 py-3 rounded-xl border border-gray-200 focus:border-[#007bff] focus:ring-0 text-sm bg-white mb-6">
                                <option value="pending">قيد الانتظار</option>
                                <option value="shipped">تم الشحن</option>
                                <option value="delivered">تم التوصيل</option>
                                <option value="cancelled">ملغي</option>
                            </select>

                            <button wire:click="updateStatus"
                                class="w-full bg-[#007bff] text-white py-3 rounded-xl font-black hover:bg-blue-600 transition-all">
                                حفظ
                            </button>
                        </div>
                    </div>
                </div>
            @endif

            <!-- ══════════════════════════════════════ -->
            <!-- مودال تأكيد الحذف                      -->
            <!-- ══════════════════════════════════════ -->
            @if ($deleteModal)
                <div class="fixed inset-0 z-[100] overflow-y-auto" role="dialog" aria-modal="true">
                    <div class="flex items-center justify-center min-h-screen px-4">
                        <div class="fixed inset-0 bg-gray-900/60 backdrop-blur-sm" wire:click="closeDeleteModal"></div>

                        <div class="relative bg-white rounded-[2rem] p-8 shadow-2xl z-[101] max-w-sm w-full text-center"
                            dir="rtl">
                            <div class="mb-4 text-red-500">
                                <svg xmlns="http://www.w3.org/2000/svg" class="h-14 w-14 mx-auto" fill="none"
                                    viewBox="0 0 24 24" stroke="currentColor">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5"
                                        d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16" />
                                </svg>
                            </div>
                            <h3 class="text-xl font-black text-gray-900 mb-2">حذف الطلب</h3>
                            <p class="text-gray-400 text-sm mb-6">هل أنت متأكد من حذف هذا الطلب؟ لا يمكن التراجع.</p>
                            <div class="flex gap-3">
                                <button wire:click="deleteOrder"
                                    class="flex-1 bg-red-500 text-white py-3 rounded-xl font-black hover:bg-red-600 transition-all">
                                    نعم، احذف
                                </button>
                                <button wire:click="closeDeleteModal"
                                    class="flex-1 bg-gray-100 text-gray-600 py-3 rounded-xl font-black hover:bg-gray-200 transition-all">
                                    إلغاء
                                </button>
                            </div>
                        </div>
                    </div>
                </div>
            @endif

            <!-- ══════════════════════════════════════ -->
            <!-- الجدول أو الحالة الفارغة               -->
            <!-- ══════════════════════════════════════ -->
            @if ($orders->isEmpty())
                <div class="bg-white rounded-[2rem] border border-dashed border-gray-200 py-32 shadow-sm">
                    <div class="flex flex-col items-center justify-center">
                        <span class="text-gray-400 font-bold text-lg">لا توجد طلبات</span>
                    </div>
                </div>
            @else
                <div class="bg-white rounded-[2rem] border border-gray-100 shadow-sm overflow-hidden">
                    <table class="w-full text-right border-collapse">
                        <thead>
                            <tr class="bg-gray-50/50 text-gray-400 text-sm font-bold">
                                <th class="p-6">#</th>
                                <th class="p-6">العميل</th>
                                <th class="p-6 text-center">عدد المنتجات</th>
                                <th class="p-6 text-center">الإجمالي</th>
                                <th class="p-6 text-center">الدفع</th>
                                <th class="p-6 text-center">الحالة</th>
                                <th class="p-6 text-center">التاريخ</th>
                                <th class="p-6 text-center">إجراءات</th>
                            </tr>
                        </thead>
                        <tbody class="text-gray-600 font-medium">
                            @foreach ($orders as $order)
                                <tr class="border-b border-gray-50 hover:bg-gray-50/50 transition-all">

                                    <!-- رقم الطلب -->
                                    <td class="p-6 font-mono text-gray-400 text-sm">#{{ $order->id }}</td>

                                    <!-- العميل -->
                                    <td class="p-6">
                                        <div>
                                            <p class="font-bold text-gray-900 text-sm">{{ $order->user->name }}</p>
                                            <p class="text-gray-400 text-xs">{{ $order->user->email }}</p>
                                        </div>
                                    </td>

                                    <!-- عدد المنتجات -->
                                    <td class="p-6 text-center text-gray-600 text-sm font-bold">
                                        {{ $order->items->count() }}
                                    </td>

                                    <!-- الإجمالي -->
                                    <td class="p-6 text-center font-black text-gray-900 text-sm">
                                        {{ number_format($order->total_price, 2) }} ج.م
                                    </td>

                                    <!-- طريقة الدفع -->
                                    <td class="p-6 text-center text-sm text-gray-500">
                                        {{ $order->payment_method === 'cash' ? '💵 كاش' : '💳 أونلاين' }}
                                    </td>

                                    <!-- الحالة -->
                                    <td class="p-6 text-center">
                                        <span
                                            class="px-3 py-1 rounded-full text-xs font-black border {{ $order->status_color }}">
                                            {{ $order->status_label }}
                                        </span>
                                    </td>

                                    <!-- التاريخ -->
                                    <td class="p-6 text-center text-gray-400 text-xs font-mono">
                                        {{ $order->created_at->format('Y/m/d') }}
                                    </td>

                                    <!-- الإجراءات -->
                                    <td class="p-6">
                                        <div class="flex justify-center items-center gap-3">

                                            <!-- تفاصيل -->
                                            <button wire:click="openDetailsModal({{ $order->id }})"
                                                class="text-gray-400 hover:text-blue-500 transition-colors"
                                                title="تفاصيل">
                                                <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5"
                                                    fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                                    <path stroke-linecap="round" stroke-linejoin="round"
                                                        stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z" />
                                                    <path stroke-linecap="round" stroke-linejoin="round"
                                                        stroke-width="2"
                                                        d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z" />
                                                </svg>
                                            </button>

                                            <!-- تغيير الحالة -->
                                            <button wire:click="openStatusModal({{ $order->id }})"
                                                class="text-gray-400 hover:text-yellow-500 transition-colors"
                                                title="تغيير الحالة">
                                                <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5"
                                                    fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                                    <path stroke-linecap="round" stroke-linejoin="round"
                                                        stroke-width="2"
                                                        d="M4 4v5h.582m15.356 2A8.001 8.001 0 004.582 9m0 0H9m11 11v-5h-.581m0 0a8.003 8.003 0 01-15.357-2m15.357 2H15" />
                                                </svg>
                                            </button>

                                            <!-- حذف -->
                                            <button wire:click="openDeleteModal({{ $order->id }})"
                                                class="text-gray-400 hover:text-red-500 transition-colors"
                                                title="حذف">
                                                <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5"
                                                    fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                                    <path stroke-linecap="round" stroke-linejoin="round"
                                                        stroke-width="2"
                                                        d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16" />
                                                </svg>
                                            </button>
                                        </div>
                                    </td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            @endif
        </div>

        <!-- السايدبار -->
        <aside class="w-full lg:w-72 order-1 lg:order-2">
            <div class="bg-white rounded-[2rem] p-6 shadow-sm border border-gray-50 sticky top-8">
                <div class="text-right mb-8 px-2 flex justify-between items-center">
                    <span class="text-gray-400 text-xs font-bold">لوحة التحكم</span>
                    <h2 class="text-xl font-black text-[#007bff]">AutoZone</h2>
                </div>
                <nav class="space-y-2">
                    <a wire:navigate href="{{ route('overview-dashboard') }}"
                        class="nav-btn w-full flex items-center justify-between p-4 rounded-2xl font-bold text-gray-500 hover:bg-gray-50 transition-all">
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
                        class="nav-btn w-full flex items-center justify-between p-4 rounded-2xl font-bold bg-[#007bff] text-white shadow-md shadow-blue-100 transition-all">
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
