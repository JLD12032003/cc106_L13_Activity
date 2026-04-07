<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>ISKOLAR - Dashboard</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        body { background: #f8f9fa; }
        .navbar { background: linear-gradient(135deg, #667eea 0%, #764ba2 100%); box-shadow: 0 2px 10px rgba(0,0,0,0.1); }
        .navbar-brand { font-weight: 700; font-size: 24px; color: white !important; }
        .dashboard-header { background: linear-gradient(135deg, #667eea 0%, #764ba2 100%); color: white; padding: 40px 20px; border-radius: 12px; margin-bottom: 30px; }
        .dashboard-header h1 { font-size: 32px; font-weight: 700; margin-bottom: 10px; }
        .dashboard-header p { font-size: 16px; opacity: 0.9; margin: 0; }
        .welcome-card { background: white; border-radius: 12px; padding: 30px; box-shadow: 0 5px 15px rgba(0,0,0,0.08); margin-bottom: 20px; }
        .welcome-card h3 { color: #667eea; font-weight: 700; font-size: 20px; margin-bottom: 15px; }
        .welcome-card p { color: #666; font-size: 15px; line-height: 1.6; margin-bottom: 20px; }
        .feature-list { list-style: none; padding: 0; }
        .feature-list li { padding: 10px 0; color: #555; font-size: 14px; }
        .feature-list li::before { content: '✓ '; color: #667eea; font-weight: 700; margin-right: 10px; }
        .btn-logout { background: #667eea; border: none; border-radius: 8px; padding: 12px 30px; font-weight: 600; color: white; cursor: pointer; transition: all 0.3s; display: inline-block; text-decoration: none; }
        .btn-logout:hover { background: #764ba2; transform: translateY(-2px); box-shadow: 0 5px 15px rgba(102, 126, 234, 0.4); color: white; }
    </style>
</head>
<body>
    <nav class="navbar navbar-expand-lg">
        <div class="container">
            <span class="navbar-brand">🎓 ISKOLAR</span>
            <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav" aria-controls="navbarNav" aria-expanded="false" aria-label="Toggle navigation">
                <span class="navbar-toggler-icon"></span>
            </button>
            <div class="collapse navbar-collapse justify-content-end" id="navbarNav">
                <a href="index.php?action=logout" class="btn-logout">Logout</a>
            </div>
        </div>
    </nav>
    
    <div class="container mt-5 mb-5">
        <div class="dashboard-header">
            <h1>Welcome, <?= htmlspecialchars($user['fullname'] ?? ($_SESSION['email'] ?? 'Scholar')); ?>!</h1>
            <p>Your Scholarship Journey Starts Here</p>
        </div>
        
        <div class="welcome-card">
            <h3>🌟 Welcome to ISKOLAR</h3>
            <p>You have successfully logged in and verified your email. You're now ready to explore scholarship opportunities and manage your applications.</p>
            
            <h5 style="color: #667eea; font-weight: 600; margin-top: 25px; margin-bottom: 15px;">Platform Features:</h5>
            <ul class="feature-list">
                <li>Find and explore scholarship opportunities from top institutions</li>
                <li>Track your application status in real-time</li>
                <li>Secure document management and submission</li>
                <li>Connect with crowdfunding supporters</li>
                <li>Access your personalized dashboard</li>
            </ul>
            
            <p style="color: #999; font-size: 13px; margin-top: 25px; margin-bottom: 0;">Last login: <?= date('M d, Y h:i A') ?></p>
        </div>
    </div>
</body>
</html>
