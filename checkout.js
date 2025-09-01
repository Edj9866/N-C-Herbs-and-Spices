const bulacanMunicipalities = [
    "Angat",
    "Balagtas",
    "Baliwag",
    "Bocaue",
    "Bulakan",
    "Bustos",
    "Calumpit",
    "Dona Remedios Trinidad",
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
    "Santa Maria",
    "Sapang Palay"
];

const municipalityZipcodes = {
    "Angat": "3012",
    "Balagtas": "3016",
    "Baliwag": "3006",
    "Bocaue": "3018",
    "Bulakan": "3017",
    "Bustos": "3007",
    "Calumpit": "3003",
    "Doña Remedios Trinidad": "3009",
    "Guiguinto": "3015",
    "Hagonoy": "3002",
    "Malolos": "3000",
    "Marilao": "3019",
    "Meycauayan": "3020",
    "Norzagaray": "3013",
    "Obando": "3021",
    "Pandi": "3014",
    "Paombong": "3001",
    "Plaridel": "3004",
    "Pulilan": "3005",
    "San Ildefonso": "3010",
    "San Jose Del Monte": "3023",
    "San Miguel": "3011",
    "San Rafael": "3008",
    "Santa Maria": "3022",
};
const bulacanBarangays = {
    "Angat": ["Banaban", "Baybay", "Binagbag", "Donacion", "Encanto", "Laog", "Marungko", "Niugan", "Paltok", "Pulong Yantok", "San Roque", "Santa Cruz", "Santa Lucia", "Santo Cristo", "Sulucan", "Taboc"],
    "Balagtas": ["Borol 1st", "Borol 2nd", "Dalig", "Longos", "Panginay", "Pulong Gubat", "San Juan", "Santol", "Wawa"],
    "Baliwag": ["Bagong Nayon", "Barangca", "Calantipay", "Catulinan", "Concepcion", "Hinukay", "Makinabang", "Matangtubig", "Pagala", "Paitan", "Piel", "Pinagbarilan", "Poblacion", "Sabang", "San Jose", "San Roque", "Santa Barbara", "Santo Cristo", "Santo Niño", "Subic", "Sulivan", "Tangos", "Tarcan", "Tiaong", "Tilapayong", "Tibag"],
    "Bocaue": ["Bagumbayan", "Bambang", "Batia", "Binang 1st", "Binang 2nd", "Bolacan", "Bunducan", "Bunlo", "Caingin", "Duhat", "Igulot", "Lolomboy", "Poblacion", "Sulucan", "Tambobong", "Tibagan", "Turo", "Wakas", "San Vicente"],
    "Bulakan": ["Bagio", "Balubad", "Bambang", "Daan Estacion", "Dapdap", "Matungao", "Pariancillo", "Poblacion", "San Francisco", "San Jose", "San Nicolas", "Santa Ana", "Santo Rosario", "Taliptip"],
    "Bustos": ["Bagong Barrio", "Bambang", "Bintog", "Bonga Mayor", "Bonga Menor", "Bulusan", "Camachilihan", "Cambaog", "Catacte", "Culis", "Liciada", "Malamig", "Malolos", "Poblacion"],
    "Calumpit": ["Balungao", "Bulusan", "Calizon", "Corazon", "Frances", "Gugo", "Iba Este", "Iba O'Este", "Longos", "Malolos", "Meysulao", "Palimbang", "Pio Cruzcosa", "Poblacion", "San Jose", "San Marcos", "San Miguel", "San Roque", "Santa Lucia", "Santa Rita", "Santo Niño", "Sapang Bayan", "Sapang Putol"],
    "Doña Remedios Trinidad": ["Bayabas", "Camachin", "Kalawakan", "Kabayunan", "Camachile", "Pulong Sampalok", "Talbak", "Tungko"],
    "Guiguinto": ["Cutcot", "Iba", "Ilang-Ilang", "Malis", "Maysantol", "Nancamaliran East", "Nancamaliran West", "Poblacion", "Pritil", "Santa Cruz", "Santa Rita", "Tabang", "Tuktukan", "Turo"],
    "Hagonoy": ["Iba", "Ilog Bulo", "Ilog Malino", "Ilog Pugad", "Ilog Sapang", "Pugad", "Palapat", "Pantay", "San Jose", "San Juan", "San Nicolas", "San Pedro", "San Sebastian", "San Vicente", "Santa Elena", "Santa Monica", "Santa Rita", "Santo Niño", "Tabang", "Tampok", "Tibagin"],
    "Malolos": ["Anilao", "Atlag", "Bagna", "Balayong", "Balite", "Bulihan", "Caingin", "Calero", "Canalate", "Catmon", "Cofradia", "Dakila", "Guinhawa", "Longos", "Look 1st", "Look 2nd", "Lugam", "Mabolo", "Matimbo", "Mojon", "Namayan", "Pamarawan", "Panasahan", "Pinagbakahan", "San Agustin", "San Gabriel", "San Jose", "San Pablo", "San Pedro", "Santa Cruz", "Santa Isabel", "Santa Lucia", "Santo Niño", "Santo Rosario", "Sumapang Bata", "Sumapang Matanda", "Taal", "Tibag", "Tikay", "Tungkong Mangga"],
    "Marilao": ["Abangan Norte", "Abangan Sur", "Ibayo", "Lias", "Loma de Gato", "Nagbalon", "Patubig", "Poblacion", "Prenza 1st", "Prenza 2nd", "Santa Rosa I", "Santa Rosa II", "Saog", "Tabing Ilog", "Tugatog"],
    "Meycauayan": ["Bagbaguin", "Bahay Pare", "Bancal", "Banga", "Bayugo", "Calvario", "Camalig", "Caingin", "Hulo", "Iba", "Langka", "Lawa", "Liputan", "Longos", "Malhacan", "Pajo", "Poblacion", "Saluysoy", "San Fernando", "San Gabriel", "San Ildefonso", "San Jose", "San Roque", "Santa Clara", "Santa Cruz", "Santo Niño"],
    "Norzagaray": ["Bangkal", "Baraka", "Bigte", "Bitungol", "Friendship Village Resources (FVR)", "Matictic", "Minuyan", "Partida", "Pinagtulayan", "Poblacion", "San Lorenzo", "San Mateo","Tigbe"],
    "Obando": ["Binuangan","Catanghalan","Hulo","Lawa","Paco","Pag-asa","Paliwas","Panghulo","Salambao","San Pascual","Tawiran"],
    "Pandi": ["Bagbaguin", "Baka-Bakahan", "Bunsuran I", "Bunsuran II", "Bunsuran III", "Cacarong Matanda", "Cacarong Bata", "Cupang", "Malibong Matanda", "Malibong Bata", "Manatal", "Mapulang Lupa", "Masuso", "Pinagkuartelan", "Poblacion", "Real de Cacarong", "San Alejo", "San Roque", "Santa Maria", "Santo Niño", "Silangan", "Tabang"],
    "Paombong": ["Binakod", "Kapitangan", "Muzon", "Masukol", "Poblacion", "San Isidro I", "San Isidro II", "San Jose", "San Roque", "Santa Cruz", "Santa Lucia", "Santo Niño", "Sapang", "Tabang"],
    "Plaridel": ["Bagong Silang", "Banga I", "Banga II", "Bintog", "Bulihan", "Caniogan", "Culianin", "Dampol I", "Dampol II", "Lagundi", "Lalangan", "Lumang Bayan", "Poblacion", "San Jose", "Santa Ines", "Santo Niño", "Sipat", "Tabang", "Tibag"],
    "Pulilan": ["Balatong A", "Balatong B", "Cutcot", "Dampol I", "Dampol II-A", "Dampol II-B", "Dulong Malabon", "Inaon", "Longos", "Lumbac", "Paltao", "Peñabatan", "Poblacion", "San Jose", "Santa Peregrina", "Santo Cristo", "Tabon", "Tibag", "Tibagan"],
    "San Ildefonso": ["Anyatam", "Basuit", "Bubulong Malaki", "Bubulong Munti", "Calasag", "Calawitan", "Garlang", "Gabihan", "Kamias", "Kanyogan", "Ligaya", "Mabini", "Mahalang", "Makapilapil", "Malipampang", "Matimbubong", "Pala-Pala", "Panginay", "Pinaod", "Poblacion", "San Agustin", "San Juan", "San Mateo", "Santa Catalina", "Santa Rita", "Santo Cristo", "Santo Niño", "Sumandig", "Tiaong", "Tibag", "Tungkong Mangga", "Ulingao", "Upig", "Alagao", "Bagong Silang"],
    "San Jose Del Monte": ["Assumption", "Bagong Buhay I", "Bagong Buhay II", "Bagong Buhay III", "Citrus", "Ciudad Real", "Dulong Bayan", "Fatima", "Fatima II", "Fatima III", "Fatima IV", "Fatima V", "Francisco Homes – Guijo", "Francisco Homes – Mulawin", "Francisco Homes – Narra", "Francisco Homes – Yakal", "Gaya-Gaya", "Graceville", "Gumaoc Central", "Gumaoc East", "Gumaoc West", "Kaybanban", "Kaypian", "Lawang Pari", "Maharlika", "Minuyan", "Minuyan II", "Minuyan III", "Minuyan IV", "Minuyan Proper", "Minuyan V", "Muzon East", "Muzon Proper", "Muzon South", "Muzon West", "Paradise III", "Poblacion", "Poblacion I", "Saint Martin de Porres", "San Isidro", "San Manuel", "San Martin I", "San Martin II", "San Martin III", "San Martin IV", "San Pedro", "San Rafael I", "San Rafael II", "San Rafael III", "San Rafael IV", "San Rafael V", "San Roque", "Santa Cruz I", "Santa Cruz II", "Santa Cruz III", "Santa Cruz IV", "Santa Cruz V", "Santo Cristo", "Santo Niño I", "Santo Niño II", "Sapang Palay", "Tungkong Mangga"],
    "San Miguel": ["Bantog", "Baritan", "Batasan Bata", "Batasan Matanda", "Biyabid", "Buliran", "Bulo", "Camias", "Ilog Baliwag", "Kabulusan", "Kanyogan", "Labne", "Lalangan", "Lico", "Maligaya", "Mandile", "Manggahan", "Masalipit", "Matimbubong", "Pacalag", "Paliwas", "Poblacion", "San Agustin", "San Jose", "San Juan", "San Rafael", "San Roque", "Santa Cruz", "Santa Ines", "Santa Lucia", "Santa Rita", "Santo Niño", "Sapang", "Sibul", "Tibag", "Tungkong Mangga", "Upig", "Alagao", "Bagong Silang"],
    "San Rafael": ["Balagtas", "Bancal", "Biclat", "Buliran", "Caingin", "Capihan", "Cruz na Daan", "Dagat-Dagatan", "Diliman I", "Diliman II", "Libis", "Ligaya", "Pantubig", "Pinak-Pinakan", "Poblacion", "Pulong Bayabas", "Pulong Duhat", "San Agustin", "San Andres", "San Jose", "San Roque", "San Vicente", "Santa Cruz", "Santa Maria", "Santo Niño", "Talacsan", "Tambubong", "Tandoc", "Tartaro", "Tuktukan", "Ulingao", "Upig", "Alagao", "Bagong Silang"],
    "Santa Maria": ["Bagbaguin", "Balasing", "Buenavista", "Bulac", "Camangyanan", "Catmon", "Caysio", "Guyong", "Lalakhan", "Mag-asawang Sapa", "Mahabang Parang", "Manggahan", "Parada", "Poblacion", "Pulong Buhangin", "San Gabriel", "San Jose Patag", "San Vicente", "Santa Clara", "Santa Cruz", "Silangan", "Tabing Bakod", "Tumana"]
  };

