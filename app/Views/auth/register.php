<h1>Registration</h1>

<div style="background: #e6ffe6; padding: 10px; margin-bottom: 20px; border-radius: 5px;">
    <strong>✓ Pre-registration test passed!</strong> You can now complete your registration.
</div>

<?php if (isset($error)): ?>
    <p class="error"><?php echo htmlspecialchars($error); ?></p>
<?php endif; ?>
<?php if (isset($success)): ?>
    <p class="success"><?php echo htmlspecialchars($success); ?></p>
<?php endif; ?>

<form method="POST">
    <input type="email" name="email" placeholder="Email" required>
    <input type="password" name="password" placeholder="Password (min 8 chars)" required>
    <input type="password" name="confirm_password" placeholder="Confirm Password" required>
    <select name="security_question" required>
        <option value="">Select Security Question</option>
        <option value="What is 7 + 3?">What is 7 + 3?</option>
        <option value="What color is the sky on a clear day?">What color is the sky on a clear day?</option>
        <option value="How many continents are there?">How many continents are there?</option>
        <option value="What is the largest planet in our solar system?">What is the largest planet in our solar system?</option>
        <option value="What is 15 divided by 3?">What is 15 divided by 3?</option>
    </select>
    <input type="text" name="security_answer" placeholder="Security Answer" required>
    <input type="text" name="pin" placeholder="4-digit PIN" pattern="\d{4}" required>
    <label>What is the capital of France? <input type="text" name="captcha" placeholder="Answer" required></label>
    <label>What is 12 × 8? <input type="text" name="math_captcha" placeholder="Answer" required></label>
    <button type="submit">Register</button>
</form>
