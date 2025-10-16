@extends('nonuser.layouts.default.dashboard')
@section('content')
    <div class="pt-36 pb-10  px-32" style="font-family: 'Poppins', sans-serif;">
        <p class="font-medium text-xl">Profile Akun</p>
        <form id="profile-form" action="{{ route('profile.nonuser.update') }}" method="POST" class="mb-4 mt-10"
            enctype="multipart/form-data">
            @csrf
            @method('PUT')
            <input type="hidden" name="photo_action" id="photo_action" value="">
            <input type="file" id="photo_input" name="photo" accept="image/*" style="display: none;">

            <div class="border border-orange-500 mt-10 rounded-xl">
                <div class="px-12 py-10 w-full flex justify-between">
                    <div class="flex">
                        @if (Storage::disk('public')->exists('profiles/' . Auth::id() . '.jpg'))
                            <img id="profileImg"
                                src="{{ asset('storage/profiles/' . Auth::id() . '.jpg') }}?v={{ time() }}"
                                class="object-cover rounded-full w-20 h-20 mr-4" width="120">
                        @else
                            <img id="profileImg" src="{{ Vite::asset('resources/img/download.jpeg') }}"
                                class="object-cover rounded-full w-20 h-20 mr-4" width="120">
                        @endif
                        <div class="m ml-6 space-x-4 flex items-center text-center scale-90">
                            <button type="button" id="uploadBtn"
                                class="border border-orange-500 px-4 py-1 rounded-md flex">
                                <svg class="w-5 h-5 text-orange-500 mt-1" aria-hidden="true"
                                    xmlns="http://www.w3.org/2000/svg" width="24" height="24" fill="none"
                                    viewBox="0 0 24 24">
                                    <path stroke="currentColor" stroke-linecap="round" stroke-linejoin="round"
                                        stroke-width="2"
                                        d="M4 15v2a3 3 0 0 0 3 3h10a3 3 0 0 0 3-3v-2M12 4v12m0-12 4 4m-4-4L8 8" />
                                </svg>
                                <p class="ml-2 text-lg text-orange-500">Upload</p>
                            </button>
                            <button type="button" id="removeBtn" class="border border-gray-300 px-4 py-1 rounded-md flex">
                                <svg class="w-5 h-5 text-gray-700 mt-1" aria-hidden="true"
                                    xmlns="http://www.w3.org/2000/svg" width="24" height="24" fill="none"
                                    viewBox="0 0 24 24">
                                    <path stroke="currentColor" stroke-linecap="round" stroke-linejoin="round"
                                        stroke-width="2"
                                        d="M5 7h14m-9 3v8m4-8v8M10 3h4a1 1 0 0 1 1 1v3H9V4a1 1 0 0 1 1-1ZM6 7h12v13a1 1 0 0 1-1 1H7a1 1 0 0 1-1-1V7Z" />
                                </svg>
                                <p class="ml-2 text-lg text-gray-700">Remove</p>
                            </button>
                        </div>
                    </div>
                    <div class="m ml-6 space-x-4 flex items-center text-center scale-90">
                        <button class="border border-orange-500 px-4 py-1 rounded-md flex bg-orange-500">
                            <p class="ml-2 text-lg text-white">Unduh CV</p>
                        </button>
                        <button type="submit" class="border border-gray-300 px-4 py-1 rounded-md flex bg-green-500">
                            <p class="ml-2 text-lg text-white">Simpan</p>
                        </button>
                    </div>
                </div>
            </div>
            <div class="mx-16 my-10 flex justify-between space-x-24">
                <div class="w-1/2">
                    <p class="text-xl font-medium">Data Diri</p>
                    <div class="border border-orange-500 rounded-lg w-full mt-1"></div>
                    <p class="mt-4 text-base font-medium">Nama Lengkap <span class="text-orange-500 ">*</span></p>
                    <input type="text" id="nama_lengkap" name="nama_lengkap"
                        class="mt-2 bg-gray-50 border border-gray-300 text-gray-900 text-md rounded-lg  block w-full p-2."
                        placeholder="Username" value="{{ $user->nama_lengkap ?? '' }}">
                    <p class="mt-6 text-base font-medium">Gender <span class="text-orange-500 ">*</span></p>
                    <div class="flex mt-2 space-x-4 font-medium">
                        <div class="flex space-x-2">
                            <input type="radio" name="gender" value="Laki-laki" id="gender-l"
                                class="w-4 h-4 mt-1 text-orange-500 border-orange-500 border-2"
                                {{ old('gender', $user->gender ?? '') == 'Laki-laki' ? 'checked' : '' }}>
                            <label for="gender-l">Laki - Laki</label>
                        </div>
                        <div class="flex space-x-2">
                            <input type="radio" name="gender" value="Perempuan" id="gender-p"
                                class="w-4 h-4 mt-1 text-orange-500 border-orange-500 border-2"
                                {{ old('gender', $user->gender ?? '') == 'Perempuan' ? 'checked' : '' }}>
                            <label for="gender-p">Perempuan</label>
                        </div>
                    </div>
                    <p class="mt-6 text-base font-medium">Tanggal Lahir <span class="text-orange-500 ">*</span></p>
                    <input type="date" id="tanggal_lahir" name="tanggal_lahir"
                        class="mt-2 bg-gray-50 border border-gray-300 text-gray-900 text-md rounded-lg block w-full p-2"
                        min="1980-01-01" max="2010-12-31" value="{{ old('tanggal_lahir', $user->tanggal_lahir ?? '') }}">
                    <p class="mt-6 text-base font-medium">Nomor Tlp <span class="text-orange-500 ">*</span></p>
                    <input type="number" id="no_tlp" name="no_tlp"
                        class="mt-2 bg-gray-50 border border-gray-300 text-gray-900 text-md rounded-lg block w-full p-2"
                        placeholder="Masukkan nomor telepon" pattern="[0-9]{10,15}" maxlength="15"
                        value="{{ $user->no_tlp ?? '' }}">
                    <p class="mt-6 text-base font-medium">Deskripsi Diri <span class="text-orange-500 ">*</span></p>
                    <textarea id="deskripsi_diri" name="deskripsi_diri" rows="4"
                        class="mt-2 bg-gray-50 border border-gray-300 text-gray-900 text-md rounded-lg block w-full p-2.5 focus:ring-orange-500 focus:border-orange-500"
                        placeholder="Deskripsi kan diri anda" maxlength="500">{{ $user->deskripsi_diri ?? '' }}</textarea>
                    <p class="mt-6 text-base font-medium">Alamat <span class="text-orange-500 ">*</span></p>
                    <a href="{{ route('daftaralamat.nonuser') }}">
                        <button type="button"
                            class="px-4 py-3 mt-2 rounded-lg bg-orange-500 text-white w-full text-left">
                            Alamat
                        </button>
                    </a>
                    <p class="mt-6 text-base font-medium">Pendidikan <span class="text-orange-500 ">*</span></p>
                    <div class="mt-2 border-gray-300 rounded-md">
                        <textarea name="pendidikan" id="pendidikan_editor" rows="12"
                            class="w-full px-3 py-2 outline-none richtext-editor">{{ $user->pendidikan ?? '' }}</textarea>
                    </div>
                    <p class="mt-6 text-base font-medium">Organisasi <span class="text-orange-500 ">*</span></p>
                    <div class="mt-2 border-gray-300 rounded-md">
                        <textarea name="organisasi" id="organisasi_editor" rows="12"
                            class="w-full px-3 py-2 outline-none richtext-editor">{{ $user->organisasi ?? '' }}</textarea>
                    </div>
                    <p class="mt-6 text-base font-medium">Pengalaman Kerja <span class="text-orange-500 ">*</span></p>
                    <div class="mt-2 border-gray-300 rounded-md">
                        <textarea name="pengalaman_kerja" id="pengalaman_kerja_editor" rows="12"
                            class="w-full px-3 py-2 outline-none richtext-editor">{{ $user->pengalaman_kerja ?? '' }}</textarea>
                    </div>
                    <p class="mt-6 text-base font-medium">Skill <span class="text-orange-500 ">*</span></p>
                    <div class="mt-2 border-gray-300 rounded-md">
                        <textarea name="skill" id="skill_editor" rows="12" class="w-full px-3 py-2 outline-none richtext-editor">{{ $user->skill ?? '' }}</textarea>
                    </div>
                    <p class="text-xl font-medium mt-10">Sosial Media</p>
                    <div class="border border-orange-500 rounded-lg w-full mt-1"></div>
                    <p class="mt-4 text-base font-medium">Instagram</p>
                    <input type="text" id="instagram" name="instagram"
                        class="mt-2 bg-gray-50 border border-gray-300 text-gray-900 text-md rounded-lg block w-full p-2."
                        placeholder="Username Instagram" value="{{ $user->instagram ?? '' }}">

                    <p class="mt-4 text-base font-medium">Linkedin</p>
                    <input type="text" id="linkedin" name="linkedin"
                        class="mt-2 bg-gray-50 border border-gray-300 text-gray-900 text-md rounded-lg block w-full p-2."
                        placeholder="Username Linkedin" value="{{ $user->linkedin ?? '' }}">

                    <p class="mt-4 text-base font-medium">Website</p>
                    <input type="text" id="website" name="website"
                        class="mt-2 bg-gray-50 border border-gray-300 text-gray-900 text-md rounded-lg block w-full p-2."
                        placeholder="Website" value="{{ $user->website ?? '' }}">

                    <p class="mt-4 text-base font-medium">Twitter</p>
                    <input type="text" id="twitter" name="twitter"
                        class="mt-2 bg-gray-50 border border-gray-300 text-gray-900 text-md rounded-lg block w-full p-2."
                        placeholder="Username Twitter" value="{{ $user->twitter ?? '' }}">
                </div>
                <div class="w-1/2">
                    <p class="text-xl font-medium">Informasi Akun</p>
                    <div class="border border-orange-500 rounded-lg w-full mt-1"></div>
                    <p class="mt-4 text-base font-medium">ID Pengguna</p>
                    <input type="text" id="user_id" name="user_id" value="USER ID = {{ $user->id ?? '' }}"
                        class="mt-2 bg-gray-100 border border-gray-300 text-gray-900 text-md rounded-lg block w-full p-2"
                        readonly>
                    <p class="mt-4 text-base font-medium">Nama Pengguna <span class="text-orange-500 ">*</span></p>
                    <input type="text" id="name" name="name"
                        class="mt-2 bg-gray-50 border border-gray-300 text-gray-900 text-md rounded-lg block w-full p-2"
                        placeholder="Masukkan nama pengguna" pattern="[A-Za-z\s]{3,50}" maxlength="50"
                        value="{{ $user->name ?? '' }}">
                    <p class="mt-4 text-base font-medium">Email <span class="text-orange-500 ">*</span></p>
                    <input type="email" id="email" name="email"
                        class="mt-2 bg-gray-50 border border-gray-300 text-gray-900 text-md rounded-lg block w-full p-2"
                        placeholder="contoh: nama@email.com" value="{{ $user->email ?? '' }}">
                    <p class="mt-4 text-base font-medium">Password <span class="text-orange-500 ">*</span></p>
                    <input type="password" id="password" name="password"
                        class="mt-2 bg-gray-50 border border-gray-300 text-gray-900 text-md rounded-lg block w-full p-2"
                        placeholder="Masukkan kata sandi" minlength="8" maxlength="32">
                    <p class="text-xl font-medium mt-10">Ekspetasi Gaji</p>
                    <div class="border border-orange-500 rounded-lg w-full mt-1"></div>
                    <div class="flex space-x-4 mt-4">
                        <div class="relative w-full">
                            <span class="absolute inset-y-0 left-0 flex items-center pl-3 text-gray-700 mt-1">Rp</span>
                            <input type="text" id="minimal_gaji" name="minimal_gaji"
                                class="mt-2 pl-10 bg-gray-50 border border-gray-300 text-gray-900 text-md rounded-lg block w-full p-2"
                                placeholder="Masukkan nominal min"
                                value="{{ $user->minimal_gaji ? number_format($user->minimal_gaji, 0, ',', '.') : '' }}">
                        </div>
                        <div class="border border-orange-500 rounded-lg w-4/12 mt-6 h-0"></div>
                        <div class="relative w-full">
                            <span class="absolute inset-y-0 left-0 flex items-center pl-3 text-gray-700 mt-1">Rp</span>
                            <input type="text" id="maksimal_gaji" name="maksimal_gaji"
                                class="mt-2 pl-10 bg-gray-50 border border-gray-300 text-gray-900 text-md rounded-lg block w-full p-2"
                                placeholder="Masukkan nominal max"
                                value="{{ $user->maksimal_gaji ? number_format($user->maksimal_gaji, 0, ',', '.') : '' }}">
                        </div>


                    </div>


                    <script>
                        // Fungsi format angka: tambah titik tiap 3 digit
                        function formatRupiah(value) {
                            let numberString = value.replace(/[^,\d]/g, '').toString(),
                                split = numberString.split(','),
                                sisa = split[0].length % 3,
                                rupiah = split[0].substr(0, sisa),
                                ribuan = split[0].substr(sisa).match(/\d{3}/gi);

                            if (ribuan) {
                                const separator = sisa ? '.' : '';
                                rupiah += separator + ribuan.join('.');
                            }

                            return rupiah;
                        }

                        // Terapkan ke input min dan max
                        document.querySelectorAll('#minimal_gaji, #maksimal_gaji').forEach(input => {
                            input.addEventListener('input', function(e) {
                                let formatted = formatRupiah(this.value);
                                this.value = formatted;
                            });
                        });
                    </script>

                    <div class="flex items-center justify-between w-full px-36 mt-6">
                        <div class="w-4 h-4 bg-black rounded-full"></div>
                        <div class="flex-1 h-[2px] bg-black "></div>
                        <div class="w-4 h-4 bg-black rounded-full"></div>
                    </div>
                    <div class="mt-10 flex w-full">
                        <div class="mt-1">
                            <svg class="w-5 h-5 text-white rounded-full bg-orange-500" aria-hidden="true"
                                xmlns="http://www.w3.org/2000/svg" width="24" height="24" fill="none"
                                viewBox="0 0 24 24">
                                <path stroke="currentColor" stroke-linecap="round" stroke-linejoin="round"
                                    stroke-width="2" d="M5 11.917 9.724 16.5 19 7.5" />
                            </svg>
                        </div>
                        <div class="pl-8 pr-[350px] text-orange-500">
                            Setelah menjadi kandidat Areakerja, CV anda akan otomatis terunggah ke etalase perusahaan
                        </div>
                    </div>
                    <div class="mt-10 flex w-full">
                        <div class="mt-1">
                            <svg class="w-5 h-5 text-white rounded-full bg-orange-500" aria-hidden="true"
                                xmlns="http://www.w3.org/2000/svg" width="24" height="24" fill="none"
                                viewBox="0 0 24 24">
                                <path stroke="currentColor" stroke-linecap="round" stroke-linejoin="round"
                                    stroke-width="2" d="M5 11.917 9.724 16.5 19 7.5" />
                            </svg>
                        </div>
                        <div class="pl-8 pr-[350px] text-orange-500">
                            Range gaji akan tertampil pada profil anda di etalase perusahaan
                        </div>
                    </div>


                </div>
            </div>
        </form>
    </div>
    <div type="button" onclick="topFunction()"
        class="absolute right-10 bottom-80 text-white transition-colors mr-10 border-2 rounded-full  bg-orange-500">


        <svg class="w-12 h-12  " aria-hidden="true" xmlns="http://www.w3.org/2000/svg" width="24" height="24"
            fill="none" viewBox="0 0 24 24">
            <title>Kembali ke atas</title>
            <path stroke="currentColor" stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                d="m5 15 7-7 7 7" />
        </svg>

    </div>




    <script>
        function topFunction() {
            window.scrollTo({
                top: 0,
                behavior: 'smooth'
            });
        }
    </script>
    <script>
        // Variables to track photo changes
        let photoAction = '';
        let tempPhotoFile = null;
        let originalPhotoSrc = document.getElementById('profileImg').src;

        // Upload button handler
        document.getElementById('uploadBtn').addEventListener('click', function() {
            document.getElementById('photo_input').click();
        });

        // File input change handler
        document.getElementById('photo_input').addEventListener('change', function(e) {
            if (this.files && this.files[0]) {
                const file = this.files[0];

                // Validate file type
                if (!file.type.match('image.*')) {
                    alert('Hanya file gambar yang diizinkan!');
                    return;
                }

                // Validate file size (max 2MB)
                if (file.size > 2 * 1024 * 1024) {
                    alert('Ukuran file maksimal 2MB!');
                    return;
                }

                tempPhotoFile = file;
                photoAction = 'upload';
                document.getElementById('photo_action').value = 'upload';

                // Preview image
                const reader = new FileReader();
                reader.onload = function(e) {
                    document.getElementById('profileImg').src = e.target.result;
                };
                reader.readAsDataURL(file);
            }
        });

        // Remove button handler
        document.getElementById('removeBtn').addEventListener('click', function() {
            if (confirm('Apakah Anda yakin ingin menghapus foto profil?')) {
                photoAction = 'remove';
                document.getElementById('photo_action').value = 'remove';
                tempPhotoFile = null;

                // Reset to default image
                document.getElementById('profileImg').src = "{{ Vite::asset('resources/img/download.jpeg') }}";
                document.getElementById('photo_input').value = '';
            }
        });

        // Form submission handler
        document.getElementById('profile-form').addEventListener('submit', function(e) {
            e.preventDefault();

            const formData = new FormData(this);
            const submitButton = this.querySelector('button[type="submit"]');
            const originalText = submitButton.innerHTML;

            // Show loading state
            submitButton.innerHTML = 'Menyimpan...';
            submitButton.disabled = true;

            // Add photo file to formData if uploading
            if (photoAction === 'upload' && tempPhotoFile) {
                formData.append('photo', tempPhotoFile);
            }

            fetch(this.action, {
                method: 'POST',
                body: formData,
                headers: {
                    'X-Requested-With': 'XMLHttpRequest',
                    'X-CSRF-TOKEN': '{{ csrf_token() }}'
                }
            })
            .then(response => response.json())
            .then(data => {
                if (data.success) {
                    alert(data.message);
                    // Reset photo tracking after successful save
                    photoAction = '';
                    tempPhotoFile = null;
                    document.getElementById('photo_action').value = '';
                    document.getElementById('photo_input').value = '';

                    // Update original photo source
                    if (data.photo_url) {
                        originalPhotoSrc = data.photo_url;
                        document.getElementById('profileImg').src = data.photo_url;
                    }

                    // Optional: reload page to reflect all changes
                    // window.location.reload();
                } else {
                    alert('Error: ' + data.message);
                    // Revert photo preview if save failed
                    document.getElementById('profileImg').src = originalPhotoSrc;
                    photoAction = '';
                    tempPhotoFile = null;
                }
            })
            .catch(error => {
                console.error('Error:', error);
                alert('Terjadi kesalahan saat menyimpan data.');
                // Revert photo preview on error
                document.getElementById('profileImg').src = originalPhotoSrc;
                photoAction = '';
                tempPhotoFile = null;
            })
            .finally(() => {
                // Reset button state
                submitButton.innerHTML = originalText;
                submitButton.disabled = false;
            });
        });

        // Reset photo changes if page is refreshed/navigated away
        window.addEventListener('beforeunload', function(e) {
            if (photoAction !== '') {
                e.preventDefault();
                e.returnValue = 'Anda memiliki perubahan foto yang belum disimpan. Apakah Anda yakin ingin meninggalkan halaman ini?';
            }
        });

        function topFunction() {
            window.scrollTo({
                top: 0,
                behavior: 'smooth'
            });
        }
    </script>
    <script src="https://cdn.tiny.cloud/1/lhqyh92d5n64x6v81wtdg3i6l12cncep5sl45pfg7dvpr8x8/tinymce/6/tinymce.min.js"
        referrerpolicy="origin"></script>
    <script>
        tinymce.init({
            selector: '.richtext-editor',
            plugins: 'advlist autolink lists link image charmap preview anchor code fullscreen insertdatetime media table help wordcount autoresize',
            toolbar: 'undo redo | blocks | bold italic underline | alignleft aligncenter alignright alignjustify | ' +
                'bullist numlist outdent indent | link image media | code preview fullscreen',
            menubar: false,
            branding: false,
            autoresize_bottom_margin: 20,
            min_height: 200,
            resize: false,
            toolbar_sticky: true,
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
        // Handle form submission dengan AJAX
        document.getElementById('profile-form').addEventListener('submit', function(e) {
            e.preventDefault();

            const formData = new FormData(this);
            const submitButton = this.querySelector('button[type="submit"]');
            const originalText = submitButton.innerHTML;

            // Show loading state
            submitButton.innerHTML = 'Menyimpan';
            submitButton.disabled = true;

            fetch(this.action, {
                    method: 'POST',
                    body: formData,
                    headers: {
                        'X-Requested-With': 'XMLHttpRequest',
                        'X-CSRF-TOKEN': '{{ csrf_token() }}'
                    }
                })
                .then(response => response.json())
                .then(data => {
                    if (data.success) {
                        alert(data.message);
                        // Optional: reload page or update UI
                        // window.location.reload();
                    } else {
                        alert('Error: ' + data.message);
                    }
                })
                .catch(error => {
                    console.error('Error:', error);
                    alert('Terjadi kesalahan saat menyimpan data.');
                })
                .finally(() => {
                    // Reset button state
                    submitButton.innerHTML = originalText;
                    submitButton.disabled = false;
                });
        });
    </script> --}}
@endsection
