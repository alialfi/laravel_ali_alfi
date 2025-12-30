<!DOCTYPE html>
<html lang="id">
<style>
    .bg-navy {
        background-color: #001429;
    }
</style>
<head>
    <meta charset="UTF-8">
    <title>SIMRS</title>
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <script src="https://code.jquery.com/jquery-3.7.1.min.js"></script>
</head>
<body>
<nav class="navbar navbar-expand-lg navbar-dark bg-navy">
    <div class="container">
        <a class="navbar-brand fw-bold" href="{{ url('/rumah-sakit') }}">
            SIMRS
        </a>
        <ul class="navbar-nav me-auto">
            <li class="nav-item">
                <a class="nav-link {{ request()->is('rumah-sakit*') ? 'active' : '' }}"
                   href="{{ url('/rumah-sakit') }}">
                    Rumah Sakit
                </a>
            </li>
            <li class="nav-item">
                <a class="nav-link {{ request()->is('pasien*') ? 'active' : '' }}"
                   href="{{ url('/pasien') }}">
                    Pasien
                </a>
            </li>
        </ul>
        @auth
        <form action="{{ url('/logout') }}" method="POST" id="form-logout" class="d-flex">
            @csrf
            <button type="button" id="btn-logout" class="btn btn-outline-light btn-sm">
                Logout
            </button>
        </form>
        @endauth
    </div>
</nav>
<main class="container mt-4">
    @yield('content')
</main>
@stack('scripts')
<script>
    $('#btn-logout').on('click', function () {
        if (confirm('Apakah anda yakin akan logout?')) {
            $('#form-logout').submit();
        }
    });
</script>
</body>
</html>
