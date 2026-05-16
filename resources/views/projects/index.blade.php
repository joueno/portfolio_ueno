<!DOCTYPE html>
<html>
<head>
    <title>Projects</title>

    <style>
        body {
            margin: 0;
            font-family: Helvetica, Arial, sans-serif;
            background: #fff;
            color: #111;
        }

        /* ===== NAVBAR ===== */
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

        /* ===== PAGE LAYOUT ===== */
        .container {
            max-width: 1100px;
            margin: auto;
            padding: 60px 48px;
        }

        h1 {
            font-weight: 300;
            margin-bottom: 20px;
        }

        /* ===== BUTTON ===== */
        .btn {
            display: inline-block;
            padding: 8px 12px;
            border: 1px solid #111;
            text-decoration: none;
            font-size: 12px;
            text-transform: uppercase;
            color: #111;
            background: #fff;
        }

        .btn:hover {
            background: #111;
            color: #fff;
        }

        /* ===== GRID FIX (FOR PROPER COLUMNS) ===== */
        .grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(280px, 1fr));
            gap: 24px;
            margin-top: 30px;
            align-items: stretch;
        }

        /* ===== CARD FIX ===== */
        .card {
            border: 1px solid #eee;
            padding: 20px;
            background: #fff;

            display: flex;
            flex-direction: column;
            justify-content: space-between;
            min-height: 180px;
        }

        .card h3 {
            margin: 0 0 10px 0;
        }

        .card p {
            color: #666;
            font-size: 14px;
            line-height: 1.5;
        }

        /* ===== ACTION BUTTONS ===== */
        .actions {
            margin-top: 15px;
            display: flex;
            gap: 10px;
            align-items: center;
        }

        form {
            margin: 0;
        }
    </style>
</head>

<body>

<!-- NAV -->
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

    <h1>Projects</h1>

    <a class="btn" href="/projects/create">+ Add Project</a>

    <div class="grid">

        @foreach($projects as $project)

            <div class="card">

                <div>
                    <h3>{{ $project->title }}</h3>
                    <p>{{ $project->description }}</p>
                </div>

                <div>

                    @if($project->file)
                        <a class="btn" href="{{ asset('storage/' . $project->file) }}" download>
                            Download
                        </a>
                    @endif

                    <div class="actions">

                        <a href="/projects/{{ $project->id }}/edit" class="btn">
                            Edit
                        </a>

                        <form method="POST" action="/projects/{{ $project->id }}">
                            @csrf
                            @method('DELETE')

                            <button type="submit" class="btn">
                                Delete
                            </button>
                        </form>

                    </div>

                </div>

            </div>

        @endforeach

    </div>

</div>

</body>
</html>