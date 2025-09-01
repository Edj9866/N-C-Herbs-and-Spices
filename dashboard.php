<!DOCTYPE html>
<html lang="en">  
      

<head>
    <meta charset="utf-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard | Admin Panel</title>
    
    <!-- Favicon -->
    <link rel="icon" type="image/png" href="Images/LOGO.png">
    
    <!-- Stylesheets -->
    <link rel="stylesheet" href="dashboard.css">  
    <link rel="stylesheet" href="Admin-Dashboard.css">
    <link href="https://unpkg.com/boxicons@2.1.4/css/boxicons.min.css" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600&display=swap" rel="stylesheet">
    
    <!-- Scripts -->
    <script src="js/fontawesome.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
</head>

<body>
    <!-- Sidebar Navigation -->
    <nav class="sidebar">
        <!-- Logo and Menu Toggle -->
        <div class="logo-menu">
            <div class="logo-container">
                <img src="images/LOGO.png" alt="N&C Herbs and Spices" class="logo">
            </div>
            <div class="button-container">
                <button id="theme-toggle">
                    <i class='bx bx-sun'></i>
                </button>
                <button class="toggle-btn">
                    <i class='bx bx-menu'></i>
                </button>
            </div>
        </div>

        <br>

        <!-- Main Navigation Menu -->
        <ul class="list">
            <li class="list-item active">
                <a href="#">
                    <i class='bx bx-grid-alt'></i>
                    <span class="link-name">Dashboard</span>
                </a>
            </li>
            <li class="list-item">
                <a href="#">
                    <i class='bx bx-user'></i>
                    <span class="link-name">User</span>
                </a>
            </li>
            <li class="list-item">
                <a href="#" id="itemManagementBtn">
                    <i class='bx bxs-box'></i>
                    <span class="link-name">Item Management</span>
                </a>
            </li>
            <li class="list-item" id="analyticsBtn">
                <a href="#" id="analyticsBtn">
                    <i class='bx bxs-bar-chart-alt-2'></i>
                    <span class="link-name">Analytics</span>
                </a>
            </li>
            <li class="list-item">
                <a href="#">
                    <i class='bx bx-box'></i>
                    <span class="link-name">Inventory</span>
                </a>
            </li>
            <li class="list-item">
                <a href="#">
                <i class='bx bx-history'></i>                
                <span class="link-name">Order History</span>
                </a>
            </li>
        </ul>

        <!-- Logout Button -->
        <ul class="logout-list">
            <li class="list-item logout">
                <a href="NCHerbsandSpices.php" onclick="logout()">
                    <i class='bx bx-log-out'></i>
                    <span class="link-name">Logout</span>
                </a>
            </li>
        </ul>
    </nav>
    
    <!-- Main Content Area -->
    <div class="main-content">
        <!-- Analytics Section -->
        <section id="analytics" class="content-section">
            <h2>Analytics Dashboard</h2>
            <canvas id="analyticsChart"></canvas>
        </section>

        <!-- User Section -->
        <section id="user" class="content-section" style="display:none;">
            <h2>User Management</h2>
            <div class="user-container">
                <div class="user-table">
                    <table>
                        <thead>
                            <tr>
                                <th>User ID</th>
                                <th>Name</th>
                                <th>Email</th>
                                <th>Status</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php
                            require_once 'db_connect.php';
                            $sql = "SELECT id, name, email, status FROM userTable ORDER BY id DESC";
                            $result = $conn->query($sql);
                            if ($result && $result->num_rows > 0) {
                                while($row = $result->fetch_assoc()) {
                                    echo "<tr>";
                                    echo "<td>" . $row['id'] . "</td>";
                                    echo "<td>" . htmlspecialchars($row['name']) . "</td>";
                                    echo "<td>" . htmlspecialchars($row['email']) . "</td>";
                                    echo "<td>";
                                    $buttonClass = $row['status'] === 'enabled' ? 'status-enabled' : 'status-disabled';
                                    $buttonText = $row['status'] === 'enabled' ? 'Enabled' : 'Disabled';
                                    echo "<button class='status-toggle-btn {$buttonClass}' data-user-id='{$row['id']}' data-current-status='{$row['status']}'>";
                                    echo $buttonText;
                                    echo "</button>";
                                    echo "</td>";
                                    echo "</tr>";
                                }
                            } else {
                                echo "<tr><td colspan='4' style='text-align: center;'>No users found</td></tr>";
                            }
                            ?>
                        </tbody>
                    </table>
                </div>
            </div>
        </section>

        <!-- Order History Section -->
        <section id="order-history" class="content-section" style="display:none;">
            <h2>Order History</h2>
            <div class="order-history-container">
                <div class="order-history-header">
                    <h3>Recent Orders</h3>
                    <div class="search-bar">
                        <input type="text" id="order-search" placeholder="Search orders...">
                        <button type="button"><i class='bx bx-search'></i></button>
                    </div>
                </div>
                <div class="order-history-table">
                    <table>
                        <thead>
                            <tr>
                                <th>Customer</th>
                                <th>Date</th>
                                <th>Total Amount</th>
                                <th>Actions</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php
                            require_once 'db_connect.php';
                            $sql = "SELECT * FROM checkout ORDER BY id DESC";
                            $result = $conn->query($sql);
                            if ($result && $result->num_rows > 0) {
                                while($row = $result->fetch_assoc()) {
                                    echo "<tr>";
                                    $customerName = (isset($row['firstname']) ? $row['firstname'] : '') . ' ' . (isset($row['lastname']) ? $row['lastname'] : '');
                                    echo "<td>" . htmlspecialchars(trim($customerName) ?: 'Unknown Customer') . "</td>";
                                    echo "<td>" . (isset($row['date']) ? date('M d, Y h:i A', strtotime($row['date'])) : 'N/A') . "</td>";
                                    echo "<td>₱" . number_format(isset($row['grandTotal']) ? $row['grandTotal'] : 0, 2) . "</td>";
                                    echo "<td><button class='view-btn' data-order='" . htmlspecialchars(json_encode($row), ENT_QUOTES) . "'><i class='bx bx-show'></i> View</button></td>";
                                    echo "</tr>";
                                }
                            } else {
                                echo "<tr><td colspan='4' style='text-align: center;'>No orders found</td></tr>";
                            }
                            ?>
                        </tbody>
                    </table>
                </div>
            </div>
        </section>

        <!-- Inventory Section -->
        <section id="inventory" class="content-section">
            <h2>Inventory Management</h2>
            <div class="inventory-management-container">
                <div class="inventory-list">
                    <div class="inventory-header">
                        <h3>Product List</h3>
                        <div class="search-bar" style="margin-left: 20px;">
                            <input type="text" id="inventory-search" class="inventory-search-bar" placeholder="Search products...">
                            <button type="button"><i class='bx bx-search'></i></button>
                        </div>
                        <button class="add-inventory-btn" id="itemManagementBtn">
                            <i class='bx bx-plus'></i>
                            Add New Item
                        </button>
                    </div>
                    <div class="inventory-tables-container"> 
                        <h3>Available Products</h3>
                        <div class="table-scroll-wrapper available-products-table">
                            <table>
                                <thead>
                                    <tr>
                                        <th>Category</th>
                                        <th>Product Name</th>
                                        <th>Price</th>
                                        <th>Stock</th>
                                        <th>Status</th>
                                        <th>Actions</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <?php
                                    require_once 'db_connect.php';
                                    
                                    // Fetch available products (stock > 0)
                                    $sql_available = "SELECT category, productName, productPrice, stock FROM products WHERE stock > 0 ORDER BY stock ASC, category, productName";
                                    $result_available = $conn->query($sql_available);
                                    
                                    if ($result_available->num_rows > 0) {
                                        while($row = $result_available->fetch_assoc()) {
                                            echo "<tr>";
                                            echo "<td>" . ucfirst($row['category']) . "</td>";
                                            echo "<td>" . $row['productName'] . "</td>";
                                            echo "<td>₱" . number_format($row['productPrice'], 2) . "</td>";
                                            echo "<td>" . $row['stock'] . "</td>";
                                            echo "<td>Available</td>";
                                            echo "<td>";
                                            echo "<button class='edit-btn' data-product-name='" . htmlspecialchars($row['productName'], ENT_QUOTES) . "' data-category='" . htmlspecialchars($row['category'], ENT_QUOTES) . "' data-price='" . htmlspecialchars($row['productPrice'], ENT_QUOTES) . "' data-stock='" . htmlspecialchars($row['stock'], ENT_QUOTES) . "'><i class='bx bx-edit'></i></button>";
                                            echo "<button class='delete-btn' data-product-name='" . htmlspecialchars($row['productName'], ENT_QUOTES) . "'><i class='bx bx-trash'></i></button>";
                                            echo "</td>";
                                            echo "</tr>";
                                        }
                                    } else {
                                        echo "<tr><td colspan='6' style='text-align: center;'>No available products found</td></tr>";
                                    }
                                    ?>
                                </tbody>
                            </table>
                        </div>

                        <h3 style="margin-top: 30px;">Sold Out Products</h3>
                        <div class="table-scroll-wrapper sold-out-products-table">
                            <table>
                                <thead>
                                    <tr>
                                        <th>Category</th>
                                        <th>Product Name</th>
                                        <th>Price</th>
                                        <th>Stock</th>
                                        <th>Status</th>
                                        <th>Actions</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <?php
                                    // Fetch sold out products (stock = 0 or empty)
                                    $sql_soldout = "SELECT category, productName, productPrice, stock FROM products WHERE stock <= 0 OR stock IS NULL ORDER BY stock ASC, category, productName";
                                    $result_soldout = $conn->query($sql_soldout);
                                    
                                    if ($result_soldout->num_rows > 0) {
                                        while($row = $result_soldout->fetch_assoc()) {
                                            echo "<tr>";
                                            echo "<td>" . ucfirst($row['category']) . "</td>";
                                            echo "<td>" . $row['productName'] . "</td>";
                                            echo "<td>₱" . number_format($row['productPrice'], 2) . "</td>";
                                            echo "<td>" . ($row['stock'] ?: '0') . "</td>"; // Display 0 if stock is null/empty
                                            echo "<td>Sold Out</td>";
                                            echo "<td>";
                                            echo "<button class='edit-btn' data-product-name='" . htmlspecialchars($row['productName'], ENT_QUOTES) . "' data-category='" . htmlspecialchars($row['category'], ENT_QUOTES) . "' data-price='" . htmlspecialchars($row['productPrice'], ENT_QUOTES) . "' data-stock='" . htmlspecialchars($row['stock'], ENT_QUOTES) . "'><i class='bx bx-edit'></i></button>";
                                            // Optionally add delete for sold out?
                                            // echo "<button class='delete-btn' data-product-name='" . htmlspecialchars($row['productName'], ENT_QUOTES) . "'><i class='bx bx-trash'></i></button>";
                                            echo "</td>";
                                            echo "</tr>";
                                        }
                                    } else {
                                        echo "<tr><td colspan='6' style='text-align: center;'>No sold out products</td></tr>";
                                    }
                                    // Close connection only after all queries
                                    //$conn->close(); 
                                    ?>
                                </tbody>
                            </table>
                        </div>
                    </div>
                </div>
            </div>
        </section>


        <!-- Edit Product Modal -->
        <div id="editModal" class="modal">
            <div class="modal-content">
                <span class="close">&times;</span>
                <h3>Edit Product</h3>
                <form id="editForm" method="POST" action="update_product.php">
                    <input type="hidden" name="originalProductName" id="originalProductName" />
                    <div class="form-group">
                        <label>Category:</label>
                        <select name="category" id="editCategory" required>
                            <option value="seasoning">Seasoning & Baking Ingredients</option>
                            <option value="dairy">Dairy Ingredients</option>
                            <option value="snacks">Snacks</option>
                            <option value="beverages">Beverages</option>
                        </select>
                    </div>
                    <div class="form-group">
                        <label>Product Name:</label>
                        <input type="text" name="productName" id="editProductName" required />
                    </div>
                    <div class="form-group">
                        <label>Price:</label>
                        <div class="price-input-container">
                            <span>₱</span>
                            <input type="number" step="0.01" name="productPrice" id="editProductPrice" required />
                        </div>
                    </div>
                    <div class="form-group">
                        <label>Stock:</label>
                        <input type="number" name="stock" id="editStock" min="0" required />
                    </div>
                    <div class="modal-buttons">
                        <button type="button" class="cancel-btn">Cancel</button>
                        <button type="submit" class="update-btn">Update</button>
                    </div>
                </form>
            </div>
        </div>


        <!-- Item Management Section -->
        <section id="item-management" class="content-section">
            <h2>Item Management</h2>
            <div class="item-container">
                <form id="item-form" enctype="multipart/form-data" method="POST" action="save_item.php">
                    <!-- Hidden Product ID for updates -->
                    <input type="hidden" id="product-id" name="product-id">
                    
                    <!-- Image Upload Container -->
                    <div class="image-upload-container">
                        <div class="image-upload-section">
                            <label for="productImage">
                                <img id="preview-image" src="#" alt="Preview">
                                <span id="upload-text">Upload image</span>
                            </label>
                            <input type="file" id="productImage" name="productImage" accept="image/*" required>
                        </div>
                        <label class="upload-btn" for="productImage">Upload Product Photo</label>
                    </div>

                    <!-- Category Dropdown -->
                    <div class="form-group">
                        <label for="category">Category</label>
                        <select id="category" name="category">
                            <option value="seasoning">Seasoning & Baking Ingredients</option>
                            <option value="dairy">Dairy Ingredients</option>
                            <option value="snacks">Snacks</option>
                            <option value="beverages">Beverages</option>
                        </select>
                    </div>

                    <!-- Product Name -->
                    <div class="form-group">
                        <label for="product-name">Product Name</label>
                        <input type="text" id="product-name" name="product-name" placeholder="Enter product name" required/>
                    </div>

                    <!-- Product Price -->
                    <div class="form-group">
                        <label for="product-price">Product Price</label>
                        <div class="price-input-container">
                            <span>₱</span>
                            <input type="number" id="product-price" name="product-price" placeholder="0.00" step="0.01" required />
                        </div>
                    </div>

                    <!-- Stock Quantity -->
                    <div class="form-group">
                        <label for="product-stock">Stock Quantity</label>
                        <input type="number" id="product-stock" name="product-stock" placeholder="Enter stock quantity" min="0" required />
                    </div>

                    <!-- Save Button -->
                    <button type="submit" id="submit-btn">Saved Product</button>

                    <!-- Message Display -->
                    <div id="message"></div>
                </form>
            </div>
        </section>

        <!-- Dashboard Summary Section -->
        <section id="dashboard-summary" class="content-section">
            <h2>Dashboard</h2>
            <!-- Sales Summary Cards -->
            <div class="summary-cards">
                <div class="card today-sales">
                    <h3>Today's Sales</h3>
                    <?php
                    // Calculate today's total sales
                    $today = date('Y-m-d');
                    $sql_today = "SELECT SUM(grandTotal) as today_total FROM checkout WHERE DATE(date) = '$today'";
                    $result_today = $conn->query($sql_today);
                    $today_sales = 0;
                    if ($result_today && $row_today = $result_today->fetch_assoc()) {
                        $today_sales = $row_today['today_total'] ?: 0;
                    }

                    // Calculate yesterday's total sales
                    $yesterday = date('Y-m-d', strtotime('-1 day'));
                    $sql_yesterday = "SELECT SUM(grandTotal) as yesterday_total FROM checkout WHERE DATE(date) = '$yesterday'";
                    $result_yesterday = $conn->query($sql_yesterday);
                    $yesterday_sales = 0;
                    if ($result_yesterday && $row_yesterday = $result_yesterday->fetch_assoc()) {
                        $yesterday_sales = $row_yesterday['yesterday_total'] ?: 0;
                    }

                    // Calculate percentage change
                    $percent_change = 0;
                    if ($yesterday_sales > 0) {
                        $percent_change = (($today_sales - $yesterday_sales) / $yesterday_sales) * 100;
                    }
                    ?>
                    <p class="amount">
                        <span class="currency">₱</span>
                        <span id="todaySales"><?php echo number_format($today_sales, 2); ?></span>
                    </p>
                    <p class="comparison">vs yesterday: 
                        <span class="trend <?php echo $percent_change >= 0 ? 'trend-up' : 'trend-down'; ?>">
                            <?php echo ($percent_change >= 0 ? '+' : '') . number_format($percent_change, 1) . '%'; ?>
                        </span>
                    </p>
                </div>
                <div class="card yesterday-sales">
                    <h3>Yesterday's Sales</h3>
                    <p class="amount">
                        <span class="currency">₱</span>
                        <span id="yesterdaySales"><?php echo number_format($yesterday_sales, 2); ?></span>
                    </p>
                </div>
            </div>

            <div class = "chart-container">
                <canvas id="productSalesPieChart"></canvas>
            </div>
            
        </section>
    </div>

    <!-- Order Summary Modal -->
    <div id="orderSummaryModal" class="modal">
        <div class="modal-content">
            <span class="close">&times;</span>
            <h2>Order Summary</h2>
            <div class="order-details">
                <div class="customer-info">
                    <h3>Customer Information</h3>
                    <p><strong>Name:</strong> <span id="modal-customer-name"></span></p>
                    <p><strong>Email:</strong> <span id="modal-customer-email"></span></p>
                    <p><strong>Phone:</strong> <span id="modal-customer-phone"></span></p>
                    <p><strong>Address:</strong> <span id="modal-customer-address"></span></p>
                </div>
                <div class="order-items">
                    <h3>Order Items</h3>
                    <table style="width:50%;">
                        <thead>
                            <tr>
                                <th>Product</th>
                            </tr>
                        </thead>
                        <tbody id="modal-product-list">
                            <!-- Product items will be inserted here -->
                        </tbody>
                    </table>
                </div>
                <div class="order-totals">
                    <h3>Order Totals</h3>
                    <p><strong>Subtotal:</strong> <span id="modal-subtotal"></span></p>
                    <p><strong>Shipping:</strong> <span id="modal-shipping"></span></p>
                    <p><strong>Additional Charges:</strong> <span id="modal-additional"></span></p>
                    <p><strong>Grand Total:</strong> <span id="modal-grand-total"></span></p>
                </div>
            </div>
        </div>
    </div>

    <!-- Scripts -->
    <script>
    document.addEventListener('DOMContentLoaded', () => {
        const sections = {
            dashboard: document.getElementById('dashboard-summary'),
            analytics: document.getElementById('analytics'),
            inventory: document.getElementById('inventory'),
            itemManagement: document.getElementById('item-management')
        };

        const sidebarItems = document.querySelectorAll('.sidebar .list-item');
        let currentSection = 'dashboard';

        // Function to switch sections with animation
        function switchSection(newSection) {
            // Hide current section
            if (sections[currentSection]) {
                sections[currentSection].style.opacity = '0';
                sections[currentSection].style.transform = 'translateX(20px)';
                setTimeout(() => {
                    sections[currentSection].style.display = 'none';
                }, 300);
            }

            // Show new section
            if (sections[newSection]) {
                setTimeout(() => {
                    sections[newSection].style.display = 'block';
                    // Force reflow
                    sections[newSection].offsetHeight;
                    sections[newSection].style.opacity = '1';
                    sections[newSection].style.transform = 'translateX(0)';
                    currentSection = newSection;
                }, 300);
            }
        }

        // Initialize dashboard as active
        sections.dashboard.style.display = 'block';
        sections.dashboard.style.opacity = '1';
        sections.dashboard.style.transform = 'translateX(0)';
        sections.analytics.style.display = 'none';
        sections.inventory.style.display = 'none';
        sections.itemManagement.style.display = 'none';

        // Add click handlers to sidebar items
        sidebarItems.forEach(item => {
            item.addEventListener('click', function(e) {
                e.preventDefault();

                // Remove active class from all items
                sidebarItems.forEach(i => i.classList.remove('active'));
                
                // Add active class to clicked item
                this.classList.add('active');

                // Get the link name text
                const linkName = this.querySelector('.link-name').textContent.trim();

                // Determine which section to show based on link name
                switch(linkName) {
                    case 'Dashboard':
                        switchSection('dashboard');
                        break;
                    case 'Analytics':
                        switchSection('analytics');
                        break;
                    case 'Inventory':
                        switchSection('inventory');
                        break;
                    case 'Item Management':
                        switchSection('itemManagement');
                        break;
                    default:
                        break;
                }
            });
        });

        // Add click handler for the Add New Item button in Inventory
        const addInventoryButton = document.querySelector('.add-inventory-btn#itemManagementBtn'); // More specific selector
        const itemManagementSidebarLink = document.querySelector('.list-item a[href="#"][id="itemManagementBtn"] .link-name')?.closest('.list-item'); // Find sidebar item

        if (addInventoryButton && itemManagementSidebarLink) {
            addInventoryButton.addEventListener('click', function(e) {
                e.preventDefault(); // Prevent any default button action

                // Switch to the item management section
                switchSection('itemManagement');

                // Update sidebar active state
                sidebarItems.forEach(i => i.classList.remove('active'));
                itemManagementSidebarLink.classList.add('active');
            });
        }
    });

    const salesData = {
        "Pepper": [50, 70, 90, 100, 120, 80, 110, 130, 150, 140, 160, 180],
        "Cumin Powder": [40, 60, 80, 90, 100, 95, 105, 125, 135, 145, 155, 165],
        "Oregano Powder": [30, 50, 70, 85, 95, 90, 100, 115, 125, 130, 140, 150],
        "Paprika": [20, 40, 60, 75, 85, 80, 90, 100, 110, 120, 130, 140]
    };
    
    const labels = ["Jan", "Feb", "Mar", "Apr", "May", "Jun", "Jul", "Aug", "Sep", "Oct", "Nov", "Dec"];

    const themeToggle = document.getElementById('theme-toggle');
    
    // Check for saved theme preference
    const savedTheme = localStorage.getItem('theme') || 'dark';
    document.documentElement.setAttribute('data-theme', savedTheme);
    themeToggle.querySelector('i').className = savedTheme === 'light' ? 'bx bx-moon' : 'bx bx-sun';

    themeToggle.addEventListener('click', () => {
        const root = document.documentElement;
        const currentTheme = root.getAttribute('data-theme');
        const newTheme = currentTheme === 'light' ? 'dark' : 'light';
        
        // Add a transition class to body
        document.body.classList.add('theme-transitioning');
        
        localStorage.setItem('theme', newTheme);
        root.setAttribute('data-theme', newTheme);
        themeToggle.querySelector('i').className = newTheme === 'light' ? 'bx bx-moon' : 'bx bx-sun';
        
        updateChartColors(newTheme);
        
        // Recreate pie charts with new theme colors
        //createPieChart();
        
        // Remove transition class after animation completes
        setTimeout(() => {
            document.body.classList.remove('theme-transitioning');
        }, 300);
    });

    function updateChartColors(theme) {
        const chartTextColor = theme === 'light' ? '#252535' : '#ffffff';
        const chartGridColor = theme === 'light' ? 'rgba(37, 37, 53, 0.1)' : 'rgba(255, 255, 255, 0.2)';
        
        if (window.chart) {
            window.chart.options.plugins.title.color = chartTextColor;
            window.chart.options.plugins.legend.labels.color = chartTextColor;
            window.chart.options.scales.x.ticks.color = chartTextColor;
            window.chart.options.scales.y.ticks.color = chartTextColor;
            window.chart.options.scales.x.grid.color = chartGridColor;
            window.chart.options.scales.y.grid.color = chartGridColor;
            
            window.chart.options.plugins.tooltip = {
                backgroundColor: theme === 'light' ? '#ffffff' : '#2d2d3a',
                titleColor: chartTextColor,
                bodyColor: chartTextColor,
                borderColor: theme === 'light' ? '#e8e9f3' : '#383848',
                borderWidth: 1,
                padding: 12
            };
            
            window.chart.update();
        }
    }

    function createChart(ctx, title, data) {
        const currentTheme = document.documentElement.getAttribute('data-theme');
        const chartTextColor = currentTheme === 'light' ? '#252535' : '#ffffff';
        const chartGridColor = currentTheme === 'light' ? 'rgba(37, 37, 53, 0.1)' : 'rgba(255, 255, 255, 0.2)';

        // Updated color palette that works well in both themes
        const chartColors = [
            '#4ECDC4',   // Primary Turquoise
            '#FF6B6B',   // Complementary Coral
            '#45B7D1',   // Light Blue
            '#96CEB4',   // Sage Green
            '#7A6FF0',   // Purple
            '#FFB347',   // Orange
            '#F15BB5',   // Pink
            '#2D82B7'    // Deep Blue
        ];

        window.chart = new Chart(ctx, {
            type: 'line',
            data: {
                labels: labels,
                datasets: Object.keys(data).map((product, index) => ({
                    label: product,
                    data: data[product],
                    borderColor: chartColors[index % chartColors.length],
                    backgroundColor: `${chartColors[index % chartColors.length]}15`,
                    borderWidth: 3,
                    pointRadius: 5,
                    pointBackgroundColor: chartColors[index % chartColors.length],
                    pointBorderColor: currentTheme === 'light' ? '#ffffff' : '#2d2d3a',
                    pointBorderWidth: 2,
                    fill: true,
                    tension: 0.4
                }))
            },
            options: {
                responsive: true,
                plugins: {
                    title: {
                        display: true,
                        text: title,
                        color: chartTextColor,
                        font: {
                            size: 18,
                            weight: 'bold',
                            family: "'Poppins', sans-serif"
                        },
                        padding: 20
                    },
                    legend: {
                        labels: {
                            color: chartTextColor,
                            font: {
                                size: 14,
                                family: "'Poppins', sans-serif"
                            },
                            padding: 20,
                            usePointStyle: true,
                            pointStyle: 'circle'
                        },
                        position: 'top'
                    },
                    tooltip: {
                        backgroundColor: currentTheme === 'light' ? '#ffffff' : '#2d2d3a',
                        titleColor: chartTextColor,
                        bodyColor: chartTextColor,
                        bodyFont: {
                            family: "'Poppins', sans-serif"
                        },
                        padding: 12,
                        borderColor: currentTheme === 'light' ? '#e8e9f3' : '#383848',
                        borderWidth: 1,
                        boxShadow: '0 4px 6px rgba(0,0,0,0.1)'
                    }
                },
                scales: {
                    x: {
                        grid: {
                            color: chartGridColor,
                            drawBorder: false
                        },
                        ticks: {
                            color: chartTextColor,
                            font: {
                                size: 12,
                                family: "'Poppins', sans-serif"
                            }
                        }
                    },
                    y: {
                        grid: {
                            color: chartGridColor,
                            drawBorder: false
                        },
                        ticks: {
                            color: chartTextColor,
                            font: {
                                size: 12,
                                family: "'Poppins', sans-serif"
                            }
                        }
                    }
                }
            }
        });
    }

    //createChart(document.getElementById('analyticsChart').getContext('2d'), 'Sales Data Overview', salesData);

    const productSalesData = {
        "Pepper": { quantity: 150, amount: 7500 },
        "Cumin Powder": { quantity: 120, amount: 6000 },
        "Oregano Powder": { quantity: 180, amount: 7200 },
        "Paprika": { quantity: 130, amount: 5150 }
    };

    // Initialize the dashboard
    document.addEventListener('DOMContentLoaded', () => {
        createChart(document.getElementById('analyticsChart').getContext('2d'), 'Sales Data Overview', salesData);
        //createProductSalesBarChart();
    });

    document.getElementById('item-form').addEventListener('submit', function(e) {
        e.preventDefault();
        
        const formData = new FormData(this);
        
        fetch('save_item.php', {
            method: 'POST',
            body: formData
        })
        .then(response => {
            if (!response.ok) {
                throw new Error('Network response was not ok');
            }
            return response.json();
        })
        .then(data => {
            if (data.status === 'success') {
                // Clear the form
                this.reset();
                // Clear the image preview
                const preview = document.getElementById('preview-image');
                const uploadText = document.getElementById('upload-text');
                preview.src = '#';
                preview.style.display = 'none';
                uploadText.style.display = 'block';
                
                // Show Sweet Alert success message
                Swal.fire({
                    title: 'Success!',
                    text: data.message,
                    icon: 'success',
                    confirmButtonColor: '#4CAF50',
                    confirmButtonText: 'OK',
                    timer: 3000,
                    timerProgressBar: true,
                    showClass: {
                        popup: 'animate__animated animate__fadeInDown'
                    },
                    hideClass: {
                        popup: 'animate__animated animate__fadeOutUp'
                    }
                });
            } else {
                // Show Sweet Alert error message
                Swal.fire({
                    title: 'Error!',
                    text: data.message,
                    icon: 'error',
                    confirmButtonColor: '#f44336',
                    confirmButtonText: 'OK'
                });
            }
        })
        .catch(error => {
            console.error('Error:', error);
            // Show Sweet Alert error message for network issues
            Swal.fire({
                title: 'Error!',
                text: 'An error occurred while saving the product. Please try again.',
                icon: 'error',
                confirmButtonColor: '#f44336',
                confirmButtonText: 'OK'
            });
        });
    });

    // Add image preview functionality
    document.getElementById('productImage').addEventListener('change', function(e) {
        const preview = document.getElementById('preview-image');
        const uploadText = document.getElementById('upload-text');
        const file = e.target.files[0];
        
        if (file) {
            const reader = new FileReader();
            reader.onload = function(e) {
                preview.src = e.target.result;
                preview.style.display = 'block';
                uploadText.style.display = 'none';
            }
            reader.readAsDataURL(file);
        } else {
            preview.style.display = 'none';
            uploadText.style.display = 'block';
        }
    });

    function openOrderModal(orderData) {
        console.log('Opening modal');
        try {
            const data = JSON.parse(orderData);
            // Populate customer info
            document.getElementById('modal-customer-name').textContent = data.firstname + ' ' + data.lastname;
            document.getElementById('modal-customer-email').textContent = data.email || 'N/A';
            document.getElementById('modal-customer-phone').textContent = data.contactNo || 'N/A';
            document.getElementById('modal-customer-address').textContent =
                (data.streetAddress ? data.streetAddress + ', ' : '') +
                (data.barangay ? data.barangay + ', ' : '') +
                (data.municipality ? data.municipality + ', ' : '') +
                (data.zipcode ? data.zipcode : '');
            // Populate product list
            
            const productList = document.getElementById('modal-product-list');
            productList.innerHTML = '';
            if (typeof data.products === 'string' && data.products.trim().length > 0 && (data.products.trim().startsWith('[') === false)) {
                // Split the string by comma and display each as a row
                const items = data.products.split(/,(?![^()]*\))/);
                items.forEach(item => {
                    // Example: "Onion Powder (1 x ₱266.00)"
                    const match = item.match(/^(.*?)\s*\((\d+)\s*x\s*₱([\d.]+)\)/);
                    if (match) {
                        const name = match[1].trim();
                        const quantity = match[2];
                        const price = match[3];
                        const row = document.createElement('tr');
                        row.innerHTML = `
                            <td>${name}</td>
                            <td style=\"text-align:center;\">${quantity}</td>
                            <td style=\"text-align:right;\">₱${parseFloat(price).toFixed(2)}</td>
                        `;
                        productList.appendChild(row);
                    } else {
                        // fallback: show the whole string in one cell
                        const row = document.createElement('tr');
                        row.innerHTML = `<td colspan=\"3\">${item.trim()}</td>`;
                        productList.appendChild(row);
                    }
                });
            } else if (data.productName) {
                // If productName exists, show it as a single row
                const row = document.createElement('tr');
                row.innerHTML = `<td colspan=\"3\">${data.productName}</td>`;
                productList.appendChild(row);
            } else {
                let products = [];
                try {
                    products = JSON.parse(data.products || '[]');
                } catch (e) {
                    console.error('Error parsing products:', e);
                    products = [];
                }
                products.forEach(product => {
                    const row = document.createElement('tr');
                    row.innerHTML = `
                        <td>${product.productName || product.productname || 'N/A'}</td>
                        <td style=\"text-align:center;\">${product.quantity || '0'}</td>
                        <td style=\"text-align:right;\">₱${parseFloat(product.price || 0).toFixed(2)}</td>
                    `;
                    productList.appendChild(row);
                });
            }
            // Populate totals
            document.getElementById('modal-subtotal').textContent = '₱' + parseFloat(data.subTotal || 0).toFixed(2);
            document.getElementById('modal-shipping').textContent = '₱' + parseFloat(data.shipping || 0).toFixed(2);
            document.getElementById('modal-additional').textContent = '₱' + parseFloat(data.additional || 0).toFixed(2);
            document.getElementById('modal-grand-total').textContent = '₱' + parseFloat(data.grandTotal || 0).toFixed(2);
            // Show modal using .active class
            var modal = document.getElementById('orderSummaryModal');
            modal.classList.add('active');
        } catch (error) {
            console.error('Error opening modal:', error);
            Swal.fire({
                title: 'Error!',
                text: 'Failed to load order details',
                icon: 'error',
                confirmButtonText: 'OK'
            });
        }
    }
    // Add close event for modal close button
    window.addEventListener('DOMContentLoaded', function() {
        var closeBtn = document.querySelector('#orderSummaryModal .close');
        if (closeBtn) {
            closeBtn.addEventListener('click', function() {
                document.getElementById('orderSummaryModal').classList.remove('active');
            });
        }
    });
    // Add debug log to view button click event
    window.addEventListener('DOMContentLoaded', function() {
        document.addEventListener('click', function(e) {
            if (e.target.closest('.view-btn')) {
                const button = e.target.closest('.view-btn');
                const orderData = button.getAttribute('data-order');
                console.log('View button clicked', orderData);
                if (orderData) {
                    openOrderModal(orderData);
                } else {
                    Swal.fire({
                        title: 'Error!',
                        text: 'No order data found',
                        icon: 'error',
                        confirmButtonText: 'OK'
                    });
                }
            }
        });
    });

    document.addEventListener('DOMContentLoaded', function() {
        // Handle status toggle buttons
        document.addEventListener('click', function(e) {
            if (e.target.classList.contains('status-toggle-btn')) {
                const button = e.target;
                const userId = button.dataset.userId;
                const currentStatus = button.dataset.currentStatus;
                const newStatus = currentStatus === 'enabled' ? 'disabled' : 'enabled';

                // Show confirmation dialog
                Swal.fire({
                    title: 'Confirm Status Change',
                    text: `Are you sure you want to ${newStatus === 'enabled' ? 'enable' : 'disable'} this user?`,
                    icon: 'warning',
                    showCancelButton: true,
                    confirmButtonColor: '#3085d6',
                    cancelButtonColor: '#d33',
                    confirmButtonText: 'Yes, change it!'
                }).then((result) => {
                    if (result.isConfirmed) {
                        // Send AJAX request to update status
                        fetch('update_user_status.php', {
                            method: 'POST',
                            headers: {
                                'Content-Type': 'application/x-www-form-urlencoded',
                            },
                            body: `userId=${userId}&status=${newStatus}`
                        })
                        .then(response => response.json())
                        .then(data => {
                            if (data.status === 'success') {
                                // Update button appearance
                                button.textContent = newStatus === 'enabled' ? 'Enabled' : 'Disabled';
                                button.classList.remove('status-enabled', 'status-disabled');
                                button.classList.add(newStatus === 'enabled' ? 'status-enabled' : 'status-disabled');
                                button.dataset.currentStatus = newStatus;

                                Swal.fire(
                                    'Updated!',
                                    'User status has been updated.',
                                    'success'
                                );
                            } else {
                                Swal.fire(
                                    'Error!',
                                    'Failed to update user status.',
                                    'error'
                                );
                            }
                        })
                        .catch(error => {
                            console.error('Error:', error);
                            Swal.fire(
                                'Error!',
                                'An error occurred while updating status.',
                                'error'
                            );
                        });
                    }
                });
            }
        });
    });

    function logout() {
        Swal.fire({
            title: 'Are you sure?',
            text: "You will be logged out of your account",
            icon: 'warning',
            showCancelButton: true,
            confirmButtonColor: '#3085d6',
            cancelButtonColor: '#d33',
            confirmButtonText: 'Yes, logout!'
        }).then((result) => {
            if (result.isConfirmed) {
                // Clear session
                fetch('logout.php')
                    .then(response => response.text())
                    .then(data => {
                        Swal.fire({
                            title: 'Logged Out!',
                            text: 'You have been successfully logged out.',
                            icon: 'success',
                            timer: 1500,
                            showConfirmButton: false
                        }).then(() => {
                            window.location.href = 'NCHerbsandSpices.php';
                        });
                    });
            }
        });
    }

    // Order History Search Functionality
    document.addEventListener('DOMContentLoaded', function() {
        const searchInput = document.getElementById('order-search');
        const orderTable = document.querySelector('.order-history-table table');
        const searchButton = document.querySelector('.order-history-header .search-bar button');

        function filterOrders(searchTerm) {
            const rows = orderTable.querySelectorAll('tbody tr');
            searchTerm = searchTerm.toLowerCase();

            rows.forEach(row => {
                const customerCell = row.cells[0].textContent.toLowerCase();
                const dateCell = row.cells[1].textContent.toLowerCase();
                const amountCell = row.cells[2].textContent.toLowerCase();
                
                const matches = customerCell.includes(searchTerm) || 
                              dateCell.includes(searchTerm) || 
                              amountCell.includes(searchTerm);
                
                row.style.display = matches ? '' : 'none';
            });
        }

        // Search on input change
        searchInput.addEventListener('input', function() {
            filterOrders(this.value);
        });

        // Search on button click
        searchButton.addEventListener('click', function() {
            filterOrders(searchInput.value);
        });

        // Search on Enter key press
        searchInput.addEventListener('keypress', function(e) {
            if (e.key === 'Enter') {
                filterOrders(this.value);
            }
        });
    });
    </script>

    <script src="dashboard.js"></script>
    <?php
    // Close the database connection after all operations are complete
    if (isset($conn)) {
        $conn->close();
    }
    ?>
</body>
</html>