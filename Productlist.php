<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>N&C Herbs and Spices | Categories</title>
    <link rel="icon" type="image/png" href="Images/LOGO.png">
    <link rel="stylesheet" href="productlist.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0-beta3/css/all.min.css">
    <link href='https://unpkg.com/boxicons@2.1.4/css/boxicons.min.css' rel='stylesheet'>
    <script>
        // Calculate initial cart count before page loads
        const initialCartData = JSON.parse(localStorage.getItem('cart')) || [];
        const initialCount = initialCartData.reduce((total, item) => total + item.quantity, 0);
    </script>
    <script src="cart.js"></script>
</head>
<body>
    <header>
        <div class="navbar">
            <div class="logo">
                <a href="menu.php">
                    <img src="Images/LOGO.png" alt="Your Logo">
                </a>
            </div>
            <div class="categories-section">
                <div class="category-buttons">
                    <button class="category-btn active" data-target="seasoning-section">Seasoning & Baking Ingredients</button>
                    <button class="category-btn" data-target="dairy-section">Dairy Ingredients</button>
                    <button class="category-btn" data-target="snacks-section">Snacks</button>
                    <button class="category-btn" data-target="beverages-section">Beverages</button>
                    <button class="category-btn" data-target="soldout-section">Sold Out Products</button>
                </div>
            </div>

            <div class="search-cart">
                <form action="#" class="search-bar">
                    <input type="text" placeholder="Search">
                    <button type="submit"><i class='bx bx-search'></i></button>
                </form>
            </div> 
            
            <div class="nav-icons">
                <div class="cart-icon" id="cart-icon">
                    <i class='bx bx-cart'></i>
                    <span class="cart-count"><?php echo $initialCount; ?></span>
                </div>
            </div>
        </div>
    </header>

    
    <!-- Cart Sidebar -->
    <div class="cart-sidebar" id="cart-sidebar">
        <div class="cart-header">
            <h2>Your Cart</h2>
            <span class="close-cart" id="close-cart">&times;</span>
        </div>

        <!-- Product Labels -->
        <div class="cart-labels">
            <label>Product</label>
            <label>Price</label>
            <label>Quantity</label>
        </div>

        <div class="cart-items">
            <!-- Products added to cart will appear here -->
        </div>

        <div class="cart-footer">
            <h3>Total: ₱<span id="cart-total">0.00</span></h3>
            <button class="checkout-btn">Continue to Checkout</button>
        </div>
    </div>


    <div class="message-box">
        <i class='bx bx-check-circle'></i>
        <span>Item added to cart successfully!</span>
    </div>

    <!-- Main Container -->
    <div class="main-container">
        <!-- Product Sections -->
        <div class="product-sections">
            <?php
            require_once 'db_connect.php';
            
            // Define categories
            $categories = [
                'seasoning' => 'Seasoning & Baking Ingredients',
                'dairy' => 'Dairy Ingredients',
                'snacks' => 'Snacks',
                'beverages' => 'Beverages'
            ];
            
            // Fetch all products
            $sql = "SELECT * FROM products ORDER BY category, productName";
            $result = $conn->query($sql);
            
            // Group products by category
            $products_by_category = [];
            if ($result->num_rows > 0) {
                while($row = $result->fetch_assoc()) {
                    $products_by_category[$row['category']][] = $row;
                }
            }
            
            // Display each category section
            foreach ($categories as $category_id => $category_name) {
                $is_active = $category_id === 'seasoning' ? 'active' : '';
                echo "<div id='{$category_id}-section' class='product-section {$is_active}'>";
                echo "<h1 class='section-label'>{$category_name}</h1>";
                echo "<div class='product-container'>";
                
                if (isset($products_by_category[$category_id])) {
                    foreach ($products_by_category[$category_id] as $product) {
                        // Only show products with stock > 0 in their category sections
                        if ($product['stock'] > 0) {
                            echo "<div class='product-card' data-category='{$category_id}' data-product-name='{$product['productName']}' data-price='{$product['productPrice']}'>";
                            echo "<div class='product-content'>";
                            // Use the correct path to the uploaded image
                            $imageData = base64_encode($product['productImage']);
                            echo "<img src='data:image/jpeg;base64,{$imageData}' alt='{$product['productName']}'>";
                            echo "<h3>{$product['productName']}</h3>";
                            echo "<p class='price'>";
                            echo "<span class='old-price'>₱" . number_format($product['productPrice'] * 1.1, 2) . "</span> ";
                            echo "<span class='new-price'>₱" . number_format($product['productPrice'], 2) . "</span>";
                            echo "</p>";
                            echo "</div>";
                            echo "<div class='cart-actions'>";
                            echo "<input type='number' value='1' min='1' max='{$product['stock']}'>";
                            echo "<button class='add-to-cart' data-product-name='{$product['productName']}' data-product-price='{$product['productPrice']}'>Add to Cart</button>";
                            echo "</div>";
                            echo "</div>";
                        }
                    }
                }
                
                echo "</div>";
                echo "</div>";
            }

            // Add Sold Out Products Section
            echo "<div id='soldout-section' class='product-section'>";
            echo "<h1 class='section-label'>Sold Out Products</h1>";
            echo "<div class='product-container'>";
            
            // Fetch all sold out products (stock = 0) from all categories
            $sql_soldout = "SELECT * FROM products WHERE stock = 0 ORDER BY category, productName";
            $result_soldout = $conn->query($sql_soldout);
            
            if ($result_soldout->num_rows > 0) {
                while($product = $result_soldout->fetch_assoc()) {
                    echo "<div class='product-card soldout'>";
                    echo "<div class='product-content'>";
                    $imageData = base64_encode($product['productImage']);
                    echo "<img src='data:image/jpeg;base64,{$imageData}' alt='{$product['productName']}'>";
                    echo "<h3>{$product['productName']}</h3>";
                    echo "<p class='price'>";
                    echo "<span class='old-price'>₱" . number_format($product['productPrice'] * 1.1, 2) . "</span> ";
                    echo "<span class='new-price'>₱" . number_format($product['productPrice'], 2) . "</span>";
                    echo "</p>";
                    echo "<p class='soldout-label'>Sold Out</p>";
                    echo "</div>";
                    echo "<div class='cart-actions'>";
                    echo "<button class='notify-btn' data-product-name='{$product['productName']}'>Notify When Available</button>";
                    echo "</div>";
                    echo "</div>";
                }
            } else {
                echo "<p class='no-products'>No sold out products at the moment.</p>";
            }
            
            echo "</div>";
            echo "</div>";
            
            $conn->close();
            ?>
        </div>
    </div>

    <script src="productlist.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
    <script>
        // Initialize cart when DOM is loaded
        document.addEventListener("DOMContentLoaded", function() {
            initializeCartElements();
            initializeAddToCartButtons();
        });

        document.querySelectorAll('.sold-out-btn').forEach(button => {
            button.addEventListener('click', function() {
                const productName = this.getAttribute('data-product-name');

                fetch('update_stock.php', {
                    method: 'POST',
                    headers: {
                        'Content-Type': 'application/json'
                    },
                    body: JSON.stringify({ productName })
                })
                .then(response => response.json())
                .then(data => {
                    if (data.status === 'success') {
                        Swal.fire({
                            title: 'Success!',
                            text: data.message,
                            icon: 'success',
                            confirmButtonText: 'OK'
                        }).then((result) => {
                            if (result.isConfirmed) {
                                location.reload();
                            }
                        });
                    } else {
                        Swal.fire({
                            title: 'Error!',
                            text: data.message,
                            icon: 'error',
                            confirmButtonText: 'OK'
                        });
                    }
                })
                .catch(error => {
                    console.error('Error:', error);
                    Swal.fire({
                        title: 'Error!',
                        text: 'An error occurred while updating the product',
                        icon: 'error',
                        confirmButtonText: 'OK'
                    });
                });
            });
        });
    </script>

    <footer>
        <p>&copy; 2025 N&C Herbs and Spices Trading. All Rights Reserved.</p>
    </footer>
</body>
</html>
