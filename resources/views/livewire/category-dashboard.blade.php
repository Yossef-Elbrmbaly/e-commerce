<div class="p-4 md:p-8" dir="rtl">
    <div class="max-w-[1440px] mx-auto flex flex-col lg:flex-row-reverse gap-8">

        <div class="flex-1 order-2 lg:order-1">

            <div class="flex justify-between items-center mb-8">
                <h1 class="text-3xl font-extrabold text-gray-900">الفئات</h1>

                <button wire:click="openModal"
                    class="bg-[#007bff] text-white px-6 py-3 rounded-2xl font-bold flex items-center gap-2 shadow-lg shadow-blue-100 hover:bg-blue-600 transition-all">
                    <span class="text-xl">+</span> فئة جديدة
                </button>
            </div>

            @if (session()->has('message'))
                <div
                    class="mb-4 px-5 py-3 bg-green-50 border border-green-200 text-green-700 rounded-2xl font-bold text-sm">
                    {{ session('message') }}
                </div>
            @endif

            @if ($showModal)
                <div class="fixed inset-0 z-[100] overflow-y-auto" aria-labelledby="modal-title" role="dialog"
                    aria-modal="true">
                    <div class="flex items-center justify-center min-h-screen px-4 text-center sm:block sm:p-0">
                        <div class="fixed inset-0 transition-opacity bg-gray-900/60 backdrop-blur-sm"
                            wire:click="closeModal" aria-hidden="true"></div>
                        <span class="hidden sm:inline-block sm:align-middle sm:h-screen"
                            aria-hidden="true">&#8203;</span>

                        <div class="relative inline-block align-bottom bg-white rounded-[2rem] text-right overflow-hidden shadow-2xl transform transition-all sm:my-8 sm:align-middle sm:max-w-lg sm:w-full z-[101]"
                            dir="rtl">
                            <div class="px-8 py-6 flex justify-between items-center border-b border-gray-50">
                                <h3 class="text-xl font-black text-gray-900">فئة جديدة</h3>
                                <button wire:click="closeModal"
                                    class="text-gray-400 hover:text-red-500 transition-colors">
                                    <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                            d="M6 18L18 6M6 6l12 12" />
                                    </svg>
                                </button>
                            </div>

                            <form wire:submit.prevent="saveCategory" class="px-8 py-6 space-y-5">
                                <div>
                                    <label class="block text-sm font-bold text-gray-700 mb-2">الاسم</label>
                                    <input type="text" wire:model="name"
                                        class="w-full px-4 py-3 rounded-xl border border-gray-200 focus:border-[#007bff] focus:ring-0 transition-all text-sm">
                                    @error('name')
                                        <span class="text-red-500 text-xs">{{ $message }}</span>
                                    @enderror
                                </div>

                                <div>
                                    <label class="block text-sm font-bold text-gray-700 mb-2">الوصف</label>
                                    <textarea wire:model="description" rows="3"
                                        class="w-full px-4 py-3 rounded-xl border border-gray-200 focus:border-[#007bff] focus:ring-0 transition-all text-sm"></textarea>
                                    @error('description')
                                        <span class="text-red-500 text-xs">{{ $message }}</span>
                                    @enderror
                                </div>

                                <div class="space-y-2">
                                    <label class="block text-sm font-bold text-gray-700 mb-2">الصورة</label>
                                    <input type="file" wire:model="image" accept="image/*"
                                        class="block w-full text-sm text-gray-500 file:ml-2 file:py-2.5 file:px-6 file:mr-6 file:rounded-xl file:border-0 file:text-sm file:font-bold file:bg-[#007bff] file:text-white hover:file:bg-[#0056b3] transition-colors file:cursor-pointer bg-gray-50 rounded-2xl border border-gray-100 p-2"
                                        dir="ltr">
                                    @error('image')
                                        <span class="text-red-500 text-xs">{{ $message }}</span>
                                    @enderror

                                    @if ($image)
                                        <img src="{{ $image->temporaryUrl() }}"
                                            class="mt-2 h-20 w-20 object-cover rounded-xl border border-gray-100">
                                    @endif
                                </div>

                                <div class="pt-4">
                                    <button type="submit"
                                        class="w-full bg-[#007bff] text-white py-4 rounded-xl font-black shadow-lg shadow-blue-100 hover:bg-blue-600 transition-all">
                                        إضافة الفئة
                                    </button>
                                </div>
                            </form>
                        </div>
                    </div>
                </div>
            @endif

            @if ($editModal)
                <div class="fixed inset-0 z-[100] overflow-y-auto" role="dialog" aria-modal="true">
                    <div class="flex items-center justify-center min-h-screen px-4 text-center sm:block sm:p-0">
                        <div class="fixed inset-0 transition-opacity bg-gray-900/60 backdrop-blur-sm"
                            wire:click="closeEditModal" aria-hidden="true"></div>
                        <span class="hidden sm:inline-block sm:align-middle sm:h-screen"
                            aria-hidden="true">&#8203;</span>

                        <div class="relative inline-block align-bottom bg-white rounded-[2rem] text-right overflow-hidden shadow-2xl transform transition-all sm:my-8 sm:align-middle sm:max-w-lg sm:w-full z-[101]"
                            dir="rtl">
                            <div class="px-8 py-6 flex justify-between items-center border-b border-gray-50">
                                <h3 class="text-xl font-black text-gray-900">تعديل الفئة</h3>
                                <button wire:click="closeEditModal"
                                    class="text-gray-400 hover:text-red-500 transition-colors">
                                    <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                            d="M6 18L18 6M6 6l12 12" />
                                    </svg>
                                </button>
                            </div>

                            <form wire:submit.prevent="updateCategory" class="px-8 py-6 space-y-5">
                                <div>
                                    <label class="block text-sm font-bold text-gray-700 mb-2">الاسم</label>
                                    <input type="text" wire:model="name"
                                        class="w-full px-4 py-3 rounded-xl border border-gray-200 focus:border-[#007bff] focus:ring-0 transition-all text-sm">
                                    @error('name')
                                        <span class="text-red-500 text-xs">{{ $message }}</span>
                                    @enderror
                                </div>

                                <div>
                                    <label class="block text-sm font-bold text-gray-700 mb-2">الوصف</label>
                                    <textarea wire:model="description" rows="3"
                                        class="w-full px-4 py-3 rounded-xl border border-gray-200 focus:border-[#007bff] focus:ring-0 transition-all text-sm"></textarea>
                                    @error('description')
                                        <span class="text-red-500 text-xs">{{ $message }}</span>
                                    @enderror
                                </div>

                                <div class="space-y-2">
                                    <label class="block text-sm font-bold text-gray-700 mb-2">صورة جديدة
                                        (اختياري)</label>
                                    <input type="file" wire:model="image" accept="image/*"
                                        class="block w-full text-sm text-gray-500 file:ml-2 file:py-2.5 file:px-6 file:mr-6 file:rounded-xl file:border-0 file:text-sm file:font-bold file:bg-[#007bff] file:text-white hover:file:bg-[#0056b3] transition-colors file:cursor-pointer bg-gray-50 rounded-2xl border border-gray-100 p-2"
                                        dir="ltr">
                                    @error('image')
                                        <span class="text-red-500 text-xs">{{ $message }}</span>
                                    @enderror

                                    @if ($image)
                                        <img src="{{ $image->temporaryUrl() }}"
                                            class="mt-2 h-20 w-20 object-cover rounded-xl border border-gray-100">
                                    @endif
                                </div>

                                <div class="pt-4">
                                    <button type="submit"
                                        class="w-full bg-[#007bff] text-white py-4 rounded-xl font-black shadow-lg shadow-blue-100 hover:bg-blue-600 transition-all">
                                        حفظ التعديلات
                                    </button>
                                </div>
                            </form>
                        </div>
                    </div>
                </div>
            @endif

            @if ($deleteModal)
                <div class="fixed inset-0 z-[100] overflow-y-auto" role="dialog" aria-modal="true">
                    <div class="flex items-center justify-center min-h-screen px-4">
                        <div class="fixed inset-0 bg-gray-900/60 backdrop-blur-sm" wire:click="closeDeleteModal">
                        </div>

                        <div class="relative bg-white rounded-[2rem] p-8 shadow-2xl z-[101] max-w-sm w-full text-center"
                            dir="rtl">
                            <div class="mb-4 text-red-500">
                                <svg xmlns="http://www.w3.org/2000/svg" class="h-14 w-14 mx-auto" fill="none"
                                    viewBox="0 0 24 24" stroke="currentColor">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5"
                                        d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16" />
                                </svg>
                            </div>
                            <h3 class="text-xl font-black text-gray-900 mb-2">حذف الفئة</h3>
                            <p class="text-gray-400 text-sm mb-6">هل أنت متأكد من حذف هذه الفئة؟ لا يمكن التراجع عن هذا
                                الإجراء.</p>

                            <div class="flex gap-3">
                                <button wire:click="deleteCategory"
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

            <div class="bg-white rounded-[2rem] border border-gray-100 shadow-sm overflow-hidden">
                <table class="w-full text-right border-collapse table-fixed">
                    <thead>
                        <tr class="bg-gray-50/50 text-gray-400 text-sm font-bold">
                            <th class="p-6">الاسم</th>
                            <th class="p-6 text-center">الوصف</th>
                            <th class="p-6 text-center">الصورة</th>
                            <th class="p-6 text-center">إجراءات</th>
                        </tr>
                    </thead>
                    <tbody class="text-gray-600 font-medium">
                        @forelse ($categories as $category)
                            <tr class="border-b border-gray-50 hover:bg-gray-50/50 transition-all">
                                <td class="p-6 font-bold text-gray-900">{{ $category->name }}</td>
                                <td class="p-6 text-center text-gray-400 text-sm">{{ $category->description }}</td>
                                <td class="p-6 text-center">
                                    @if ($category->image)
                                        <img src="{{ asset('storage/' . $category->image) }}"
                                            class="h-10 w-10 object-cover rounded-xl mx-auto border border-gray-100">
                                    @else
                                        <span class="text-gray-300 text-xs">لا توجد صورة</span>
                                    @endif
                                </td>
                                <td class="p-6">
                                    <div class="flex justify-center items-center gap-4">
                                        <!-- زر التعديل -->
                                        <button wire:click="openEditModal({{ $category->id }})"
                                            class="text-gray-400 hover:text-blue-500 transition-colors">
                                            <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5" fill="none"
                                                viewBox="0 0 24 24" stroke="currentColor">
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                                    d="M15.232 5.232l3.536 3.536m-2.036-5.036a2.5 2.5 0 113.536 3.536L6.5 21.036H3v-3.572L16.732 3.732z" />
                                            </svg>
                                        </button>
                                        <!-- زر الحذف -->
                                        <button wire:click="openDeleteModal({{ $category->id }})"
                                            class="text-gray-400 hover:text-red-500 transition-colors">
                                            <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5" fill="none"
                                                viewBox="0 0 24 24" stroke="currentColor">
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                                    d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16" />
                                            </svg>
                                        </button>
                                    </div>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="4" class="p-10 text-center text-gray-400 font-bold">
                                    لا توجد فئات بعد
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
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
                        class="nav-btn w-full flex items-center justify-between p-4 rounded-2xl font-bold bg-[#007bff] text-white transition-all">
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
