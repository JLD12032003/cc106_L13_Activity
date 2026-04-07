<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Home</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light">
    <div class="container min-vh-100 d-flex justify-content-center align-items-center">
        <div class="card shadow-sm rounded-4 w-100" style="max-width: 520px;">
            <div class="card-body p-4">
                <h3 class="card-title mb-3">Welcome</h3>
                <p class="lead">Hello, <?= htmlspecialchars($user['fullname'] ?? ($_SESSION['email'] ?? 'User')); ?>!</p>
                <p class="mb-4">You have successfully logged in and verified your email.</p>
                <a href="index.php?action=logout" class="btn btn-secondary w-100 rounded-3">Logout</a>
            </div>
        </div>
    </div>
</body>
</html>
