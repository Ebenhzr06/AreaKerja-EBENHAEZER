@extends('admin.layouts.default.dashboard')

@section('title', isset($tipskerja) ? 'Edit Post' : 'Buat Post Baru')

@section('content')
    <div class="px-6 py-6">
        <form action="{{ isset($tipskerja) ? route('tipskerja.update', $tipskerja->id) : route('tipskerja.simpan') }}"
            method="POST" enctype="multipart/form-data" class="space-y-4">
            @csrf
            @if (isset($tipskerja))
                @method('PUT')
            @endif

            {{-- Input Judul --}}
            <input type="text" name="judul" placeholder="Masukkan judul artikel"
                class="w-full border border-gray-300 rounded-md px-3 py-2 focus:ring focus:ring-orange-300 outline-none"
                value="{{ isset($tipskerja) ? $tipskerja->judul : '' }}">

            {{-- Tombol Tambah Media --}}
            <div class="mb-4">
                <button type="button" id="btnUpload"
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

                @if (isset($tipskerja) && $tipskerja->image)
                    <div id="oldImage" class="mt-4">
                        <img src="{{ asset('storage/' . $tipskerja->image) }}"
                            class="w-32 h-32 object-cover rounded-lg shadow">
                    </div>
                @endif
                <!-- input file disembunyikan -->
                <input type="file" id="inputMedia" class="hidden" name="image" accept="image/*">


                <!-- preview hasil upload -->
                <div id="preview" class="mt-4 flex gap-2 flex-wrap"></div>
            </div>

            {{-- Textarea Editor --}}
            <div class="  rounded-md">
                <textarea name="deskripsi" class="w-full px-3  outline-none">{{ isset($tipskerja) ? $tipskerja->deskripsi : '' }}</textarea>
            </div>

            <div class="border border-gray-300 rounded-md">
                <textarea name="isi" id="editor" rows="12" class="w-full px-3 py-2 outline-none">{{ isset($tipskerja) ? $tipskerja->isi : '' }}</textarea>
            </div>

            {{-- Tombol Aksi --}}
            <div class="flex justify-end gap-3">
                <button type="submit" class="bg-green-600 hover:bg-green-700 text-white font-medium px-6 py-2 rounded-md">
                    Simpan
                </button>
                <a href="{{ Route('tipskerja') }}"
                    class="bg-red-600 hover:bg-red-700 text-white font-medium px-6 py-2 rounded-md">
                    Batal
                </a>
            </div>
        </form>
    </div>

    {{-- TinyMCE --}}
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
    <script>const btnUpload = document.getElementById('btnUpload');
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
                        img.className = "w-32 h-32 rounded-lg shadow";
                        preview.appendChild(img);
                    }
                };
                reader.readAsDataURL(file);
            });
        });</script>
@endsection
