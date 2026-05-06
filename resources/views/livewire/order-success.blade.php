<div class="bg-[#f8f9fc] min-h-screen flex items-center justify-center p-6" dir="rtl">
    <div class="bg-white rounded-[2rem] p-12 border border-gray-100 shadow-sm max-w-md w-full text-center">

        <div class="w-20 h-20 bg-green-50 rounded-full flex items-center justify-center mx-auto mb-6">
            <svg class="h-10 w-10 text-green-500" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"/>
            </svg>
        </div>

        <h1 class="text-2xl font-black text-gray-900 mb-2">تم تأكيد طلبك! 🎉</h1>
        <p class="text-gray-400 text-sm mb-8">سيتم التواصل معك قريباً لتأكيد التوصيل.</p>

        <div class="bg-gray-50 rounded-2xl p-5 text-right space-y-3 mb-8">
            <div class="flex justify-between text-sm">
                <span class="font-black text-gray-900">#{{ $order->id }}</span>
                <span class="text-gray-400">رقم الطلب</span>
            </div>
            <div class="flex justify-between text-sm">
                <span class="font-black text-[#0066ff]">{{ number_format($order->total_price, 2) }} ج.م</span>
                <span class="text-gray-400">الإجمالي</span>
            </div>
            <div class="flex justify-between text-sm">
                <span class="font-black text-gray-900">
                    {{ $order->payment_method === 'cash' ? '💵 كاش عند الاستلام' : '💳 أونلاين' }}
                </span>
                <span class="text-gray-400">الدفع</span>
            </div>
            <div class="flex justify-between text-sm">
                <span class="px-3 py-1 bg-yellow-50 text-yellow-600 border border-yellow-100 rounded-full text-xs font-black">
                    قيد الانتظار
                </span>
                <span class="text-gray-400">الحالة</span>
            </div>
        </div>

        <a wire:navigate href="{{ route('products') }}"
            class="block w-full bg-[#0066ff] text-white py-4 rounded-2xl font-black hover:bg-blue-700 transition shadow-lg shadow-blue-100">
            متابعة التسوق
        </a>
    </div>
</div>
