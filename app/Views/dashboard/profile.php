
<?php /* Profile View */ ?>
<h1>My Profile</h1>
<div class="profile-section">
    <h2>👤 Personal Information</h2>
    <div class="profile-field">
        <label>First Name:</label>
        <span><?php echo htmlspecialchars($user['first_name'] ?? 'Not set'); ?></span>
    </div>
    <div class="profile-field">
        <label>Last Name:</label>
        <span><?php echo htmlspecialchars($user['last_name'] ?? 'Not set'); ?></span>
    </div>
    <div class="profile-field">
        <label>Email:</label>
        <span><?php echo htmlspecialchars($user['email']); ?></span>
    </div>
    <div class="profile-field">
        <label>Phone:</label>
        <span><?php echo htmlspecialchars($user['phone'] ?? 'Not set'); ?></span>
    </div>
</div>
<div class="profile-section">
    <h2>🏠 Address Information</h2>
    <div class="profile-field">
        <label>Address:</label>
        <span><?php echo htmlspecialchars($user['address'] ?? 'Not set'); ?></span>
    </div>
    <div class="profile-field">
        <label>City:</label>
        <span><?php echo htmlspecialchars($user['city'] ?? 'Not set'); ?></span>
    </div>
    <div class="profile-field">
        <label>Country:</label>
        <span><?php echo htmlspecialchars($user['country'] ?? 'Not set'); ?></span>
    </div>
</div>
<div class="profile-section">
    <h2>📝 About Me</h2>
    <div class="profile-field">
        <label>Bio:</label>
        <span><?php echo htmlspecialchars($user['bio'] ?? 'No bio set'); ?></span>
    </div>
</div>
<div class="profile-section">
    <h2>🔒 Security Information</h2>
    <div class="profile-field">
        <label>Security Question:</label>
        <span><?php echo htmlspecialchars($user['security_question']); ?></span>
    </div>
    <div class="profile-field">
        <label>PIN:</label>
        <span><?php echo str_repeat('•', 4); ?> (Last 4 digits)</span>
    </div>
    <div class="profile-field">
        <label>Member Since:</label>
        <span><?php echo date('F j, Y', strtotime($user['created_at'])); ?></span>
    </div>
</div>
<div style="text-align: center; margin-top: 30px;">
    <a href="/profile/edit" style="padding: 12px 24px; background: #28a745; color: white; text-decoration: none; border-radius: 5px; font-size: 16px;">Edit Profile</a>
</div>
