// Initialize cart from localStorage or empty array
let cart = JSON.parse(localStorage.getItem('cart')) || [];

// Initialize cart elements
function initializeCartElements() {
    const cartIcon = document.getElementById("cart-icon");
    const cartSidebar = document.getElementById("cart-sidebar");
    const closeCart = document.getElementById("close-cart");
    const cartItemsContainer = document.querySelector(".cart-items");
    const cartTotal = document.getElementById("cart-total");
    const cartCount = document.querySelector(".cart-count");
    const checkoutButton = document.querySelector(".checkout-btn");

    // Create confirmation modal if it doesn't exist
    if (!document.getElementById('confirmationModal')) {
        const modal = document.createElement('div');
        modal.id = 'confirmationModal';
        modal.className = 'confirmation-modal';
        modal.innerHTML = `
            <div class="modal-content">
                <div class="modal-header">
                    <h3>Remove Item</h3>
                    <span class="close-modal">&times;</span>
                </div>
                <div class="modal-body">
                    <p id="confirmationMessage"></p>
                </div>
                <div class="modal-footer">
                    <button class="cancel-btn">Cancel</button>
                    <button class="confirm-btn">Remove</button>
                </div>
            </div>
        `;
        document.body.appendChild(modal);

        // Close modal when clicking the X
        modal.querySelector('.close-modal').addEventListener('click', () => {
            modal.style.display = 'none';
        });

        // Close modal when clicking outside
        window.addEventListener('click', (e) => {
            if (e.target === modal) {
                modal.style.display = 'none';
            }
        });
    }

    // Set initial cart count
    updateCartCount();

    // Cart icon click handler
    if (cartIcon) {
        cartIcon.addEventListener("click", (e) => {
            e.stopPropagation(); // Prevent click from bubbling to document
            if (cartSidebar) {
                cartSidebar.classList.add("active");
                updateCartDisplay();
            }
        });
    }

    // Close cart when clicking outside
    document.addEventListener("click", (e) => {
        if (cartSidebar && cartSidebar.classList.contains("active")) {
            // Check if click is outside cart sidebar and not on cart icon
            if (!cartSidebar.contains(e.target) && !cartIcon.contains(e.target)) {
                cartSidebar.classList.remove("active");
            }
        }
    });

    // Prevent clicks inside cart sidebar from closing it
    if (cartSidebar) {
        cartSidebar.addEventListener("click", (e) => {
            e.stopPropagation();
        });
    }

    // Close cart handler
    if (closeCart) {
        closeCart.addEventListener("click", () => {
            if (cartSidebar) {
                cartSidebar.classList.remove("active");
            }
        });
    }

    // Update cart display
    updateCartDisplay();

    // Checkout button handler
    if (checkoutButton) {
        checkoutButton.addEventListener("click", () => {
            if (cart.length === 0) {
                showMessage("Your cart is empty!", "error");
                return;
            }
            window.location.href = `checkout.php?total=${encodeURIComponent(document.getElementById('cart-total').textContent)}`;
        });
    }
}

// Show confirmation modal
function showConfirmationModal(message, onConfirm) {
    const modal = document.getElementById('confirmationModal');
    const confirmMessage = modal.querySelector('#confirmationMessage');
    const confirmBtn = modal.querySelector('.confirm-btn');
    const cancelBtn = modal.querySelector('.cancel-btn');
    const closeBtn = modal.querySelector('.close-modal');

    confirmMessage.textContent = message;
    modal.style.display = 'flex';

    // Remove existing event listeners
    const newConfirmBtn = confirmBtn.cloneNode(true);
    const newCancelBtn = cancelBtn.cloneNode(true);
    confirmBtn.parentNode.replaceChild(newConfirmBtn, confirmBtn);
    cancelBtn.parentNode.replaceChild(newCancelBtn, cancelBtn);

    // Add new event listeners
    newConfirmBtn.addEventListener('click', () => {
        onConfirm();
        modal.style.display = 'none';
    });

    newCancelBtn.addEventListener('click', () => {
        modal.style.display = 'none';
    });
}

// Update cart count
function updateCartCount() {
    const cartCount = document.querySelector(".cart-count");
    if (cartCount) {
        const totalItems = cart.reduce((total, item) => total + item.quantity, 0);
        cartCount.textContent = totalItems;
    }
}

