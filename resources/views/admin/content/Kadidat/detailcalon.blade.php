@extends('admin.layouts.default.dashboard')
@section('title', 'Detail Calon Kandidat')
@section('content')
    <div class="px-10 pt-10 mt-14 scale-90" style="font-family: 'Poppins', sans-serif;">
        <div class="w-full bg-orange-500 border rounded-2xl shadow-lg shadow-gray-300">
            <div class="mt-14 ml-24  flex">
                <a type="button" onclick="history.back()"
                    class="absolute -right-10 top-0 text-gray-300 hover:text-gray-600 transition-colors mr-10">
                    <svg class="h-10 w-10" role="button" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 20 20"
                        fill="currentColor">
                        <title>Tutup</title>
                        <path
                            d="M14.348 14.849a1.2 1.2 0 0 1-1.697 0L10 11.819l-2.651 3.029a1.2 1.2 0 1 1-1.697-1.697l2.758-3.15-2.759-3.152a1.2 1.2 0 1 1 1.697-1.697L10 8.183l2.651-3.031a1.2 1.2 0 1 1 1.697 1.697l-2.758 3.15 2.758 3.152a1.2 1.2 0 0 1 0 1.697z" />
                    </svg>
                </a>

                @if (Storage::disk('public')->exists('profiles/' . Auth::id() . '.jpg'))
                    <img src="{{ asset('storage/profiles/' . Auth::id() . '.jpg') }}"
                        class="object-cover rounded-full w-40 h-40 mr-4" width="120">
                @else
                    <img src="{{ Vite::asset('resources/img/download.jpeg') }}"
                        class="object-cover rounded-full w-40 h-40 mr-4" width="120">
                @endif

                {{-- @foreach ($calon as $row) --}}

                {{-- <p class="ml-14 mt-10 font-bold text-3xl text-white"> {{ $calon->username }}</p> --}}
                <p class="ml-14 mt-12 font-bold text-4xl text-white capitalize"> {{ $calon->username }}</p>

                {{-- @endforeach --}}
            </div>
            <div class="grid grid-cols-3 gap-6 mb-10 text-white px-6">

                <div class="mt-10 ml-24 mb-14 ">
                    <p class="mt-10 font-semibold text-3xl">Divisi</p>
                    <p class="mt-2 font-semibold text-2xl">{{ $calon->skill }}</p>
                </div>
                <div class="mt-10 ml-24 mb-14 ">
                    <p class="mt-10 font-semibold text-3xl">Mulai Pelatihan</p>
                    <p class="mt-2 font-semibold text-2xl">23 Agustust 2020</p>
                </div>
                <div class="mt-10 ml-24 mb-14 ">
                    <p class="mt-10 font-semibold text-3xl">Selesai Pelatihan</p>
                    <p class="mt-2 font-semibold text-2xl">20 September 2020</p>
                </div>
            </div>


        </div>
        <div class=" justify-center flex items-center mt-10 ">
            <button type="submit"
                class="h-14  text-center flex items-center gap-2 text-white
               font-semibold rounded-lg text-2xl px-5 bg-green-500 hover:bg-green-700 w-2/4">
                <p class="text-center w-full">
                    Lulus

                </p>


            </button>

        </div>
        <div class=" justify-center flex items-center mt-10 ">
            <button type="submit"
                class="h-14  text-center flex items-center gap-2 text-white
               font-semibold rounded-lg text-2xl px-5 bg-red-500 hover:bg-red-700 w-2/4">
                <p class="text-center w-full">
                    Gugur

                </p>


            </button>

        </div>


    </div>
@endsection
