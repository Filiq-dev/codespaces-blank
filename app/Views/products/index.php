<h1>Marketplace Products</h1>

<div class="card">
    <div class="card-header">
        All Products
        <span class="product-count">(<?php echo count($products); ?> products)</span>
    </div>

    <?php if (!empty($products)): ?>
        <div class="products-grid">
            <?php foreach ($products as $product): ?>
                <div class="product-card">
                    <div class="product-header">
                        <h3 class="product-title">
                            <a href="/products/<?php echo $product['id']; ?>">
                                <?php echo htmlspecialchars($product['name']); ?>
                            </a>
                        </h3>
                        <div class="product-price">
                            $<?php echo number_format($product['price'], 2); ?>
                        </div>
                    </div>

                    <div class="product-description">
                        <?php echo htmlspecialchars(substr($product['description'], 0, 100)); ?>
                        <?php if (strlen($product['description']) > 100): ?>...<?php endif; ?>
                    </div>

                    <div class="product-footer">
                        <span class="product-category">
                            📁 <?php echo htmlspecialchars($product['category_name'] ?? 'Uncategorized'); ?>
                        </span>
                        <?php if (isset($product['average_rating']) && $product['average_rating'] > 0): ?>
                            <div class="product-rating">
                                <span class="rating-stars">
                                    <?php
                                    $fullStars = floor($product['average_rating']);
                                    $halfStar = $product['average_rating'] - $fullStars >= 0.5;
                                    $emptyStars = 5 - $fullStars - ($halfStar ? 1 : 0);

                                    for ($i = 0; $i < $fullStars; $i++) echo '⭐';
                                    if ($halfStar) echo '⭐';
                                    for ($i = 0; $i < $emptyStars; $i++) echo '☆';
                                    ?>
                                </span>
                                <span class="rating-number">(<?php echo number_format($product['average_rating'], 1); ?>)</span>
                                <?php if ($product['review_count'] > 0): ?>
                                    <span class="review-count"><?php echo $product['review_count']; ?> reviews</span>
                                <?php endif; ?>
                            </div>
                        <?php endif; ?>
                        <span class="product-date">
                            📅 <?php echo date('M j, Y', strtotime($product['created_at'])); ?>
                        </span>
                    </div>

                    <div class="product-actions">
                        <a href="/products/<?php echo $product['id']; ?>" class="btn btn-primary btn-small">View Details</a>
                    </div>
                </div>
            <?php endforeach; ?>
        </div>
    <?php else: ?>
        <div class="no-products">
            <p>🔍 No products available at the moment.</p>
        </div>
    <?php endif; ?>
</div>
