@extends('admin.layouts.default.main')
@section('title', 'Login')
@section('content')
    <div class="min-h-screen flex">
        <!-- Bagian kiri (Info) -->
        <div class="w-1/2 relative hidden md:flex items-center justify-center bg-cover bg-center"
            style="background-image: url({{ Vite::asset('resources/img/kerja.jpg') }})">
            <div class="absolute inset-0 bg-black/50"></div>
            <div class="relative z-10 text-center text-white px-32">
            <h2 class="text-5xl font-bold mb-9">Hallo, Pekerja</h2>
                <p class="mb-9 text-xl">untuk tetap terhubung dengan kami, silakan masuk dengan informasi pribadi Anda</p>
                <a href="{{ route('sign-up') }}"
                    class="px-8 py-2 border border-white rounded-full hover:bg-white hover:text-black transition">
                    DAFTAR
                </a>
            </div>
        </div>
        <!-- Bagian kanan (Form) -->
        <div class="w-1/2 flex flex-col justify-center px-12">
            <!-- Logo -->
            <div class="absolute top-6 left-12 flex items-center">
                <img src="{{ Vite::asset('resources/img/logo.png') }}" alt="Logo"
                    class="h-8 justify-center flex items-center ">
                <span class="text-lg font-bold text-white ml-2">areakerja.com</span>
            </div>


            <!-- Judul -->
            <h2 class="text-2xl font-semibold text-center mb-6 text-gray-900">Masuk</h2>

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

            <p class="text-center text-sm text-gray-500 mb-6">gunakan email Anda untuk pendaftaran</p>

            <!-- Form -->
            <form action="{{ route('login.aksi') }}" method="POST" class="space-y-4 w-full max-w-md mx-auto">
                @csrf
                <div>
                    <label class="block text-sm font-medium pb-2">Nama Pengguna</label>
                    <input type="text" name="name" placeholder="Nama Pengguna"
                        class="w-full border rounded-lg px-4 py-3" value="">
                    @error('name')
                        <p class="text-red-500 text-xs mt-1">{{ $message }}</p>
                    @enderror
                </div>

                <div class="relative w-full">
                    <input type="password" name="password" id="password" class="w-full border rounded-lg px-4 py-3"
                        placeholder="Password">
                    @error('password')
                        <p class="text-red-500 text-xs mt-1">{{ $message }}</p>
                    @enderror
                    <span id="togglePassword" class="absolute right-3 top-3 cursor-pointer">
                        <svg id="eyeSlash" class="w-6 h-6 text-gray-400 mt-0.5" aria-hidden="true"
                            xmlns="http://www.w3.org/2000/svg" width="24" height="24" fill="none"
                            viewBox="0 0 24 24">
                            <path stroke="currentColor" stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                d="M3.933 13.909A4.357 4.357 0 0 1 3 12c0-1 4-6 9-6m7.6 3.8A5.068 5.068 0 0 1 21 12c0 1-3 6-9 6-.314 0-.62-.014-.918-.04M5 19 19 5m-4 7a3 3 0 1 1-6 0 3 3 0 0 1 6 0Z" />
                        </svg>
                        <svg id="eyeOpen" class="w-6 h-6 text-gray-400 mt-0.5 hidden" aria-hidden="true"
                            xmlns="http://www.w3.org/2000/svg" width="24" height="24" fill="none"
                            viewBox="0 0 24 24">
                            <path stroke="currentColor" stroke-width="2"
                                d="M21 12c0 1.2-4.03 6-9 6s-9-4.8-9-6c0-1.2 4.03-6 9-6s9 4.8 9 6Z" />
                            <path stroke="currentColor" stroke-width="2" d="M15 12a3 3 0 1 1-6 0 3 3 0 0 1 6 0Z" />
                        </svg>
                    </span>
                </div>

                <!-- Checkbox & Lupa Password -->
                <div class="flex items-center justify-between text-sm">
                    <div class="flex items-center space-x-2">
                        <input type="checkbox" id="remember"
                            class="h-4 w-4 border border-gray-400 rounded-md text-orange-500 focus:ring-orange-500 checked:bg-orange-500">
                        <label for="remember">Ingat saya</label>
                    </div>
                    <a href="{{ url('forget-password') }}" class="text-orange-500 hover:underline">Lupa kata sandi</a>
                </div>

                <!-- Tombol Masuk -->
                <button type="submit"
                    class="w-full bg-orange-500 text-white py-3 mt-4 rounded-full font-bold hover:bg-orange-600 transition">
                    MASUK
                </button>
            </form>

            <!-- Footer -->
            <p class="text-center text-sm mt-6">
                Tidak Memiliki Akun? <a href="{{ Route('sign-up') }}"
                    class="text-orange-500 font-medium hover:underline">Daftar Sekarang</a>
            </p>
        </div>
    </div>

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
@endsection
