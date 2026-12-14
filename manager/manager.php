<!DOCTYPE HTML>
<html>
    <head>
        <title>Manager Dashboard</title>
        <meta charset="UTF-8">
        <meta name="viewport" content="width=device-width, initial-scale=1.0">
        <link rel="preconnect" href="https://fonts.googleapis.com">
        <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
        <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">
        <link href="https://fonts.googleapis.com/css2?family=Jost:wght@400;500&display=swap" rel="stylesheet">
        <link rel="stylesheet" href="../styles.css">
        <link rel="stylesheet" href="../customer/customer.css">
        <link rel="stylesheet" href="manager.css">
    </head>
<body>
    <nav class="navbar">
        <a href="manager.php" class="nav-img">
            <img src="../images/bean_logo.png" class="nav-logo">
            <span>Bean Theory</span>
        </a>
        <ul class="nav-links">
            <li><a href="manager.php" class="active">Products</a></li>
            <li><a href="orders.php">Orders</a></li>
            <li><a href="delivery.php">Delivery</a></li>
        </ul>
        <a href="../logout.php" class="nav-logout">Log out</a>
    </nav>
     <main class="menu">
        <h1 class="dashboard-title">Manager Dashboard</h1>
        <div class="category-header">
            <h2 class="category-title">Coffee</h2>
            <a href="add.php" class="btn btn-primary add-product-btn">Add product</a>
        </div>
        <div class="product-grid">
            <div class="product-card">
                <img src="../images/americano.jpeg" alt="Americano">
                <div class="product-info">
                    <h3>Americano</h3>
                    <p class="product-desc">Espresso with hot water, smooth and bold.</p>
                    <p class="price">$3.50</p>
                    <div class="card-actions">
                        <form method="POST" action="manager.php">
                            <input type="hidden" name="product_id" value="1">
                            <button type="submit" formaction="update-product.php" name="update" class="btn btn-primary">Update</button>
                            <button type="submit" name="delete" class="btn btn-delete">Delete</button>
                        </form>
                   </div>
                </div>
            </div>
            <div class="product-card">
                <img src="../images/latte.jpeg" alt="Latte">
                <div class="product-info">
                    <h3>Latte</h3>
                    <p class="product-desc">Espresso  with steamed milk and light foam.</p>
                    <p class="price">$4.50</p>
                    <div class="card-actions">
                        <form method="POST" action="manager.php">
                            <input type="hidden" name="product_id" value="2">
                            <button type="submit" formaction="update-product.php" name="update" class="btn btn-primary">Update</button>
                            <button type="submit" name="delete" class="btn btn-delete">Delete</button>
                        </form>
                   </div>
                </div>
            </div>
            <div class="product-card">
                <img src="../images/mocha.jpeg" alt="Iced Mocha">
                <div class="product-info">
                    <h3>Iced Mocha</h3>
                    <p class="product-desc">Espresso, chocolate and cold milk over ice.</p>
                    <p class="price">$5.00</p>
                    <div class="card-actions">
                        <form method="POST" action="manager.php">
                            <input type="hidden" name="product_id" value="3">
                            <button type="submit" formaction="update-product.php" name="update" class="btn btn-primary">Update</button>
                            <button type="submit" name="delete" class="btn btn-delete">Delete</button>
                        </form>
                   </div>
                </div>
            </div>
            <div class="product-card">
                <img src="../images/frappe.jpeg" alt="Frappe">
                <div class="product-info">
                    <h3>Caramel Frappuccino</h3>
                    <p class="product-desc">Blended iced coffee with a creamy top.</p>
                    <p class="price">$5.50</p>
                    <div class="card-actions">
                        <form method="POST" action="manager.php">
                            <input type="hidden" name="product_id" value="4">
                            <button type="submit" formaction="update-product.php" name="update" class="btn btn-primary">Update</button>
                            <button type="submit" name="delete" class="btn btn-delete">Delete</button>
                        </form>
                   </div>
                </div>
            </div>
        </div>
        <h2 class="category-title">Tea drinks</h2>
        <div class="product-grid">
            <div class="product-card">
                <img src="../images/black.jpeg" alt="Black Tea">
                <div class="product-info">
                    <h3>Black Tea</h3>
                    <p class="product-desc">Classic black tea, strong and served hot.</p>
                    <p class="price">$3.00</p>
                    <div class="card-actions">
                        <form method="POST" action="manager.php">
                            <input type="hidden" name="product_id" value="5">
                            <button type="submit" formaction="update-product.php" name="update" class="btn btn-primary">Update</button>
                            <button type="submit" name="delete" class="btn btn-delete">Delete</button>
                        </form>
                   </div>
                </div>
            </div>
            <div class="product-card">
                <img src="../images/mint.jpeg" alt="Mint Tea">
                <div class="product-info">
                    <h3>Mint Tea</h3>
                    <p class="product-desc">Hot tea with fresh mint leaves, cool and soothing.</p>
                    <p class="price">$3.50</p>
                    <div class="card-actions">
                        <form method="POST" action="manager.php">
                            <input type="hidden" name="product_id" value="6">
                            <button type="submit" formaction="update-product.php" name="update" class="btn btn-primary">Update</button>
                            <button type="submit" name="delete" class="btn btn-delete">Delete</button>
                        </form>
                   </div>
                </div>
            </div>
            <div class="product-card">
                <img src="../images/hibiscus.jpeg" alt="Hibiscus Tea">
                <div class="product-info">
                    <h3>Hibiscus Tea</h3>
                    <p class="product-desc">Tangy floral tea with a bright ruby color, hot or iced.</p>
                    <p class="price">$4.00</p>
                    <div class="card-actions">
                        <form method="POST" action="manager.php">
                            <input type="hidden" name="product_id" value="7">
                            <button type="submit" formaction="update-product.php" name="update" class="btn btn-primary">Update</button>
                            <button type="submit" name="delete" class="btn btn-delete">Delete</button>
                        </form>
                   </div>
                </div>
            </div>
            <div class="product-card">
                <img src="../images/iced.jpeg" alt="Iced Tea">
                <div class="product-info">
                    <h3>Iced Lemon Tea</h3>
                    <p class="product-desc">Cold black tea with a splash of lemon over ice.</p>
                    <p class="price">$4.50</p>
                    <div class="card-actions">
                        <form method="POST" action="manager.php">
                            <input type="hidden" name="product_id" value="8">
                            <button type="submit" formaction="update-product.php" name="update" class="btn btn-primary">Update</button>
                            <button type="submit" name="delete" class="btn btn-delete">Delete</button>
                        </form>
                   </div>
                </div>
            </div>
        </div>
        <h2 class="category-title">Non-coffee</h2>
        <div class="product-grid">
            <div class="product-card">
                <img src="../images/matcha.jpeg" alt="Matcha Latte">
                <div class="product-info">
                    <h3>Matcha Latte</h3>
                    <p class="product-desc">Ceremonial matcha whisked with steamed milk.</p>
                    <p class="price">$6.00</p>
                    <div class="card-actions">
                        <form method="POST" action="manager.php">
                            <input type="hidden" name="product_id" value="9">
                            <button type="submit" formaction="update-product.php" name="update" class="btn btn-primary">Update</button>
                            <button type="submit" name="delete" class="btn btn-delete">Delete</button>
                        </form>
                   </div>
                </div>
            </div>
            <div class="product-card">
                <img src="../images/hotChoco.jpeg" alt="Hot Chocolate">
                <div class="product-info">
                    <h3>Hot Chocolate</h3>
                    <p class="product-desc">Rich chocolate with steamed milk.</p>
                    <p class="price">$4.00</p>
                    <div class="card-actions">
                        <form method="POST" action="manager.php">
                            <input type="hidden" name="product_id" value="10">
                            <button type="submit" formaction="update-product.php" name="update" class="btn btn-primary">Update</button>
                            <button type="submit" name="delete" class="btn btn-delete">Delete</button>
                        </form>
                   </div>
                </div>
            </div>
            <div class="product-card">
                <img src="../images/orange.jpeg" alt="Orange juice">
                <div class="product-info">
                    <h3>Orange juice</h3>
                    <p class="product-desc">Freshly squeezed oranges, with no added sugar.</p>
                    <p class="price">$2.50</p>
                    <div class="card-actions">
                        <form method="POST" action="manager.php">
                            <input type="hidden" name="product_id" value="11">
                            <button type="submit" formaction="update-product.php" name="update" class="btn btn-primary">Update</button>
                            <button type="submit" name="delete" class="btn btn-delete">Delete</button>
                        </form>
                   </div>
                </div>
            </div>
            <div class="product-card">
                <img src="../images/lemonade.jpeg" alt="Lemonade">
                <div class="product-info">
                    <h3>Lemonade</h3>
                    <p class="product-desc">Fresh squeezed lemons with a touch of sugar, served over ice.</p>
                    <p class="price">$3.50</p>
                    <div class="card-actions">
                        <form method="POST" action="manager.php">
                            <input type="hidden" name="product_id" value="12">
                            <button type="submit" formaction="update-product.php" name="update" class="btn btn-primary">Update</button>
                            <button type="submit" name="delete" class="btn btn-delete">Delete</button>
                        </form>
                   </div>
                </div>
            </div>
        </div>
        <h2 class="category-title">Smoothies</h2>
        <div class="product-grid">
            <div class="product-card">
                <img src="../images/strawberry.jpeg" alt="Strawberry Smoothie">
                <div class="product-info">
                    <h3>Strawberry Smoothie</h3>
                    <p class="product-desc">Fresh strawberries blended with yogurt and ice.</p>
                    <p class="price">$5.50</p>
                    <div class="card-actions">
                        <form method="POST" action="manager.php">
                            <input type="hidden" name="product_id" value="13">
                            <button type="submit" formaction="update-product.php" name="update" class="btn btn-primary">Update</button>
                            <button type="submit" name="delete" class="btn btn-delete">Delete</button>
                        </form>
                   </div>
                </div>
            </div>
            <div class="product-card">
                <img src="../images/mango.jpeg" alt="Mango Smoothie">
                <div class="product-info">
                    <h3>Mango Smoothie</h3>
                    <p class="product-desc">Sweet ripe mango blended with a splash of orange.</p>
                    <p class="price">$6.00</p>
                    <div class="card-actions">
                        <form method="POST" action="manager.php">
                            <input type="hidden" name="product_id" value="14">
                            <button type="submit" formaction="update-product.php" name="update" class="btn btn-primary">Update</button>
                            <button type="submit" name="delete" class="btn btn-delete">Delete</button>
                        </form>
                   </div>
                </div>
            </div>
            <div class="product-card">
                <img src="../images/kiwi.jpeg" alt="Kiwi Smoothie">
                <div class="product-info">
                    <h3>Kiwi Smoothie</h3>
                    <p class="product-desc">Fresh kiwi with a hint of lime, light and refreshing.</p>
                    <p class="price">$5.00</p>
                    <div class="card-actions">
                        <form method="POST" action="manager.php">
                            <input type="hidden" name="product_id" value="15">
                            <button type="submit" formaction="update-product.php" name="update" class="btn btn-primary">Update</button>
                            <button type="submit" name="delete" class="btn btn-delete">Delete</button>
                        </form>
                   </div>
                </div>
            </div>
            <div class="product-card">
                <img src="../images/blueberry.jpg" alt="Blueberry Smoothie">
                <div class="product-info">
                    <h3>Blueberry Smoothie</h3>
                    <p class="product-desc">Sweet blueberries and banana blended smooth with ice.</p>
                    <p class="price">$6.50</p>
                    <div class="card-actions">
                        <form method="POST" action="manager.php">
                            <input type="hidden" name="product_id" value="16">
                            <button type="submit" formaction="update-product.php" name="update" class="btn btn-primary">Update</button>
                            <button type="submit" name="delete" class="btn btn-delete">Delete</button>
                        </form>
                   </div>
                </div>
            </div>
        </div>
    </main>
    <footer class="footer">
        <div class="footer-img">
            <img src="../images/bean_logo_light.png" class="footer-logo">
            <span>Bean Theory</span>
            <p>Coffee &amp; Science</p>
        </div>
        <div class="footer-links">
            <h3>Links</h3>
            <a href="manager.php">Products</a>
            <a href="orders.php">Orders</a>
            <a href="delivery.php">Delivery</a>
            <a href="https://mail.google.com/mail/?view=cm&to=shop@beantheory.com">Contact Us</a>
        </div>
        <div class="footer-social">
            <h3>Follow us</h3>
            <div class="social-icons">
                <a href="https://www.instagram.com/"><i class="fa-brands fa-instagram"></i><span>Instagram</span></a>
                <a href="https://www.facebook.com/"><i class="fa-brands fa-facebook-f"></i><span>Facebook</span></a>
                <a href="https://x.com/?lang=en"><i class="fa-brands fa-x-twitter"></i><span>X</span></a>
            </div>
        </div>
        <div class="footer-contact">
            <h3>About us</h3>
            <p>Bean Theory is a coffee shop where every cup is brewed with care. We serve fresh coffee, teas, and smoothies in a warm, relaxed place.</p>
        </div>
    </footer>
    <div class="footer-bottom">
            <p>&copy; 2026 Bean Theory. All rights reserved.</p>
    </div>
</body>
</html>
