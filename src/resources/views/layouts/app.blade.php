<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>{{ $title ?? 'Portfolio' }}</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">

    <style>

        :root{
            --primary:#FF2D20;
            --dark:#0D1117;
            --card:#161B22;
            --border:#30363D;
            --text:#E6EDF3;
            --muted:#8B949E;
        }

        body{
            background:var(--dark);
            color:var(--text);
            font-family:Inter,sans-serif;
        }

        .navbar{
            background:#0D1117;
            border-bottom:1px solid var(--border);
            padding:20px 0;
        }

        .navbar-brand{
            font-size:32px;
            font-weight:800;
            color:white !important;
        }

        .navbar-brand span{
            color:var(--primary);
        }

        .nav-link{
            color:white !important;
            font-weight:500;
            margin-left:20px;
        }

        .nav-link:hover{
            color:var(--primary)!important;
        }

        .btn-primary{
            background:var(--primary)!important;
            border-color:var(--primary)!important;
        }

        .btn-primary:hover{
            background:#dc2626!important;
            border-color:#dc2626!important;
        }

        .text-primary{
            color:var(--primary)!important;
        }

        .card{
            background:var(--card);
            border:1px solid var(--border);
            color:white;
        }

        .badge-tech{
            background:#1F2937;
            border:1px solid var(--border);
            color:white;
            padding:10px 15px;
            border-radius:10px;
        }

        footer{
            background:#0D1117;
            border-top:1px solid var(--border);
            padding:60px 0;
        }

        footer a{
            color:#E6EDF3;
            text-decoration:none;
        }

        footer a:hover{
            color:var(--primary);
        }

        .section-dark{
            background:#0D1117;
        }

        .section-card{
            background:#161B22;
            border:1px solid #30363D;
            border-radius:20px;
        }

        .hero-photo{
            width:350px;
            height:350px;
            object-fit:cover;
            border-radius:50%;
            border:4px solid #30363D;
        }

        .stats-card{
            background:#161B22;
            border:1px solid #30363D;
            border-radius:20px;
            padding:30px;
        }

        .project-card{
            transition:.3s;
        }

        .project-card:hover{
            transform:translateY(-8px);
        }

    </style>

    @livewireStyles

</head>
<body>

<nav class="navbar navbar-expand-lg navbar-dark">

    <div class="container">

        <a class="navbar-brand" href="/">
            Rafi<span>Portfolio</span>
        </a>

        <button
            class="navbar-toggler"
            type="button"
            data-bs-toggle="collapse"
            data-bs-target="#navbarNav"
        >
            <span class="navbar-toggler-icon"></span>
        </button>

        <div
            class="collapse navbar-collapse"
            id="navbarNav"
        >

            <ul class="navbar-nav ms-auto">

                <li class="nav-item">
                    <a class="nav-link" href="/">
                        Home
                    </a>
                </li>

                <li class="nav-item">
                    <a class="nav-link" href="/projects">
                        Projects
                    </a>
                </li>

                <li class="nav-item">
                    <a class="nav-link" href="/contact">
                        Contact
                    </a>
                </li>

            </ul>

        </div>

    </div>

</nav>

<main>

    {{ $slot }}

</main>

<footer>

    <div class="container">

        <div class="row">

            <div class="col-lg-4">

                <h3>
                    Rafi<span class="text-primary">Portfolio</span>
                </h3>

                <p class="text-secondary mt-3">
                    Fullstack Laravel Developer
                    yang berfokus pada Laravel,
                    Livewire, Filament dan Docker.
                </p>

            </div>

            <div class="col-lg-4">

                <h5>
                    Navigation
                </h5>

                <ul class="list-unstyled">

                    <li><a href="/">Home</a></li>
                    <li><a href="/projects">Projects</a></li>
                    <li><a href="/contact">Contact</a></li>

                </ul>

            </div>

            <div class="col-lg-4">

                <h5>
                    Tech Stack
                </h5>

                <ul class="list-unstyled">

                    <li>Laravel</li>
                    <li>Livewire</li>
                    <li>Filament V3</li>
                    <li>MariaDB</li>
                    <li>Docker</li>

                </ul>

            </div>

        </div>

        <hr>

        <div class="text-center">

            © {{ date('Y') }}
            Muhammad Rafi Abdul Khalid

        </div>

    </div>

</footer>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>

@livewireScripts

</body>
</html>