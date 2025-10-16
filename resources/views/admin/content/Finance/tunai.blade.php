@extends('admin.layouts.default.dashboard')
@section('title', 'Data Tunai')
@section('content')


    <div class="px-4 pt-6">
        <div class="mb-4 flex justify-between items-center">
            {{-- <div
                class="h-11 flex items-center whitespace-nowrap gap-2 text-white bg-primary-700 hover:bg-orange-800 focus:ring-4 focus:ring-primary-300
          font-medium rounded-lg text-sm px-3 py-2 dark:bg-orange-500 dark:hover:bg-orange-700
          dark:focus:ring-primary-800 w-48">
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
                    Tunai
                    <svg class="w-6 h-6 text-gray-800 dark:text-white ml-auto" aria-hidden="true"
                        xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24">
                        <path stroke="currentColor" stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                            d="m19 9-7 7-7-7" />
                    </svg>
                </button>

                <!-- Menu dropdown -->
                <div id="dropdownMenu"
                    class="absolute hidden mt-2 w-full bg-orange-500 text-white rounded-lg shadow-lg z-20 ">
                    <a href="{{ Route('koin') }}">
                        <button data-value="Koin"
                            class="w-full text-left px-4 py-2 hover:bg-gray-100 hover:text-orange-500 rounded-t-lg">Koin
                        </button>
                    </a>
                    <a href="{{ Route('tunai') }}">
                        <button data-value="Tunai"
                            class="w-full text-left px-4 py-2 hover:bg-gray-100 hover:text-orange-500 rounded-b-lg">Tunai
                        </button>
                    </a>
                </div>
            </div>



            <div class="w-full flex justify-end">
                <form class="flex items-center gap-2" action="#" method="GET">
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

                </form>

            </div>

        </div>

        <div class="relative overflow-x-auto shadow-md border border-gray-300 p-2 rounded-lg">
            <table class="w-full text-sm text-center text-gray-500 dark:text-gray-400 ">
                <thead class="text-lg text-gray-700 bg-gray-50 dark:bg-white dark:text-gray-900">
                    <tr>
                        <th scope="col" class="px-6 py-3">
                            No
                        </th>
                        <th scope="col" class="px-6 py-3">
                            No.Refrensi
                        </th>
                        <th scope="col" class="px-6 py-3">
                            Jenis
                        </th>
                        <th scope="col" class="px-6 py-3">
                            Dari
                        </th>
                        <th scope="col" class="px-6 py-3">
                            Sumber Dana
                        </th>
                        <th scope="col" class="px-6 py-3">
                            Transaksi Tunai
                        </th>
                        <th scope="col" class="px-6 py-3">
                            Status
                        </th>
                        <th scope="col" class="px-6 py-3">
                            Aksi
                        </th>
                    </tr>
                </thead>
                <tbody>
                    @php($no = 1)
                    @forelse ($tunai as $row)
                        <tr
                            class="bg-white border-b dark:bg-white-800 text-gray-700 font-medium text-lg dark:border-gray-300 ">
                            <td class="px-6 py-4  whitespace-nowrap ">
                                {{ $no++ }}
                            </td>
                            <td class="px-6 py-4">
                                {{ $row->nomor_refrensi }}
                            </td>
                            <td class="px-6 py-4">
                                {{ $row->transaksi }}
                            </td>
                            <td class="px-6 py-4 text-left">
                                {{ $row->nama_perusahaan }}
                            </td>
                            <td class="px-6 py-4">
                                {{ $row->bank }}
                            </td>
                            <td class="px-6 py-4">
                                Rp. {{ number_format($row->jumlah_tunai, 0, ',', '.') }}
                            </td>
                            <td class="px-6 py-4">
                                {{ $row->status }}
                            </td>
                            <td class="px-6 py-4">
                                <button type="button"
                                    class="open-modal-button inline-flex items-center px-3 py-2 text-sm font-medium text-center text-orange-500 bg-orange-500 rounded-lg hover:bg-red-800 focus:ring-4 focus:ring-red-300 dark:focus:ring-red-900"
                                    data-id="{{ $row->id }}" data-refrensi="{{ $row->nomor_refrensi }}"
                                    data-status="{{ $row->status }}" data-jenis="{{ $row->transaksi }}"
                                    data-pengirim="{{ $row->nama_perusahaan }}" data-penerima="Area Kerja"
                                    data-bank="{{ $row->bank }}"
                                    data-tanggal="{{ $row->created_at->format('d M Y - H:i') }}"
                                    data-nominal="{{ number_format($row->jumlah_tunai, 0, ',', '.') }}" data-admin="2.500"
                                    data-total="{{ number_format($row->jumlah_tunai + 2500, 0, ',', '.') }}">
                                    <svg class="w-6 h-6 text-gray-800 dark:text-white" aria-hidden="true"
                                        xmlns="http://www.w3.org/2000/svg" width="24" height="24" fill="none"
                                        viewBox="0 0 24 24">
                                        <path stroke="currentColor" stroke-linecap="round" stroke-linejoin="round"
                                            stroke-width="2"
                                            d="M10 3v4a1 1 0 0 1-1 1H5m4 6 2 2 4-4m4-8v16a1 1 0 0 1-1 1H6a1 1 0 0 1-1-1V7.914a1 1 0 0 1 .293-.707l3.914-3.914A1 1 0 0 1 9.914 3H18a1 1 0 0 1 1 1Z" />
                                    </svg>
                                </button>


                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="6" class="px-6 py-4 text-center text-gray-500 dark:text-gray-400">
                                No Tunai found
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>

    {{-- Modal Delete Item --}}
    <div id="drawer-delete-product-default"
        class="hidden fixed inset-0 z-40 flex items-center justify-center w-full h-screen p-4 overflow-y-auto bg-black/50"
        tabindex="-1" aria-labelledby="drawer-label" aria-hidden="true">

        <div class="relative w-full max-w-lg px-8 py-8 bg-white rounded-lg shadow-lg scale-90">



            <div class="flex flex-col items-center text-center">
                <h3 class=" text-2xl font-semibold  text-gray-900 text-center" style="font-family: 'Poppins', sans-serif;">
                    Top Up Berhasil
                </h3>
                <div class="bg-orange-300 rounded-full my-8">

                    <div class="bg-orange-500 rounded-full m-3">
                        <svg class="w-14 h-14 text-gray-800 dark:text-white" aria-hidden="true"
                            xmlns="http://www.w3.org/2000/svg" width="24" height="24" fill="none"
                            viewBox="0 0 24 24">
                            <path stroke="currentColor" stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                d="M5 11.917 9.724 16.5 19 7.5" />
                        </svg>

                    </div>
                </div>
                <div class="mt-6 w-full text-base font-medium  flex justify-between">
                    <p>
                        No.Transaksi
                    </p>
                    <p id="modal-refrensi">-</p>
                </div>
                <div class="mt-6 w-full text-base font-medium  flex justify-between">
                    <p>
                        Status
                    </p>
                    <p id="modal-status" class="bg-orange-500 text-white px-2 py-1 rounded-3xl">-</p>
                </div>
                <div class="mt-6 w-full text-base font-medium  flex justify-between">
                    <p>
                        Jenis Transaksi
                    </p>
                    <p id="modal-jenis">-</p>
                </div>
                <div class="mt-6 w-full text-base font-medium  flex justify-between">
                    <p>
                        Nama Pengirim
                    </p>
                    <p id="modal-pengirim"></p>
                </div>
                <div class="mt-6 w-full text-base font-medium  flex justify-between">
                    <p>
                        Nama Penerima
                    </p>
                    <p id="modal-penerima"></p>
                </div>
                <div class="mt-6 w-full text-base font-medium  flex justify-between">
                    <p>
                        Metode Pembayaran
                    </p>
                    <p id="modal-bank"></p>
                </div>
                <div class="mt-6 w-full text-base font-medium  flex justify-between">
                    <p>
                        Tgl/Waktu
                    </p>
                    <p id="modal-tanggal"></p>
                </div>
                <div class="mt-6 w-full text-base font-medium  flex justify-between">
                    <p>
                        Nominal
                    </p>
                    <p id="modal-nominal"></p>
                </div>
                <div class="mt-6 w-full text-base font-medium  flex justify-between">
                    <p>
                        Biaya Admin
                    </p>
                    <p id="modal-admin"></p>

                </div>
                <div class="w-11/12 mt-8 border-t-2 border-dashed border-gray-900 mx-auto"></div>
                <div class="mt-6 w-full text-base font-medium  flex justify-between">
                    <p>
                        Total Pembayaran
                    </p>
                    <p id="modal-total"></p>
                </div>
                <div class="w-full flex justify-center mt-8">
                    <img src="{{ Vite::asset('resources/img/areakerja.png') }}" alt="Logo"
                        class="h-20 justify-center flex items-center ">

                </div>
                <div class="w-full flex justify-center ">
                    <p class="text-gray-400 text-sm">
                        Copyright©2024areakerja.com
                    </p>
                </div>


            </div>


        </div>
    </div>


    {{-- JavaScript untuk mengontrol modal --}}
    <script>
        const modal = document.getElementById('drawer-delete-product-default');
        const closeButtons = document.querySelectorAll('[data-drawer-dismiss], [data-drawer-hide]');
        const btn = document.getElementById("dropdownBtn");
        const menu = document.getElementById("dropdownMenu");

        // Tombol open modal
        document.querySelectorAll('.open-modal-button').forEach(button => {
            button.addEventListener('click', () => {
                // Ambil data dari tombol
                const refrensi = button.dataset.refrensi;
                const status = button.dataset.status;
                const jenis = button.dataset.jenis;
                const pengirim = button.dataset.pengirim;
                const penerima = button.dataset.penerima;
                const bank = button.dataset.bank;
                const tanggal = button.dataset.tanggal;
                const nominal = button.dataset.nominal;
                const admin = button.dataset.admin;
                const total = button.dataset.total;

                // Isi data ke modal
                document.getElementById('modal-refrensi').innerText = refrensi;
                document.getElementById('modal-status').innerText = status;
                document.getElementById('modal-jenis').innerText = jenis;
                document.getElementById('modal-pengirim').innerText = pengirim;
                document.getElementById('modal-penerima').innerText = penerima;
                document.getElementById('modal-bank').innerText = bank;
                document.getElementById('modal-tanggal').innerText = tanggal;
                document.getElementById('modal-nominal').innerText = "Rp " + nominal;
                document.getElementById('modal-admin').innerText = "Rp " + admin;
                document.getElementById('modal-total').innerText = "Rp " + total;

                // Tampilkan modal
                modal.classList.remove('hidden');
                modal.classList.add('flex');
            });
        });

        // Menutup modal saat backdrop diklik
        modal.addEventListener('click', (e) => {
            if (e.target === modal) {
                closeModal();
            }
        });

        // Fungsi tutup modal
        function closeModal() {
            modal.classList.remove('flex');
            modal.classList.add('hidden');
        }

        // Dropdown menu handler
        btn.addEventListener("click", () => {
            menu.classList.toggle("hidden");
        });

        menu.querySelectorAll("button").forEach(item => {
            item.addEventListener("click", () => {
                btn.childNodes[0].nodeValue = item.dataset.value;
                menu.classList.add("hidden");
            });
        });

        document.addEventListener("click", (e) => {
            if (!btn.parentNode.contains(e.target)) {
                menu.classList.add("hidden");
            }
        });
    </script>

@endsection
