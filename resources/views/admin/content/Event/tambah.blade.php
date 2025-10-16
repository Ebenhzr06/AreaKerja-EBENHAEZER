@extends('admin.layouts.default.dashboard')

@section('title', isset($event) ? 'Edit Post' : 'Buat Post Baru')

@section('content')
    <div class="px-4 pt-6">
        <form action="{{ isset($event) ? route('event.update', $event->id) : route('event.simpan') }}" method="POST"
            enctype="multipart/form-data">
            @csrf
            @if (isset($event))
                @method('PUT')
            @endif
            <div class="space-y-4">
                <div class="mb-5">
                    <input type="text" name="judul" id="judul"
                        class="bg-gray-200 border border-gray-300 text-gray-900 text-sm rounded-lg focus:ring-primary-600 focus:border-primary-600 block w-full p-2.5 dark:bg-gray-200 dark:border-gray-300 dark:placeholder-gray-400 dark:text-grey-900 dark:focus:ring-primary-500 dark:focus:border-primary-500"
                        placeholder="Masukkan Judul Event" required="" value="{{ isset($event) ? $event->judul : '' }}">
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
                                d="M15 12a3 3 0 1  1-6 0 3 3 0 0 1 6 0Z" />
                        </svg>
                        Tambah Media
                    </button>

                    @if (isset($event) && $event->image)
                        <div id="oldImage" class="mt-4">
                            <img src="{{ asset('storage/' . $event->image) }}"
                                class="w-full h-96  rounded-lg shadow">
                        </div>
                    @endif
                    <!-- input file disembunyikan -->
                    <input type="file" id="inputMedia" class="hidden" name="image" accept="image/*">


                    <!-- preview hasil upload -->
                    <div id="preview" class="mt-4 flex gap-2 flex-wrap"></div>
                </div>

                <div class="border border-gray-300 rounded-md">
                    <textarea name="isi" id="editor" rows="12" class="w-full px-3 py-2 outline-none">{{ isset($event) ? $event->isi : '' }}</textarea>
                </div>



                <div class="mb-4">
                    <label class="block text-sm font-medium text-gray-900 dark:text-gray-900">Waktu Acara</label>
                    <div class="flex gap-2 items-center mt-1">
                        {{-- <label for="mulai" class="block text-sm font-medium text-gray-900">Tanggal Mulai</label> --}}
                        <input type="date" name="tanggal" class="bg-gray-200 border border-gray-300 rounded-lg p-2.5"
                            value="{{ isset($event) && $event->tanggal ? \Carbon\Carbon::parse($event->tanggal)->format('Y-m-d') : '' }}">

                        {{-- <select
                            class="bg-gray-200 border border-gray-300 rounded-lg p-2.5 mr-4 dark:bg-gray-200 dark:border-gray-300">
                            <option>-- Tanggal --</option>
                        </select> --}}
                        {{-- <span class="text-gray-900 dark:text-gray-900">Mulai</span> --}}
                        <input type="time" name="mulai"
                            class="bg-gray-200 border border-gray-300 rounded-lg mr-2 ml-10"
                            value="{{ isset($event) && $event->mulai ? \Carbon\Carbon::parse($event->mulai)->format('H:i') : '' }}">
                        <span class="text-gray-900 dark:text-gray-900">Sampai</span>
                        <input type="time" name="selesai"
                            class="bg-gray-200 border border-gray-300 rounded-lg p-2.5 ml-2"
                            value="{{ isset($event) && $event->selesai ? \Carbon\Carbon::parse($event->selesai)->format('H:i') : '' }}">
                    </div>
                </div>



                <div class="mb-4">
                    <label class="block text-sm font-medium text-gray-900 dark:text-gray-900">Penutupan Pendaftaran</label>
                    <div class="mt-1">
                        <input type="date" name="pendaftaran" class="bg-gray-200 border border-gray-300 rounded-lg p-2.5"
                            value="{{ isset($event) && $event->pendaftaran ? \Carbon\Carbon::parse($event->pendaftaran)->format('Y-m-d') : '' }}">
                        {{-- <select
                            class="bg-gray-200 border border-gray-300 rounded-lg p-2.5 dark:bg-gray-200 dark:border-gray-300">
                            <option>Pilih Tanggal</option>
                        </select> --}}
                    </div>
                </div>

                <div class="mb-4">
                    <label class="block text-sm font-medium text-gray-900 dark:text-gray-900">Kuota Partisipasi</label>
                    <div class="mt-1">
                        <input type="number" name="quota"
                            class="bg-gray-200 border border-gray-300 rounded-lg p-2.5 w-24 dark:bg-gray-200 dark:border-gray-300"
                            placeholder="000" value="{{ isset($event) ? $event->quota : '' }}">
                    </div>
                </div>

                <div class="mb-4">
                    <label class="block text-sm font-medium text-gray-900 dark:text-gray-900">Lokasi</label>
                    <div class="mt-1">
                        <textarea name="lokasi"
                            class="bg-gray-200 border border-gray-300 rounded-lg p-2.5 w-full h-24 dark:bg-gray-200 dark:border-gray-300"
                            placeholder="Isi Detail Alamat Acara">{{ isset($event) ? $event->lokasi : '' }}</textarea>
                    </div>
                </div>


                <div class="mb-4">
                    <label class="block text-sm font-medium text-gray-900 dark:text-gray-900">Daftar Kegiatan</label>
                    <div id="kegiatanWrapper" class="space-y-2 mt-1">
                        <!-- baris default -->
                        @if (isset($event) && is_array($event->daftar_kegiatan))

                        @foreach ($event->daftar_kegiatan ?? [] as $i => $item)
                            <div class="flex gap-2">
                                <input type="time" name="daftar_kegiatan[{{ $i }}][jam]"
                                    class="bg-gray-200 border border-gray-300 rounded-lg p-2.5"
                                    {{-- value="{{ isset($event->daftar_kegiatan['jam']) ? $event->daftar_kegiatan['jam'] : '' }}"> --}}
                                    value="{{ $item['jam'] ?? ''}}">
                                <input type="text" name="daftar_kegiatan[{{ $i }}][kegiatan]"
                                class="bg-gray-200 border border-gray-300 rounded-lg p-2.5 flex-grow"
                                {{-- placeholder="Isi Kegiatan" value="{{ isset($event) ? $event->daftar_kergiatan['kegiatan'] : '' }}"> --}}
                                placeholder="Isi Kegiatan" value="{{ $item['kegiatan'] ?? ''}}">
                                <button type="button" onclick="hapusKegiatan(this)"
                                    class="px-4 py-2 text-white bg-red-500 rounded-lg hover:bg-red-700">
                                    Hapus
                                </button>
                            </div>
                        @endforeach
                        @endif

                    </div>


                    <div class="mt-3">
                        <button type="button" id="btnTambahKegiatan"
                            class="px-4 py-2 text-white bg-green-500 rounded-lg hover:bg-green-700">
                            Tambah Acara
                        </button>
                    </div>
                </div>

                <div class="mb-4">
                    <button type="submit" class="px-4 py-2 text-white bg-green-500 rounded-lg hover:bg-green-700">
                        Simpan
                    </button>
                    <a href="{{ route('event') }}">

                        <button type="button" class="px-4 py-2 text-white bg-red-500 rounded-lg hover:bg-red-700">
                            Batal
                        </button>
                    </a>
                </div>

            </div>


        </form>
    </div>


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
                        img.className = "w-full h-96 rounded-lg shadow";
                        preview.appendChild(img);
                    }
                };
                reader.readAsDataURL(file);
            });
        });

        // === Daftar kegiatan ===
        let index = 1; // mulai dari 1 karena 0 sudah dipakai
        const wrapper = document.getElementById("kegiatanWrapper");
        const btnTambah = document.getElementById("btnTambahKegiatan");

        // fungsi hapus baris kegiatan
        function hapusKegiatan(button) {
            button.parentElement.remove();
        }

        // klik tombol tambah
        btnTambah.addEventListener("click", function() {
            const div = document.createElement("div");
            div.className = "flex gap-2";

            div.innerHTML = `
            <input type="time" name="daftar_kegiatan[${index}][jam]"
                class="bg-gray-200 border border-gray-300 rounded-lg p-2.5">
            <input type="text" name="daftar_kegiatan[${index}][kegiatan]"
                class="bg-gray-200 border border-gray-300 rounded-lg p-2.5 flex-grow"
                placeholder="Isi Kegiatan">
            <button type="button" onclick="hapusKegiatan(this)"
                class="px-4 py-2 text-white bg-red-500 rounded-lg hover:bg-red-700">
                Hapus
            </button>
        `;

            wrapper.appendChild(div);
            index++;
        });

        // pasang event hapus untuk baris default
        document.querySelectorAll("#kegiatanWrapper button").forEach(btn => {
            btn.addEventListener("click", function() {
                hapusKegiatan(this);
            });
        });
    </script>

    <script src="https://cdn.tiny.cloud/1/lhqyh92d5n64x6v81wtdg3i6l12cncep5sl45pfg7dvpr8x8/tinymce/6/tinymce.min.js"
        referrerpolicy="origin"></script>
    <script>
        tinymce.init({
            selector: '#editor',
            plugins: 'advlist autolink lists link image charmap preview anchor code fullscreen insertdatetime media table help wordcount autoresize',
            toolbar: 'undo redo | blocks | bold italic underline | alignleft aligncenter alignright alignjustify | ' +
                'bullist numlist outdent indent | link image media | code preview fullscreen',
            menubar: false,
            branding: false,
            autoresize_bottom_margin: 20,
            min_height: 300,
            resize: false,
            toolbar_sticky: true,
            toolbar_sticky_offset: 88,
            object_resizing: 'img',
            image_dimensions: true,
            resize_img_proportional: false,

            // Upload gambar dari laptop
            file_picker_types: 'image',
            file_picker_callback: function(callback, value, meta) {
                if (meta.filetype === 'image') {
                    const input = document.createElement('input');
                    input.setAttribute('type', 'file');
                    input.setAttribute('accept', 'image/*');
                    input.onchange = function() {
                        const file = this.files[0];
                        const reader = new FileReader();
                        reader.onload = function() {
                            callback(reader.result, {
                                alt: file.name
                            });
                        };
                        reader.readAsDataURL(file);
                    };
                    input.click();
                }
            },


            // Double click gambar buka dialog
            setup: function(editor) {
                editor.on('dblclick', function(e) {
                    if (e && e.target && e.target.nodeName === 'IMG') {
                        if (editor.execCommand) {
                            editor.execCommand('mceImage');
                        }
                    }
                });
            }
        });
    </script>

    {{-- <script>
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

        let index = 1; // mulai dari 1 karena index 0 sudah dipakai
        const wrapper = document.getElementById("kegiatanWrapper");
        const btnTambah = document.getElementById("btnTambahKegiatan");

        btnTambah.addEventListener("click", function() {
            const div = document.createElement("div");
            div.className = "flex gap-2";

            div.innerHTML = `
            <input type="time" name="daftar_kegiatan[${index}][jam]"
                class="bg-gray-200 border border-gray-300 rounded-lg p-2.5 w-24">
            <input type="text" name="daftar_kegiatan[${index}][kegiatan]"
                class="bg-gray-200 border border-gray-300 rounded-lg p-2.5 flex-grow"
                placeholder="Isi Kegiatan">
        `;

            wrapper.appendChild(div);
            index++;
        });
    </script> --}}
