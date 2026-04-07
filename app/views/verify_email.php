<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>ISKOLAR - Email Verification</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        body { background: linear-gradient(135deg, #667eea 0%, #764ba2 100%); min-height: 100vh; display: flex; align-items: center; }
        .verify-container { background: white; border-radius: 12px; box-shadow: 0 10px 40px rgba(0,0,0,0.1); padding: 40px; max-width: 420px; text-align: center; }
        .verify-icon { font-size: 60px; margin-bottom: 20px; }
        .verify-title { color: #667eea; font-weight: 700; font-size: 24px; margin-bottom: 12px; }
        .verify-message { color: #666; font-size: 14px; margin: 20px 0; line-height: 1.6; }
        .btn-continue { background: #667eea; border: none; border-radius: 8px; padding: 12px; font-weight: 600; color: white; width: 100%; cursor: pointer; transition: all 0.3s; text-decoration: none; display: inline-block; }
        .btn-continue:hover { background: #764ba2; transform: translateY(-2px); box-shadow: 0 5px 15px rgba(102, 126, 234, 0.4); color: white; }
    </style>
</head>
<body>
    <div class="container verify-container">
        <div class="verify-icon">✓</div>
        <h2 class="verify-title">Email Verification</h2>
        <p class="verify-message"><?= htmlspecialchars($message) ?></p>
        <a href="index.php?action=login" class="btn-continue">Continue to Login</a>
    </div>
</body>
</html>
