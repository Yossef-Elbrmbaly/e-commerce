<div class="bg-[#f8f9fc] min-h-screen p-6 md:p-12" dir="rtl">
    <div class="max-w-4xl mx-auto">

        <h1 class="text-3xl font-extrabold text-gray-900 mb-8">سلة التسوق</h1>

        @if ($items->isEmpty())
            <div class="bg-white rounded-[2rem] border-2 border-dashed border-gray-200 py-32 flex flex-col items-center justify-center">
                <span class="text-5xl mb-4">🛒</span>
                <p class="text-gray-400 font-bold text-lg">السلة فارغة</p>
                <a wire:navigate href="{{ route('products') }}"
                    class="mt-6 bg-[#0066ff] text-white px-8 py-3 rounded-2xl font-bold hover:bg-blue-700 transition">
                    تسوق الآن
                </a>
            </div>

        @else
            <div class="space-y-4 mb-8">
                @foreach ($items as $item)
                    <div class="bg-white rounded-[2rem] p-5 border border-gray-100 shadow-sm flex items-center gap-5">

                        <div class="h-20 w-20 rounded-2xl overflow-hidden bg-gray-50 flex-shrink-0">
                            @if ($item->product->image)
                                <img src="{{ asset('storage/' . $item->product->image) }}"
                                    class="w-full h-full object-contain mix-blend-multiply">
                            @else
                                <div class="w-full h-full flex items-center justify-center text-2xl">📦</div>
                            @endif
                        </div>

                        <div class="flex-1 text-right">
                            <p class="font-black text-gray-900">{{ $item->product->name }}</p>
                            <p class="text-sm text-gray-400">{{ number_format($item->product->price, 2) }} ج.م / قطعة</p>
                        </div>

                        <div class="flex items-center gap-3">
                            <button wire:click="decrement({{ $item->id }})"
                                class="w-8 h-8 rounded-xl bg-gray-100 hover:bg-gray-200 font-black text-gray-600 transition flex items-center justify-center">
                                −
                            </button>
                            <span class="font-black text-gray-900 w-6 text-center">{{ $item->quantity }}</span>
                            <button wire:click="increment({{ $item->id }})"
                                class="w-8 h-8 rounded-xl bg-gray-100 hover:bg-gray-200 font-black text-gray-600 transition flex items-center justify-center">
                                +
                            </button>
                        </div>

                        <div class="text-right w-28">
                            <p class="font-black text-[#0066ff] text-lg">
                                {{ number_format($item->quantity * $item->product->price, 2) }} ج.م
                            </p>
                        </div>

                        <button wire:click="remove({{ $item->id }})"
                            class="text-gray-300 hover:text-red-500 transition flex-shrink-0">
                            <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"/>
                            </svg>
                        </button>
                    </div>
                @endforeach
            </div>

            <div class="bg-white rounded-[2rem] p-8 border border-gray-100 shadow-sm">
                <div class="flex justify-between items-center mb-6">
                    <span class="text-2xl font-black text-[#0066ff]">{{ number_format($total, 2) }} ج.م</span>
                    <span class="font-bold text-gray-500">الإجمالي</span>
                </div>
                <a wire:navigate href="{{ route('checkout') }}"
                    class="block w-full bg-[#0066ff] text-white text-center py-4 rounded-2xl font-black hover:bg-blue-700 transition shadow-lg shadow-blue-100">
                    إتمام الطلب ←
                </a>
            </div>
        @endif
    </div>
</div>
