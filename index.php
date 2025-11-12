<?php
// Kết nối DB
$host = 'localhost';
$user = 'root';
$pass = '';
$db = 'shop_db';
$conn = new mysqli($host, $user, $pass, $db);
if ($conn->connect_error) die("Kết nối thất bại: " . $conn->connect_error);

// Lấy dữ liệu
$result = $conn->query("SELECT * FROM products");
?>

<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0"/>
    <title>MegaMart</title>

    <!-- Google Fonts -->
    <link href="https://fonts.googleapis.com/css2?family=Roboto:wght@400;500;700&display=swap" rel="stylesheet">
    
    <!-- Swiper CSS -->
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/swiper@11/swiper-bundle.min.css"/>

    <!-- Local CSS -->
    <link rel="stylesheet" href="style.css"/>
</head>
<body>

<!-- HEADER -->
<header class="header">
    <div class="container">
        <div class="logo">
            <h1>MegaMart</h1>
        </div>
        <div class="search-bar">
            <input type="text" placeholder="Search essentials, groceries and more...">
            <button><i class="icon-search">🔍</i></button>
        </div>
        <div class="user-actions">
            <a href="#" class="login"><img src="images/person.svg" alt="user" width="15">  <span>Sign Up/Sign In</span></a>
            <a href="#" class="cart-link">
                <img src="images/cart.svg" alt="Cart" width="20">
                <span>Cart</span>
            </a>
        </div>
    </div>
</header>

<!-- NAVIGATION -->
<nav class="nav-menu">
    <div class="container">
        <ul>
            <li class="dropdown">
                <a href="#">Groceries <span>▼</span></a>
            </li>
            <li class="dropdown">
                <a href="#">Premium Fruits <span>▼</span></a>
            </li>
            <li class="dropdown">
                <a href="#">Home & Kitchen <span>▼</span></a>
            </li>
            <li class="dropdown">
                <a href="#">Fashion <span>▼</span></a>
            </li>
            <li class="dropdown">
                <a href="#">Electronics <span>▼</span></a>
            </li>
            <li class="dropdown">
                <a href="#">Beauty <span>▼</span></a>
            </li>
            <li class="dropdown">
                <a href="#">Home Improvement <span>▼</span></a>
            </li>
            <li class="dropdown">
                <a href="#">Sports, Toys & Luggage <span>▼</span></a>
            </li>
        </ul>
    </div>
</nav>

<!-- HERO BANNER -->
<section class="hero-banner">
    <div class="swiper hero-swiper">
        <div class="swiper-wrapper">
            <!-- Slide 1 -->
            <div class="swiper-slide">
                <img src="images/banner-smartwatch.jpg" alt="Smart Wearable">
                <div class="banner-text">
                    <h2>Best Deal Online on smart watches</h2>
                    <h1>SMART WEARABLE.</h1>
                    <p>UP to 80% OFF</p>
                </div>
            </div>
            <!-- Slide 2 -->
            <div class="swiper-slide">
                <img src="images/banner2.jpg" alt="Smartphones">
                <div class="banner-text">
                    <h2>Grab the best deal on</h2>
                    <h1>SMARTPHONES.</h1>
                    <p>UP to 70% OFF</p>
                </div>
            </div>
            <!-- Slide 3 -->
            <div class="swiper-slide">
                <img src="images/banner3.jpg" alt="Laptops">
                <div class="banner-text">
                    <h2>Top Offers on</h2>
                    <h1>LAPTOPS & MORE.</h1>
                    <p>Starting from ₹29,999</p>
                </div>
            </div>
        </div>

        <!-- NÚT NEXT / PREV -->
        <div class="swiper-button-prev">❮</div>
        <div class="swiper-button-next">❯</div>

        <!-- Pagination (chấm tròn) -->
        <div class="swiper-pagination"></div>
    </div>
