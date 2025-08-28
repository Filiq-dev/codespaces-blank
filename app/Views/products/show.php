
<?php /* Product Details View */ ?>
<div class="product-detail">
    <div class="product-image-section">
        <div class="product-image-placeholder">
            <span class="image-placeholder-text">📦</span>
            <p>No Image Available</p>
        </div>
    </div>

    <div class="product-info-section">
        <div class="product-header">
            <h1 class="product-title"><?php echo htmlspecialchars($product['name']); ?></h1>
            <div class="product-price">
                <span class="price-amount">$<?php echo number_format($product['price'], 2); ?></span>
            </div>
        </div>

        <div class="product-meta">
            <span class="product-category">
                📁 <?php echo htmlspecialchars($product['category_name'] ?? 'Uncategorized'); ?>
            </span>
            <span class="product-date">
                📅 Added: <?php echo date('M j, Y', strtotime($product['created_at'])); ?>
            </span>
        </div>

        <div class="product-description">
            <h3>Description</h3>
            <p><?php echo nl2br(htmlspecialchars($product['description'])); ?></p>
        </div>

        <div class="product-actions">
            <button class="btn btn-primary btn-large">Add to Cart</button>
            <button class="btn btn-success">Buy Now</button>
            <button class="btn btn-secondary">Add to Wishlist</button>
        </div>

        <div class="product-navigation">
            <a href="/products" class="btn btn-secondary">← Back to Products</a>
        </div>
    </div>
</div>

<!-- Product Reviews Section -->
<div class="product-reviews-section">
    <div class="reviews-header">
        <h2>Customer Reviews & Ratings</h2>
        <?php if (isset($ratingStats) && $ratingStats['review_count'] > 0): ?>
            <div class="rating-summary">
                <div class="average-rating">
                    <span class="rating-number"><?php echo number_format($ratingStats['average_rating'], 1); ?></span>
                    <div class="stars">
                        <?php
                        $fullStars = floor($ratingStats['average_rating']);
                        $halfStar = $ratingStats['average_rating'] - $fullStars >= 0.5;
                        $emptyStars = 5 - $fullStars - ($halfStar ? 1 : 0);

                        for ($i = 0; $i < $fullStars; $i++) echo '⭐';
                        if ($halfStar) echo '⭐';
                        for ($i = 0; $i < $emptyStars; $i++) echo '☆';
                        ?>
                    </div>
                    <span class="review-count">(<?php echo $ratingStats['review_count']; ?> reviews)</span>
                </div>

                <?php if (isset($ratingDistribution)): ?>
                    <div class="rating-distribution">
                        <?php for ($i = 5; $i >= 1; $i--): ?>
                            <?php
                            $count = 0;
                            foreach ($ratingDistribution as $dist) {
                                if ($dist['rating'] == $i) {
                                    $count = $dist['count'];
                                    break;
                                }
                            }
                            $percentage = $ratingStats['review_count'] > 0 ? ($count / $ratingStats['review_count']) * 100 : 0;
                            ?>
                            <div class="rating-bar">
                                <span><?php echo $i; ?> star</span>
                                <div class="bar">
                                    <div class="bar-fill" style="width: <?php echo $percentage; ?>%"></div>
                                </div>
                                <span><?php echo $count; ?></span>
                            </div>
                        <?php endfor; ?>
                    </div>
                <?php endif; ?>
            </div>
        <?php endif; ?>
    </div>

    <!-- Add/Edit Review Form -->
    <?php if (isset($_SESSION['user_id'])): ?>
        <?php
        $userReview = null;
        if (isset($reviews)) {
            foreach ($reviews as $review) {
                if ($review['user_id'] == $_SESSION['user_id']) {
                    $userReview = $review;
                    break;
                }
            }
        }
        ?>
        <div class="review-form-section">
            <h3><?php echo $userReview ? 'Edit Your Review' : 'Write a Review'; ?></h3>
            <form id="reviewForm" action="/products/<?php echo $product['id']; ?>/<?php echo $userReview ? 'update-review' : 'add-review'; ?>" method="POST">
                <?php if ($userReview): ?>
                    <input type="hidden" name="review_id" value="<?php echo $userReview['id']; ?>">
                <?php endif; ?>

                <div class="form-group">
                    <label>Rating:</label>
                    <div class="rating-input">
                        <input type="hidden" name="rating" id="ratingValue" value="<?php echo $userReview['rating'] ?? 5; ?>">
                        <div class="stars" id="ratingStars">
                            <?php for ($i = 1; $i <= 5; $i++): ?>
                                <span class="star <?php echo ($userReview['rating'] ?? 5) >= $i ? 'active' : ''; ?>" data-rating="<?php echo $i; ?>">⭐</span>
                            <?php endfor; ?>
                        </div>
                    </div>
                </div>

                <div class="form-group">
                    <label for="review_text">Review (optional):</label>
                    <textarea name="review_text" id="review_text" rows="4" placeholder="Share your thoughts about this product..."><?php echo htmlspecialchars($userReview['review_text'] ?? ''); ?></textarea>
                </div>

                <button type="submit" class="btn btn-primary">
                    <?php echo $userReview ? 'Update Review' : 'Submit Review'; ?>
                </button>
                <?php if ($userReview): ?>
                    <button type="button" class="btn btn-danger" id="deleteReviewBtn">Delete Review</button>
                <?php endif; ?>
            </form>
        </div>
    <?php else: ?>
        <div class="login-prompt">
            <p>Please <a href="/login">log in</a> to write a review.</p>
        </div>
    <?php endif; ?>

    <!-- Reviews List -->
    <?php if (isset($reviews) && !empty($reviews)): ?>
        <div class="reviews-list">
            <h3>All Reviews (<?php echo count($reviews); ?>)</h3>
            <?php foreach ($reviews as $review): ?>
                <div class="review-item">
                    <div class="review-header">
                        <div class="reviewer-info">
                            <span class="reviewer-name">
                                <?php echo htmlspecialchars($review['first_name'] . ' ' . $review['last_name']); ?>
                            </span>
                            <span class="review-date">
                                <?php echo date('M j, Y', strtotime($review['created_at'])); ?>
                            </span>
                        </div>
                        <div class="review-rating">
                            <?php
                            for ($i = 1; $i <= 5; $i++) {
                                echo $i <= $review['rating'] ? '⭐' : '☆';
                            }
                            ?>
                        </div>
                    </div>
                    <?php if (!empty($review['review_text'])): ?>
                        <div class="review-text">
                            <?php echo nl2br(htmlspecialchars($review['review_text'])); ?>
                        </div>
                    <?php endif; ?>
                </div>
            <?php endforeach; ?>
        </div>
    <?php else: ?>
        <div class="no-reviews">
            <p>No reviews yet. Be the first to review this product!</p>
        </div>
    <?php endif; ?>