function populateCartItems() {
    const cartItemsList = document.querySelector('.cart-items-list');
    const subtotalElement = document.querySelector('#subtotal');
    
    if (cartItemsList && subtotalElement) {
        const cart = JSON.parse(localStorage.getItem('cart')) || [];
        let subtotal = 0;
        
        // Clear existing items
        cartItemsList.innerHTML = '';
        
        // Add each item to the list
        cart.forEach(item => {
            const itemTotal = item.price * item.quantity;
            subtotal += itemTotal;
            
            const cartItemElement = document.createElement('div');
            cartItemElement.className = 'cart-item';
            cartItemElement.innerHTML = `
                <div class="cart-item-details">
                    <span class="item-name">${item.name}</span>
                    <span class="item-price">₱${item.price.toFixed(2)}</span>
                    <span class="item-quantity">${item.quantity}</span>
                </div>
            `;
            cartItemsList.appendChild(cartItemElement);
        });
        
        // Update subtotal
        subtotalElement.textContent = '₱' + subtotal.toFixed(2);
    }
}

function processCheckout() {
    const form = document.getElementById('checkoutForm');
    if (!form) {
        console.error('Checkout form not found');
        return;
    }
    const formData = new FormData(form);
    // Add cart total information to form data
    const subtotalElement = document.getElementById('subtotal');
    const shippingElement = document.getElementById('shipping-amount');
    const additionalElement = document.getElementById('additional-amount');
    const totalElement = document.getElementById('total-amount');
    const totalItemsElement = document.getElementById('total-items');
    if (subtotalElement && shippingElement && additionalElement && totalElement && totalItemsElement) {
        // Get numeric values by removing the peso sign and commas
        const subtotal = parseFloat(subtotalElement.textContent.replace(/[₱,]/g, '')) || 0;
        const shipping = parseFloat(shippingElement.textContent.replace(/[₱,]/g, '')) || 0;
        const additional = parseFloat(additionalElement.textContent.replace(/[₱,]/g, '')) || 0;
        const total = parseFloat(totalElement.textContent.replace(/[₱,]/g, '')) || 0;
        const totalItems = parseInt(totalItemsElement.textContent) || 0;
        // Log values for debugging
        console.log('Checkout values:', {
            totalItems,
            subtotal,
            shipping,
            additional,
            total
        });
        // Append values to form data
        formData.append('totalItems', totalItems);
        formData.append('subTotal', subtotal);
        formData.append('shipping', shipping);
        formData.append('additional', additional);
        formData.append('grandTotal', total);
    }
    // Create array of product details from cart
    const cart = JSON.parse(localStorage.getItem('cart')) || [];
    const productDetails = cart.map(item => `${item.name} (${item.quantity} x ₱${item.price.toFixed(2)})`);
    console.log('productDetails:', productDetails);
    console.log('Sending productNames:', JSON.stringify(productDetails));
    formData.append('productNames', JSON.stringify(productDetails));
    if (productDetails.length === 0) {
        Swal.fire({
            title: 'Error!',
            text: 'Your cart is empty!',
            icon: 'error',
            confirmButtonText: 'OK'
        });
        return;
    }
    // Send form data to server
    fetch('process_checkout.php', {
        method: 'POST',
        body: formData
    })
    .then(response => response.json())
    .then(data => {
        console.log('Server response:', data);
        if (data.status === 'success' || data.status === 'partial') {
            // Clear cart after successful checkout
            localStorage.removeItem('cart');
            // Show success message
            Swal.fire({
                title: 'Success!',
                text: data.message,
                icon: 'success',
                confirmButtonText: 'OK'
            }).then(() => {
                // Redirect to home page
                window.location.href = 'menu.php';
            });
        } else {
            // Show error message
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
            text: 'An unexpected error occurred. Please try again.',
            icon: 'error',
            confirmButtonText: 'OK'
        });
    });
}

