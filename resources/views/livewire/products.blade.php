<div class="bg-[#f8f9fc] text-gray-800 antialiased p-6 md:p-12" dir="rtl">
    <div class="max-w-7xl mx-auto">

        <div class="text-right mb-10">
            <h1 class="text-3xl font-extrabold text-gray-900">جميع المنتجات</h1>
        </div>

        <div class="flex flex-col md:flex-row justify-between items-center gap-6 mb-10">
            <div class="flex flex-wrap items-center gap-3 order-2 md:order-1">
                <button wire:click="setCategory(null)"
                    class="px-6 py-2 rounded-full text-sm font-bold transition-all hover:scale-105 {{ is_null($selectedCategory) ? 'bg-[#0066ff] text-white shadow-md shadow-blue-200' : 'bg-[#f0f3f7] text-gray-500' }}">
                    الكل
                </button>
                @foreach ($categories as $category)
                    <button wire:click="setCategory({{ $category->id }})"
                        class="px-6 py-2 rounded-full text-sm font-bold border border-transparent transition-all hover:scale-105 {{ $selectedCategory == $category->id ? 'bg-[#0066ff] text-white shadow-md shadow-blue-200' : 'bg-[#f0f3f7] text-gray-500 hover:border-blue-200 hover:bg-white hover:text-[#0066ff]' }}">
                        {{ $category->name }}
                    </button>
                @endforeach
            </div>
        </div>

        <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-6">
            @forelse($products as $product)
                <div
                    class="bg-white rounded-[2rem] p-4 border border-gray-100 shadow-sm hover:shadow-xl transition-all group">

                    <div class="relative h-48 rounded-[1.5rem] overflow-hidden mb-4 bg-gray-50">
                        <img src="{{ asset('storage/' . $product->image) }}"
                            class="w-full h-full object-contain mix-blend-multiply group-hover:scale-110 transition-all">
                    </div>

                    <div class="text-right">
                        <span
                            class="text-[10px] font-bold text-blue-500 uppercase">{{ $product->category->name }}</span>
                        <h3 class="font-bold text-gray-900 mb-1">{{ $product->name }}</h3>

                        <div class="flex justify-between items-center mt-3" dir="ltr">

                            @auth
                                @if (!auth()->user()->isAdmin())
                                    <button
                                    wire:click="addToCart({{ $product->id }})"
                                    wire:loading.attr="disabled"
                                    wire:target="addToCart({{ $product->id }})"
                                        class="relative bg-gray-900 text-white p-2 rounded-xl hover:bg-blue-600 transition-colors active:scale-90 disabled:opacity-60">

                                        <span wire:loading wire:target="addToCart({{ $product->id }})">
                                            <svg class="h-5 w-5 animate-spin" fill="none" viewBox="0 0 24 24">
                                                <circle class="opacity-25" cx="12" cy="12" r="10"
                                                    stroke="currentColor" stroke-width="4" />
                                                <path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8v8z" />
                                            </svg>
                                        </span>

                                        <span wire:loading.remove wire:target="addToCart({{ $product->id }})">
                                                <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5" fill="none"
                                                    viewBox="0 0 24 24" stroke="currentColor">
                                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                                        d="M12 4v16m8-8H4" />
                                                </svg>
                                        </span>
                                    </button>
                                @endif
                            @else
                                <a href="{{ route('login') }}"
                                    class="bg-gray-900 text-white p-2 rounded-xl hover:bg-blue-600 transition-colors">
                                    <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5" fill="none"
                                        viewBox="0 0 24 24" stroke="currentColor">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                            d="M12 4v16m8-8H4" />
                                    </svg>
                                </a>
                            @endauth

                            <span class="font-black text-lg text-gray-900">
                                {{ number_format($product->price, 2) }} ج.م
                            </span>
                        </div>
                    </div>
                </div>
            @empty
                <div
                    class="col-span-full border-2 border-dashed border-gray-200 rounded-[2.5rem] py-32 flex flex-col items-center justify-center bg-white/50">
                    <div class="text-gray-400 font-bold text-lg mb-2">لا توجد منتجات في هذه الفئة</div>
                </div>
            @endforelse
        </div>
    </div>
</div>
