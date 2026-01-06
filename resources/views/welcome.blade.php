<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1" />
    <title>Welcome Page</title>
    <style>
        /* Reset dan base */
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        body,
        html {
            height: 100%;
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            background: url('assets/welc.jpg') center/cover no-repeat;
            color: white;
            overflow-x: hidden;
        }

        /* Stars animation */
        .star {
            position: absolute;
            border-radius: 50%;
            background: white;
            width: 4px;
            height: 4px;
            animation: twinkle 2s infinite ease-in-out;
        }

        .star:nth-child(2) {
            animation-delay: 0.5s;
        }

        .star:nth-child(3) {
            animation-delay: 1s;
        }

        .star:nth-child(4) {
            animation-delay: 1.5s;
        }

        @keyframes twinkle {

            0%,
            100% {
                opacity: 1;
            }

            50% {
                opacity: 0.3;
            }
        }

        /* Shooting star */
        /* .shooting-star {
            position: absolute;
            top: 10px;
            left: 400px;
            width: 100px;
            height: 2px;
            background: white;
            border-radius: 50%;
            opacity: 0.7;
            transform: rotate(45deg);
            animation: shoot 3s ease-in-out infinite;
        } */

        @keyframes shoot {
            0% {
                transform: translateX(0) translateY(0) rotate(45deg);
                opacity: 1;
            }

            100% {
                transform: translateX(-300px) translateY(150px) rotate(45deg);
                opacity: 0;
            }
        }

        /* Navbar */
        nav {
            position: relative;
            z-index: 10;
            max-width: 1200px;
            margin: 0 auto;
            padding: 20px 40px;
            display: flex;
            align-items: center;
            justify-content: space-between;
        }

        nav .logo {
            font-weight: 600;
            font-size: 20px;
            user-select: none;
        }

        nav ul {
            list-style: none;
            display: flex;
            gap: 30px;
        }

        nav ul li a {
            color: white;
            text-decoration: none;
            font-size: 14px;
            border-bottom: 2px solid transparent;
            padding-bottom: 3px;
            transition: border-bottom-color 0.3s ease;
            user-select: none;
        }

        nav ul li a:hover,
        nav ul li a.active {
            border-bottom-color: white;
        }

        nav .buttons a {
            font-weight: 600;
            font-size: 14px;
            border-radius: 9999px;
            padding: 8px 20px;
            margin-left: 15px;
            cursor: pointer;
            user-select: none;
            transition: all 0.3s ease;
            border: 1.5px solid white;
            text-decoration: none;
            display: inline-block;
        }

        nav .buttons a.login {
            background: transparent;
            color: white;
        }

        nav .buttons a.login:hover {
            background: white;
            color: #2d82c9;
        }

        nav .buttons a.register {
            background: white;
            color: #2d82c9;
            border-color: white;
        }

        nav .buttons a.register:hover {
            background: #e0e0e0;
        }

        /* Main content */
        main {
            position: relative;
            z-index: 10;
            max-width: 600px;
            margin: 0 auto;
            text-align: center;
            flex-grow: 1;
            display: flex;
            flex-direction: column;
            justify-content: center;
            min-height: calc(100vh - 120px);
            /* height minus navbar and footer */
            user-select: none;
            padding: 0 20px;
        }

        main h1 {
            font-size: 90px;
            font-weight: 700;
            text-shadow: 0 3px 6px rgba(0, 0, 0, 0.5);
            margin-bottom: 15px;
        }

        main p.description {
            font-size: 16px;
            color: #ebedf0;
            margin-bottom: 60px;
            line-height: 1.4;
        }

        main p.join-us {
            font-size: 14px;
            text-transform: uppercase;
            letter-spacing: 2px;
            margin-bottom: 10px;
        }

        main p.join-us span {
            font-weight: 700;
            text-decoration: underline;
            cursor: default;
        }

        /* Buttons in main content */
        .main-buttons {
            display: flex;
            justify-content: center;
            gap: 24px;
        }

        .main-buttons a {
            border-radius: 9999px;
            padding: 12px 36px;
            font-weight: 600;
            font-size: 16px;
            cursor: pointer;
            text-decoration: none;
            transition: all 0.3s ease;
            user-select: none;
            border: 1.5px solid white;
            display: inline-block;
        }

        .main-buttons a.login {
            background: white;
            color: #2d82c9;
            border-color: white;
        }

        .main-buttons a.login:hover {
            background: #e0e0e0;
        }

        .main-buttons a.register {
            background: transparent;
            color: white;
            border-color: white;
        }

        .main-buttons a.register:hover {
            background: white;
            color: #2d82c9;
        }

        /* Footer */
        footer {
            position: relative;
            z-index: 10;
            height: 30px;
            text-align: center;
            padding: 10px 20px;
            font-size: 12px;
            color: #c7c9cecc;
            user-select: none;
        }

        footer a {
            color: #c7c9cecc;
            text-decoration: none;
            font-weight: 600;
            margin-left: 6px;
        }

        footer a:hover {
            text-decoration: underline;
        }

        span {
            color: #008cff;
            font-weight: bold;
        }
    </style>
</head>

<body>

    <!-- Stars -->
    <div class="star" style="top:80px; left:50px;"></div>
    <div class="star" style="top:130px; left:150px;"></div>
    <div class="star" style="top:200px; left:320px;"></div>
    <div class="star" style="top:40px; left:420px;"></div>
    <div class="shooting-star"></div>

    <!-- Navbar -->
    <nav>
        <div class="logo"><span>R</span>exxy</div>
        <ul>
            <li><a href="#rexxy1" class="active">Home</a></li>
            <li><a href="#rexxy2">About us</a></li>
            <li><a href="#rexxy3">Service</a></li>
            <li><a href="#rexxy4">Contact</a></li>
        </ul>
        <div class="buttons">
            <a href="{{ route('login') }}" class="login">Login</a>
            <a href="{{ route('register') }}" class="register">Register</a>
        </div>
    </nav>

    <!-- Main content -->
    <main>
        <h1>WELCOME</h1>
        <p class="description">
            Hai,
            Siap untuk menemukan hal baru hari ini? Yuk, jelajahi fitur dan layanan kami yang telah kami siapkan untuk
            membuat pengalaman Anda lebih seru dan bermanfaat!
        </p>

        <div class="main-buttons">
            @auth
                <a href="{{ route('dashboard') }}" class="register">Dashboard</a>
            @else
                <a href="{{ route('login') }}" class="login">Login</a>
            @endauth
        </div>
    </main>

    <!-- Footer -->
    <footer>
        designed by
        <a href="https://github.com/Rexxy-4V" target="_blank">Rexxy</a>
    </footer>

</body>

</html>
