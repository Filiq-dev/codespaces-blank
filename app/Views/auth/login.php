<h1>Login</h1>

<?php if (isset($error)): ?>
    <p class="error"><?php echo htmlspecialchars($error); ?></p>
<?php endif; ?>
<?php if (isset($success)): ?>
    <p class="success"><?php echo htmlspecialchars($success); ?></p>
<?php endif; ?>

<form method="POST">
    <input type="email" name="email" placeholder="Email" required>
    <input type="password" name="password" placeholder="Password" required>
    <label>What is the capital of France? <input type="text" name="captcha" placeholder="Answer" required></label>
    <label>What is 12 × 8? <input type="text" name="math_captcha" placeholder="Answer" required></label>
    <button type="submit">Login</button>
</form>

<p><a href="/forgot-password">Forgot Password?</a></p>
