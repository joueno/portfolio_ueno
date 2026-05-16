<!DOCTYPE html>
<html>
<head>
    <title>Login</title>

    <style>
        body {
            margin: 0;
            font-family: Helvetica, Arial, sans-serif;
            background: #fff;
            color: #111;
        }

        /* NAV (same style as portfolio) */
        .nav {
            display: flex;
            justify-content: space-between;
            align-items: center;
            padding: 18px 40px;
            border-bottom: 1px solid #eee;
        }

        .nav a {
            font-size: 13px;
            text-transform: uppercase;
            text-decoration: none;
            color: #111;
            padding: 6px 10px;
        }

        .container {
            max-width: 500px;
            margin: auto;
            padding: 100px 40px;
        }

        h1 {
            font-weight: 300;
            margin-bottom: 30px;
        }

        input {
            width: 100%;
            padding: 12px;
            border: 1px solid #ddd;
            margin-bottom: 15px;
            font-size: 14px;
            outline: none;
        }

        input:focus {
            border-color: #111;
        }

        button {
            width: 100%;
            padding: 12px;
            border: 1px solid #111;
            background: #fff;
            cursor: pointer;
            text-transform: uppercase;
            font-size: 13px;
        }

        button:hover {
            background: #111;
            color: #fff;
        }

        .error {
            color: red;
            font-size: 12px;
            margin-bottom: 10px;
        }
    </style>
</head>

<body>

<!-- NAV -->
<div class="nav">
    <a href="/">Home</a>
    <a href="/projects">Projects</a>
</div>

<!-- LOGIN -->
<div class="container">

    <h1>Login</h1>

    <form method="POST" action="{{ route('login') }}">
        @csrf

        <input type="email" name="email" placeholder="Email" required autofocus>

        @error('email')
            <div class="error">{{ $message }}</div>
        @enderror

        <input type="password" name="password" placeholder="Password" required>

        @error('password')
            <div class="error">{{ $message }}</div>
        @enderror

        <button type="submit">Login</button>

    </form>

</div>

</body>
</html>