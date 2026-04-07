<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>ISKOLAR - Scholarship Management Platform</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        body { background: linear-gradient(135deg, #667eea 0%, #764ba2 100%); min-height: 100vh; display: flex; align-items: center; }
        .login-container { background: white; border-radius: 12px; box-shadow: 0 10px 40px rgba(0,0,0,0.1); padding: 40px; max-width: 420px; }
        .brand { text-align: center; margin-bottom: 30px; }
        .brand h1 { color: #667eea; font-weight: 700; font-size: 32px; margin-bottom: 8px; }
        .brand p { color: #666; font-size: 14px; margin: 0; }
        .form-control { border: 1px solid #ddd; border-radius: 8px; padding: 12px; font-size: 14px; margin-bottom: 12px; }
        .form-control:focus { border-color: #667eea; box-shadow: 0 0 0 0.2rem rgba(102, 126, 234, 0.25); }
        .btn-login { background: #667eea; border: none; border-radius: 8px; padding: 12px; font-weight: 600; color: white; width: 100%; margin-top: 10px; cursor: pointer; transition: all 0.3s; }
        .btn-login:hover { background: #764ba2; transform: translateY(-2px); box-shadow: 0 5px 15px rgba(102, 126, 234, 0.4); }
        .divider { text-align: center; margin: 20px 0; color: #999; font-size: 12px; }
        .divider::before, .divider::after { content: ''; display: inline-block; width: 40%; height: 1px; background: #ddd; vertical-align: middle; }
        .divider::before { margin-right: 10px; }
        .divider::after { margin-left: 10px; }
        .btn-google { background: #f8f9fa; border: 1px solid #ddd; border-radius: 8px; padding: 12px; font-weight: 600; color: #333; width: 100%; cursor: pointer; text-decoration: none; display: inline-block; transition: all 0.3s; }
        .btn-google:hover { border-color: #667eea; color: #667eea; background: #f0f3ff; }
        .footer-links { text-align: center; margin-top: 25px; font-size: 14px; }
        .footer-links a { color: #667eea; text-decoration: none; margin: 0 5px; }
        .footer-links a:hover { text-decoration: underline; }
        .alert { border-radius: 8px; border: none; font-size: 14px; }
    </style>
</head>
<body>
    <div class="container login-container">
        <div class="brand">
            <h1>ISKOLAR</h1>
            <p>Scholarship Management & Crowdfunding Platform</p>
        </div>
        
        <form method="POST">
            <input type="email" name="email" class="form-control" placeholder="Email Address" value="<?= isset($email) ? htmlspecialchars($email) : '' ?>" required>
            <input type="password" name="password" class="form-control" placeholder="Password" required>
            <button type="submit" class="btn-login">Sign In</button>
        </form>
        
        <?php if (!empty($error)): ?>
            <div class="alert alert-danger mt-3" role="alert"><?= htmlspecialchars($error) ?></div>
        <?php endif; ?>
        
        <div class="divider">OR</div>
        
        <a href="index.php?action=googleLogin" class="btn-google">📧 Continue with Google</a>
        
        <div class="footer-links">
            <p>New to ISKOLAR? <a href="index.php?action=register">Create an Account</a></p>
        </div>
    </div>
</body>
</html>
