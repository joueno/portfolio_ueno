<!DOCTYPE html>
<html>
<head>
    <title>Your Portfolio</title>

    <style>
        body {
            margin: 0;
            font-family: Helvetica, Arial, sans-serif;
            background: #fff;
            color: #111;
        }

        /* NAV */
        .nav {
            display: flex;
            justify-content: space-between;
            align-items: center;
            padding: 18px 40px;
            border-bottom: 1px solid #eee;
            position: sticky;
            top: 0;
            background: #fff;
            z-index: 100;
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

        /* PAGE */
        .container {
            max-width: 1100px;
            margin: auto;
            padding: 60px 40px;
        }

        .hero {
            padding: 90px 0;
        }

        h1 {
            font-size: 44px;
            font-weight: 300;
            margin: 0;
        }

        p {
            color: #666;
            max-width: 600px;
            line-height: 1.7;
        }

        h2 {
            font-weight: 400;
            margin-top: 80px;
            margin-bottom: 20px;
        }

        /* FEATURED SYSTEMS */
        .grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(280px, 1fr));
            gap: 24px;
        }

        .card {
            border: 1px solid #eee;
            padding: 18px;
            transition: 0.2s ease;
        }

        .card:hover {
            transform: translateY(-2px);
            border-color: #ddd;
        }

        .card img {
            width: 100%;
            height: 180px;
            object-fit: cover;
            margin-bottom: 10px;
        }

        .tag {
            font-size: 11px;
            color: #999;
            text-transform: uppercase;
            letter-spacing: 1px;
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

    <!-- HERO -->
    <div class="hero">
        <h1>JOSIAH JAZIEL E. UENO</h1>

        <p>
            Developer focused on building minimal, clean systems and experimental web tools.
            This portfolio showcases my prototypes and personal projects.
        </p>
    </div>

    <!-- FEATURED SYSTEMS -->
    <h2>Featured Systems</h2>
    <p class="tag">Selected prototypes & experiments</p>

    <div class="grid">

        <!-- BLACKHOLE SIMULATOR -->
        <div class="card">
            <img src="/images/blackhole.png.png" alt="Blackhole Simulator">

            <h3>Blackhole Simulator</h3>
            <p>Gravity simulation prototype exploring visual physics behavior.</p>
        </div>

        <!-- GAS PRICE TRACKER -->
        <div class="card">
            <img src="/images/gastracker.png.png" alt="Gas Price Tracker">

            <h3>Gas Price Tracker</h3>
            <p>Basic web tool that tracks fuel price changes over time.</p>
        </div>

    </div>

</div>

</body>
</html>