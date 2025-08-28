<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?php echo htmlspecialchars($pageTitle ?? $config['app_name']); ?></title>
    <style>
        /* Dark Theme CSS */
        :root {
            --primary-bg: #1a1a1a;
            --secondary-bg: #2d2d2d;
            --accent-bg: #3d3d3d;
            --text-primary: #ffffff;
            --text-secondary: #cccccc;
            --text-muted: #888888;
            --primary-color: #007bff;
            --primary-hover: #0056b3;
            --success-color: #28a745;
            --success-hover: #218838;
            --danger-color: #dc3545;
            --danger-hover: #c82333;
            --warning-color: #ffc107;
            --border-color: #404040;
        }

        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        body {
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            background-color: var(--primary-bg);
            color: var(--text-primary);
            line-height: 1.6;
            min-height: 100vh;
        }

        /* Header Styles */
        .header {
            background-color: var(--secondary-bg);
            border-bottom: 1px solid var(--border-color);
            position: sticky;
            top: 0;
            z-index: 1000;
        }

        .header-content {
            max-width: 1200px;
            margin: 0 auto;
            padding: 0 20px;
            display: flex;
            justify-content: space-between;
            align-items: center;
            height: 70px;
            gap: 20px;
        }

        .logo {
            font-size: 24px;
            font-weight: bold;
            color: var(--primary-color);
            text-decoration: none;
            flex-shrink: 0;
        }

        .search-bar {
            flex: 1;
            max-width: 400px;
            margin: 0 20px;
        }

        .search-form {
            position: relative;
            width: 100%;
        }

        .search-input {
            width: 100%;
            padding: 10px 45px 10px 15px;
            background-color: var(--primary-bg);
            border: 1px solid var(--border-color);
            border-radius: 25px;
            color: var(--text-primary);
            font-size: 14px;
            transition: all 0.3s ease;
        }

        .search-input:focus {
            outline: none;
            border-color: var(--primary-color);
            background-color: var(--secondary-bg);
        }

        .search-btn {
            position: absolute;
            right: 10px;
            top: 50%;
            transform: translateY(-50%);
            background: none;
            border: none;
            color: var(--text-muted);
            cursor: pointer;
            padding: 8px;
            border-radius: 50%;
            transition: all 0.3s ease;
        }

        .search-btn:hover {
            color: var(--primary-color);
            background-color: var(--accent-bg);
        }

        .logo:hover {
            color: var(--primary-hover);
        }

        /* Navigation */
        .navbar {
            display: flex;
            align-items: center;
            gap: 20px;
        }

        .nav-links {
            display: flex;
            align-items: center;
            gap: 15px;
        }

        .nav-links a, .btn {
            padding: 8px 16px;
            text-decoration: none;
            border-radius: 6px;
            font-weight: 500;
            transition: all 0.3s ease;
            border: none;
            cursor: pointer;
            font-size: 14px;
        }

        .nav-links a {
            color: var(--text-secondary);
            background: transparent;
        }

        .nav-links a:hover {
            color: var(--text-primary);
            background-color: var(--accent-bg);
        }

        .btn-primary {
            background-color: var(--primary-color);
            color: white;
        }

        .btn-primary:hover {
            background-color: var(--primary-hover);
        }

        .btn-success {
            background-color: var(--success-color);
            color: white;
        }

        .btn-success:hover {
            background-color: var(--success-hover);
        }

        .btn-danger {
            background-color: var(--danger-color);
            color: white;
        }

        .btn-danger:hover {
            background-color: var(--danger-hover);
        }

        .user-info {
            display: flex;
            align-items: center;
            gap: 10px;
            color: var(--text-secondary);
        }

        .user-avatar {
            width: 32px;
            height: 32px;
            background-color: var(--primary-color);
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            color: white;
            font-weight: bold;
        }

        /* Sidebar Styles */
        .sidebar {
            background-color: var(--secondary-bg);
            border-right: 1px solid var(--border-color);
            width: 280px;
            position: fixed;
            top: 70px;
            left: 0;
            height: calc(100vh - 70px);
            overflow-y: auto;
            padding: 20px;
            transition: transform 0.3s ease;
            z-index: 999;
        }

        .sidebar-header {
            margin-bottom: 20px;
            padding-bottom: 15px;
            border-bottom: 1px solid var(--border-color);
        }

        .sidebar-title {
            font-size: 18px;
            font-weight: 600;
            color: var(--text-primary);
            margin-bottom: 5px;
        }

        .sidebar-subtitle {
            font-size: 12px;
            color: var(--text-muted);
        }

        .category-list {
            list-style: none;
        }

        .category-item {
            margin-bottom: 5px;
        }

        .category-link {
            display: block;
            padding: 10px 15px;
            color: var(--text-secondary);
            text-decoration: none;
            border-radius: 6px;
            transition: all 0.3s ease;
            font-size: 14px;
        }

        .category-link:hover {
            background-color: var(--accent-bg);
            color: var(--text-primary);
        }

        .category-link.active {
            background-color: var(--primary-color);
            color: white;
        }

        .category-parent {
            position: relative;
        }

        .category-toggle {
            display: inline-block;
            width: 16px;
            height: 16px;
            margin-right: 8px;
            cursor: pointer;
            transition: transform 0.3s ease;
            color: var(--text-muted);
        }

        /* Hide checkbox but keep it functional */
        .category-checkbox {
            display: none;
        }

        /* Default state - collapsed */
        .subcategory-list {
            max-height: 0;
            overflow: hidden;
            transition: max-height 0.3s ease;
        }

        /* Expanded state when checkbox is checked */
        .category-checkbox:checked ~ .subcategory-list {
            max-height: 500px;
        }

        .category-checkbox:checked ~ .category-link + .category-toggle {
            transform: rotate(90deg);
        }

        /* PHP-controlled expanded state */
        .subcategory-list.expanded {
            max-height: 500px;
        }

        .category-toggle.expanded {
            transform: rotate(90deg);
        }

        .subcategory-link {
            display: block;
            padding: 6px 15px;
            color: var(--text-secondary);
            text-decoration: none;
            border-radius: 4px;
            transition: all 0.3s ease;
            font-size: 13px;
            margin-bottom: 2px;
        }

        .subcategory-link:hover {
            background-color: var(--accent-bg);
            color: var(--text-primary);
        }

        .subcategory-link.active {
            background-color: var(--primary-color);
            color: white;
        }

        .sidebar-section {
            margin-top: 30px;
            padding-top: 20px;
            border-top: 1px solid var(--border-color);
        }

        .sidebar-section-title {
            font-size: 14px;
            font-weight: 600;
            color: var(--text-muted);
            margin-bottom: 10px;
            text-transform: uppercase;
            letter-spacing: 0.5px;
        }

        .quick-link {
            display: block;
            padding: 8px 15px;
            color: var(--text-secondary);
            text-decoration: none;
            border-radius: 6px;
            transition: all 0.3s ease;
            font-size: 13px;
            margin-bottom: 5px;
        }

        .product-count {
            font-size: 14px;
            color: var(--text-muted);
            font-weight: normal;
        }

        .products-grid {
            display: flex;
            flex-wrap: wrap;
            gap: 20px;
            margin-top: 20px;
            width: 100%;
            box-sizing: border-box;
        }

        .product-card {
            background-color: var(--secondary-bg);
            border: 1px solid var(--border-color);
            border-radius: 8px;
            padding: 20px;
            transition: all 0.3s ease;
            flex: 1 1 300px;
            min-width: 280px;
            max-width: 100%;
            box-sizing: border-box;
        }

        .product-card:hover {
            border-color: var(--primary-color);
            transform: translateY(-2px);
            box-shadow: 0 4px 12px rgba(0, 0, 0, 0.15);
        }

        .product-header {
            display: flex;
            justify-content: space-between;
            align-items: flex-start;
            margin-bottom: 12px;
            gap: 15px;
        }

        .product-title {
            font-size: 18px;
            font-weight: 600;
            margin: 0;
            flex: 1;
        }

        .product-title a {
            color: var(--text-primary);
            text-decoration: none;
        }

        .product-title a:hover {
            color: var(--primary-color);
        }

        .product-price {
            font-size: 20px;
            font-weight: bold;
            color: var(--success-color);
            flex-shrink: 0;
        }

        .product-description {
            color: var(--text-secondary);
            margin-bottom: 15px;
            line-height: 1.5;
        }

        .product-footer {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 15px;
            font-size: 12px;
            color: var(--text-muted);
        }

        .product-category {
            background-color: var(--accent-bg);
            padding: 4px 8px;
            border-radius: 12px;
        }

        .product-rating {
            display: flex;
            align-items: center;
            gap: 8px;
            font-size: 14px;
            color: var(--text-secondary);
        }

        .rating-stars {
            font-size: 12px;
        }

        .rating-number {
            font-weight: 600;
            color: var(--success-color);
        }

        .review-count {
            color: var(--text-muted);
            font-size: 12px;
        }

        .no-products {
            text-align: center;
            padding: 60px 20px;
            color: var(--text-muted);
        }

        .no-products p {
            margin-bottom: 10px;
            font-size: 16px;
        }

        /* Main Content with Sidebar */
        .main-content {
            max-width: 1200px;
            margin: 0 auto;
            padding: 40px 20px;
            min-height: calc(100vh - 140px);
            margin-left: 300px;
        }

        .content-wrapper {
            display: flex;
            min-height: calc(100vh - 70px);
        }

        /* Mobile Sidebar */
        .sidebar-toggle {
            display: none;
            background: none;
            border: none;
            color: var(--text-primary);
            font-size: 20px;
            cursor: pointer;
            padding: 10px;
        }

        /* Show mobile toggle only on mobile */
        @media (max-width: 768px) {
            .sidebar-toggle {
                display: block;
            }
        }

        /* Hide mobile sidebar checkbox */
        .mobile-sidebar-checkbox {
            display: none;
        }

        /* Default sidebar state - hidden on mobile */
        .sidebar {
            transform: translateX(-100%);
            width: 280px;
        }

        /* Show sidebar on desktop */
        @media (min-width: 769px) {
            .sidebar {
                transform: translateX(0);
            }
        }

        /* Show sidebar when checkbox is checked (mobile) */
        .mobile-sidebar-checkbox:checked ~ .sidebar {
            transform: translateX(0);
        }

        .mobile-sidebar-checkbox:checked ~ .sidebar-overlay {
            display: block;
        }

        .sidebar-overlay {
            display: none;
            position: fixed;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            background: rgba(0, 0, 0, 0.5);
            z-index: 998;
        }

        /* Show overlay when mobile sidebar is open */
        .mobile-sidebar-checkbox:checked ~ .sidebar-overlay {
            display: block;
        }

        .page-header {
            margin-bottom: 30px;
            padding-bottom: 20px;
            border-bottom: 1px solid var(--border-color);
        }

        .page-title {
            font-size: 32px;
            font-weight: 300;
            color: var(--text-primary);
            margin-bottom: 10px;
        }

        .page-subtitle {
            color: var(--text-secondary);
            font-size: 16px;
        }

        /* Cards and Content */
        .card {
            background-color: var(--secondary-bg);
            border: 1px solid var(--border-color);
            border-radius: 8px;
            padding: 20px;
            margin-bottom: 20px;
            width: 100%;
            box-sizing: border-box;
        }

        .card-header {
            font-size: 18px;
            font-weight: 600;
            margin-bottom: 15px;
            color: var(--text-primary);
        }

        /* Forms */
        .form-group {
            margin-bottom: 20px;
        }

        .form-label {
            display: block;
            margin-bottom: 5px;
            font-weight: 500;
            color: var(--text-primary);
        }

        .form-input, .form-textarea, .form-select {
            width: 100%;
            padding: 12px;
            background-color: var(--primary-bg);
            border: 1px solid var(--border-color);
            border-radius: 6px;
            color: var(--text-primary);
            font-size: 14px;
        }

        .form-input:focus, .form-textarea:focus, .form-select:focus {
            outline: none;
            border-color: var(--primary-color);
        }

        .form-textarea {
            resize: vertical;
            min-height: 100px;
        }

        /* Buttons */
        .btn {
            padding: 12px 24px;
            border: none;
            border-radius: 6px;
            cursor: pointer;
            font-weight: 500;
            text-decoration: none;
            display: inline-block;
            text-align: center;
            transition: all 0.3s ease;
        }

        .btn:disabled {
            opacity: 0.6;
            cursor: not-allowed;
        }

        /* Alerts */
        .alert {
            padding: 15px;
            border-radius: 6px;
            margin-bottom: 20px;
            border-left: 4px solid;
        }

        .alert-success {
            background-color: rgba(40, 167, 69, 0.1);
            border-left-color: var(--success-color);
            color: #d4edda;
        }

        .alert-error {
            background-color: rgba(220, 53, 69, 0.1);
            border-left-color: var(--danger-color);
            color: #f8d7da;
        }

        .alert-warning {
            background-color: rgba(255, 193, 7, 0.1);
            border-left-color: var(--warning-color);
            color: #fff3cd;
        }

        /* Footer */
        .footer {
            background-color: var(--secondary-bg);
            border-top: 1px solid var(--border-color);
            padding: 20px 0;
            margin-top: auto;
            clear: both;
        }

        .footer-content {
            max-width: 1200px;
            margin: 0 auto;
            padding: 0 20px;
            text-align: center;
            color: var(--text-muted);
        }

        /* Responsive Design */
        @media (max-width: 768px) {
            .header-content {
                flex-direction: column;
                height: auto;
                padding: 15px 20px;
                gap: 15px;
            }

            .search-bar {
                max-width: 100%;
                margin: 0;
                order: -1;
            }

            .navbar {
                margin-top: 0;
                flex-wrap: wrap;
                justify-content: center;
            }

            .nav-links {
                flex-wrap: wrap;
                justify-content: center;
            }

            .main-content {
                padding: 20px 15px;
                margin-left: 0;
            }

            .page-title {
                font-size: 28px;
            }
        }

        .sidebar-close-btn {
            color: var(--text-muted);
            cursor: pointer;
            padding: 5px;
            border-radius: 4px;
            transition: all 0.3s ease;
            font-size: 16px;
            display: none;
        }

        .sidebar-close-btn:hover {
            color: var(--text-primary);
            background-color: var(--accent-bg);
        }

        /* Show close button only on mobile */
        @media (max-width: 768px) {
            .sidebar-close-btn {
                display: block;
            }
        }

        /* Product Detail Styles */
        .product-detail {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 40px;
            margin-top: 20px;
        }

        .product-image-section {
            display: flex;
            justify-content: center;
            align-items: flex-start;
        }

        .product-image-placeholder {
            width: 100%;
            max-width: 400px;
            height: 400px;
            background-color: var(--secondary-bg);
            border: 2px dashed var(--border-color);
            border-radius: 8px;
            display: flex;
            flex-direction: column;
            justify-content: center;
            align-items: center;
            color: var(--text-muted);
        }

        .image-placeholder-text {
            font-size: 64px;
            margin-bottom: 10px;
        }

        .product-info-section {
            display: flex;
            flex-direction: column;
        }

        .product-header {
            margin-bottom: 20px;
        }

        .product-title {
            font-size: 32px;
            font-weight: 300;
            color: var(--text-primary);
            margin-bottom: 15px;
            line-height: 1.2;
        }

        .product-price {
            margin-bottom: 20px;
        }

        .price-amount {
            font-size: 28px;
            font-weight: bold;
            color: var(--success-color);
        }

        .product-meta {
            display: flex;
            flex-direction: column;
            gap: 8px;
            margin-bottom: 30px;
            color: var(--text-secondary);
        }

        .product-description {
            margin-bottom: 30px;
        }

        .product-description h3 {
            font-size: 18px;
            margin-bottom: 10px;
            color: var(--text-primary);
        }

        .product-description p {
            color: var(--text-secondary);
            line-height: 1.6;
        }

        .product-actions {
            display: flex;
            gap: 15px;
            margin-bottom: 30px;
            flex-wrap: wrap;
        }

        .btn-large {
            padding: 15px 30px;
            font-size: 16px;
        }

        .btn-secondary {
            background-color: var(--accent-bg);
            color: var(--text-primary);
        }

        .btn-secondary:hover {
            background-color: var(--secondary-bg);
        }

        .related-products {
            margin-top: 40px;
            padding-top: 30px;
            border-top: 1px solid var(--border-color);
        }

        .related-products h3 {
            font-size: 20px;
            margin-bottom: 20px;
            color: var(--text-primary);
        }

        .related-products-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(200px, 1fr));
            gap: 15px;
        }

        .related-product-card {
            background-color: var(--secondary-bg);
            border: 1px solid var(--border-color);
            border-radius: 6px;
            padding: 15px;
        }

        .related-product-card h4 {
            font-size: 14px;
            margin-bottom: 8px;
        }

        .related-product-card h4 a {
            color: var(--text-primary);
            text-decoration: none;
        }

        .related-product-card h4 a:hover {
            color: var(--primary-color);
        }

        .related-product-card p {
            color: var(--success-color);
            font-weight: bold;
            font-size: 16px;
        }

        /* Responsive Product Detail */
        @media (max-width: 768px) {
            .product-detail {
                grid-template-columns: 1fr;
                gap: 30px;
            }

            .product-image-placeholder {
                height: 300px;
                max-width: 100%;
            }

            .product-actions {
                flex-direction: column;
            }

            .btn-large {
                width: 100%;
            }
        }

        /* Product Reviews Styles */
        .product-reviews-section {
            margin-top: 40px;
            padding-top: 30px;
            border-top: 1px solid var(--border-color);
        }

        .reviews-header {
            margin-bottom: 30px;
        }

        .reviews-header h2 {
            color: var(--text-primary);
            margin-bottom: 20px;
        }

        .rating-summary {
            display: flex;
            gap: 40px;
            align-items: flex-start;
        }

        .average-rating {
            text-align: center;
        }

        .rating-number {
            font-size: 48px;
            font-weight: bold;
            color: var(--success-color);
            display: block;
        }

        .stars {
            font-size: 24px;
            margin: 10px 0;
        }

        .review-count {
            color: var(--text-muted);
            font-size: 14px;
        }

        .rating-distribution {
            flex: 1;
        }

        .rating-bar {
            display: flex;
            align-items: center;
            gap: 10px;
            margin-bottom: 8px;
        }

        .rating-bar span:first-child {
            min-width: 60px;
            font-size: 14px;
            color: var(--text-secondary);
        }

        .bar {
            flex: 1;
            height: 8px;
            background-color: var(--secondary-bg);
            border-radius: 4px;
            overflow: hidden;
        }

        .bar-fill {
            height: 100%;
            background-color: var(--primary-color);
            transition: width 0.3s ease;
        }

        .rating-bar span:last-child {
            min-width: 30px;
            text-align: right;
            font-size: 14px;
            color: var(--text-muted);
        }

        .review-form-section {
            background-color: var(--secondary-bg);
            border: 1px solid var(--border-color);
            border-radius: 8px;
            padding: 20px;
            margin-bottom: 30px;
        }

        .review-form-section h3 {
            color: var(--text-primary);
            margin-bottom: 20px;
        }

        .rating-input {
            margin-bottom: 15px;
        }

        .rating-input .stars {
            cursor: pointer;
        }

        .rating-input .star {
            transition: color 0.2s ease;
        }

        .rating-input .star:hover,
        .rating-input .star.active {
            color: var(--warning-color);
        }

        .review-form-section .form-group {
            margin-bottom: 20px;
        }

        .review-form-section label {
            display: block;
            margin-bottom: 8px;
            font-weight: 500;
            color: var(--text-primary);
        }

        .review-form-section textarea {
            width: 100%;
            padding: 12px;
            background-color: var(--primary-bg);
            border: 1px solid var(--border-color);
            border-radius: 6px;
            color: var(--text-primary);
            font-size: 14px;
            resize: vertical;
            min-height: 100px;
        }

        .review-form-section textarea:focus {
            outline: none;
            border-color: var(--primary-color);
        }

        .review-form-section .btn {
            margin-right: 10px;
        }

        .login-prompt {
            background-color: var(--accent-bg);
            border: 1px solid var(--border-color);
            border-radius: 8px;
            padding: 20px;
            text-align: center;
            margin-bottom: 30px;
        }

        .login-prompt p {
            color: var(--text-secondary);
            margin: 0;
        }

        .login-prompt a {
            color: var(--primary-color);
            text-decoration: none;
        }

        .login-prompt a:hover {
            color: var(--primary-hover);
        }

        .reviews-list {
            margin-top: 30px;
        }

        .reviews-list h3 {
            color: var(--text-primary);
            margin-bottom: 20px;
        }

        .review-item {
            background-color: var(--secondary-bg);
            border: 1px solid var(--border-color);
            border-radius: 8px;
            padding: 20px;
            margin-bottom: 20px;
        }

        .review-header {
            display: flex;
            justify-content: space-between;
            align-items: flex-start;
            margin-bottom: 15px;
        }

        .reviewer-info {
            display: flex;
            flex-direction: column;
            gap: 5px;
        }

        .reviewer-name {
            font-weight: 600;
            color: var(--text-primary);
        }

        .review-date {
            font-size: 12px;
            color: var(--text-muted);
        }

        .review-rating {
            font-size: 16px;
        }

        .review-text {
            color: var(--text-secondary);
            line-height: 1.6;
            margin-top: 15px;
        }

        .no-reviews {
            text-align: center;
            padding: 40px 20px;
            color: var(--text-muted);
            background-color: var(--secondary-bg);
            border: 1px solid var(--border-color);
            border-radius: 8px;
        }

        /* Responsive Reviews */
        @media (max-width: 768px) {
            .rating-summary {
                flex-direction: column;
                gap: 20px;
                align-items: center;
            }

            .rating-distribution {
                width: 100%;
            }

            .review-header {
                flex-direction: column;
                gap: 10px;
            }

            .review-rating {
                align-self: flex-start;
            }
        }
    </style>
