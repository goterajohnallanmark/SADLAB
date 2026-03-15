<!DOCTYPE html>
<html lang="en" dir="ltr" data-nav-layout="vertical" data-vertical-style="overlay" class="light" data-header-styles="light" data-menu-styles="light" data-toggled="close">

<head>

    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title> Valex - Bootstrap 5 Premium Admin & Dashboard Template </title>
    <meta name="Description" content="Bootstrap Responsive Admin Web Dashboard HTML5 Template">
    <meta name="Author" content="Spruko Technologies Private Limited">
    <!-- Favicon -->
    <link rel="icon" href="{{ asset("backend/assets/images/brand-logos/favicon.ico") }}" type="image/x-icon">

    <!-- Main Theme Js -->
    <script src="{{ asset("backend/assets/js/authentication-main.js") }}"></script>
  
    <!-- Style Css -->
    <link rel="stylesheet" href="{{ asset("backend/assets/css/style.css") }}">
  
    <!-- Simplebar Css -->
    <link id="style" href="{{ asset("backend/assets/libs/simplebar/simplebar.min.css") }}" rel="stylesheet">
  
    <!-- Color Picker Css -->
    <link rel="stylesheet" href="{{ asset("backend/assets/libs/@simonwep/pickr/themes/nano.min.css") }}">
  
    <!-- Swiper Css -->
    <link rel="stylesheet" href="{{ asset("backend/assets/libs/simplebar/simplebar.min.css") }}">


</head>
<body class="bg-white dark:!bg-bodybg">

<!-- Session Status -->
<x-auth-session-status class="mb-4" :status="session('status')" />

<form method="POST" action="{{ route('login') }}">
    @csrf
    <div class="container">
        <div class="grid grid-cols-12 authentication authentication-basic items-center h-full text-defaultsize text-defaulttextcolor">
            <div class="xxl:col-span-4 xl:col-span-4 lg:col-span-4 md:col-span-3 sm:col-span-2"></div>
            <div class="xxl:col-span-4 xl:col-span-4 lg:col-span-4 md:col-span-6 sm:col-span-8 col-span-12">
                <div class="my-[2.5rem] flex justify-center">
                    <a href="index.html">
                        <img src="../assets/images/brand-logos/desktop-logo.png" alt="logo" class="desktop-logo">
                        <img src="../assets/images/brand-logos/desktop-dark.png" alt="logo" class="desktop-dark">
                    </a>
                </div>
                <div class="box">
                    <div class="box-body !p-[3rem]">
                        <p class="h5 font-semibold mb-2 text-center !text-defaulttextcolor dark:!text-defaulttextcolor/85">Sign In</p>

                        @if ($errors->any())
                            <div class="mb-4 p-3 rounded bg-red-100 text-red-700">
                                {{ $errors->first() }}
                            </div>
                        @endif

                        <div class="grid grid-cols-12 gap-y-4">
                            <div class="xl:col-span-12 col-span-12">
                                <label for="email" class="form-label text-default">Email</label>
                                <input
                                    type="email"
                                    class="form-control form-control-lg w-full !rounded-md"
                                    id="email"
                                    placeholder="Email"
                                    name="email"
                                    value="{{ old('email') }}"
                                    required
                                    autofocus
                                    autocomplete="username"
                                >
                                @error('email')
                                    <p class="text-danger mt-1">{{ $message }}</p>
                                @enderror
                            </div>

                            <div class="xl:col-span-12 col-span-12">
                                <label for="password" class="form-label text-default block">Password</label>
                                <div class="input-group">
                                    <input
                                        type="password"
                                        class="form-control form-control-lg !rounded-tl-md !rounded-bl-md"
                                        id="password"
                                        placeholder="Password"
                                        name="password"
                                        required
                                        autocomplete="current-password"
                                    >
                                    <button class="ti-btn ti-btn-light !rounded-tl-none !rounded-bl-none !mb-0" type="button" onclick="createpassword('password',this)">
                                        <i class="ri-eye-off-line align-middle"></i>
                                    </button>
                                </div>
                                @error('password')
                                    <p class="text-danger mt-1">{{ $message }}</p>
                                @enderror

                                <div class="mt-2">
                                    <div class="form-check flex items-center gap-2">
                                        <input
                                            class="form-check-input"
                                            type="checkbox"
                                            name="remember"
                                            id="remember"
                                            {{ old('remember') ? 'checked' : '' }}
                                        >
                                        <label class="form-check-label text-[#8c9097] font-normal" for="remember">
                                            Remember me
                                        </label>
                                    </div>
                                </div>
                            </div>

                            <div class="xl:col-span-12 col-span-12 grid">
                                <button type="submit" class="ti-btn ti-btn-lg bg-primary !border-0 text-white !font-medium">
                                    Log in
                                </button>
                            </div>
                        </div>
                        <div class="text-center">
                            <p class="text-[0.75rem] text-[#8c9097] mt-4">Dont have an account? <a href="{{ route('register') }}" class="text-primary">Sign Up</a></p>
                        </div>
                        <div class="text-center my-4 authentication-barrier">
                            <span>OR</span>
                        </div>
                        <div class="btn-list text-center">
                            <button class="ti-btn ti-btn-icon ti-btn-light me-[0.365rem]">
                                <i class="ri-facebook-line font-bold text-dark opacity-[0.7]"></i>
                            </button>
                            <button class="ti-btn ti-btn-icon ti-btn-light me-[0.365rem]">
                                <i class="ri-google-line font-bold text-dark opacity-[0.7]"></i>
                            </button>
                            <button class="ti-btn ti-btn-icon ti-btn-light">
                                <i class="ri-twitter-x-line font-bold text-dark opacity-[0.7]"></i>
                            </button>
                        </div>
                    </div>
                </div>
            </div>
            <div class="xxl:col-span-4 xl:col-span-4 lg:col-span-4 md:col-span-3 sm:col-span-2"></div>
        </div>
    </div>
</form>

<!-- ...existing code... -->

<!-- Show Password JS -->
<script src="{{ asset("backend/assets/js/show-password.js") }}"></script>
</body>

</html>