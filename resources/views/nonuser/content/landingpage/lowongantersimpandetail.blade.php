@extends('nonuser.layouts.default.dashboard')
@section('content')
    <div class="pt-10 flex">
        <div class="pt-20">
            <img src="{{ Vite::asset('resources/img/seveninc.jpg') }}" class="object-cover rounded-full  w-48 h-48 mx-4"
                width="120">
        </div>
        {{-- detail --}}
        <div class="w-full py-16 flex px-5 space-x-4" style="font-family: 'Poppins', sans-serif;">
            <div class=" w-3/4 pt-4 pb-10  divide-y ">
                <div class="px-8 py-6">

                    <p class="mt-2 font-semibold text-xl mb-4">UI/UX Designer</p>
                    <p class="underline underline-offset-8 text-gray-500 under mb-2 font-medium">Permata Solutions</p>
                    <p class="text-gray-500 font-medium mb-2">Jakarta</p>
                    <p class="text-gray-500 mb-2 font-medium">RP. 7.000.000 - RP. 15.000.000 perbulan</p>
                    <div class="w-full flex">
                        <button class="bg-orange-500 px-2 py-1 text-white rounded-sm border border-orange-700">Lamar
                            Cepat</button>
                        <div class="bg-gray-300 px-2 py-1 ml-3 rounded-sm">
                            <svg class="w-6 h-6 text-gray-900 " aria-hidden="true" xmlns="http://www.w3.org/2000/svg"
                                width="24" height="24" fill="none" viewBox="0 0 24 24">
                                <path stroke="currentColor" stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                    d="m17 21-5-4-5 4V3.889a.92.92 0 0 1 .244-.629.808.808 0 0 1 .59-.26h8.333a.81.81 0 0 1 .589.26.92.92 0 0 1 .244.63V21Z" />
                            </svg>

                        </div>
                        <div class="bg-gray-300 px-2 py-1 ml-3 rounded-sm">
                            <svg class="w-6 h-6 text-gray-900 " aria-hidden="true" xmlns="http://www.w3.org/2000/svg"
                                width="24" height="24" fill="none" viewBox="0 0 24 24">
                                <path stroke="currentColor" stroke-linecap="round" stroke-width="2"
                                    d="m6 6 12 12m3-6a9 9 0 1 1-18 0 9 9 0 0 1 18 0Z" />
                            </svg>


                        </div>
                    </div>
                </div>
                <div class="px-8 py-6">
                    <p class="mt-2 font-semibold text-xl mb-4">Detail Lowongan</p>
                    <p class="my-4 text-gray-500 font-medium">Berikut merupakan deskripsi lengkap terkait perusahaan yang
                        anda tuju</p>
                    <div class="w-full flex ml-10">
                        <svg class="w-8 h-8 text-gray-500 " aria-hidden="true" xmlns="http://www.w3.org/2000/svg"
                            width="24" height="24" fill="currentColor" viewBox="0 0 24 24">
                            <path d="M12 12c-.5523 0-1 .4477-1 1s.4477 1 1 1 1-.4477 1-1-.4477-1-1-1Z" />
                            <path fill-rule="evenodd"
                                d="M6.65111 11.6306 12 5.04736l5.3489 6.58324c.1899.2337.475.3694.7761.3694H21v7c0 .5523-.4477 1-1 1H4c-.55228 0-1-.4477-1-1v-7h2.87499c.30113 0 .58623-.1357.77612-.3694ZM8.99999 13c0-1.6568 1.34311-3 3.00001-3 1.6568 0 3 1.3432 3 3 0 1.6569-1.3432 3-3 3-1.6569 0-3.00001-1.3431-3.00001-3Z"
                                clip-rule="evenodd" />
                            <path
                                d="m2.5 10 2.7-3.59999c.18885-.2518.48524-.4.8-.4h2.64902L5.39902 10H2.5Zm12.851-3.99999L18.601 10H21.5l-2.7-3.59999c-.1888-.2518-.4852-.4-.8-.4h-2.649Z" />
                        </svg>
                        <p class="ml-4 font-semibold text-gray-700 text-lg mt-1">Jenis Lowongan</p>

                    </div>
                    <p class="px-4 py-1 w-max bg-gray-300 mt-3 ml-24 text-gray-500 font-semibold rounded-sm">
                        Full Time
                    </p>
                </div>
                <div class="px-8 py-6">
                    <p class="mt-2 font-semibold text-xl mb-4 ">Lokasi</p>
                    <div class="w-full flex ml-8">
                        <svg class="w-8 h-8 text-gray-500" aria-hidden="true" xmlns="http://www.w3.org/2000/svg"
                            width="24" height="24" fill="currentColor" viewBox="0 0 24 24">
                            <path fill-rule="evenodd"
                                d="M11.906 1.994a8.002 8.002 0 0 1 8.09 8.421 7.996 7.996 0 0 1-1.297 3.957.996.996 0 0 1-.133.204l-.108.129c-.178.243-.37.477-.573.699l-5.112 6.224a1 1 0 0 1-1.545 0L5.982 15.26l-.002-.002a18.146 18.146 0 0 1-.309-.38l-.133-.163a.999.999 0 0 1-.13-.202 7.995 7.995 0 0 1 6.498-12.518ZM15 9.997a3 3 0 1 1-5.999 0 3 3 0 0 1 5.999 0Z"
                                clip-rule="evenodd" />
                        </svg>
                        <p class="ml-6 font-semibold text-lg mt-1 text-gray-500">
                            Jakarta
                        </p>
                    </div>
                </div>
                <div class="px-8 py-6">
                    <p class="mt-2 font-semibold text-xl">Deskripsi Lowongan</p>
                    <p class="pl-14 my-4 font-semibold text-lg text-gray-500">Recruitment</p>
                    <ol class="list-disc list-outside text-base space-y-2 pl-20 text-medium text-gray-700 text-justify">
                        <li class="pl-4 pr-16">
                            Terbukti 2 tahun pengalaman sebagai Desainer UX /UI, Desainer UI atau peran serupa.
                        </li>
                        <li class="pl-4 pr-16">
                            Latar belakang yang terbukti dari proyek desain grafis yang terkait dengan aplikasi web dan
                            seluler.
                        </li>
                        <li class="pl-4 pr-16">
                            Kemampuan untuk memecahkan masalah menggunakan HTML5 & CSS3 dengan desainer web dan pengembang
                            web.
                        </li>
                        <li class="pl-4 pr-16">
                            Pemahaman yang kuat tentang alat wireframe dan keterampilan komunikasi yang kuat dan semangat
                            membangun tim.
                        </li>
                        <li class="pl-4 pr-16">
                            Pengetahuan yang kuat tentang desain responsif dan interaktif. keterampilan berpikir desain yang
                            kuat.
                        </li>
                    </ol>
                </div>
                <div class="px-8 pt-6">
                    <p class="mt-2 font-semibold text-xl mb-4">Responsibility</p>
                    <ol class="list-disc list-outside text-base space-y-2 pl-20 text-medium text-gray-700">
                        <li class="pl-4 pr-9">
                            Kumpulkan dan periksa kebutuhan pengguna
                        </li>
                        <li class="pl-4 pr-9">
                            Konsultasikan dengan insinyur dan desainer produk mengenai produk.
                        </li>
                        <li class="pl-4 pr-9">
                            Merencanakan dan mengembangkan desain visual baru untuk komputer, ponsel cerdas, dan produk
                            digital.
                        </li>
                        <li class="pl-4 pr-9">
                            Gunakan peta situs, diagram alur proses, dan papan cerita untuk ilustrasi dan penggambaran
                            desain.
                        </li>
                        <li class="pl-4 pr-9">
                            Rancang elemen antarmuka pengguna terutama menu, widget, tab, dll.
                        </li>
                        <li class="pl-4 pr-9">
                            Mengilustrasikan fungsi situs web dan mengembangkan maket dan prototipe UI.
                        </li>
                        <li class="pl-4 pr-9">
                            Membuat tabel, sketsa, filter, gambar, dan desain grafis situs web/aplikasi lainnya.
                        </li>
                        <li class="pl-4 pr-9">
                            Presentasikan desain Anda kepada tim desain dan semua pemangku kepentingan.
                        </li>
                        <li class="pl-4 pr-9">
                            Tinjau dan edit maket sesuai dengan umpan balik klien.
                        </li>
                        <li class="pl-4 pr-9">
                            Ikuti instruksi klien mengenai gaya, skema warna, dan font, dll.
                        </li>
                        <li class="pl-4 pr-9">
                            Memantau dan mengelola sistem yang dikembangkan sebelumnya.
                        </li>
                        <li class="pl-4 pr-9">
                            Melakukan pengujian pengguna terhadap aplikasi yang dikembangkan untuk mengevaluasi pengalaman
                            pengguna.
                        </li>
                        <li class="pl-4 pr-9">
                            Tetap perbarui informasi tentang tren UI terkini dan keterampilan desain.
                        </li>
                    </ol>
                    <p class="mt-8 ml-2 capitalize text-gray-700">tipe pekerjaan Full-time</p>
                </div>
            </div>
            <div class=" pt-4 pb-10 w-2/4">
                <div class="py-6 mr-14">
                    <div class="w-full flex justify-between">
                        <p class="font-semibold text-xl">
                            Lowongan Seven Inc Lainnya
                        </p>
                        <p class="text-sm text-orange-500 mt-1.5">
                            Lihat Semua
                        </p>
                    </div>
                    <div>
                        <div class="mt-4  py-4 px-2 w-full flex rounded-lg shadow-lg">
                            <div class="mt-2">
                                <img src="{{ Vite::asset('resources/img/seveninc.jpg') }}"
                                    class="object-cover rounded-full  w-24 h-24 mx-4" width="120">
                            </div>
                            <div class="py-4">
                                <p class="text-sm">Seven Inc</p>
                                <p class="text-lg font-semibold">Lead Graphic Designer - WFH</p>
                                <p class="text-sm">Yogyakarta</p>
                                <div class="w-full flex justify-between">
                                    <div class="bg-gray-300 w-max text-gray-600 p-1 mt-4 font-semibold rounded-md text-sm">
                                        Rp. 4.500.000 - Rp. 7.000.000 per bulan
                                    </div>
                                     <p class="text-xs font-medium text-gray-600 mt-6 ml-10">Aktif 2 jam yang lalu</p>
                                </div>
                            </div>
                        </div>
                        <div class="mt-1  py-4 px-2 w-full flex rounded-lg shadow-lg">
                            <div class="mt-2">
                                <img src="{{ Vite::asset('resources/img/seveninc.jpg') }}"
                                    class="object-cover rounded-full  w-24 h-24 mx-4" width="120">
                            </div>
                            <div class="py-4">
                                <p class="text-sm">Seven Inc</p>
                                <p class="text-lg font-semibold">Lead Graphic Designer - WFH</p>
                                <p class="text-sm">Yogyakarta</p>
                                <div class="w-full flex justify-between">
                                    <div class="bg-gray-300 w-max text-gray-600 p-1 mt-4 font-semibold rounded-md text-sm">
                                        Rp. 4.500.000 - Rp. 7.000.000 per bulan
                                    </div>
                                     <p class="text-xs font-medium text-gray-600 mt-6 ml-10">Aktif 2 jam yang lalu</p>
                                </div>
                            </div>
                        </div>
                        <div class="mt-1  py-4 px-2 w-full flex rounded-lg shadow-lg">
                            <div class="mt-2">
                                <img src="{{ Vite::asset('resources/img/seveninc.jpg') }}"
                                    class="object-cover rounded-full  w-24 h-24 mx-4" width="120">
                            </div>
                            <div class="py-4">
                                <p class="text-sm">Seven Inc</p>
                                <p class="text-lg font-semibold">Lead Graphic Designer - WFH</p>
                                <p class="text-sm">Yogyakarta</p>
                                <div class="w-full flex justify-between">
                                    <div class="bg-gray-300 w-max text-gray-600 p-1 mt-4 font-semibold rounded-md text-sm">
                                        Rp. 4.500.000 - Rp. 7.000.000 per bulan
                                    </div>
                                     <p class="text-xs font-medium text-gray-600 mt-6 ml-10">Aktif 2 jam yang lalu</p>
                                </div>
                            </div>
                        </div>
                        <div class="mt-1  py-4 px-2 w-full flex rounded-lg shadow-lg">
                            <div class="mt-2">
                                <img src="{{ Vite::asset('resources/img/seveninc.jpg') }}"
                                    class="object-cover rounded-full  w-24 h-24 mx-4" width="120">
                            </div>
                            <div class="py-4">
                                <p class="text-sm">Seven Inc</p>
                                <p class="text-lg font-semibold">Lead Graphic Designer - WFH</p>
                                <p class="text-sm">Yogyakarta</p>
                                <div class="w-full flex justify-between">
                                    <div class="bg-gray-300 w-max text-gray-600 p-1 mt-4 font-semibold rounded-md text-sm">
                                        Rp. 4.500.000 - Rp. 7.000.000 per bulan
                                    </div>
                                     <p class="text-xs font-medium text-gray-600 mt-6 ml-10">Aktif 2 jam yang lalu</p>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <script>
        function topFunction() {
            window.scrollTo({
                top: 0,
                behavior: 'smooth'
            });
        }
    </script>
@endsection
