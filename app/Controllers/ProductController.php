<?php
// app/Controllers/ProductController.php
namespace App\Controllers;

use App\Models\ProductModel;
use App\Models\CategoryModel;
use App\Models\ReviewModel;

class ProductController extends BaseController {
    public function index() {
        $productModel = new ProductModel($this->config);
        $categoryModel = new CategoryModel($this->config);
        $reviewModel = new ReviewModel($this->config);
        
        $products = $productModel->getAll();
        $categories = $categoryModel->getAll();
        
        // Add rating information to each product
        foreach ($products as &$product) {
            $ratingStats = $reviewModel->getProductRating($product['id']);
            $product['average_rating'] = $ratingStats['average_rating'] ?? 0;
            $product['review_count'] = $ratingStats['review_count'] ?? 0;
        }
        
        $this->render('products/index', ['products' => $products, 'categories' => $categories]);
    }

    public function show($id) {
        $productModel = new ProductModel($this->config);
        $reviewModel = new ReviewModel($this->config);
        $product = $productModel->getById($id);
        
        if (!$product) {
            http_response_code(404);
            echo 'Product not found';
            return;
        }

        // Get product reviews and rating
        $reviews = $reviewModel->getProductReviews($id);
        $ratingStats = $reviewModel->getProductRating($id);
        $ratingDistribution = $reviewModel->getRatingDistribution($id);

        // Get related products from the same category
        $relatedProducts = [];
        if (!empty($product['category_id'])) {
            $relatedProducts = $productModel->getByCategory($product['category_id']);
            // Remove current product from related products
            $relatedProducts = array_filter($relatedProducts, function($p) use ($id) {
                return $p['id'] != $id;
            });
            // Limit to 4 related products
            $relatedProducts = array_slice($relatedProducts, 0, 4);
        }

        $this->render('products/show', [
            'product' => $product,
            'relatedProducts' => $relatedProducts,
            'reviews' => $reviews,
            'ratingStats' => $ratingStats,
            'ratingDistribution' => $ratingDistribution
        ]);
    }

    public function category($id) {
        $productModel = new ProductModel($this->config);
        $categoryModel = new CategoryModel($this->config);
        $products = $productModel->getByCategory($id);
        $category = $categoryModel->getById($id);
        $this->render('products/category', ['products' => $products, 'category' => $category]);
    }

    public function addReview($id) {
        // Check if user is logged in
        if (!isset($_SESSION['user_id'])) {
            http_response_code(401);
            echo json_encode(['error' => 'Authentication required']);
            return;
        }

        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            http_response_code(405);
            echo json_encode(['error' => 'Method not allowed']);
            return;
        }

        $reviewModel = new ReviewModel($this->config);
        $userId = $_SESSION['user_id'];
        $rating = (int)($_POST['rating'] ?? 0);
        $reviewText = trim($_POST['review_text'] ?? '');

        // Validate input
        if ($rating < 1 || $rating > 5) {
            http_response_code(400);
            echo json_encode(['error' => 'Rating must be between 1 and 5']);
            return;
        }

        try {
            $reviewId = $reviewModel->addReview($id, $userId, $rating, $reviewText);
            echo json_encode([
                'success' => true,
                'review_id' => $reviewId,
                'message' => 'Review added successfully'
            ]);
        } catch (Exception $e) {
            http_response_code(400);
            echo json_encode(['error' => $e->getMessage()]);
        }
    }

    public function updateReview($id) {
        // Check if user is logged in
        if (!isset($_SESSION['user_id'])) {
            http_response_code(401);
            echo json_encode(['error' => 'Authentication required']);
            return;
        }

        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            http_response_code(405);
            echo json_encode(['error' => 'Method not allowed']);
            return;
        }

        $reviewModel = new ReviewModel($this->config);
        $userId = $_SESSION['user_id'];
        $reviewId = (int)($_POST['review_id'] ?? 0);
        $rating = (int)($_POST['rating'] ?? 0);
        $reviewText = trim($_POST['review_text'] ?? '');

        // Validate input
        if ($rating < 1 || $rating > 5) {
            http_response_code(400);
            echo json_encode(['error' => 'Rating must be between 1 and 5']);
            return;
        }

        try {
            $success = $reviewModel->updateReview($reviewId, $userId, $rating, $reviewText);
            if ($success) {
                echo json_encode([
                    'success' => true,
                    'message' => 'Review updated successfully'
                ]);
            } else {
                http_response_code(403);
                echo json_encode(['error' => 'Could not update review']);
            }
        } catch (Exception $e) {
            http_response_code(400);
            echo json_encode(['error' => $e->getMessage()]);
        }
    }

    public function deleteReview($id) {
        // Check if user is logged in
        if (!isset($_SESSION['user_id'])) {
            http_response_code(401);
            echo json_encode(['error' => 'Authentication required']);
            return;
        }

        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            http_response_code(405);
            echo json_encode(['error' => 'Method not allowed']);
            return;
        }

        $reviewModel = new ReviewModel($this->config);
        $userId = $_SESSION['user_id'];
        $reviewId = (int)($_POST['review_id'] ?? 0);

        try {
            $success = $reviewModel->deleteReview($reviewId, $userId);
            if ($success) {
                echo json_encode([
                    'success' => true,
                    'message' => 'Review deleted successfully'
                ]);
            } else {
                http_response_code(403);
                echo json_encode(['error' => 'Could not delete review']);
            }
        } catch (Exception $e) {
            http_response_code(400);
            echo json_encode(['error' => $e->getMessage()]);
        }
    }
}
