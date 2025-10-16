@extends('admin.layouts.default.dashboard')
@section('title', isset($tipskerja) ? 'Edit Post' : 'Buat Post Baru')
@section('content')

    <div class="px-4 pt-6">

        <form action="{{ isset($tipskerja) ? route('tipskerja.update', $tipskerja->id) : route('tipskerja.simpan') }}"
            method="POST" enctype="multipart/form-data">
            @csrf
            @if (isset($tipskerja))
                @method('PUT')
            @endif


            <div class="space-y-4">
                <div class="mb-5">
                    <input type="text" name="judul" id="judul"
                        class="bg-gray-200 border border-gray-300 text-gray-900 text-sm rounded-lg focus:ring-primary-600 focus:border-primary-600 block w-full p-2.5 dark:bg-gray-200 dark:border-gray-300 dark:placeholder-gray-400 dark:text-grey-900 dark:focus:ring-primary-500 dark:focus:border-primary-500"
                        placeholder="Masukkan Judul Event" required=""
                        value="{{ isset($tipskerja) ? $tipskerja->judul : '' }}">
                </div>

                <div class="mb-4">
                    <button type="button" id="btnUpload"
                        class="flex items-center gap-2 px-4 py-2 text-white bg-orange-500 rounded-lg hover:bg-orange-700 focus:ring-4 focus:ring-blue-300">
                        <svg class="w-6 h-6 text-gray-800 dark:text-white" aria-hidden="true"
                            xmlns="http://www.w3.org/2000/svg" width="24" height="24" fill="none"
                            viewBox="0 0 24 24">
                            <path stroke="currentColor" stroke-linejoin="round" stroke-width="2"
                                d="M4 18V8a1 1 0 0 1 1-1h1.5l1.707-1.707A1 1 0 0 1 8.914 5h6.172a1 1 0 0 1 .707.293L17.5 7H19a1 1 0 0 1 1 1v10a1 1 0 0 1-1 1H5a1 1 0 0 1-1-1Z" />
                            <path stroke="currentColor" stroke-linejoin="round" stroke-width="2"
                                d="M15 12a3 3 0 1 1-6 0 3 3 0 0 1 6 0Z" />
                        </svg>
                        Tambah Media
                    </button>

                    @if (isset($tipskerja) && $tipskerja->image)
                        <div id="oldImage" class="mt-4">
                            <img src="{{ asset('storage/' . $tipskerja->image) }}"
                                class="w-32 h-32 object-cover rounded-lg shadow">
                        </div>
                    @endif
                    <!-- input file disembunyikan -->
                   <input type="file" id="inputMedia" class="hidden" name="image" accept="image/*">


                    <!-- preview hasil upload -->
                    <div id="preview" class="mt-4 flex gap-2 w-full flex-wrap"></div>
                </div>

                <div class="mb-5">
                    <textarea type="text" name="isi" id="isi"
                        class="bg-gray-200 border border-gray-300 text-gray-900 text-sm rounded-lg focus:ring-primary-600 focus:border-primary-600 block w-full h-40 p-2.5 dark:bg-gray-200 dark:border-gray-300 dark:placeholder-gray-400 dark:text-grey-900 dark:focus:ring-primary-500 dark:focus:border-primary-500"
                        placeholder="Masukkan Isi Artikel" required="" value=''>{{ isset($tipskerja) ? $tipskerja->isi : '' }}</textarea>
                </div>


                <div class="mb-4 flex items-center justify-end ">
                    <button type="submit" class="px-4 py-2 text-white bg-green-500 rounded-lg hover:bg-green-700 mr-3">
                        Simpan
                    </button>
                    <a href="{{ Route('tipskerja') }}">

                        <button type="button" class="px-4 py-2 text-white bg-red-500 rounded-lg hover:bg-red-700">
                            Batal
                        </button>
                    </a>
                </div>



            </div>

        </form>
    </div>
    <br><br><br>

    <script>
        const btnUpload = document.getElementById('btnUpload');
        const inputMedia = document.getElementById('inputMedia');
        const preview = document.getElementById('preview');

        // klik tombol => buka input file
        btnUpload.addEventListener('click', () => {
            inputMedia.click();
        });

        // tampilkan preview (hapus gambar lama + ganti dengan baru)
        inputMedia.addEventListener('change', () => {
            preview.innerHTML = "";
            const oldImage = document.getElementById('oldImage');
            if (oldImage) oldImage.remove();

            Array.from(inputMedia.files).forEach(file => {
                const reader = new FileReader();
                reader.onload = e => {
                    if (file.type.startsWith("image/")) {
                        let img = document.createElement("img");
                        img.src = e.target.result;
                        img.className = "w-32 h-32 object-cover rounded-lg shadow";
                        preview.appendChild(img);
                    }
                };
                reader.readAsDataURL(file);
            });
        });


    </script>

@endsection
