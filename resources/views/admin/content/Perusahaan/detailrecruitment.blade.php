@extends('admin.layouts.default.dashboard')
{{-- @section('title', 'Detail ' . ucfirst($tipe)) --}}
@section('content')


    <div class="px-8 pt-8 mt-12" style="font-family: 'Poppins', sans-serif;">
        <div>
            <a type="button" onclick="history.back()" class="absolute right-14 text-gray-400 hover:text-gray-600 transition-colors mr-10" >
                <svg class="h-10 w-10" role="button" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 20 20" fill="currentColor" >
                    <title>Tutup</title>
                    <path
                        d="M14.348 14.849a1.2 1.2 0 0 1-1.697 0L10 11.819l-2.651 3.029a1.2 1.2 0 1 1-1.697-1.697l2.758-3.15-2.759-3.152a1.2 1.2 0 1 1 1.697-1.697L10 8.183l2.651-3.031a1.2 1.2 0 1 1 1.697 1.697l-2.758 3.15 2.758 3.152a1.2 1.2 0 0 1 0 1.697z" />
                </svg>
            </a>
        </div>
        <div class="flex mt-10 mx-24">
            @if (Storage::disk('public')->exists('profiles/' . Auth::id() . '.jpg'))
                <img src="{{ asset('storage/profiles/' . Auth::id() . '.jpg') }}"
                    class="object-cover rounded-full w-40 h-40 mr-4" width="120">
            @else
                <img src="{{ Vite::asset('resources/img/download.jpeg') }}" class="object-cover rounded-full w-40 h-40 mr-4"
                    width="120">
            @endif

            <div class="ml-10 mt-5">
                <p class="font-bold text-orange-500 text-6xl capitalize">{{ $recruitment->nama }}</p>
                <p class="font-semibold text-gray-900 text-xl mt-2 w-5/6 ">{{ $recruitment->alamat }} , ID {{ $recruitment->id }}</p>
            </div>
            <div class="ml-28 mt-5">
                <p class="font-semibold text-gray-900 text-lg mt-2 flex">
                    <svg class="w-8 h-8 text-orange-500 mr-2" aria-hidden="true" xmlns="http://www.w3.org/2000/svg"
                        width="24" height="24" fill="currentColor" viewBox="0 0 24 24">
                        <path
                            d="M2.038 5.61A2.01 2.01 0 0 0 2 6v12a2 2 0 0 0 2 2h16a2 2 0 0 0 2-2V6c0-.12-.01-.238-.03-.352l-.866.65-7.89 6.032a2 2 0 0 1-2.429 0L2.884 6.288l-.846-.677Z" />
                        <path
                            d="M20.677 4.117A1.996 1.996 0 0 0 20 4H4c-.225 0-.44.037-.642.105l.758.607L12 10.742 19.9 4.7l.777-.583Z" />
                    </svg>


                    Spider Nigga@gmail.com
                </p>
                <p class="font-semibold text-gray-900 text-lg mt-2 flex">
                    <svg class="w-8 h-8 text-orange-500 mr-2" aria-hidden="true" xmlns="http://www.w3.org/2000/svg"
                        width="24" height="24" fill="currentColor" viewBox="0 0 24 24">
                        <path
                            d="M6.97825 3.99999c-.3729 0-.74128.08169-1.07926.23933-.32394.1511-.61243.36846-.84696.63787-1.81892 1.82189-2.35302 3.87423-1.89899 5.93671.43916 1.9949 1.77747 3.8929 3.45642 5.572 1.67897 1.6791 3.57614 3.0176 5.57034 3.4591 2.0612.4563 4.1141-.0726 5.9396-1.8853.2705-.2348.4888-.524.6405-.8489.1581-.3387.2401-.7081.2401-1.0819 0-.3739-.082-.7432-.2401-1.0819-.1516-.3247-.3696-.6137-.6398-.8483l-1.2098-1.2106c-.5043-.5041-1.1879-.7872-1.9007-.7872-.7128 0-1.3968.2835-1.9011.7876l-.6178.6181c-.1512.1513-.3563.2363-.5701.2363-.2138 0-.4189-.085-.5701-.2363l-1.85336-1.8545c-.15117-.1513-.23609-.3565-.23609-.5704 0-.214.08493-.4192.23613-.5705l.61812-.61851c.5037-.50461.7867-1.18868.7867-1.90191s-.2833-1.39767-.7871-1.90228L8.90499 4.8778c-.23462-.26969-.5233-.48727-.84749-.63848-.33798-.15764-.70636-.23933-1.07925-.23933Z" />

                    </svg>

                    082394234
                </p>
                <p class="font-semibold text-gray-900 text-lg mt-2 flex">
                    <svg class="w-8 h-8 text-orange-500 mr-2" aria-hidden="true" xmlns="http://www.w3.org/2000/svg"
                        width="24" height="24" fill="none" viewBox="0 0 24 24">
                        <path fill="currentColor" fill-rule="evenodd"
                            d="M3 8a5 5 0 0 1 5-5h8a5 5 0 0 1 5 5v8a5 5 0 0 1-5 5H8a5 5 0 0 1-5-5V8Zm5-3a3 3 0 0 0-3 3v8a3 3 0 0 0 3 3h8a3 3 0 0 0 3-3V8a3 3 0 0 0-3-3H8Zm7.597 2.214a1 1 0 0 1 1-1h.01a1 1 0 1 1 0 2h-.01a1 1 0 0 1-1-1ZM12 9a3 3 0 1 0 0 6 3 3 0 0 0 0-6Zm-5 3a5 5 0 1 1 10 0 5 5 0 0 1-10 0Z"
                            clip-rule="evenodd" />
                    </svg>
                    Spider_Niggaman
                </p>
                <p class="font-semibold text-gray-900 text-lg mt-2 flex">
                    <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" fill="currentColor"
                        fill-rule='evenodd' viewBox="0 0 24 24" class="w-6 h-6 ml-1 text-orange-500 mr-3">
                        <path
                            d="M20.447 20.452h-3.554v-5.569c0-1.328-.027-3.037-1.852-3.037-1.853 0-2.137 1.445-2.137 2.939v5.667H9.351V9h3.414v1.561h.049c.476-.9 1.637-1.852 3.369-1.852 3.601 0 4.267 2.37 4.267 5.456v6.287zM5.337 7.433a2.062 2.062 0 1 1 0-4.123 2.062 2.062 0 0 1 0 4.123zM6.994 20.452H3.675V9h3.319v11.452zM22.225 0H1.771C.792 0 0 .774 0 1.729v20.542C0 23.227.792 24 1.771 24h20.451C23.2 24 24 23.227 24 22.271V1.729C24 .774 23.2 0 22.222 0h.003z" />
                    </svg>
                    Spider Niggaman
                </p>
                <p></p>
            </div>
        </div>
        <div>

            <div class="flex mt-24 mx-24">

                <div>

                    <div class="w-full">

                        <p class="font-bold text-orange-500 text-3xl">TENTANG SAYA</p>
                        <div class="flex items-center w-full mt-8">
                            <div class=" w-1/6 border-t-8 border-orange-500"></div>

                            <div class="w-4/6 border-t-2 border-orange-500"></div>
                        </div>
                        <p class="mt-5 w-5/6 text-justify font-semibold text-xl">Saya adalah lulusan Teknik Informatika di
                            Universitas Gadjah Mada yang memiliki minat besar dalam pengembangan web dan aplikasi. Dengan
                            keahlian dalam Flutter untuk pengembangan aplikasi berbasis Android serta PHP untuk pemrograman
                            web,
                            saya terus mengasah kemampuan saya di bidang teknologi. Saya bercita-cita menjadi seorang
                            programmer
                            full-stack yang mampu mengembangkan aplikasi atau website sendiri, dengan harapan dapat
                            memberikan
                            kontribusi positif bagi masyarakat dalam menghadapi perkembangan dunia digital yang semakin
                            pesat.
                        </p>
                    </div>
                    <div class="w-full mt-20">

                        <p class="font-bold text-orange-500 text-3xl">KEAHLIAN & KOMPETENSI</p>
                        <div class="flex items-center w-full mt-8">
                            <div class=" w-1/6 border-t-8 border-orange-500"></div>

                            <div class="w-4/6 border-t-2 border-orange-500"></div>

                        </div>
                        <ul class="list-disc list-inside text-xl font-semibold mx-4 mt-4">
                            <div class="w-5/6 justify-between flex">

                                <li>Laravel</li>
                                <p>Expert</p>
                            </div>
                            <div class="w-5/6 justify-between flex">

                                <li>PHP</li>
                                <p>Intermediate</p>
                            </div>
                            <div class="w-5/6 justify-between flex">

                                <li>Flutter</li>
                                <p>Expert</p>
                            </div>
                            <div class="w-5/6 justify-between flex">

                                <li>CSS</li>
                                <p>Intermediate</p>
                            </div>
                            <div class="w-5/6 justify-between flex">

                                <li>Java Script</li>
                                <p>Expert</p>
                            </div>


                        </ul>
                    </div>
                    <div class="w-full mt-20">

                        <p class="font-bold text-orange-500 text-3xl">ORAGANISASI</p>
                        <div class="flex items-center w-full mt-8">
                            <div class=" w-1/6 border-t-8 border-orange-500"></div>

                            <div class="w-4/6 border-t-2 border-orange-500"></div>

                        </div>
                        <div class="flex mt-5 justify-between w-5/6">
                            <p class=" w-3/6 font-semibold text-2xl">Jabatan - Tim Kreatif HIMA ILKOM UGM</p>
                            <p class="font-semibold text-2xl">( 2018 - 2019 )</p>

                        </div>
                        <p class="mt-3  text-justify font-semibold text-xl w-5/6">
                            Sebagai anggota Tim Kreatif, saya bertanggung jawab dalam menghasilkan konsep kreatif untuk
                            berbagai kegiatan dan acara yang diselenggarakan oleh himpunan. Saya berkolaborasi dengan tim
                            untuk merancang desain visual, materi promosi, serta konten media sosial yang menarik dan
                            efektif dalam menyampaikan pesan kepada anggota dan masyarakat..</p>
                        <div class="flex mt-6 justify-between w-5/6">
                            <p class=" w-4/6 font-semibold text-2xl">Jabatan - Divisi Humas BEM KM UGM</p>
                            <p class="font-semibold text-2xl">( 2018 - 2019 )</p>

                        </div>
                        <p class="mt-3  text-justify font-semibold text-xl w-5/6">
                            Sebagai anggota Divisi Humas BEM KM UGM, saya berperan dalam menjaga komunikasi yang baik antara
                            organisasi dengan mahasiswa, pihak universitas, serta masyarakat umum. Tugas saya meliputi
                            penyusunan strategi komunikasi, penyebaran informasi terkait kegiatan BEM melalui berbagai
                            platform, seperti media sosial, website, dan publikasi langsung.</p>

                    </div>
                </div>
                <div>

                    <div class="w-full ">

                        <p class="font-bold text-orange-500 text-3xl">PENGALAMAN KERJA</p>
                        <div class="flex items-center w-full mt-8">
                            <div class=" w-1/6 border-t-8 border-orange-500"></div>

                            <div class="w-5/6 border-t-2 border-orange-500"></div>

                        </div>
                        <div class="flex mt-5 justify-between">
                            <p class=" w-4/6 font-semibold text-2xl">Jabatan - UI/UX Designer PT.Mega Jaya Permata</p>
                            <p class="font-semibold text-2xl">( 2020 - 2022 )</p>

                        </div>
                        <p class="mt-3  text-justify font-semibold text-xl">
                            Bertanggung jawab untuk merancang antarmuka pengguna yang intuitif dan menyenangkan. Saya
                            berkolaborasi dengan tim pengembang untuk memastikan setiap elemen desain tidak hanya estetis
                            tetapi
                            juga fungsional. Dalam pekerjaan ini, saya menggunakan tools seperti Figma dan Adobe XD untuk
                            membuat wireframes, prototipe, serta user flow yang efektif.</p>
                        <div class="flex mt-6 justify-between ">
                            <p class=" w-4/6 font-semibold text-2xl">Jabatan - Front End Developer PT.Pertamina ( Persero )
                            </p>
                            <p class="font-semibold text-2xl">( 2022 - 2023 )</p>

                        </div>
                        <p class="mt-3  text-justify font-semibold text-xl">
                            Bertanggung jawab untuk merancang antarmuka pengguna yang intuitif dan menyenangkan. Saya
                            berkolaborasi dengan tim pengembang untuk memastikan setiap elemen desain tidak hanya estetis
                            tetapi
                            juga fungsional. Dalam pekerjaan ini, saya menggunakan tools seperti Figma dan Adobe XD untuk
                            membuat wireframes, prototipe, serta user flow yang efektif.</p>
                        <div class="flex mt-6 justify-between ">
                            <p class=" w-4/6 font-semibold text-2xl">Jabatan - Back End Developer PT.Haryanto Group</p>
                            <p class="font-semibold text-2xl">( 2023 - 2024 )</p>

                        </div>
                        <p class="mt-3  text-justify font-semibold text-lg ">
                            Fokus utama saya adalah pada pengembangan dan pengelolaan server, basis data, serta logika
                            aplikasi
                            di sisi server. Saya menggunakan bahasa pemrograman seperti PHP dan Node.js untuk membangun API
                            dan
                            sistem back-end yang handal, efisien, dan aman. Saya juga bertanggung jawab untuk memastikan
                            data
                            yang diolah dapat diakses secara cepat dan aman oleh pengguna melalui front-end, serta
                            memastikan
                            aplikasi dapat berkembang dengan baik seiring dengan meningkatnya permintaan dan penggunaan.</p>
                    </div>
                    <div class="w-full mt-20">

                        <p class="font-bold text-orange-500 text-3xl">LATAR BELAKANG PENDIDIKAN</p>
                        <div class="flex items-center w-full mt-8">
                            <div class=" w-1/6 border-t-8 border-orange-500"></div>

                            <div class="w-5/6 border-t-2 border-orange-500"></div>

                        </div>
                        <div class=" flex mt-5 justify-between">
                            <p class=" w-4/6 font-bold text-2xl">Universitas Gadjah Mada</p>
                            <p class="font-bold text-xl">( 2018 - 2019 )</p>
                        </div>
                        <p class="w-4/6 font-bold text-xl">Teknik Informatika</p>
                        <div class=" flex mt-5 justify-between">
                            <p class=" w-4/6 font-bold text-2xl">SMK Negeri 2 Yogyakarta</p>
                            <p class="font-bold text-xl">( 2018 - 2019 )</p>
                        </div>
                        <p class="w-4/6 font-bold text-xl">Teknik Komputer dan Jaringan</p>
                    </div>
                </div>
            </div>
            <div class="flex mt-24 mx-24">



            </div>

            <div class="w-full justify-center items-center text-center">
                     <div class="w-full  justify-center items-center text-center  flex">

                         <img src="{{ Vite::asset('resources/img/areakerja.png') }}" alt="Logo"
                    class="h-16 justify-center flex items-center mt-2">
                     </div>
                <p class="font-semibold  text-md">Copyright © AREAKERJA</p>
            </div>



        </div>
    @endsection
