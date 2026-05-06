<div>
    <!-- Hero Section -->
    <section class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-12 lg:py-20">
        <div class="flex flex-col-reverse lg:flex-row items-center gap-12">

            <div class="w-full lg:w-1/2 text-right space-y-6">
                <div
                    class="inline-flex items-center gap-2 bg-white border border-gray-200 px-4 py-1 rounded-full text-xs font-bold text-gray-500 shadow-sm">
                    <span class="text-[#0066ff]">★</span> مجموعة جديدة لـ {{ date('Y') }}
                </div>

                <h1 class="text-4xl lg:text-6xl font-extrabold leading-tight text-gray-900">
                    ارتقِ بسيارتك <br>
                    <span class="text-[#0066ff]">إلى مستوى آخر</span>
                </h1>

                <p class="text-lg text-gray-500 leading-relaxed max-w-lg">
                    إكسسوارات أصلية لكل أنواع السيارات: ديكور داخلي وخارجي، شاشات، كاميرات، ومنتجات العناية — كلها في
                    مكان واحد.
                </p>

                <div class="flex flex-wrap items-center gap-4 pt-4">
                    <a wire:navigate href="{{ route('products') }}"
                        class="bg-[#0066ff] text-white px-8 py-3.5 rounded-xl font-bold hover:bg-blue-700 transition flex items-center gap-2">
                        تسوق الآن
                        <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="2"
                            stroke="currentColor" class="w-4 h-4">
                            <path stroke-linecap="round" stroke-linejoin="round"
                                d="M10.5 19.5 3 12m0 0 7.5-7.5M3 12h18" />
                        </svg>
                    </a>
                    <a wire:navigate href="{{ route('categories') }}"
                        class="bg-white text-gray-700 border border-gray-200 px-8 py-3.5 rounded-xl font-bold hover:bg-gray-50 transition shadow-sm">
                        استعرض الفئات
                    </a>
                </div>
            </div>

            <div class="w-full lg:w-1/2">
                <div class="relative rounded-[2.5rem] overflow-hidden shadow-2xl bg-white ">
                    <img src="/images/herologo.jpg" alt="Hero Image" class="w-full h-auto object-cover">
                </div>
            </div>
        </div>
    </section>

    <section class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-12">
        <div class="grid grid-cols-1 md:grid-cols-3 gap-6">

            <div class="bg-white border border-gray-100 rounded-2xl p-8 text-right shadow-sm">
                <div class="bg-[#e6f0ff] w-14 h-14 rounded-2xl flex items-center justify-center mb-6">
                    <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="2"
                        stroke="#0066ff" class="w-7 h-7">
                        <path stroke-linecap="round" stroke-linejoin="round"
                            d="M8.25 18.75a1.5 1.5 0 0 1-3 0m3 0a1.5 1.5 0 0 0-3 0m3 0h6m-9 0H3.375a1.125 1.125 0 0 1-1.125-1.125V14.25m17.25 4.5a1.5 1.5 0 0 1-3 0m3 0a1.5 1.5 0 0 0-3 0m3 0h1.125c.621 0 1.129-.504 1.129-1.125V11.25c0-4.446-3.542-7.875-7.875-7.875H9.75M19.25 11.25h-5.25m5.25 0V8.25m-11.25 10.5V4.875A1.125 1.125 0 0 1 9.375 3.75h2.625" />
                    </svg>
                </div>
                <h3 class="text-xl font-bold text-gray-900 mb-2">شحن سريع</h3>
                <p class="text-gray-400 text-sm">توصيل خلال 48 ساعة لجميع المحافظات</p>
            </div>

            <div class="bg-white border border-gray-100 rounded-2xl p-8 text-right shadow-sm border-2 border-[#e6f0ff]">
                <div class="mb-6 flex justify-start">
                    <div class="w-14 h-14 bg-[#e3f0ff] rounded-2xl flex items-center justify-center mb-6">
                        <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="2"
                            stroke="#0066ff" class="w-7 h-7">
                            <path stroke-linecap="round" stroke-linejoin="round"
                                d="M9 12.75 11.25 15 15 9.75m-3-7.036A11.959 11.959 0 0 1 3.598 6 11.99 11.99 0 0 0 3 9.749c0 5.592 3.824 10.29 9 11.623 5.176-1.332 9-6.03 9-11.622 0-1.31-.21-2.571-.598-3.751h-.152c-3.196 0-6.1-1.248-8.25-3.285Z" />
                        </svg>
                    </div>
                </div>
                <h3 class="text-xl font-bold text-gray-900 mb-2">ضمان أصلي</h3>
                <p class="text-gray-400 text-sm">جميع منتجاتنا أصلية ومضمونة</p>
            </div>

            <div class="bg-white border border-gray-100 rounded-2xl p-8 text-right shadow-sm">
                <div class="bg-[#e6f0ff] w-14 h-14 rounded-2xl flex items-center justify-center mb-6">
                    <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="2"
                        stroke="#0066ff" class="w-7 h-7">
                        <path stroke-linecap="round" stroke-linejoin="round"
                            d="M9.813 15.904 9 18.75l-.813-2.846a4.5 4.5 0 0 0-3.09-3.09L2.25 12l2.846-.813a4.5 4.5 0 0 0 3.09-3.09L9 5.25l.813 2.846a4.5 4.5 0 0 0 3.09 3.09L15.75 12l-2.846.813a4.5 4.5 0 0 0-3.09 3.09ZM18.259 8.715 18 9.75l-.259-1.035a3.375 3.375 0 0 0-2.455-2.456L14.25 6l1.036-.259a3.375 3.375 0 0 0 2.455-2.456L18 2.25l.259 1.035a3.375 3.375 0 0 0 2.456 2.456L21.75 6l-1.035.259a3.375 3.375 0 0 0-2.456 2.456ZM16.894 20.567 16.5 21.75l-.394-1.183a2.25 2.25 0 0 0-1.423-1.423L13.5 18.75l1.183-.394a2.25 2.25 0 0 0 1.423-1.423l.394-1.183.394 1.183a2.25 2.25 0 0 0 1.423 1.423l1.183.394-1.183.394a2.25 2.25 0 0 0-1.423 1.423Z" />
                    </svg>
                </div>
                <h3 class="text-xl font-bold text-gray-900 mb-2">أحدث الموديلات</h3>
                <p class="text-gray-400 text-sm">تحديث مستمر بأحدث الإصدارات</p>
            </div>
        </div>
    </section>
</div>
