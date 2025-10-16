@extends('nonuser.layouts.default.dashboard')
@section('content')
@php
    use Carbon\Carbon;
    Carbon::setLocale('id');
@endphp
   <a type="button" onclick="topFunction()"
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

    </a>
    <script>
        function topFunction() {
            window.scrollTo({
                top: 0,
                behavior: 'smooth'
            });
        }
    </script>
    <a type="button" onclick="history.back()"
            class="absolute top-24 right-6 text-gray-500 hover:text-gray-800 transition-colors mr-10">
            <svg class="h-10 w-10" role="button" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 20 20"
                fill="currentColor">
                <title>Tutup</title>
                <path
                    d="M14.348 14.849a1.2 1.2 0 0 1-1.697 0L10 11.819l-2.651 3.029a1.2 1.2 0 1 1-1.697-1.697l2.758-3.15-2.759-3.152a1.2 1.2 0 1 1 1.697-1.697L10 8.183l2.651-3.031a1.2 1.2 0 1 1 1.697 1.697l-2.758 3.15 2.758 3.152a1.2 1.2 0 0 1 0 1.697z" />
            </svg>
        </a>

    {{-- < class="pt-20 mt-2.5" style="font-family: 'Poppins', sans-serif;">
        <div class="flex overflow-x-auto space-x-6 scrollbar-hide pb-10  pt">

            @foreach ($tipskerja as $item)
                @if ($item->image)
                    <div class="h-96 w-full flex-shrink-0">
                        <img src="{{ asset('storage/' . $item->image) }}" alt="{{ $item->judul }}" class="w-full h-full ">
                    </div>
                @endif
            @endforeach
        </div>
        <div class="px-72 pb-10">
            <div class="flex">

                <div class="rounded-3xl border-2 w-max py-2 px-8 border-gray-900 font-medium">
                    Tips
                </div>
                <div
                    class="rounded-3xl border-2 w-max py-2 px-8 ml-4 bg-orange-500 text-white border-orange-500 font-medium">
                    Top News
                </div>
            </div>
            <div class="pt-4">
                <p>
                    @foreach ($tipskerja as $item)
                        <h3 class="font-semibold text-lg">{{ $item->judul }}</h3>
                    @endforeach
                </p>
            </div>
        </div> --}}

    <div>

        @if ($tipskerja)
            <div class="flex pb-10 pt-20 mt-2.5">

                {{-- Tampilkan gambar tips kerja terbaru secara langsung --}}
                @if ($tipskerja->image)
                    {{-- Hapus @foreach. Langsung akses variabel $latestTip --}}
                    <div class="h-[600px] w-full flex-shrink-0">
                        <img src="{{ asset('storage/' . $tipskerja->image) }}"
                            class="w-full h-full ">
                    </div>
                @endif
            </div>

            <div class="px-80 pb-10">
                <div class="flex">
                    <div class="rounded-3xl border-2 w-max py-2 px-8 border-gray-900 font-medium">
                        Tips
                    </div>
                    <div
                        class="rounded-3xl border-2 w-max py-2 px-8 ml-4 bg-orange-500 text-white border-orange-500 font-medium">
                        Top News
                    </div>
                </div>
                <div class="pt-4">
                    {{-- Tampilkan judul tips kerja terbaru secara langsung --}}
                    <p>
                        {{-- Hapus @foreach. Langsung tampilkan judul dari $latestTip --}}
                    <h3 class="font-serif font-semibold text-4xl  capitalize ">
                        {{ $tipskerja->judul }}
                    </h3>
                    </p>
                </div>
                <div class="w-full justify-end items-end flex">
                    <div class="bg-orange-500 px-3 py-0.5 rounded-2xl items-center">

                        <svg class="w-7 h-7 text-white rotate-45" aria-hidden="true" xmlns="http://www.w3.org/2000/svg"
                            width="24" height="24" fill="none" viewBox="0 0 24 24">
                            <path stroke="currentColor" stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                d="M12 6v13m0-13 4 4m-4-4-4 4" />
                        </svg>
                    </div>
                    <div class="ml-4">
                        <svg class="w-7 h-7 text-gray-600 " aria-hidden="true" xmlns="http://www.w3.org/2000/svg"
                            width="24" height="24" fill="none" viewBox="0 0 24 24">
                            <path stroke="currentColor" stroke-linecap="round" stroke-width="2"
                                d="M7.926 10.898 15 7.727m-7.074 5.39L15 16.29M8 12a2.5 2.5 0 1 1-5 0 2.5 2.5 0 0 1 5 0Zm12 5.5a2.5 2.5 0 1 1-5 0 2.5 2.5 0 0 1 5 0Zm0-11a2.5 2.5 0 1 1-5 0 2.5 2.5 0 0 1 5 0Z" />
                        </svg>
                    </div>
                </div>
                <div class="justify-between w-full flex mt-2">
                    <p class="text-xs text-orange-500 font-semibold" style="font-family: 'Poppins', sans-serif;">
                        Areakerja.com</p>
                    <p class="text-xs text-orange-500 font-semibold" style="font-family: 'Poppins', sans-serif;">
                        {{ $tipskerja->created_at->setTimezone('Asia/Jakarta')->translatedFormat('l , d F Y H:i T') }}</p>
                </div>
            </div>
        @endif
        <div class="px-80 pb-32 pt-10">
            <div>
                <h3 class=" font-semibold text-2xl  capitalize ">
                        {!! $tipskerja->isi !!}
                    </h3>
            </div>
        </div>


    </div>
    <style>
    .px-80 img {
        width: 100% !important;
        height: 500px !important;
        object-fit: cover;
        border-radius: 12px; /* opsional, biar rapi */
    }
    </style>



@endsection
