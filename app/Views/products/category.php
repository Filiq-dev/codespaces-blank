<h1><?php echo htmlspecialchars($category['name']); ?> Products</h1>

<div class="card">
    <div class="card-header">
        <?php echo htmlspecialchars($category['name']); ?> Category
        <?php if (!empty($category['description'])): ?>
            <div style="font-size: 14px; color: var(--text-secondary); margin-top: 5px;">
                <?php echo htmlspecialchars($category['description']); ?>
            </div>
        <?php endif; ?>
    </div>

    <?php if (empty($products)): ?>
        <div style="text-align: center; padding: 40px; color: var(--text-muted);">
            <p>No products in this category yet.</p>
            <p style="margin-top: 10px;">Check back later for new products!</p>
        </div>
    <?php else: ?>
        <div style="display: grid; grid-template-columns: repeat(auto-fill, minmax(300px, 1fr)); gap: 20px; margin-top: 20px;">
            <?php foreach ($products as $product): ?>
                <div class="card" style="margin-bottom: 0;">
                    <h3 style="margin-bottom: 10px;">
                        <a href="/products/<?php echo $product['id']; ?>" style="color: var(--primary-color); text-decoration: none;">
                            <?php echo htmlspecialchars($product['name']); ?>
                        </a>
                    </h3>
                    <p style="color: var(--text-secondary); margin-bottom: 10px;"><?php echo htmlspecialchars($product['description']); ?></p>
                    <div style="display: flex; justify-content: space-between; align-items: center;">
                        <span style="font-size: 18px; font-weight: bold; color: var(--success-color);">
                            $<?php echo number_format($product['price'], 2); ?>
                        </span>
                    </div>
                    <p style="margin-top: 10px; font-size: 12px; color: var(--text-muted);">
                        Added: <?php echo date('M j, Y', strtotime($product['created_at'])); ?>
                    </p>
                </div>
            <?php endforeach; ?>
        </div>
    <?php endif; ?>
</div>