</section>
<!-- SMARTPHONES SECTION -->
<section class="section-smartphones">
    <div class="container">
        <div class="section-header">
            <h2>Grab the best deal on <span>Smartphones</span></h2>
            <a href="#" class="view-all">View All ➜</a>
        </div>
        <div class="product-grid">
            <!-- Phone 1 -->
            <div class="product-card">
                <div class="discount">56% OFF</div>
                <img src="images/banner1.jpg" alt="Galaxy S22 Ultra">
                <h3>Porsche 911</h3>
                <p class="price">$32999 <del>$74999</del></p>
                <p class="save">Save - $32999</p>
            </div>
            <!-- Phone 2 -->
            <div class="product-card">
                <div class="discount">56% OFF</div>
                <img src="images/banner2.jpg" alt="Galaxy M13">
                <h3>Porsche 911</h3>
                <p class="price">$10499 <del>$14999</del></p>
                <p class="save">Save - $4500</p>
            </div>
            <!-- Phone 3 -->
            <div class="product-card">
                <div class="discount">56% OFF</div>
                <img src="images/banner3.jpg" alt="Galaxy M33">
                <h3>Porsche 911</h3>
                <p class="price">$16999 <del>$24999</del></p>
                <p class="save">Save - $8000</p>
            </div>
            <!-- Phone 4 -->
            <div class="product-card">
                <div class="discount">56% OFF</div>
                <img src="images/banner4.jpg" alt="Galaxy M53">
                <h3>Porsche 911</h3>
                <p class="price">$31999 <del>$40999</del></p>
                <p class="save">Save - $9000</p>
            </div>
            <!-- Phone 5 -->
            <div class="product-card">
                <div class="discount">56% OFF</div>
                <img src="images/banner5.jpg" alt="Galaxy S22 Ultra">
                <h3>Porsche 911</h3>
                <p class="price">$67999 <del>$85999</del></p>
                <p class="save">Save - $18000</p>
            </div>

            <?php while ($row = $result->fetch_assoc()): ?>
                <div class="product-card">
                    <div class="discount">56% OFF</div>
                    <img src="<?php echo $row['image']; ?>" alt="<?php echo $row['name']; ?>">
                    <h3><?php echo $row['name']; ?></h3>
                    <p class="price"><?php echo number_format($row['price'], 2); ?> VNĐ</p>
                    <p><?php echo $row['description']; ?></p>
                </div>
            <?php endwhile; ?>
        </div>
    </div>
</section>

<!-- FOOTER -->
<footer class="footer">
    <div class="container">
        <div class="footer-grid">
            <div class="footer-col">
                <h3>MegaMart</h3>
                <div class="contact">
                    <p><strong>Contact Us</strong></p>
                    <p> WhatsApp: +1 202 918-2132</p>
                    <p> Call Us: +1 202 918-2132</p>
                </div>
            </div>
            <div class="footer-col">
                <h3>Most Popular Categories</h3>
                <ul>
                    <li>Staples</li>
                    <li>Beverages</li>
                    <li>Personal Care</li>
                    <li>Home Care</li>
                    <li>Baby Care</li>
                    <li>Vegetables & Fruits</li>
                    <li>Snacks & Foods</li>
                    <li>Dairy & Bakery</li>
                </ul>
            </div>
            <div class="footer-col">
                <h3>Customer Services</h3>
                <ul>
                    <li>About Us</li>
                    <li>Terms & Conditions</li>
                    <li>FAQ</li>
                    <li>Privacy Policy</li>
                    <li>E-waste Policy</li>
                    <li>Cancellation & Return Policy</li>
                </ul>
            </div>
        </div>
        <div class="footer-bottom">
            <p>© 2025 All rights reserved. Reliance Retail Ltd.</p>
        </div>
    </div>
</footer>

<!-- Swiper JS -->
<script src="https://cdn.jsdelivr.net/npm/swiper@11/swiper-bundle.min.js"></script>
<script src="script.js"></script>
</body>
</html>

<?php $conn->close(); ?>