@endsection

{{-- <!-- Judul Event -->
        <div class="mb-4">
            <input type="text" name="nama"
                class="bg-gray-200 border border-gray-300 text-gray-900 text-sm rounded-lg focus:ring-primary-600 focus:border-primary-600 block w-full p-2.5"
                placeholder="Masukkan Judul Event" required>
        </div>

        <!-- Tambah Media -->
        <div class="mb-4">
            <input type="file" name="media[]" multiple
                class="block w-full text-sm text-gray-900 border border-gray-300 rounded-lg cursor-pointer bg-gray-200">
        </div>

        <!-- Deskripsi -->
        <div class="mb-4">
            <textarea name="isi"
                class="bg-gray-200 border border-gray-300 text-gray-900 text-sm rounded-lg block w-full h-28 p-2.5"
                placeholder="Deskripsi Acara"></textarea>
        </div>

        <!-- Waktu Acara -->
        <div class="mb-4">
            <label class="block text-sm font-medium">Waktu Acara</label>
            <div class="flex gap-2 mt-1">
                <input type="datetime-local" name="mulai"
                    class="bg-gray-200 border border-gray-300 rounded-lg p-2.5">
                <span class="self-center">Sampai</span>
                <input type="datetime-local" name="selesai"
                    class="bg-gray-200 border border-gray-300 rounded-lg p-2.5">
            </div>
        </div>

        <!-- Penutupan Pendaftaran -->
        <div class="mb-4">
            <label class="block text-sm font-medium">Penutupan Pendaftaran</label>
            <input type="date" name="pendaftaran"
                class="bg-gray-200 border border-gray-300 rounded-lg p-2.5 mt-1">
        </div>

        <!-- Kuota -->
        <div class="mb-4">
            <label class="block text-sm font-medium">Kuota Partisipasi</label>
            <input type="number" name="quota"
                class="bg-gray-200 border border-gray-300 rounded-lg p-2.5 w-32 mt-1" placeholder="000">
        </div>

        <!-- Lokasi -->
        <div class="mb-4">
            <label class="block text-sm font-medium">Lokasi</label>
            <textarea name="lokasi"
                class="bg-gray-200 border border-gray-300 rounded-lg p-2.5 w-full h-24"
                placeholder="Isi Detail Alamat Acara"></textarea>
        </div>

        <!-- Daftar Kegiatan -->
        <div class="mb-4">
            <label class="block text-sm font-medium">Daftar Kegiatan</label>
            <div class="space-y-2 mt-1">
                @for ($i = 0; $i < 5; $i++)
                <div class="flex gap-2">
                    <input type="time" name="daftar_kegiatan[{{ $i }}][jam]"
                        class="bg-gray-200 border border-gray-300 rounded-lg p-2.5 w-24">
                    <input type="text" name="daftar_kegiatan[{{ $i }}][kegiatan]"
                        class="bg-gray-200 border border-gray-300 rounded-lg p-2.5 flex-grow"
                        placeholder="Isi Kegiatan">
                </div>
                @endfor
            </div>
        </div>

        <!-- Tombol -->
        <div class="flex gap-2">
            <button type="submit" class="px-4 py-2 text-white bg-green-500 rounded-lg hover:bg-green-700">
                Simpan
            </button>
            <a href="">
                <button type="button" class="px-4 py-2 text-white bg-red-500 rounded-lg hover:bg-red-700">
                    Batal
                </button>
            </a>
        </div> --}}



