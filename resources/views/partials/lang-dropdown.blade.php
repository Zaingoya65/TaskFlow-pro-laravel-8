 <div class="relative">
                <button id="langDropdownBtn" class="px-4 py-2 rounded-md flex items-center gap-2 hover:bg-gray-200">
                    {{ App::getLocale() }}
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7" />
                    </svg>
                </button>
                <div id="langDropdownMenu" class="absolute right-0 mt-2 w-40 bg-white border rounded-md shadow-lg hidden">
                    <a href="{{ route('lang.switch', 'en') }}" class="block px-4 py-2 hover:bg-gray-100">English</a>
                    <a href="{{ route('lang.switch', 'ur') }}" class="block px-4 py-2 hover:bg-gray-100">اردو (Urdu)</a>
                    <a href="{{ route('lang.switch', 'ar') }}" class="block px-4 py-2 hover:bg-gray-100">العربية (Arabic)</a>
                </div>
            </div>