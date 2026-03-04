<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Internal Management Site - University Registrar</title>
    <!-- Bootstrap 5 CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-QWTKZyjpPEjISv5WaRU9OFeRpok6YctnYmDr5pNlyT2bRjXh0JMhjY6hW+ALEwIH" crossorigin="anonymous">
    <!-- Iowa State Branding Styles -->
    <style>
        :root {
            --isu-cardinal: #C8102E;
            --isu-gold: #F1BE48;
        }
        .bg-isu-cardinal { background-color: var(--isu-cardinal) !important; color: white; }
        .text-isu-cardinal { color: var(--isu-cardinal) !important; }
        .bg-isu-gold { background-color: var(--isu-gold) !important; color: black; }
        .btn-isu-cardinal {
            background-color: var(--isu-cardinal);
            border-color: var(--isu-cardinal);
            color: white;
        }
        .btn-isu-cardinal:hover {
            background-color: #a30d25;
            border-color: #a30d25;
            color: white;
        }
    </style>
</head>
<body>
    <nav class="navbar navbar-expand-lg navbar-dark bg-isu-cardinal mb-4">
        <div class="container">
            <a class="navbar-brand" href="/">University Registrar</a>
            <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav">
                <span class="navbar-toggler-icon"></span>
            </button>
            <div class="collapse navbar-collapse" id="navbarNav">
                <ul class="navbar-nav">
                    <li class="nav-item"><a class="nav-link" href="/">Dashboard</a></li>
                    <li class="nav-item"><a class="nav-link" href="/rollover">Term Rollover</a></li>
                </ul>
            </div>
        </div>
    </nav>

    <div class="container pb-5">
        @yield('content')
    </div>

    <!-- Bootstrap 5 JS Bundle -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js" integrity="sha384-YvpcrYf0tY3lHB60NNkmxc5s9fDVZLESaAA55NDzOxhy9GkcIdslK1eN7N6jIeHz" crossorigin="anonymous"></script>
    @stack('scripts')
</body>
</html>