{{-- <div class="space-y-4">
    <div class="mb-5">
            <input type="text" name="name" id="artikel"
                class="bg-gray-200 border border-gray-300 text-gray-900 text-sm rounded-lg focus:ring-primary-600 focus:border-primary-600 block w-full p-2.5 dark:bg-gray-200 dark:border-gray-300 dark:placeholder-gray-400 dark:text-grey-900 dark:focus:ring-primary-500 dark:focus:border-primary-500"
                placeholder="Masukkan Judul Event" required="" value="{{ isset($product) ? $product->name : '' }}">
        </div>

        <div class="mb-4">
            <button type="button"
                class="flex items-center gap-2 px-4 py-2 text-white bg-orange-500 rounded-lg hover:bg-orange-700 focus:ring-4 focus:ring-blue-300">
                <svg class="w-6 h-6 text-gray-800 dark:text-white" aria-hidden="true" xmlns="http://www.w3.org/2000/svg"
                    width="24" height="24" fill="none" viewBox="0 0 24 24">
                    <path stroke="currentColor" stroke-linejoin="round" stroke-width="2"
                        d="M4 18V8a1 1 0 0 1 1-1h1.5l1.707-1.707A1 1 0 0 1 8.914 5h6.172a1 1 0 0 1 .707.293L17.5 7H19a1 1 0 0 1 1 1v10a1 1 0 0 1-1 1H5a1 1 0 0 1-1-1Z" />
                    <path stroke="currentColor" stroke-linejoin="round" stroke-width="2"
                        d="M15 12a3 3 0 1 1-6 0 3 3 0 0 1 6 0Z" />
                </svg>
                Tambah Media
            </button>
        </div>

        <div class="mb-5">
            <textarea type="text" name="name" id="artikel"
                class="bg-gray-200 border border-gray-300 text-gray-900 text-sm rounded-lg focus:ring-primary-600 focus:border-primary-600 block w-full h-28 p-2.5 dark:bg-gray-200 dark:border-gray-300 dark:placeholder-gray-400 dark:text-grey-900 dark:focus:ring-primary-500 dark:focus:border-primary-500"
                placeholder="" required="" value=""></textarea>
        </div>



        <div class="mb-4">
            <label class="block text-sm font-medium text-gray-900 dark:text-gray-900">Waktu Acara</label>
            <div class="flex gap-2 items-center mt-1">
                <select class="bg-gray-200 border border-gray-300 rounded-lg p-2.5 mr-4 dark:bg-gray-200 dark:border-gray-300">
                    <option>-- Tanggal --</option>
                </select>
                <input type="text" class="bg-gray-200 border border-gray-300 rounded-lg p-2.5 w-16 dark:bg-gray-200 dark:border-gray-300" placeholder="00:00">
                <span class="text-gray-900 dark:text-gray-900">Sampai</span>
                <input type="text" class="bg-gray-200 border border-gray-300 rounded-lg p-2.5 w-16 dark:bg-gray-200 dark:border-gray-300" placeholder="00:00">
            </div>
        </div>

        <div class="mb-4">
            <label class="block text-sm font-medium text-gray-900 dark:text-gray-900">Penutupan Pendaftaran</label>
            <div class="mt-1">
                <select class="bg-gray-200 border border-gray-300 rounded-lg p-2.5 dark:bg-gray-200 dark:border-gray-300">
                    <option>Pilih Tanggal</option>
                </select>
            </div>
        </div>

        <div class="mb-4">
            <label class="block text-sm font-medium text-gray-900 dark:text-gray-900">Kuota Partisipasi</label>
            <div class="mt-1">
                <input type="number" class="bg-gray-200 border border-gray-300 rounded-lg p-2.5 w-24 dark:bg-gray-200 dark:border-gray-300" placeholder="000">
            </div>
        </div>

        <div class="mb-4">
            <label class="block text-sm font-medium text-gray-900 dark:text-gray-900">Lokasi</label>
            <div class="mt-1">
                <textarea class="bg-gray-200 border border-gray-300 rounded-lg p-2.5 w-full h-24 dark:bg-gray-200 dark:border-gray-300" placeholder="Isi Detail Alamat Acara"></textarea>
            </div>
        </div>

        <div class="mb-4">
            <label class="block text-sm font-medium text-gray-900 dark:text-gray-900">Daftar Kegiatan</label>
            <div class="space-y-2 mt-1">
                <div class="flex gap-2">
                    <input type="text" class="bg-gray-200 border border-gray-300 rounded-lg p-2.5 w-24 dark:bg-gray-200 dark:border-gray-300" placeholder="00:00">
                    <input type="text" class="bg-gray-200 border border-gray-300 rounded-lg p-2.5 flex-grow dark:bg-gray-200 dark:border-gray-300" placeholder="Isi Kegiatan">
                </div>
                <div class="flex gap-2">
                    <input type="text" class="bg-gray-200 border border-gray-300 rounded-lg p-2.5 w-24 dark:bg-gray-200 dark:border-gray-300" placeholder="00:00">
                    <input type="text" class="bg-gray-200 border border-gray-300 rounded-lg p-2.5 flex-grow dark:bg-gray-200 dark:border-gray-300" placeholder="Isi Kegiatan">
                </div>
                <div class="flex gap-2">
                    <input type="text" class="bg-gray-200 border border-gray-300 rounded-lg p-2.5 w-24 dark:bg-gray-200 dark:border-gray-300" placeholder="00:00">
                    <input type="text" class="bg-gray-200 border border-gray-300 rounded-lg p-2.5 flex-grow dark:bg-gray-200 dark:border-gray-300" placeholder="Isi Kegiatan">
                </div>
                <div class="flex gap-2">
                    <input type="text" class="bg-gray-200 border border-gray-300 rounded-lg p-2.5 w-24 dark:bg-gray-200 dark:border-gray-300" placeholder="00:00">
                    <input type="text" class="bg-gray-200 border border-gray-300 rounded-lg p-2.5 flex-grow dark:bg-gray-200 dark:border-gray-300" placeholder="Isi Kegiatan">
                </div>
                <div class="flex gap-2">
                    <input type="text" class="bg-gray-200 border border-gray-300 rounded-lg p-2.5 w-24 dark:bg-gray-200 dark:border-gray-300" placeholder="00:00">
                    <input type="text" class="bg-gray-200 border border-gray-300 rounded-lg p-2.5 flex-grow dark:bg-gray-200 dark:border-gray-300" placeholder="Isi Kegiatan">
                </div>
            </div>
        </div>

        <div class="mb-4">
            <button type="button" class="px-4 py-2 text-white bg-green-500 rounded-lg hover:bg-green-700">
                Tambah Acara
            </button>
        </div>

        <div class="mb-4">
            <button type="submit" class="px-4 py-2 text-white bg-green-500 rounded-lg hover:bg-green-700">
                Simpan
            </button>
            <a href="{{ route('event') }}">

                <button type="submit" class="px-4 py-2 text-white bg-red-500 rounded-lg hover:bg-red-700">
                    Batal
                </button>
            </a>
        </div>

    </div> --}}
