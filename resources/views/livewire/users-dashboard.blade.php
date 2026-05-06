<div class="p-4 md:p-8" dir="rtl">
    <div class="max-w-[1440px] mx-auto flex flex-col lg:flex-row-reverse gap-8">

        <div class="flex-1 order-2 lg:order-1">

            <div class="text-right mb-8">
                <h1 class="text-3xl font-extrabold text-gray-900">المستخدمين</h1>
                <p class="text-gray-400 text-sm mt-1">قم بترقية المستخدمين إلى أدمن</p>
            </div>

            @if (session()->has('message'))
                <div class="mb-4 px-5 py-3 bg-green-50 border border-green-200 text-green-700 rounded-2xl font-bold text-sm">
                    {{ session('message') }}
                </div>
            @endif

            @if (session()->has('error'))
                <div class="mb-4 px-5 py-3 bg-red-50 border border-red-200 text-red-600 rounded-2xl font-bold text-sm">
                    {{ session('error') }}
                </div>
            @endif

            @if ($confirmModal)
                <div class="fixed inset-0 z-[100] overflow-y-auto" role="dialog" aria-modal="true">
                    <div class="flex items-center justify-center min-h-screen px-4">
                        <div class="fixed inset-0 bg-gray-900/60 backdrop-blur-sm" wire:click="closeConfirm"></div>

                        <div class="relative bg-white rounded-[2rem] p-8 shadow-2xl z-[101] max-w-sm w-full text-center" dir="rtl">

                            @if ($confirmAction === 'promote')
                                <div class="mb-4 text-blue-500">
                                    <span class="text-5xl">🛡️</span>
                                </div>
                                <h3 class="text-xl font-black text-gray-900 mb-2">ترقية إلى أدمن</h3>
                                <p class="text-gray-400 text-sm mb-6">هل أنت متأكد من ترقية هذا المستخدم؟ سيحصل على صلاحيات كاملة للوحة التحكم.</p>
                                <div class="flex gap-3">
                                    <button wire:click="confirm"
                                        class="flex-1 bg-[#007bff] text-white py-3 rounded-xl font-black hover:bg-blue-600 transition-all">
                                        نعم، رقّي
                                    </button>
                                    <button wire:click="closeConfirm"
                                        class="flex-1 bg-gray-100 text-gray-600 py-3 rounded-xl font-black hover:bg-gray-200 transition-all">
                                        إلغاء
                                    </button>
                                </div>
                            @else
                                <div class="mb-4 text-red-500">
                                    <svg xmlns="http://www.w3.org/2000/svg" class="h-14 w-14 mx-auto" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"/>
                                    </svg>
                                </div>
                                <h3 class="text-xl font-black text-gray-900 mb-2">إزالة صلاحية الأدمن</h3>
                                <p class="text-gray-400 text-sm mb-6">هل أنت متأكد من إزالة صلاحيات هذا المستخدم؟</p>
                                <div class="flex gap-3">
                                    <button wire:click="confirm"
                                        class="flex-1 bg-red-500 text-white py-3 rounded-xl font-black hover:bg-red-600 transition-all">
                                        نعم، أزل
                                    </button>
                                    <button wire:click="closeConfirm"
                                        class="flex-1 bg-gray-100 text-gray-600 py-3 rounded-xl font-black hover:bg-gray-200 transition-all">
                                        إلغاء
                                    </button>
                                </div>
                            @endif
                        </div>
                    </div>
                </div>
            @endif

            <div class="bg-white rounded-[2rem] border border-gray-100 shadow-sm overflow-hidden mb-6">
                <table class="w-full text-right border-collapse">
                    <thead>
                        <tr class="bg-gray-50/50 text-gray-400 text-sm font-bold">
                            <th class="p-6">الاسم</th>
                            <th class="p-6 text-center">الهاتف</th>
                            <th class="p-6 text-center">تاريخ التسجيل</th>
                            <th class="p-6 text-center">الصلاحية</th>
                            <th class="p-6 text-center">إجراء</th>
                        </tr>
                    </thead>
                    <tbody class="text-gray-600 font-medium">
                        @forelse ($users as $user)
                            <tr class="border-b border-gray-50 hover:bg-gray-50/50 transition-all">

                                <td class="p-6">
                                    <div>
                                        <p class="font-bold text-gray-900 text-sm">{{ $user->name }}</p>
                                        <p class="text-gray-400 text-xs mt-0.5">{{ $user->email }}</p>
                                    </div>
                                </td>

                                <td class="p-6 text-center text-gray-400 text-sm">
                                    {{ $user->phone ?? '—' }}
                                </td>

                                <td class="p-6 text-center text-gray-400 text-sm font-mono">
                                    {{ $user->created_at->format('Y/m/d') }}
                                </td>

                                <td class="p-6">
                                    <div class="flex justify-center">
                                        @if ($user->isAdmin())
                                            <span class="bg-blue-50 text-blue-500 px-4 py-1 rounded-full text-xs font-bold flex items-center gap-1 border border-blue-100">
                                                🛡️ أدمن
                                            </span>
                                        @else
                                            <span class="bg-gray-50 text-gray-400 px-4 py-1 rounded-full text-xs font-bold flex items-center gap-1 border border-gray-100">
                                                👤 مستخدم
                                            </span>
                                        @endif
                                    </div>
                                </td>

                                <td class="p-6 text-center">
                                    @if ($user->isAdmin())
                                        <button wire:click="openConfirm({{ $user->id }}, 'demote')"
                                            class="bg-white border border-gray-200 text-gray-500 px-4 py-1.5 rounded-xl text-xs font-bold hover:bg-red-50 hover:text-red-500 hover:border-red-100 transition-all flex items-center gap-1 mx-auto">
                                            <svg xmlns="http://www.w3.org/2000/svg" class="h-3.5 w-3.5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"/>
                                            </svg>
                                            إزالة
                                        </button>
                                    @else
                                        <button wire:click="openConfirm({{ $user->id }}, 'promote')"
                                            class="bg-white border border-gray-200 text-gray-500 px-4 py-1.5 rounded-xl text-xs font-bold hover:bg-blue-50 hover:text-blue-500 hover:border-blue-100 transition-all flex items-center gap-1 mx-auto">
                                            <svg xmlns="http://www.w3.org/2000/svg" class="h-3.5 w-3.5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 11l7-7 7 7M5 19l7-7 7 7"/>
                                            </svg>
                                            ترقية
                                        </button>
                                    @endif
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="5" class="py-24 text-center text-gray-400 font-bold">
                                    لا يوجد مستخدمون بعد
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>

            <div class="bg-[#f0f7ff]/50 border border-dashed border-blue-200 rounded-2xl p-4 flex items-center justify-center gap-2">
                <span class="text-sm text-gray-600 text-center leading-relaxed">
                    💡 لتصبح أنت أدمن، سجّل حساب جديد، ثم سيقوم أول مستخدم تتم ترقيته من هنا. (اطلب مني تعيين أول أدمن إذا لم تستطع)
                </span>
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
                        class="nav-btn w-full flex items-center justify-between p-4 rounded-2xl font-bold text-gray-500 hover:bg-gray-50 transition-all">
                        <span class="text-lg">🛒</span> الطلبات
                    </a>
                    <a wire:navigate href="{{ route('users-dashboard') }}"
                        class="nav-btn w-full flex items-center justify-between p-4 rounded-2xl font-bold bg-[#007bff] text-white shadow-md shadow-blue-100 transition-all">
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
