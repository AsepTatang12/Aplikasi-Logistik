<!DOCTYPE html>
<html lang="id">

<head>

    <meta charset="UTF-8">

    <meta
        name="viewport"
        content="width=device-width, initial-scale=1.0"
    >

    <title>
        Login - PT Tagamon Artha Selaras
    </title>


    <!-- =====================================================
         GOOGLE FONT
    ====================================================== -->

    <link
        rel="preconnect"
        href="https://fonts.googleapis.com"
    >

    <link
        rel="preconnect"
        href="https://fonts.gstatic.com"
        crossorigin
    >

    <link
        href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&display=swap"
        rel="stylesheet"
    >


    <style>

        /* =====================================================
           RESET
        ====================================================== */

        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }


        html,
        body {

            width: 100%;
            min-height: 100%;

        }


        body {

            font-family: 'Inter', sans-serif;

            min-height: 100vh;

            overflow: hidden;

            color: #ffffff;

            background: #111111;

        }


        button,
        input {

            font-family: inherit;

        }



        /* =====================================================
           MAIN PAGE
        ====================================================== */

        .page {

            position: relative;

            width: 100%;

            height: 100vh;

            min-height: 650px;

            display: flex;

            align-items: center;

            justify-content: center;

            overflow: hidden;

        }



        /* =====================================================
           BACKGROUND SLIDES
        ====================================================== */

        .background {

            position: absolute;

            inset: 0;

            width: 100%;

            height: 100%;

            overflow: hidden;

            z-index: 0;

        }


        .background-slide {

            position: absolute;

            inset: -2%;

            width: 104%;

            height: 104%;

            background-size: cover;

            background-position: center center;

            background-repeat: no-repeat;

            opacity: 0;

            transform: scale(1);

            transition:
                opacity 1.4s ease-in-out,
                transform 7s ease;

        }


        .background-slide.active {

            opacity: 1;

            transform: scale(1.07);

        }


        /* FOTO 1 */

        .background-slide.slide-1 {

            background-image:
                url('/images/login-bg-1.jpg');

        }


        /* FOTO 2 */

        .background-slide.slide-2 {

            background-image:
                url('/images/login-bg-2.jpg');

        }



        /* =====================================================
           DARK OVERLAY
        ====================================================== */

        .background-overlay {

            position: absolute;

            inset: 0;

            z-index: 1;

            background:

                linear-gradient(
                    180deg,
                    rgba(0, 0, 0, 0.22) 0%,
                    rgba(0, 0, 0, 0.35) 45%,
                    rgba(0, 0, 0, 0.62) 100%
                );

        }


        /* Tambahan blur sangat tipis */

        .background-overlay::after {

            content: "";

            position: absolute;

            inset: 0;

            background:

                radial-gradient(
                    circle at center,
                    rgba(255,255,255,0.04),
                    transparent 55%
                );

        }



        /* =====================================================
           RED LIGHT
        ====================================================== */

        .red-light {

            position: absolute;

            z-index: 1;

            width: 350px;

            height: 350px;

            border-radius: 50%;

            background:
                rgba(220, 20, 20, 0.12);

            filter: blur(100px);

            pointer-events: none;

        }


        .red-light.one {

            top: -180px;

            right: -100px;

        }


        .red-light.two {

            bottom: -200px;

            left: -120px;

        }



        /* =====================================================
           LOGIN CARD
        ====================================================== */

        .login-card {

            position: relative;

            z-index: 5;

            width: 100%;

            max-width: 500px;

            padding: 48px 52px 42px;

            border-radius: 24px;

            background:

                linear-gradient(
                    145deg,
                    rgba(255, 255, 255, 0.19),
                    rgba(255, 255, 255, 0.075)
                );

            border:

                1px solid
                rgba(255, 255, 255, 0.27);

            backdrop-filter: blur(24px);

            -webkit-backdrop-filter: blur(24px);

            box-shadow:

                0 25px 80px
                rgba(0, 0, 0, 0.38),

                inset 0 1px 0
                rgba(255, 255, 255, 0.17);

        }


        /* garis cahaya atas */

        .login-card::before {

            content: "";

            position: absolute;

            top: 0;

            left: 12%;

            right: 12%;

            height: 1px;

            background:

                linear-gradient(
                    90deg,
                    transparent,
                    rgba(255,255,255,0.65),
                    transparent
                );

        }



        /* =====================================================
           LOGO
        ====================================================== */

        .logo-wrapper {

            display: flex;

            align-items: center;

            justify-content: center;

            margin-bottom: 22px;

        }


        .logo-image {

            width: 92px;

            height: 92px;

            object-fit: contain;

            display: block;

            filter:

                drop-shadow(
                    0 6px 14px
                    rgba(0,0,0,0.22)
                );

        }



        /* =====================================================
           COMPANY NAME
        ====================================================== */

        .company-name {

            text-align: center;

            margin-top: -6px;

            margin-bottom: 27px;

            color:

                rgba(255,255,255,0.82);

            font-size: 10px;

            font-weight: 600;

            letter-spacing: 1.5px;

        }



        /* =====================================================
           TITLE
        ====================================================== */

        .login-heading {

            text-align: center;

            margin-bottom: 32px;

        }


        .login-title {

            color: #ffffff;

            font-size: 36px;

            line-height: 1.15;

            font-weight: 600;

            letter-spacing: -1.6px;

        }


        .login-title span {

            color: #ff3535;

        }


        .login-subtitle {

            max-width: 340px;

            margin:

                9px auto 0;

            color:

                rgba(255,255,255,0.67);

            font-size: 12px;

            line-height: 1.6;

        }



        /* =====================================================
           FORM
        ====================================================== */

        .form-group {

            margin-bottom: 20px;

        }


        .form-label {

            display: block;

            margin-bottom: 8px;

            color:

                rgba(255,255,255,0.84);

            font-size: 12px;

            font-weight: 500;

        }



        /* =====================================================
           INPUT
        ====================================================== */

        .input-wrapper {

            position: relative;

            width: 100%;

        }


        .form-input {

            width: 100%;

            height: 54px;

            padding:

                0 17px;

            border:

                1px solid
                rgba(255,255,255,0.23);

            border-radius: 11px;

            outline: none;

            background:

                rgba(0,0,0,0.12);

            color: #ffffff;

            font-size: 13px;

            transition:

                border-color .2s ease,

                background .2s ease,

                box-shadow .2s ease;

        }


        .form-input:hover {

            border-color:

                rgba(255,255,255,0.35);

        }


        .form-input:focus {

            border-color:

                rgba(255,60,60,0.9);

            background:

                rgba(0,0,0,0.17);

            box-shadow:

                0 0 0 3px
                rgba(255,30,30,0.10);

        }


        .form-input::placeholder {

            color:

                rgba(255,255,255,0.48);

        }



        /* =====================================================
           PASSWORD TOGGLE
        ====================================================== */

        .password-toggle {

            position: absolute;

            right: 8px;

            top: 50%;

            transform:
                translateY(-50%);

            width: 38px;

            height: 38px;

            display: flex;

            align-items: center;

            justify-content: center;

            border: none;

            border-radius: 8px;

            background: transparent;

            color:

                rgba(255,255,255,0.58);

            cursor: pointer;

            transition: .2s ease;

        }


        .password-toggle:hover {

            color: #ffffff;

            background:

                rgba(255,255,255,0.08);

        }



        /* =====================================================
           REMEMBER ME
        ====================================================== */

        .remember-container {

            display: flex;

            align-items: center;

            justify-content: space-between;

            margin-bottom: 23px;

        }


        .remember-left {

            display: flex;

            align-items: center;

            gap: 8px;

        }


        .remember-checkbox {

            appearance: none;

            -webkit-appearance: none;

            width: 16px;

            height: 16px;

            border:

                1px solid
                rgba(255,255,255,0.45);

            border-radius: 4px;

            background:

                rgba(255,255,255,0.05);

            cursor: pointer;

            position: relative;

        }


        .remember-checkbox:checked {

            background: #ed1111;

            border-color: #ed1111;

        }


        .remember-checkbox:checked::after {

            content: "✓";

            position: absolute;

            left: 50%;

            top: 50%;

            transform:
                translate(-50%, -55%);

            color: #ffffff;

            font-size: 10px;

            font-weight: 700;

        }


        .remember-label {

            color:

                rgba(255,255,255,0.65);

            font-size: 11px;

            cursor: pointer;

        }


        .forgot-password {

            color:

                rgba(255,255,255,0.65);

            font-size: 11px;

            text-decoration: none;

            transition: .2s ease;

        }


        .forgot-password:hover {

            color: #ffffff;

        }



        /* =====================================================
           LOGIN BUTTON
        ====================================================== */

        .login-button {

            width: 100%;

            height: 55px;

            border: none;

            border-radius: 11px;

            background: #ed1111;

            color: #ffffff;

            font-size: 13px;

            font-weight: 600;

            cursor: pointer;

            box-shadow:

                0 8px 22px
                rgba(237,17,17,0.25);

            transition:

                transform .2s ease,

                background .2s ease,

                box-shadow .2s ease;

        }


        .login-button:hover {

            background: #ff1b1b;

            transform:
                translateY(-1px);

            box-shadow:

                0 11px 28px
                rgba(237,17,17,0.32);

        }


        .login-button:active {

            transform:
                translateY(0);

        }



        /* =====================================================
           DIVIDER
        ====================================================== */

        .divider {

            display: flex;

            align-items: center;

            gap: 12px;

            margin: 24px 0;

            color:

                rgba(255,255,255,0.45);

            font-size: 10px;

        }


        .divider::before,
        .divider::after {

            content: "";

            flex: 1;

            height: 1px;

            background:

                rgba(255,255,255,0.15);

        }



        /* =====================================================
           GOOGLE BUTTON
        ====================================================== */

        .google-button {

            width: 100%;

            height: 51px;

            display: flex;

            align-items: center;

            justify-content: center;

            gap: 10px;

            border:

                1px solid
                rgba(255,255,255,0.23);

            border-radius: 11px;

            background:

                rgba(255,255,255,0.07);

            color:

                rgba(255,255,255,0.88);

            font-size: 12px;

            font-weight: 500;

            cursor: pointer;

            transition: .2s ease;

        }


        .google-button:hover {

            background:

                rgba(255,255,255,0.13);

            border-color:

                rgba(255,255,255,0.35);

        }


        .google-icon {

            width: 17px;

            height: 17px;

        }



        /* =====================================================
           FOOTER
        ====================================================== */

        .login-footer {

            margin-top: 25px;

            text-align: center;

            color:

                rgba(255,255,255,0.45);

            font-size: 9px;

            line-height: 1.7;

        }


        .login-footer strong {

            color:

                rgba(255,255,255,0.70);

            font-weight: 500;

        }



        /* =====================================================
           ERROR
        ====================================================== */

        .error-message {

            margin-top: 6px;

            color: #ff6b6b;

            font-size: 10px;

        }



        /* =====================================================
           SLIDE INDICATOR
        ====================================================== */

        .slide-indicator {

            position: absolute;

            z-index: 6;

            left: 50%;

            bottom: 24px;

            transform:
                translateX(-50%);

            display: flex;

            gap: 6px;

        }


        .indicator {

            width: 22px;

            height: 3px;

            border-radius: 20px;

            background:

                rgba(255,255,255,0.35);

            transition: .4s ease;

        }


        .indicator.active {

            width: 34px;

            background: #ed1111;

        }



        /* =====================================================
           LARGE MONITOR
        ====================================================== */

        @media (min-width: 1600px) {

            .login-card {

                max-width: 520px;

                padding:
                    52px 58px 45px;

            }


            .logo-image {

                width: 98px;

                height: 98px;

            }


            .login-title {

                font-size: 39px;

            }


            .form-input {

                height: 56px;

            }


            .login-button {

                height: 56px;

            }

        }



        /* =====================================================
           TABLET
        ====================================================== */

        @media (max-width: 800px) {

            .page {

                padding: 25px 18px;

            }


            .login-card {

                max-width: 470px;

                padding:
                    42px 40px 36px;

            }

        }



        /* =====================================================
           MOBILE
        ====================================================== */

        @media (max-width: 600px) {

            .page {

                padding:
                    20px 15px;

                min-height: 100vh;

            }


            .login-card {

                max-width: 100%;

                padding:
                    38px 25px 32px;

                border-radius: 21px;

                backdrop-filter: blur(18px);

                -webkit-backdrop-filter: blur(18px);

            }


            .logo-image {

                width: 82px;

                height: 82px;

            }


            .company-name {

                font-size: 9px;

                letter-spacing: 1.2px;

                margin-bottom: 23px;

            }


            .login-heading {

                margin-bottom: 27px;

            }


            .login-title {

                font-size: 30px;

                letter-spacing: -1px;

            }


            .login-subtitle {

                font-size: 11px;

            }


            .form-input {

                height: 53px;

            }


            .login-button {

                height: 53px;

            }


            .google-button {

                height: 50px;

            }


            .slide-indicator {

                bottom: 13px;

            }

        }



        /* =====================================================
           SMALL MOBILE
        ====================================================== */

        @media (max-width: 400px) {

            .page {

                padding:
                    15px 12px;

            }


            .login-card {

                padding:
                    32px 20px 28px;

            }


            .login-title {

                font-size: 27px;

            }


            .remember-label,
            .forgot-password {

                font-size: 10px;

            }

        }

    </style>

