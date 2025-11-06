<?php
require_once 'includes/config.php';
require_once 'includes/auth.php';
require_once 'classes/Product.php';

$auth = new Auth();
$product = new Product();

// Get all products or filtered by category
$category_id = isset($_GET['category']) ? $_GET['category'] : null;
$products = $product->getAllProducts($category_id);
$categories = $product->getCategories();

// Handle login
$login_error = '';
if (isset($_POST['login'])) {
    $email = $_POST['email'];
    $password = $_POST['password'];
    
    if ($auth->login($email, $password)) {
        header("Location: index.php");
        exit();
    } else {
        $login_error = "Invalid email or password!";
    }
}

// Handle logout
if (isset($_GET['logout'])) {
    $auth->logout();
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>FarmConnect - Farmers' Online Marketplace</title>
    <style>
        /* All the CSS from previous implementation */
        :root {
            --primary: #2e7d32;
            --primary-light: #4caf50;
            --primary-dark: #1b5e20;
            --secondary: #ff9800;
            --light: #f5f5f5;
            --dark: #333;
            --gray: #757575;
            --white: #ffffff;
        }
        
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
        }
        
        /* ... (Include all the CSS styles from previous implementation) ... */
    </style>
</head>
<body>
    <!-- Header -->
    <header>
        <div class="container">
            <div class="header-top">
                <div class="logo">
                    <img src="data:image/svg+xml;base64,PHN2ZyB4bWxucz0iaHR0cDovL3d3dy53My5vcmcvMjAwMC9zdmciIHZpZXdCb3g9IjAgMCAyNCAyNCIgZmlsbD0iIzJlN2QzMiI+PHBhdGggZD0iTTEyLDJMMSwyMUgyM0wxMiwyTTEyLDZMMTkuNTMsMTlINC40N0wxMiw2WiIvPjwvc3ZnPg==" alt="FarmConnect Logo">
                    <h1>FarmConnect</h1>
                </div>
                <div class="search-bar">
                    <form method="GET" action="index.php">
                        <input type="text" name="search" placeholder="Search for crops, vegetables, fruits...">
                        <button type="submit">🔍</button>
                    </form>
                </div>
                <div class="user-actions">
                    <?php if ($auth->isLoggedIn()): ?>
                        <?php if ($auth->isAdmin()): ?>
                            <a href="admin/index.php">Admin Panel</a>
                        <?php endif; ?>
                        <span>Welcome, <?php echo $_SESSION['user_name']; ?>!</span>
                        <a href="?logout=true">Logout</a>
                        <a href="#">Cart (0)</a>
                    <?php else: ?>
                        <a href="#" onclick="openLoginModal()">Login</a>
                        <a href="#" onclick="openRegisterModal()">Register</a>
                        <a href="#">Cart (0)</a>
                    <?php endif; ?>
                </div>
            </div>
        </div>
        <nav>
            <div class="container">
                <ul>
                    <li><a href="index.php">Home</a></li>
                    <li><a href="index.php">Products</a></li>
                    <li><a href="index.php?category=1">Vegetables</a></li>
                    <li><a href="index.php?category=2">Fruits</a></li>
                    <li><a href="index.php?category=3">Grains</a></li>
                    <li><a href="index.php?category=4">Dairy</a></li>
                    <li><a href="#">About Us</a></li>
                    <li><a href="#">Contact</a></li>
                </ul>
            </div>
        </nav>
    </header>

    <!-- Login Modal -->
    <div id="loginModal" class="modal" style="display: none;">
        <div class="modal-content">
            <span class="close" onclick="closeLoginModal()">&times;</span>
            <h2>Login to FarmConnect</h2>
            <?php if ($login_error): ?>
                <div class="error"><?php echo $login_error; ?></div>
            <?php endif; ?>
            <form method="POST" action="">
                <input type="email" name="email" placeholder="Email" required>
                <input type="password" name="password" placeholder="Password" required>
                <button type="submit" name="login" class="btn">Login</button>
            </form>
            <p>Don't have an account? <a href="#" onclick="openRegisterModal()">Register here</a></p>
        </div>
    </div>

    <!-- Hero Section -->
    <section class="hero">
        <div class="container">
            <h2>Connect Farmers Directly to Consumers</h2>
            <p>Buy fresh farm products directly from local farmers. Support local agriculture while getting the freshest produce delivered to your doorstep.</p>
            <a href="#products" class="btn">Shop Now</a>
            <?php if (!$auth->isLoggedIn()): ?>
                <a href="#" class="btn btn-secondary" onclick="openRegisterModal()">Sell Your Products</a>
            <?php endif; ?>
        </div>
    </section>

    <!-- Products Section -->
    <section id="products" class="products">
        <div class="container">
            <div class="section-title">
                <h2>Featured Products</h2>
            </div>
            <div class="products-filter">
                <a href="index.php" class="filter-btn <?php echo !$category_id ? 'active' : ''; ?>">All Products</a>
                <?php foreach ($categories as $cat): ?>
                    <a href="index.php?category=<?php echo $cat['id']; ?>" class="filter-btn <?php echo $category_id == $cat['id'] ? 'active' : ''; ?>">
                        <?php echo htmlspecialchars($cat['name']); ?>
                    </a>
                <?php endforeach; ?>
            </div>
            <div class="products-grid">
                <?php if (count($products) > 0): ?>
                    <?php foreach ($products as $prod): ?>
                        <div class="product-card">
                            <div class="product-img">
                                <img src="<?php echo $prod['image_url'] ?: 'https://source.unsplash.com/300x200/?' . urlencode($prod['name']); ?>" alt="<?php echo htmlspecialchars($prod['name']); ?>">
                            </div>
                            <div class="product-info">
                                <h3 class="product-title"><?php echo htmlspecialchars($prod['name']); ?></h3>
                                <div class="product-price">$<?php echo number_format($prod['price'], 2); ?>/kg</div>
                                <div class="product-seller">By <?php echo htmlspecialchars($prod['farmer_name']); ?></div>
                                <div class="product-category">Category: <?php echo htmlspecialchars($prod['category_name']); ?></div>
                                <a href="#" class="btn">Add to Cart</a>
                            </div>
                        </div>
                    <?php endforeach; ?>
                <?php else: ?>
                    <p>No products found in this category.</p>
                <?php endif; ?>
            </div>
        </div>
    </section>

    <!-- ... Rest of the HTML sections (Features, How It Works, Testimonials, Footer) ... -->

    <script>
        // Modal functions
        function openLoginModal() {
            document.getElementById('loginModal').style.display = 'block';
        }
        
        function closeLoginModal() {
            document.getElementById('loginModal').style.display = 'none';
        }
        
        function openRegisterModal() {
            closeLoginModal();
            // Implement register modal similar to login
            alert('Registration modal would open here');
        }
        
        // Close modal when clicking outside
        window.onclick = function(event) {
            var modal = document.getElementById('loginModal');
            if (event.target == modal) {
                closeLoginModal();
            }
        }
    </script>
</body>
</html>