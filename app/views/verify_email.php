<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Email Verification</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light">
    <div class="container min-vh-100 d-flex justify-content-center align-items-center">
        <div class="card shadow-sm rounded-4 w-100" style="max-width: 520px;">
            <div class="card-body p-4 text-center">
                <h3 class="card-title mb-3">Email Verification</h3>
                <p class="mb-4"><?= htmlspecialchars($message) ?></p>
                <a href="index.php?action=login" class="btn btn-primary rounded-3">Return to Login</a>
            </div>
        </div>
    </div>
</body>
</html>
