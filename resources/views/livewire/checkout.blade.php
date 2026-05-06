<div class="bg-[#f8f9fc] min-h-screen p-6 md:p-12" dir="rtl">
    <div class="max-w-5xl mx-auto">

        <h1 class="text-3xl font-extrabold text-gray-900 mb-8">إتمام الطلب</h1>

        <div class="grid grid-cols-1 lg:grid-cols-2 gap-8">

            <div class="space-y-6">

                <div class="bg-white rounded-[2rem] p-8 border border-gray-100 shadow-sm">
                    <h2 class="font-black text-gray-900 text-lg mb-6 flex items-center gap-2">
                        <span>📦</span> بيانات التوصيل
                    </h2>

                    <div class="space-y-4">
                        <div>
                            <label class="block text-sm font-bold text-gray-700 mb-2">الاسم الكامل</label>
                            <input type="text" wire:model="name"
                                class="w-full px-4 py-3 rounded-xl border border-gray-200 focus:border-[#0066ff] focus:ring-0 text-sm transition"
                                placeholder="أدخل اسمك الكامل">
                            @error('name') <span class="text-red-500 text-xs mt-1 block">{{ $message }}</span> @enderror
                        </div>

                        <div>
                            <label class="block text-sm font-bold text-gray-700 mb-2">رقم الهاتف</label>
                            <input type="text" wire:model="phone" dir="ltr"
                                class="w-full px-4 py-3 rounded-xl border border-gray-200 focus:border-[#0066ff] focus:ring-0 text-sm transition"
                                placeholder="+20 1xx xxx xxxx">
                            @error('phone') <span class="text-red-500 text-xs mt-1 block">{{ $message }}</span> @enderror
                        </div>

                        <div>
                            <label class="block text-sm font-bold text-gray-700 mb-2">عنوان التوصيل</label>
                            <textarea wire:model="address" rows="3"
                                class="w-full px-4 py-3 rounded-xl border border-gray-200 focus:border-[#0066ff] focus:ring-0 text-sm transition"
                                placeholder="المدينة، الشارع، رقم المبنى..."></textarea>
                            @error('address') <span class="text-red-500 text-xs mt-1 block">{{ $message }}</span> @enderror
                        </div>
                    </div>
                </div>

                <div class="bg-white rounded-[2rem] p-8 border border-gray-100 shadow-sm">
                    <h2 class="font-black text-gray-900 text-lg mb-6 flex items-center gap-2">
                        <span>💳</span> طريقة الدفع
                    </h2>

                    <div class="grid grid-cols-2 gap-4">
                        <label class="cursor-pointer">
                            <input type="radio" wire:model="payment_method" value="cash" class="sr-only peer">
                            <div class="border-2 rounded-2xl p-5 text-center transition-all
                                peer-checked:border-[#0066ff] peer-checked:bg-blue-50
                                border-gray-200 hover:border-blue-200">
                                <span class="text-3xl block mb-2">💵</span>
                                <p class="font-black text-gray-900 text-sm">كاش عند الاستلام</p>
                                <p class="text-gray-400 text-xs mt-1">ادفع لما يوصل الطلب</p>
                            </div>
                        </label>

                        <label class="cursor-pointer">
                            <input type="radio" wire:model="payment_method" value="online" class="sr-only peer">
                            <div class="border-2 rounded-2xl p-5 text-center transition-all
                                peer-checked:border-[#0066ff] peer-checked:bg-blue-50
                                border-gray-200 hover:border-blue-200">
                                <span class="text-3xl block mb-2">💳</span>
                                <p class="font-black text-gray-900 text-sm">دفع أونلاين</p>
                                <p class="text-gray-400 text-xs mt-1">بطاقة ائتمان / فيزا</p>
                            </div>
                        </label>
                    </div>
                    @error('payment_method') <span class="text-red-500 text-xs mt-2 block">{{ $message }}</span> @enderror
                </div>
            </div>


            <div>
                <div class="bg-white rounded-[2rem] p-8 border border-gray-100 shadow-sm sticky top-8">
                    <h2 class="font-black text-gray-900 text-lg mb-6 flex items-center gap-2">
                        <span>🛒</span> ملخص الطلب
                    </h2>

                    <div class="space-y-4 mb-6">
                        @foreach ($items as $item)
                            <div class="flex items-center gap-4">
                                <div class="h-14 w-14 rounded-2xl overflow-hidden bg-gray-50 flex-shrink-0">
                                    @if ($item->product->image)
                                        <img src="{{ asset('storage/' . $item->product->image) }}"
                                            class="w-full h-full object-contain mix-blend-multiply">
                                    @else
                                        <div class="w-full h-full flex items-center justify-center text-xl">📦</div>
                                    @endif
                                </div>
                                <div class="flex-1 text-right">
                                    <p class="font-bold text-gray-900 text-sm">{{ $item->product->name }}</p>
                                    <p class="text-gray-400 text-xs">× {{ $item->quantity }}</p>
                                </div>
                                <span class="font-black text-gray-900 text-sm">
                                    {{ number_format($item->quantity * $item->product->price, 2) }} ج.م
                                </span>
                            </div>
                        @endforeach
                    </div>

                    <div class="border-t border-gray-100 pt-5 space-y-3">
                        <div class="flex justify-between items-center">
                            <span class="font-black text-xl text-[#0066ff]">{{ number_format($total, 2) }} ج.م</span>
                            <span class="text-gray-500 font-bold">الإجمالي</span>
                        </div>
                        <div class="flex justify-between items-center text-sm text-gray-400">
                            <span>مجاني 🎉</span>
                            <span>الشحن</span>
                        </div>
                    </div>

                    <button wire:click="placeOrder"
                        wire:loading.attr="disabled"
                        class="mt-6 w-full bg-[#0066ff] text-white py-4 rounded-2xl font-black hover:bg-blue-700 transition shadow-lg shadow-blue-100 disabled:opacity-60 flex items-center justify-center gap-2">
                        <span wire:loading wire:target="placeOrder">
                            <svg class="h-5 w-5 animate-spin" fill="none" viewBox="0 0 24 24">
                                <circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"/>
                                <path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8v8z"/>
                            </svg>
                        </span>
                        <span wire:loading.remove wire:target="placeOrder">✓</span>
                        <span>تأكيد الطلب</span>
                    </button>
                </div>
            </div>
        </div>
    </div>
</div>
