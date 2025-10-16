@extends('admin.layouts.default.dashboard')

@section('content')
    {{-- <div class="px-8 pt-6"> --}}
    <div class=" scale-90" style="font-family: 'Poppins', sans-serif;">

        <div class="border-4  rounded-xl border-black">
            <div>
                <a type="button" onclick="history.back()"
                    class="absolute top-0 -right-20 text-gray-400 hover:text-gray-600 transition-colors mr-10">
                    <svg class="h-10 w-10" role="button" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 20 20"
                        fill="currentColor">
                        <title>Tutup</title>
                        <path
                            d="M14.348 14.849a1.2 1.2 0 0 1-1.697 0L10 11.819l-2.651 3.029a1.2 1.2 0 1 1-1.697-1.697l2.758-3.15-2.759-3.152a1.2 1.2 0 1 1 1.697-1.697L10 8.183l2.651-3.031a1.2 1.2 0 1 1 1.697 1.697l-2.758 3.15 2.758 3.152a1.2 1.2 0 0 1 0 1.697z" />
                    </svg>
                </a>
            </div>
            <div class="outline rounded-xl border-black shadow-lg shadow-gray-400">
                <div class="px-40 py-14 flex">

                    <div class="w-1/3">


                        <img src="{{ Vite::asset('resources/img/download.jpeg') }}" class=" rounded-lg  w-40 h-40"
                            width="120">

                    </div>

                    <p class="w-1/3 text-center mt-14 font-bold text-4xl text-gray-900 capitalize">{{ $perusahaan->nama_perusahaan }}
                    </p>
                </div>
            </div>

            <div class="mx-16 mt-14">
                <p class="font-semibold text-3xl">Deskripsi</p>
                <p class="my-4 ml-4 font-semibold text-xl text-gray-900">Lorem ipsum dolor sit amet consectetur. Eget
                    potenti mauris fringilla consectetur. Vel orci ultricies nibh pharetra urna. Natoque consequat cras
                    ornare eget arcu amet tortor. Vel in pulvinar posuere et enim vitae commodo sed.</p>

                <p class="mb-4 mt-14 font-semibold text-3xl">Visi</p>
                <p class="mt-4 ml-4 font-semibold text-xl text-gray-900">• Lorem ipsum dolor sit amet consectetur. Eget
                    potenti mauris fringilla consectetur.</p>
                <p class="mt-2 ml-4 font-semibold text-xl text-gray-900">• Lorem ipsum dolor sit amet consectetur. Eget
                    potenti mauris fringilla consectetur.</p>
                <p class="mt-2 ml-4 font-semibold text-xl text-gray-900">• Lorem ipsum dolor sit amet consectetur. Eget
                    potenti mauris fringilla consectetur.</p>

                <p class="mb-4 mt-14 font-semibold text-3xl">Misi</p>
                <p class="mt-4 ml-4 font-semibold text-xl text-gray-900">• Lorem ipsum dolor sit amet consectetur. Eget
                    potenti mauris fringilla consectetur.</p>
                <p class="mt-2 ml-4 font-semibold text-xl text-gray-900">• Lorem ipsum dolor sit amet consectetur. Eget
                    potenti mauris fringilla consectetur.</p>
                <p class="mt-2 ml-4 font-semibold text-xl text-gray-900">• Lorem ipsum dolor sit amet consectetur. Eget
                    potenti mauris fringilla consectetur.</p>

                <p class="mb-4 mt-14 font-semibold text-3xl">Data Perusahaan</p>
                <div class="mt-2 flex">
                    <div class="w-2/6">

                        <p class="mt-4 font-semibold text-2xl">User ID</p>
                        <p class="mt-4 font-semibold text-2xl">Username</p>
                        <p class="mt-4 font-semibold text-2xl">Email</p>
                        <p class="mt-4 font-semibold text-2xl">Kata Sandi</p>
                        <p class="mt-4 font-semibold text-2xl">Nama Perusahaan</p>
                        <p class="mt-4 font-semibold text-2xl">Legalitas</p>
                    </div>
                    <div class="ml-1x">

                        <p class="mt-4 ml-2 font-semibold text-2xl">: 085372342</p>
                        <p class="mt-4 ml-2 font-semibold text-2xl">: Seven_inc</p>
                        <p class="mt-4 ml-2 font-semibold text-2xl">: Alvinigga@gmail.com</p>
                        <p class="mt-4 ml-2 font-semibold text-2xl">: alviniggagay123</p>
                        <p class="mt-4 ml-2 font-semibold text-2xl">: {{ $perusahaan->nama_perusahaan }}</p>
                        <p class="mt-4 ml-2 font-semibold text-2xl">: Alvi Gay</p>

                    </div>
                </div>
                <p class="mb-4 mt-14 font-semibold text-3xl">Kontak</p>
                <div class="mt-2 flex">
                    <div class="w-2/6">

                        <p class="mt-4 font-semibold text-2xl">Perusahaan</p>
                        <p class="mt-4 font-semibold text-2xl">Whatsapp</p>
                    </div>
                    <div class="ml-1x">

                        <p class="mt-4 ml-2 font-semibold text-2xl">:  08-alvi-gay-12</p>
                        <p class="mt-4 ml-2 font-semibold text-2xl">: alvi gay 08</p>
                    </div>
                </div>
                <p class="mb-4 mt-14 font-semibold text-3xl">Lowongan</p>
                <div class="mb-14">

                    <div class="mt-6">
                        <p class="mt-4 font-semibold text-2xl text-blue-600">Front-End Developer</p>
                        <p class=" font-semibold text-lg text-gray-500">Yogyakarta</p>
                        <p class=" font-semibold text-lg text-gray-500">2 hari yang lalu</p>
                    </div>
                    <div class="mt-8">
                        <p class="mt-4  font-semibold text-2xl text-blue-600">Back-End Developer</p>
                        <p class=" font-semibold text-lg text-gray-500">Yogyakarta</p>
                        <p class=" font-semibold text-lg text-gray-500">2 hari yang lalu</p>
                    </div>
                    <div class="mt-8">
                        <p class="mt-4  font-semibold text-2xl text-blue-600">UI UX Designer</p>
                        <p class=" font-semibold text-lg text-gray-500">Yogyakarta</p>
                        <p class=" font-semibold text-lg text-gray-500">2 hari yang lalu</p>
                    </div>
                </div>

                {{-- <p class="my-4 font-semibold text-3xl">Culture Perusahaan</p>
                <p class="my-4 ml-4 font-semibold text-xl text-gray-900">{{ $talenthunter->culture_perusahaan }}</p>
                <p class="my-4 font-semibold text-3xl">Alamat Perusahaan</p>
                <p class="my-4 ml-4 font-semibold text-xl">{{ $talenthunter->alamat }}</p>
                <p class="my-4 font-semibold text-3xl">Kireteria Kandidat</p>
                <div class="mt-2 flex">
                    <div class="w-1/2">

                        <p class="mt-2 ml-2 font-semibold text-xl">Posisi Yang Di Butuhkan</p>
                        <p class="mt-2 ml-2 font-semibold text-xl">Jenis Kelamin</p>
                        <p class="mt-2 ml-2 font-semibold text-xl">Kisaran Gaji</p>
                        <p class="mt-2 ml-2 font-semibold text-xl">Detail Tambahan</p>
                    </div> --}}
                {{-- <div class="ml-4">
                        <p class="mt-2 ml-2 font-semibold text-xl">:</p>
                        <p class="mt-2 ml-2 font-semibold text-xl">:</p>
                        <p class="mt-2 ml-2 font-semibold text-xl">:</p>
                        <p class="mt-2 ml-2 font-semibold text-xl">:</p>
                    </div> --}}
                {{-- <div class="ml-1x">

                        <p class="mt-2 ml-2 font-semibold text-xl">: Front-End Developer</p>
                        <p class="mt-2 ml-2 font-semibold text-xl">: Laki - Laki</p>
                        <p class="mt-2 ml-2 font-semibold text-xl">: Rp 4.500.000 sampai Rp 6.500.000</p>
                        <p class="mt-2 ml-2 font-semibold text-xl">: Memiliki pengalaman kerja selama 1 Tahun</p>

                    </div> --}}
            </div>

        </div>


    </div>
    </div>
@endsection
