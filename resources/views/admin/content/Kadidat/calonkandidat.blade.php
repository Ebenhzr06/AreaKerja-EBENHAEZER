@extends('admin.layouts.default.dashboard')
@section('title', 'Data Calon Kandidat')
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
                    class="h-11 flex items-center whitespace-nowrap gap-2 text-white bg-primary-700 hover:bg-orange-800 focus:ring-4 focus:ring-primary-300 font-medium rounded-lg text-sm px-3 py-2 dark:bg-orange-500 dark:hover:bg-orange-700 dark:focus:ring-primary-800 ">
                    Calon Kandidat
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
                {{-- <form class="flex items-center gap-2" action="#" method="GET">
                    <label for="category-search" class="sr-only">Search</label>

                    <input type="text" name="search" id="category-search"
                        class="h-11 w-64 bg-gray-50 border border-gray-300 text-sm rounded-lg focus:ring-primary-500 focus:border-primary-500
               px-3 py-2 dark:bg-white dark:border-gray-600 dark:placeholder-gray-400 dark:text-gray-900
               dark:focus:ring-primary-500 dark:focus:border-primary-500"
                        placeholder="Nama / Username">

                    <button type="submit"
                        class="h-11 flex items-center gap-2 text-white bg-primary-700 hover:bg-orange-800 focus:ring-4 focus:ring-primary-300
               font-medium rounded-lg text-sm px-5 dark:bg-orange-500 dark:hover:bg-orange-700
               dark:focus:ring-primary-800">
                        Cari


                    </button>

                </form> --}}
                <form action="{{ route('calonkandidat') }}" method="GET">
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
                    @forelse ($calon as $row)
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

                                <a href="{{ route('calonkandidat.detail', $row->id) }}" type="button"
                                    class=" inline-flex items-center px-3 py-2 text-sm font-medium text-center text-orange-500 bg-orange-500 rounded-lg hover:bg-red-800 focus:ring-4 focus:ring-red-300 dark:focus:ring-red-900">

                                    <svg class="w-6 h-6 text-gray-800 dark:text-white" aria-hidden="true"
                                        xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24"
                                        stroke-width="1.5" stroke="currentColor" class="size-6">
                                        <path stroke="currentColor" stroke-width="2"
                                            d="M21 12c0 1.2-4.03 6-9 6s-9-4.8-9-6c0-1.2 4.03-6 9-6s9 4.8 9 6Z" />
                                        <path stroke="currentColor" stroke-width="2"
                                            d="M15 12a3 3 0 1 1-6 0 3 3 0 0 1 6 0Z" />
                                    </svg>
                                </a>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="6" class="px-6 py-4 text-center text-gray-500 dark:text-gray-400">
                                No Calon Kadidat Found
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>

    {{-- Modal Delete Item --}}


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
