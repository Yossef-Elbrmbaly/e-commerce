<div class="bg-[#f8f9fc] text-gray-800 antialiased p-8 md:p-16" dir="rtl">
    <div class="max-w-7xl mx-auto">

        <div class="text-right mb-12">
            <h1 class="text-4xl font-extrabold text-gray-900 mb-2">الفئات</h1>
            <p class="text-gray-400 font-medium">اختر الفئة المناسبة لاحتياجك</p>
        </div>

        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-8">

            @forelse($categories as $category)
                <div
                    class="relative overflow-hidden group bg-white rounded-[2.5rem] p-10 border-2 border-blue-100/50 transition-all duration-300 hover:-translate-y-2 hover:shadow-2xl hover:shadow-blue-200/40 cursor-pointer">

                    @if ($category->image)
                        <div class="absolute inset-0 z-0">
                            <img src="{{ asset('storage/' . $category->image) }}"
                                class="w-full h-full object-cover opacity-40 group-hover:scale-110 transition-transform duration-500">

                            <div class="absolute inset-0 bg-white/70"></div>
                        </div>
                    @endif

                    <div class="relative z-10 text-right">
                        <h2 class="text-2xl font-extrabold text-gray-900 mb-2">{{ $category->name }}</h2>
                        <p class="text-gray-500 font-medium text-sm mb-6 leading-relaxed">
                            {{ $category->description }}
                        </p>

                        <a wire:navigate href="{{ route('products') }}?category={{ $category->id }}"
                            class="text-[#0066ff] font-bold flex items-center justify-start gap-2 group/btn">
                            استعرض
                            <span class="text-lg transition-transform group-hover/btn:-translate-x-2">←</span>
                        </a>
                    </div>
                </div>
            @empty
                <div class="col-span-full text-center py-10 text-gray-500">
                    لا يوجد فئات مضافة حالياً.
                </div>
            @endforelse

        </div>
    </div>
</div>
