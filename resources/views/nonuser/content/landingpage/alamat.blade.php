@extends('nonuser.layouts.default.dashboard')
@section('content')
    <div class="pt-36 pb-8  px-32" style="font-family: 'Poppins', sans-serif;">
        <p class="font-medium text-xl">Profile Akun</p>

        <!-- Form untuk update foto saja -->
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
                            <p class="ml-2 text-lg text-white">Simpan Foto</p>
                        </button>
                    </div>
                </div>
            </div>
        </form>

        <div class="mx-16 my-10 ">
            <p class="text-xl font-medium">Alamat </p>
            <form id="alamat-form" action="{{ route('profile.nonuser.update.alamat') }}" method="POST" class="mb-4 mt-10">
                @csrf
                @method('PUT')
                <div class="border border-orange-500 rounded-lg w-full mt-1"></div>
                <p class="mt-6 text-base font-medium">Label Alamat</p>
                <input type="text" id="alamat" name="alamat"
                    class="placeholder:text-gray-500 mt-2 bg-gray-50 border border-gray-300 text-gray-900 text-md rounded-lg  block w-full p-2."
                    placeholder="Label Alamat" value="{{ old('alamat', $user->alamat) }}">
                <p class="mt-6 text-base font-medium">Alamat lengkap</p>
                <input type="text" id="alamatlengkap" name="alamatlengkap"
                    class="placeholder:text-gray-500 mt-2 bg-gray-50 border border-gray-300 text-gray-900 text-md rounded-lg  block w-full p-2."
                    placeholder="Alamat Lengkap" value="{{ old('alamatlengkap', $user->alamatlengkap) }}">
                <p class="mt-6 text-base font-medium">Provinsi</p>
                <select id="provinsi" name="provinsi"
                    class="bg-gray-50 border border-gray-300 text-gray-900 text-md rounded-lg focus:ring-blue-500 focus:border-blue-500 block w-full p-2.5 ">
                    <option value="" selected disabled hidden>Pilih Provinsi</option>
                </select>
                <p class="mt-6 text-base font-medium">Kota</p>
                <select id="kabupaten" name="kabupaten"
                    class="bg-gray-50 border border-gray-300 text-gray-900 text-md rounded-lg focus:ring-blue-500 focus:border-blue-500 block w-full p-2.5 "
                    disabled>
                    <option value="" selected disabled hidden>Pilih Kota</option>
                </select>
                <p class="mt-6 text-base font-medium">Kecamatan</p>
                <select id="kecamatan" name="kecamatan"
                    class="bg-gray-50 border border-gray-300 text-gray-900 text-md rounded-lg focus:ring-blue-500 focus:border-blue-500 block w-full p-2.5 "
                    disabled>
                    <option value="" selected disabled hidden >Pilih Kecamatan</option>
                </select>
                <p class="mt-6 text-base font-medium">Detail Alamat</p>
                <input type="text" id="detailalamat" name="detailalamat"
                    class="placeholder:text-gray-500 mt-2 bg-gray-50 border border-gray-300 text-gray-900 text-md rounded-lg  block w-full p-2."
                    placeholder="Detail Alamat  (Cth: Blok/Unit)" value="{{ old('detailalamat', $user->detailalamat) }}">
                <p class="mt-6 text-base font-medium">Kode pos</p>
                <input type="text" id="kode_pos" name="kode_pos"
                    class="bg-gray-50 border border-gray-300 text-gray-900 text-md rounded-lg focus:ring-blue-500 focus:border-blue-500 block w-full p-2.5 "
                    placeholder="0000" value="{{ old('kode_pos', $user->kode_pos) }}" required>
                <div class="w-full flex justify-center mt-6">
                    <button type="submit"
                        class="bg-orange-500 rounded-lg px-8 py-3 text-white text-md font-medium">Simpan Alamat</button>
                </div>
            </form>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/axios/dist/axios.min.js"></script>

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

        // Script untuk wilayah Indonesia (tetap sama)
        document.addEventListener('DOMContentLoaded', function() {
            console.log('DOM loaded - Alamat page');

            const provinsiDropdown = document.getElementById('provinsi');
            const kabupatenDropdown = document.getElementById('kabupaten');
            const kecamatanDropdown = document.getElementById('kecamatan');

            const currentProvinsi = "{{ old('provinsi', $user->provinsi ?? '') }}";
            const currentKabupaten = "{{ old('kabupaten', $user->kabupaten ?? '') }}";
            const currentKecamatan = "{{ old('kecamatan', $user->kecamatan ?? '') }}";

            const wilayahCache = {
                provinces: null,
                regencies: {},
                districts: {}
            };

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

            function populateDropdown(dropdown, data, selectedValue, placeholder = 'Pilih...') {
                dropdown.innerHTML = '';

                const placeholderOption = document.createElement('option');
                placeholderOption.value = '';
                placeholderOption.textContent = placeholder;
                placeholderOption.disabled = true;
                placeholderOption.selected = true;

                let hasSelectedValue = false;
                if (selectedValue) {
                    data.forEach(item => {
                        if (item.name === selectedValue) {
                            hasSelectedValue = true;
                        }
                    });
                }
                if (hasSelectedValue) {
                    placeholderOption.selected = false;
                }

                dropdown.appendChild(placeholderOption);

                data.sort((a, b) => a.name.localeCompare(b.name));

                data.forEach(item => {
                    const option = document.createElement('option');
                    option.value = item.name;
                    option.dataset.id = item.id;
                    option.textContent = item.name;

                    if (item.name === selectedValue) {
                        option.selected = true;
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
                            populateDropdown(kabupatenDropdown, regencies, currentKabupaten,
                                'Pilih Kota/Kabupaten');

                            if (currentKabupaten) {
                                const kabupatenId = findIdByName(regencies, currentKabupaten);
                                if (kabupatenId) {
                                    const districts = await fetchWithCache(
                                        `/api-wilayah/districts/${kabupatenId}`,
                                        `districts_${kabupatenId}`
                                    );
                                    populateDropdown(kecamatanDropdown, districts, currentKecamatan,
                                        'Pilih Kecamatan');
                                }
                            }
                        }
                    }
                } catch (error) {
                    console.error('Error loading wilayah data:', error);
                    alert('Gagal memuat data wilayah. Silakan coba lagi.');
                }
            }

            provinsiDropdown.addEventListener('change', async function() {
                const provinsiId = this.options[this.selectedIndex].dataset.id;

                kabupatenDropdown.innerHTML = '<option value="">Pilih Kota/Kabupaten</option>';
                kabupatenDropdown.disabled = true;
                kecamatanDropdown.innerHTML = '<option value="">Pilih Kecamatan</option>';
                kecamatanDropdown.disabled = true;

                if (provinsiId) {
                    try {
                        const regencies = await fetchWithCache(
                            `/api-wilayah/regencies/${provinsiId}`,
                            `regencies_${provinsiId}`
                        );
                        populateDropdown(kabupatenDropdown, regencies, '', 'Pilih Kota/Kabupaten');
                    } catch (error) {
                        console.error('Error loading regencies:', error);
                        alert('Gagal memuat data Kabupaten.');
                    }
                }
            });

            kabupatenDropdown.addEventListener('change', async function() {
                const kabupatenId = this.options[this.selectedIndex].dataset.id;

                kecamatanDropdown.innerHTML = '<option value="">Pilih Kecamatan</option>';
                kecamatanDropdown.disabled = true;

                if (kabupatenId) {
                    try {
                        const districts = await fetchWithCache(
                            `/api-wilayah/districts/${kabupatenId}`,
                            `districts_${kabupatenId}`
                        );
                        populateDropdown(kecamatanDropdown, districts, '', 'Pilih Kecamatan');
                    } catch (error) {
                        console.error('Error loading districts:', error);
                        alert('Gagal memuat data Kecamatan.');
                    }
                }
            });

            loadWilayahData();
        });
    </script>
@endsection
