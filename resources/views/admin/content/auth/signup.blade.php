@extends('admin.layouts.default.main')

@section('title', 'Register')

@section('content')
    <div class="min-h-screen flex">
        <!-- Bagian Kiri (Form) -->
        <div class="w-1/2 flex flex-col justify-center px-12 relative">
            <!-- Logo -->
            <div class="absolute top-6 left-12 flex items-center">
                <img src="{{ Vite::asset('resources/img/areakerja.png') }}" alt="Logo"
                    class="h-8 justify-center flex items-center mt-2">
                <span class="text-lg font-bold text-orange-500 ml-2">areakerja.com</span>
            </div>

            <!-- Judul -->
            <h2 class="text-3xl font-bold text-center mb-6 text-gray-900">Buat Akun</h2>

            <!-- Social Login -->
            <div class="flex justify-center space-x-4 mb-6">
                <button class="w-10 h-10 rounded-full border flex items-center justify-center">
                    <svg class="w-6 h-6 " aria-hidden="true" xmlns="http://www.w3.org/2000/svg" width="24"
                        height="24" fill="currentColor" viewBox="0 0 24 24">
                        <path fill-rule="evenodd"
                            d="M12.037 21.998a10.313 10.313 0 0 1-7.168-3.049 9.888 9.888 0 0 1-2.868-7.118 9.947 9.947 0 0 1 3.064-6.949A10.37 10.37 0 0 1 12.212 2h.176a9.935 9.935 0 0 1 6.614 2.564L16.457 6.88a6.187 6.187 0 0 0-4.131-1.566 6.9 6.9 0 0 0-4.794 1.913 6.618 6.618 0 0 0-2.045 4.657 6.608 6.608 0 0 0 1.882 4.723 6.891 6.891 0 0 0 4.725 2.07h.143c1.41.072 2.8-.354 3.917-1.2a5.77 5.77 0 0 0 2.172-3.41l.043-.117H12.22v-3.41h9.678c.075.617.109 1.238.1 1.859-.099 5.741-4.017 9.6-9.746 9.6l-.215-.002Z"
                            clip-rule="evenodd" />
                    </svg>
                </button>
                <button class="w-10 h-10 rounded-full border flex items-center justify-center">
                    <svg class="w-6 h-6 " aria-hidden="true" xmlns="http://www.w3.org/2000/svg" width="24"
                        height="24" fill="currentColor" viewBox="0 0 24 24">
                        <path fill-rule="evenodd"
                            d="M13.135 6H15V3h-1.865a4.147 4.147 0 0 0-4.142 4.142V9H7v3h2v9.938h3V12h2.021l.592-3H12V6.591A.6.6 0 0 1 12.592 6h.543Z"
                            clip-rule="evenodd" />
                    </svg>
                </button>
                <button class="w-10 h-10 rounded-full border flex items-center justify-center">
                    <svg class="w-6 h-6 " aria-hidden="true" xmlns="http://www.w3.org/2000/svg" width="24"
                        height="24" fill="currentColor" viewBox="0 0 24 24">
                        <path fill-rule="evenodd"
                            d="M12.51 8.796v1.697a3.738 3.738 0 0 1 3.288-1.684c3.455 0 4.202 2.16 4.202 4.97V19.5h-3.2v-5.072c0-1.21-.244-2.766-2.128-2.766-1.827 0-2.139 1.317-2.139 2.676V19.5h-3.19V8.796h3.168ZM7.2 6.106a1.61 1.61 0 0 1-.988 1.483 1.595 1.595 0 0 1-1.743-.348A1.607 1.607 0 0 1 5.6 4.5a1.601 1.601 0 0 1 1.6 1.606Z"
                            clip-rule="evenodd" />
                        <path d="M7.2 8.809H4V19.5h3.2V8.809Z" />
                    </svg>
                </button>
            </div>

            <!-- Form -->
            <form action="#" method="POST" id="registerForm" class="space-y-4 w-full max-w-md mx-auto">
                @csrf
                @if ($errors->any())
                    <div class="bg-red-100 border border-red-400 text-red-700 px-4 py-3 rounded mb-4" role="alert">
                        <ul>
                            @foreach ($errors->all() as $error)
                                <li>{{ $error }}</li>
                            @endforeach
                        </ul>
                    </div>
                @endif

                <div>
                    <label class="block text-sm font-medium pb-2">Nama Pengguna</label>
                    <input type="text" name="name" placeholder="Nama Pengguna" value="{{ old('name') }}"
                        class="w-full border rounded-lg px-4 py-3 focus:ring-2 focus:ring-orange-500 @error('name') border-red-500 @enderror">
                    @error('name')
                        <p class="text-red-500 text-xs mt-1">{{ $message }}</p>
                    @enderror
                </div>

                {{-- Email --}}
                <div>
                    <label class="block text-sm font-medium pb-2">E-mail</label>
                    <input type="email" name="email" placeholder="E-mail" value="{{ old('email') }}"
                        class="w-full border rounded-lg px-4 py-3 focus:ring-2 focus:ring-orange-500 @error('email') border-red-500 @enderror">
                    @error('email')
                        <p class="text-red-500 text-xs mt-1">{{ $message }}</p>
                    @enderror
                </div>
                <div>
                    <label class="block text-sm font-medium pb-2">No. Tlp </label>
                    <input type="number" id="phone" name="no_tlp"  placeholder="No. Tlp " pattern="[0-9]{10,15}" maxlength="15"
                        value="{{ old('no_tlp') }}"
                        class="w-full border rounded-lg px-4 py-3 focus:ring-2 focus:ring-orange-500 @error('no_tlp') border-red-500 @enderror"
                        required>
                    @error('no_tlp')
                        <p class="text-red-500 text-xs mt-1">{{ $message }}</p>
                    @enderror

                </div>

                {{-- Password --}}
                <div class="relative w-full">
                    <label class="block text-sm font-medium pb-2">Kata Sandi</label>
                    <input type="password" name="password" id="password"
                        class="w-full border rounded-lg px-4 py-3 @error('password') border-red-500 @enderror"
                        placeholder="Kata Sandi">
                    @error('password')
                        <p class="text-red-500 text-xs mt-1">{{ $message }}</p>
                    @enderror

                    <!-- toggle eye -->
                    <span id="togglePassword" class="absolute right-3 top-3 cursor-pointer">
                        <!-- icon mata -->
                    </span>
                </div>

                {{-- Checkbox --}}
                <div class="flex items-center mt-5 mx-6 space-x-2">
                    <input type="checkbox" id="terms" name="terms"
                        class="h-4 w-4 text-orange-500 border-gray-400 rounded focus:ring-orange-500">
                    <label for="terms" class="text-sm">
                        Saya menyetujui <a href="#" class="text-orange-600 font-medium">Syarat dan Ketentuan</a> yang
                        berlaku
                    </label>
                </div>
                @error('terms')
                    <p class="text-red-500 text-xs mt-1">{{ $message }}</p>
                @enderror

                {{-- Tombol Daftar --}}
                <div class="flex justify-center">
                    <button type="submit"
                        class="w-52 bg-orange-500 text-white py-3 mt-6 rounded-full font-bold hover:bg-orange-600 transition">
                        Daftar
                    </button>
                </div>
            </form>
        </div>

        <!-- Bagian Kanan (Info) -->
        <div class="w-1/2 relative hidden md:flex items-center justify-center bg-cover bg-center"
            style="background-image: url({{ Vite::asset('resources/img/kerja.jpg') }})">
            <div class="absolute inset-0 bg-black/50"></div>
            <div class="relative z-10 text-center text-white px-32">
                <h2 class="text-5xl font-bold mb-9">Hallo, Pekerja</h2>
                <p class="mb-9 text-xl">untuk tetap terhubung dengan kami, silakan masuk dengan informasi pribadi Anda</p>
                <a href="{{ route('login') }}"
                    class="px-8 py-2 border border-white rounded-full hover:bg-white hover:text-black transition">
                    MASUK
                </a>
            </div>
        </div>
    </div>

    <!-- overay berhasil buat -->
    <div id="successModal" class="fixed inset-0 z-50 hidden items-center justify-center bg-black/50">
        <div class="bg-white rounded-2xl shadow-lg p-8 w-[600px] text-center relative">
            <h2 class="text-lg font-bold mb-2">Selamat! Akun anda berhasil dibuat.</h2>
            <p class="text-gray-600 text-sm mb-6 ">
                Setelah ini anda hanya perlu login untuk terhubung dengan areakerja
            </p>
            <img src="{{ Vite::asset('resources/img/selamat.png') }}" alt="success" class="mx-auto w-[20rem] mb-6">
            <a href="{{ Route('login') }}">
                <button id="confirmRegister"  class="bg-orange-500 text-white px-6 py-2 rounded-full">Masuk</button>
            </a>
        </div>
    </div>

    <script>
        const form = document.getElementById("registerForm");
        const modal = document.getElementById("successModal");
        const confirmBtn = document.getElementById("confirmRegister");

        let formDataCache = null;

        successModal.classList.add("flex");

        // ketika submit, cegah langsung ke server
        form.addEventListener("submit", function(e) {
            e.preventDefault();
            formDataCache = new FormData(form); // simpan sementara
            modal.classList.remove("hidden"); // tampilkan overlay
        });

        // ketika klik "Masuk" → kirim data ke server baru disimpan
        confirmBtn.addEventListener("click", function() {
            fetch("/register", {
                    method: "POST",
                    body: formDataCache,
                })
                .then(res => {
                    if (res.ok) {
                        window.location.href = "/login"; // redirect setelah sukses
                    }
                })
                .catch(err => console.error(err));
        });
    </script>




    <script>
        const togglePassword = document.getElementById("togglePassword");
        const passwordInput = document.getElementById("password");
        const eyeOpen = document.getElementById("eyeOpen");
        const eyeSlash = document.getElementById("eyeSlash");

        togglePassword.addEventListener("click", () => {
            const type = passwordInput.type === "password" ? "text" : "password";
            passwordInput.type = type;

            // toggle svg
            eyeOpen.classList.toggle("hidden");
            eyeSlash.classList.toggle("hidden");
        });
    </script>

    <script>
        const tabPelamar = document.getElementById("tabPelamar");
        const tabPerusahaan = document.getElementById("tabPerusahaan");
        const indicator = document.getElementById("indicator");
        const roleInput = document.getElementById("role");

        function moveIndicator(tab) {
            const rect = tab.getBoundingClientRect(); // ambil ukuran & posisi
            const parentRect = tab.parentElement.getBoundingClientRect();

            // geser indicator sesuai posisi button
            indicator.style.width = rect.width + "px";
            indicator.style.left = (rect.left - parentRect.left) + "px";
        }

        // default aktif di Pelamar
        moveIndicator(tabPelamar);

        tabPelamar.addEventListener("click", () => {
            moveIndicator(tabPelamar);
            roleInput.value = "pelamar";
            tabPelamar.classList.add("text-white");
            tabPelamar.classList.remove("text-gray-600");
            tabPerusahaan.classList.remove("text-white");
            tabPerusahaan.classList.add("text-gray-600");
        });

        tabPerusahaan.addEventListener("click", () => {
            moveIndicator(tabPerusahaan);
            roleInput.value = "perusahaan";
            tabPerusahaan.classList.add("text-white");
            tabPerusahaan.classList.remove("text-gray-600");
            tabPelamar.classList.remove("text-white");
            tabPelamar.classList.add("text-gray-600");
        });
    </script>
@endsection
