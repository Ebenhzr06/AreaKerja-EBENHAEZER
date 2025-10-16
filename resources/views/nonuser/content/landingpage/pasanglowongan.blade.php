@extends('nonuser.layouts.default.dashboard')
@section('content')
    <div class="pt-20 mt-2.5 ">
        {{-- <div class="overflow-hidden">
            <img src="{{ Vite::asset('resources/img/talenthunter.jpg') }}" class="w-full h-[822px]" width="120">
        </div> --}}
        <div class="relative w-full h-[822px]  bg-cover"
            style="background-image: url('{{ Vite::asset('resources/img/pasanglowongan.png') }}')">
            <div class="px-56 pt-64 relative">

                <p class="font-bold text-white capitalize text-6xl" style="font-family: 'Poppins', sans-serif;">
                    Pasang Lowongan
                </p>
                <p class=" text-white  text-4xl mt-6 " style="font-family: 'Poppins', sans-serif;">
                    Dapatkan karyawan berkualitas

                <p class=" text-white  text-4xl mt-2 " style="font-family: 'Poppins', sans-serif;">
                    untuk perusahaan anda
                </p>
                </p>
                <button class=" text-white text-2xl bg-orange-500 rounded-xl mt-10 px-8 py-2"
                    style="font-family: 'Poppins', sans-serif;">
                    Daftar
                </button>
            </div>
            {{-- <div class="relative z-10 flex items-center justify-center h-full text-white">
                <h1 class="text-4xl font-bold">Teks di atas gambar</h1>
            </div> --}}
        </div>
        <div class=" py-20 px-40 flex w-full justify-center">
            <div class="w-1/3 rounded-lg font-semibold scale-90 shadow-lg shadow-gray-300 hover:scale-100 transition-all duration-500"
                style="font-family: 'Poppins', sans-serif;">
                <p
                    class="bg-gradient-to-r from-amber-500 to-amber-200  w-full py-4 text-center text-4xl rounded-t-xl text-white">
                    GOLD</p>
                <div class="shadow rounded-b-xl">
                    <div class="divide-y-2 divide-gray-500">

                        <div class="w-full  text-center">
                            <div class="py-5 text-2xl">Lebih Banyak Benefit</div>
                            <div class="pb-4 px-14 text-lg text-gray-700 font-medium">5 Kali Publikasi di semua jaringan
                                Areakerja.com</div>
                        </div>
                        <div class="w-full items-center text-center pl-28 text-xl mb-10">
                            <div class="flex mt-6">
                                <svg class="w-7 h-7 text-gray-800 " aria-hidden="true" xmlns="http://www.w3.org/2000/svg"
                                    width="24" height="24" fill="none" viewBox="0 0 24 24">
                                    <path stroke="currentColor" stroke-linecap="round" stroke-linejoin="round"
                                        stroke-width="2" d="M5 11.917 9.724 16.5 19 7.5" />
                                </svg>
                                <p class="ml-6">
                                    Website & Aplikasi
                                </p>
                            </div>
                            <div class="flex mt-4">
                                <svg class="w-7 h-7 text-gray-800 " aria-hidden="true" xmlns="http://www.w3.org/2000/svg"
                                    width="24" height="24" fill="none" viewBox="0 0 24 24">
                                    <path stroke="currentColor" stroke-linecap="round" stroke-linejoin="round"
                                        stroke-width="2" d="M5 11.917 9.724 16.5 19 7.5" />
                                </svg>
                                <p class="ml-6">
                                    Instagram Post & Story
                                </p>
                            </div>
                            <div class="flex mt-4">
                                <svg class="w-7 h-7 text-gray-800 " aria-hidden="true" xmlns="http://www.w3.org/2000/svg"
                                    width="24" height="24" fill="none" viewBox="0 0 24 24">
                                    <path stroke="currentColor" stroke-linecap="round" stroke-linejoin="round"
                                        stroke-width="2" d="M5 11.917 9.724 16.5 19 7.5" />
                                </svg>
                                <p class="ml-6">
                                    Highlight Story Favorit
                                </p>
                            </div>
                            <div class="flex mt-4">
                                <svg class="w-7 h-7 text-gray-800 " aria-hidden="true" xmlns="http://www.w3.org/2000/svg"
                                    width="24" height="24" fill="none" viewBox="0 0 24 24">
                                    <path stroke="currentColor" stroke-linecap="round" stroke-linejoin="round"
                                        stroke-width="2" d="M5 11.917 9.724 16.5 19 7.5" />
                                </svg>
                                <p class="ml-6">
                                    Google Jobs & Bisnis
                                </p>
                            </div>
                            <div class="flex mt-4">
                                <svg class="w-7 h-7 text-gray-800 " aria-hidden="true" xmlns="http://www.w3.org/2000/svg"
                                    width="24" height="24" fill="none" viewBox="0 0 24 24">
                                    <path stroke="currentColor" stroke-linecap="round" stroke-linejoin="round"
                                        stroke-width="2" d="M5 11.917 9.724 16.5 19 7.5" />
                                </svg>
                                <p class="ml-6">
                                    Facebook Post & Story
                                </p>
                            </div>
                            <div class="flex mt-4">
                                <svg class="w-7 h-7 text-gray-800 " aria-hidden="true" xmlns="http://www.w3.org/2000/svg"
                                    width="24" height="24" fill="none" viewBox="0 0 24 24">
                                    <path stroke="currentColor" stroke-linecap="round" stroke-linejoin="round"
                                        stroke-width="2" d="M5 11.917 9.724 16.5 19 7.5" />
                                </svg>
                                <p class="ml-6">
                                    Twitter
                                </p>
                            </div>
                            <div class="flex mt-4">
                                <svg class="w-7 h-7 text-gray-800 " aria-hidden="true" xmlns="http://www.w3.org/2000/svg"
                                    width="24" height="24" fill="none" viewBox="0 0 24 24">
                                    <path stroke="currentColor" stroke-linecap="round" stroke-linejoin="round"
                                        stroke-width="2" d="M5 11.917 9.724 16.5 19 7.5" />
                                </svg>
                                <p class="ml-6">
                                    LinkedIn
                                </p>
                            </div>
                            <div class="flex mt-4">
                                <svg class="w-7 h-7 text-gray-800 " aria-hidden="true" xmlns="http://www.w3.org/2000/svg"
                                    width="24" height="24" fill="none" viewBox="0 0 24 24">
                                    <path stroke="currentColor" stroke-linecap="round" stroke-linejoin="round"
                                        stroke-width="2" d="M5 11.917 9.724 16.5 19 7.5" />
                                </svg>
                                <p class="ml-6">
                                    Telegram
                                </p>
                            </div>
                        </div>
                    </div>
                    <div class="w-full text-center pb-10">
                        <p class="bg-amber-500 mx-14 py-4 text-xl rounded-xl text-white">Pasang Lowongan</p>
                    </div>
                </div>
            </div>
            <div class="w-1/3 rounded-lg font-semibold scale-90 shadow-lg shadow-gray-300 hover:scale-100 transition-all duration-500"
                style="font-family: 'Poppins', sans-serif;">
                <p
                    class="bg-gradient-to-r from-slate-500 to-slate-300  w-full py-4 text-center text-4xl rounded-t-xl text-white">
                    Silver</p>
                <div class="shadow rounded-b-xl">
                    <div class="divide-y-2 divide-gray-500">

                        <div class="w-full  text-center">
                            <div class="py-5 text-2xl">Lebih Banyak Benefit</div>
                            <div class="pb-4 px-14 text-lg text-gray-700 font-medium">5 Kali Publikasi di semua jaringan
                                Areakerja.com</div>
                        </div>
                        <div class="w-full items-center text-center pl-28 text-xl mb-10">
                            <div class="flex mt-6">
                                <svg class="w-7 h-7 text-gray-800 " aria-hidden="true" xmlns="http://www.w3.org/2000/svg"
                                    width="24" height="24" fill="none" viewBox="0 0 24 24">
                                    <path stroke="currentColor" stroke-linecap="round" stroke-linejoin="round"
                                        stroke-width="2" d="M5 11.917 9.724 16.5 19 7.5" />
                                </svg>
                                <p class="ml-6">
                                    Website & Aplikasi
                                </p>
                            </div>
                            <div class="flex mt-4">
                                <svg class="w-7 h-7 text-gray-800 " aria-hidden="true" xmlns="http://www.w3.org/2000/svg"
                                    width="24" height="24" fill="none" viewBox="0 0 24 24">
                                    <path stroke="currentColor" stroke-linecap="round" stroke-linejoin="round"
                                        stroke-width="2" d="M5 11.917 9.724 16.5 19 7.5" />
                                </svg>
                                <p class="ml-6">
                                    Instagram Post & Story
                                </p>
                            </div>
                            <div class="flex mt-4">
                                <svg class="w-7 h-7 text-gray-800 " aria-hidden="true" xmlns="http://www.w3.org/2000/svg"
                                    width="24" height="24" fill="none" viewBox="0 0 24 24">
                                    <path stroke="currentColor" stroke-linecap="round" stroke-linejoin="round"
                                        stroke-width="2" d="M5 11.917 9.724 16.5 19 7.5" />
                                </svg>
                                <p class="ml-6">
                                    Highlight Story Favorit
                                </p>
                            </div>
                            <div class="flex mt-4">
                                <svg class="w-7 h-7 text-gray-800 " aria-hidden="true" xmlns="http://www.w3.org/2000/svg"
                                    width="24" height="24" fill="none" viewBox="0 0 24 24">
                                    <path stroke="currentColor" stroke-linecap="round" stroke-linejoin="round"
                                        stroke-width="2" d="M5 11.917 9.724 16.5 19 7.5" />
                                </svg>
                                <p class="ml-6">
                                    Google Jobs & Bisnis
                                </p>
                            </div>
                            <div class="flex mt-4">
                                <svg class="w-7 h-7 text-gray-800 " aria-hidden="true" xmlns="http://www.w3.org/2000/svg"
                                    width="24" height="24" fill="none" viewBox="0 0 24 24">
                                    <path stroke="currentColor" stroke-linecap="round" stroke-linejoin="round"
                                        stroke-width="2" d="M5 11.917 9.724 16.5 19 7.5" />
                                </svg>
                                <p class="ml-6">
                                    Facebook Post & Story
                                </p>
                            </div>
                            <div class="flex mt-4">
                                <svg class="w-7 h-7 text-gray-800 " aria-hidden="true" xmlns="http://www.w3.org/2000/svg"
                                    width="24" height="24" fill="none" viewBox="0 0 24 24">
                                    <path stroke="currentColor" stroke-linecap="round" stroke-linejoin="round"
                                        stroke-width="2" d="M5 11.917 9.724 16.5 19 7.5" />
                                </svg>
                                <p class="ml-6">
                                    Twitter
                                </p>
                            </div>
                            <div class="flex mt-4">
                                <svg class="w-7 h-7 text-gray-800 " aria-hidden="true" xmlns="http://www.w3.org/2000/svg"
                                    width="24" height="24" fill="none" viewBox="0 0 24 24">
                                    <path stroke="currentColor" stroke-linecap="round" stroke-linejoin="round"
                                        stroke-width="2" d="M5 11.917 9.724 16.5 19 7.5" />
                                </svg>
                                <p class="ml-6">
                                    LinkedIn
                                </p>
                            </div>
                            <div class="flex mt-4">
                                <svg class="w-7 h-7 text-gray-800 " aria-hidden="true" xmlns="http://www.w3.org/2000/svg"
                                    width="24" height="24" fill="none" viewBox="0 0 24 24">
                                    <path stroke="currentColor" stroke-linecap="round" stroke-linejoin="round"
                                        stroke-width="2" d="M5 11.917 9.724 16.5 19 7.5" />
                                </svg>
                                <p class="ml-6">
                                    Telegram
                                </p>
                            </div>
                        </div>
                    </div>
                    <div class="w-full text-center pb-10">
                        <p class="bg-slate-500 mx-14 py-4 text-xl rounded-xl text-white">Pasang Lowongan</p>
                    </div>
                </div>
            </div>
            <div class="w-1/3 rounded-lg font-semibold scale-90 shadow-lg shadow-gray-300 hover:scale-100 transition-all duration-500"
                style="font-family: 'Poppins', sans-serif;">
                <p
                    class="bg-gradient-to-r from-stone-700 to-stone-500  w-full py-4 text-center text-4xl rounded-t-xl text-white">
                    Bronze</p>
                <div class="shadow rounded-b-xl">
                    <div class="divide-y-2 divide-gray-500">

                        <div class="w-full  text-center">
                            <div class="py-5 text-2xl">Lebih Banyak Benefit</div>
                            <div class="pb-4 px-14 text-lg text-gray-700 font-medium">5 Kali Publikasi di semua jaringan
                                Areakerja.com</div>
                        </div>
                        <div class="w-full items-center text-center pl-28 text-xl mb-10">
                            <div class="flex mt-6">
                                <svg class="w-7 h-7 text-gray-800 " aria-hidden="true" xmlns="http://www.w3.org/2000/svg"
                                    width="24" height="24" fill="none" viewBox="0 0 24 24">
                                    <path stroke="currentColor" stroke-linecap="round" stroke-linejoin="round"
                                        stroke-width="2" d="M5 11.917 9.724 16.5 19 7.5" />
                                </svg>
                                <p class="ml-6">
                                    Website & Aplikasi
                                </p>
                            </div>
                            <div class="flex mt-4">
                                <svg class="w-7 h-7 text-gray-800 " aria-hidden="true" xmlns="http://www.w3.org/2000/svg"
                                    width="24" height="24" fill="none" viewBox="0 0 24 24">
                                    <path stroke="currentColor" stroke-linecap="round" stroke-linejoin="round"
                                        stroke-width="2" d="M5 11.917 9.724 16.5 19 7.5" />
                                </svg>
                                <p class="ml-6">
                                    Instagram Post & Story
                                </p>
                            </div>
                            <div class="flex mt-4">
                                <svg class="w-7 h-7 text-gray-800 " aria-hidden="true" xmlns="http://www.w3.org/2000/svg"
                                    width="24" height="24" fill="none" viewBox="0 0 24 24">
                                    <path stroke="currentColor" stroke-linecap="round" stroke-linejoin="round"
                                        stroke-width="2" d="M5 11.917 9.724 16.5 19 7.5" />
                                </svg>
                                <p class="ml-6">
                                    Highlight Story Favorit
                                </p>
                            </div>
                            <div class="flex mt-4">
                                <svg class="w-7 h-7 text-gray-800 " aria-hidden="true" xmlns="http://www.w3.org/2000/svg"
                                    width="24" height="24" fill="none" viewBox="0 0 24 24">
                                    <path stroke="currentColor" stroke-linecap="round" stroke-linejoin="round"
                                        stroke-width="2" d="M5 11.917 9.724 16.5 19 7.5" />
                                </svg>
                                <p class="ml-6">
                                    Google Jobs & Bisnis
                                </p>
                            </div>
                            <div class="flex mt-4">
                                <svg class="w-7 h-7 text-gray-800 " aria-hidden="true" xmlns="http://www.w3.org/2000/svg"
                                    width="24" height="24" fill="none" viewBox="0 0 24 24">
                                    <path stroke="currentColor" stroke-linecap="round" stroke-linejoin="round"
                                        stroke-width="2" d="M5 11.917 9.724 16.5 19 7.5" />
                                </svg>
                                <p class="ml-6">
                                    Facebook Post & Story
                                </p>
                            </div>
                            <div class="flex mt-4">
                                <svg class="w-7 h-7 text-gray-800 " aria-hidden="true" xmlns="http://www.w3.org/2000/svg"
                                    width="24" height="24" fill="none" viewBox="0 0 24 24">
                                    <path stroke="currentColor" stroke-linecap="round" stroke-linejoin="round"
                                        stroke-width="2" d="M5 11.917 9.724 16.5 19 7.5" />
                                </svg>
                                <p class="ml-6">
                                    Twitter
                                </p>
                            </div>
                            <div class="flex mt-4">
                                <svg class="w-7 h-7 text-gray-800 " aria-hidden="true" xmlns="http://www.w3.org/2000/svg"
                                    width="24" height="24" fill="none" viewBox="0 0 24 24">
                                    <path stroke="currentColor" stroke-linecap="round" stroke-linejoin="round"
                                        stroke-width="2" d="M5 11.917 9.724 16.5 19 7.5" />
                                </svg>
                                <p class="ml-6">
                                    LinkedIn
                                </p>
                            </div>
                            <div class="flex mt-4">
                                <svg class="w-7 h-7 text-gray-800 " aria-hidden="true" xmlns="http://www.w3.org/2000/svg"
                                    width="24" height="24" fill="none" viewBox="0 0 24 24">
                                    <path stroke="currentColor" stroke-linecap="round" stroke-linejoin="round"
                                        stroke-width="2" d="M5 11.917 9.724 16.5 19 7.5" />
                                </svg>
                                <p class="ml-6">
                                    Telegram
                                </p>
                            </div>
                        </div>
                    </div>
                    <div class="w-full text-center pb-10">
                        <p class="bg-stone-500 mx-14 py-4 text-xl rounded-xl text-white">Pasang Lowongan</p>
                    </div>
                </div>
            </div>

        </div>
        <div class="py-20 px-40 text-center w-full justify-center">
            <p class="text-5xl font-semibold text-orange-500 capitalize" style="font-family: 'Poppins', sans-serif;">
                langkah - langkah</p>
            <div class="w-1/4 mt-8 h-2 bg-orange-500 rounded-full mx-auto"></div>
            <div class="justify-between flex pt-10 rounded-xl" style="font-family: 'Poppins', sans-serif;">
                <div class="bg-orange-500 w-full rounded-l-2xl pl-12 py-14 text-left text-xl font-semibold">
                    <p class="text-white text-5xl">
                        01
                    </p>
                    <p class="mt-6">
                        Pilih paket pemasangan lowongan sesuai yang anda inginkan
                    </p>
                </div>
                <div class="bg-amber-400 w-full  pl-12 py-14 text-left text-xl font-semibold">
                    <p class="text-white text-5xl">
                        02
                    </p>
                    <p class="mt-6 pr-20">
                        Kirim materi lowongan via formulir website atau whatsapp kami
                    </p>
                </div>
                <div class="bg-orange-500 w-full  pl-12 py-14 text-left text-xl font-semibold">
                    <p class="text-white text-5xl">
                        03
                    </p>
                    <p class="mt-6">
                        Anda akan diberi instruksi pembayaran
                    </p>
                </div>
                <div class="bg-amber-400 w-full rounded-r-2xl pl-12 py-14 text-left text-xl font-semibold">
                    <p class="text-white text-5xl">
                        04
                    </p>
                    <p class="mt-6 pr-10">
                        Lowongan anda siap di publish!
                    </p>
                </div>
                {{-- <div class="bg-yellow-500 w-full">makan</div>
                <div class="bg-orange-500 w-full">makan</div>
                <div class="bg-yellow-500 w-full  rounded-r-lg">makan</div> --}}

            </div>
        </div>
        <div class="py-20 text-center w-full justify-center">
            <p class="text-5xl font-semibold text-orange-500 capitalize" style="font-family: 'Poppins', sans-serif;">
                Kenapa harus area kerja ?</p>
            <div class="w-4/12 mt-8 h-2 bg-orange-500 rounded-full mx-auto"></div>
            <div class="flex">
                <div class="mt-16 w-1/2 overflow-hidden">
                    <img src="{{ Vite::asset('resources/img/ibualvi.png') }}" class="w-[700px] object-cover object-left scale-x-[-1]" width="120">
                </div>
                <div class="flex-none w-1/2 text-left"  style="font-family: 'Poppins', sans-serif;">

                    <div class="mt-20 text-orange-500">
                        <div class="flex">
                             <img src="{{ Vite::asset('resources/img/www.png') }}" class="w-32 h-32 py-4" width="120">
                            <p class="ml-4 font-normal text-3xl mr-28">Website kami menjangkau ratusan perusahaan yang siap menerima ribuan pencari kerja</p>
                        </div>
                        <div class="flex mt-8">
                             <img src="{{ Vite::asset('resources/img/komon.png') }}" class="w-32 h-32 py-4" width="120">
                            <p class="ml-4 font-normal text-3xl mr-48">Akun media social kami diikuti ratusan ribu pencari kerja serta memiliki jaringan social media yang lengkap</p>
                        </div>
                        <div class="flex mt-8">
                             <img src="{{ Vite::asset('resources/img/rp.png') }}" class="w-32 h-32 py-4" width="120">
                            <p class="ml-4 font-normal text-3xl mr-52">Harga yang ramah bagi para pencari kerja tetapi dengan keuntungan peluang yang besar</p>
                        </div>
                    </div>

                </div>
            </div>
        </div>
    </div>
    <div type="button" onclick="topFunction()"
        class="absolute right-10 bottom-80 text-white transition-colors mr-10 border-2 rounded-full  bg-orange-500">
        {{-- <svg class="h-10 w-10" role="button" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 20 20" fill="currentColor">
            <title>Tutup</title>
            <path
                d="M14.348 14.849a1.2 1.2 0 0 1-1.697 0L10 11.819l-2.651 3.029a1.2 1.2 0 1 1-1.697-1.697l2.758-3.15-2.759-3.152a1.2 1.2 0 1 1 1.697-1.697L10 8.183l2.651-3.031a1.2 1.2 0 1 1 1.697 1.697l-2.758 3.15 2.758 3.152a1.2 1.2 0 0 1 0 1.697z" />
        </svg> --}}

        <svg class="w-12 h-12  " aria-hidden="true" xmlns="http://www.w3.org/2000/svg" width="24" height="24"
            fill="none" viewBox="0 0 24 24">
            <title>Kembali ke atas</title>
            <path stroke="currentColor" stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                d="m5 15 7-7 7 7" />
        </svg>

    </div>

    <script>
        function topFunction() {
            window.scrollTo({
                top: 0,
                behavior: 'smooth'
            });
        }
    </script>
@endsection
