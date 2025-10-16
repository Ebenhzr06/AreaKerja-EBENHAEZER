{{-- Import Google Fonts: Poppins --}}
<link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;500;600;700&display=swap" rel="stylesheet">

<nav class="bg-white shadow px-6 py-4 flex items-center justify-between border fixed top-0 z-40 right-0 left-0"
    style="font-family: 'Poppins', sans-serif;">

    {{-- Logo --}}
    <a href="{{ url('/') }}" class="flex items-center  space-x-3">
        <img src="{{ Vite::asset('resources/img/areakerja.png') }}" alt="Logo" class="h-12 flex items-center mt-2">
        <span class="text-orange-500 font-bold text-xl">areakerja.com</span>
    </a>

    {{-- Menu Navigasi --}}
    <ul class="hidden md:flex font-semibold text-orange-500 space-x-6 text-lg">
        @if (Auth::check() && Auth::user()->role === 'Nonuser')
            <li class=""><a href="{{ route('dashboard.nonuser') }}"
                    class="hover:text-orange-500 transition-colors duration-200">Beranda</a></li>
        @else
            <li class=""><a href="{{ route('dashboard.guest') }}"
                    class="hover:text-orange-500 transition-colors duration-200">Beranda</a></li>
        @endif
        <li class=""><a href="{{ route('talenthunter.nonuser') }}"
                class="hover:text-orange-500 transition-colors duration-200">Talent Hunter</a>
        </li>
        <li class=""><a href="{{ route('tipskerja.nonuser') }}"
                class="hover:text-orange-500 transition-colors duration-200">Tips Kerja</a>
        </li>
        <li class=""><a href="{{ route('daftarkandidat.nonuser') }}"
                class="hover:text-orange-500 transition-colors duration-200 w-auto">Daftar Kadidat</a></li>
        <li class=""><a href="{{ route('pasanglowongan.nonuser') }}"
                class="hover:text-orange-500 transition-colors duration-200">Pasang Lowongan</a></li>

    </ul>

    <div class="flex items-center space-x-4 relative">

        <button type="button" data-dropdown-toggle="notification-dropdown"
            class=" text-orange-500 rounded-lg

                 hover:text-orange-700
                  {{-- hover:bg-gray-100 --}}
                  {{-- dark:hover:text-white --}}
                 {{-- dark:hover:bg-orange-500 --}}
                  mr-7 justify-center flex items-center ">
            <span class="sr-only">View notifications</span>
            <svg class="w-8 h-8" fill="currentColor" viewBox="0 0 20 20" xmlns="http://www.w3.org/2000/svg">
                <path
                    d="M10 2a6 6 0 00-6 6v3.586l-.707.707A1 1 0 004 14h12a1 1 0 00.707-1.707L16 11.586V8a6 6 0 00-6-6zM10 18a3 3 0 01-3-3h6a3 3 0 01-3 3z">
                </path>
            </svg>
        </button>

        @if (Auth::check() && Auth::user()->role === 'Nonuser')
            <div id="dropdownBtn" class="relative flex  rounded-lg ">
                @if (Storage::disk('public')->exists('profiles/' . Auth::id() . '.jpg'))
                    <img src="{{ asset('storage/profiles/' . Auth::id() . '.jpg') }}"
                        class="object-cover rounded-full  w-10 h-10" width="120">
                @else
                    <img src="{{ Vite::asset('resources/img/download.jpeg') }}"
                        class="object-cover rounded-full w-10 h-10 " width="120">
                @endif

                <div id="dropdownMenu"
                    class="absolute hidden mt-16 w-64  bg-white text-black rounded-lg shadow-lg z-50 right-3">
                    <div class="flex px-4 py-2 ">
                        @if (Storage::disk('public')->exists('profiles/' . Auth::id() . '.jpg'))
                            <img src="{{ asset('storage/profiles/' . Auth::id() . '.jpg') }}"
                                class="object-cover rounded-full  w-10 h-10 mt-1" width="120">
                        @else
                            <img src="{{ Vite::asset('resources/img/download.jpeg') }}"
                                class="object-cover rounded-full w-10 h-10 mt-1" width="120">
                        @endif
                        <div class="font-medium dark:text-gray-900 ml-2">
                            <div>{{ auth()->guard('web')->user()->name }}</div>
                            <div class="text-sm text-gray-500 dark:text-gray-400">
                                {{ auth()->guard('web')->user()->email }}
                            </div>
                        </div>
                    </div>
                    <a href="{{ Route('profile.nonuser.update') }}">
                        <button
                            class="w-full text-left px-4 py-2 hover:bg-gray-100 hover:text-orange-500 flex space-x-2">
                            <svg class="w-6 h-6  " aria-hidden="true" xmlns="http://www.w3.org/2000/svg" width="24"
                                height="24" fill="none" viewBox="0 0 24 24">
                                <path stroke="currentColor" stroke-linecap="round" stroke-linejoin="round"
                                    stroke-width="2"
                                    d="M12 21a9 9 0 1 0 0-18 9 9 0 0 0 0 18Zm0 0a8.949 8.949 0 0 0 4.951-1.488A3.987 3.987 0 0 0 13 16h-2a3.987 3.987 0 0 0-3.951 3.512A8.948 8.948 0 0 0 12 21Zm3-11a3 3 0 1 1-6 0 3 3 0 0 1 6 0Z" />
                            </svg>
                            <p>
                                Profil
                            </p>
                        </button>
                    </a>
                    <a href="{{ Route('lowongantersimpan.nonuser') }}">
                        <button
                            class="w-full text-left px-4 py-2 hover:bg-gray-100 hover:text-orange-500 flex space-x-2">
                            <svg class="w-6 h-6  " aria-hidden="true" xmlns="http://www.w3.org/2000/svg" width="24"
                                height="24" fill="none" viewBox="0 0 24 24">
                                <path stroke="currentColor" stroke-linecap="round" stroke-linejoin="round"
                                    stroke-width="2"
                                    d="M13.5 8H4m0-2v13a1 1 0 0 0 1 1h14a1 1 0 0 0 1-1V9a1 1 0 0 0-1-1h-5.032a1 1 0 0 1-.768-.36l-1.9-2.28a1 1 0 0 0-.768-.36H5a1 1 0 0 0-1 1Z" />
                            </svg>
                            <p>
                                Lowongan tersimpan
                            </p>
                        </button>
                    </a>
                    <a >
                        <button
                            class="w-full text-left px-4 py-2 hover:bg-gray-100 hover:text-orange-500 flex space-x-2">
                            <svg class="w-6 h-6  " aria-hidden="true" xmlns="http://www.w3.org/2000/svg" width="24"
                                height="24" fill="none" viewBox="0 0 24 24">
                                <path stroke="currentColor" stroke-linecap="round" stroke-linejoin="round"
                                    stroke-width="2"
                                    d="M15 4h3a1 1 0 0 1 1 1v15a1 1 0 0 1-1 1H6a1 1 0 0 1-1-1V5a1 1 0 0 1 1-1h3m0 3h6m-6 7 2 2 4-4m-5-9v4h4V3h-4Z" />
                            </svg>
                            <p>
                                Transaksi
                            </p>
                        </button>
                    </a>
                    <a href="{{ Route('bantuan.nonuser') }}">
                        <button
                            class="w-full text-left px-4 py-2 hover:bg-gray-100 hover:text-orange-500  rounded-br-lg flex space-x-2">
                            <svg class="w-6 h-6  " aria-hidden="true" xmlns="http://www.w3.org/2000/svg"
                                width="24" height="24" fill="none" viewBox="0 0 24 24">
                                <path stroke="currentColor" stroke-linecap="round" stroke-linejoin="round"
                                    stroke-width="2"
                                    d="M9.529 9.988a2.502 2.502 0 1 1 5 .191A2.441 2.441 0 0 1 12 12.582V14m-.01 3.008H12M21 12a9 9 0 1 1-18 0 9 9 0 0 1 18 0Z" />
                            </svg>
                            <p>
                                Bantuan
                            </p>
                        </button>
                    </a>
                    <div class="w-full flex justify-center my-2">
                        <button
                            class="bg-orange-500 hover:bg-orange-700 text-white flex justify-center  px-14 py-2 rounded-md text-md">

                            <a href="{{ Route('logout') }}">Keluar</a>
                        </button>
                    </div>
                </div>
            </div>
        @else
            <button class="bg-orange-500 hover:bg-orange-700 text-white px-4 py-2 rounded-md text-md">

                <a href="{{ Route('sign-up') }}">Masuk</a>
            </button>
        @endif




    </div>
</nav>
<script>
    const btn = document.getElementById("dropdownBtn");
    const menu = document.getElementById("dropdownMenu");


    // });

    document.querySelectorAll('.open-modal-button').forEach(button => {
        button.addEventListener('click', () => {
            modal.classList.remove('hidden');
            modal.classList.add('flex');
        });
    });


    // Menyembunyikan modal saat tombol tutup atau "No, cancel" diklik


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
