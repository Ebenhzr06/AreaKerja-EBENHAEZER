@extends('nonuser.layouts.default.dashboard')
@section('content')
    <div class="pt-20 mt-2.5 ">
        {{-- <div class="overflow-hidden">
            <img src="{{ Vite::asset('resources/img/talenthunter.jpg') }}" class="w-full h-[822px]" width="120">
        </div> --}}
        <div class="relative w-full h-[822px]  bg-cover"
            style="background-image: url('{{ Vite::asset('resources/img/daftarkandidat.png') }}')">
            <div class="px-56 pt-64 relative">

                <p class="font-bold text-white capitalize text-6xl" style="font-family: 'Poppins', sans-serif;">
                    Daftar Kandidat
                </p>
                <p class=" text-white  text-4xl mt-6 " style="font-family: 'Poppins', sans-serif;">
                    Ikuti pelatihan terakreditasi Areakerja.com

                <p class=" text-white  text-4xl mt-2 " style="font-family: 'Poppins', sans-serif;">
                    dan dapatkan pekerjaan impian anda!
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
        <div class="w-full h-[822px] bg-gradient-to-r  from-orange-500 to-amber-400 rounded-b-[75px] pt-20 px-40 flex">
            <div class="w-full  text-white" style="font-family: 'Poppins', sans-serif;">
                <p class="text-5xl font-medium">
                    Benefit Menjadi Kandidat Areakerja.com
                </p>
                <div class="mt-10 w-full flex text-3xl items-center">
                    <svg class="w-14 h-14 text-gray-800 dark:text-white flex-shrink-0" aria-hidden="true"
                        xmlns="http://www.w3.org/2000/svg" width="24" height="24" fill="none" viewBox="0 0 24 24">
                        <path stroke="currentColor" stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                            d="M5 11.917 9.724 16.5 19 7.5" />
                    </svg>
                    <p class="pr-16 ml-6 leading-snug">
                        Menjadi prioritas pilihan dari perusahaan mitra Areakerja
                    </p>
                </div>
                <div class="mt-10 w-full flex text-3xl items-center">
                    <svg class="w-14 h-14 text-gray-800 dark:text-white flex-shrink-0" aria-hidden="true"
                        xmlns="http://www.w3.org/2000/svg" width="24" height="24" fill="none" viewBox="0 0 24 24">
                        <path stroke="currentColor" stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                            d="M5 11.917 9.724 16.5 19 7.5" />
                    </svg>
                    <p class="pr-8 ml-6 leading-snug">
                        Areakerja memiliki banyak mitra perusahaan yang sedang membuka lowongan
                    </p>
                </div>
                <div class="mt-10 w-full flex text-3xl items-center">
                    <svg class="w-14 h-14 text-gray-800 dark:text-white flex-shrink-0" aria-hidden="true"
                        xmlns="http://www.w3.org/2000/svg" width="24" height="24" fill="none" viewBox="0 0 24 24">
                        <path stroke="currentColor" stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                            d="M5 11.917 9.724 16.5 19 7.5" />
                    </svg>
                    <p class="pr-2 ml-6 leading-snug">
                        Areakerja merupakan perusahaan terpercaya berbadan hukum
                    </p>
                </div>
                <div class="mt-10 w-full flex text-3xl items-center">
                    <svg class="w-14 h-14 text-gray-800 dark:text-white flex-shrink-0" aria-hidden="true"
                        xmlns="http://www.w3.org/2000/svg" width="24" height="24" fill="none" viewBox="0 0 24 24">
                        <path stroke="currentColor" stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                            d="M5 11.917 9.724 16.5 19 7.5" />
                    </svg>
                    <p class="pr-16 ml-6 leading-snug">
                        Server Terbaik
                    </p>
                </div>

            </div>
            <div class="w-full">

                <img src="{{ Vite::asset('resources/img/mamang3.png') }}" class="w-[700px] h-[600px] " width="120">
            </div>
        </div>
        <div class="w-full px-32 py-16  divide-y  divide-gray-700">
            <div class="w-full text-center text-5xl font-semibold text-gray-900 py-5 mb-8"
                style="font-family: 'Poppins', sans-serif;">
                <p class="">
                    Cara Daftar Kandidat
                </p>
            </div>
            <div class="flex w-full mb-8 text-gray-900 font-medium text-2xl justify-end text-center divide-y-2 divide-gray-500"
                style="font-family: 'Poppins', sans-serif;">
                <div class="w-full indent-[700px] divide-y  divide-gray-700 align-middle text-left text-3xl">
                    <p class="my-4 py-5">
                        Klik Daftar untuk registrasi kandidat

                    </p>
                    <p class="my-4 py-5">
                        Lengkapi data yang diperlukan pada proses registrasi

                    </p>
                    <p class="my-4 py-5 ">
                        Tunggu pemberitahuan setelah melakukan registrasi

                    </p>
                    <p class="my-4 py-5">
                        Ikuti pelatihan sesuai prosedur Areakerja.com

                    </p>
                    <p class="my-4 py-5 text-white">
                        makan makanan bergizi

                    </p>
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
            <path stroke="currentColor" stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="m5 15 7-7 7 7" />
        </svg>

    </div>
    <div>
        <div
            class="absolute left-56 bottom-[500px] text-white transition-colors bg-gradient-to-r  from-orange-500 to-amber-500 rounded-[90px]">
            <div class="p-10 pl-2">
                <img src="{{ Vite::asset('resources/img/mamang3.png') }}" class="w-[300px] h-[250px] rounded-[40px]"
                    width="120">
            </div>
        </div>
        <div class="absolute left-[550px] bottom-[625px] text-white transition-colors bg-gradient-to-r  from-orange-500 to-amber-500 rounded-[90px]">
            <svg class="w-14 h-14 text-white" aria-hidden="true" xmlns="http://www.w3.org/2000/svg"
                width="24" height="24" fill="none" viewBox="0 0 24 24">
                <path stroke="currentColor" stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                    d="M19 12H5m14 0-4 4m4-4-4-4" />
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
@endsection
