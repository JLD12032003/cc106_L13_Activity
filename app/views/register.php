<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>ISKOLAR - Create Account</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        body { background: linear-gradient(135deg, #667eea 0%, #764ba2 100%); min-height: 100vh; display: flex; align-items: center; }
        .register-container { background: white; border-radius: 12px; box-shadow: 0 10px 40px rgba(0,0,0,0.1); padding: 40px; max-width: 450px; }
        .brand { text-align: center; margin-bottom: 30px; }
        .brand h1 { color: #667eea; font-weight: 700; font-size: 32px; margin-bottom: 8px; }
        .brand p { color: #666; font-size: 14px; margin: 0; }
        .form-control { border: 1px solid #ddd; border-radius: 8px; padding: 12px; font-size: 14px; margin-bottom: 12px; }
        .form-control:focus { border-color: #667eea; box-shadow: 0 0 0 0.2rem rgba(102, 126, 234, 0.25); }
        .btn-register { background: #667eea; border: none; border-radius: 8px; padding: 12px; font-weight: 600; color: white; width: 100%; margin-top: 10px; cursor: pointer; transition: all 0.3s; }
        .btn-register:hover { background: #764ba2; transform: translateY(-2px); box-shadow: 0 5px 15px rgba(102, 126, 234, 0.4); }
        .footer-links { text-align: center; margin-top: 25px; font-size: 14px; }
        .footer-links a { color: #667eea; text-decoration: none; }
        .footer-links a:hover { text-decoration: underline; }
        .alert { border-radius: 8px; border: none; font-size: 14px; }
    </style>
</head>
<body>
    <div class="container register-container">
        <div class="brand">
            <h1>ISKOLAR</h1>
            <p>Create Your Account</p>
        </div>
        
        <form method="POST">
            <input type="text" name="fullname" class="form-control" placeholder="Full Name" value="<?= isset($fullname) ? htmlspecialchars($fullname) : '' ?>" required>
            <input type="email" name="email" class="form-control" placeholder="Email Address" value="<?= isset($email) ? htmlspecialchars($email) : '' ?>" required>
            <input type="password" name="password" class="form-control" placeholder="Password (min 6 characters)" required>
            <button type="submit" class="btn-register">Create Account</button>
        </form>
        
        <?php if (!empty($error)): ?>
            <div class="alert alert-danger mt-3" role="alert"><?= htmlspecialchars($error) ?></div>
        <?php endif; ?>
        <?php if (!empty($success)): ?>
            <div class="alert alert-success mt-3" role="alert"><?= htmlspecialchars($success) ?></div>
        <?php endif; ?>
        
        <div class="footer-links">
            <p>Already have an account? <a href="index.php?action=login">Sign In</a></p>
        </div>
    </div>
</body>
</html>
