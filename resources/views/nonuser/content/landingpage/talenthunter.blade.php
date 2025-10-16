@extends('nonuser.layouts.default.dashboard')
@section('content')
    <div class="pt-20 mt-2.5 ">
        {{-- <div class="overflow-hidden">
            <img src="{{ Vite::asset('resources/img/talenthunter.jpg') }}" class="w-full h-[822px]" width="120">
        </div> --}}
        <div class="relative w-full h-[822px]  bg-cover"
            style="background-image: url('{{ Vite::asset('resources/img/talenthunter.jpg') }}')">
            <div class="absolute inset-0 bg-black/40"></div>
            <div class="px-56 pt-64 relative">

                <p class="font-bold text-white capitalize text-6xl" style="font-family: 'Poppins', sans-serif;">
                    Talent Hunter
                </p>
                <p class=" text-white  text-4xl mt-6 " style="font-family: 'Poppins', sans-serif;">
                    Daftarkan perusahaan anda dan biar kami
                <p class=" text-white  text-4xl mt-2 " style="font-family: 'Poppins', sans-serif;">
                    yang mencarikan kandidat yang cocok untuk anda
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
        <div class="w-full h-[822px] bg-orange-500 bg-gradient-to-r  from-orange-500 to-amber-400 rounded-b-[75px] pt-24 px-40 flex">
            <div class="w-1/2">

                <img src="{{ Vite::asset('resources/img/mamang.png') }}" class="w-[600px] h-[600px] mx-auto scale-x-[-1]"
                    width="120">
            </div>
            <div class="w-1/2 pl-32 pt-10 text-white" style="font-family: 'Poppins', sans-serif;">
                <p class="text-5xl font-medium">
                    Langkah - Langkah Daftar Talent Hunter
                </p>
                {{-- <ol class="relative text-white text-2xl border-s-2 border-white  mt-14">
                     <li class="mb-14 ms-6">
                        <span
                            class="absolute flex items-center justify-center w-4 h-4 bg-white rounded-full -start-[9px] ring-4 ring-white  ">
                            <svg class="w-3.5 h-3.5 text-white " aria-hidden="true" xmlns="http://www.w3.org/2000/svg"
                                fill="currentColor" viewBox="0 0 20 16">

                            </svg>
                        </span>
                        <p class="font-medium leading-tight">Klik tombol daftar untuk mendaftarkan perusahaan anda</p>
                    </li>
                     <li class="mb-14 ms-6">
                        <span
                            class="absolute flex items-center justify-center w-4 h-4 bg-white rounded-full -start-[9px] ring-4 ring-white  ">

                        </span>
                        <p class="font-medium leading-tight">Mengisi formulir pendaftaran dan kirim formulir pendaftaran</p>
                    </li>
                     <li class="mb-14 ms-6">
                        <span
                            class="absolute flex items-center justify-center w-4 h-4 bg-white rounded-full -start-[9px] ring-4 ring-white  ">
                            <svg class="w-3.5 h-3.5 text-white " aria-hidden="true" xmlns="http://www.w3.org/2000/svg"
                                fill="currentColor" viewBox="0 0 20 16">

                            </svg>
                        </span>
                        <p class="font-medium leading-tight">Tunggu pemberitahuan selanjutnya setelah pendaftaran</p>
                    </li>
                     <li class="mb-14 ms-6">
                        <span
                            class="absolute flex items-center justify-center w-4 h-4 bg-white rounded-full -start-[9px] ring-4 ring-white  ">
                            <svg class="w-3.5 h-3.5 text-white " aria-hidden="true" xmlns="http://www.w3.org/2000/svg"
                                fill="currentColor" viewBox="0 0 20 16">

                            </svg>
                        </span>
                        <h3 class="font-medium leading-tight">Perusahaan berhasil didaftarkan</h3>
                    </li>
                </ol> --}}



                <ol class="relative text-white border-s-4 border-gray-200 pr-24 mt-14" style="font-family: 'Poppins', sans-serif;">
                    <li class="ms-10 mb-14">
                        <span
                            class="absolute flex items-center justify-center w-7 h-7 bg-white rounded-full -start-[16px]   ring-4 ring-white  ">

                        </span>
                        <h3 class="font-medium text-2xl leading-tight top-4">Klik tombol daftar untuk mendaftarkan perusahaan anda</h3>
                    </li>
                   <li class="ms-10 mb-14">
                        <span
                            class="absolute flex items-center justify-center w-7 h-7 bg-white rounded-full -start-[16px]   ring-4 ring-white  ">

                        </span>
                        <h3 class="font-medium text-2xl leading-tight">Mengisi formulir pendaftaran dan kirim formulir pendaftaran</h3>
                    </li>
                    <li class="ms-10 mb-14">
                        <span
                            class="absolute flex items-center justify-center w-7 h-7 bg-white rounded-full -start-[16px]   ring-4 ring-white  ">

                        </span>
                        <h3 class="font-medium text-2xl leading-tight">Tunggu pemberitahuan selanjutnya setelah pendaftaran</h3>
                    </li>
                    <li class="ms-10">
                        <span
                            class="absolute flex items-center justify-center w-7 h-7 bg-white rounded-full -start-[16px]   ring-4 ring-white  ">

                        </span>
                        <h3 class="font-medium text-2xl leading-tight">Perusahaan berhasil didaftarkan</h3>
                    </li>
                </ol>



            </div>
        </div>
        <div class="w-full px-32 py-20 ">
            <div class="w-full text-center text-5xl font-semibold text-orange-500 mb-24 justify-center"
                style="font-family: 'Poppins', sans-serif;">
                <p class=" ">
                    Benefit Talent Hunter
                </p>
                <div class="w-1/4 mt-8 h-2 bg-orange-500 rounded-full mx-auto"></div>
            </div>
            <div class="flex mt-6 w-full mb-8 text-orange-500 font-medium text-2xl"
                style="font-family: 'Poppins', sans-serif;">
                <div class="w-1/2">


                    <div class=" text-center items-center justify-center">
                        <img src="{{ Vite::asset('resources/img/jam.png') }}" class="w-48 h-44 mx-auto" width="120">
                        <p class="mt-4">
                            Kandidat
                        </p>
                        <p class="mt-4 px-24">
                            Mendapatkan kandidat sesuai kebutuhan perusahaan dan posisi yang ditujukan.
                        </p>
                    </div>
                    <div class=" text-center items-center justify-center mt-8">
                        <img src="{{ Vite::asset('resources/img/roket.png') }}" class="w-28 h-28 mx-auto" width="120">
                        <p class="mt-4 ">
                            Memudahkan
                        </p>
                        <p class="mt-4 px-20">
                            Mempermudah perusahaan dalam penyaringan kandidat.
                        </p>
                    </div>
                </div>
                <div class="w-1/2">


                    <div class=" text-center items-center justify-center">
                        <img src="{{ Vite::asset('resources/img/komputer.png') }}" class="w-48 h-44 mx-auto" width="120">
                        <p class="mt-4">
                            Siap Kerja
                        </p>
                        <p class="mt-4 px-20">
                            Kandidat yang didapatkan dipastikan siap kerja dengan perusahaan yang direkomendasikan
                        </p>
                    </div>
                    <div class=" text-center items-center justify-center mt-8">
                        <img src="{{ Vite::asset('resources/img/roket.png') }}" class="w-28 h-28 mx-auto" width="120">
                        <p class="mt-4">
                            Jaminan
                        </p>
                        <p class="mt-4 px-20">
                            Jaminan ganti kandidat yang baru jika tidak cocok dengan spesifikasi perusahaan.
                        </p>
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