</div>

<?php if (!empty($relatedProducts)): ?>
<div class="related-products">
    <h3>Related Products</h3>
    <div class="related-products-grid">
        <?php foreach ($relatedProducts as $related): ?>
            <div class="related-product-card">
                <h4><a href="/products/<?php echo $related['id']; ?>"><?php echo htmlspecialchars($related['name']); ?></a></h4>
                <p>$<?php echo number_format($related['price'], 2); ?></p>
            </div>
        <?php endforeach; ?>
    </div>
</div>
<?php endif; ?>

<script>
// Review form handling
document.addEventListener('DOMContentLoaded', function() {
    const ratingStars = document.querySelectorAll('#ratingStars .star');
    const ratingValue = document.getElementById('ratingValue');
    const reviewForm = document.getElementById('reviewForm');
    const deleteReviewBtn = document.getElementById('deleteReviewBtn');

    // Handle star rating selection
    ratingStars.forEach(star => {
        star.addEventListener('click', function() {
            const rating = this.dataset.rating;
            ratingValue.value = rating;

            // Update star display
            ratingStars.forEach(s => {
                s.classList.toggle('active', s.dataset.rating <= rating);
            });
        });
    });

    // Handle review form submission
    if (reviewForm) {
        reviewForm.addEventListener('submit', function(e) {
            e.preventDefault();

            const formData = new FormData(this);

            fetch(this.action, {
                method: 'POST',
                body: formData
            })
            .then(response => response.json())
            .then(data => {
                if (data.success) {
                    alert(data.message);
                    location.reload();
                } else {
                    alert(data.error || 'An error occurred');
                }
            })
            .catch(error => {
                alert('Network error occurred');
            });
        });
    }

    // Handle review deletion
    if (deleteReviewBtn) {
        deleteReviewBtn.addEventListener('click', function() {
            if (confirm('Are you sure you want to delete your review?')) {
                const formData = new FormData();
                formData.append('review_id', document.querySelector('input[name="review_id"]').value);

                fetch('/products/<?php echo $product['id']; ?>/delete-review', {
                    method: 'POST',
                    body: formData
                })
                .then(response => response.json())
                .then(data => {
                    if (data.success) {
                        alert(data.message);
                        location.reload();
                    } else {
                        alert(data.error || 'An error occurred');
                    }
                })
                .catch(error => {
                    alert('Network error occurred');
                });
            }
        });
    }
});
</script>
