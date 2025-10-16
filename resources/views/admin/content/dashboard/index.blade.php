@extends('admin.layouts.default.dashboard')
@section('title', 'Dashboard')
@section('content')

    <div class="px-4 pt-6" style="font-family: 'Poppins', sans-serif;">

        <div class="grid w-full grid-cols-4 gap-4 mt-4 xl:grid-cols-4 2xl:grid-cols-4">
            <div class="items-center justify-between p-4 bg-white border  border-gray-200  shadow-lg rounded-lg sm:flex">
                <div class="w-full">
                    <h3 class="text-base font-semibold text-gray-500 dark:text-gray-900">Perusahaan</h3>
                    <span
                        class="text-2xl font-bold leading-none text-gray-900 sm:text-3xl dark:text-gray-900">{{ $totalperusahaan }}</span>
                    <p class="flex items-center text-base font-normal text-gray-500 dark:text-gray-400">

                        <a href="{{ route('perusahaan') }}">
                            Lihat detail
                        </a>

                    </p>
                </div>
                <div class="w-full" id="new-products-chart"></div>
            </div>

            <div class="items-center justify-between p-4 bg-white border border-gray-200 rounded-lg shadow-lg sm:flex">
                <div class="w-full">
                    <h3 class="text-base font-semibold text-gray-500 dark:text-gray-900">Kadidat</h3>
                    <span
                        class="text-2xl font-bold leading-none text-gray-900 sm:text-3xl dark:text-gray-900">{{ $totalkandidat }}</span>
                    <p class="flex items-center text-base font-normal text-gray-500 dark:text-gray-400">

                         <a href="{{ route('kandidat') }}">
                            Lihat detail
                        </a>
                    </p>
                </div>
                <div class="w-full" id="week-signups-chart"></div>
            </div>
            <div class="items-center justify-between p-4 bg-white border  border-gray-200  shadow-lg rounded-lg sm:flex">
                <div class="w-full">
                    <h3 class="text-base font-semibold text-gray-500 dark:text-gray-900">Non Kadidat</h3>
                    <span
                        class="text-2xl font-bold leading-none text-gray-900 sm:text-3xl dark:text-gray-900">{{ $totalnonkandidat }}</span>
                    <p class="flex items-center text-base font-normal text-gray-500 dark:text-gray-400">

                        <a href="{{ route('nonkandidat') }}">
                            Lihat detail
                        </a>
                    </p>
                </div>
                <div class="w-full" id="new-products-chart"></div>
            </div>

            <div class="items-center justify-between p-4 bg-white border border-gray-200 rounded-lg shadow-lg sm:flex">
                <div class="w-full">
                    <h3 class="text-base font-semibold text-gray-500 dark:text-gray-900">Lowongan</h3>
                    <span
                        class="text-2xl font-bold leading-none text-gray-900 sm:text-3xl dark:text-gray-900">{{ $totalrecruitment }}</span>
                    <p class="flex items-center text-base font-normal text-gray-500 dark:text-gray-400">

                       <a href="{{ route('recruitment') }}">
                            Lihat detail
                        </a>
                    </p>
                </div>
                <div class="w-full" id="week-signups-chart"></div>
            </div>

        </div>


    </div>
    <br><br><br><br>
@endsection