</head>



<body>


    <!-- =====================================================
         MAIN PAGE
    ====================================================== -->

    <main class="page">


        <!-- =================================================
             BACKGROUND
        ================================================== -->

        <div class="background">


            <!-- FOTO 1 -->

            <div
                class="background-slide slide-1 active"
            ></div>


            <!-- FOTO 2 -->

            <div
                class="background-slide slide-2"
            ></div>


        </div>



        <!-- =================================================
             OVERLAY
        ================================================== -->

        <div class="background-overlay"></div>


        <!-- RED LIGHT -->

        <div class="red-light one"></div>

        <div class="red-light two"></div>



        <!-- =================================================
             LOGIN CARD
        ================================================== -->

        <section class="login-card">


            <!-- =================================================
                 LOGO
            ================================================== -->

            <div class="logo-wrapper">

                <img
                    src="{{ asset('images/logo-tas.png') }}"
                    class="logo-image"
                    alt="PT Tagamon Artha Selaras"
                >

            </div>



            <!-- COMPANY NAME -->

            <div class="company-name">

                TAGAMON ARTHA SELARAS

            </div>



            <!-- =================================================
                 TITLE
            ================================================== -->

            <div class="login-heading">

                <h1 class="login-title">

                    Welcome <span>Back!</span>

                </h1>


                <p class="login-subtitle">

                    Login untuk mengakses
                    Sistem Informasi Logistik Material

                </p>

            </div>



            <!-- =================================================
                 FORM
            ================================================== -->

            <form
                method="POST"
                action="#"
            >

                @csrf



                <!-- EMAIL -->

                <div class="form-group">

                    <label
                        for="email"
                        class="form-label"
                    >
                        Email Address
                    </label>


                    <input
                        type="email"
                        id="email"
                        name="email"
                        class="form-input"
                        placeholder="Enter your email"
                        autocomplete="email"
                        value="{{ old('email') }}"
                        required
                    >


                    @error('email')

                        <div class="error-message">

                            {{ $message }}

                        </div>

                    @enderror

                </div>



                <!-- PASSWORD -->

                <div class="form-group">

                    <label
                        for="password"
                        class="form-label"
                    >
                        Password
                    </label>


                    <div class="input-wrapper">


                        <input
                            type="password"
                            id="password"
                            name="password"
                            class="form-input"
                            placeholder="Enter your password"
                            autocomplete="current-password"
                            required
                        >


                        <!-- EYE -->

                        <button
                            type="button"
                            class="password-toggle"
                            id="passwordToggle"
                            aria-label="Tampilkan password"
                        >

                            <svg
                                id="eyeIcon"
                                width="18"
                                height="18"
                                viewBox="0 0 24 24"
                                fill="none"
                                xmlns="http://www.w3.org/2000/svg"
                            >

                                <path
                                    d="M2 12C2 12 5.5 5 12 5C18.5 5 22 12 22 12C22 12 18.5 19 12 19C5.5 19 2 12 2 12Z"
                                    stroke="currentColor"
                                    stroke-width="1.7"
                                    stroke-linejoin="round"
                                />

                                <circle
                                    cx="12"
                                    cy="12"
                                    r="3"
                                    stroke="currentColor"
                                    stroke-width="1.7"
                                />

                            </svg>

                        </button>


                    </div>


                    @error('password')

                        <div class="error-message">

                            {{ $message }}

                        </div>

                    @enderror

                </div>



                <!-- =================================================
                     REMEMBER
                ================================================== -->

                <div class="remember-container">


                    <div class="remember-left">

                        <input
                            type="checkbox"
                            id="remember"
                            name="remember"
                            class="remember-checkbox"
                        >


                        <label
                            for="remember"
                            class="remember-label"
                        >

                            Remember me

                        </label>

                    </div>



                    <a
                        href="#"
                        class="forgot-password"
                    >

                        Forgot password?

                    </a>


                </div>



                <!-- =================================================
                     LOGIN
                ================================================== -->

                <button
                    type="submit"
                    class="login-button"
                >

                    Login

                </button>



                <!-- =================================================
                     DIVIDER
                ================================================== -->

                <div class="divider">

                    <span>Or</span>

                </div>



                <!-- =================================================
                     GOOGLE
                ================================================== -->

                <button
                    type="button"
                    class="google-button"
                >


                    <svg
                        class="google-icon"
                        viewBox="0 0 24 24"
                        xmlns="http://www.w3.org/2000/svg"
                    >

                        <path
                            fill="#4285F4"
                            d="M23.49 12.27c0-.79-.07-1.55-.2-2.27H12v4.3h6.44a5.5 5.5 0 0 1-2.39 3.61v3h3.87c2.27-2.09 3.57-5.17 3.57-8.64z"
                        />

                        <path
                            fill="#34A853"
                            d="M12 24c3.24 0 5.95-1.07 7.93-2.9l-3.87-3c-1.07.72-2.44 1.15-4.06 1.15-3.13 0-5.78-2.11-6.73-4.95H1.27v3.09A12 12 0 0 0 12 24z"
                        />

                        <path
                            fill="#FBBC05"
                            d="M5.27 14.3A7.2 7.2 0 0 1 4.9 12c0-.8.14-1.57.37-2.3V6.61H1.27A12 12 0 0 0 0 12c0 1.94.46 3.77 1.27 5.39l4-3.09z"
                        />

                        <path
                            fill="#EA4335"
                            d="M12 4.75c1.76 0 3.34.61 4.58 1.8l3.43-3.43C17.95 1.07 15.24 0 12 0A12 12 0 0 0 1.27 6.61l4 3.09C6.22 6.86 8.87 4.75 12 4.75z"
                        />

                    </svg>


                    <span>

                        Sign in with Google

                    </span>


                </button>


            </form>



            <!-- =================================================
                 FOOTER
            ================================================== -->

            <div class="login-footer">

                © {{ date('Y') }}

                <strong>
                    PT Tagamon Artha Selaras
                </strong>

                <br>

                All rights reserved.

            </div>


        </section>



        <!-- =================================================
             SLIDE INDICATOR
        ================================================== -->

        <div class="slide-indicator">

            <span
                class="indicator active"
                id="indicator1"
            ></span>

            <span
                class="indicator"
                id="indicator2"
            ></span>

        </div>


    </main>



    <!-- =====================================================
         JAVASCRIPT
    ====================================================== -->

    <script>


        /* =====================================================
           BACKGROUND SLIDESHOW
        ====================================================== */

        const slides =
            document.querySelectorAll(
                '.background-slide'
            );


        const indicators =
            document.querySelectorAll(
                '.indicator'
            );


        let currentSlide = 0;


        const slideDuration = 6000;


        function changeSlide() {


            slides[currentSlide]
                .classList
                .remove('active');


            indicators[currentSlide]
                .classList
                .remove('active');


            currentSlide++;


            if (
                currentSlide >= slides.length
            ) {

                currentSlide = 0;

            }


            slides[currentSlide]
                .classList
                .add('active');


            indicators[currentSlide]
                .classList
                .add('active');

        }


        setInterval(
            changeSlide,
            slideDuration
        );



        /* =====================================================
           PASSWORD SHOW / HIDE
        ====================================================== */

        const passwordInput =
            document.getElementById(
                'password'
            );


        const passwordToggle =
            document.getElementById(
                'passwordToggle'
            );


        const eyeIcon =
            document.getElementById(
                'eyeIcon'
            );


        passwordToggle.addEventListener(
            'click',
            function () {


                const isPassword =
                    passwordInput.type ===
                    'password';


                passwordInput.type =
                    isPassword
                        ? 'text'
                        : 'password';



                if (isPassword) {


                    eyeIcon.innerHTML = `

                        <path
                            d="M3 3L21 21"
                            stroke="currentColor"
                            stroke-width="1.7"
                            stroke-linecap="round"
                        />

                        <path
                            d="M10.6 5.2C11.05 5.07 11.52 5 12 5C18.5 5 22 12 22 12C22 12 20.8 14.4 18.6 16.3"
                            stroke="currentColor"
                            stroke-width="1.7"
                            stroke-linecap="round"
                        />

                        <path
                            d="M6.1 7.1C3.3 9.2 2 12 2 12C2 12 5.5 19 12 19C13.3 19 14.5 18.8 15.6 18.4"
                            stroke="currentColor"
                            stroke-width="1.7"
                            stroke-linecap="round"
                        />

                    `;


                    passwordToggle.setAttribute(
                        'aria-label',
                        'Sembunyikan password'
                    );


                } else {


                    eyeIcon.innerHTML = `

                        <path
                            d="M2 12C2 12 5.5 5 12 5C18.5 5 22 12 22 12C22 12 18.5 19 12 19C5.5 19 2 12 2 12Z"
                            stroke="currentColor"
                            stroke-width="1.7"
                            stroke-linejoin="round"
                        />

                        <circle
                            cx="12"
                            cy="12"
                            r="3"
                            stroke="currentColor"
                            stroke-width="1.7"
                        />

                    `;


                    passwordToggle.setAttribute(
                        'aria-label',
                        'Tampilkan password'
                    );

                }

            }
        );


    </script>


</body>

</html>