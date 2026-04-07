<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>OTP Verification</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light">
    <div class="container min-vh-100 d-flex justify-content-center align-items-center">
        <div class="card shadow-sm rounded-4 w-100" style="max-width: 420px;">
            <div class="card-body p-4">
                <h3 class="card-title text-center mb-4">OTP Verification</h3>
                <p class="text-center text-muted mb-4">A 6-digit code has been sent to your email. Enter it below to continue.</p>
                <?php if (!empty($error)): ?>
                    <div class="alert alert-danger"><?= htmlspecialchars($error) ?></div>
                <?php endif; ?>

                <form method="POST">
                    <div class="mb-3">
                        <label class="form-label">OTP Code</label>
                        <input type="text" name="otp" class="form-control rounded-3" maxlength="6" inputmode="numeric" required>
                    </div>
                    <button type="submit" class="btn btn-primary w-100 rounded-3">Verify OTP</button>
                </form>

                <div class="text-center mt-4">
                    <a href="index.php?action=login" class="text-decoration-none text-secondary">Back to Login</a>
                </div>
            </div>
        </div>
    </div>
</body>
</html>
