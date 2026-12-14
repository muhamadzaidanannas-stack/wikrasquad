@extends('layouts.app')

@push('style')
    <style>
        @import url('https://fonts.googleapis.com/css2?family=K2D:wght@700&family=Poppins:wght@400;500;600;700&display=swap');

        .font-k2d {
            font-family: 'K2D', sans-serif;
        }

        .font-poppins {
            font-family: 'Poppins', sans-serif;
        }

        /* Efek Shadow Teks */
        .text-shadow-custom-1 {
            text-shadow: 0px 4px 10px rgba(0, 0, 0, 0.25);
        }

        .text-shadow-custom-2 {
            text-shadow: 0px 4px 4px rgba(0, 0, 0, 0.25);
        }

        /* 1. Background Luar (Full Layar 100vw x 100vh) */
        .outer-frame {
            width: 100%;
            height: 100%;
            background-image: linear-gradient(rgba(255, 255, 255, 0.472), rgba(255, 255, 255, 0.472)), url("{{ asset('images/background.jpg') }}");
            background-size: cover;
            background-position: center;
            display: flex;
            align-items: center;
            justify-content: center;
            margin: auto;
            box-shadow: 0 10px 30px rgba(0, 0, 0, 0.5);
        }

        /* 2. Persegi Panjang Putih */
        .inner-white-frame {
            width: 96%;
            height: 94%;
            background-color: #ffffff;
            border-radius: 35px;
            padding: 15px;
            display: flex;
            align-items: center;
            justify-content: center;
        }

        /* 3. Background Utama / Dalam */
        .hero-field-bg {
            width: 100%;
            height: 100%;
            background-image: url("{{ asset('images/background.jpg') }}");
            background-size: cover;
            background-position: center;
            border-radius: 25px;
            display: flex;
            align-items: center;
            justify-content: space-between;
            padding: 40px 60px;
            position: relative;
        }

        /* Kustomisasi Card Form: Padat & Proporsional seperti Kejar.id */
        .custom-form-card {
            width: 420px;
            height: auto;
            border-radius: 12px;
            background: #ffffff;
            padding: 36px 36px 32px 36px;
            box-shadow: 0 12px 32px rgba(0, 0, 0, 0.18);
        }

        .custom-input {
            background-color: #F8F9FA !important;
            border: 1px solid #E2E8F0 !important;
            border-radius: 8px !important;
            padding: 10px 14px !important;
            font-size: 14px !important;
            font-weight: 400 !important;
            color: #1E293B !important;
        }

        .custom-input:focus {
            background-color: #FFFFFF !important;
            border-color: #94A3B8 !important;
            box-shadow: 0 0 0 3px rgba(148, 163, 184, 0.15) !important;
        }

        .custom-input-password {
            border-right: none !important;
            border-radius: 8px 0 0 8px !important;
        }

        .custom-eye-btn {
            background-color: #F8F9FA !important;
            border: 1px solid #E2E8F0 !important;
            border-left: none !important;
            border-radius: 0 8px 8px 0 !important;
            padding: 0 14px !important;
            cursor: pointer;
        }
    </style>
@endpush

@section('content')
    <div class="container-fluid vh-100 d-flex align-items-center justify-content-center p-2">

        <!-- Lapisan 1: Background Luar -->
        <div class="outer-frame">

            <!-- Lapisan 2: Persegi Panjang Putih -->
            <div class="inner-white-frame">

                <!-- Lapisan 3: Background Utama -->
                <div class="hero-field-bg font-poppins">

                    <!-- BAGIAN KIRI: Teks & Logo -->
                    <div class="text-white d-flex flex-column justify-content-between h-100" style="max-width: 650px;">
                        <div>
                            <img src="{{ asset('images/logo-bola.jpeg') }}" alt="Logo WikraSquad"
                                class="rounded-circle border border-2 border-white shadow" width="80" height="80">
                        </div>

                        <div class="my-auto">
                            <h1 class="font-k2d fw-bold text-shadow-custom-1 mb-4"
                                style="font-size: 46px; line-height: 1.2;">
                                Selamat Datang <br>di WikraSquad
                            </h1>
                            <h3 class="font-poppins fw-bold text-shadow-custom-2 text-light mb-3" style="font-size: 32px;">
                                Sistem Informasi Manajemen Tim
                            </h3>
                            <p class="font-poppins fw-medium text-light m-0"
                                style="font-size: 26px; color: #D9D9D9 !important; line-height: 1.3;">
                                Satu platform digital untuk rekap kehadiran latihan dan transparansi uang kas WikraSquad.
                            </p>
                        </div>
                    </div>

                    <!-- BAGIAN KANAN: Form Login -->
                    <div class="custom-form-card">

                        <h4 class="text-center fw-bold mb-4 font-poppins text-dark" style="font-size: 19px;">
                            Masuk untuk memulai WikraSquad
                        </h4>

                        @if (session('success'))
                            <div class="alert alert-success py-2 small mb-3">{{ session('success') }}</div>
                        @endif
                        @if (session('error'))
                            <div class="alert alert-danger py-2 small mb-3">{{ session('error') }}</div>
                        @endif

                        <form action="{{ route('login.store') }}" method="POST">
                            @csrf

                            <!-- Username -->
                            <div class="mb-3">
                                <label class="form-label text-dark mb-1"
                                    style="font-weight: 600; font-size: 13.5px;">Username</label>
                                <input type="text" name="username" class="form-control custom-input"
                                    placeholder="Ketik username" required>
                            </div>

                            <!-- Password -->
                            <div class="mb-4">
                                <label class="form-label text-dark mb-1"
                                    style="font-weight: 600; font-size: 13.5px;">Password</label>
                                <div class="input-group">
                                    <input type="password" name="password" id="passwordInput"
                                        class="form-control custom-input custom-input-password"
                                        placeholder="Ketik password" required>
                                    <span class="input-group-text custom-eye-btn text-muted" onclick="togglePassword()">
                                        <i class="fa-regular fa-eye-slash" id="eyeIcon"></i>
                                    </span>
                                </div>
                            </div>

                            <!-- Tombol Masuk -->
                            <div class="d-grid mt-2">
                                <button type="submit" class="btn text-white fw-semibold"
                                    style="background-color: #000000; border-radius: 8px; padding: 11px; font-size: 14px; letter-spacing: 0.5px;">
                                    MASUK
                                </button>
                            </div>
                        </form>

                        <p class="text-center text-muted mt-3 mb-0" style="font-size: 12.5px;">
                            Untuk bantuan, hubungi CS WikraSquad <a href="#"
                                class="text-primary text-decoration-none">di sini</a>.
                        </p>
                    </div>

                </div>
            </div>
        </div>
    </div>
@endsection

@push('script')
    <script>
        function togglePassword() {
            const passwordInput = document.getElementById('passwordInput');
            const eyeIcon = document.getElementById('eyeIcon');
            if (passwordInput.type === 'password') {
                passwordInput.type = 'text';
                eyeIcon.classList.remove('fa-eye-slash');
                eyeIcon.classList.add('fa-eye');
            } else {
                passwordInput.type = 'password';
                eyeIcon.classList.remove('fa-eye');
                eyeIcon.classList.add('fa-eye-slash');
            }
        }
    </script>
@endpush
