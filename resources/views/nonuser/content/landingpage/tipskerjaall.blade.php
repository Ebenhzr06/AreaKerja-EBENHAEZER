@extends('nonuser.layouts.default.dashboard')
@section('content')
@php
    use Carbon\Carbon;
    Carbon::setLocale('id');
@endphp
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

    <div class="grid grid-cols-4 gap-2 w-full my-4 gap-y-6 px-80 pb-10 pt-20 ">

        @foreach ($tipskerja as $item)
            @if ($item->image)
                <a href="{{ route('tipskerjadetail.nonuser', $item->id) }}" class="col-span-1 hover:shadow-lg hover:shadow-gray-300 rounded-md p-2 ">
                    <div class="">
                        <img src="{{ asset('storage/' . $item->image) }}" alt="{{ $item->judul }}"
                            class="w-full h-72 object-cover rounded-2xl">
                    </div>
                    <div class="mt-2">
                        <div class="flex text-center">
                            <img src="{{ Vite::asset('resources/img/areakerja.png') }}" alt="Logo"
                                class="h-6 flex items-center ">
                            <span class="text-gray-500 font-semibold text-sm ml-1"
                                style="font-family: 'Poppins', sans-serif;">Areakerja.com •
                                {{ $item->created_at->setTimezone('Asia/Jakarta')->translatedFormat('d F Y') }}</span>
                        </div>
                        <h3 class="font-semibold text-lg capitalize line-clamp-2"
                            style="font-family: 'Poppins', sans-serif;">{{ $item->judul }}</h3>
                        <p class="font-semibold text-sm capitalize line-clamp-2 text-gray-500"
                            style="font-family: 'Poppins', sans-serif;">{{ $item->deskripsi }}</p>
                    </div>
                </a>
            @endif
        @endforeach
        <div>
        <a type="button" onclick="history.back()"
            class="absolute top-24 right-6 text-gray-500 hover:text-gray-800 transition-colors mr-10">
            <svg class="h-10 w-10" role="button" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 20 20"
                fill="currentColor">
                <title>Tutup</title>
                <path
                    d="M14.348 14.849a1.2 1.2 0 0 1-1.697 0L10 11.819l-2.651 3.029a1.2 1.2 0 1 1-1.697-1.697l2.758-3.15-2.759-3.152a1.2 1.2 0 1 1 1.697-1.697L10 8.183l2.651-3.031a1.2 1.2 0 1 1 1.697 1.697l-2.758 3.15 2.758 3.152a1.2 1.2 0 0 1 0 1.697z" />
            </svg>
        </a>
    </div>
    </div>
@endsection
