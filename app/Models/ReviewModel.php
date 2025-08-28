<?php
/**
 * Review Model
 * Handles product reviews and ratings
 */

namespace App\Models;

use App\Database;

class ReviewModel
{
    private $db;

    public function __construct($config)
    {
        $this->db = new Database($config);
    }

    /**
     * Get all reviews for a product
     */
    public function getProductReviews($productId)
    {
        $stmt = $this->db->query("
            SELECT r.*, u.first_name, u.last_name, u.email
            FROM product_reviews r
            JOIN users u ON r.user_id = u.id
            WHERE r.product_id = ?
            ORDER BY r.created_at DESC
        ", [$productId]);
        return $stmt->fetchAll(\PDO::FETCH_ASSOC);
    }

    /**
     * Get a specific review
     */
    public function getReview($reviewId)
    {
        $stmt = $this->db->query("
            SELECT r.*, u.first_name, u.last_name, u.email, p.name as product_name
            FROM product_reviews r
            JOIN users u ON r.user_id = u.id
            JOIN products p ON r.product_id = p.id
            WHERE r.id = ?
        ", [$reviewId]);
        return $stmt->fetch(\PDO::FETCH_ASSOC);
    }

    /**
     * Add a new review
     */
    public function addReview($productId, $userId, $rating, $reviewText = null)
    {
        // Check if user already reviewed this product
        $existing = $this->getUserReview($productId, $userId);
        if ($existing) {
            throw new \Exception("You have already reviewed this product");
        }

        $stmt = $this->db->query("
            INSERT INTO product_reviews (product_id, user_id, rating, review_text)
            VALUES (?, ?, ?, ?)
        ", [$productId, $userId, $rating, $reviewText]);

        // Update product rating statistics
        $this->updateProductRating($productId);

        return $this->db->query("SELECT last_insert_rowid()")->fetchColumn();
    }

    /**
     * Update an existing review
     */
    public function updateReview($reviewId, $userId, $rating, $reviewText = null)
    {
        $stmt = $this->db->query("
            UPDATE product_reviews
            SET rating = ?, review_text = ?, updated_at = CURRENT_TIMESTAMP
            WHERE id = ? AND user_id = ?
        ", [$rating, $reviewText, $reviewId, $userId]);

        if ($stmt->rowCount() > 0) {
            // Update product rating statistics
            $review = $this->getReview($reviewId);
            $this->updateProductRating($review['product_id']);
            return true;
        }

        return false;
    }

    /**
     * Delete a review
     */
    public function deleteReview($reviewId, $userId)
    {
        $review = $this->getReview($reviewId);
        if (!$review || $review['user_id'] != $userId) {
            return false;
        }

        $stmt = $this->db->query("DELETE FROM product_reviews WHERE id = ? AND user_id = ?", [$reviewId, $userId]);

        if ($stmt->rowCount() > 0) {
            // Update product rating statistics
            $this->updateProductRating($review['product_id']);
        }

        return $stmt->rowCount() > 0;
    }

    /**
     * Get user's review for a product
     */
    public function getUserReview($productId, $userId)
    {
        $stmt = $this->db->query("
            SELECT * FROM product_reviews
            WHERE product_id = ? AND user_id = ?
        ", [$productId, $userId]);
        return $stmt->fetch(\PDO::FETCH_ASSOC);
    }

    /**
     * Update product rating statistics
     */
    private function updateProductRating($productId)
    {
        // Calculate average rating and review count
        $stmt = $this->db->query("
            SELECT
                AVG(rating) as avg_rating,
                COUNT(*) as review_count
            FROM product_reviews
            WHERE product_id = ?
        ", [$productId]);
        $stats = $stmt->fetch(\PDO::FETCH_ASSOC);

        // Update product with new statistics
        $this->db->query("
            UPDATE products
            SET average_rating = ?, review_count = ?
            WHERE id = ?
        ", [
            round($stats['avg_rating'], 1),
            $stats['review_count'],
            $productId
        ]);
    }

    /**
     * Get average rating for a product
     */
    public function getProductRating($productId)
    {
        $stmt = $this->db->query("
            SELECT average_rating, review_count
            FROM products
            WHERE id = ?
        ", [$productId]);
        return $stmt->fetch(\PDO::FETCH_ASSOC);
    }

    /**
     * Get rating distribution for a product
     */
    public function getRatingDistribution($productId)
    {
        $stmt = $this->db->query("
            SELECT rating, COUNT(*) as count
            FROM product_reviews
            WHERE product_id = ?
            GROUP BY rating
            ORDER BY rating DESC
        ", [$productId]);
        return $stmt->fetchAll(\PDO::FETCH_ASSOC);
    }
}
