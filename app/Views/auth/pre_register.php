<h1>Pre-Registration Security Test</h1>

<div class="instructions">
    <h3>Instructions:</h3>
    <p>Before you can register for an account, you must pass this security test. Answer at least 4 out of 5 questions correctly to proceed.</p>
    <p><strong>Note:</strong> Answers are case-insensitive. Take your time and think carefully.</p>
</div>

<?php if (isset($error)): ?>
    <p class="error"><?php echo htmlspecialchars($error); ?></p>
<?php endif; ?>
<?php if (isset($success)): ?>
    <p class="success"><?php echo htmlspecialchars($success); ?></p>
    <?php if (isset($passed) && $passed): ?>
        <p><a href="/register">Click here to proceed to registration</a></p>
    <?php endif; ?>
<?php endif; ?>

<form method="POST">
    <div class="question">
        <h3>1. What is the capital of France?</h3>
        <input type="text" name="q1" placeholder="Your answer" required>
    </div>

    <div class="question">
        <h3>2. How many continents are there?</h3>
        <input type="text" name="q2" placeholder="Your answer" required>
    </div>

    <div class="question">
        <h3>3. What is 12 × 8?</h3>
        <input type="text" name="q3" placeholder="Your answer" required>
    </div>

    <div class="question">
        <h3>4. What is the largest planet in our solar system?</h3>
        <input type="text" name="q4" placeholder="Your answer" required>
    </div>

    <div class="question">
        <h3>5. What is 15 ÷ 3?</h3>
        <input type="text" name="q5" placeholder="Your answer" required>
    </div>

    <button type="submit">Submit Test</button>
</form>
