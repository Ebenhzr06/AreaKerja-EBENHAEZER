@php
    $url = explode('/', request()->url());
    $page_slug = $url[count($url) - 2];
@endphp

<aside id="sidebar"
    class="fixed top-0 left-0 z-20 flex-col flex-shrink-0 hidden w-64 h-full font-normal duration-75 lg:flex transition-width"
    aria-label="Sidebar">
    <div class="relative flex flex-col flex-1 min-h-0 pt-0 bg-orange-500 ">
        <div class="flex flex-col flex-1 pt-5 pb-4 overflow-y-auto">
            <div
                class="flex-1 item-center justify-center px-3 space-y-1 bg-orange-500  divide-y dark:bg-orange-500 dark:divide-gray-300 ">
                <div>
                    <a href="https://flowbite.com/" class="flex items-center gap-2 mb-5 px-6 h-16">
                        <img src="{{ Vite::asset('resources/img/logo.png') }}" class="h-8" alt="Logo">
                        <span class="self-center text-xl font-semibold whitespace-nowrap dark:text-white">
                            areakerja.com
                        </span>
                    </a>

                </div>



                <ul class="pb-2 space-y-2">
                    <br>
                    <span class="self-center text-xl font-semibold whitespace-nowrap dark:text-white ml-3">Umum</span>
                    <li>
                        <a href="{{ route('dashboard') }}"
                            class="flex items-center p-2 text-base rounded-lg group transition duration-200 hover:bg-gray-100 dark:hover:bg-white mb-6">


                            <svg class="w-6 h-6 text-white transition duration-200 group-hover:text-orange-500"
                                aria-hidden="true" xmlns="http://www.w3.org/2000/svg" width="24" height="24"
                                fill="none" viewBox="0 0 24 24">
                                <path stroke="currentColor" stroke-linecap="round" stroke-linejoin="round"
                                    stroke-width="2"
                                    d="M9.143 4H4.857A.857.857 0 0 0 4 4.857v4.286c0 .473.384.857.857.857h4.286A.857.857 0 0 0 10 9.143V4.857A.857.857 0 0 0 9.143 4Zm10 0h-4.286a.857.857 0 0 0-.857.857v4.286c0 .473.384.857.857.857h4.286A.857.857 0 0 0 20 9.143V4.857A.857.857 0 0 0 19.143 4Zm-10 10H4.857a.857.857 0 0 0-.857.857v4.286c0 .473.384.857.857.857h4.286a.857.857 0 0 0 .857-.857v-4.286A.857.857 0 0 0 9.143 14Zm10 0h-4.286a.857.857 0 0 0-.857.857v4.286c0 .473.384.857.857.857h4.286a.857.857 0 0 0 .857-.857v-4.286a.857.857 0 0 0-.857-.857Z" />
                            </svg>
                            <span class="ml-3 text-white transition duration-200 group-hover:text-orange-500"
                                sidebar-toggle-item>
                                Dashboard
                            </span>
                        </a>

                    </li>

                    <span
                        class="self-center text-xl font-semibold whitespace-nowrap dark:text-white ml-3">Finance</span>


                    <li>
                        <a href="{{ route('profil') }}"
                            class="flex items-center p-2 text-base rounded-lg group transition duration-200 hover:bg-gray-100 dark:hover:bg-white">




                            <svg class="w-6 h-6 text-white transition duration-200 group-hover:text-orange-500"
                                aria-hidden="true" xmlns="http://www.w3.org/2000/svg" width="24" height="24"
                                fill="none" viewBox="0 0 24 24">
                                <path stroke="currentColor" stroke-linecap="round" stroke-linejoin="round"
                                    stroke-width="2"
                                    d="M12 21a9 9 0 1 0 0-18 9 9 0 0 0 0 18Zm0 0a8.949 8.949 0 0 0 4.951-1.488A3.987 3.987 0 0 0 13 16h-2a3.987 3.987 0 0 0-3.951 3.512A8.948 8.948 0 0 0 12 21Zm3-11a3 3 0 1 1-6 0 3 3 0 0 1 6 0Z" />
                            </svg>

                            <span class="ml-3 text-white transition duration-200 group-hover:text-orange-500"
                                sidebar-toggle-item>
                                Profil
                            </span>
                        </a>

                    </li>
                    <li>
                        <a href="{{ route('kandidat') }}"
                            class="flex items-center p-2 text-base rounded-lg group transition duration-200 hover:bg-gray-100 dark:hover:bg-white">

                            <svg class="w-6 h-6 text-white transition duration-200 group-hover:text-orange-500"
                                aria-hidden="true" xmlns="http://www.w3.org/2000/svg" width="24" height="24"
                                fill="none" viewBox="0 0 24 24">
                                <path stroke="currentColor" stroke-linecap="round" stroke-linejoin="round"
                                    stroke-width="2"
                                    d="M11 9h6m-6 3h6m-6 3h6M6.996 9h.01m-.01 3h.01m-.01 3h.01M4 5h16a1 1 0 0 1 1 1v12a1 1 0 0 1-1 1H4a1 1 0 0 1-1-1V6a1 1 0 0 1 1-1Z" />
                            </svg>


                            <span class="ml-3 text-white transition duration-200 group-hover:text-orange-500"
                                sidebar-toggle-item>
                                Pelamar
                            </span>
                        </a>

                    </li>
                    <li>
                        <a href="{{ route('perusahaan') }}"
                            class="flex items-center p-2 text-base rounded-lg group transition duration-200 hover:bg-gray-100 dark:hover:bg-white">




                            <svg class="w-6 h-6 text-white transition duration-200 group-hover:text-orange-500"
                                aria-hidden="true" xmlns="http://www.w3.org/2000/svg" width="24" height="24"
                                fill="none" viewBox="0 0 24 24">
                                <path stroke="currentColor" stroke-linecap="round" stroke-linejoin="round"
                                    stroke-width="2"
                                    d="M8 20v-9l-4 1.125V20h4Zm0 0h8m-8 0V6.66667M16 20v-9l4 1.125V20h-4Zm0 0V6.66667M18 8l-6-4-6 4m5 1h2m-2 3h2" />
                            </svg>

                            <span class="ml-3 text-white transition duration-200 group-hover:text-orange-500"
                                sidebar-toggle-item>
                                Perusahaan
                            </span>
                        </a>

                    </li>
                    <li>
                        <a href="{{ route('koin') }}"
                            class="flex items-center p-2 text-base rounded-lg group transition duration-200 hover:bg-gray-100 dark:hover:bg-white">

                            <svg class="w-6 h-6 text-white transition duration-200 group-hover:text-orange-500"
                                aria-hidden="true" xmlns="http://www.w3.org/2000/svg" width="24" height="24"
                                fill="none" viewBox="0 0 24 24">
                                <path stroke="currentColor" stroke-linecap="round" stroke-linejoin="round"
                                    stroke-width="2"
                                    d="M10 3v4a1 1 0 0 1-1 1H5m4 10v-2m3 2v-6m3 6v-3m4-11v16a1 1 0 0 1-1 1H6a1 1 0 0 1-1-1V7.914a1 1 0 0 1 .293-.707l3.914-3.914A1 1 0 0 1 9.914 3H18a1 1 0 0 1 1 1Z" />
                            </svg>


                            <span class="ml-3 text-white transition duration-200 group-hover:text-orange-500"
                                sidebar-toggle-item>
                                Finance
                            </span>
                        </a>

                    </li>
                    <li>
                        <a href="{{ route('tipskerja') }}"
                            class="flex items-center p-2 text-base rounded-lg group transition duration-200 hover:bg-gray-100 dark:hover:bg-white">
                            <svg class="w-6 h-6 text-white transition duration-200 group-hover:text-orange-500"
                                aria-hidden="true" xmlns="http://www.w3.org/2000/svg" width="24" height="24"
                                fill="none" viewBox="0 0 24 24">
                                <path stroke="currentColor" stroke-linejoin="round" stroke-width="2"
                                    d="M12.1429 11v9m0-9c-2.50543-.7107-3.19099-1.39543-6.13657-1.34968-.48057.00746-.86348.38718-.86348.84968v7.2884c0 .4824.41455.8682.91584.8617 2.77491-.0362 3.45995.6561 6.08421 1.3499m0-9c2.5053-.7107 3.1067-1.39542 6.0523-1.34968.4806.00746.9477.38718.9477.84968v7.2884c0 .4824-.4988.8682-1 .8617-2.775-.0362-3.3758.6561-6 1.3499m2-14c0 1.10457-.8955 2-2 2-1.1046 0-2-.89543-2-2s.8954-2 2-2c1.1045 0 2 .89543 2 2Z" />
                            </svg>




                            <span class="ml-3 text-white transition duration-200 group-hover:text-orange-500"
                                sidebar-toggle-item>
                                Tips kerja
                            </span>
                        </a>

                    </li>
                    <li>
                        <a href="{{ route('event') }}"
                            class="flex items-center p-2 text-base rounded-lg group transition duration-200 hover:bg-gray-100 dark:hover:bg-white">
                            <svg class="w-6 h-6 text-white transition duration-200 group-hover:text-orange-500"
                                aria-hidden="true" xmlns="http://www.w3.org/2000/svg" width="24" height="24"
                                fill="none" viewBox="0 0 24 24">
                                <path stroke="currentColor" stroke-linecap="round" stroke-linejoin="round"
                                    stroke-width="2"
                                    d="M4 10h16M8 14h8m-4-7V4M7 7V4m10 3V4M5 20h14a1 1 0 0 0 1-1V7a1 1 0 0 0-1-1H5a1 1 0 0 0-1 1v12a1 1 0 0 0 1 1Z" />
                            </svg>
                            <span class="ml-3 text-white transition duration-200 group-hover:text-orange-500"
                                sidebar-toggle-item>
                                Event
                            </span>
                        </a>

                    </li>
                    <br><br><br><br><br>
                    <li>
                        <a href="{{ route('logout') }}"
                            class="flex items-center p-2 text-base rounded-lg group transition duration-200 hover:bg-gray-100 dark:hover:bg-white">

                            <svg class="w-6 h-6 text-white transition duration-200 group-hover:text-orange-500"
                                aria-hidden="true" xmlns="http://www.w3.org/2000/svg" width="24" height="24"
                                fill="none" viewBox="0 0 24 24">
                                <path stroke="currentColor" stroke-linecap="round" stroke-linejoin="round"
                                    stroke-width="2"
                                    d="M16 12H4m12 0-4 4m4-4-4-4m3-4h2a3 3 0 0 1 3 3v10a3 3 0 0 1-3 3h-2" />
                            </svg>

                            <span class="ml-3 text-white transition duration-200 group-hover:text-orange-500"
                                sidebar-toggle-item>
                                Keluar
                            </span>
                        </a>

                    </li>




                </ul>

                {{-- <div class="pt-2 space-y-2">

                    <a href="https://flowbite.com/docs/getting-started/introduction/" target="_blank"
                        class="flex items-center p-2 text-base text-orange-500 transition duration-75 rounded-lg hover:bg-gray-100 group dark:text-gray-200 dark:hover:bg-white">
                        <svg class="flex-shrink-0 w-6 h-6 text-white transition duration-75 group-hover:text-orange-500 dark:text-white dark:group-hover:text-"
                            fill="currentColor" viewBox="0 0 20 20" xmlns="http://www.w3.org/2000/svg">
                            <path d="M9 2a1 1 0 000 2h2a1 1 0 100-2H9z"></path>
                            <path fill-rule="evenodd"
                                d="M4 5a2 2 0 012-2 3 3 0 003 3h2a3 3 0 003-3 2 2 0 012 2v11a2 2 0 01-2 2H6a2 2 0 01-2-2V5zm3 4a1 1 0 000 2h.01a1 1 0 100-2H7zm3 0a1 1 0 000 2h3a1 1 0 100-2h-3zm-3 4a1 1 0 100 2h.01a1 1 0 100-2H7zm3 0a1 1 0 100 2h3a1 1 0 100-2h-3z"
                                clip-rule="evenodd"></path>
                        </svg>
                        <span class="ml-3" sidebar-toggle-item>Flowbite Docs</span>
                    </a>
                    <a href="https://flowbite.com/docs/components/alerts/" target="_blank"
                        class="flex items-center p-2 text-base text-orange-500 transition duration-75 rounded-lg hover:bg-gray-100 group dark:text-gray-200 dark:hover:bg-white">
                        <svg class="flex-shrink-0 w-6 h-6 text-white transition duration-75 group-hover:text-orange-500 dark:text-white dark:group-hover:text-"
                            fill="currentColor" viewBox="0 0 20 20" xmlns="http://www.w3.org/2000/svg">
                            <path
                                d="M7 3a1 1 0 000 2h6a1 1 0 100-2H7zM4 7a1 1 0 011-1h10a1 1 0 110 2H5a1 1 0 01-1-1zM2 11a2 2 0 012-2h12a2 2 0 012 2v4a2 2 0 01-2 2H4a2 2 0 01-2-2v-4z">
                            </path>
                        </svg>
                        <span class="ml-3" sidebar-toggle-item>Components</span>
                    </a>
                    <a href="https://github.com/themesberg/flowbite-admin-dashboard/issues" target="_blank"
                        class="flex items-center p-2 text-base text-orange-500 transition duration-75 rounded-lg hover:bg-gray-100 group dark:text-gray-200 dark:hover:bg-white">
                        <svg class="flex-shrink-0 w-6 h-6 text-white transition duration-75 group-hover:text-orange-500 dark:text-white dark:group-hover:text-"
                            fill="currentColor" viewBox="0 0 20 20" xmlns="http://www.w3.org/2000/svg">
                            <path fill-rule="evenodd"
                                d="M18 10a8 8 0 11-16 0 8 8 0 0116 0zm-2 0c0 .993-.241 1.929-.668 2.754l-1.524-1.525a3.997 3.997 0 00.078-2.183l1.562-1.562C15.802 8.249 16 9.1 16 10zm-5.165 3.913l1.58 1.58A5.98 5.98 0 0110 16a5.976 5.976 0 01-2.516-.552l1.562-1.562a4.006 4.006 0 001.789.027zm-4.677-2.796a4.002 4.002 0 01-.041-2.08l-.08.08-1.53-1.533A5.98 5.98 0 004 10c0 .954.223 1.856.619 2.657l1.54-1.54zm1.088-6.45A5.974 5.974 0 0110 4c.954 0 1.856.223 2.657.619l-1.54 1.54a4.002 4.002 0 00-2.346.033L7.246 4.668zM12 10a2 2 0 11-4 0 2 2 0 014 0z"
                                clip-rule="evenodd"></path>
                        </svg>
                        <span class="ml-3" sidebar-toggle-item>Support</span>
                    </a>
                </div> --}}
            </div>
        </div>
    </div>
