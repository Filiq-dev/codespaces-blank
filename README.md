# Fast PHP Marketplace

A lightweight PHP marketplace website with MVC structure, optimized for speed and code quality.

## Features

- PSR-4 autoloading
- Simple MVC pattern
- Fast routing with regex support
- SQLite database integration
- Product catalog with categories
- Secure user authentication with password hashing
- Security questions and PIN for password reset
- CAPTCHA protection against bots
- Session-based login management
- Clean code structure

## Installation

1. Ensure PHP 8.3+ and Composer are installed.
2. Run `composer install` to install dependencies.
3. Database is automatically initialized with sample products, categories, and users.

## Running the Application

Start the development server:

```bash
php -S localhost:8000 -t public
```

Visit `http://localhost:8000` in your browser.

## Pages

- `/` - Home page
- `/about` - About page
- `/products` - All products listing
- `/products/{id}` - Product details
- `/categories/{id}` - Products by category
- `/login` - User login
- `/pre-register` - Pre-registration security test
- `/register` - User registration (only accessible after passing pre-registration test)
- `/logout` - User logout
- `/forgot-password` - Password reset
- `/dashboard` - User dashboard with overview and stats
- `/profile` - View user profile information
- `/profile/edit` - Edit user profile

## User Dashboard Features

- **Profile Overview**: View personal information, security settings
- **Account Statistics**: Member since date, order/product counts (placeholders)
- **Quick Actions**: Links to edit profile, browse products
- **Security Info**: View security question, PIN status
- **Profile Management**: Update personal details, address, bio
- **Navigation**: Easy access to all user features

## Security Features

- Password hashing with bcrypt
- Non-personal security questions (math and general knowledge)
- PIN verification for additional security
- Dual CAPTCHA protection (geography + math) to prevent automated attacks
- **Pre-registration test**: Must pass 4/5 questions correctly before registration
- Session management
- Input validation and sanitization
- Profile data protection (users can only edit their own profiles)

## Sample User

- Email: admin@example.com
- Password: password123
- Security Question: What is your favorite color?
- Security Answer: blue
- PIN: 1234

## Security Features

- Password hashing with bcrypt
- Non-personal security questions (math and general knowledge)
- PIN verification for additional security
- Dual CAPTCHA protection (geography + math) to prevent automated attacks
- **Pre-registration test**: Must pass 4/5 questions correctly before registration
- Session management
- Input validation and sanitization

## Sample User

- Email: `admin@example.com`
- Password: `password123`
- Security Question: "What is 7 + 3?"
- Security Answer: `10`
- PIN: `1234`

## Structure

- `public/` - Web root
- `app/Controllers/` - Controllers
- `app/Models/` - Models
- `app/Views/` - Views
- `config/` - Configuration files
- `routes/` - Route definitions
- `database.sqlite` - SQLite database file

## Adding New Features

1. Add tables in DB update script
2. Create models for new entities
3. Add controller methods
4. Update routes
5. Create views

## Database

Uses SQLite for simplicity and speed. Schema includes:
- messages (for home page)
- categories
- products
- users (with security features)

To modify data, you can use DB browser or PHP scripts.
