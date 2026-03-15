<!DOCTYPE html>
<html lang="en" dir="ltr" data-nav-layout="vertical" data-vertical-style="overlay" class="light"
    data-header-styles="light" data-menu-styles="light" data-toggled="close">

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
<body>
    <form method="POST" action="{{ route('register') }}">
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
                        <p class="h5 font-semibold mb-2 text-center !text-defaulttextcolor dark:!text-defaulttextcolor/85">Sign Up</p>
                        <p class="mb-4 text-[#8c9097] opacity-[0.7] font-normal text-center">Welcome & Join us by
                            creating a free account !</p>
                        <div class="grid grid-cols-12 gap-y-4">
                            <div class="xl:col-span-12 col-span-12">
                                <label for="name" class="form-label text-default">Name</label>
                                <input type="text" class="form-control form-control-lg w-full !rounded-md"
                                    id="signup-firstname" placeholder="name" name="name">
                            </div>
                            <div class="xl:col-span-12 col-span-12">
                                <label for="email" class="form-label text-default">Email</label>
                                <input type="email" class="form-control form-control-lg w-full !rounded-md"
                                    id="signup-email" placeholder="email" name="email">
                            </div>
                            <div class="xl:col-span-12 col-span-12">
                                <label for="signup-password" class="form-label text-default">Password</label>
                                <div class="input-group">
                                    <input type="password"
                                        class="form-control form-control-lg !rounded-tl-sm !rounded-bl-sm rtl:!rounded-tl-none rtl:!rounded-bl-none  rtl:!rounded-tr-sm rtl:!rounded-br-sm"
                                        id="signup-password" placeholder="password" name="password">
                                    <button class="ti-btn ti-btn-light !mb-0 !rounded-tr-sm !rounded-br-sm rtl:!rounded-tr-none rtl:!rounded-br-none  rtl:!rounded-tl-sm rtl:!rounded-bl-sm"
                                        onclick="createpassword('signup-password',this)" type="button"
                                        id="button-addon2"><i class="ri-eye-off-line align-middle"></i></button>
                                </div>
                            </div>
                            <div class="xl:col-span-12 col-span-12 ">
                                <label for="signup-confirmpassword" class="form-label text-default">Confirm
                                    Password</label>
                                <div class="input-group">
                                    <input type="password"
                                        class="form-control form-control-lg !rounded-tl-sm !rounded-bl-sm rtl:!rounded-tl-none rtl:!rounded-bl-none  rtl:!rounded-tr-sm rtl:!rounded-br-sm"
                                        id="signup-confirmpassword" placeholder="confirm password" name="password_confirmation">
                                    <button class="ti-btn ti-btn-light !mb-0 !rounded-tr-sm !rounded-br-sm rtl:!rounded-tr-none rtl:!rounded-br-none  rtl:!rounded-tl-sm rtl:!rounded-bl-sm"
                                        onclick="createpassword('signup-confirmpassword',this)" type="button"
                                        id="button-addon21"><i class="ri-eye-off-line align-middle"></i></button>
                                </div>
                                @error('password_confirmation')
                                    <span class="text-red-500 text-sm mt-1 block">{{ $message }}</span>
                                @enderror
                                
                                <div class="mt-4">
                                    <div class="form-check flex items-center gap-2">
                                        <input class="form-check-input me-1" type="checkbox" value="" id="defaultCheck1">
                                        <label class="form-check-label text-[#8c9097] font-normal block" for="defaultCheck1">
                                            By creating a account you agree to our <a href="terms.html"
                                            class="text-success"><u>Terms & Conditions</u></a> and <a
                                            class="text-success"><u>Privacy Policy</u></a>
                                        </label>
                                    </div>
                                </div>
                            </div>
                            <div class="xl:col-span-12 col-span-12 grid">
                                <button type="submit" class="ti-btn ti-btn-lg bg-primary text-white !font-medium dark:border-defaultborder/10">Create
                                    Account</button>
                            </div>
                        </div>
                        <div class="text-center">
                            <p class="text-[0.75rem] text-[#8c9097] mt-4">Already have an account? <a
                                    href="{{ route('login') }}" class="text-primary">Sign In</a></p>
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
    
    <!-- Show Password JS -->
    <script src="{{ asset("backend/assets/js/show-password.js") }}"></script>
</body>