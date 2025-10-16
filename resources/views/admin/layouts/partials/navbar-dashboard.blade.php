<nav class="fixed top-0 z-10 right-0  w-full bg-white ">
    <div class="px-3 py-3 lg:px-5 lg:pl-3">
        <div class="flex items-center justify-between">
            {{-- <div class="flex items-center justify-start">
                <button id="toggleSidebarMobile" aria-expanded="true" aria-controls="sidebar"
                    class="p-2 text-gray-600 rounded cursor-pointer lg:hidden hover:text-gray-900 hover:bg-gray-100 focus:bg-gray-100 dark:focus:bg-gray-700 focus:ring-2 focus:ring-gray-100 dark:focus:ring-gray-700 dark:text-gray-400 dark:hover:bg-gray-700 dark:hover:text-white">
                    <svg id="toggleSidebarMobileHamburger" class="w-6 h-6" fill="currentColor" viewBox="0 0 20 20"
                        xmlns="http://www.w3.org/2000/svg">
                        <path fill-rule="evenodd"
                            d="M3 5a1 1 0 011-1h12a1 1 0 110 2H4a1 1 0 01-1-1zM3 10a1 1 0 011-1h6a1 1 0 110 2H4a1 1 0 01-1-1zM3 15a1 1 0 011-1h12a1 1 0 110 2H4a1 1 0 01-1-1z"
                            clip-rule="evenodd"></path>
                    </svg>
                    <svg id="toggleSidebarMobileClose" class="hidden w-6 h-6" fill="currentColor" viewBox="0 0 20 20"
                        xmlns="http://www.w3.org/2000/svg">
                        <path fill-rule="evenodd"
                            d="M4.293 4.293a1 1 0 011.414 0L10 8.586l4.293-4.293a1 1 0 111.414 1.414L11.414 10l4.293 4.293a1 1 0 01-1.414 1.414L10 11.414l-4.293 4.293a1 1 0 01-1.414-1.414L8.586 10 4.293 5.707a1 1 0 010-1.414z"
                            clip-rule="evenodd"></path>
                    </svg>
                </button>


            </div> --}}
            <div class="flex w-full md:ml-0 sm:ml-0 lg:ml-64 2xl:ml-64 xl:ml-64">
                <div class="grid grid-cols-1 px-4 pt-6 xl:grid-cols-3 xl:gap-4 left-0 dark:bg-white ">
                    <div class="mb-4 col-span-full xl:mb-2">
                        <h1 class="text-xl font-semibold text-gray-900 sm:text-2xl dark:text-gray-900"> @yield('title')</h1>
                    </div>
                </div>
            </div>
            <div class="flex justify-end items-center w-full ml-64">


                <button type="button" data-dropdown-toggle="notification-dropdown"
                    class="p-2 text-orange-500 rounded-lg hover:text-orange-900 hover:bg-gray-100 dark:text-orange-400 dark:hover:text-white dark:hover:bg-orange-500 mr-7">
                    <span class="sr-only">View notifications</span>
                    <svg class="w-8 h-8" fill="currentColor" viewBox="0 0 20 20" xmlns="http://www.w3.org/2000/svg">
                        <path
                            d="M10 2a6 6 0 00-6 6v3.586l-.707.707A1 1 0 004 14h12a1 1 0 00.707-1.707L16 11.586V8a6 6 0 00-6-6zM10 18a3 3 0 01-3-3h6a3 3 0 01-3 3z">
                        </path>
                    </svg>
                </button>
                <a href="{{ Route('profile.edit') }}">

                    <div class="flex items-center gap-4 border border-gray-300 p-2 rounded-lg w-72">
                        @if (Storage::disk('public')->exists('profiles/' . Auth::id() . '.jpg'))
                        <img src="{{ asset('storage/profiles/' . Auth::id() . '.jpg') }}" class="object-cover rounded-full  w-10 h-10" width="120">
                    @else
                        <img src="{{ Vite::asset('resources/img/download.jpeg') }}" class="object-cover rounded-full w-10 h-10 " width="120">
                    @endif
                        <div class="font-medium dark:text-gray-900">
                            <div>{{ auth()->guard('web')->user()->name }}</div>
                            <div class="text-sm text-gray-500 dark:text-gray-400">{{ auth()->guard('web')->user()->email }}</div>
                        </div>
                    </div>
                </a>
            </div>
        </div>
</nav>
