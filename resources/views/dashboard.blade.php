<!DOCTYPE html>
<html>
<head>
    <title>Dashboard</title>

    <style>
        body {
            margin: 0;
            font-family: Helvetica, Arial, sans-serif;
            background: #fff;
            color: #111;
        }

        /* ===== NAVBAR (UNIFIED STYLE) ===== */
        .nav {
            display: flex;
            justify-content: space-between;
            align-items: center;
            padding: 18px 40px;
            border-bottom: 1px solid #eee;
        }

        .nav-left,
        .nav-right {
            display: flex;
            align-items: center;
            gap: 18px;
        }

        .nav a,
        .nav button {
            font-size: 13px;
            text-transform: uppercase;
            letter-spacing: 0.5px;
            color: #111;
            text-decoration: none;
            background: none;
            border: none;
            cursor: pointer;
            padding: 6px 10px;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            height: 32px;
        }

        .nav a:hover,
        .nav button:hover {
            opacity: 0.6;
        }

        /* ===== CONTENT ===== */
        .container {
            max-width: 1000px;
            margin: auto;
            padding: 60px 40px;
        }

        h1 {
            font-weight: 300;
        }

        .grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(250px, 1fr));
            gap: 20px;
            margin-top: 30px;
        }

        .card {
            border: 1px solid #eee;
            padding: 20px;
        }
    </style>
</head>

<body>

<!-- NAVBAR -->
<div class="nav">

    <div class="nav-left">
        <a href="/">Home</a>
        <a href="/projects">Projects</a>
        <a href="/dashboard">Dashboard</a>
    </div>

    <div class="nav-right">
        @auth
            <a href="/profile">Account</a>

            <form method="POST" action="/logout">
                @csrf
                <button type="submit">Logout</button>
            </form>
        @else
            <a href="/login">Login</a>
        @endauth
    </div>

</div>

<!-- CONTENT -->
<div class="container">

    <h1>Dashboard</h1>

    <p>Total Projects: {{ \App\Models\Project::count() }}</p>

    <div class="grid">

        @foreach(\App\Models\Project::latest()->get() as $project)

            <div class="card">
                <h3>{{ $project->title }}</h3>
                <p>{{ $project->description }}</p>
            </div>

        @endforeach

    </div>

</div>

</body>
</html>