<?php
// Set page data
$pageTitle = $config['app_name'] . ' - Home';
$pageSubtitle = 'Welcome to our secure marketplace';
?>

<div class="card">
    <h2><?php echo htmlspecialchars($data['message']); ?></h2>
    <p>This is a fast PHP marketplace website with lightweight MVC and advanced security systems.</p>

    <div style="margin-top: 20px;">
        <?php if ($user): ?>
            <a href="/dashboard" class="btn btn-primary">Go to Dashboard</a>
            <a href="/products" class="btn btn-success">Browse Products</a>
        <?php else: ?>
            <a href="/login" class="btn btn-primary">Login</a>
            <a href="/pre-register" class="btn btn-success">Create Account</a>
        <?php endif; ?>
    </div>
</div>

<div class="card">
    <h3>🔒 Security Features</h3>
    <ul style="color: var(--text-secondary);">
        <li>Advanced pre-registration security test</li>
        <li>Dual CAPTCHA protection</li>
        <li>Password hashing with bcrypt</li>
        <li>Security questions & PIN verification</li>
        <li>Session-based authentication</li>
    </ul>
</div>
