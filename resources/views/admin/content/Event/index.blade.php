@extends('admin.layouts.default.dashboard')
@section('title', 'Event')
@section('content')




    @if (session('success'))
        {{-- Notifikasi yang muncul di tengah layar --}}
        <div id="success-alert" class="fixed inset-0 z-50 flex items-center justify-center p-4">
            <div class="relative bg-white rounded-lg shadow-xl p-6 w-full max-w-md mx-auto">
                <div class="flex flex-col items-center justify-center">
                    {{-- Ikon Sukses --}}

                    <button type="button"
                        class="absolute top-3 right-3 text-green-400 hover:text-green-600 transition-colors"
                        onclick="this.closest('#success-alert').remove();">
                        <svg class="h-6 w-6" role="button" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 20 20"
                            fill="currentColor">
                            <title>Tutup</title>
                            <path
                                d="M14.348 14.849a1.2 1.2 0 0 1-1.697 0L10 11.819l-2.651 3.029a1.2 1.2 0 1 1-1.697-1.697l2.758-3.15-2.759-3.152a1.2 1.2 0 1 1 1.697-1.697L10 8.183l2.651-3.031a1.2 1.2 0 1 1 1.697 1.697l-2.758 3.15 2.758 3.152a1.2 1.2 0 0 1 0 1.697z" />
                        </svg>
                    </button>
                    <svg class="w-16 h-16 text-green-500 mb-4" fill="currentColor" viewBox="0 0 20 20">
                        <path fill-rule="evenodd"
                            d="M10 18a8 8 0 100-16 8 8 0 000 16zm3.707-9.293a1 1 0 00-1.414-1.414L9 10.586 7.707 9.293a1 1 0 00-1.414 1.414l2 2a1 1 0 001.414 0l4-4z"
                            clip-rule="evenodd" />

                    </svg>

                    {{-- Judul dan Pesan --}}
                    <h3 class="text-xl font-semibold text-gray-900 text-center">Event {{ session('success') }}</h3>
                    {{-- <p class="mt-2 text-sm text-gray-500 text-center">{{ session('success') }}</p> --}}


                </div>
            </div>
        </div>
    @endif
    <div class="p-6">

    <div class="mb-4 flex justify-between items-center">


        <div class="relative inline-block text-left ">
            <!-- Tombol utama -->
            <a id="dropdownBtn" href="{{ route('event.tambah') }}"
                class="h-11 flex items-center whitespace-nowrap gap-2 text-white hover:bg-orange-800 focus:ring-4
          font-medium rounded-lg text-sm px-4 py-2 dark:bg-orange-500 dark:hover:bg-orange-700
           w-42">
                Buat Post
            </a>

            <!-- Menu dropdown -->

        </div>



        <div class="w-full flex justify-end">
            <form action="{{ route('event') }}" method="GET">
                    <div class="flex items-center gap-2 ">

                        <div class="ml-auto flex items-center gap-2">
                            <input type="text" name="search" placeholder="Judul Event"
                                class="h-11 w-64 bg-gray-50 border border-gray-300 text-sm rounded-lg focus:ring-primary-500 focus:border-primary-500
               px-3 py-2 dark:bg-white dark:border-gray-600 dark:placeholder-gray-400 dark:text-gray-900
               dark:focus:ring-primary-500 dark:focus:border-primary-500"
                                value="{{ request('search') }}" />
                            <button type="submit"
                                class="h-11 flex items-center gap-2 text-white bg-primary-700 hover:bg-orange-800 focus:ring-4 focus:ring-primary-300
               font-medium rounded-lg text-sm px-5 dark:bg-orange-500 dark:hover:bg-orange-700
               dark:focus:ring-primary-800">
                                Cari


                            </button>
                        </div>
                    </div>
                </form>

        </div>

    </div>

    <div class="relative overflow-x-auto  border-gray-300 mt-10 ">
        <table class="w-full text-sm text-center text-gray-500 dark:text-gray-400 ">
            <thead class="text-lg text-gray-700 bg-gray-50 dark:bg-white dark:text-gray-900">
                <tr>
                    <th scope="col" class="px-6 py-3">
                        Status
                    </th>
                    <th scope="col" class="px-6 py-3">
                        Nama
                    </th>
                    <th scope="col" class="px-6 py-3">
                        Penutupan Pendaftaran
                    </th>
                    <th scope="col" class="px-6 py-3">
                        Quota
                    </th>
                    <th scope="col" class="px-6 py-3">
                        Mulai
                    </th>
                    <th scope="col" class="px-6 py-3">
                        Selesai
                    </th>
                    <th scope="col" class="px-6 py-3">
                        Aksi
                    </th>
                </tr>
            </thead>
            <tbody>
                @forelse ($event as $row)
                    <tr class="bg-white border-b dark:bg-white-800 text-gray-700 font-medium text-lg dark:border-gray-300 ">
                        @if ($row->status == 'buka')
                            <td class="px-6 py-4">
                                <span class="bg-green-500 text-white font-medium px-5 py-3 rounded-md ">
                                    {{ $row->status }}
                                </span>
                            </td>
                        @else
                            <td class="px-6 py-4">
                                <span class="bg-red-500 text-white font-medium px-5 py-3 rounded-md ">

                                    {{ $row->status ?? 'tutup' }}
                                </span>
                            </td>
                        @endif

                        <td class="px-6 py-4 text-blue-500">
                            <a href="{{ route('event.detail', $row->id) }}">
                                {{ $row->judul }}
                            </a>
                        </td>
                        <td class="px-6 py-4">
                            {{ \Carbon\Carbon::parse($row->pendaftaran)->format('d-m-Y') }}
                        </td>
                        <td class="px-6 py-4">
                            {{ $row->quota }}
                        </td>
                        <td class="px-6 py-4">
                            {{ \Carbon\Carbon::parse($row->mulai)->format('H:i') }}
                        </td>
                        <td class="px-6 py-4">
                            {{ \Carbon\Carbon::parse($row->selesai)->format('H:i') }}
                        </td>
                        <td class="px-6 py-4">
                            {{-- Tombol Delete yang akan membuka modal --}}
                            <button type="button"
                                class="open-modal-button inline-flex items-center px-3 py-2 text-sm font-medium text-center text-orange-500 bg-orange-500 rounded-lg hover:bg-red-800 focus:ring-4 focus:ring-red-300 dark:focus:ring-red-900">
                                <svg class="w-6 h-6 text-gray-800 dark:text-white" aria-hidden="true"
                                    xmlns="http://www.w3.org/2000/svg" width="24" height="24" fill="none"
                                    viewBox="0 0 24 24">
                                    <path stroke="currentColor" stroke-linecap="round" stroke-linejoin="round"
                                        stroke-width="2"
                                        d="M5 7h14m-9 3v8m4-8v8M10 3h4a1 1 0 0 1 1 1v3H9V4a1 1 0 0 1 1-1ZM6 7h12v13a1 1 0 0 1-1 1H7a1 1 0 0 1-1-1V7Z" />
                                </svg>

                            </button>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="6" class="px-6 py-4 text-center text-gray-500 dark:text-gray-400">
                            No Event found
                        </td>
                    </tr>
                @endforelse
            </tbody>

        </table>
    </div>
    </div>

    {{-- Modal Delete Item --}}
    {{-- <div id="drawer-delete-product-default"
        class="hidden fixed inset-0 z-40 flex items-center justify-center w-full h-screen p-4 overflow-y-auto bg-black/50"
        tabindex="-1" aria-labelledby="drawer-label" aria-hidden="true">

        <div class="relative w-full max-w-sm p-6 bg-white rounded-lg shadow-lg dark:bg-gray-800">



            <div class="flex flex-col items-center">
                <svg class="w-10 h-10 mt-4 mb-4 text-red-600" fill="none" stroke="currentColor" viewBox="0 0 24 24"
                    xmlns="http://www.w3.org/2000/svg">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                        d="M12 8v4m0 4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                </svg>
                <h3 class="mb-6 text-lg text-gray-500 dark:text-gray-400 text-center">
                    Are you sure you want to delete this product?
                </h3>
            </div>

            <div class="flex justify-center gap-2">
                <a href="#"
                    class="text-white bg-red-600 hover:bg-red-800 focus:ring-4 focus:ring-red-300 font-medium rounded-lg text-sm inline-flex items-center px-4 py-2.5 text-center dark:focus:ring-red-900">
                    Yes, I'm sure
                </a>
                <a href="#"
                    class="text-gray-900 bg-white hover:bg-gray-100 focus:ring-4 focus:ring-primary-300 border border-gray-200 font-medium inline-flex items-center rounded-lg text-sm px-4 py-2.5 text-center dark:bg-gray-800 dark:text-gray-400 dark:border-gray-600 dark:hover:text-white dark:hover:bg-gray-700 dark:focus:ring-gray-700"
                    data-drawer-hide="drawer-delete-product-default">
                    No, cancel
                </a>
            </div>
        </div>
    </div> --}}

    {{-- JavaScript untuk mengontrol modal --}}
    <script>
        const openButton = document.getElementById('open-modal-button');
        // const modal = document.getElementById('drawer-delete-product-default');
        const closeButtons = document.querySelectorAll('[data-drawer-dismiss], [data-drawer-hide]');
        const btn = document.getElementById("dropdownBtn");
        const menu = document.getElementById("dropdownMenu");


        // Menampilkan modal saat tombol "Delete item" diklik
        openButton.addEventListener('click', () => {
            modal.classList.remove('hidden');
            modal.classList.add('flex');
        });

        // Menyembunyikan modal saat tombol tutup atau "No, cancel" diklik
        closeButtons.forEach(button => {
            button.addEventListener('click', () => {
                modal.classList.remove('flex');
                modal.classList.add('hidden');
            });
        });

        // toggle menu
        btn.addEventListener("click", () => {
            menu.classList.toggle("hidden");
        });

        // ganti teks tombol sesuai pilihan
        menu.querySelectorAll("button").forEach(item => {
            item.addEventListener("click", () => {
                btn.childNodes[0].nodeValue = item.dataset.value; // ubah tulisan tombol
                menu.classList.add("hidden"); // tutup menu setelah pilih
            });
        });

        // klik di luar dropdown untuk menutup
        document.addEventListener("click", (e) => {
            if (!btn.parentNode.contains(e.target)) {
                menu.classList.add("hidden");
            }
        });
    </script>
@endsection
