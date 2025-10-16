@extends('admin.layouts.default.dashboard')
@section('title', 'Data Non Kandidat')
@section('content')


    <div class="px-4 pt-6">
        <div class="mb-4 flex justify-between items-center">
            {{-- <div class="h-11 flex items-center whitespace-nowrap gap-2 text-white bg-primary-700 hover:bg-orange-800 focus:ring-4 focus:ring-primary-300 font-medium rounded-lg text-sm px-3 py-2 dark:bg-orange-500 dark:hover:bg-orange-700 dark:focus:ring-primary-800 w-48">
                Add New Supplier
                <svg class="w-6 h-6 text-gray-800 dark:text-white ml-auto" aria-hidden="true"
                    xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24">
                    <path stroke="currentColor" stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                        d="m19 9-7 7-7-7" />
                </svg>


            </div> --}}
            <div class="relative inline-block text-left mb-4 w-56">
                <!-- Tombol utama -->
                <button id="dropdownBtn"
                    class="h-11 flex items-center whitespace-nowrap gap-2 text-white bg-primary-700 hover:bg-orange-800 focus:ring-4 focus:ring-primary-300
          font-medium rounded-lg text-sm px-3 py-2 dark:bg-orange-500 dark:hover:bg-orange-700
          dark:focus:ring-primary-800 ">
                    Non Kandidat
                    <svg class="w-6 h-6 text-white dark:text-white ml-auto" aria-hidden="true"
                        xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24">
                        <path stroke="currentColor" stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                            d="m19 9-7 7-7-7" />
                    </svg>
                </button>

                <!-- Menu dropdown -->
                <div id="dropdownMenu"
                    class="absolute hidden mt-2 w-full bg-orange-500 text-white rounded-lg shadow-lg z-20 ">
                    <a href="{{ Route('kandidat') }}">
                        <button data-value="Kandidat"
                            class="w-full text-left px-4 py-2 hover:bg-gray-100 hover:text-orange-500 rounded-t-lg">Kandidat
                        </button>
                    </a>
                    <a href="{{ Route('nonkandidat') }}">
                        <button data-value="Non Kandidat"
                            class="w-full text-left px-4 py-2 hover:bg-gray-100 hover:text-orange-500 ">Non Kandidat
                        </button>
                    </a>
                    <a href="{{ Route('calonkandidat') }}">
                        <button data-value="Calon Kandidat"
                            class="w-full text-left px-4 py-2 hover:bg-gray-100 hover:text-orange-500 rounded-bl-lg rounded-br-lg">Calon
                            Kandidat
                        </button>
                    </a>
                </div>
            </div>



            <div class="w-full flex justify-end">
                <form action="{{ route('nonkandidat') }}" method="GET">
                    <div class="flex items-center gap-2 ">

                        <div class="ml-auto flex items-center gap-2">
                            <input type="text" name="search" placeholder="Nama / Skill / Pendidikan"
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

        <div class="relative overflow-x-auto shadow-md border border-gray-300 p-2 rounded-lg">
            <table class="w-full text-sm text-center text-gray-500 dark:text-gray-400 ">
                <thead class="text-lg text-gray-700 bg-gray-50 dark:bg-white dark:text-gray-900">
                    <tr>
                        <th scope="col" class="px-6 py-3">
                            ID
                        </th>
                        <th scope="col" class="px-6 py-3">
                            Nama
                        </th>
                        <th scope="col" class="px-6 py-3">
                            Skill
                        </th>
                        <th scope="col" class="px-6 py-3">
                            Pendidikan
                        </th>
                        <th scope="col" class="px-6 py-3">
                            Alamat
                        </th>
                        <th scope="col" class="px-6 py-3">
                            Aksi
                        </th>
                    </tr>
                </thead>
                <tbody>
                    @php($no = 1)
                    @forelse ($non as $row)
                        <tr
                            class="bg-white border-b dark:bg-white-800 text-gray-700 font-semibold text-lg dark:border-gray-300 ">
                            <th class="w-12  whitespace-nowrap ">
                                {{ $no++ }}
                            </th>
                            <td class="px-6 py-4 capitalize">
                                {{ $row->username }}
                            </td>
                            <td class="px-6 py-4">
                                {{ $row->skill }}
                            </td>
                            <td class="px-6 py-4">
                                {{ $row->pendidikan }}
                            </td>
                            <td class="px-6 py-4 text-left">
                                {{ $row->alamat }}
                            </td>
                            <td class="px-6 py-4">

                                <a href="{{ route('nonkandidat.detail', $row->id) }}">

                                    <button type="button"
                                        class="inline-flex items-center px-3 py-2 text-sm font-medium text-center text-orange-500 bg-orange-500 rounded-lg hover:bg-red-800 focus:ring-4 focus:ring-red-300 dark:focus:ring-red-900">
                                        <svg class="w-6 h-6 text-gray-800 dark:text-white" aria-hidden="true"
                                            xmlns="http://www.w3.org/2000/svg" width="24" height="24" fill="none"
                                            viewBox="0 0 24 24">
                                            <path stroke="currentColor" stroke-width="2"
                                                d="M21 12c0 1.2-4.03 6-9 6s-9-4.8-9-6c0-1.2 4.03-6 9-6s9 4.8 9 6Z" />
                                            <path stroke="currentColor" stroke-width="2"
                                                d="M15 12a3 3 0 1 1-6 0 3 3 0 0 1 6 0Z" />
                                        </svg>


                                    </button>
                                </a>
                                <button type="button"
                                    class="open-modal-button inline-flex items-center px-3 py-2 text-sm font-medium text-center text-orange-500 bg-orange-500 rounded-lg hover:bg-red-800 focus:ring-4 focus:ring-red-300 dark:focus:ring-red-900">

                                    <svg class="w-6 h-6 text-gray-800 dark:text-white" aria-hidden="true"
                                        xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24"
                                        stroke-width="1.5" stroke="currentColor" class="size-6">
                                        <path stroke-linecap="round" stroke-linejoin="round"
                                            d="M18.364 18.364A9 9 0 0 0 5.636 5.636m12.728 12.728A9 9 0 0 1 5.636 5.636m12.728 12.728L5.636 5.636" />
                                    </svg>


                                </button>
                            </td>
                        </tr>
                        {{-- Modal Delete Item --}}
                        <div id="drawer-delete-product-default"
                            class="hidden fixed inset-0 z-40 flex items-center justify-center w-full h-screen p-4 overflow-y-auto bg-black/50"
                            tabindex="-1" aria-labelledby="drawer-label" aria-hidden="true">

                            <div class="relative w-full max-w-sm p-6 bg-white rounded-lg shadow-lg dark:bg-white">



                                <div class="flex flex-col items-center">
                                    <svg class="w-16 h-16 mt-4 mb-4 text-red-600" fill="none" stroke="currentColor"
                                        viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                            d="M12 8v4m0 4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                                    </svg>
                                    <h3 class="mb-6 text-lg text-gray-500 dark:text-gray-900 text-center">
                                        Yakin Akan Membekukan
                                    </h3>
                                </div>

                                <div class="flex justify-center gap-2">
                                    <a href="{{ route('hapus.nonkandidat', $row->id) }}"
                                        class="text-white bg-green-500 hover:bg-green-700 focus:ring-4 focus:ring-green-300 font-medium rounded-lg text-sm inline-flex items-center px-4 py-2.5 text-center dark:focus:ring-green-900">
                                        Ya
                                    </a>
                                    <a href="#"
                                        class="text-white bg-red-500 hover:bg-red-700 focus:ring-4 focus:ring-red-300 border border-red-600 font-medium inline-flex items-center rounded-lg text-sm px-4 py-2.5 text-center dark:bg-red-600 dark:text-white dark:border-red-700 dark:hover:bg-red-800 dark:focus:ring-red-900"
                                        data-drawer-hide="drawer-delete-product-default">
                                        Tidak
                                    </a>
                                </div>

                            </div>
                        </div>
                    @empty
                        <tr>
                            <td colspan="6" class="px-6 py-4 text-center text-gray-500 dark:text-gray-400">
                                No Non Kadidat Found
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>



    {{-- JavaScript untuk mengontrol modal --}}
    <script>
        // const openButton = document.getElementById('open-modal-button');
        const modal = document.getElementById('drawer-delete-product-default');
        const closeButtons = document.querySelectorAll('[data-drawer-dismiss], [data-drawer-hide]');
        const btn = document.getElementById("dropdownBtn");
        const menu = document.getElementById("dropdownMenu");


        // Menampilkan modal saat tombol "Delete item" diklik
        // openButton.addEventListener('click', () => {
        //     modal.classList.remove('hidden');
        //     modal.classList.add('flex');
        // });

        document.querySelectorAll('.open-modal-button').forEach(button => {
            button.addEventListener('click', () => {
                modal.classList.remove('hidden');
                modal.classList.add('flex');
            });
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
