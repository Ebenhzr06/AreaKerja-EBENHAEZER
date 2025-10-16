@extends('admin.layouts.default.dashboard')
@section('title', 'Profil')
@section('content')

    <div class="px-4 pt-6">
        @if (session('success'))
            <div id="successAlert"
                class="fixed inset-0 z-[100] flex items-center justify-center bg-black bg-opacity-50 transition-opacity duration-300">
                <div class="bg-white rounded-lg p-6 mx-4 max-w-sm w-full text-center shadow-lg">
                    <div class="text-green-500 text-4xl mb-4">✓</div>
                    <h3 class="text-lg font-semibold mb-2">Berhasil!</h3>
                    <p class="text-gray-600 mb-4">{{ session('success') }}</p>
                    <button onclick="closeSuccessAlert()"
                        class="bg-green-500 text-white px-4 py-2 rounded hover:bg-green-600 transition-colors">
                        Tutup
                    </button>
                </div>
            </div>

            <script>
                function closeSuccessAlert() {
                    const alertBox = document.getElementById('successAlert');
                    alertBox.classList.add('opacity-0');
                    setTimeout(() => alertBox.remove(), 300);
                }

                // otomatis hilang setelah 2 detik + reload halaman
                setTimeout(() => {
                    closeSuccessAlert();
                    location.reload();
                }, 2000);
            </script>
        @endif


        <div class="mb-4 flex justify-between items-center">
        </div>
        <div class="relative overflow-x-auto shadow-md border border-gray-300 p-4 rounded-lg bg-white">

            <div class="ml-5 mr-5">
                <h1 class="text-xl font-bold mb-4">Edit Profile</h1>
                {{-- <hr class="mb-4"> --}}
                <div class="flex items-center mb-6">
                    <form action="{{ route('profile.photo.update') }}" method="POST" enctype="multipart/form-data">
                        @csrf
                        <div class="flex items-center">
                            @if (Storage::disk('public')->exists('profiles/' . Auth::id() . '.jpg'))
                                <img id="profileImg"
                                    src="{{ asset('storage/profiles/' . Auth::id() . '.jpg') }}?v={{ time() }}"
                                    class="object-cover rounded-full  w-20 h-20 mr-4" width="120">
                            @else
                                <img id="profileImg" src="{{ Vite::asset('resources/img/download.jpeg') }}"
                                    class="object-cover rounded-full  w-20 h-20 mr-4" width="120">
                            @endif

                            <div>
                                <h2 class="text-lg font-semibold">{{ auth()->guard('web')->user()->name }}</h2>
                                <p class="text-md text-gray-500">{{ auth()->guard('web')->user()->email }}</p>
                            </div>
                            <ul id="photo-action-buttons" class=" ml-14 space-y-2 hidden">
                                <li>
                                    <input type="file" id="photo-input" name="photo" accept="image/*" class="hidden">
                                    <button type="button" id="upload-button"
                                        class="bg-orange-500 hover:bg-orange-700 text-white px-4 py-1 rounded-md border-orange-500 hover:border-orange-700 border-2 flex items-center gap-2 w-32">
                                        <svg class="w-6 h-6 " aria-hidden="true" xmlns="http://www.w3.org/2000/svg"
                                            width="24" height="24" fill="none" viewBox="0 0 24 24">
                                            <path stroke="currentColor" stroke-linecap="round" stroke-linejoin="round"
                                                stroke-width="2"
                                                d="M4 15v2a3 3 0 0 0 3 3h10a3 3 0 0 0 3-3v-2M12 4v12m0-12 4 4m-4-4L8 8" />
                                        </svg>
                                        Upload
                                    </button>
                                </li>
                                <li>
                                    <button type="button" id="remove-photo"
                                        class="bg-white hover:bg-orange-500 hover:text-white text-grey-700 px-4 py-1 rounded-md hover:border-orange-500 border-orange-500 border-2 flex items-center gap-2 w-32">
                                        <svg class="w-6 h-6" aria-hidden="true" xmlns="http://www.w3.org/2000/svg"
                                            width="24" height="24" fill="none" viewBox="0 0 24 24">
                                            <path stroke="currentColor" stroke-linecap="round" stroke-linejoin="round"
                                                stroke-width="2"
                                                d="M5 7h14m-9 3v8m4-8v8M10 3h4a1 1 0 0 1 1 1v3H9V4a1 1 0 0 1 1-1ZM6 7h12v13a1 1 0 0 1-1 1H7a1 1 0 0 1-1-1V7Z" />
                                        </svg>
                                        Remove
                                    </button>
                                </li>
                            </ul>
                        </div>
                    </form>
                </div>



                <form id="profile-form" action="{{ Route('profile.update') }}" method="POST" class="mb-4 mt-10">
                    @csrf
                    @method('PUT')


                    <div class="grid grid-cols-1 md:grid-cols-2 gap-6 mb-6">
                        <div>
                            <label for="email"
                                class="block mb-2 text-md font-medium text-gray-900 dark:text-gray-900">Email</label>
                            <input type="email" id="email" name="email"
                                class="bg-gray-50 border border-gray-300 text-gray-900 text-md rounded-lg focus:ring-blue-500 focus:border-blue-500 block w-full p-2.5 dark:bg-white dark:border-gray-600 dark:placeholder-gray-400 dark:text-gray-900 dark:focus:ring-blue-500 dark:focus:border-blue-500"
                                placeholder="name@gmail.com" value="{{ old('email', $user->email) }}" required readonly>
                        </div>
                        <div>
                            <label for="name"
                                class="block mb-2 text-md font-medium text-gray-900 dark:text-gray-900">Nama
                                Pengguna</label>
                            <input type="text" id="name" name="name"
                                class="bg-gray-50 border border-gray-300 text-gray-900 text-md rounded-lg focus:ring-blue-500 focus:border-blue-500 block w-full p-2.5 dark:bg-white dark:border-gray-600 dark:placeholder-gray-400 dark:text-gray-900 dark:focus:ring-blue-500 dark:focus:border-blue-500"
                                placeholder="Username" value="{{ old('name', $user->name) }}" required readonly>
                        </div>
                        <div class="col-span-1 md:col-span-2">
                            <label for="nama_lengkap"
                                class="block mb-2 text-md font-medium text-gray-900 dark:text-gray-900">Nama Lengkap</label>
                            <input type="text" id="nama_lengkap" name="nama_lengkap"
                                class="bg-gray-50 border border-gray-300 text-gray-900 text-md rounded-lg focus:ring-blue-500 focus:border-blue-500 block w-full p-2.5 dark:bg-white dark:border-gray-600 dark:placeholder-gray-400 dark:text-gray-900 dark:focus:ring-blue-500 dark:focus:border-blue-500"
                                placeholder="Your Name" value="{{ old('nama_lengkap', $user->nama_lengkap) }}" required
                                readonly>
                        </div>
                    </div>

                    <div class="grid grid-cols-1 md:grid-cols-3 gap-6 mb-6">
                        <div>
                            <label for="provinsi"
                                class="block mb-2 text-md font-medium text-gray-900 dark:text-gray-900">Provinsi</label>
                            <select id="provinsi" name="provinsi"
                                class="bg-gray-50 border border-gray-300 text-gray-900 text-md rounded-lg focus:ring-blue-500 focus:border-blue-500 block w-full p-2.5 dark:bg-white dark:border-gray-600 dark:placeholder-gray-400 dark:text-gray-900 dark:focus:ring-blue-500 dark:focus:border-blue-500"
                                disabled>
                                <option value="" selected disabled hidden>Pilih Provinsi</option>
                            </select>
                        </div>

                        <div>
                            <label for="kabupaten"
                                class="block mb-2 text-md font-medium text-gray-900 dark:text-gray-900">Kota/Kabupaten</label>
                            <select id="kabupaten" name="kabupaten"
                                class="bg-gray-50 border border-gray-300 text-gray-900 text-md rounded-lg focus:ring-blue-500 focus:border-blue-500 block w-full p-2.5 dark:bg-white dark:border-gray-600 dark:placeholder-gray-400 dark:text-gray-900 dark:focus:ring-blue-500 dark:focus:border-blue-500"
                                disabled>
                                <option value="" selected disabled hidden>Pilih Kabupaten</option>
                            </select>
                        </div>
                        <div>
                            <label for="kecamatan"
                                class="block mb-2 text-md font-medium text-gray-900 dark:text-gray-900">Kecamatan</label>
                            <select id="kecamatan" name="kecamatan"
                                class="bg-gray-50 border border-gray-300 text-gray-900 text-md rounded-lg focus:ring-blue-500 focus:border-blue-500 block w-full p-2.5 dark:bg-white dark:border-gray-600 dark:placeholder-gray-400 dark:text-gray-900 dark:focus:ring-blue-500 dark:focus:border-blue-500"
                                disabled>
                                <option value="" selected disabled hidden>Pilih Kecamatan</option>

                            </select>
                        </div>
                        <div>
                            <label for="desa"
                                class="block mb-2 text-md font-medium text-gray-900 dark:text-gray-900">Desa</label>
                            <select id="desa" name="desa"
                                class="bg-gray-50 border border-gray-300 text-gray-900 text-md rounded-lg focus:ring-blue-500 focus:border-blue-500 block w-full p-2.5 dark:bg-white dark:border-gray-600 dark:placeholder-gray-400 dark:text-gray-900 dark:focus:ring-blue-500 dark:focus:border-blue-500"
                                disabled>
                                <option value="" selected disabled hidden>Pilih Desa</option>
                            </select>
                        </div>

                        <div>
                            <label for="kode_pos"
                                class="block mb-2 text-md font-medium text-gray-900 dark:text-gray-900">Kode
                                Pos</label>
                            <input type="text" id="kode_pos" name="kode_pos"
                                class="bg-gray-50 border border-gray-300 text-gray-900 text-md rounded-lg focus:ring-blue-500 focus:border-blue-500 block w-full p-2.5 dark:bg-white dark:border-gray-600 dark:placeholder-gray-400 dark:text-gray-900 dark:focus:ring-blue-500 dark:focus:border-blue-500"
                                placeholder="0000" value="{{ old('kode_pos', $user->kode_pos) }}" required readonly>
                        </div>
                    </div>

                    <div class="mb-6">
                        <label for="alamat"
                            class="block mb-2 text-md font-medium text-gray-900 dark:text-gray-900">Alamat</label>
                        <textarea id="alamat" name="alamat"
                            class="bg-gray-50 border border-gray-300 text-gray-900 text-md rounded-lg focus:ring-blue-500 focus:border-blue-500 block w-full p-2.5 dark:bg-white dark:border-gray-600 dark:placeholder-gray-400 dark:text-gray-900 dark:focus:ring-blue-500 dark:focus:border-blue-500"
                            placeholder="Jl.............." required readonly>{{ old('alamat', $user->alamat) }}</textarea>
                    </div>

                    <div class="flex justify-center gap-4 w-full">
                        <button type="button" id="edit-button"
                            class="text-white bg-orange-500 hover:bg-orange-600 focus:ring-4 focus:outline-none focus:ring-orange-300 font-medium rounded-lg text-sm w-42 sm:w-auto px-5 py-2.5 text-center dark:bg-orange-600 dark:hover:bg-orange-700 dark:focus:ring-orange-800">
                            Edit
                        </button>
                        <div id="action-buttons" class="hidden flex justify-center gap-4">
                            <button type="submit"
                                class="text-white bg-green-500 hover:bg-green-600 focus:ring-4 focus:outline-none focus:ring-green-300 font-medium rounded-lg text-sm w-42 sm:w-auto px-5 py-2.5 text-center dark:bg-green-600 dark:hover:bg-green-700 dark:focus:ring-green-800">
                                Simpan
                            </button>
                            <button type="button" id="cancel-button"
                                class="text-white bg-red-500 hover:bg-red-600 focus:ring-4 focus:outline-none focus:ring-red-300 font-medium rounded-lg text-sm w-42 sm:w-auto px-5 py-2.5 text-center dark:bg-red-600 dark:hover:bg-red-700 dark:focus:ring-red-800">
                                Batal
                            </button>
                        </div>
                    </div>
                </form>
            </div>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/axios/dist/axios.min.js"></script>

    <script>
        // ==================== FUNGSI GLOBAL UNTUK NOTIFIKASI ====================
        function closeSuccessAlert() {
            const alert = document.getElementById('success-alert');
            if (alert) {
                console.log('Closing success alert');
                alert.remove();
            }
        }



        // ==================== FUNGSI UNTUK MENAMPILKAN POPUP SUCCESS ====================
        function showSuccessPopup(message) {
            // Hapus popup yang sudah ada jika ada
            const existingPopup = document.querySelector('.fixed.inset-0.z-\\[1\\]');
            if (existingPopup) {
                existingPopup.remove();
            }

            // Buat popup baru
            const popupHTML = `
        <div class="fixed inset-0 z-[100] flex items-center justify-center bg-black bg-opacity-50">
            <div class="bg-white rounded-lg p-6 mx-4 max-w-sm w-full text-center">
                <div class="text-green-500 text-4xl mb-4">✓</div>
                <h3 class="text-lg font-semibold mb-2">Berhasil!</h3>
                <p class="text-gray-600 mb-4">${message}</p>
                <button onclick="closeSuccessAlert()"
                    class="bg-green-500 text-white px-4 py-2 rounded hover:bg-green-600 transition-colors">
                    Tutup
                </button>
            </div>
        </div>
    `;

            // Tambahkan popup ke body
            document.body.insertAdjacentHTML('beforeend', popupHTML);

            // Auto close setelah 5 detik
            setTimeout(() => {
                closeSuccessAlert();
            }, 5000);
        }

        // ==================== FUNGSI UNTUK MENUTUP POPUP ====================
        function closeSuccessAlert() {
            const alerts = document.querySelectorAll('.fixed.inset-0.z-\\[100\\]');
            alerts.forEach(alert => {
                alert.remove();
            });
        }

        // ==================== PROFILE FORM HANDLING ====================
        document.addEventListener('DOMContentLoaded', function() {
            console.log('DOM loaded - Profile page');

            // Handle success alert jika ada
            const successAlert = document.getElementById('success-alert');
            if (successAlert) {
                console.log('✅ Success alert found on page');

                // Close ketika klik di luar modal
                successAlert.addEventListener('click', function(e) {
                    if (e.target === this) {
                        closeSuccessAlert();
                    }
                });

                // Close dengan ESC key
                document.addEventListener('keydown', function(e) {
                    if (e.key === 'Escape' && document.getElementById('success-alert')) {
                        closeSuccessAlert();
                    }
                });
            }

            // HAPUS fungsi closeSuccessAlert yang di dalam ini
            // LANGSUNG ke kode profile form handling...

            const form = document.getElementById('profile-form');
            const editButton = document.getElementById('edit-button');
            const actionButtons = document.getElementById('action-buttons');
            const cancelButton = document.getElementById('cancel-button');
            const photoActionButtons = document.getElementById('photo-action-buttons');

            const profileImg = document.getElementById('profileImg');
            const uploadPhoto = document.getElementById('upload-button');
            const fileInput = document.getElementById('photo-input');
            const removePhoto = document.getElementById('remove-photo');
            const originalPhotoUrl = profileImg.src;

            let newPhotoFile = null;

            // Event Listener untuk tombol "Ganti Foto"
            uploadPhoto.addEventListener('click', function() {
                fileInput.click();
            });

            // Logika Preview Lokal
            fileInput.addEventListener('change', function(event) {
                const file = event.target.files[0];
                if (file) {
                    newPhotoFile = file;
                    const reader = new FileReader();
                    reader.onload = function(e) {
                        profileImg.src = e.target.result;
                    };
                    reader.readAsDataURL(file);
                }
            });

            // Event Listener untuk tombol "Hapus Foto"
            removePhoto.addEventListener('click', function() {
                newPhotoFile = 'DELETE';
                profileImg.src = "{{ Vite::asset('resources/img/download.jpeg') }}";
                fileInput.value = '';
            });

            // Fungsi untuk upload/hapus foto
            async function handlePhotoUpdate() {
                if (!newPhotoFile) {
                    return {
                        success: true,
                        photo_url: null
                    };
                }

                const photoFormData = new FormData();

                if (newPhotoFile === 'DELETE') {
                    photoFormData.append('action', 'delete_photo');
                } else {
                    photoFormData.append('photo', newPhotoFile);
                }

                try {
                    const photoResponse = await axios.post("{{ route('profile.photo.update') }}",
                        photoFormData, {
                            headers: {
                                'Content-Type': 'multipart/form-data',
                                'X-CSRF-TOKEN': '{{ csrf_token() }}'
                            }
                        });

                    // Jika berhasil upload atau hapus foto, reload halaman
                    if (photoResponse.data.success) {
                        location.reload(); // ✅ reload otomatis
                    }

                    return photoResponse.data;
                } catch (error) {
                    console.error('Photo Update Error:', error.response ? error.response.data : error.message);
                    throw new Error('Gagal mengunggah/menghapus foto');
                }
            }

            // Event Listener Submit Form
            form.addEventListener('submit', async function(e) {
                e.preventDefault();

                let photoUpdateResult = {
                    success: true,
                    photo_url: null
                };

                // 1. Handle photo update first
                try {
                    photoUpdateResult = await handlePhotoUpdate();
                    if (!photoUpdateResult.success) {
                        console.error('Gagal menyimpan foto: ' + photoUpdateResult.message);
                        return;
                    }
                } catch (error) {
                    console.error(error.message);
                    return;
                }

                // 2. Update profile data
                const formData = new FormData(form);
                formData.append('_method', 'PUT');

                try {
                    const profileResponse = await axios.post(form.action, formData, {
                        headers: {
                            'X-CSRF-TOKEN': '{{ csrf_token() }}',
                            'Content-Type': 'multipart/form-data'
                        }
                    });

                    if (profileResponse.data.success) {
                        // Update photo URL if photo was changed
                        if (photoUpdateResult.photo_url) {
                            profileImg.src = photoUpdateResult.photo_url;
                        }

                        // Reset photo state
                        newPhotoFile = null;

                        // Show success popup instead of reloading
                        showSuccessPopup(profileResponse.data.message);

                        // Set form kembali ke mode readonly setelah berhasil update
                        setFormEditable(false);
                    }

                } catch (error) {
                    console.error('Profile Update Error:', error.response ? error.response.data : error
                        .message);

                    if (error.response && error.response.data.errors) {
                        const errors = error.response.data.errors;
                        let errorMessage = 'Gagal memperbarui profil:\n';
                        for (const field in errors) {
                            errorMessage += `- ${errors[field][0]}\n`;
                        }
                        alert(errorMessage);
                    } else {
                        alert('Gagal memperbarui profil! Cek data yang Anda masukkan.');
                    }
                }
            });

            // ... (kode untuk form editing dan wilayah)
            const inputs = form.querySelectorAll('input, textarea');
            const selects = form.querySelectorAll('select');

            const provinsiDropdown = document.getElementById('provinsi');
            const kabupatenDropdown = document.getElementById('kabupaten');
            const kecamatanDropdown = document.getElementById('kecamatan');
            const desaDropdown = document.getElementById('desa');

            // Ambil nilai yang sudah ada di database
            const currentProvinsi = "{{ old('provinsi', $user->provinsi) }}";
            const currentKabupaten = "{{ old('kabupaten', $user->kabupaten) }}";
            const currentKecamatan = "{{ old('kecamatan', $user->kecamatan) }}";
            const currentDesa = "{{ old('desa', $user->desa) }}";

            // Cache untuk menyimpan data wilayah
            const wilayahCache = {
                provinces: null,
                regencies: {},
                districts: {},
                villages: {}
            };

            // Fungsi untuk mengambil data dengan caching
            async function fetchWithCache(url, cacheKey) {
                if (wilayahCache[cacheKey]) {
                    return wilayahCache[cacheKey];
                }

                try {
                    const response = await axios.get(url);
                    wilayahCache[cacheKey] = response.data;
                    return response.data;
                } catch (error) {
                    console.error('Error fetching data:', error);
                    throw error;
                }
            }

            // Fungsi untuk mengisi dropdown
            function populateDropdown(dropdown, data, selectedValue, placeholder = 'Pilih...') {
                dropdown.innerHTML = '';

                const placeholderOption = document.createElement('option');
                placeholderOption.value = '';
                placeholderOption.textContent = placeholder;
                placeholderOption.disabled = true;
                placeholderOption.selected = !selectedValue;
                dropdown.appendChild(placeholderOption);

                data.sort((a, b) => a.name.localeCompare(b.name));

                data.forEach(item => {
                    const option = document.createElement('option');
                    option.value = item.name;
                    option.dataset.id = item.id;
                    option.textContent = item.name;

                    if (item.name === selectedValue) {
                        option.selected = true;
                        placeholderOption.selected = false;
                    }

                    dropdown.appendChild(option);
                });

                dropdown.disabled = false;
            }

            function findIdByName(data, name) {
                const item = data.find(i => i.name === name);
                return item ? item.id : null;
            }

            async function loadWilayahData() {
                try {
                    const provinces = await fetchWithCache(
                        '/api-wilayah/provinces',
                        'provinces'
                    );

                    populateDropdown(provinsiDropdown, provinces, currentProvinsi, 'Pilih Provinsi');

                    if (currentProvinsi) {
                        const provinsiId = findIdByName(provinces, currentProvinsi);
                        if (provinsiId) {
                            const regencies = await fetchWithCache(
                                `/api-wilayah/regencies/${provinsiId}`,
                                `regencies_${provinsiId}`
                            );

                            populateDropdown(kabupatenDropdown, regencies, currentKabupaten, 'Pilih Kabupaten');

                            if (currentKabupaten) {
                                const kabupatenId = findIdByName(regencies, currentKabupaten);
                                if (kabupatenId) {
                                    const districts = await fetchWithCache(
                                        `/api-wilayah/districts/${kabupatenId}`,
                                        `districts_${kabupatenId}`
                                    );

                                    populateDropdown(kecamatanDropdown, districts, currentKecamatan,
                                        'Pilih Kecamatan');

                                    if (currentKecamatan) {
                                        const kecamatanId = findIdByName(districts, currentKecamatan);
                                        if (kecamatanId) {
                                            const villages = await fetchWithCache(
                                                `/api-wilayah/villages/${kecamatanId}`,
                                                `villages_${kecamatanId}`
                                            );

                                            populateDropdown(desaDropdown, villages, currentDesa, 'Pilih Desa');
                                        }
                                    }
                                }
                            }
                        }
                    }
                } catch (error) {
                    console.error('Error loading wilayah data:', error);
                    console.error('Gagal memuat data wilayah. Silakan coba lagi.');
                }
            }

            function setFormEditable(isEditable) {
                inputs.forEach(input => {
                    isEditable ? input.removeAttribute('readonly') : input.setAttribute('readonly', true);
                });

                selects.forEach(select => {
                    isEditable ? select.removeAttribute('disabled') : select.setAttribute('disabled', true);
                });

                if (isEditable) {
                    editButton.classList.add('hidden');
                    actionButtons.classList.remove('hidden');
                    photoActionButtons.classList.remove('hidden');
                    loadWilayahData();
                } else {
                    editButton.classList.remove('hidden');
                    actionButtons.classList.add('hidden');
                    photoActionButtons.classList.add('hidden');
                    newPhotoFile = null;
                    profileImg.src = originalPhotoUrl;
                    fileInput.value = '';
                }
            }

            // Event Listeners
            editButton.addEventListener('click', function() {
                setFormEditable(true);
            });

            provinsiDropdown.addEventListener('change', async function() {
                const provinsiId = this.options[this.selectedIndex].dataset.id;

                if (provinsiId) {
                    try {
                        const regencies = await fetchWithCache(
                            `/api-wilayah/regencies/${provinsiId}`,
                            `regencies_${provinsiId}`
                        );

                        populateDropdown(kabupatenDropdown, regencies, '', 'Pilih Kabupaten');
                    } catch (error) {
                        console.error('Error loading regencies:', error);
                    }
                } else {
                    kabupatenDropdown.innerHTML = '<option value="">Pilih Kabupaten</option>';
                    kabupatenDropdown.disabled = true;
                }

                kecamatanDropdown.innerHTML = '<option value="">Pilih Kecamatan</option>';
                kecamatanDropdown.disabled = true;
                desaDropdown.innerHTML = '<option value="">Pilih Desa</option>';
                desaDropdown.disabled = true;
            });

            kabupatenDropdown.addEventListener('change', async function() {
                const kabupatenId = this.options[this.selectedIndex].dataset.id;

                if (kabupatenId) {
                    try {
                        const districts = await fetchWithCache(
                            `/api-wilayah/districts/${kabupatenId}`,
                            `districts_${kabupatenId}`
                        );

                        populateDropdown(kecamatanDropdown, districts, '', 'Pilih Kecamatan');
                    } catch (error) {
                        console.error('Error loading districts:', error);
                    }
                } else {
                    kecamatanDropdown.innerHTML = '<option value="">Pilih Kecamatan</option>';
                    kecamatanDropdown.disabled = true;
                }

                desaDropdown.innerHTML = '<option value="">Pilih Desa</option>';
                desaDropdown.disabled = true;
            });

            kecamatanDropdown.addEventListener('change', async function() {
                const kecamatanId = this.options[this.selectedIndex].dataset.id;

                if (kecamatanId) {
                    try {
                        const villages = await fetchWithCache(
                            `/api-wilayah/villages/${kecamatanId}`,
                            `villages_${kecamatanId}`
                        );

                        populateDropdown(desaDropdown, villages, '', 'Pilih Desa');
                    } catch (error) {
                        console.error('Error loading villages:', error);
                    }
                } else {
                    desaDropdown.innerHTML = '<option value="">Pilih Desa</option>';
                    desaDropdown.disabled = true;
                }
            });

            cancelButton.addEventListener('click', function() {
                form.reset();

                if (currentProvinsi) provinsiDropdown.value = currentProvinsi;
                if (currentKabupaten) kabupatenDropdown.value = currentKabupaten;
                if (currentKecamatan) kecamatanDropdown.value = currentKecamatan;
                if (currentDesa) desaDropdown.value = currentDesa;

                setFormEditable(false);
            });

            // Inisialisasi awal
            setFormEditable(false);
        });
    </script>

@endsection
