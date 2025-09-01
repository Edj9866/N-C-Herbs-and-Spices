document.addEventListener('DOMContentLoaded', function() {
    const addToCartButtons = document.querySelectorAll('.add-to-cart');
    const categoryButtons = document.querySelectorAll('.category-btn');
    const categoriesSection = document.querySelector('.categories-section');
    const productSections = document.querySelectorAll('.product-section');
    const searchBar = document.querySelector(".search-bar input");

    let count = 0;
    let lastScrollTop = 0;
    let cart = [];

    // Cart-related variables
    const cartIcon = document.getElementById("cart-icon");
    const cartSidebar = document.getElementById("cart-sidebar");
    const closeCart = document.getElementById("close-cart");
    const cartItemsContainer = document.querySelector(".cart-items");
    const cartTotal = document.getElementById("cart-total");
    const cartCount = document.querySelector(".cart-count");

    // Scroll Helper Functions
    function getOffsets() {
        const navbarHeight = document.querySelector('.navbar').offsetHeight;
        const categoriesHeight = categoriesSection.offsetHeight;
        return {
            navbarHeight,
            categoriesHeight,
            total: navbarHeight + categoriesHeight + 20
        };
    }

    function scrollToSection(sectionId) {
        const section = document.getElementById(sectionId);
        const { total } = getOffsets();
        window.scrollTo({
            top: section.offsetTop - total + 50,
            behavior: 'smooth'
        });
    }

    // Category Button Handler
    function handleCategoryButtonClick(button) {
        const targetId = button.getAttribute('data-target');

        // Remove active class from all buttons
        categoryButtons.forEach(btn => btn.classList.remove('active'));

        // Add active class to clicked button
        button.classList.add('active');

        scrollToSection(targetId);
    }

    // Show message function
    function showMessage() {
        const messageBox = document.querySelector('.message-box');
        messageBox.classList.add('show');

        setTimeout(() => {
            messageBox.classList.remove('show');
        }, 2000);
    }

     // 🔍 Search Bar - Live Product Filtering
     if (searchBar) {
        searchBar.addEventListener("input", function () {
            const searchQuery = searchBar.value.toLowerCase();
            const products = document.querySelectorAll(".product-card");

            products.forEach(product => {
                const productName = product.querySelector("h3").innerText.toLowerCase();
                if (productName.includes(searchQuery)) {
                    product.style.display = "block";
                } else {
                    product.style.display = "none";
                }
            });
        });
    }

    // Add Event Listeners
    function initializeEventListeners() {
        categoryButtons.forEach(button => {
            button.addEventListener('click', () => handleCategoryButtonClick(button));
        });

        // Add to cart button functionality
        addToCartButtons.forEach(button => {
            button.addEventListener('click', function() {
                const quantityInput = this.parentElement.querySelector('input');
                const quantity = parseInt(quantityInput.value);
                count += quantity;

                // Add success state to button temporarily
                this.classList.add('success');
                setTimeout(() => {
                    this.classList.remove('success');
                }, 1000);

                // Show success message
                showMessage();
            });
        });
    }

    // Scroll Handler
    function handleScroll() {
        const scrollPosition = window.scrollY;
        const { total } = getOffsets();

        // Update active states on scroll
        productSections.forEach(section => {
            const sectionTop = section.offsetTop - total;
            const sectionBottom = sectionTop + section.offsetHeight;

            if (scrollPosition >= sectionTop && scrollPosition < sectionBottom) {
                const sectionId = section.getAttribute('id');
                categoryButtons.forEach(button => {
                    button.classList.toggle('active', button.getAttribute('data-target') === sectionId);
                });
            }
        });
    }

    // Update cart function
    function updateCart() {
        if (!cartItemsContainer || !cartTotal || !cartCount) return;
        
        cartItemsContainer.innerHTML = '';
        let total = 0;

        cart.forEach((item, index) => {
            total += item.price * item.quantity;

            const cartItem = document.createElement('div');
            cartItem.classList.add('cart-item');
            cartItem.innerHTML = `
                <div class="cart-item-details">
                    <span class="item-name">${item.name}</span>
                    <span class="item-price">₱${item.price.toFixed(2)}</span>
                    <span class="item-quantity">x ${item.quantity}</span>
                    <button class="remove-item" data-index="${index}">❌</button>
                </div>
            `;
            cartItemsContainer.appendChild(cartItem);
        });

        cartTotal.innerText = total.toFixed(2);
        cartCount.innerText = cart.length;

        // Remove item handlers
        document.querySelectorAll('.remove-item').forEach(button => {
            button.addEventListener('click', function(e) {
                e.stopPropagation();
                const index = parseInt(this.getAttribute('data-index'));
                if (!isNaN(index)) {
                    cart.splice(index, 1);
                    updateCart();
                }
            });
        });
    }
    
    // Cart toggle functionality
    if (cartIcon) {
        cartIcon.addEventListener("click", function () {
            cartSidebar.classList.toggle("active");
        });
    }

    if (closeCart) {
        closeCart.addEventListener("click", function () {
            cartSidebar.classList.remove("active");
        });
    }

    // Close cart when clicking outside side-bar
    document.addEventListener("click", function (event) {
        if (!cartSidebar.contains(event.target) && 
            !cartIcon.contains(event.target) && 
            !event.target.classList.contains('remove-item') &&
            !event.target.classList.contains('add-to-cart')) {
            cartSidebar.classList.remove("active");
        }
    });

    // Initialize
    initializeEventListeners();
    window.addEventListener('scroll', handleScroll);

    document.addEventListener('DOMContentLoaded', function() {
        const logoElement = document.querySelector('.logo');
        if (logoElement) {
            logoElement.style.cursor = 'pointer'; // Optional: Change cursor on hover
            logoElement.addEventListener('click', function() {
                window.location.href = 'menu.php';
            });
        }
    });

    // Handle delete button clicks
    document.addEventListener('click', function(e) {
        if (e.target.closest('.delete-btn')) {
            const productName = e.target.closest('.delete-btn').dataset.productName;
            
            Swal.fire({
                title: 'Are you sure?',
                text: 'Are you sure you want to mark this product as out of stock?',
                icon: 'warning',
                showCancelButton: true,
                confirmButtonColor: '#3085d6',
                cancelButtonColor: '#d33',
                confirmButtonText: 'Yes, mark as out of stock!',
                cancelButtonText: 'Cancel'
            }).then((result) => {
                if (result.isConfirmed) {
                    fetch('update_stock.php', {
                        method: 'POST',
                        headers: {
                            'Content-Type': 'application/x-www-form-urlencoded',
                        },
                        body: `productName=${encodeURIComponent(productName)}&stock=0`
                    })
                    .then(response => response.json())
                    .then(data => {
                        if (data.status === 'success') {
                            Swal.fire({
                                title: 'Success!',
                                text: 'Product marked as out of stock successfully!',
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
                                text: 'Error updating product: ' + data.message,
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
                }
            });
        }
    });

    // Handle stock updates from edit form
    document.getElementById('editForm').addEventListener('submit', function(e) {
        e.preventDefault();
        const formData = new FormData(this);
        const stock = parseInt(formData.get('stock'));
        
        fetch('update_product.php', {
            method: 'POST',
            body: formData
        })
        .then(response => response.json())
        .then(data => {
            if (data.status === 'success') {
                Swal.fire({
                    title: 'Success!',
                    text: 'Product updated successfully!',
                    icon: 'success',
                    confirmButtonText: 'OK'
                }).then((result) => {
                    if (result.isConfirmed) {
                        document.getElementById('editModal').style.display = 'none';
                        location.reload();
                    }
                });
            } else {
                Swal.fire({
                    title: 'Error!',
                    text: 'Error updating product: ' + data.message,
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

    // Function to move product between categories
    function moveProduct(productCard, toSoldOut) {
        const sourceSection = productCard.closest('.product-section');
        const targetSection = toSoldOut ? 
            document.getElementById('soldout-section').querySelector('.product-container') :
            document.getElementById(productCard.dataset.category + '-section').querySelector('.product-container');
        
        if (targetSection) {
            // Add transition effect
            productCard.style.transition = 'all 0.3s ease';
            productCard.style.opacity = '0';
            productCard.style.transform = 'scale(0.8)';
            
            setTimeout(() => {
                // Move the product card
                targetSection.appendChild(productCard);
                
                // Update classes and buttons
                if (toSoldOut) {
                    productCard.classList.add('soldout');
                    const cartActions = productCard.querySelector('.cart-actions');
                    cartActions.innerHTML = `<button class="notify-btn" data-product-name="${productCard.dataset.productName}">Notify When Available</button>`;
                } else {
                    productCard.classList.remove('soldout');
                    // Restore original cart actions
                    const cartActions = productCard.querySelector('.cart-actions');
                    cartActions.innerHTML = `
                        <input type="number" value="1" min="1">
                        <button class="add-to-cart" data-product-name="${productCard.dataset.productName}" data-product-price="${productCard.dataset.price}">Add to Cart</button>
                    `;
                }
                
                // Show the card with animation
                setTimeout(() => {
                    productCard.style.opacity = '1';
                    productCard.style.transform = 'scale(1)';
                }, 50);
            }, 300);
        }
    }
});
