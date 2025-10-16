@extends('nonuser.layouts.default.dashboard')
@section('content')
    <div class="pt-28">
        <div class="px-6 py-10" style="font-family: 'Poppins', sans-serif;">
            <div class="w-full  items-center justify-items-center">
                <div class=" w-3.5/6 ">
                    <div class="text-center border-2  rounded-lg shadow-md shadow-gray-300 py-4 flex justify-between">
                        <div class="flex mt-2">

                            <svg class="w-6 h-6 text-gray-800 ml-6 mt-0.5 " aria-hidden="true"
                                xmlns="http://www.w3.org/2000/svg" width="24" height="24" fill="none"
                                viewBox="0 0 24 24">
                                <path stroke="currentColor" stroke-linecap="round" stroke-width="3"
                                    d="m21 21-3.5-3.5M17 10a7 7 0 1 1-14 0 7 7 0 0 1 14 0Z" />
                            </svg>
                            <p class="mx-5 font-semibold text-xl text-gray-500">
                                Posisi Lowongan, Kata Kunci, .....
                            </p>
                        </div>
                        <p class="mx-5 font-semibold text-lg mt-2">
                            |
                        </p>
                        <div class="flex mt-2">

                            <svg class="w-6 h-6 text-gray-800 mx-4 mt-1" aria-hidden="true"
                                xmlns="http://www.w3.org/2000/svg" width="24" height="24" fill="currentColor"
                                viewBox="0 0 24 24">
                                <path fill-rule="evenodd"
                                    d="M11.906 1.994a8.002 8.002 0 0 1 8.09 8.421 7.996 7.996 0 0 1-1.297 3.957.996.996 0 0 1-.133.204l-.108.129c-.178.243-.37.477-.573.699l-5.112 6.224a1 1 0 0 1-1.545 0L5.982 15.26l-.002-.002a18.146 18.146 0 0 1-.309-.38l-.133-.163a.999.999 0 0 1-.13-.202 7.995 7.995 0 0 1 6.498-12.518ZM15 9.997a3 3 0 1 1-5.999 0 3 3 0 0 1 5.999 0Z"
                                    clip-rule="evenodd" />
                            </svg>
                            <p class="mx-5 font-semibold text-xl text-gray-500">
                                Kota, Provinsi, Kode Pos, .....
                            </p>
                        </div>
                        <button class="mx-4 p-2 text-lg font-semibold rounded-md bg-orange-500 text-white">
                            Cari Lowongan Kerja
                        </button>


                    </div>
                </div>
                <p class="py-14 text-2xl font-semibold"> <span class="text-orange-500">Lamar Pekerjaan Mu</span> - Dengan
                    Waktu dan langkah yang cepat</p>



            </div>
            <div class="px-80 ">
                <p class="text-xl font-bold">KATEGORI PEKERJAAN POPULER</p>
                <div class="grid grid-cols-5 gap-5 mt-5">
                    <button
                        class="w-full border-2 rounded-md shadow-md shadow-gray-100 font-bold py-2 text-xl">Teknologi</button>
                    <button
                        class="w-full border-2 rounded-md shadow-md shadow-gray-100 font-bold py-2 text-xl">Pelayanan</button>
                    <button
                        class="w-full border-2 rounded-md shadow-md shadow-gray-100 font-bold py-2 text-xl">Administrasi</button>
                    <button
                        class="w-full border-2 rounded-md shadow-md shadow-gray-100 font-bold py-2 text-xl">Pemasaran</button>
                    <button
                        class="w-full border-2 border-l-red-500 rounded-md shadow-md shadow-gray-100 font-bold py-2 text-xl flex text-center">
                        <svg class="w-7 h-7 text-red-500 mt-0.5 mx-4" aria-hidden="true" xmlns="http://www.w3.org/2000/svg"
                            width="24" height="24" fill="none" viewBox="0 0 24 24">
                            <path stroke="currentColor" stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                d="M18.122 17.645a7.185 7.185 0 0 1-2.656 2.495 7.06 7.06 0 0 1-3.52.853 6.617 6.617 0 0 1-3.306-.718 6.73 6.73 0 0 1-2.54-2.266c-2.672-4.57.287-8.846.887-9.668A4.448 4.448 0 0 0 8.07 6.31 4.49 4.49 0 0 0 7.997 4c1.284.965 6.43 3.258 5.525 10.631 1.496-1.136 2.7-3.046 2.846-6.216 1.43 1.061 3.985 5.462 1.754 9.23Z" />
                        </svg>
                        Full Time</button>
                    <button
                        class="w-full border-2 rounded-md shadow-md shadow-gray-100 font-bold py-2 text-xl">Pendidik</button>
                    <button class="w-full border-2 rounded-md shadow-md shadow-gray-100 font-bold py-2 text-xl">Customer
                        Service</button>
                    <button
                        class="w-full border-2 rounded-md shadow-md shadow-gray-100 font-bold py-2 text-xl">Keuangan</button>
                    <button
                        class="w-full border-2 rounded-md shadow-md shadow-gray-100 font-bold py-2 text-xl">Kasir</button>
                    <button
                        class="w-full border-2 border-l-blue-500 rounded-md shadow-md shadow-gray-100 font-bold py-2 text-xl flex">
                        <svg class="w-7 h-7 mt-0.5 mx-4 text-blue-500 " aria-hidden="true"
                            xmlns="http://www.w3.org/2000/svg" width="24" height="24" fill="none"
                            viewBox="0 0 24 24">
                            <path stroke="currentColor" stroke-linecap="round" stroke-width="2"
                                d="M4.37 7.657c2.063.528 2.396 2.806 3.202 3.87 1.07 1.413 2.075 1.228 3.192 2.644 1.805 2.289 1.312 5.705 1.312 6.705M20 15h-1a4 4 0 0 0-4 4v1M8.587 3.992c0 .822.112 1.886 1.515 2.58 1.402.693 2.918.351 2.918 2.334 0 .276 0 2.008 1.972 2.008 2.026.031 2.026-1.678 2.026-2.008 0-.65.527-.9 1.177-.9H20M21 12a9 9 0 1 1-18 0 9 9 0 0 1 18 0Z" />
                        </svg>
                        WFO/WFH</button>
                    <button
                        class="w-full border-2 rounded-md shadow-md shadow-gray-100 font-bold py-2 text-xl">Admin</button>
                    <button
                        class="w-full border-2 rounded-md shadow-md shadow-gray-100 font-bold py-2 text-xl">Programmer</button>
                    <button
                        class="w-full border-2 rounded-md shadow-md shadow-gray-100 font-bold py-2 text-xl">Marketing</button>
                    <button
                        class="w-full border-2 rounded-md shadow-md shadow-gray-100 font-bold py-2 text-xl">Multimedia</button>
                    <button
                        class="w-full border-2 border-l-orange-500 rounded-md shadow-md shadow-gray-100 font-bold py-2 text-xl flex">
                        <svg class="w-7 h-7 mt-1 mx-4 text-orange-500 " aria-hidden="true"
                            xmlns="http://www.w3.org/2000/svg" width="24" height="24" fill="none"
                            viewBox="0 0 24 24">
                            <path stroke="currentColor" stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                d="M3.78552 9.5 12.7855 14l9-4.5-9-4.5-8.99998 4.5Zm0 0V17m3-8v6.2222c0 .3483 2 1.7778 5.99998 1.7778 4 0 6-1.3738 6-1.7778V11" />
                        </svg>
                        Graduate</button>
                </div>
            </div>
        </div>
        <div class="w-full flex text-center justify-center font-semibold text-xl border-b-4"
            style="font-family: 'Poppins', sans-serif;">
            <p class="py-8 border-b-4 border-orange-500 px-4 text-center">UMPAN LOWONGAN</p>
            <p class="ml-14 py-8  px-4 text-center">PENCARIAN BARU - BARU INI</p>
        </div>


        <div class="px-40 py-14" style="font-family: 'Poppins', sans-serif;">
            <p class="font-medium text-gray-500 ml-4">
                Lowongan berdasarkan pada aktivitas Anda di areakerja
            </p>

            <div id="main-container" class="flex justify-center gap-10 mt-6">
                <!-- Daftar Lowongan -->
                <div id="job-list" class="grid grid-cols-2 gap-10">
                    <!-- BOX 1 -->
                    <div tabindex="0" class="border-2 rounded-md py-6 px-10 focus:ring-4  job-box focus:ring-orange-500">
                        <div class="justify-between w-full flex relative">
                            <div
                                class="p-2 text-xs font-semibold rounded-md text-pink-600 bg-pink-300 w-max h-9 mt-3 text-center">
                                <p>
                                    dibutuhkan segera
                                </p>
                            </div>
                            <button class="dropdownBtn">
                                <svg class="w-12 h-12 text-gray-800 " aria-hidden="true"
                                    xmlns="http://www.w3.org/2000/svg" width="24" height="24" fill="none"
                                    viewBox="0 0 24 24">
                                    <path stroke="currentColor" stroke-linecap="round" stroke-width="2"
                                        d="M12 6h.01M12 12h.01M12 18h.01" />
                                </svg>
                            </button>
                            <div
                                class="dropdownMenu absolute hidden right-0 mt-10 w-40 bg-white text-gray-900 rounded-lg shadow-xl shadow-gray-300">

                                <div class="">
                                    <button data-value="linkedin"
                                        class="w-full flex text-left px-4 py-2 hover:bg-gray-100  rounded-t-lg">
                                        <svg class="w-5 h-5 text-white bg-black rounded-sm" aria-hidden="true"
                                            xmlns="http://www.w3.org/2000/svg" width="24" height="24"
                                            fill="currentColor" viewBox="0 0 24 24">
                                            <path fill-rule="evenodd"
                                                d="M12.51 8.796v1.697a3.738 3.738 0 0 1 3.288-1.684c3.455 0 4.202 2.16 4.202 4.97V19.5h-3.2v-5.072c0-1.21-.244-2.766-2.128-2.766-1.827 0-2.139 1.317-2.139 2.676V19.5h-3.19V8.796h3.168ZM7.2 6.106a1.61 1.61 0 0 1-.988 1.483 1.595 1.595 0 0 1-1.743-.348A1.607 1.607 0 0 1 5.6 4.5a1.601 1.601 0 0 1 1.6 1.606Z"
                                                clip-rule="evenodd" />
                                            <path d="M7.2 8.809H4V19.5h3.2V8.809Z" />
                                        </svg>
                                        <p class="ml-2">
                                            LinkedIn
                                        </p>
                                    </button>
                                </div>
                                <div>
                                    <button data-value="gmail"
                                        class="w-full text-left flex px-4 py-2 hover:bg-gray-100  ">
                                        <svg class="w-5 h-5 text-gray-800 mt-0.5" aria-hidden="true"
                                            xmlns="http://www.w3.org/2000/svg" width="24" height="24"
                                            fill="none" viewBox="0 0 24 24">
                                            <path stroke="currentColor" stroke-linecap="round" stroke-width="2"
                                                d="m3.5 5.5 7.893 6.036a1 1 0 0 0 1.214 0L20.5 5.5M4 19h16a1 1 0 0 0 1-1V6a1 1 0 0 0-1-1H4a1 1 0 0 0-1 1v12a1 1 0 0 0 1 1Z" />
                                        </svg>
                                        <p class="ml-2">
                                            Gmail
                                        </p>
                                    </button>
                                </div>
                                <div>
                                    <button data-value="website"
                                        class="w-full text-left flex px-4 py-2 hover:bg-gray-100  ">
                                        <svg class="w-5 h-5 text-gray-800 rotate-45 mt-0.5 " aria-hidden="true"
                                            xmlns="http://www.w3.org/2000/svg" width="24" height="24"
                                            fill="none" viewBox="0 0 24 24">
                                            <path stroke="currentColor" stroke-linecap="round" stroke-linejoin="round"
                                                stroke-width="2"
                                                d="M13.213 9.787a3.391 3.391 0 0 0-4.795 0l-3.425 3.426a3.39 3.39 0 0 0 4.795 4.794l.321-.304m-.321-4.49a3.39 3.39 0 0 0 4.795 0l3.424-3.426a3.39 3.39 0 0 0-4.794-4.795l-1.028.961" />
                                        </svg>

                                        <p class="ml-2">
                                            Website
                                        </p>
                                    </button>
                                </div>
                                <div>
                                    <button data-value="whatsapp"
                                        class="w-full text-left px-4 py-2 hover:bg-gray-100 flex mt-1.5  rounded-bl-lg rounded-br-lg">
                                        <svg class="w-5 h-5 text-gray-800 mt-0.5" aria-hidden="true"
                                            xmlns="http://www.w3.org/2000/svg" width="24" height="24"
                                            fill="none" viewBox="0 0 24 24">
                                            <path fill="currentColor" fill-rule="evenodd"
                                                d="M12 4a8 8 0 0 0-6.895 12.06l.569.718-.697 2.359 2.32-.648.379.243A8 8 0 1 0 12 4ZM2 12C2 6.477 6.477 2 12 2s10 4.477 10 10-4.477 10-10 10a9.96 9.96 0 0 1-5.016-1.347l-4.948 1.382 1.426-4.829-.006-.007-.033-.055A9.958 9.958 0 0 1 2 12Z"
                                                clip-rule="evenodd" />
                                            <path fill="currentColor"
                                                d="M16.735 13.492c-.038-.018-1.497-.736-1.756-.83a1.008 1.008 0 0 0-.34-.075c-.196 0-.362.098-.49.291-.146.217-.587.732-.723.886-.018.02-.042.045-.057.045-.013 0-.239-.093-.307-.123-1.564-.68-2.751-2.313-2.914-2.589-.023-.04-.024-.057-.024-.057.005-.021.058-.074.085-.101.08-.079.166-.182.249-.283l.117-.14c.121-.14.175-.25.237-.375l.033-.066a.68.68 0 0 0-.02-.64c-.034-.069-.65-1.555-.715-1.711-.158-.377-.366-.552-.655-.552-.027 0 0 0-.112.005-.137.005-.883.104-1.213.311-.35.22-.94.924-.94 2.16 0 1.112.705 2.162 1.008 2.561l.041.06c1.161 1.695 2.608 2.951 4.074 3.537 1.412.564 2.081.63 2.461.63.16 0 .288-.013.4-.024l.072-.007c.488-.043 1.56-.599 1.804-1.276.192-.534.243-1.117.115-1.329-.088-.144-.239-.216-.43-.308Z" />
                                        </svg>
                                        <p class="ml-2">
                                            Whatsapp
                                        </p>
                                    </button>
                                </div>
                            </div>

                        </div>
                        <div class="job-item">

                            <div class="mt-4 font-semibold job-title text-2xl">
                                Lead Graphic Designer - WFH
                            </div>
                            <div class="mt-2 font-medium text-gray-500">
                                <p>
                                    Matra Creative
                                </p>
                                <p class="job-city">
                                    Yogyakarta
                                </p>
                            </div>
                            <div class="p-2 text-lg font-semibold rounded-md text-gray-600 bg-gray-300 w-max mt-4">
                                Rp. 4.500.000 - Rp.7.000.000 per bulan
                            </div>
                            <div class="mt-4 flex">
                                <svg class="w-8 h-8 text-blue-500  rotate-90" aria-hidden="true"
                                    xmlns="http://www.w3.org/2000/svg" width="24" height="24" fill="none"
                                    viewBox="0 0 24 24">
                                    <path stroke="currentColor" stroke-linecap="round" stroke-linejoin="round"
                                        stroke-width="2" d="m12 18-7 3 7-18 7 18-7-3Zm0 0v-5" />
                                </svg>
                                <p class="ml-2 mt-0.5 font-medium text-xl">Lamar Dengan Cepat</p>
                            </div>
                            <ul class="list-outside list-disc ml-6 mt-4 font-medium text-gray-700">

                                <li>
                                    Gaji - Rp6.000.000 - Rp11.894.293 per bulan Tergantung Pengalaman.
                                </li>
                                <li>
                                    Anda harus menyelesaikan penilaian pra-wawancara singkat sebelum Anda diwawancara
                                </li>
                                <li>
                                    Bersamaan dengan penilaian pra-wawancara, Anda akan diminta untuk mengirimkan video
                                    berdurasi 1
                                    menit tentang diri Anda yang memperkenalkan diri kepada perusahaan (Rinciannya akan
                                    diberikan)
                                </li>
                            </ul>
                            <div class="mt-4">
                                <p class="text-md font-medium text-gray-600">Aktif 2 jam yang lalu</p>
                            </div>
                        </div>


                    </div>
                    <!-- BOX 2 -->
                    <div tabindex="0"
                        class="border-2 rounded-md py-6 px-10 focus:ring-4  job-box focus:ring-orange-500">
                        <div class="justify-between w-full flex relative">
                            <div
                                class="p-2 text-xs font-semibold rounded-md text-pink-600 bg-pink-300 w-max h-9 mt-3 text-center">
                                <p>
                                    dibutuhkan segera
                                </p>
                            </div>
                            <button class="dropdownBtn">
                                <svg class="w-12 h-12 text-gray-800 " aria-hidden="true"
                                    xmlns="http://www.w3.org/2000/svg" width="24" height="24" fill="none"
                                    viewBox="0 0 24 24">
                                    <path stroke="currentColor" stroke-linecap="round" stroke-width="2"
                                        d="M12 6h.01M12 12h.01M12 18h.01" />
                                </svg>
                            </button>
                            <div
                                class="dropdownMenu absolute hidden right-0 mt-10 w-40 bg-white text-gray-900 rounded-lg shadow-xl shadow-gray-300">

                                <div class="">
                                    <button data-value="linkedin"
                                        class="w-full flex text-left px-4 py-2 hover:bg-gray-100  rounded-t-lg">
                                        <svg class="w-5 h-5 text-white bg-black rounded-sm" aria-hidden="true"
                                            xmlns="http://www.w3.org/2000/svg" width="24" height="24"
                                            fill="currentColor" viewBox="0 0 24 24">
                                            <path fill-rule="evenodd"
                                                d="M12.51 8.796v1.697a3.738 3.738 0 0 1 3.288-1.684c3.455 0 4.202 2.16 4.202 4.97V19.5h-3.2v-5.072c0-1.21-.244-2.766-2.128-2.766-1.827 0-2.139 1.317-2.139 2.676V19.5h-3.19V8.796h3.168ZM7.2 6.106a1.61 1.61 0 0 1-.988 1.483 1.595 1.595 0 0 1-1.743-.348A1.607 1.607 0 0 1 5.6 4.5a1.601 1.601 0 0 1 1.6 1.606Z"
                                                clip-rule="evenodd" />
                                            <path d="M7.2 8.809H4V19.5h3.2V8.809Z" />
                                        </svg>
                                        <p class="ml-2">
                                            LinkedIn
                                        </p>
                                    </button>
                                </div>
                                <div>
                                    <button data-value="gmail"
                                        class="w-full text-left flex px-4 py-2 hover:bg-gray-100  ">
                                        <svg class="w-5 h-5 text-gray-800 mt-0.5" aria-hidden="true"
                                            xmlns="http://www.w3.org/2000/svg" width="24" height="24"
                                            fill="none" viewBox="0 0 24 24">
                                            <path stroke="currentColor" stroke-linecap="round" stroke-width="2"
                                                d="m3.5 5.5 7.893 6.036a1 1 0 0 0 1.214 0L20.5 5.5M4 19h16a1 1 0 0 0 1-1V6a1 1 0 0 0-1-1H4a1 1 0 0 0-1 1v12a1 1 0 0 0 1 1Z" />
                                        </svg>
                                        <p class="ml-2">
                                            Gmail
                                        </p>
                                    </button>
                                </div>
                                <div>
                                    <button data-value="website"
                                        class="w-full text-left flex px-4 py-2 hover:bg-gray-100  ">
                                        <svg class="w-5 h-5 text-gray-800 rotate-45 mt-0.5 " aria-hidden="true"
                                            xmlns="http://www.w3.org/2000/svg" width="24" height="24"
                                            fill="none" viewBox="0 0 24 24">
                                            <path stroke="currentColor" stroke-linecap="round" stroke-linejoin="round"
                                                stroke-width="2"
                                                d="M13.213 9.787a3.391 3.391 0 0 0-4.795 0l-3.425 3.426a3.39 3.39 0 0 0 4.795 4.794l.321-.304m-.321-4.49a3.39 3.39 0 0 0 4.795 0l3.424-3.426a3.39 3.39 0 0 0-4.794-4.795l-1.028.961" />
                                        </svg>

                                        <p class="ml-2">
                                            Website
                                        </p>
                                    </button>
                                </div>
                                <div>
                                    <button data-value="whatsapp"
                                        class="w-full text-left px-4 py-2 hover:bg-gray-100 flex mt-1.5  rounded-bl-lg rounded-br-lg">
                                        <svg class="w-5 h-5 text-gray-800 mt-0.5" aria-hidden="true"
                                            xmlns="http://www.w3.org/2000/svg" width="24" height="24"
                                            fill="none" viewBox="0 0 24 24">
                                            <path fill="currentColor" fill-rule="evenodd"
                                                d="M12 4a8 8 0 0 0-6.895 12.06l.569.718-.697 2.359 2.32-.648.379.243A8 8 0 1 0 12 4ZM2 12C2 6.477 6.477 2 12 2s10 4.477 10 10-4.477 10-10 10a9.96 9.96 0 0 1-5.016-1.347l-4.948 1.382 1.426-4.829-.006-.007-.033-.055A9.958 9.958 0 0 1 2 12Z"
                                                clip-rule="evenodd" />
                                            <path fill="currentColor"
                                                d="M16.735 13.492c-.038-.018-1.497-.736-1.756-.83a1.008 1.008 0 0 0-.34-.075c-.196 0-.362.098-.49.291-.146.217-.587.732-.723.886-.018.02-.042.045-.057.045-.013 0-.239-.093-.307-.123-1.564-.68-2.751-2.313-2.914-2.589-.023-.04-.024-.057-.024-.057.005-.021.058-.074.085-.101.08-.079.166-.182.249-.283l.117-.14c.121-.14.175-.25.237-.375l.033-.066a.68.68 0 0 0-.02-.64c-.034-.069-.65-1.555-.715-1.711-.158-.377-.366-.552-.655-.552-.027 0 0 0-.112.005-.137.005-.883.104-1.213.311-.35.22-.94.924-.94 2.16 0 1.112.705 2.162 1.008 2.561l.041.06c1.161 1.695 2.608 2.951 4.074 3.537 1.412.564 2.081.63 2.461.63.16 0 .288-.013.4-.024l.072-.007c.488-.043 1.56-.599 1.804-1.276.192-.534.243-1.117.115-1.329-.088-.144-.239-.216-.43-.308Z" />
                                        </svg>
                                        <p class="ml-2">
                                            Whatsapp
                                        </p>
                                    </button>
                                </div>
                            </div>

                        </div>
                        <div class="job-item">

                            <div class="mt-4 font-semibold job-title text-2xl">
                                UI/UX Desginer WFO
                            </div>
                            <div class="mt-2 font-medium text-gray-500">
                                <p>
                                    Permata
                                </p>
                                <p class="job-city">
                                    Jakarta
                                </p>
                            </div>
                            <div class="p-2 text-lg font-semibold rounded-md text-gray-600 bg-gray-300 w-max mt-4">
                                Rp. 7.000.000 - Rp.15.000.000 per bulan
                            </div>
                            <div class="mt-4 flex">
                                <svg class="w-8 h-8 text-blue-500  rotate-90" aria-hidden="true"
                                    xmlns="http://www.w3.org/2000/svg" width="24" height="24" fill="none"
                                    viewBox="0 0 24 24">
                                    <path stroke="currentColor" stroke-linecap="round" stroke-linejoin="round"
                                        stroke-width="2" d="m12 18-7 3 7-18 7 18-7-3Zm0 0v-5" />
                                </svg>
                                <p class="ml-2 mt-0.5 font-medium text-xl">Lamar Dengan Cepat</p>
                            </div>
                            <ul class="list-outside list-disc ml-6 mt-4 font-medium text-gray-700">

                                <li>
                                    Mengembangkan dan menerapkan pengujian kegunaan

                                </li>
                                <li>
                                    Komunikasikan konsep desain yang kompleks dan interaktif dengan jelas dan persuasif
                                </li>
                                <li>
                                    Menciptakan antarmuka dan pengalaman yang berpusat pada pengguna dengan mempertimbangkan
                                    analisis pasar, data, umpan balik pelanggan, riset pengguna, dan kendala/peluang teknis
                                </li>
                            </ul>
                            <div class="mt-4">
                                <p class="text-md font-medium text-gray-600">Aktif 1 hari yang lalu</p>
                            </div>
                        </div>


                    </div>
                    <!-- BOX 3 -->
                    <div tabindex="0"
                        class="border-2 rounded-md py-6 px-10 focus:ring-4  job-box  focus:ring-orange-500">
                        <div class="justify-between w-full flex relative">
                            <div
                                class="p-2 text-xs font-semibold rounded-md text-pink-600 bg-pink-300 w-max h-9 mt-3 text-center">
                                <p>
                                    dibutuhkan segera
                                </p>
                            </div>
                            <button class="dropdownBtn">
                                <svg class="w-12 h-12 text-gray-800 " aria-hidden="true"
                                    xmlns="http://www.w3.org/2000/svg" width="24" height="24" fill="none"
                                    viewBox="0 0 24 24">
                                    <path stroke="currentColor" stroke-linecap="round" stroke-width="2"
                                        d="M12 6h.01M12 12h.01M12 18h.01" />
                                </svg>
                            </button>
                            <div
                                class="dropdownMenu absolute hidden right-0 mt-10 w-40 bg-white text-gray-900 rounded-lg shadow-xl shadow-gray-300">

                                <div class="">
                                    <button data-value="linkedin"
                                        class="w-full flex text-left px-4 py-2 hover:bg-gray-100  rounded-t-lg">
                                        <svg class="w-5 h-5 text-white bg-black rounded-sm" aria-hidden="true"
                                            xmlns="http://www.w3.org/2000/svg" width="24" height="24"
                                            fill="currentColor" viewBox="0 0 24 24">
                                            <path fill-rule="evenodd"
                                                d="M12.51 8.796v1.697a3.738 3.738 0 0 1 3.288-1.684c3.455 0 4.202 2.16 4.202 4.97V19.5h-3.2v-5.072c0-1.21-.244-2.766-2.128-2.766-1.827 0-2.139 1.317-2.139 2.676V19.5h-3.19V8.796h3.168ZM7.2 6.106a1.61 1.61 0 0 1-.988 1.483 1.595 1.595 0 0 1-1.743-.348A1.607 1.607 0 0 1 5.6 4.5a1.601 1.601 0 0 1 1.6 1.606Z"
                                                clip-rule="evenodd" />
                                            <path d="M7.2 8.809H4V19.5h3.2V8.809Z" />
                                        </svg>
                                        <p class="ml-2">
                                            LinkedIn
                                        </p>
                                    </button>
                                </div>
                                <div>
                                    <button data-value="gmail"
                                        class="w-full text-left flex px-4 py-2 hover:bg-gray-100  ">
                                        <svg class="w-5 h-5 text-gray-800 mt-0.5" aria-hidden="true"
                                            xmlns="http://www.w3.org/2000/svg" width="24" height="24"
                                            fill="none" viewBox="0 0 24 24">
                                            <path stroke="currentColor" stroke-linecap="round" stroke-width="2"
                                                d="m3.5 5.5 7.893 6.036a1 1 0 0 0 1.214 0L20.5 5.5M4 19h16a1 1 0 0 0 1-1V6a1 1 0 0 0-1-1H4a1 1 0 0 0-1 1v12a1 1 0 0 0 1 1Z" />
                                        </svg>
                                        <p class="ml-2">
                                            Gmail
                                        </p>
                                    </button>
                                </div>
                                <div>
                                    <button data-value="website"
                                        class="w-full text-left flex px-4 py-2 hover:bg-gray-100  ">
                                        <svg class="w-5 h-5 text-gray-800 rotate-45 mt-0.5 " aria-hidden="true"
                                            xmlns="http://www.w3.org/2000/svg" width="24" height="24"
                                            fill="none" viewBox="0 0 24 24">
                                            <path stroke="currentColor" stroke-linecap="round" stroke-linejoin="round"
                                                stroke-width="2"
                                                d="M13.213 9.787a3.391 3.391 0 0 0-4.795 0l-3.425 3.426a3.39 3.39 0 0 0 4.795 4.794l.321-.304m-.321-4.49a3.39 3.39 0 0 0 4.795 0l3.424-3.426a3.39 3.39 0 0 0-4.794-4.795l-1.028.961" />
                                        </svg>

                                        <p class="ml-2">
                                            Website
                                        </p>
                                    </button>
                                </div>
                                <div>
                                    <button data-value="whatsapp"
                                        class="w-full text-left px-4 py-2 hover:bg-gray-100 flex mt-1.5  rounded-bl-lg rounded-br-lg">
                                        <svg class="w-5 h-5 text-gray-800 mt-0.5" aria-hidden="true"
                                            xmlns="http://www.w3.org/2000/svg" width="24" height="24"
                                            fill="none" viewBox="0 0 24 24">
                                            <path fill="currentColor" fill-rule="evenodd"
                                                d="M12 4a8 8 0 0 0-6.895 12.06l.569.718-.697 2.359 2.32-.648.379.243A8 8 0 1 0 12 4ZM2 12C2 6.477 6.477 2 12 2s10 4.477 10 10-4.477 10-10 10a9.96 9.96 0 0 1-5.016-1.347l-4.948 1.382 1.426-4.829-.006-.007-.033-.055A9.958 9.958 0 0 1 2 12Z"
                                                clip-rule="evenodd" />
                                            <path fill="currentColor"
                                                d="M16.735 13.492c-.038-.018-1.497-.736-1.756-.83a1.008 1.008 0 0 0-.34-.075c-.196 0-.362.098-.49.291-.146.217-.587.732-.723.886-.018.02-.042.045-.057.045-.013 0-.239-.093-.307-.123-1.564-.68-2.751-2.313-2.914-2.589-.023-.04-.024-.057-.024-.057.005-.021.058-.074.085-.101.08-.079.166-.182.249-.283l.117-.14c.121-.14.175-.25.237-.375l.033-.066a.68.68 0 0 0-.02-.64c-.034-.069-.65-1.555-.715-1.711-.158-.377-.366-.552-.655-.552-.027 0 0 0-.112.005-.137.005-.883.104-1.213.311-.35.22-.94.924-.94 2.16 0 1.112.705 2.162 1.008 2.561l.041.06c1.161 1.695 2.608 2.951 4.074 3.537 1.412.564 2.081.63 2.461.63.16 0 .288-.013.4-.024l.072-.007c.488-.043 1.56-.599 1.804-1.276.192-.534.243-1.117.115-1.329-.088-.144-.239-.216-.43-.308Z" />
                                        </svg>
                                        <p class="ml-2">
                                            Whatsapp
                                        </p>
                                    </button>
                                </div>
                            </div>

                        </div>
                        <div class="job-item">
                            <div class="mt-4 font-semibold job-title text-2xl">
                                Webflow Dev Expert
                            </div>
                            <div class="mt-2 font-medium text-gray-500">
                                <p>
                                    Capital Club
                                </p>
                                <p class="job-city">
                                    Jakarta
                                </p>
                            </div>
                            <div class="p-2 text-lg font-semibold rounded-md text-gray-600 bg-gray-300 w-max mt-4">
                                Rp.10.000.000 per bulan
                            </div>
                            <div class="mt-4 flex">
                                <svg class="w-8 h-8 text-blue-500  rotate-90" aria-hidden="true"
                                    xmlns="http://www.w3.org/2000/svg" width="24" height="24" fill="none"
                                    viewBox="0 0 24 24">
                                    <path stroke="currentColor" stroke-linecap="round" stroke-linejoin="round"
                                        stroke-width="2" d="m12 18-7 3 7-18 7 18-7-3Zm0 0v-5" />
                                </svg>
                                <p class="ml-2 mt-0.5 font-medium text-xl">Lamar Dengan Cepat</p>
                            </div>
                            <ul class="list-outside list-disc ml-6 mt-4 font-medium text-gray-700">

                                <li>
                                    Konversikan desain Figma secara efisien menjadi halaman Webflow yang berfungsi penuh
                                </li>
                                <li>
                                    Rancang dan terapkan berbagai halaman web berbasis Webflow, termasuk halaman beranda dan
                                    halaman arahan
                                </li>
                                <li>
                                    Berkolaborasi erat dengan tim media dan CCO untuk memastikan tujuan proyek tercapai dan
                                    harapan terlampaui
                                </li>
                            </ul>
                            <div class="mt-4">
                                <p class="text-md font-medium text-gray-600">Aktif 2 hari yang lalu</p>
                            </div>
                        </div>


                    </div>
                    <!-- BOX 4 -->
                    <div tabindex="0"
                        class="border-2 rounded-md py-6 px-10 focus:ring-4  job-box focus:ring-orange-500">
                        <div class="justify-between w-full flex relative">
                            <div
                                class="p-2 text-xs font-semibold rounded-md text-pink-600 bg-pink-300 w-max h-9 mt-3 text-center">
                                <p>
                                    dibutuhkan segera
                                </p>
                            </div>
                            <button class="dropdownBtn">
                                <svg class="w-12 h-12 text-gray-800 " aria-hidden="true"
                                    xmlns="http://www.w3.org/2000/svg" width="24" height="24" fill="none"
                                    viewBox="0 0 24 24">
                                    <path stroke="currentColor" stroke-linecap="round" stroke-width="2"
                                        d="M12 6h.01M12 12h.01M12 18h.01" />
                                </svg>
                            </button>
                            <div
                                class="dropdownMenu absolute hidden right-0 mt-10 w-40 bg-white text-gray-900 rounded-lg shadow-xl shadow-gray-300">

                                <div class="">
                                    <button data-value="linkedin"
                                        class="w-full flex text-left px-4 py-2 hover:bg-gray-100  rounded-t-lg">
                                        <svg class="w-5 h-5 text-white bg-black rounded-sm" aria-hidden="true"
                                            xmlns="http://www.w3.org/2000/svg" width="24" height="24"
                                            fill="currentColor" viewBox="0 0 24 24">
                                            <path fill-rule="evenodd"
                                                d="M12.51 8.796v1.697a3.738 3.738 0 0 1 3.288-1.684c3.455 0 4.202 2.16 4.202 4.97V19.5h-3.2v-5.072c0-1.21-.244-2.766-2.128-2.766-1.827 0-2.139 1.317-2.139 2.676V19.5h-3.19V8.796h3.168ZM7.2 6.106a1.61 1.61 0 0 1-.988 1.483 1.595 1.595 0 0 1-1.743-.348A1.607 1.607 0 0 1 5.6 4.5a1.601 1.601 0 0 1 1.6 1.606Z"
                                                clip-rule="evenodd" />
                                            <path d="M7.2 8.809H4V19.5h3.2V8.809Z" />
                                        </svg>
                                        <p class="ml-2">
                                            LinkedIn
                                        </p>
                                    </button>
                                </div>
                                <div>
                                    <button data-value="gmail"
                                        class="w-full text-left flex px-4 py-2 hover:bg-gray-100  ">
                                        <svg class="w-5 h-5 text-gray-800 mt-0.5" aria-hidden="true"
                                            xmlns="http://www.w3.org/2000/svg" width="24" height="24"
                                            fill="none" viewBox="0 0 24 24">
                                            <path stroke="currentColor" stroke-linecap="round" stroke-width="2"
                                                d="m3.5 5.5 7.893 6.036a1 1 0 0 0 1.214 0L20.5 5.5M4 19h16a1 1 0 0 0 1-1V6a1 1 0 0 0-1-1H4a1 1 0 0 0-1 1v12a1 1 0 0 0 1 1Z" />
                                        </svg>
                                        <p class="ml-2">
                                            Gmail
                                        </p>
                                    </button>
                                </div>
                                <div>
                                    <button data-value="website"
                                        class="w-full text-left flex px-4 py-2 hover:bg-gray-100  ">
                                        <svg class="w-5 h-5 text-gray-800 rotate-45 mt-0.5 " aria-hidden="true"
                                            xmlns="http://www.w3.org/2000/svg" width="24" height="24"
                                            fill="none" viewBox="0 0 24 24">
                                            <path stroke="currentColor" stroke-linecap="round" stroke-linejoin="round"
                                                stroke-width="2"
                                                d="M13.213 9.787a3.391 3.391 0 0 0-4.795 0l-3.425 3.426a3.39 3.39 0 0 0 4.795 4.794l.321-.304m-.321-4.49a3.39 3.39 0 0 0 4.795 0l3.424-3.426a3.39 3.39 0 0 0-4.794-4.795l-1.028.961" />
                                        </svg>

                                        <p class="ml-2">
                                            Website
                                        </p>
                                    </button>
                                </div>
                                <div>
                                    <button data-value="whatsapp"
                                        class="w-full text-left px-4 py-2 hover:bg-gray-100 flex mt-1.5  rounded-bl-lg rounded-br-lg">
                                        <svg class="w-5 h-5 text-gray-800 mt-0.5" aria-hidden="true"
                                            xmlns="http://www.w3.org/2000/svg" width="24" height="24"
                                            fill="none" viewBox="0 0 24 24">
                                            <path fill="currentColor" fill-rule="evenodd"
                                                d="M12 4a8 8 0 0 0-6.895 12.06l.569.718-.697 2.359 2.32-.648.379.243A8 8 0 1 0 12 4ZM2 12C2 6.477 6.477 2 12 2s10 4.477 10 10-4.477 10-10 10a9.96 9.96 0 0 1-5.016-1.347l-4.948 1.382 1.426-4.829-.006-.007-.033-.055A9.958 9.958 0 0 1 2 12Z"
                                                clip-rule="evenodd" />
                                            <path fill="currentColor"
                                                d="M16.735 13.492c-.038-.018-1.497-.736-1.756-.83a1.008 1.008 0 0 0-.34-.075c-.196 0-.362.098-.49.291-.146.217-.587.732-.723.886-.018.02-.042.045-.057.045-.013 0-.239-.093-.307-.123-1.564-.68-2.751-2.313-2.914-2.589-.023-.04-.024-.057-.024-.057.005-.021.058-.074.085-.101.08-.079.166-.182.249-.283l.117-.14c.121-.14.175-.25.237-.375l.033-.066a.68.68 0 0 0-.02-.64c-.034-.069-.65-1.555-.715-1.711-.158-.377-.366-.552-.655-.552-.027 0 0 0-.112.005-.137.005-.883.104-1.213.311-.35.22-.94.924-.94 2.16 0 1.112.705 2.162 1.008 2.561l.041.06c1.161 1.695 2.608 2.951 4.074 3.537 1.412.564 2.081.63 2.461.63.16 0 .288-.013.4-.024l.072-.007c.488-.043 1.56-.599 1.804-1.276.192-.534.243-1.117.115-1.329-.088-.144-.239-.216-.43-.308Z" />
                                        </svg>
                                        <p class="ml-2">
                                            Whatsapp
                                        </p>
                                    </button>
                                </div>
                            </div>
                        </div>
                        <div class="job-item">

                            <div class="mt-4 font-semibold job-title text-2xl">
                                Lead Graphic Designer - WFH
                            </div>
                            <div class="mt-2 font-medium text-gray-500">
                                <p>
                                    Matra Creative
                                </p>
                                <p class="job-city">
                                    Yogyakarta
                                </p>
                            </div>
                            <div class="p-2 text-lg font-semibold rounded-md text-gray-600 bg-gray-300 w-max mt-4">
                                Rp. 4.500.000 - Rp.7.000.000 per bulan
                            </div>
                            <div class="mt-4 flex">
                                <svg class="w-8 h-8 text-blue-500  rotate-90" aria-hidden="true"
                                    xmlns="http://www.w3.org/2000/svg" width="24" height="24" fill="none"
                                    viewBox="0 0 24 24">
                                    <path stroke="currentColor" stroke-linecap="round" stroke-linejoin="round"
                                        stroke-width="2" d="m12 18-7 3 7-18 7 18-7-3Zm0 0v-5" />
                                </svg>
                                <p class="ml-2 mt-0.5 font-medium text-xl">Lamar Dengan Cepat</p>
                            </div>
                            <ul class="list-outside list-disc ml-6 mt-4 font-medium text-gray-700">

                                <li>
                                    Gaji - Rp6.000.000 - Rp11.894.293 per bulan Tergantung Pengalaman.
                                </li>
                                <li>
                                    Anda harus menyelesaikan penilaian pra-wawancara singkat sebelum Anda diwawancara
                                </li>
                                <li>
                                    Bersamaan dengan penilaian pra-wawancara, Anda akan diminta untuk mengirimkan video
                                    berdurasi 1
                                    menit tentang diri Anda yang memperkenalkan diri kepada perusahaan (Rinciannya akan
                                    diberikan)
                                </li>
                            </ul>
                            <div class="mt-4">
                                <p class="text-md font-medium text-gray-600">Aktif 2 jam yang lalu</p>
                            </div>
                        </div>


                    </div>
                    <div tabindex="0"
                        class="border-2 rounded-md py-6 px-10 focus:ring-4  job-box focus:ring-orange-500">
                        <div class="justify-between w-full flex relative">
                            <div
                                class="p-2 text-xs font-semibold rounded-md text-pink-600 bg-pink-300 w-max h-9 mt-3 text-center">
                                <p>
                                    dibutuhkan segera
                                </p>
                            </div>
                            <button class="dropdownBtn">
                                <svg class="w-12 h-12 text-gray-800 " aria-hidden="true"
                                    xmlns="http://www.w3.org/2000/svg" width="24" height="24" fill="none"
                                    viewBox="0 0 24 24">
                                    <path stroke="currentColor" stroke-linecap="round" stroke-width="2"
                                        d="M12 6h.01M12 12h.01M12 18h.01" />
                                </svg>
                            </button>
                            <div
                                class="dropdownMenu absolute hidden right-0 mt-10 w-40 bg-white text-gray-900 rounded-lg shadow-xl shadow-gray-300">

                                <div class="">
                                    <button data-value="linkedin"
                                        class="w-full flex text-left px-4 py-2 hover:bg-gray-100  rounded-t-lg">
                                        <svg class="w-5 h-5 text-white bg-black rounded-sm" aria-hidden="true"
                                            xmlns="http://www.w3.org/2000/svg" width="24" height="24"
                                            fill="currentColor" viewBox="0 0 24 24">
                                            <path fill-rule="evenodd"
                                                d="M12.51 8.796v1.697a3.738 3.738 0 0 1 3.288-1.684c3.455 0 4.202 2.16 4.202 4.97V19.5h-3.2v-5.072c0-1.21-.244-2.766-2.128-2.766-1.827 0-2.139 1.317-2.139 2.676V19.5h-3.19V8.796h3.168ZM7.2 6.106a1.61 1.61 0 0 1-.988 1.483 1.595 1.595 0 0 1-1.743-.348A1.607 1.607 0 0 1 5.6 4.5a1.601 1.601 0 0 1 1.6 1.606Z"
                                                clip-rule="evenodd" />
                                            <path d="M7.2 8.809H4V19.5h3.2V8.809Z" />
                                        </svg>
                                        <p class="ml-2">
                                            LinkedIn
                                        </p>
                                    </button>
                                </div>
                                <div>
                                    <button data-value="gmail"
                                        class="w-full text-left flex px-4 py-2 hover:bg-gray-100  ">
                                        <svg class="w-5 h-5 text-gray-800 mt-0.5" aria-hidden="true"
                                            xmlns="http://www.w3.org/2000/svg" width="24" height="24"
                                            fill="none" viewBox="0 0 24 24">
                                            <path stroke="currentColor" stroke-linecap="round" stroke-width="2"
                                                d="m3.5 5.5 7.893 6.036a1 1 0 0 0 1.214 0L20.5 5.5M4 19h16a1 1 0 0 0 1-1V6a1 1 0 0 0-1-1H4a1 1 0 0 0-1 1v12a1 1 0 0 0 1 1Z" />
                                        </svg>
                                        <p class="ml-2">
                                            Gmail
                                        </p>
                                    </button>
                                </div>
                                <div>
                                    <button data-value="website"
                                        class="w-full text-left flex px-4 py-2 hover:bg-gray-100  ">
                                        <svg class="w-5 h-5 text-gray-800 rotate-45 mt-0.5 " aria-hidden="true"
                                            xmlns="http://www.w3.org/2000/svg" width="24" height="24"
                                            fill="none" viewBox="0 0 24 24">
                                            <path stroke="currentColor" stroke-linecap="round" stroke-linejoin="round"
                                                stroke-width="2"
                                                d="M13.213 9.787a3.391 3.391 0 0 0-4.795 0l-3.425 3.426a3.39 3.39 0 0 0 4.795 4.794l.321-.304m-.321-4.49a3.39 3.39 0 0 0 4.795 0l3.424-3.426a3.39 3.39 0 0 0-4.794-4.795l-1.028.961" />
                                        </svg>

                                        <p class="ml-2">
                                            Website
                                        </p>
                                    </button>
                                </div>
                                <div>
                                    <button data-value="whatsapp"
                                        class="w-full text-left px-4 py-2 hover:bg-gray-100 flex mt-1.5  rounded-bl-lg rounded-br-lg">
                                        <svg class="w-5 h-5 text-gray-800 mt-0.5" aria-hidden="true"
                                            xmlns="http://www.w3.org/2000/svg" width="24" height="24"
                                            fill="none" viewBox="0 0 24 24">
                                            <path fill="currentColor" fill-rule="evenodd"
                                                d="M12 4a8 8 0 0 0-6.895 12.06l.569.718-.697 2.359 2.32-.648.379.243A8 8 0 1 0 12 4ZM2 12C2 6.477 6.477 2 12 2s10 4.477 10 10-4.477 10-10 10a9.96 9.96 0 0 1-5.016-1.347l-4.948 1.382 1.426-4.829-.006-.007-.033-.055A9.958 9.958 0 0 1 2 12Z"
                                                clip-rule="evenodd" />
                                            <path fill="currentColor"
                                                d="M16.735 13.492c-.038-.018-1.497-.736-1.756-.83a1.008 1.008 0 0 0-.34-.075c-.196 0-.362.098-.49.291-.146.217-.587.732-.723.886-.018.02-.042.045-.057.045-.013 0-.239-.093-.307-.123-1.564-.68-2.751-2.313-2.914-2.589-.023-.04-.024-.057-.024-.057.005-.021.058-.074.085-.101.08-.079.166-.182.249-.283l.117-.14c.121-.14.175-.25.237-.375l.033-.066a.68.68 0 0 0-.02-.64c-.034-.069-.65-1.555-.715-1.711-.158-.377-.366-.552-.655-.552-.027 0 0 0-.112.005-.137.005-.883.104-1.213.311-.35.22-.94.924-.94 2.16 0 1.112.705 2.162 1.008 2.561l.041.06c1.161 1.695 2.608 2.951 4.074 3.537 1.412.564 2.081.63 2.461.63.16 0 .288-.013.4-.024l.072-.007c.488-.043 1.56-.599 1.804-1.276.192-.534.243-1.117.115-1.329-.088-.144-.239-.216-.43-.308Z" />
                                        </svg>
                                        <p class="ml-2">
                                            Whatsapp
                                        </p>
                                    </button>
                                </div>
                            </div>

                        </div>
                        <div class="job-item">

                            <div class="mt-4 font-semibold job-title text-2xl">
                                Lead Graphic Designer - WFH
                            </div>
                            <div class="mt-2 font-medium text-gray-500">
                                <p>
                                    Matra Creative
                                </p>
                                <p class="job-city">
                                    Yogyakarta
                                </p>
                            </div>
                            <div class="p-2 text-lg font-semibold rounded-md text-gray-600 bg-gray-300 w-max mt-4">
                                Rp. 4.500.000 - Rp.7.000.000 per bulan
                            </div>
                            <div class="mt-4 flex">
                                <svg class="w-8 h-8 text-blue-500  rotate-90" aria-hidden="true"
                                    xmlns="http://www.w3.org/2000/svg" width="24" height="24" fill="none"
                                    viewBox="0 0 24 24">
                                    <path stroke="currentColor" stroke-linecap="round" stroke-linejoin="round"
                                        stroke-width="2" d="m12 18-7 3 7-18 7 18-7-3Zm0 0v-5" />
                                </svg>
                                <p class="ml-2 mt-0.5 font-medium text-xl">Lamar Dengan Cepat</p>
                            </div>
                            <ul class="list-outside list-disc ml-6 mt-4 font-medium text-gray-700">

                                <li>
                                    Gaji - Rp6.000.000 - Rp11.894.293 per bulan Tergantung Pengalaman.
                                </li>
                                <li>
                                    Anda harus menyelesaikan penilaian pra-wawancara singkat sebelum Anda diwawancara
                                </li>
                                <li>
                                    Bersamaan dengan penilaian pra-wawancara, Anda akan diminta untuk mengirimkan video
                                    berdurasi 1
                                    menit tentang diri Anda yang memperkenalkan diri kepada perusahaan (Rinciannya akan
                                    diberikan)
                                </li>
                            </ul>
                            <div class="mt-4">
                                <p class="text-md font-medium text-gray-600">Aktif 2 jam yang lalu</p>
                            </div>
                        </div>


                    </div>
                    <!-- BOX 2 -->
                    <div tabindex="0"
                        class="border-2 rounded-md py-6 px-10 focus:ring-4  job-box focus:ring-orange-500">
                        <div class="justify-between w-full flex relative">
                            <div
                                class="p-2 text-xs font-semibold rounded-md text-pink-600 bg-pink-300 w-max h-9 mt-3 text-center">
                                <p>
                                    dibutuhkan segera
                                </p>
                            </div>
                            <button class="dropdownBtn">
                                <svg class="w-12 h-12 text-gray-800 " aria-hidden="true"
                                    xmlns="http://www.w3.org/2000/svg" width="24" height="24" fill="none"
                                    viewBox="0 0 24 24">
                                    <path stroke="currentColor" stroke-linecap="round" stroke-width="2"
                                        d="M12 6h.01M12 12h.01M12 18h.01" />
                                </svg>
                            </button>
                            <div
                                class="dropdownMenu absolute hidden right-0 mt-10 w-40 bg-white text-gray-900 rounded-lg shadow-xl shadow-gray-300">

                                <div class="">
                                    <button data-value="linkedin"
                                        class="w-full flex text-left px-4 py-2 hover:bg-gray-100  rounded-t-lg">
                                        <svg class="w-5 h-5 text-white bg-black rounded-sm" aria-hidden="true"
                                            xmlns="http://www.w3.org/2000/svg" width="24" height="24"
                                            fill="currentColor" viewBox="0 0 24 24">
                                            <path fill-rule="evenodd"
                                                d="M12.51 8.796v1.697a3.738 3.738 0 0 1 3.288-1.684c3.455 0 4.202 2.16 4.202 4.97V19.5h-3.2v-5.072c0-1.21-.244-2.766-2.128-2.766-1.827 0-2.139 1.317-2.139 2.676V19.5h-3.19V8.796h3.168ZM7.2 6.106a1.61 1.61 0 0 1-.988 1.483 1.595 1.595 0 0 1-1.743-.348A1.607 1.607 0 0 1 5.6 4.5a1.601 1.601 0 0 1 1.6 1.606Z"
                                                clip-rule="evenodd" />
                                            <path d="M7.2 8.809H4V19.5h3.2V8.809Z" />
                                        </svg>
                                        <p class="ml-2">
                                            LinkedIn
                                        </p>
                                    </button>
                                </div>
                                <div>
                                    <button data-value="gmail"
                                        class="w-full text-left flex px-4 py-2 hover:bg-gray-100  ">
                                        <svg class="w-5 h-5 text-gray-800 mt-0.5" aria-hidden="true"
                                            xmlns="http://www.w3.org/2000/svg" width="24" height="24"
                                            fill="none" viewBox="0 0 24 24">
                                            <path stroke="currentColor" stroke-linecap="round" stroke-width="2"
                                                d="m3.5 5.5 7.893 6.036a1 1 0 0 0 1.214 0L20.5 5.5M4 19h16a1 1 0 0 0 1-1V6a1 1 0 0 0-1-1H4a1 1 0 0 0-1 1v12a1 1 0 0 0 1 1Z" />
                                        </svg>
                                        <p class="ml-2">
                                            Gmail
                                        </p>
                                    </button>
                                </div>
                                <div>
                                    <button data-value="website"
                                        class="w-full text-left flex px-4 py-2 hover:bg-gray-100  ">
                                        <svg class="w-5 h-5 text-gray-800 rotate-45 mt-0.5 " aria-hidden="true"
                                            xmlns="http://www.w3.org/2000/svg" width="24" height="24"
                                            fill="none" viewBox="0 0 24 24">
                                            <path stroke="currentColor" stroke-linecap="round" stroke-linejoin="round"
                                                stroke-width="2"
                                                d="M13.213 9.787a3.391 3.391 0 0 0-4.795 0l-3.425 3.426a3.39 3.39 0 0 0 4.795 4.794l.321-.304m-.321-4.49a3.39 3.39 0 0 0 4.795 0l3.424-3.426a3.39 3.39 0 0 0-4.794-4.795l-1.028.961" />
                                        </svg>

                                        <p class="ml-2">
                                            Website
                                        </p>
                                    </button>
                                </div>
                                <div>
                                    <button data-value="whatsapp"
                                        class="w-full text-left px-4 py-2 hover:bg-gray-100 flex mt-1.5  rounded-bl-lg rounded-br-lg">
                                        <svg class="w-5 h-5 text-gray-800 mt-0.5" aria-hidden="true"
                                            xmlns="http://www.w3.org/2000/svg" width="24" height="24"
                                            fill="none" viewBox="0 0 24 24">
                                            <path fill="currentColor" fill-rule="evenodd"
                                                d="M12 4a8 8 0 0 0-6.895 12.06l.569.718-.697 2.359 2.32-.648.379.243A8 8 0 1 0 12 4ZM2 12C2 6.477 6.477 2 12 2s10 4.477 10 10-4.477 10-10 10a9.96 9.96 0 0 1-5.016-1.347l-4.948 1.382 1.426-4.829-.006-.007-.033-.055A9.958 9.958 0 0 1 2 12Z"
                                                clip-rule="evenodd" />
                                            <path fill="currentColor"
                                                d="M16.735 13.492c-.038-.018-1.497-.736-1.756-.83a1.008 1.008 0 0 0-.34-.075c-.196 0-.362.098-.49.291-.146.217-.587.732-.723.886-.018.02-.042.045-.057.045-.013 0-.239-.093-.307-.123-1.564-.68-2.751-2.313-2.914-2.589-.023-.04-.024-.057-.024-.057.005-.021.058-.074.085-.101.08-.079.166-.182.249-.283l.117-.14c.121-.14.175-.25.237-.375l.033-.066a.68.68 0 0 0-.02-.64c-.034-.069-.65-1.555-.715-1.711-.158-.377-.366-.552-.655-.552-.027 0 0 0-.112.005-.137.005-.883.104-1.213.311-.35.22-.94.924-.94 2.16 0 1.112.705 2.162 1.008 2.561l.041.06c1.161 1.695 2.608 2.951 4.074 3.537 1.412.564 2.081.63 2.461.63.16 0 .288-.013.4-.024l.072-.007c.488-.043 1.56-.599 1.804-1.276.192-.534.243-1.117.115-1.329-.088-.144-.239-.216-.43-.308Z" />
                                        </svg>
                                        <p class="ml-2">
                                            Whatsapp
                                        </p>
                                    </button>
                                </div>
                            </div>

                        </div>
                        <div class="job-item">

                            <div class="mt-4 font-semibold job-title text-2xl">
                                UI/UX Desginer WFO
                            </div>
                            <div class="mt-2 font-medium text-gray-500">
                                <p>
                                    Permata
                                </p>
                                <p class="job-city">
                                    Jakarta
                                </p>
                            </div>
                            <div class="p-2 text-lg font-semibold rounded-md text-gray-600 bg-gray-300 w-max mt-4">
                                Rp. 7.000.000 - Rp.15.000.000 per bulan
                            </div>
                            <div class="mt-4 flex">
                                <svg class="w-8 h-8 text-blue-500  rotate-90" aria-hidden="true"
                                    xmlns="http://www.w3.org/2000/svg" width="24" height="24" fill="none"
                                    viewBox="0 0 24 24">
                                    <path stroke="currentColor" stroke-linecap="round" stroke-linejoin="round"
                                        stroke-width="2" d="m12 18-7 3 7-18 7 18-7-3Zm0 0v-5" />
                                </svg>
                                <p class="ml-2 mt-0.5 font-medium text-xl">Lamar Dengan Cepat</p>
                            </div>
                            <ul class="list-outside list-disc ml-6 mt-4 font-medium text-gray-700">

                                <li>
                                    Mengembangkan dan menerapkan pengujian kegunaan

                                </li>
                                <li>
                                    Komunikasikan konsep desain yang kompleks dan interaktif dengan jelas dan persuasif
                                </li>
                                <li>
                                    Menciptakan antarmuka dan pengalaman yang berpusat pada pengguna dengan mempertimbangkan
                                    analisis pasar, data, umpan balik pelanggan, riset pengguna, dan kendala/peluang teknis
                                </li>
                            </ul>
                            <div class="mt-4">
                                <p class="text-md font-medium text-gray-600">Aktif 1 hari yang lalu</p>
                            </div>
                        </div>


                    </div>
                    <!-- BOX 3 -->
                    <div tabindex="0"
                        class="border-2 rounded-md py-6 px-10 focus:ring-4  job-box  focus:ring-orange-500">
                        <div class="justify-between w-full flex relative">
                            <div
                                class="p-2 text-xs font-semibold rounded-md text-pink-600 bg-pink-300 w-max h-9 mt-3 text-center">
                                <p>
                                    dibutuhkan segera
                                </p>
                            </div>
                            <button class="dropdownBtn">
                                <svg class="w-12 h-12 text-gray-800 " aria-hidden="true"
                                    xmlns="http://www.w3.org/2000/svg" width="24" height="24" fill="none"
                                    viewBox="0 0 24 24">
                                    <path stroke="currentColor" stroke-linecap="round" stroke-width="2"
                                        d="M12 6h.01M12 12h.01M12 18h.01" />
                                </svg>
                            </button>
                            <div
                                class="dropdownMenu absolute hidden right-0 mt-10 w-40 bg-white text-gray-900 rounded-lg shadow-xl shadow-gray-300">

                                <div class="">
                                    <button data-value="linkedin"
                                        class="w-full flex text-left px-4 py-2 hover:bg-gray-100  rounded-t-lg">
                                        <svg class="w-5 h-5 text-white bg-black rounded-sm" aria-hidden="true"
                                            xmlns="http://www.w3.org/2000/svg" width="24" height="24"
                                            fill="currentColor" viewBox="0 0 24 24">
                                            <path fill-rule="evenodd"
                                                d="M12.51 8.796v1.697a3.738 3.738 0 0 1 3.288-1.684c3.455 0 4.202 2.16 4.202 4.97V19.5h-3.2v-5.072c0-1.21-.244-2.766-2.128-2.766-1.827 0-2.139 1.317-2.139 2.676V19.5h-3.19V8.796h3.168ZM7.2 6.106a1.61 1.61 0 0 1-.988 1.483 1.595 1.595 0 0 1-1.743-.348A1.607 1.607 0 0 1 5.6 4.5a1.601 1.601 0 0 1 1.6 1.606Z"
                                                clip-rule="evenodd" />
                                            <path d="M7.2 8.809H4V19.5h3.2V8.809Z" />
                                        </svg>
                                        <p class="ml-2">
                                            LinkedIn
                                        </p>
                                    </button>
                                </div>
                                <div>
                                    <button data-value="gmail"
                                        class="w-full text-left flex px-4 py-2 hover:bg-gray-100  ">
                                        <svg class="w-5 h-5 text-gray-800 mt-0.5" aria-hidden="true"
                                            xmlns="http://www.w3.org/2000/svg" width="24" height="24"
                                            fill="none" viewBox="0 0 24 24">
                                            <path stroke="currentColor" stroke-linecap="round" stroke-width="2"
                                                d="m3.5 5.5 7.893 6.036a1 1 0 0 0 1.214 0L20.5 5.5M4 19h16a1 1 0 0 0 1-1V6a1 1 0 0 0-1-1H4a1 1 0 0 0-1 1v12a1 1 0 0 0 1 1Z" />
                                        </svg>
                                        <p class="ml-2">
                                            Gmail
                                        </p>
                                    </button>
                                </div>
                                <div>
                                    <button data-value="website"
                                        class="w-full text-left flex px-4 py-2 hover:bg-gray-100  ">
                                        <svg class="w-5 h-5 text-gray-800 rotate-45 mt-0.5 " aria-hidden="true"
                                            xmlns="http://www.w3.org/2000/svg" width="24" height="24"
                                            fill="none" viewBox="0 0 24 24">
                                            <path stroke="currentColor" stroke-linecap="round" stroke-linejoin="round"
                                                stroke-width="2"
                                                d="M13.213 9.787a3.391 3.391 0 0 0-4.795 0l-3.425 3.426a3.39 3.39 0 0 0 4.795 4.794l.321-.304m-.321-4.49a3.39 3.39 0 0 0 4.795 0l3.424-3.426a3.39 3.39 0 0 0-4.794-4.795l-1.028.961" />
                                        </svg>

                                        <p class="ml-2">
                                            Website
                                        </p>
                                    </button>
                                </div>
                                <div>
                                    <button data-value="whatsapp"
                                        class="w-full text-left px-4 py-2 hover:bg-gray-100 flex mt-1.5  rounded-bl-lg rounded-br-lg">
                                        <svg class="w-5 h-5 text-gray-800 mt-0.5" aria-hidden="true"
                                            xmlns="http://www.w3.org/2000/svg" width="24" height="24"
                                            fill="none" viewBox="0 0 24 24">
                                            <path fill="currentColor" fill-rule="evenodd"
                                                d="M12 4a8 8 0 0 0-6.895 12.06l.569.718-.697 2.359 2.32-.648.379.243A8 8 0 1 0 12 4ZM2 12C2 6.477 6.477 2 12 2s10 4.477 10 10-4.477 10-10 10a9.96 9.96 0 0 1-5.016-1.347l-4.948 1.382 1.426-4.829-.006-.007-.033-.055A9.958 9.958 0 0 1 2 12Z"
                                                clip-rule="evenodd" />
                                            <path fill="currentColor"
                                                d="M16.735 13.492c-.038-.018-1.497-.736-1.756-.83a1.008 1.008 0 0 0-.34-.075c-.196 0-.362.098-.49.291-.146.217-.587.732-.723.886-.018.02-.042.045-.057.045-.013 0-.239-.093-.307-.123-1.564-.68-2.751-2.313-2.914-2.589-.023-.04-.024-.057-.024-.057.005-.021.058-.074.085-.101.08-.079.166-.182.249-.283l.117-.14c.121-.14.175-.25.237-.375l.033-.066a.68.68 0 0 0-.02-.64c-.034-.069-.65-1.555-.715-1.711-.158-.377-.366-.552-.655-.552-.027 0 0 0-.112.005-.137.005-.883.104-1.213.311-.35.22-.94.924-.94 2.16 0 1.112.705 2.162 1.008 2.561l.041.06c1.161 1.695 2.608 2.951 4.074 3.537 1.412.564 2.081.63 2.461.63.16 0 .288-.013.4-.024l.072-.007c.488-.043 1.56-.599 1.804-1.276.192-.534.243-1.117.115-1.329-.088-.144-.239-.216-.43-.308Z" />
                                        </svg>
                                        <p class="ml-2">
                                            Whatsapp
                                        </p>
                                    </button>
                                </div>
                            </div>

                        </div>
                        <div class="job-item">
                            <div class="mt-4 font-semibold job-title text-2xl">
                                Webflow Dev Expert
                            </div>
                            <div class="mt-2 font-medium text-gray-500">
                                <p>
                                    Capital Club
                                </p>
                                <p class="job-city">
                                    Jakarta
                                </p>
                            </div>
                            <div class="p-2 text-lg font-semibold rounded-md text-gray-600 bg-gray-300 w-max mt-4">
                                Rp.10.000.000 per bulan
                            </div>
                            <div class="mt-4 flex">
                                <svg class="w-8 h-8 text-blue-500  rotate-90" aria-hidden="true"
                                    xmlns="http://www.w3.org/2000/svg" width="24" height="24" fill="none"
                                    viewBox="0 0 24 24">
                                    <path stroke="currentColor" stroke-linecap="round" stroke-linejoin="round"
                                        stroke-width="2" d="m12 18-7 3 7-18 7 18-7-3Zm0 0v-5" />
                                </svg>
                                <p class="ml-2 mt-0.5 font-medium text-xl">Lamar Dengan Cepat</p>
                            </div>
                            <ul class="list-outside list-disc ml-6 mt-4 font-medium text-gray-700">

                                <li>
                                    Konversikan desain Figma secara efisien menjadi halaman Webflow yang berfungsi penuh
                                </li>
                                <li>
                                    Rancang dan terapkan berbagai halaman web berbasis Webflow, termasuk halaman beranda dan
                                    halaman arahan
                                </li>
                                <li>
                                    Berkolaborasi erat dengan tim media dan CCO untuk memastikan tujuan proyek tercapai dan
                                    harapan terlampaui
                                </li>
                            </ul>
                            <div class="mt-4">
                                <p class="text-md font-medium text-gray-600">Aktif 2 hari yang lalu</p>
                            </div>
                        </div>


                    </div>
                    <!-- BOX 4 -->
                    <div tabindex="0"
                        class="border-2 rounded-md py-6 px-10 focus:ring-4  job-box focus:ring-orange-500">
                        <div class="justify-between w-full flex relative">
                            <div
                                class="p-2 text-xs font-semibold rounded-md text-pink-600 bg-pink-300 w-max h-9 mt-3 text-center">
                                <p>
                                    dibutuhkan segera
                                </p>
                            </div>
                            <button class="dropdownBtn">
                                <svg class="w-12 h-12 text-gray-800 " aria-hidden="true"
                                    xmlns="http://www.w3.org/2000/svg" width="24" height="24" fill="none"
                                    viewBox="0 0 24 24">
                                    <path stroke="currentColor" stroke-linecap="round" stroke-width="2"
                                        d="M12 6h.01M12 12h.01M12 18h.01" />
                                </svg>
                            </button>
                            <div
                                class="dropdownMenu absolute hidden right-0 mt-10 w-40 bg-white text-gray-900 rounded-lg shadow-xl shadow-gray-300">

                                <div class="">
                                    <button data-value="linkedin"
                                        class="w-full flex text-left px-4 py-2 hover:bg-gray-100  rounded-t-lg">
                                        <svg class="w-5 h-5 text-white bg-black rounded-sm" aria-hidden="true"
                                            xmlns="http://www.w3.org/2000/svg" width="24" height="24"
                                            fill="currentColor" viewBox="0 0 24 24">
                                            <path fill-rule="evenodd"
                                                d="M12.51 8.796v1.697a3.738 3.738 0 0 1 3.288-1.684c3.455 0 4.202 2.16 4.202 4.97V19.5h-3.2v-5.072c0-1.21-.244-2.766-2.128-2.766-1.827 0-2.139 1.317-2.139 2.676V19.5h-3.19V8.796h3.168ZM7.2 6.106a1.61 1.61 0 0 1-.988 1.483 1.595 1.595 0 0 1-1.743-.348A1.607 1.607 0 0 1 5.6 4.5a1.601 1.601 0 0 1 1.6 1.606Z"
                                                clip-rule="evenodd" />
                                            <path d="M7.2 8.809H4V19.5h3.2V8.809Z" />
                                        </svg>
                                        <p class="ml-2">
                                            LinkedIn
                                        </p>
                                    </button>
                                </div>
                                <div>
                                    <button data-value="gmail"
                                        class="w-full text-left flex px-4 py-2 hover:bg-gray-100  ">
                                        <svg class="w-5 h-5 text-gray-800 mt-0.5" aria-hidden="true"
                                            xmlns="http://www.w3.org/2000/svg" width="24" height="24"
                                            fill="none" viewBox="0 0 24 24">
                                            <path stroke="currentColor" stroke-linecap="round" stroke-width="2"
                                                d="m3.5 5.5 7.893 6.036a1 1 0 0 0 1.214 0L20.5 5.5M4 19h16a1 1 0 0 0 1-1V6a1 1 0 0 0-1-1H4a1 1 0 0 0-1 1v12a1 1 0 0 0 1 1Z" />
                                        </svg>
                                        <p class="ml-2">
                                            Gmail
                                        </p>
                                    </button>
                                </div>
                                <div>
                                    <button data-value="website"
                                        class="w-full text-left flex px-4 py-2 hover:bg-gray-100  ">
                                        <svg class="w-5 h-5 text-gray-800 rotate-45 mt-0.5 " aria-hidden="true"
                                            xmlns="http://www.w3.org/2000/svg" width="24" height="24"
                                            fill="none" viewBox="0 0 24 24">
                                            <path stroke="currentColor" stroke-linecap="round" stroke-linejoin="round"
                                                stroke-width="2"
                                                d="M13.213 9.787a3.391 3.391 0 0 0-4.795 0l-3.425 3.426a3.39 3.39 0 0 0 4.795 4.794l.321-.304m-.321-4.49a3.39 3.39 0 0 0 4.795 0l3.424-3.426a3.39 3.39 0 0 0-4.794-4.795l-1.028.961" />
                                        </svg>

                                        <p class="ml-2">
                                            Website
                                        </p>
                                    </button>
                                </div>
                                <div>
                                    <button data-value="whatsapp"
                                        class="w-full text-left px-4 py-2 hover:bg-gray-100 flex mt-1.5  rounded-bl-lg rounded-br-lg">
                                        <svg class="w-5 h-5 text-gray-800 mt-0.5" aria-hidden="true"
                                            xmlns="http://www.w3.org/2000/svg" width="24" height="24"
                                            fill="none" viewBox="0 0 24 24">
                                            <path fill="currentColor" fill-rule="evenodd"
                                                d="M12 4a8 8 0 0 0-6.895 12.06l.569.718-.697 2.359 2.32-.648.379.243A8 8 0 1 0 12 4ZM2 12C2 6.477 6.477 2 12 2s10 4.477 10 10-4.477 10-10 10a9.96 9.96 0 0 1-5.016-1.347l-4.948 1.382 1.426-4.829-.006-.007-.033-.055A9.958 9.958 0 0 1 2 12Z"
                                                clip-rule="evenodd" />
                                            <path fill="currentColor"
                                                d="M16.735 13.492c-.038-.018-1.497-.736-1.756-.83a1.008 1.008 0 0 0-.34-.075c-.196 0-.362.098-.49.291-.146.217-.587.732-.723.886-.018.02-.042.045-.057.045-.013 0-.239-.093-.307-.123-1.564-.68-2.751-2.313-2.914-2.589-.023-.04-.024-.057-.024-.057.005-.021.058-.074.085-.101.08-.079.166-.182.249-.283l.117-.14c.121-.14.175-.25.237-.375l.033-.066a.68.68 0 0 0-.02-.64c-.034-.069-.65-1.555-.715-1.711-.158-.377-.366-.552-.655-.552-.027 0 0 0-.112.005-.137.005-.883.104-1.213.311-.35.22-.94.924-.94 2.16 0 1.112.705 2.162 1.008 2.561l.041.06c1.161 1.695 2.608 2.951 4.074 3.537 1.412.564 2.081.63 2.461.63.16 0 .288-.013.4-.024l.072-.007c.488-.043 1.56-.599 1.804-1.276.192-.534.243-1.117.115-1.329-.088-.144-.239-.216-.43-.308Z" />
                                        </svg>
                                        <p class="ml-2">
                                            Whatsapp
                                        </p>
                                    </button>
                                </div>
                            </div>
                        </div>
                        <div class="job-item">

                            <div class="mt-4 font-semibold job-title text-2xl">
                                Lead Graphic Designer - WFH
                            </div>
                            <div class="mt-2 font-medium text-gray-500">
                                <p>
                                    Matra Creative
                                </p>
                                <p class="job-city">
                                    Yogyakarta
                                </p>
                            </div>
                            <div class="p-2 text-lg font-semibold rounded-md text-gray-600 bg-gray-300 w-max mt-4">
                                Rp. 4.500.000 - Rp.7.000.000 per bulan
                            </div>
                            <div class="mt-4 flex">
                                <svg class="w-8 h-8 text-blue-500  rotate-90" aria-hidden="true"
                                    xmlns="http://www.w3.org/2000/svg" width="24" height="24" fill="none"
                                    viewBox="0 0 24 24">
                                    <path stroke="currentColor" stroke-linecap="round" stroke-linejoin="round"
                                        stroke-width="2" d="m12 18-7 3 7-18 7 18-7-3Zm0 0v-5" />
                                </svg>
                                <p class="ml-2 mt-0.5 font-medium text-xl">Lamar Dengan Cepat</p>
                            </div>
                            <ul class="list-outside list-disc ml-6 mt-4 font-medium text-gray-700">

                                <li>
                                    Gaji - Rp6.000.000 - Rp11.894.293 per bulan Tergantung Pengalaman.
                                </li>
                                <li>
                                    Anda harus menyelesaikan penilaian pra-wawancara singkat sebelum Anda diwawancara
                                </li>
                                <li>
                                    Bersamaan dengan penilaian pra-wawancara, Anda akan diminta untuk mengirimkan video
                                    berdurasi 1
                                    menit tentang diri Anda yang memperkenalkan diri kepada perusahaan (Rinciannya akan
                                    diberikan)
                                </li>
                            </ul>
                            <div class="mt-4">
                                <p class="text-md font-medium text-gray-600">Aktif 2 jam yang lalu</p>
                            </div>
                        </div>


                    </div>

                </div>
                <script>
                    document.querySelectorAll('.dropdownBtn').forEach((btn) => {
                        const menu = btn.nextElementSibling; // ambil dropdown di bawah tombol

                        // buka/tutup dropdown saat tombol diklik
                        btn.addEventListener('click', (e) => {
                            e.stopPropagation();
                            menu.classList.toggle('hidden');
                        });

                        // klik di luar dropdown = tutup
                        document.addEventListener('click', (e) => {
                            if (!btn.contains(e.target) && !menu.contains(e.target)) {
                                menu.classList.add('hidden');
                            }
                        });

                        // klik salah satu item dropdown
                        menu.querySelectorAll('button').forEach((item) => {
                            item.addEventListener('click', () => {
                                console.log(`Kamu pilih: ${item.dataset.value}`);
                                menu.classList.add('hidden');
                            });
                        });
                    });
                </script>



                <!-- Detail Box -->
                <div id="job-detail" class="hidden rounded-md  w-full">
                    {{-- <h2 class="text-xl font-semibold mb-2">Detail Pekerjaan</h2> --}}
                    <dic id="detail-content" class="text-gray-700"></dic>
                </div>
            </div>
        </div>
        {{-- detail --}}
        {{-- <div class="w-full justify-end px-40 py-16 flex " style="font-family: 'Poppins', sans-serif;">
            <div class="border w-1/2 pt-4 py-10 justify-start divide-y rounded-md">
                <div class="px-8 py-6">

                    <p class="mt-2 font-semibold text-xl mb-4">UI/UX Designer</p>
                    <p class="underline underline-offset-8 text-gray-500 under mb-2 font-medium">Permata Solutions</p>
                    <p class="text-gray-500 font-medium mb-2">Jakarta</p>
                    <p class="text-gray-500 mb-2 font-medium">RP. 7.000.000 - RP. 15.000.000 perbulan</p>
                    <div class="w-full flex">
                        <button class="bg-orange-500 px-2 py-1 text-white rounded-sm border border-orange-700">Lamar
                            Cepat</button>
                        <div class="bg-gray-300 px-2 py-1 ml-3 rounded-sm">
                            <svg class="w-6 h-6 text-gray-900 " aria-hidden="true" xmlns="http://www.w3.org/2000/svg"
                                width="24" height="24" fill="none" viewBox="0 0 24 24">
                                <path stroke="currentColor" stroke-linecap="round" stroke-linejoin="round"
                                    stroke-width="2"
                                    d="m17 21-5-4-5 4V3.889a.92.92 0 0 1 .244-.629.808.808 0 0 1 .59-.26h8.333a.81.81 0 0 1 .589.26.92.92 0 0 1 .244.63V21Z" />
                            </svg>

                        </div>
                        <div class="bg-gray-300 px-2 py-1 ml-3 rounded-sm">
                            <svg class="w-6 h-6 text-gray-900 " aria-hidden="true" xmlns="http://www.w3.org/2000/svg"
                                width="24" height="24" fill="none" viewBox="0 0 24 24">
                                <path stroke="currentColor" stroke-linecap="round" stroke-width="2"
                                    d="m6 6 12 12m3-6a9 9 0 1 1-18 0 9 9 0 0 1 18 0Z" />
                            </svg>


                        </div>
                    </div>
                </div>
                <div class="px-8 py-6">
                    <p class="mt-2 font-semibold text-xl mb-4">Detail Lowongan</p>
                    <p class="my-4 text-gray-500 font-medium">Berikut merupakan deskripsi lengkap terkait perusahaan yang
                        anda tuju</p>
                    <div class="w-full flex ml-10">
                        <svg class="w-8 h-8 text-gray-500 " aria-hidden="true" xmlns="http://www.w3.org/2000/svg"
                            width="24" height="24" fill="currentColor" viewBox="0 0 24 24">
                            <path d="M12 12c-.5523 0-1 .4477-1 1s.4477 1 1 1 1-.4477 1-1-.4477-1-1-1Z" />
                            <path fill-rule="evenodd"
                                d="M6.65111 11.6306 12 5.04736l5.3489 6.58324c.1899.2337.475.3694.7761.3694H21v7c0 .5523-.4477 1-1 1H4c-.55228 0-1-.4477-1-1v-7h2.87499c.30113 0 .58623-.1357.77612-.3694ZM8.99999 13c0-1.6568 1.34311-3 3.00001-3 1.6568 0 3 1.3432 3 3 0 1.6569-1.3432 3-3 3-1.6569 0-3.00001-1.3431-3.00001-3Z"
                                clip-rule="evenodd" />
                            <path
                                d="m2.5 10 2.7-3.59999c.18885-.2518.48524-.4.8-.4h2.64902L5.39902 10H2.5Zm12.851-3.99999L18.601 10H21.5l-2.7-3.59999c-.1888-.2518-.4852-.4-.8-.4h-2.649Z" />
                        </svg>
                        <p class="ml-4 font-semibold text-gray-700 text-lg mt-1">Jenis Lowongan</p>

                    </div>
                    <p class="px-4 py-1 w-max bg-gray-300 mt-3 ml-24 text-gray-500 font-semibold rounded-sm">
                        Full Time
                    </p>
                </div>
                <div class="px-8 py-6">
                    <p class="mt-2 font-semibold text-xl mb-4 ">Lokasi</p>
                    <div class="w-full flex ml-8">
                        <svg class="w-8 h-8 text-gray-500" aria-hidden="true" xmlns="http://www.w3.org/2000/svg"
                            width="24" height="24" fill="currentColor" viewBox="0 0 24 24">
                            <path fill-rule="evenodd"
                                d="M11.906 1.994a8.002 8.002 0 0 1 8.09 8.421 7.996 7.996 0 0 1-1.297 3.957.996.996 0 0 1-.133.204l-.108.129c-.178.243-.37.477-.573.699l-5.112 6.224a1 1 0 0 1-1.545 0L5.982 15.26l-.002-.002a18.146 18.146 0 0 1-.309-.38l-.133-.163a.999.999 0 0 1-.13-.202 7.995 7.995 0 0 1 6.498-12.518ZM15 9.997a3 3 0 1 1-5.999 0 3 3 0 0 1 5.999 0Z"
                                clip-rule="evenodd" />
                        </svg>
                        <p class="ml-6 font-semibold text-lg mt-1 text-gray-500">
                            Jakarta
                        </p>
                    </div>
                </div>
                <div class="px-8 py-6">
                    <p class="mt-2 font-semibold text-xl">Deskripsi Lowongan</p>
                    <p class="pl-14 my-4 font-semibold text-lg text-gray-500">Recruitment</p>
                    <ol class="list-disc list-outside text-base space-y-2 pl-20 text-medium text-gray-700 text-justify">
                        <li class="pl-4 pr-16">
                            Terbukti 2 tahun pengalaman sebagai Desainer UX /UI, Desainer UI atau peran serupa.
                        </li>
                        <li class="pl-4 pr-16">
                            Latar belakang yang terbukti dari proyek desain grafis yang terkait dengan aplikasi web dan
                            seluler.
                        </li>
                        <li class="pl-4 pr-16">
                            Kemampuan untuk memecahkan masalah menggunakan HTML5 & CSS3 dengan desainer web dan pengembang
                            web.
                        </li>
                        <li class="pl-4 pr-16">
                            Pemahaman yang kuat tentang alat wireframe dan keterampilan komunikasi yang kuat dan semangat
                            membangun tim.
                        </li>
                        <li class="pl-4 pr-16">
                            Pengetahuan yang kuat tentang desain responsif dan interaktif. keterampilan berpikir desain yang
                            kuat.
                        </li>
                    </ol>
                </div>
                <div class="px-8 pt-6">
                    <p class="mt-2 font-semibold text-xl mb-4">Responsibility</p>
                    <ol class="list-disc list-outside text-base space-y-2 pl-20 text-medium text-gray-700">
                        <li class="pl-4 pr-9">
                            Kumpulkan dan periksa kebutuhan pengguna
                        </li>
                        <li class="pl-4 pr-9">
                            Konsultasikan dengan insinyur dan desainer produk mengenai produk.
                        </li>
                        <li class="pl-4 pr-9">
                            Merencanakan dan mengembangkan desain visual baru untuk komputer, ponsel cerdas, dan produk
                            digital.
                        </li>
                        <li class="pl-4 pr-9">
                            Gunakan peta situs, diagram alur proses, dan papan cerita untuk ilustrasi dan penggambaran
                            desain.
                        </li>
                        <li class="pl-4 pr-9">
                            Rancang elemen antarmuka pengguna terutama menu, widget, tab, dll.
                        </li>
                        <li class="pl-4 pr-9">
                            Mengilustrasikan fungsi situs web dan mengembangkan maket dan prototipe UI.
                        </li>
                        <li class="pl-4 pr-9">
                            Membuat tabel, sketsa, filter, gambar, dan desain grafis situs web/aplikasi lainnya.
                        </li>
                        <li class="pl-4 pr-9">
                            Presentasikan desain Anda kepada tim desain dan semua pemangku kepentingan.
                        </li>
                        <li class="pl-4 pr-9">
                            Tinjau dan edit maket sesuai dengan umpan balik klien.
                        </li>
                        <li class="pl-4 pr-9">
                            Ikuti instruksi klien mengenai gaya, skema warna, dan font, dll.
                        </li>
                        <li class="pl-4 pr-9">
                            Memantau dan mengelola sistem yang dikembangkan sebelumnya.
                        </li>
                        <li class="pl-4 pr-9">
                            Melakukan pengujian pengguna terhadap aplikasi yang dikembangkan untuk mengevaluasi pengalaman
                            pengguna.
                        </li>
                        <li class="pl-4 pr-9">
                            Tetap perbarui informasi tentang tren UI terkini dan keterampilan desain.
                        </li>
                    </ol>
                    <p class="mt-8 ml-2 capitalize text-gray-700">tipe pekerjaan Full-time</p>
                </div>
            </div>
        </div> --}}

        <script>
            document.querySelectorAll('.job-item').forEach(item => {
                item.addEventListener('click', () => {
                    const jobList = document.getElementById('job-list');
                    const detailBox = document.getElementById('job-detail');
                    const detailContent = document.getElementById('detail-content');

                    // Jika item sudah aktif → kembalikan layout semula
                    if (item.classList.contains('active')) {
                        jobList.classList.remove('grid-cols-1', 'items-start');
                        jobList.classList.add('grid-cols-2');
                        detailBox.classList.add('hidden');
                        item.classList.remove('active');
                        return;
                    }

                    // Reset semua item
                    document.querySelectorAll('.job-item').forEach(i => i.classList.remove('active'));

                    // Aktifkan yang diklik
                    item.classList.add('active');

                    // Ubah layout jadi numpuk ke kiri
                    jobList.classList.remove('grid-cols-2');
                    jobList.classList.add('grid-cols-1', 'items-start');

                    // Ambil data untuk detail
                    const title = item.querySelector('.job-title').textContent;
                    const city = item.querySelector('.job-city').textContent;
                    const company = item.querySelector('.text-gray-500 p:first-child')?.textContent ?? '';
                    const salary = item.querySelector('.text-lg')?.textContent ?? '';

                    // Isi detail box
                    detailContent.innerHTML = `


                    <div class="w-full justify-end  flex " style="font-family: 'Poppins', sans-serif;">
                    <div class="border w-full  justify-start divide-y rounded-md">
                    <div class="px-8 py-6">

                    <p class="mt-2 font-semibold text-xl mb-4">${title}</p>
                    <p class="underline underline-offset-8 text-gray-500 under mb-2 font-medium">${company}</p>
                    <p class="text-gray-500 font-medium mb-2">${city}</p>
                    <p class="text-gray-500 mb-2 font-medium">${salary}</p>
                    <div class="w-full flex">
                        <button class="bg-orange-500 px-2 py-1 text-white rounded-sm border border-orange-700">Lamar
                            Cepat</button>
                        <div class="bg-gray-300 px-2 py-1 ml-3 rounded-sm">
                            <svg class="w-6 h-6 text-gray-900 " aria-hidden="true" xmlns="http://www.w3.org/2000/svg "
                                width="24" height="24" fill="none" viewBox="0 0 24 24">
                                <path stroke="currentColor" stroke-linecap="round" stroke-linejoin="round"
                                    stroke-width="2"
                                    d="m17 21-5-4-5 4V3.889a.92.92 0 0 1 .244-.629.808.808 0 0 1 .59-.26h8.333a.81.81 0 0 1 .589.26.92.92 0 0 1 .244.63V21Z" />
                            </svg>

                        </div>
                        <div class="bg-gray-300 px-2 py-1 ml-3 rounded-sm">
                            <svg class="w-6 h-6 text-gray-900 " aria-hidden="true" xmlns="http://www.w3.org/2000/svg"
                                width="24" height="24" fill="none" viewBox="0 0 24 24">
                                <path stroke="currentColor" stroke-linecap="round" stroke-width="2"
                                    d="m6 6 12 12m3-6a9 9 0 1 1-18 0 9 9 0 0 1 18 0Z" />
                            </svg>


                        </div>
                    </div>
                </div>
                <div class="px-8 py-6">
                    <p class="mt-2 font-semibold text-xl mb-4">Detail Lowongan</p>
                    <p class="my-4 text-gray-500 font-medium">Berikut merupakan deskripsi lengkap terkait perusahaan yang
                        anda tuju</p>
                    <div class="w-full flex ml-10">
                        <svg class="w-8 h-8 text-gray-500 " aria-hidden="true" xmlns="http://www.w3.org/2000/svg"
                            width="24" height="24" fill="currentColor" viewBox="0 0 24 24">
                            <path d="M12 12c-.5523 0-1 .4477-1 1s.4477 1 1 1 1-.4477 1-1-.4477-1-1-1Z" />
                            <path fill-rule="evenodd"
                                d="M6.65111 11.6306 12 5.04736l5.3489 6.58324c.1899.2337.475.3694.7761.3694H21v7c0 .5523-.4477 1-1 1H4c-.55228 0-1-.4477-1-1v-7h2.87499c.30113 0 .58623-.1357.77612-.3694ZM8.99999 13c0-1.6568 1.34311-3 3.00001-3 1.6568 0 3 1.3432 3 3 0 1.6569-1.3432 3-3 3-1.6569 0-3.00001-1.3431-3.00001-3Z"
                                clip-rule="evenodd" />
                            <path
                                d="m2.5 10 2.7-3.59999c.18885-.2518.48524-.4.8-.4h2.64902L5.39902 10H2.5Zm12.851-3.99999L18.601 10H21.5l-2.7-3.59999c-.1888-.2518-.4852-.4-.8-.4h-2.649Z" />
                        </svg>
                        <p class="ml-4 font-semibold text-gray-700 text-lg mt-1">Jenis Lowongan</p>

                    </div>
                    <p class="px-4 py-1 w-max bg-gray-300 mt-3 ml-24 text-gray-500 font-semibold rounded-sm">
                        Full Time
                    </p>
                </div>
                <div class="px-8 py-6">
                    <p class="mt-2 font-semibold text-xl mb-4 ">Lokasi</p>
                    <div class="w-full flex ml-8">
                        <svg class="w-8 h-8 text-gray-500" aria-hidden="true" xmlns="http://www.w3.org/2000/svg"
                            width="24" height="24" fill="currentColor" viewBox="0 0 24 24">
                            <path fill-rule="evenodd"
                                d="M11.906 1.994a8.002 8.002 0 0 1 8.09 8.421 7.996 7.996 0 0 1-1.297 3.957.996.996 0 0 1-.133.204l-.108.129c-.178.243-.37.477-.573.699l-5.112 6.224a1 1 0 0 1-1.545 0L5.982 15.26l-.002-.002a18.146 18.146 0 0 1-.309-.38l-.133-.163a.999.999 0 0 1-.13-.202 7.995 7.995 0 0 1 6.498-12.518ZM15 9.997a3 3 0 1 1-5.999 0 3 3 0 0 1 5.999 0Z"
                                clip-rule="evenodd" />
                        </svg>
                        <p class="ml-6 font-semibold text-lg mt-1 text-gray-500">
                            ${city}
                        </p>
                    </div>
                </div>
                <div class="px-8 py-6">
                    <p class="mt-2 font-semibold text-xl">Deskripsi Lowongan</p>
                    <p class="pl-14 my-4 font-semibold text-lg text-gray-500">Recruitment</p>
                    <ol class="list-disc list-outside text-base space-y-2 pl-20 text-medium text-gray-700 text-justify">
                        <li class="pl-4 pr-16">
                            Terbukti 2 tahun pengalaman sebagai Desainer UX /UI, Desainer UI atau peran serupa.
                        </li>
                        <li class="pl-4 pr-16">
                            Latar belakang yang terbukti dari proyek desain grafis yang terkait dengan aplikasi web dan
                            seluler.
                        </li>
                        <li class="pl-4 pr-16">
                            Kemampuan untuk memecahkan masalah menggunakan HTML5 & CSS3 dengan desainer web dan pengembang
                            web.
                        </li>
                        <li class="pl-4 pr-16">
                            Pemahaman yang kuat tentang alat wireframe dan keterampilan komunikasi yang kuat dan semangat
                            membangun tim.
                        </li>
                        <li class="pl-4 pr-16">
                            Pengetahuan yang kuat tentang desain responsif dan interaktif. keterampilan berpikir desain yang
                            kuat.
                        </li>
                    </ol>
                </div>
                <div class="px-8 pt-6">
                    <p class="mt-2 font-semibold text-xl mb-4">Responsibility</p>
                    <ol class="list-disc list-outside text-base space-y-2 pl-20 text-medium text-gray-700">
                        <li class="pl-4 pr-9">
                            Kumpulkan dan periksa kebutuhan pengguna
                        </li>
                        <li class="pl-4 pr-9">
                            Konsultasikan dengan insinyur dan desainer produk mengenai produk.
                        </li>
                        <li class="pl-4 pr-9">
                            Merencanakan dan mengembangkan desain visual baru untuk komputer, ponsel cerdas, dan produk
                            digital.
                        </li>
                        <li class="pl-4 pr-9">
                            Gunakan peta situs, diagram alur proses, dan papan cerita untuk ilustrasi dan penggambaran
                            desain.
                        </li>
                        <li class="pl-4 pr-9">
                            Rancang elemen antarmuka pengguna terutama menu, widget, tab, dll.
                        </li>
                        <li class="pl-4 pr-9">
                            Mengilustrasikan fungsi situs web dan mengembangkan maket dan prototipe UI.
                        </li>
                        <li class="pl-4 pr-9">
                            Membuat tabel, sketsa, filter, gambar, dan desain grafis situs web/aplikasi lainnya.
                        </li>
                        <li class="pl-4 pr-9">
                            Presentasikan desain Anda kepada tim desain dan semua pemangku kepentingan.
                        </li>
                        <li class="pl-4 pr-9">
                            Tinjau dan edit maket sesuai dengan umpan balik klien.
                        </li>
                        <li class="pl-4 pr-9">
                            Ikuti instruksi klien mengenai gaya, skema warna, dan font, dll.
                        </li>
                        <li class="pl-4 pr-9">
                            Memantau dan mengelola sistem yang dikembangkan sebelumnya.
                        </li>
                        <li class="pl-4 pr-9">
                            Melakukan pengujian pengguna terhadap aplikasi yang dikembangkan untuk mengevaluasi pengalaman
                            pengguna.
                        </li>
                        <li class="pl-4 pr-9">
                            Tetap perbarui informasi tentang tren UI terkini dan keterampilan desain.
                        </li>
                    </ol>
                    <p class="mt-8 ml-2 capitalize text-gray-700 mb-10">tipe pekerjaan Full-time</p>
                </div>
            </div>
        </div>
                                     `;

                    // Tampilkan detail
                    detailBox.classList.remove('hidden');
                });
            });
        </script>







        <div class="w-full flex justify-center pb-10">
            <button id="load-more" class="bg-orange-500 rounded-lg px-12 py-3 font-semibold text-xl text-white">
                Lihat Lebih Banyak
            </button>
        </div>
        <div type="button" onclick="topFunction()"
            class="absolute right-4 bottom-80 text-white transition-colors mr-10 border-2 rounded-full  bg-orange-500">
            {{-- <svg class="h-10 w-10" role="button" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 20 20" fill="currentColor">
            <title>Tutup</title>
            <path
                d="M14.348 14.849a1.2 1.2 0 0 1-1.697 0L10 11.819l-2.651 3.029a1.2 1.2 0 1 1-1.697-1.697l2.758-3.15-2.759-3.152a1.2 1.2 0 1 1 1.697-1.697L10 8.183l2.651-3.031a1.2 1.2 0 1 1 1.697 1.697l-2.758 3.15 2.758 3.152a1.2 1.2 0 0 1 0 1.697z" />
        </svg> --}}

            <svg class="w-12 h-12  " aria-hidden="true" xmlns="http://www.w3.org/2000/svg" width="24"
                height="24" fill="none" viewBox="0 0 24 24">
                <title>Kembali ke atas</title>
                <path stroke="currentColor" stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                    d="m5 15 7-7 7 7" />
            </svg>

        </div>
    </div>
    <script>
        function topFunction() {
            window.scrollTo({
                top: 0,
                behavior: 'smooth'
            });
        }
    </script>
    <script>
        document.addEventListener("DOMContentLoaded", function() {
            let items = document.querySelectorAll(".job-box");
            let loadMoreBtn = document.getElementById("load-more");
            let visible = 4; // tampilkan 4 pertama

            // sembunyikan item setelah 4
            items.forEach((item, index) => {
                if (index >= visible) item.style.display = "none";
            });

            loadMoreBtn.addEventListener("click", function() {
                let hiddenItems = Array.from(items).filter(item => item.style.display === "none");
                hiddenItems.slice(0, 4).forEach(item => item.style.display = "block"); // tampilkan 4 lagi

                if (hiddenItems.length <= 4) {
                    loadMoreBtn.style.display = "none"; // sembunyikan tombol jika semua sudah tampil
                }
            });
        });
    </script>


    <!-- Tombol buka -->
    {{-- <button id="openPopup" class="bg-orange-500 text-white px-4 py-2 rounded-lg hover:bg-orange-600">
  Buka Detail
</button> --}}

    {{-- <!-- Overlay -->
<div id="popupOverlay" class="hidden fixed inset-0 bg-black bg-opacity-50 z-40"></div> --}}

    <!-- Panel kanan -->
    {{-- <div id="popupPanel"
     class="hidden fixed top-[90px] right-[160px] h-[800px] w-[760px] rounded-xl bg-white shadow-xl z-50 transform translate-x-full transition-transform duration-300 ease-in-out">
  <div class="p-6"s>
    <div class="flex justify-between items-center mb-4">
      <h2 class="text-xl font-semibold">Detail Pekerjaan</h2>
      <button id="closePopup" class="text-gray-500 hover:text-red-500 text-2xl">&times;</button>
    </div>
    <p class="text-gray-600">
      Ini panel pop-up yang muncul dari kanan dengan transisi halus.
    </p>
  </div>
</div> --}}

    <!-- Script -->
    <script>
        const openPopup = document.getElementById('openPopup');
        const closePopup = document.getElementById('closePopup');
        const popupPanel = document.getElementById('popupPanel');
        const popupOverlay = document.getElementById('popupOverlay');

        openPopup.addEventListener('click', () => {
            popupPanel.classList.remove('hidden');
            popupOverlay.classList.remove('hidden');

            // Kasih sedikit delay biar transisi sempat ke-render
            setTimeout(() => {
                popupPanel.classList.remove('translate-x-full');
            }, 10);
        });

        const closeModal = () => {
            popupPanel.classList.add('translate-x-full');
            popupOverlay.classList.add('hidden');
            setTimeout(() => popupPanel.classList.add('hidden'), 300); // tunggu animasi selesai
        };

        closePopup.addEventListener('click', closeModal);
        popupOverlay.addEventListener('click', closeModal);
    </script>
@endsection
