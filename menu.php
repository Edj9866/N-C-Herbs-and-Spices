<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">  
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>N&C Herbs and Spices</title>
    <link rel="icon" type="image/png" href="Images/LOGO.png">
    <link rel="stylesheet" href="menu.css">
    <link href='https://unpkg.com/boxicons@2.1.4/css/boxicons.min.css' rel='stylesheet'>
    <script>
        // Calculate initial cart count before page loads
        const initialCartData = JSON.parse(localStorage.getItem('cart')) || [];
        const initialCount = initialCartData.reduce((total, item) => total + item.quantity, 0);
    </script>
    <script src="cart.js"></script>
</head>

<body>
    <header class="header">
        <nav class="navbar">
            <a href="#home">Home</a>
            <a href="#about">About</a>
            <a href="#faqs">FAQs</a>
            <a href="#products">Products</a>
            <a href="#contact">Contact</a>
        </nav>
        
        <div class="search-cart">
            <form action="#" class="search-bar">
                <input type="text" placeholder="Search">
                <button type="submit"><i class='bx bx-search'></i></button>
            </form>
        </div> 
    
            <!-- Cart Icon -->
            <div class="cart-icon" id="cart-icon">
                <i class='bx bx-cart'></i>
                <span class="cart-count"><?php echo $initialCount; ?></span>
            </div>
        </div>
    </header>
    
    <div class="message-box">
        <i class='bx bx-check-circle'></i>
        <span>Item added to cart successfully!</span>
    </div>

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

    <section id="home" class="section">
        <div class="learn-more-container">
            <button id="learn-more-btn" type="button" class="btn1">Learn More</button>
        </div>
    </section>
    
    <section id="about" class="section">
        <h1>About Us</h1>
        <p>N&C Herbs and Spices Trading, owned by Niño Dela Rosa and Ma. Carmela Dela Rosa, is a Bulacan, Philippines-based company 
            dedicated to sourcing and providing high-quality herbs and spices to culinary enthusiasts and professionals. 
            Established in 2019, we believe that the right seasonings can transform 
            ordinary dishes into extraordinary culinary experiences, and we're passionate 
            about bringing the diverse world of flavors to your kitchen. </p>
    </section>

    <section id="faqs" class="section">
            <h1>FAQs</h1>
            <div class="faq-item">
                <p class="question"><strong>1. How did N&C Herbs and Spices Trading get started?</strong></p>
                <p class="answer">N&C Herbs and Spices Trading began in 2019. The founder was working in a food manufacturing industry and, recognizing the availability of products, his wife suggested selling them online. This initial idea led to the establishment of the business.</p>
            </div>
            <div class="faq-item">
                <p class="question"><strong>2. Where can I buy products from N&C Herbs and Spices Trading?</strong></p>
                <p class="answer">You can purchase products from N&C Herbs and Spices Trading through various online platforms such as Shopee, Lazada, and TikTok. They also have a physical store that welcomes walk-in customers for both retail and wholesale purchases. Additionally, customers who chat directly on their Facebook pages are also considered walk-in clients.</p>
            </div>
            <div class="faq-item">
                <p class="question"><strong>3. How can I contact N&C Herbs and Spices Trading to place an order or ask questions?</strong></p>
                <p class="answer">N&C Herbs and Spices Trading primarily interacts with customers through phone calls, Viber, and in-person visits at their physical store.</p>
            </div>
            <div class="faq-item">
                <p class="question"><strong>4. Does N&C Herbs and Spices Trading offer different prices for online and in-store purchases?</strong></p>
                <p class="answer">Yes, N&C Herbs and Spices Trading offers lower prices for walk-in customers at their physical store compared to their online platform prices.</p>
            </div>
            <div class="faq-item">
                <p class="question"><strong>5. What are N&C Herbs and Spices Trading's future plans for growth?</strong></p>
                <p class="answer">N&C Herbs and Spices Trading has ambitions to become a top distributor of powder seasoning in the Philippines. They also plan to expand their online presence to other platforms and explore new e-commerce strategies to achieve a competitive edge.</p>
            </div>
    </section>
    
    <script>
        document.querySelectorAll('.faq-item').forEach(item => {
            item.addEventListener('click', () => {
                item.classList.toggle('active');
            });
        });
    </script>

    <section id="products">
        <h1>Best Selling Products</h1>
       
        <div class="product-container">
            <div class="product-card">
                <img src="Seasoning/Black Pepper Powder.jpg" alt="Black Pepper">
                <h3>Black Pepper</h3>
                <p class="price"><span class="old-price">₱410.00</span> <span class="new-price">₱369.00</span></p>
                <p class="discount">10% OFF</p>
                <div class="rating">⭐⭐⭐⭐⭐ (301)</div>
            </div>
    
            <div class="product-card">
                <img src="Seasoning/Red Cayenne.jpg" alt="Cayenne Powder">
                <h3>Cayenne Powder</h3>
                <p class="price"><span class="old-price">₱390.00</span> <span class="new-price">₱351.00</span></p>
                <p class="discount">10% OFF</p>
                <div class="rating">⭐⭐⭐⭐⭐ (289)</div>
            </div>
    
            <div class="product-card">
                <img src="Seasoning/Onion Powder.jpg" alt="Onion Powder">
                <h3>Onion Powder</h3>
                <p class="price"><span class="old-price">₱295.00</span> <span class="new-price">₱266.00</span></p>
                <p class="discount">10% OFF</p>
                <div class="rating">⭐⭐⭐⭐⭐ (267)</div>
            </div>
    
            <div class="product-card">
                <img src="Seasoning/Garlic Powder.jpg" alt="Garlic Powder">
                <h3>Garlic Powder</h3>
                <p class="price"><span class="old-price">₱288.00</span> <span class="new-price">₱259.00</span></p>
                <p class="discount">10% OFF</p>
                <div class="rating">⭐⭐⭐⭐⭐ (290)</div>
            </div>
    
            <div class="product-card">
                <img src="Seasoning/Paprika Powder.jpg" alt="Paprika Powder">
                <h3>Paprika Powder</h3>
                <p class="price"><span class="old-price">₱415.00</span> <span class="new-price">₱374.00</span></p>
                <p class="discount">10% OFF</p>
                <div class="rating">⭐⭐⭐⭐⭐ (254)</div>
            </div>
    
            <div class="product-card">
                <img src="Seasoning/Cajun Powder.jpg" alt="Cajun Powder">
                <h3>Cajun Powder</h3>
                <p class="price"><span class="old-price">₱430.00</span> <span class="new-price">₱307.00</span></p>
                <p class="discount">10% OFF</p>
                <div class="rating">⭐⭐⭐⭐⭐ (262)</div>
            </div>
    
            <div class="product-card">
                <img src="Seasoning/Shrimp Powder.jpg" alt="Shrimp Powder">
                <h3>Shrimp Powder</h3>
                <p class="price"><span class="old-price">₱475.00</span> <span class="new-price">₱428.00</span></p>
                <p class="discount">10% OFF</p>
                <div class="rating">⭐⭐⭐⭐⭐ (295)</div>
            </div>
            <div class="more-products">
                <a href="Productlist.php">
                    <button class="more">More Products</button>
                </a>
            </div>
            
        </div>
    </section>
    

    <section id="contact" class="section">
        <h1>Contact Us</h1>
            
            <div class="contact-container">
                <div class="location">
                    <i class='bx bx-current-location'></i> 
                    <p>2119 Road to Balasing KM 38 Pulong Buhangin Sta. Maria Bulacan, Philippines</p>           
                </div>
            
                <div class="email">
                    <i class='bx bxl-gmail' ></i>
                    <p>ncpowderspices@yahoo.com</p>           
                </div>
            
                <div class="contact">
                    <i class='bx bxs-phone' ></i>
                    <p>+63 956 1426 272</p>           
                </div>
            
                <div class="facebook">
                    <i class='bx bxl-facebook-circle' ></i>
                    <p>https://m.facebook.com/ncpowderspices/</p>           
                </div>
            </div>

    </section>
    
    <footer>
        <p>&copy; 2025 N&C Herbs and Spices Trading. All Rights Reserved.</p>
    </footer>
    <script>
        document.addEventListener("DOMContentLoaded", function () {
            function scrollToSection(sectionId) {
                const targetSection = document.getElementById(sectionId);
                if (targetSection) {
                    window.scrollTo({
                        top: targetSection.offsetTop - 50, // Adjust based on your header height
                        behavior: "smooth"
                    });
                }
            }
    
            document.getElementById("learn-more-btn").addEventListener("click", function () {
                scrollToSection("about");
            });
    
            document.querySelectorAll('.navbar a').forEach(anchor => {
                anchor.addEventListener('click', function (event) {
                    event.preventDefault();
                    const targetId = this.getAttribute('href').substring(1);
                    scrollToSection(targetId);
                });
            });
        });
    </script>
    
    
    <script>
        document.querySelectorAll('.navbar a').forEach(anchor => {
            anchor.addEventListener('click', function(event) {
                event.preventDefault();
                const targetId = this.getAttribute('href').substring(1);
                const targetSection = document.getElementById(targetId);
                if (targetSection) {
                    window.scrollTo({
                        top: targetSection.offsetTop - 50,
                        behavior: 'smooth'
                    });
                }
            });
        });
    </script>
    <script src="menu.js"></script>
    <script>
        // Initialize cart when DOM is loaded
        document.addEventListener("DOMContentLoaded", function() {
            initializeCartElements();
            initializeAddToCartButtons();
        });
    </script>
</body>


</html>
