<h1>Forgot Password</h1>

<?php if (isset($error)): ?>
    <p class="error"><?php echo htmlspecialchars($error); ?></p>
<?php endif; ?>
<?php if (isset($success)): ?>
    <p class="success"><?php echo htmlspecialchars($success); ?></p>
<?php endif; ?>

<form method="POST">
    <input type="email" name="email" placeholder="Email" value="<?php echo htmlspecialchars($_POST['email'] ?? ''); ?>" required>
    <?php if (isset($security_question)): ?>
        <p><strong>Security Question:</strong> <?php echo htmlspecialchars($security_question); ?></p>
        <input type="text" name="security_answer" placeholder="Security Answer" required>
        <input type="password" name="new_password" placeholder="New Password" required>
        <input type="text" name="pin" placeholder="4-digit PIN" required>
    <?php endif; ?>
    <button type="submit"><?php echo isset($security_question) ? 'Reset Password' : 'Get Security Question'; ?></button>
</form>
