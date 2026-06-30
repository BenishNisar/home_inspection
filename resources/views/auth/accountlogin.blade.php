<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Home Inspiration Login</title>

    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.2/css/all.min.css" rel="stylesheet">

    <style>
        * {
            box-sizing: border-box;
        }

        body {
            margin: 0;
            font-family: Arial, sans-serif;
            background: #ffffff;
            color: #111827;
        }

        .login-page {
            min-height: 100vh;
            display: grid;
            grid-template-columns: 44% 56%;
        }

        .login-left {
            display: flex;
            align-items: center;
            justify-content: center;
            padding: 50px;
            background: #ffffff;
        }

        .login-box {
            width: 100%;
            max-width: 440px;
        }

        .brand {
            display: flex;
            align-items: center;
            gap: 12px;
            margin-bottom: 45px;
            color: #9d0000;
            font-size: 26px;
            font-weight: 800;
        }

        .brand img {
            max-width: 240px;
            height: auto;
        }

        .login-box h1 {
            font-size: 34px;
            margin: 0 0 12px;
            font-weight: 800;
        }

        .login-box p {
            margin: 0 0 40px;
            color: #6b7280;
            font-size: 15px;
        }

        .form-group {
            margin-bottom: 24px;
        }

        .form-group label {
            display: block;
            margin-bottom: 10px;
            font-size: 14px;
            font-weight: 700;
        }

        .required {
            color: #9d0000;
        }

        .input-wrap {
            position: relative;
        }

        .input-wrap input {
            width: 100%;
            height: 52px;
            border: 1px solid #d1d5db;
            border-radius: 8px;
            padding: 0 48px 0 16px;
            font-size: 15px;
            outline: none;
        }

        .input-wrap input:focus {
            border-color: #9d0000;
            box-shadow: 0 0 0 3px rgba(157, 0, 0, 0.12);
        }

        .input-wrap i {
            position: absolute;
            right: 16px;
            top: 50%;
            transform: translateY(-50%);
            color: #6b7280;
        }

        .options {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin: 8px 0 32px;
            font-size: 14px;
        }

        .options label {
            display: flex;
            align-items: center;
            gap: 8px;
            color: #374151;
        }

        .options a {
            color: #9d0000;
            text-decoration: none;
            font-weight: 600;
        }

        .login-btn {
            width: 100%;
            height: 54px;
            background: #9d0000;
            color: #ffffff;
            border: none;
            border-radius: 8px;
            font-size: 16px;
            font-weight: 700;
            cursor: pointer;
            transition: 0.3s;
        }

        .login-btn:hover {
            background: #7f0000;
        }

        .login-right {
            position: relative;
            background: url("https://images.unsplash.com/photo-1600585154340-be6161a56a0c?auto=format&fit=crop&w=1400&q=80") center/cover no-repeat;
        }

        .login-right::before {
            content: "";
            position: absolute;
            inset: 0;
            background: linear-gradient(90deg, rgba(0,0,0,0.18), rgba(0,0,0,0.35));
        }

        .right-content {
            position: absolute;
            bottom: 60px;
            left: 60px;
            right: 60px;
            color: #ffffff;
            z-index: 1;
        }

        .right-content h2 {
            font-size: 42px;
            margin: 0 0 12px;
            font-weight: 800;
        }

        .right-content p {
            font-size: 17px;
            line-height: 1.6;
            max-width: 520px;
            margin: 0;
        }

        .error-text {
            display: block;
            color: red;
            font-size: 12px;
            margin-top: 6px;
        }

        @media (max-width: 900px) {
            .login-page {
                grid-template-columns: 1fr;
            }

            .login-right {
                display: none;
            }

            .login-left {
                padding: 35px 22px;
            }

            .login-box h1 {
                font-size: 28px;
            }
        }
    </style>
</head>

<body>

<div class="login-page">

    <div class="login-left">
        <div class="login-box">

            <div class="brand">
                <img src="{{ asset('Dashboard_assets/img/logo.png') }}" alt="Home Inspiration Logo">
            </div>

            <h1>Sign in to your account</h1>
            <p>Welcome back to Home Inspiration. Please enter your details to continue.</p>

            <form action="{{ route('auth.accountlogin.store') }}" method="POST">
                @csrf

                <div class="form-group">
                    <label>Email address <span class="required">*</span></label>
                    <div class="input-wrap">
                        <input type="email" name="email" placeholder="Enter your email" required>
                        <i class="fas fa-envelope"></i>
                    </div>
                    @error('email')
                        <span class="error-text">{{ $message }}</span>
                    @enderror
                </div>

                <div class="form-group">
                    <label>Password <span class="required">*</span></label>
                    <div class="input-wrap">
                        <input type="password" id="password" name="password" placeholder="Enter your password" required>
                        <i class="far fa-eye" id="togglePassword" style="cursor:pointer;"></i>
                    </div>
                    @error('password')
                        <span class="error-text">{{ $message }}</span>
                    @enderror
                </div>

                <div class="options">
                    <label>
                        <input type="checkbox" name="remember">
                        Remember me
                    </label>

                    <a href="{{ route('auth.forget-password') }}">Forgot password?</a>
                </div>

                <button type="submit" class="login-btn">Sign in</button>
            </form>

        </div>
    </div>

    <div class="login-right">
        <div class="right-content">
            <h2>Design Your Dream Space</h2>
            <p>Manage your Home Inspiration dashboard with a clean, modern, and professional login experience.</p>
        </div>
    </div>

</div>

<script>
    const togglePassword = document.querySelector("#togglePassword");
    const password = document.querySelector("#password");

    togglePassword.addEventListener("click", function () {
        const type = password.getAttribute("type") === "password" ? "text" : "password";
        password.setAttribute("type", type);
        this.classList.toggle("fa-eye-slash");
    });
</script>

</body>
</html>
