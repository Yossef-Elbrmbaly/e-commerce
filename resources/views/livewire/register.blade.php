<div class="bg-[#f0f5fa] min-h-screen flex items-center justify-center p-4">
    <div class="w-full max-w-md mt-7">

        <div class=" mb-4">
            <a wire:navigate href="{{ route('landing') }}"
                class="flex items-center gap-2 text-gray-500 hover:text-gray-700 text-sm font-semibold transition">
                <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="2"
                    stroke="currentColor" class="w-4 h-4">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M13.5 4.5 21 12m0 0-7.5 7.5M21 12H3" />
                </svg>
                العودة للرئيسية
            </a>
        </div>

        <div
            class="bg-white rounded-[35px] shadow-[0_8px_30px_rgb(0,0,0,0.04)] border border-gray-100 p-7 md:p-11 mb-13">
            <div class="text-center mb-8">
                <div
                    class="bg-[#0070f3] text-white w-12 h-12 flex items-center justify-center rounded-2xl font-bold text-xl mx-auto mb-4 shadow-lg shadow-blue-200">
                    A
                </div>
                <h1 class="text-2xl font-extrabold text-gray-900 mb-2">مرحباً بك في AutoZone</h1>
                <p class="text-gray-400 text-sm">سجل الدخول للمتابعة</p>
            </div>

            <div class="bg-[#f0f3f7] p-1.5 rounded-2xl flex mb-8 text-center">

                <a wire:navigate  href="{{ route('register') }}"
                    class="flex-1 py-2.5 text-sm font-bold text-gray-800 bg-white  rounded-xl shadow-sm transition">
                    إنشاء حساب
                </a>

                <a wire:navigate href="{{ route('login') }}"
                    class="flex-1 py-2.5 text-sm font-bold text-gray-400 hover:text-gray-600  rounded-xl  transition">
                    دخول
                </a>

            </div>

            <form wire:submit.prevent="register" class="space-y-5">
                <div>
                    <label class="block text-sm font-bold text-gray-800 mb-2 mr-1">الاسم الكامل</label>
                    <input wire:model="name" type="name" placeholder="يوسف ياسر فتحي عبدالحميد"
                        class="w-full px-5 py-3.5 bg-white border border-gray-200 rounded-2xl focus:outline-none focus:border-[#0070f3] focus:ring-2 focus:ring-blue-50 transition placeholder:text-gray-300">
                    @error('name')
                        <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
                    @enderror
                </div>
                <div>
                    <label class="block text-sm font-bold text-gray-800 mb-2 mr-1">رقم الهاتف</label>
                    <input wire:model="phone" type="tel" placeholder="0123456789"
                        class="w-full px-5 py-3.5 bg-white border border-gray-200 rounded-2xl focus:outline-none focus:border-[#0070f3] focus:ring-2 focus:ring-blue-50 transition placeholder:text-gray-300">
                    @error('phone')
                        <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
                    @enderror
                </div>

                <div>
                    <label class="block text-sm font-bold text-gray-800 mb-2 mr-1">البريد الإلكتروني</label>
                    <input wire:model="email" type="email" placeholder="example@mail.com"
                        class="w-full px-5 py-3.5 bg-white border border-gray-200 rounded-2xl focus:outline-none focus:border-[#0070f3] focus:ring-2 focus:ring-blue-50 transition placeholder:text-gray-300">
                    @error('email')
                        <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
                    @enderror
                </div>

                <div>
                    <label class="block text-sm font-bold text-gray-800 mb-2 mr-1">كلمة المرور</label>
                    <input wire:model="password" type="password" placeholder="••••••••"
                        class="w-full px-5 py-3.5 bg-white border border-gray-200 rounded-2xl focus:outline-none focus:border-[#0070f3] focus:ring-2 focus:ring-blue-50 transition placeholder:text-gray-300">
                    @error('password')
                        <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
                    @enderror
                </div>

                <button type="submit"
                    class="w-full bg-[#0070f3] text-white py-4 rounded-2xl font-bold hover:bg-blue-700 transition shadow-lg shadow-blue-200 mt-2 text-base">
                    تسجيل الدخول
                </button>
            </form>
        </div>
    </div>
</div>
