@extends('nonuser.layouts.default.dashboard')
@section('content')
    <div class="pt-36 pb-8  px-32" style="font-family: 'Poppins', sans-serif;">
        <p class="font-medium text-xl">Profile Akun</p>

        <!-- Form khusus untuk update foto saja -->
        <form id="profile-photo-form" action="{{ route('profile.nonuser.photo.update') }}" method="POST" class="mb-4" enctype="multipart/form-data">
            @csrf
            <input type="hidden" name="photo_action" id="photo_action" value="">
            <input type="file" id="photo_input" name="photo" accept="image/*" style="display: none;">

            <div class="border border-orange-500 mt-10 rounded-xl">
                <div class="px-12 py-10 w-full flex justify-between">
                    <div class="flex">
                        <!-- Foto profil -->
                        @if (Storage::disk('public')->exists('profiles/' . Auth::id() . '.jpg'))
                            <img id="profileImg" src="{{ asset('storage/profiles/' . Auth::id() . '.jpg') }}?v={{ time() }}"
                                 class="object-cover rounded-full w-24 h-24 mr-4" width="120">
                        @else
                            <img id="profileImg" src="{{ Vite::asset('resources/img/download.jpeg') }}"
                                 class="object-cover rounded-full w-24 h-24 mr-4" width="120">
                        @endif
                        <div class="m ml-6 space-x-4 flex items-center text-center scale-90">
                            <button type="button" id="uploadBtn" class="border border-orange-500 px-4 py-1 rounded-md flex">
                                <svg class="w-5 h-5 text-orange-500 mt-1" aria-hidden="true" xmlns="http://www.w3.org/2000/svg"
                                    width="24" height="24" fill="none" viewBox="0 0 24 24">
                                    <path stroke="currentColor" stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                        d="M4 15v2a3 3 0 0 0 3 3h10a3 3 0 0 0 3-3v-2M12 4v12m0-12 4 4m-4-4L8 8" />
                                </svg>
                                <p class="ml-2 text-lg text-orange-500">Upload</p>
                            </button>
                            <button type="button" id="removeBtn" class="border border-gray-300 px-4 py-1 rounded-md flex">
                                <svg class="w-5 h-5 text-gray-700 mt-1" aria-hidden="true" xmlns="http://www.w3.org/2000/svg"
                                    width="24" height="24" fill="none" viewBox="0 0 24 24">
                                    <path stroke="currentColor" stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                        d="M5 7h14m-9 3v8m4-8v8M10 3h4a1 1 0 0 1 1 1v3H9V4a1 1 0 0 1 1-1ZM6 7h12v13a1 1 0 0 1-1 1H7a1 1 0 0 1-1-1V7Z" />
                                </svg>
                                <p class="ml-2 text-lg text-gray-700">Remove</p>
                            </button>
                        </div>
                    </div>
                    <div class="m ml-6 space-x-4 flex items-center text-center scale-90">
                        <button type="button" class="border border-orange-500 px-4 py-1 rounded-md flex bg-orange-500">
                            <p class="ml-2 text-lg text-white">Unduh CV</p>
                        </button>
                        <button type="submit" class="border border-gray-300 px-4 py-1 rounded-md flex bg-green-500">
                            <p class="ml-2 text-lg text-white">Simpan</p>
                        </button>
                    </div>
                </div>
            </div>
        </form>

        <div class="mx-16 my-10 ">
            <p class="text-xl font-medium">Alamat </p>
            <div class="border border-orange-500 rounded-lg w-full mt-1"></div>
            <div class="mt-6 bg-orange-500 rounded-lg px-8 py-6 text-white w-1/2">
                <p class="text-3xl">{{ $user->alamat ?? 'Alamat' }}</p>
                <p class="mt-4">{{ $user->alamatlengkap ?? '' }}, {{ $user->kecamatan ?? '' }}, {{ $user->kabupaten ?? '' }}, {{ $user->provinsi ?? '' }}, {{ $user->kode_pos ?? '' }}</p>
                <p class="mt-1">{{ $user->detailalamat ?? '' }}</p>
                <a href="{{ route('alamat.nonuser') }}">
                    <button class="bg-white text-orange-500 px-6 py-2 rounded-md mt-8">Edit Alamat</button>
                </a>
            </div>
            <div class="w-full flex justify-end">
                <a href="{{ route('alamat.nonuser') }}">
                    <div class="bg-orange-500 rounded-md">
                        <svg class="w-12 h-12 text-gray-800 dark:text-white" aria-hidden="true"
                            xmlns="http://www.w3.org/2000/svg" width="24" height="24" fill="none" viewBox="0 0 24 24">
                            <path stroke="currentColor" stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                d="M5 12h14m-7 7V5" />
                        </svg>
                    </div>
                </a>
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

        // Form submission handler - Khusus photo
        document.getElementById('profile-photo-form').addEventListener('submit', function(e) {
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

            // Kirim action untuk remove jika remove
            if (photoAction === 'remove') {
                formData.append('action', 'delete_photo');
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
    </script>
@endsection
