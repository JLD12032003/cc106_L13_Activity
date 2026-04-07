<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>ISKOLAR - Verify OTP</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        body { background: linear-gradient(135deg, #667eea 0%, #764ba2 100%); min-height: 100vh; display: flex; align-items: center; }
        .otp-container { background: white; border-radius: 12px; box-shadow: 0 10px 40px rgba(0,0,0,0.1); padding: 40px; max-width: 420px; }
        .brand { text-align: center; margin-bottom: 30px; }
        .brand h2 { color: #667eea; font-weight: 700; font-size: 24px; margin-bottom: 12px; }
        .brand p { color: #666; font-size: 14px; margin: 0; }
        .form-control { border: 1px solid #ddd; border-radius: 8px; padding: 12px; font-size: 16px; text-align: center; letter-spacing: 2px; margin: 20px 0; }
        .form-control:focus { border-color: #667eea; box-shadow: 0 0 0 0.2rem rgba(102, 126, 234, 0.25); }
        .btn-verify { background: #667eea; border: none; border-radius: 8px; padding: 12px; font-weight: 600; color: white; width: 100%; cursor: pointer; transition: all 0.3s; }
        .btn-verify:hover { background: #764ba2; transform: translateY(-2px); box-shadow: 0 5px 15px rgba(102, 126, 234, 0.4); }
        .footer-link { text-align: center; margin-top: 25px; }
        .footer-link a { color: #667eea; text-decoration: none; font-size: 14px; }
        .footer-link a:hover { text-decoration: underline; }
        .alert { border-radius: 8px; border: none; font-size: 14px; }
    </style>
</head>
<body>
    <div class="container otp-container">
        <div class="brand">
            <h2>Verify OTP</h2>
            <p>A 6-digit code has been sent to your email</p>
        </div>
        
        <form method="POST">
            <input type="text" name="otp" class="form-control" placeholder="000000" maxlength="6" inputmode="numeric" required>
            <button type="submit" class="btn-verify">Verify Code</button>
        </form>
        
        <?php if (!empty($error)): ?>
            <div class="alert alert-danger mt-3" role="alert"><?= htmlspecialchars($error) ?></div>
        <?php endif; ?>
        
        <div class="footer-link">
            <a href="index.php?action=login">← Back to Login</a>
        </div>
    </div>
</body>
</html>