</aside>

{{-- <div class="fixed inset-0 z-10 hidden bg-gray-900/50 dark:bg-gray-900/90" id="sidebarBackdrop"></div> --}}
{{-- <div id="drawer-delete-product-default"
    class="fixed inset-0 z-40 hidden flex items-center justify-center w-full h-screen p-4 overflow-y-auto bg-black/50"
    tabindex="-1" aria-labelledby="drawer-label" aria-hidden="true">

    <!-- Modal Card -->
    <div class="relative w-full max-w-sm p-6 bg-white rounded-lg shadow-lg dark:bg-gray-800">
        <h5 id="drawer-label"
            class="inline-flex items-center text-sm font-semibold text-gray-500 uppercase dark:text-gray-400">
            Delete item
        </h5>
        <!-- Tombol Close -->
        <button type="button" data-drawer-dismiss="drawer-delete-product-default"
            aria-controls="drawer-delete-product-default"
            class="absolute top-4 right-4 text-gray-400 bg-transparent hover:bg-gray-200 hover:text-gray-900 rounded-lg text-sm p-1.5 inline-flex items-center dark:hover:bg-gray-600 dark:hover:text-white">
            <svg aria-hidden="true" class="w-5 h-5" fill="currentColor" viewBox="0 0 20 20"
                xmlns="http://www.w3.org/2000/svg">
                <path fill-rule="evenodd"
                    d="M4.293 4.293a1 1 0 011.414 0L10 8.586l4.293-4.293a1 1 0 111.414 1.414L11.414 10l4.293 4.293a1 1 0 01-1.414 1.414L10 11.414l-4.293 4.293a1 1 0 01-1.414-1.414L8.586 10 4.293 5.707a1 1 0 010-1.414z"
                    clip-rule="evenodd"></path>
            </svg>
            <span class="sr-only">Close menu</span>
        </button>

        <!-- Icon + Teks -->
        <div class="flex flex-col items-center">
            <svg class="w-10 h-10 mt-4 mb-4 text-red-600" fill="none" stroke="currentColor" viewBox="0 0 24 24"
                xmlns="http://www.w3.org/2000/svg">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                    d="M12 8v4m0 4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"></path>
            </svg>
            <h3 class="mb-6 text-lg text-gray-500 dark:text-gray-400 text-center">
                Are you sure you want to delete this product?
            </h3>
        </div>

        <!-- Tombol Aksi -->
        <div class="flex justify-center gap-2">
            <a href="#"
                class="text-white bg-red-600 hover:bg-red-800 focus:ring-4 focus:ring-red-300 font-medium rounded-lg text-sm inline-flex items-center px-4 py-2.5 text-center dark:focus:ring-red-900">
                Yes, I'm sure
            </a>
            <a href="#"
                class="text-gray-900 bg-white hover:bg-gray-100 focus:ring-4 focus:ring-primary-300 border border-gray-200 font-medium inline-flex items-center rounded-lg text-sm px-4 py-2.5 text-center dark:bg-gray-800 dark:text-gray-400 dark:border-gray-600 dark:hover:text-white dark:hover:bg-gray-700 dark:focus:ring-gray-700"
                data-drawer-hide="drawer-delete-product-default">
                No, cancel
            </a>
        </div>
    </div>
</div> --}}
