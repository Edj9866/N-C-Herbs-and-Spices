<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Checkout - N&C Herbs and Spices</title>
    <link rel="stylesheet" href="checkout.css">
    <link rel="icon" type="image/png" href="Images/LOGO.png">
    <link href='https://unpkg.com/boxicons@2.1.4/css/boxicons.min.css' rel='stylesheet'>
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
</head>
<body>
    <div class="checkout-container">
       
        <div class="checkout-header">
            <div class="logo">
                <img src="Images/LOGO.png" alt="N&C Herbs and Spices Logo">
            </div>
            <div class="store-name">N&C Herbs and Spices Trading</div>
            <p>2119 Road to Balasing, Km-38 Pulong Buhangin, Santa Maria, Bulacan Philippines</p>
            <p> ncpowderspices@yahoo.com</p>
            <p>+63 956 1426 272</p>
            <br>
        <div class="billing-form">
            <h2>Billing Information</h2>
            <form id="checkoutForm" action="process_checkout.php" method="POST">
                <!-- Personal Information -->
                <div class="form-section">
                    <h3>Personal Information</h3>
                    <div class="form-row">
                        <div class="form-group">
                            <label for="firstName">First Name</label>
                            <input type="text" id="firstName" name="firstName" required>
                        </div>
                        <div class="form-group">
                            <label for="surname">Surname</label>
                            <input type="text" id="surname" name="surname" required>
                        </div>
                    </div>
                    <div class="form-group">
                        <label for="email">Email Address</label>
                        <input type="email" id="email" name="email" required>
                    </div>
                    <div class="form-group">
                        <label for="phone">Contact Number</label>
                        <input type="tel" id="phone" name="phone" required>
                    </div>
                </div>

                <!-- Address Information Section -->
                <div class="address-container">
                    <h2>Shipping Address</h2>
                    <div class="address-group">
                        <div class="form-group">
                            <label for="street">Street Address</label>
                            <input type="text" id="street" name="street" placeholder="House No., Building, Street Name" required>
                        </div>
                        <div class="form-row">
                            <div class="form-group">
                                <label for="municipality">Municipality/City</label>
                                <select id="municipality" name="municipality" required>
                                    <option value="" disabled selected>Select Municipality</option>
                                </select>
                            </div>
                            <div class="form-group">
                                <label for="barangay">Barangay</label>
                                <select id="barangay" name="barangay" required>
                                    <option value="" disabled selected>Select Barangay</option>
                                </select>
                            </div>
                            <div class="form-group">
                                <label for="zipcode">Zip Code</label>
                                <input type="text" id="zipcode" name="zipcode" 
                                       pattern="[0-9]{4}" 
                                       maxlength="4" 
                                       placeholder="Enter 4-digit zip code" 
                                       required>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Order Summary -->
                <div class="form-section">                     
                    <h3>Order Summary</h3>                     
                    <div class="order-summary">
                        <!-- Cart Items -->
                        <div class="cart-items-summary">
                            <div class="cart-labels">
                                <label>Product</label>
                                <label>Price</label>
                                <label>Quantity</label>
                            </div>
                            <div class="cart-items-list">
                                <!-- Cart items will be populated here -->
                            </div>
                        </div>
                        <div class="summary-item">                             
                            <span>Total Items (Quantity):</span>                             
                            <span class="amount" id="total-items">0</span>                                                      
                        </div>                         
                        <div class="summary-item">                             
                            <span>Subtotal:</span>                             
                            <span class="amount" id="subtotal">₱0.00</span>                                                      
                        </div>                         
                        <div class="summary-item">                             
                            <span>Shipping:</span>                             
                            <span class="amount" id="shipping-amount">₱0.00</span>                         
                        </div>
                        <div class="summary-item">                             
                            <span>Additional (₱10 per kg):</span>                             
                            <span class="amount" id="additional-amount">₱0.00</span>                         
                        </div>                         
                        <div class="summary-item total">                             
                            <span>Total:</span>                             
                            <span class="amount" id="total-amount"><strong>₱0.00</strong></span>                         
                        </div>                     
                    </div>                 
                </div>

                <!-- Verification Checkbox -->
                <div class="verification">
                    <label class="checkbox-container">
                        <input type="checkbox" required>
                        <span class="checkmark"></span>
                        I confirm that all the information provided is correct
                    </label>
                </div>

                <button type="submit" id = "checkout-btn" class="cart-footer checkout-btn">Place Order</button>
            </form>
        </div>
    </div>

    <script src="checkout.js"></script>
    <script>
    document.addEventListener("DOMContentLoaded", function () {
        const bulacanMunicipalities = [
            "Angat",
            "Balagtas",
            "Baliwag",
            "Bocaue",
            "Bulakan",
            "Bustos",
            "Calumpit",
            "Doña Remedios Trinidad",
            "Guiguinto",
            "Hagonoy",
            "Malolos",
            "Marilao",
            "Meycauayan",
            "Norzagaray",
            "Obando",
            "Pandi",
            "Paombong",
            "Plaridel",
            "Pulilan",
            "San Ildefonso",
            "San Jose Del Monte",
            "San Miguel",
            "San Rafael",
            "Santa Maria"
        ];

        
      


        const municipalitySelect = document.getElementById("municipality");
        const barangaySelect = document.getElementById("barangay");
        const zipcodeInput = document.getElementById("zipcode");

        // Define zipcode mapping for ALL municipalities
       

        // Populate municipality dropdown
        bulacanMunicipalities.forEach(municipality => {
            let option = document.createElement("option");
            option.value = municipality;
            option.textContent = municipality;
            municipalitySelect.appendChild(option);
        });

        // Municipality change event handler
        municipalitySelect.addEventListener("change", function () {
            const selectedMunicipality = municipalitySelect.value;
            barangaySelect.innerHTML = '<option value="" disabled selected>Select Barangay</option>';
            
            // Handle zipcode for municipalities with fixed codes
            if (municipalityZipcodes[selectedMunicipality]) {
                zipcodeInput.value = municipalityZipcodes[selectedMunicipality];
                zipcodeInput.readOnly = true;
                zipcodeInput.style.backgroundColor = "#f0f0f0";
            } else {
                zipcodeInput.value = "";
                zipcodeInput.readOnly = false;
                zipcodeInput.style.backgroundColor = "#fff";
            }
            
            // Check if the selected municipality has barangays defined
            if (bulacanBarangays[selectedMunicipality]) {
                bulacanBarangays[selectedMunicipality].forEach(barangay => {
                    let option = document.createElement("option");
                    option.value = barangay;
                    option.textContent = barangay;
                    barangaySelect.appendChild(option);
                });
            }
        });
    });
    </script>
</body>
</html>