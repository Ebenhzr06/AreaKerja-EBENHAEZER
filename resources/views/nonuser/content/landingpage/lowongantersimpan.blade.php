@extends('nonuser.layouts.default.dashboard')
@section('content')
    <div class="pt-20 mt-2.5 ">
        {{-- <div class="overflow-hidden">
            <img src="{{ Vite::asset('resources/img/talenthunter.jpg') }}" class="w-full h-[822px]" width="120">
        </div> --}}
        <div class="relative w-full h-[822px]  bg-cover"
            style="background-image: url('{{ Vite::asset('resources/img/lowongantersimpan.png') }}')">
            <div class="absolute inset-0 bg-black/40"></div>
            <div class="px-56 pt-64 relative">

                <p class="font-bold text-white capitalize text-6xl" style="font-family: 'Poppins', sans-serif;">
                    Lowongan Tersimpan
                </p>
                <p class=" text-white  text-4xl mt-6 " style="font-family: 'Poppins', sans-serif;">
                    Lowongan anda yang sudah tersimpan

                <p class=" text-white  text-4xl mt-2 " style="font-family: 'Poppins', sans-serif;">
                    disistem areakerja.com
                </p>
                </p>
                <button class=" text-white text-2xl bg-orange-500 rounded-xl mt-10 px-8 py-2"
                    style="font-family:s 'Poppins', sans-serif;">
                    Daftar
                </button>
            </div>
            {{-- <div class="relative z-10 flex items-center justify-center h-full text-white">
                <h1 class="text-4xl font-bold">Teks di atas gambar</h1>
            </div> --}}
        </div>
        <div class="pb-28 pt-10 px-20">

            <a href="{{ route("lowongantersimpandetail.nonuser") }}">
            <div class="mt-1  py-4 px-2 w-full flex rounded-lg shadow-lg">
                    <div class="mt-2">
                        <img src="{{ Vite::asset('resources/img/seveninc.jpg') }}"
                            class="object-cover rounded-full  w-24 h-24 mx-4" width="120">
                    </div>
                    <div class="py-4 w-full pr-10">
                        <p class="text-sm">Seven Inc</p>
                        <p class="text-lg font-semibold">UI/UX Designer</p>
                        <p class="text-sm">Jakarta</p>
                        <div class="w-full flex justify-between">
                            <div class="bg-gray-300 w-max text-gray-600 p-1 mt-4 font-semibold rounded-md text-sm">
                                Rp. 4.500.000 - Rp. 7.000.000 per bulan
                            </div>
                            <p class="text-xs font-medium text-gray-600 mt-6 ml-10">Aktif 2 jam yang lalu</p>
                        </div>
                    </div>
                </div>
            </a>
            <a href="{{ route("lowongantersimpandetail.nonuser") }}">
            <div class="mt-1  py-4 px-2 w-full flex rounded-lg shadow-lg">
                    <div class="mt-2">
                        <img src="{{ Vite::asset('resources/img/seveninc.jpg') }}"
                            class="object-cover rounded-full  w-24 h-24 mx-4" width="120">
                    </div>
                    <div class="py-4 w-full pr-10">
                        <p class="text-sm">Seven Inc</p>
                        <p class="text-lg font-semibold">UI/UX Designer</p>
                        <p class="text-sm">Jakarta</p>
                        <div class="w-full flex justify-between">
                            <div class="bg-gray-300 w-max text-gray-600 p-1 mt-4 font-semibold rounded-md text-sm">
                                Rp. 4.500.000 - Rp. 7.000.000 per bulan
                            </div>
                            <p class="text-xs font-medium text-gray-600 mt-6 ml-10">Aktif 2 jam yang lalu</p>
                        </div>
                    </div>
                </div>
            </a>
            <a href="{{ route("lowongantersimpandetail.nonuser") }}">
            <div class="mt-1  py-4 px-2 w-full flex rounded-lg shadow-lg">
                    <div class="mt-2">
                        <img src="{{ Vite::asset('resources/img/seveninc.jpg') }}"
                            class="object-cover rounded-full  w-24 h-24 mx-4" width="120">
                    </div>
                    <div class="py-4 w-full pr-10">
                        <p class="text-sm">Seven Inc</p>
                        <p class="text-lg font-semibold">UI/UX Designer</p>
                        <p class="text-sm">Jakarta</p>
                        <div class="w-full flex justify-between">
                            <div class="bg-gray-300 w-max text-gray-600 p-1 mt-4 font-semibold rounded-md text-sm">
                                Rp. 4.500.000 - Rp. 7.000.000 per bulan
                            </div>
                            <p class="text-xs font-medium text-gray-600 mt-6 ml-10">Aktif 2 jam yang lalu</p>
                        </div>
                    </div>
                </div>
            </a>
            <a href="{{ route("lowongantersimpandetail.nonuser") }}">
            <div class="mt-1  py-4 px-2 w-full flex rounded-lg shadow-lg">
                    <div class="mt-2">
                        <img src="{{ Vite::asset('resources/img/seveninc.jpg') }}"
                            class="object-cover rounded-full  w-24 h-24 mx-4" width="120">
                    </div>
                    <div class="py-4 w-full pr-10">
                        <p class="text-sm">Seven Inc</p>
                        <p class="text-lg font-semibold">UI/UX Designer</p>
                        <p class="text-sm">Jakarta</p>
                        <div class="w-full flex justify-between">
                            <div class="bg-gray-300 w-max text-gray-600 p-1 mt-4 font-semibold rounded-md text-sm">
                                Rp. 4.500.000 - Rp. 7.000.000 per bulan
                            </div>
                            <p class="text-xs font-medium text-gray-600 mt-6 ml-10">Aktif 2 jam yang lalu</p>
                        </div>
                    </div>
                </div>
            </a>
            <a href="{{ route("lowongantersimpandetail.nonuser") }}">
            <div class="mt-1  py-4 px-2 w-full flex rounded-lg shadow-lg">
                    <div class="mt-2">
                        <img src="{{ Vite::asset('resources/img/seveninc.jpg') }}"
                            class="object-cover rounded-full  w-24 h-24 mx-4" width="120">
                    </div>
                    <div class="py-4 w-full pr-10">
                        <p class="text-sm">Seven Inc</p>
                        <p class="text-lg font-semibold">UI/UX Designer</p>
                        <p class="text-sm">Jakarta</p>
                        <div class="w-full flex justify-between">
                            <div class="bg-gray-300 w-max text-gray-600 p-1 mt-4 font-semibold rounded-md text-sm">
                                Rp. 4.500.000 - Rp. 7.000.000 per bulan
                            </div>
                            <p class="text-xs font-medium text-gray-600 mt-6 ml-10">Aktif 2 jam yang lalu</p>
                        </div>
                    </div>
                </div>
            </a>

            {{-- <div class="w-full justify-center flex mt-8">
                <button class="px-12 py-3 bg-orange-500 text-white font-semibold text-xl rounded-lg">Lihat Lebih Banyak</button>
            </div> --}}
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
    <script>
        function topFunction() {
            window.scrollTo({
                top: 0,
                behavior: 'smooth'
            });
        }
    </script>
@endsection