// Update cart display
function updateCartDisplay() {
    const cartItemsContainer = document.querySelector(".cart-items");
    const cartTotal = document.getElementById("cart-total");
    
    if (!cartItemsContainer || !cartTotal) return;

    cartItemsContainer.innerHTML = "";
    let total = 0;

    cart.forEach((item, index) => {
        total += item.price * item.quantity;

        const cartItem = document.createElement("div");
        cartItem.classList.add("cart-item");
        cartItem.innerHTML = `
            <div class="cart-item-details">
                <span class="item-name">${item.name}</span>
                <span class="item-price">₱${item.price.toFixed(2)}</span>
                <div class="quantity-wrapper">
                    <div class="quantity-controls">
                        <button class="quantity-btn minus-btn" data-index="${index}">-</button>
                        <span class="item-quantity">${item.quantity}</span>
                        <button class="quantity-btn plus-btn" data-index="${index}">+</button>
                    </div>
                    <button class="remove-btn" data-index="${index}">
                        <i class='bx bx-trash'></i>
                    </button>
                </div>
            </div>
        `;

        // Add event listeners for buttons
        const minusBtn = cartItem.querySelector('.minus-btn');
        const plusBtn = cartItem.querySelector('.plus-btn');
        const removeBtn = cartItem.querySelector('.remove-btn');

        minusBtn.addEventListener('click', (e) => {
            e.preventDefault();
            e.stopPropagation();
            updateQuantity(index, -1);
        });

        plusBtn.addEventListener('click', (e) => {
            e.preventDefault();
            e.stopPropagation();
            updateQuantity(index, 1);
        });

        removeBtn.addEventListener('click', (e) => {
            e.preventDefault();
            e.stopPropagation();
            removeItem(index);
        });

        cartItemsContainer.appendChild(cartItem);
    });

    cartTotal.textContent = total.toFixed(2);
    updateCartCount();
    localStorage.setItem('cart', JSON.stringify(cart));
}

// Add item to cart
function addToCart(name, price, quantity = 1) {
    const existingItem = cart.find(item => item.name === name);
    if (existingItem) {
        existingItem.quantity += quantity;
    } else {
        cart.push({ name, price, quantity });
    }
    updateCartDisplay();
    showMessage("Item added to cart successfully!", "success");
}

// Initialize add to cart buttons
function initializeAddToCartButtons() {
    // Remove any existing event listeners
    document.querySelectorAll(".add-to-cart").forEach(button => {
        const newButton = button.cloneNode(true);
        button.parentNode.replaceChild(newButton, button);
    });

    // Add new event listeners
    document.querySelectorAll(".add-to-cart").forEach(button => {
        button.addEventListener("click", function (e) {
            e.preventDefault();
            e.stopPropagation();
            
            const productCard = this.closest(".product-card");
            if (!productCard) return;

            const name = productCard.querySelector("h3").innerText;
            const priceText = productCard.querySelector(".new-price").innerText.trim();
            const price = parseFloat(priceText.replace(/[^\d.]/g, ""));
            const quantityInput = productCard.querySelector("input");
            const quantity = quantityInput ? parseInt(quantityInput.value) || 1 : 1;

            if (isNaN(price)) {
                console.error(`Invalid price for ${name}: ${priceText}`);
                return;
            }

            addToCart(name, price, quantity);
        });
    });
}

// Update item quantity
function updateQuantity(index, change) {
    if (index >= 0 && index < cart.length) {
        if (cart[index].quantity + change <= 0) {
            showConfirmationModal(
                `Are you sure you want to remove "${cart[index].name}" from your cart?`,
                () => {
                    cart.splice(index, 1);
                    updateCartDisplay();
                    showMessage("Item removed from cart", "error");
                }
            );
        } else {
            cart[index].quantity += change;
            updateCartDisplay();
        }
    }
}

// Remove item from cart
function removeItem(index) {
    if (index >= 0 && index < cart.length) {
        const itemName = cart[index].name;
        showConfirmationModal(
            `Are you sure you want to remove "${itemName}" from your cart?`,
            () => {
                cart.splice(index, 1);
                updateCartDisplay();
                showMessage("Item removed from cart", "error");
            }
        );
    }
}

// Show message
function showMessage(message, type = "success") {
    const messageBox = document.querySelector('.message-box');
    if (messageBox) {
        const icon = type === "success" ? 
            '<i class="bx bx-check-circle" style="color: #4CAF50;"></i>' : 
            '<i class="bx bx-x-circle" style="color: #ff4444;"></i>';
        
        messageBox.innerHTML = `
            ${icon}
            <span>${message}</span>
        `;
        messageBox.className = `message-box ${type}`;
        messageBox.classList.add('show');
        setTimeout(() => {
            messageBox.classList.remove('show');
        }, 2000);
    }
}

// Initialize cart when DOM is loaded
document.addEventListener("DOMContentLoaded", function() {
    initializeCartElements();
    initializeAddToCartButtons();
}); 