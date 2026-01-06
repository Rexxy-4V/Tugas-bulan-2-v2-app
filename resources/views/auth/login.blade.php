<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <title>Document</title>
    <style>/* Background & Wrapper */
html, body {
    height: 100%;
    margin: 0;
}

.login-wrapper {
    height: 100%;
    background: url('assets/welc.jpg') no-repeat center center fixed;
    background-size: cover;
    display: flex;
    flex-direction: column;
    align-items: center;
    justify-content: flex-start;
    padding-top: 40px;
    font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
    color: #fff;
}


/* Navbar */
.navbar {
    width: 100%;
    max-width: 1000px;
    display: flex;
    align-items: center;
    justify-content: space-between;
    padding: 0 30px;
    margin-bottom: 60px;
}
.logo {
    font-weight: 700;
    font-size: 24px;
    user-select: none;
}

.nav-links {
    list-style: none;
    display: flex;
    gap: 30px;
    margin: 0;
}

.nav-links li a {
    color: white;
    font-weight: 600;
    text-decoration: none;
    user-select: none;
    transition: color 0.3s ease;
}

.nav-links li a:hover {
    color: #c9d6e3;
}

.btn-login-nav {
    padding: 8px 18px;
    border: 2px solid white;
    border-radius: 6px;
    color: white;
    text-decoration: none;
    font-weight: 600;
    user-select: none;
    transition: background-color 0.3s ease, color 0.3s ease;
}

.btn-login-nav:hover {
    background-color: white;
    color: #1c2e43;
}

/* Login Box */
.login-box {
    position: relative;
    background: rgba(255 255 255 / 0.15);
    backdrop-filter: blur(12px);
    -webkit-backdrop-filter: blur(12px);
    border-radius: 12px;
    width: 320px;
    padding: 30px 30px 40px 30px;
    box-shadow: 0 8px 26px rgba(0,0,0,0.3);
}

/* Close button */
.close-btn {
    position: absolute;
    top: 16px;
    right: 16px;
    font-size: 22px;
    cursor: pointer;
    user-select: none;
    color: #ffffffdd;
    transition: color 0.3s ease;
}
.close-btn:hover {
    color: #fff;
}

/* Form elements */
.login-box h2 {
    text-align: center;
    margin-bottom: 24px;
    font-weight: 700;
    font-size: 24px;
    color: #1c2e43;
}

.login-box label {
    font-size: 14px;
    color: #1c2e43;
    display: block;
    margin-bottom: 6px;
    user-select: none;
}

.input-group {
    position: relative;
    margin-bottom: 20px;
}

.input-group input {
    width: 100%;
    border: none;
    border-bottom: 1.5px solid #1c2e43;
    outline: none;
    background: transparent;
    font-size: 16px;
    color: #1c2e43;
    padding-right: 5px;
    padding-bottom: 4px;
    user-select: text;
}

.input-group input::placeholder {
    color: #7990b5;
}

.input-group .icon {
    position: absolute;
    right: 6px;
    top: 50%;
    transform: translateY(-50%);
    color: #1c2e43;
    font-size: 18px;
    pointer-events: none;
}

/* Options: Remember me and forgot password */
.options {
    display: flex;
    justify-content: space-between;
    align-items: center;
    margin-bottom: 28px;
    font-size: 13px;
    color: #1c2e43;
    user-select: none;
}

.options label {
    cursor: pointer;
}

.options input[type="checkbox"] {
    margin-right: 6px;
}

.forgot-password {
    color: #1c2e43;
    text-decoration: none;
    font-weight: 600;
    cursor: pointer;
    user-select: text;
}

.forgot-password:hover {
    text-decoration: underline;
}

/* Login Button */
.btn-login {
    display: block;
    width: 100%;
    background: #1c2e43;
    color: white;
    border: none;
    padding: 12px 0;
    border-radius: 6px;
    font-weight: 700;
    font-size: 16px;
    cursor: pointer;
    user-select: none;
    transition: background-color 0.3s ease;
}

.btn-login:hover {
    background: #163152;
}

/* Register Text */
.register-text {
    margin-top: 20px;
    font-size: 13px;
    color: #1c2e43;
    text-align: center;
    user-select: none;
}

.register-text a {
    color: #1c2e43;
    font-weight: 700;
    text-decoration: underline;
    cursor: pointer;
}

.register-text a:hover {
    color: #163152;
}

/* Error message */
.error-msg {
    background: #ff4c4c88;
    color: white;
    font-size: 13px;
    padding: 10px;
    margin-top: 18px;
    border-radius: 6px;
    user-select: text;
    text-align: center;
}
</style>
</head>
<body>

<div class="login-wrapper">
    <nav class="navbar">
        <div class="logo">Rexxy</div>
        <ul class="nav-links">
            <li><a href="#">Home</a></li>
            <li><a href="#">About</a></li>
            <li><a href="#">Services</a></li>
            <li><a href="#">Contact</a></li>
        </ul>
        <a href="http://127.0.0.1:8000/" class="btn-login-nav">Kembali</a>
    </nav>

    <div class="login-box">
        <form method="POST" action="{{ route('login') }}">
            @csrf
            <h2>Login</h2>

            <label for="email">Email</label>
            <div class="input-group">
                <input id="email" type="email" name="email" required autocomplete="email" autofocus>
            </div>

            <label for="password">Password</label>
            <div class="input-group">
                <input id="password" type="password" name="password" required autocomplete="current-password">
            </div>

            <div class="options">
                <a href="#" class="forgot-password">Forgot Password?</a>
            </div>

            <button type="submit" class="btn-login">Login</button>

            <p class="register-text">
                Don't have an account? <a href="{{ route('register') }}">Register</a>
            </p>

            @if($errors->any())
                <div class="error-msg">{{ $errors->first() }}</div>
            @endif
        </form>
    </div>
</div>
</body>
</html>
