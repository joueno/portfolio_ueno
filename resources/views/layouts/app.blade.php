<!DOCTYPE html>
<html>
<head>
    <title>Portfolio</title>

    <style>
        body {
            margin: 0;
            font-family: Helvetica, Arial, sans-serif;
            background: #ffffff;
            color: #111;
        }

        .nav {
            display: flex;
            justify-content: space-between;
            align-items: center;
            padding: 24px 48px;
            border-bottom: 1px solid #eee;
            letter-spacing: 1px;
        }

        .nav a {
            text-decoration: none;
            color: #111;
            font-size: 13px;
            margin-right: 18px;
            text-transform: uppercase;
        }

        .nav a:hover {
            opacity: 0.6;
        }

        .left, .right {
            display: flex;
            align-items: center;
        }

        .container {
            max-width: 1100px;
            margin: auto;
            padding: 60px 48px;
        }

        h1 {
            font-weight: 300;
            letter-spacing: 2px;
        }

        p {
            color: #666;
            line-height: 1.7;
            font-size: 14px;
        }

        .btn {
            display: inline-block;
            padding: 10px 14px;
            border: 1px solid #111;
            text-decoration: none;
            font-size: 12px;
            letter-spacing: 1px;
            text-transform: uppercase;
            color: #111;
        }

        .btn:hover {
            background: #111;
            color: #fff;
        }

        .grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(260px, 1fr));
            gap: 24px;
        }

        .card {
            border: 1px solid #eee;
            padding: 20px;
        }

        button {
            border: 1px solid #111;
            background: transparent;
            padding: 8px 12px;
            cursor: pointer;
            font-size: 12px;
            text-transform: uppercase;
        }

        button:hover {
            background: #111;
            color: #fff;
        }

        form {
            display: inline;
        }
    </style>
</head>

<body>

<!-- NAVIGATION -->
<div class="nav">

    <div class="left">
        <a href="/">Home</a>
        <a href="/projects">Projects</a>
        <a href="/dashboard">Dashboard</a>
    </div>

    <div class="right">

        @auth
            <a href="/profile">Account</a>

            <form method="POST" action="/logout">
                @csrf
                <button type="submit">Logout</button>
            </form>
        @else
            <a href="/login">Login</a>
            <a href="/register">Register</a>
        @endauth

    </div>

</div>

<!-- PAGE CONTENT -->
<div class="container">
    @yield('content')
</div>

</body>
</html>