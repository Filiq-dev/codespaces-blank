
<?php /* Dashboard View */ ?>
<h1>Welcome to Your Dashboard</h1>
<div class="dashboard-grid">
    <div class="card">
        <h3>👤 Profile Information</h3>
        <p><strong>Name:</strong> <?php echo htmlspecialchars(($user['first_name'] ?? '') . ' ' . ($user['last_name'] ?? '')); ?></p>
        <p><strong>Email:</strong> <?php echo htmlspecialchars($user['email']); ?></p>
        <p><strong>Member Since:</strong> <?php echo htmlspecialchars($stats['member_since']); ?></p>
    </div>
    <div class="card">
        <h3>📦 Order History</h3>
        <div class="stat"><?php echo $stats['total_orders']; ?></div>
        <p>Total Orders</p>
        <p><em>Order system coming soon!</em></p>
    </div>
    <div class="card">
        <h3>🏪 My Products</h3>
        <div class="stat"><?php echo $stats['total_products']; ?></div>
        <p>Products Listed</p>
        <p><em>Product management coming soon!</em></p>
    </div>
    <div class="card">
        <h3>🔒 Account Security</h3>
        <p>Security Question: <?php echo htmlspecialchars($user['security_question']); ?></p>
        <p>PIN: <?php echo str_repeat('•', 4); ?> (Last 4 digits)</p>
        <p><a href="/forgot-password">Change Password</a></p>
    </div>
</div>
<div class="dashboard-grid" style="margin-top: 20px;">
    <div class="card">
        <h3>🚀 Quick Actions</h3>
        <ul>
            <li><a href="/profile/edit">Update Profile</a></li>
            <li><a href="/products">Browse Marketplace</a></li>
            <li><a href="/about">About Us</a></li>
        </ul>
    </div>
    <div class="card">
        <h3>📊 Account Activity</h3>
        <p>Last Login: <?php echo date('M j, Y g:i A'); ?></p>
        <p>Account Status: Active</p>
        <p>Security Level: High</p>
    </div>
</div>
