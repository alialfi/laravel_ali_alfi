<!doctype html>
<html>
<head>
    <title>Login</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light">
<div class="container mt-5">
    <div class="col-md-4 mx-auto">
        <div class="card">
            <div class="card-body">
                <form method="POST">
                    @csrf
                    <h4 class="mb-3">Login</h4>
                    <input class="form-control mb-2" name="username" placeholder="Username">
                    <input type="password" class="form-control mb-3" name="password" placeholder="Password">
                    <button class="btn btn-primary w-100">Login</button>
                </form>
            </div>
        </div>
    </div>
</div>
</body>
</html>