document.addEventListener('DOMContentLoaded', function() {
    const checkoutBtn = document.querySelector('.cart-footer .checkout-btn');
    const checkoutOverlay = document.querySelector('.checkout-overlay');
    const closeCheckout = document.querySelector('.close-checkout');

    // Add this new code for checkbox and button functionality
    const checkbox = document.querySelector('.checkbox-container input[type="checkbox"]');
    const checkoutButton = document.querySelector('#checkout-btn');
    const municipalitySelect = document.getElementById('municipality');
    const zipcodeInput = document.getElementById('zipcode');
    
    // Initially disable the button
    if (checkoutButton && checkbox) {
        checkoutButton.disabled = !checkbox.checked;
        
        // Listen for checkbox changes
        checkbox.addEventListener('change', function() {
            checkoutButton.disabled = !this.checked;
        });
    }

    // Listen for municipality changes
    if (municipalitySelect) {
        municipalitySelect.addEventListener('change', function() {
            // Get the current zipcode value after it's been set by the municipality selection
            setTimeout(() => {
                const currentZipcode = zipcodeInput.value;
                updateShippingAmount(currentZipcode);
            }, 100);
        });
    }

    // Check initial zipcode on page load
    if (zipcodeInput && zipcodeInput.value) {
        updateShippingAmount(zipcodeInput.value);
    }

    // Open checkout popup
    if (checkoutBtn) {
        checkoutBtn.addEventListener('click', function(e) {
            e.preventDefault();
            if (checkoutOverlay) {
                checkoutOverlay.classList.add('active');
                document.body.classList.add('checkout-active');
                
                // Update totals from cart
                updateCheckoutTotals();
            }
        });
    }

    // Close checkout popup
    if (closeCheckout) {
        closeCheckout.addEventListener('click', function() {
            if (checkoutOverlay) {
                checkoutOverlay.classList.remove('active');
                document.body.classList.remove('checkout-active');
            }
        });
    }

    // Close on outside click
    if (checkoutOverlay) {
        checkoutOverlay.addEventListener('click', function(e) {
            if (e.target === checkoutOverlay) {
                checkoutOverlay.classList.remove('active');
                document.body.classList.remove('checkout-active');
            }
        });
    }

    // Call updateCheckoutTotals when page loads
    updateCheckoutTotals();
    
    // Populate cart items in checkout page
    populateCartItems();

    // Add event listener to the checkout form
    const checkoutForm = document.getElementById('checkoutForm');
    if (checkoutForm) {
        checkoutForm.addEventListener('submit', function(e) {
            e.preventDefault();
            processCheckout();
        });
    }

    function updateShippingAmount(zipcode) {
        // Find the shipping amount element in the order summary
        const orderSummaryShipping = document.querySelector('.order-summary .summary-item:nth-child(4) .amount');
        // Also find the element with the ID 'shipping-amount'
        const shippingElementForTotal = document.querySelector('#shipping-amount');
        let shippingCost = 0;
    
        switch(zipcode) {
            case '3012': // Angat
                shippingCost = 38.00;
                break;
            case '3016': // Balagtas
                shippingCost = 48.00;
                break;
            case '3006': // Baliwag
                shippingCost = 45.00;
                break;
            case '3018': // Bocaue
                shippingCost = 38.00;
                break;
            case '3017': // Bulakan
                shippingCost = 65.00;
                break;
            case '3007': // Bustos
                shippingCost = 47.00;
                break;
            case '3003': // Calumpit
                shippingCost = 68.00;
                break;
            case '3009': // Dona Remedios Trinidad
                shippingCost = 88.00;
                break;
            case '3015': // Guiguinto
                shippingCost = 40.00;
                break;
            case '3002': // Hagonoy
                shippingCost = 75.00;
                break;
            case '3000': // Malolos
                shippingCost = 40.00;
                break;
            case '3019': // Marilao
                shippingCost = 38.00;
                break;
            case '3020': // Meycauayan
                shippingCost = 42.00;
                break;
            case '3013': // Norzagaray
                shippingCost = 38.00;
                break;
            case '3021': // Obando
                shippingCost = 45.00;
                break;
            case '3014': // Pandi
                shippingCost = 38.00;
                break;
            case '3001': // Paombong
                shippingCost = 65.00;
                break;
            case '3004': // Plaridel
                shippingCost = 42.00;
                break;
            case '3005': // Pulilan
                shippingCost = 65.00;
                break;
            case '3010': // San Ildefonso
                shippingCost = 75.00;
                break;
            case '3023': // San Jose Del Monte
                shippingCost = 38.00;
                break;
            case '3011': // San Miguel
                shippingCost = 80.00;
                break;
            case '3008': // San Rafael
                shippingCost = 65.00;
                break;
            case '3022': // Santa Maria
                shippingCost = 35.00;
                break;
            default:
                shippingCost = 0.00; // Default shipping amount
        }

        console.log(orderSummaryShipping);
        if (orderSummaryShipping) {
            orderSummaryShipping.textContent = '₱' + shippingCost.toFixed(2);
        }
    
        if (shippingElementForTotal) {
            shippingElementForTotal.textContent = '₱' + shippingCost.toFixed(2);
        }
    
        updateCheckoutTotals();

    }
    

    function updateCheckoutTotals() {
        // Get all elements needed for computation
        const subtotalElement = document.querySelector('#subtotal');
        const shippingElement = document.querySelector('#shipping-amount');
        const additionalElement = document.querySelector('#additional-amount');
        const totalElement = document.querySelector('#total-amount');
        const totalItemsElement = document.querySelector('#total-items');
        
        if (subtotalElement && shippingElement && additionalElement && totalElement && totalItemsElement) {
            // Get numeric values by removing the peso sign and commas, then converting to float
            const subtotal = parseFloat(subtotalElement.textContent.replace('₱', ''));
            const shipping = parseFloat(shippingElement.textContent.replace('₱', ''));
            console.log('Subtotal:', subtotal);

            // Calculate total items count from cart
            const cart = JSON.parse(localStorage.getItem('cart')) || [];
            const totalQuantity = cart.reduce((total, item) => total + item.quantity, 0);
            
            // Update total items count
            totalItemsElement.textContent = totalQuantity;
            
            // Calculate additional shipping based on total items
            const itemWeight = 1; // 1 kg per item
            const additionalShipping = totalQuantity * itemWeight * 10; // ₱10.00 per kg
            
            // Update additional shipping amount
            additionalElement.textContent = '₱' + additionalShipping.toFixed(2);
            
            // Calculate total
            const total = subtotal + shipping + additionalShipping;
            
            // Update the total amount with proper formatting
            totalElement.textContent = '₱' + total.toFixed(2);
            console.log('Total:', total);
            
        }
    }

    const barangaySelect = document.getElementById("barangay");
    const bulacanMunicipalities = [
        "Angat",
        "Balagtas",
        "Baliwag",
        "Bocaue",
        "Bulakan",
        "Bustos",
        "Calumpit",
        "Dona Remedios Trinidad",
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
        "Santa Maria",
        "Sapang Palay"
    ];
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

    // Add a check before adding the event listener
    document.addEventListener('DOMContentLoaded', function() {
        function processCheckout() {
            const form = document.getElementById('checkoutForm');
            if (!form) {
                console.error('Checkout form not found');
                return;
            }
            
            const formData = new FormData(form);
            
            // Add cart total information to form data
            const subtotalElement = document.getElementById('subtotal');
            const shippingElement = document.getElementById('shipping-amount');
            const additionalElement = document.getElementById('additional-amount');
            const totalElement = document.getElementById('total-amount');
            const totalItemsElement = document.getElementById('total-items');
            
            if (subtotalElement && shippingElement && additionalElement && totalElement && totalItemsElement) {
                // Get numeric values by removing the peso sign and commas
                const subtotal = parseFloat(subtotalElement.textContent.replace(/[₱,]/g, '')) || 0;
                const shipping = parseFloat(shippingElement.textContent.replace(/[₱,]/g, '')) || 0;
                const additional = parseFloat(additionalElement.textContent.replace(/[₱,]/g, '')) || 0;
                const total = parseFloat(totalElement.textContent.replace(/[₱,]/g, '')) || 0;
                const totalItems = parseInt(totalItemsElement.textContent) || 0;
                
                // Log values for debugging
                console.log('Checkout values:', {
                    totalItems,
                    subtotal,
                    shipping,
                    additional,
                    total
                });
                
                // Append values to form data
                formData.append('totalItems', totalItems);
                formData.append('subTotal', subtotal);
                formData.append('shipping', shipping);
                formData.append('additional', additional);
                formData.append('grandTotal', total);
            }
            
            // Create array of product details from cart
            const cart = JSON.parse(localStorage.getItem('cart')) || [];
            const productDetails = cart.map(item => `${item.name} (${item.quantity} x ₱${item.price.toFixed(2)})`);
            console.log('productDetails:', productDetails);
            console.log('Sending productNames:', JSON.stringify(productDetails));
            formData.append('productNames', JSON.stringify(productDetails));
            
            if (productDetails.length === 0) {
                Swal.fire({
                    title: 'Error!',
                    text: 'Your cart is empty!',
                    icon: 'error',
                    confirmButtonText: 'OK'
                });
                return;
            }
            
            // Send form data to server
            fetch('process_checkout.php', {
                method: 'POST',
                body: formData
            })
            .then(response => response.json())
            .then(data => {
                console.log('Server response:', data);
                if (data.status === 'success' || data.status === 'partial') {
                    // Clear cart after successful checkout
                    localStorage.removeItem('cart');
                    
                    // Show success message
                    Swal.fire({
                        title: 'Success!',
                        text: data.message,
                        icon: 'success',
                        confirmButtonText: 'OK'
                    }).then(() => {
                        // Redirect to home page
                        window.location.href = 'menu.php';
                    });
                } else {
                    // Show error message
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
                    text: 'An unexpected error occurred. Please try again.',
                    icon: 'error',
                    confirmButtonText: 'OK'
                });
            });
        }
        
        // Add similar checks for other event listeners
        const elements = document.querySelectorAll('[data-event-listener]');
        elements.forEach(element => {
            if (element) {
                const eventType = element.getAttribute('data-event-type') || 'click';
                const handlerName = element.getAttribute('data-event-handler');
                
                if (handlerName && typeof window[handlerName] === 'function') {
                    element.addEventListener(eventType, window[handlerName]);
                }
            }
        });
    });
});