</head>
<body>
    <!-- Header -->
    <header class="header">
        <div class="header-content">
            <input type="checkbox" class="mobile-sidebar-checkbox" id="mobile-sidebar-toggle">
            <label for="mobile-sidebar-toggle" class="sidebar-toggle">☰</label>
            <a href="/" class="logo"><?php echo htmlspecialchars($config['app_name']); ?></a>

            <div class="search-bar">
                <form class="search-form" action="/products" method="GET">
                    <input type="text" class="search-input" name="search" placeholder="Search products..." value="<?php echo htmlspecialchars($_GET['search'] ?? ''); ?>">
                    <button type="submit" class="search-btn">🔍</button>
                </form>
            </div>

            <nav class="navbar">
                <div class="nav-links">
                    <a href="/">Home</a>
                    <a href="/products">Products</a>
                    <a href="/about">About</a>

                    <?php if ($user): ?>
                        <a href="/dashboard">Dashboard</a>
                        <a href="/profile">Profile</a>
                        <div class="user-info">
                            <div class="user-avatar">
                                <?php echo strtoupper(substr($user['first_name'] ?? $user['email'], 0, 1)); ?>
                            </div>
                            <span><?php echo htmlspecialchars($user['first_name'] ?? $user['email']); ?></span>
                        </div>
                        <a href="/logout" class="btn btn-danger">Logout</a>
                    <?php else: ?>
                        <a href="/login" class="btn btn-primary">Login</a>
                        <a href="/pre-register" class="btn btn-success">Register</a>
                    <?php endif; ?>
                </div>
            </nav>
        </div>
    </header>

    <!-- Content Wrapper -->
    <div class="content-wrapper">
        <!-- Sidebar -->
        <aside class="sidebar" id="sidebar">
            <div class="sidebar-header">
                <div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 5px;">
                    <h3 class="sidebar-title">Categories</h3>
                    <label for="mobile-sidebar-toggle" class="sidebar-close-btn" title="Close sidebar">✕</label>
                </div>
                <p class="sidebar-subtitle">Browse by category</p>
            </div>

            <ul class="category-list">
                <li class="category-item">
                    <a href="/products" class="category-link <?php echo ($_SERVER['REQUEST_URI'] === '/products') ? 'active' : ''; ?>">
                        🛍️ All Products
                    </a>
                </li>
                <?php if (!empty($categories)): ?>
                    <?php foreach ($categories as $category): ?>
                            <?php
                            $isActive = false;
                            $shouldExpand = false;
                            if (strpos($_SERVER['REQUEST_URI'], '/categories/' . $category['id']) !== false) {
                                $pattern = '/\/categories\/' . $category['id'] . '(\?|\/|$)/';
                                $isActive = preg_match($pattern, $_SERVER['REQUEST_URI']);
                                $shouldExpand = $isActive;
                            }

                            // Check if any child is active
                            if (!empty($category['children'])) {
                                foreach ($category['children'] as $subcategory) {
                                    if (strpos($_SERVER['REQUEST_URI'], '/categories/' . $subcategory['id']) !== false) {
                                        $pattern = '/\/categories\/' . $subcategory['id'] . '(\?|\/|$)/';
                                        if (preg_match($pattern, $_SERVER['REQUEST_URI'])) {
                                            $shouldExpand = true;
                                            break;
                                        }
                                    }
                                }
                            }
                            ?>
                            <?php if (!empty($category['children'])): ?>
                                <div class="category-parent">
                                    <input type="checkbox" class="category-checkbox" id="cat-<?php echo $category['id']; ?>" <?php echo $shouldExpand ? 'checked' : ''; ?>>
                                    <label for="cat-<?php echo $category['id']; ?>" class="category-toggle">▶</label>
                                    <a href="/categories/<?php echo $category['id']; ?>" class="category-link <?php echo $isActive ? 'active' : ''; ?>">
                                        📁 <?php echo htmlspecialchars($category['name']); ?>
                                    </a>
                                    <ul class="subcategory-list <?php echo $shouldExpand ? 'expanded' : ''; ?>">
                                        <?php foreach ($category['children'] as $subcategory): ?>
                                            <li>
                                                <?php
                                                $isSubActive = false;
                                                if (strpos($_SERVER['REQUEST_URI'], '/categories/' . $subcategory['id']) !== false) {
                                                    $pattern = '/\/categories\/' . $subcategory['id'] . '(\?|\/|$)/';
                                                    $isSubActive = preg_match($pattern, $_SERVER['REQUEST_URI']);
                                                }
                                                ?>
                                                <a href="/categories/<?php echo $subcategory['id']; ?>" class="subcategory-link <?php echo $isSubActive ? 'active' : ''; ?>">
                                                    📄 <?php echo htmlspecialchars($subcategory['name']); ?>
                                                </a>
                                            </li>
                                        <?php endforeach; ?>
                                    </ul>
                                </div>
                            <?php else: ?>
                                <a href="/categories/<?php echo $category['id']; ?>" class="category-link <?php echo $isActive ? 'active' : ''; ?>">
                                    📁 <?php echo htmlspecialchars($category['name']); ?>
                                </a>
                            <?php endif; ?>
                    <?php endforeach; ?>
                <?php else: ?>
                    <li class="category-item">
                        <span class="category-link" style="cursor: default; opacity: 0.6;">No categories available</span>
                    </li>
                <?php endif; ?>
            </ul>

                        <div class="sidebar-section">
                <h4 class="sidebar-section-title">Quick Access</h4>
                <a href="/" class="quick-link <?php echo ($_SERVER['REQUEST_URI'] === '/') ? 'active' : ''; ?>">🏠 Home</a>
                <a href="/products" class="quick-link <?php echo ($_SERVER['REQUEST_URI'] === '/products') ? 'active' : ''; ?>">🛍️ All Products</a>
                <a href="/about" class="quick-link <?php echo ($_SERVER['REQUEST_URI'] === '/about') ? 'active' : ''; ?>">ℹ️ About</a>
                <?php if ($user): ?>
                    <a href="/dashboard" class="quick-link <?php echo ($_SERVER['REQUEST_URI'] === '/dashboard') ? 'active' : ''; ?>">📊 Dashboard</a>
                    <a href="/profile" class="quick-link <?php echo ($_SERVER['REQUEST_URI'] === '/profile') ? 'active' : ''; ?>">👤 Profile</a>
                <?php else: ?>
                    <a href="/login" class="quick-link <?php echo ($_SERVER['REQUEST_URI'] === '/login') ? 'active' : ''; ?>">🔐 Login</a>
                    <a href="/pre-register" class="quick-link <?php echo ($_SERVER['REQUEST_URI'] === '/pre-register') ? 'active' : ''; ?>">📝 Register</a>
                <?php endif; ?>
            </div>
        </aside>
                <!-- Mobile Overlay -->
        <div class="sidebar-overlay"></div>

        <!-- Main Content -->
        <main class="main-content">
            <?php if (isset($pageTitle) && $pageTitle !== $config['app_name']): ?>
            <div class="page-header">
                <h1 class="page-title"><?php echo htmlspecialchars($pageTitle); ?></h1>
                <?php if (isset($pageSubtitle)): ?>
                <p class="page-subtitle"><?php echo htmlspecialchars($pageSubtitle); ?></p>
                <?php endif; ?>
            </div>
            <?php endif; ?>

            <!-- Page Content -->
            <?php echo $content; ?>
        </main>
    </div>

    <!-- Footer -->
    <footer class="footer">
        <div class="footer-content">
            <p>&copy; 2025 <?php echo htmlspecialchars($config['app_name']); ?>. All rights reserved.</p>
            <p>Secure marketplace with advanced protection systems.</p>
        </div>
    </footer>


</body>
</html>
