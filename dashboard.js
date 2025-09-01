document.querySelector(".toggle-btn").addEventListener("click", function() {
    var sidebar = document.querySelector(".sidebar");
    var analyticsSection = document.getElementById("analytics");
    var itemManagement = document.getElementById("item-management");
    
    sidebar.classList.toggle("active");
  
    if (sidebar.classList.contains("active")) {
        analyticsSection.style.marginLeft = "260px";
        analyticsSection.style.width = "calc(100% - 260px)";
        if (itemManagement) {
            itemManagement.style.marginLeft = "260px";
            itemManagement.style.width = "calc(100% - 260px)";
        }
    } else {
        analyticsSection.style.marginLeft = "80px";
        analyticsSection.style.width = "calc(100% - 80px)";
        if (itemManagement) {
            itemManagement.style.marginLeft = "80px";
            itemManagement.style.width = "calc(100% - 80px)";
        }
    }
});
createPieChart();
function createPieChart() {
    console.log("Created");
    fetch('get_product_sales.php')
        .then(response => response.json())
        .then(data => {
            console.log(data);
            const ctx = document.getElementById('productSalesPieChart').getContext('2d');
            const currentTheme = document.documentElement.getAttribute('data-theme');
            const textColor = currentTheme === 'light' ? '#252535' : '#ffffff';
            const borderColor = currentTheme === 'light' ? '#e8e9f3' : '#383848';

            // Destroy old chart if it exists
            

            window.productSalesPieChart = new Chart(ctx, {
                type: 'pie',
                data: {
                    labels: Object.keys(data),
                    datasets: [{
                        data: Object.values(data),
                        backgroundColor: [
                            '#4ECDC4',
                            '#FF6B6B',
                            '#45B7D1',
                            '#96CEB4'
                        ],
                        borderWidth: 2,
                        borderColor: borderColor
                    }]
                },
                options: {
                    responsive: true,
                    maintainAspectRatio: false,
                    plugins: {
                        legend: {
                            position: 'right',
                            labels: {
                                color: textColor,
                                font: {
                                    size: 12,
                                    family: "'Poppins', sans-serif"
                                },
                                padding: 20,
                                usePointStyle: true,
                                pointStyle: 'circle'
                            }
                        },
                        title: {
                            display: true,
                            text: 'Product Sales Distribution',
                            color: textColor,
                            font: {
                                size: 16,
                                family: "'Poppins', sans-serif",
                                weight: 'bold'
                            },
                            padding: 20
                        },
                        tooltip: {
                            backgroundColor: currentTheme === 'light' ? '#ffffff' : '#2d2d3a',
                            titleColor: textColor,
                            bodyColor: textColor,
                            borderColor: borderColor,
                            borderWidth: 1,
                            padding: 12,
                            callbacks: {
                                label: function(context) {
                                    const label = context.label || '';
                                    const value = context.raw || 0;
                                    const total = context.dataset.data.reduce((a, b) => a + b, 0);
                                    const percentage = Math.round((value / total) * 100);
                                    return `${label}: ${value} units (${percentage}%)`;
                                }
                            }
                        }
                    }
                }
            });
        })
        .catch(error => {
            console.error('Error fetching pie chart data:', error);
        });
}

document.addEventListener("DOMContentLoaded", function () {
    /*fetch('get_sales_data.php')
        .then(response => response.json())
        .then(salesData => {
            console.log(salesData);
            // Prepare data for Chart.js
            const months = ["Jan", "Feb", "Mar", "Apr", "May", "Jun", "Jul", "Aug", "Sep", "Oct", "Nov", "Dec"];
            const sales = months.map(month => salesData[month] || 0);

            const ctx = document.getElementById('analyticsChart').getContext('2d');
            new Chart(ctx, {
                type: 'line',
                data: {
                    labels: months,
                    datasets: [{
                        label: 'Sales',
                        data: sales,
                        borderColor: '#4ECDC4',
                        backgroundColor: '#4ECDC433',
                        borderWidth: 3,
                        pointRadius: 5,
                        pointBackgroundColor: '#4ECDC4',
                        fill: true,
                        tension: 0.4
                    }]
                },
                options: {
                    responsive: true,
                    plugins: {
                        title: {
                            display: true,
                            text: 'Sales Data Overview',
                            color: '#fff',
                            font: {
                                size: 18,
                                weight: 'bold',
                                family: "'Poppins', sans-serif"
                            },
                            padding: 20
                        },
                        legend: {
                            labels: {
                                color: '#fff',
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
                            backgroundColor: '#2d2d3a',
                            titleColor: '#fff',
                            bodyColor: '#fff',
                            bodyFont: {
                                family: "'Poppins', sans-serif"
                            },
                            padding: 12,
                            borderColor: '#383848',
                            borderWidth: 1,
                            boxShadow: '0 4px 6px rgba(0,0,0,0.1)'
                        }
                    },
                    scales: {
                        x: {
                            grid: {
                                color: 'rgba(255, 255, 255, 0.2)',
                                drawBorder: false
                            },
                            ticks: {
                                color: '#fff',
                                font: {
                                    size: 12,
                                    family: "'Poppins', sans-serif"
                                }
                            }
                        },
                        y: {
                            grid: {
                                color: 'rgba(255, 255, 255, 0.2)',
                                drawBorder: false
                            },
                            ticks: {
                                color: '#fff',
                                font: {
                                    size: 12,
                                    family: "'Poppins', sans-serif"
                                }
                            }
                        }
                    }
                }
            });
        });*/

    // Add this data for yesterday's sales
    const yesterdayProductSalesData = {
        "Pepper": { quantity: 140, amount: 7000 },
        "Cumin Powder": { quantity: 110, amount: 5500 },
        "Oregano Powder": { quantity: 160, amount: 6400 },
        "Paprika": { quantity: 120, amount: 4800 }
    };

    // Update the createPieChart function to handle both charts
    

    // Update the initialization
    document.addEventListener('DOMContentLoaded', () => {
        //createPieChart();
    });

    // Add image preview functionality
    document.addEventListener('DOMContentLoaded', function() {
        const productImageInput = document.getElementById('product-image');
        const form = document.getElementById('item-form');
        
        // Create image preview container
        const previewContainer = document.createElement('div');
        previewContainer.className = 'image-preview-container empty';
        const previewImage = document.createElement('img');
        previewContainer.appendChild(previewImage);
        
        // Insert preview container after the file input
        productImageInput.parentNode.insertBefore(previewContainer, productImageInput.nextSibling);
        
        // Handle image preview
        productImageInput.addEventListener('change', function(e) {
            const file = e.target.files[0];
            if (file) {
                const reader = new FileReader();
                reader.onload = function(e) {
                    previewImage.src = e.target.result;
                    previewContainer.classList.remove('empty');
                }
                reader.readAsDataURL(file);
            } else {
                previewImage.src = '';
                previewContainer.classList.add('empty');
            }
        });
        
        // Handle form submission
        form.addEventListener('submit', function(e) {
            e.preventDefault();
            
            const formData = new FormData(form);
            
            fetch('save_item.php', {
                method: 'POST',
                body: formData
            })
            .then(response => response.json())
            .then(data => {
                if (data.status === 'success') {
                    Swal.fire({
                        title: 'Success!',
                        text: 'Product added successfully!',
                        icon: 'success',
                        confirmButtonText: 'OK'
                    }).then((result) => {
                        if (result.isConfirmed) {
                            this.reset();
                            location.reload();
                        }
                    });
                } else {
                    Swal.fire({
                        title: 'Error!',
                        text: data.message || 'Error adding item',
                        icon: 'error',
                        confirmButtonText: 'OK'
                    });
                }
            })
            .catch(error => {
                console.error('Error:', error);
                Swal.fire({
                    title: 'Error!',
                    text: 'Error adding item. Please try again.',
                    icon: 'error',
                    confirmButtonText: 'OK'
                });
            });
        });
    });

    // Handle delete button clicks
    document.addEventListener('click', function(e) {
        if (e.target.closest('.delete-btn')) {
            const productName = e.target.closest('.delete-btn').dataset.productName;

            Swal.fire({
                title: 'Are you sure?',
                text: 'Are you sure you want to mark this product as sold out?',
                icon: 'warning',
                showCancelButton: true,
                confirmButtonColor: '#3085d6',
                cancelButtonColor: '#d33',
                confirmButtonText: 'Yes, mark as sold out!',
                cancelButtonText: 'Cancel'
            }).then((result) => {
                if (result.isConfirmed) {
                    fetch('update_stock.php', {
                        method: 'POST',
                        headers: {
                            'Content-Type': 'application/x-www-form-urlencoded',
                        },
                        body: `productName=${encodeURIComponent(productName)}`
                    })
                    .then(response => response.json())
                    .then(data => {
                        if (data.status === 'success') {
                            Swal.fire({
                                title: 'Success!',
                                text: 'Product marked as sold out successfully!',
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

    // Handle edit button clicks
    document.addEventListener('click', function(e) {
        if (e.target.closest('.edit-btn')) {
            const button = e.target.closest('.edit-btn');
            const productName = button.dataset.productName;
            const category = button.dataset.category;
            const price = button.dataset.price;
            const stock = button.dataset.stock;

            // Set form values
            document.getElementById('originalProductName').value = productName;
            document.getElementById('editProductName').value = productName;
            document.getElementById('editCategory').value = category;
            document.getElementById('editProductPrice').value = price;
            document.getElementById('editStock').value = stock;

            // Show modal
            document.getElementById('editModal').style.display = 'flex';
            document.getElementById('editModal').style.opacity = '1';
            document.getElementById('editModal').style.visibility = 'visible';
        }
    });

    // Handle modal close button
    document.querySelector('.close').addEventListener('click', function() {
        document.getElementById('editModal').style.display = 'none';
        document.getElementById('editModal').style.opacity = '0';
        document.getElementById('editModal').style.visibility = 'hidden';
    });

    // Handle cancel button
    document.querySelector('.cancel-btn').addEventListener('click', function() {
        document.getElementById('editModal').style.display = 'none';
        document.getElementById('editModal').style.opacity = '0';
        document.getElementById('editModal').style.visibility = 'hidden';
    });

    // Handle form submission
    document.getElementById('editForm').addEventListener('submit', function(e) {
        e.preventDefault();
        
        const formData = new FormData(this);
        
        fetch('update_product.php', {
            method: 'POST',
            body: formData
        })
        .then(response => response.json())
        .then(data => {
            if (data.status === 'success') {
                // Close the modal first
                document.getElementById('editModal').style.display = 'none';
                document.getElementById('editModal').style.opacity = '0';
                document.getElementById('editModal').style.visibility = 'hidden';
                
                // Then show success message
                Swal.fire({
                    title: 'Success!',
                    text: 'Product updated successfully!',
                    icon: 'success',
                    confirmButtonText: 'OK'
                }).then((result) => {
                    if (result.isConfirmed) {
                        location.reload();
                    }
                });
            } else {
                // Close the modal first
                document.getElementById('editModal').style.display = 'none';
                document.getElementById('editModal').style.opacity = '0';
                document.getElementById('editModal').style.visibility = 'hidden';
                
                // Then show the error message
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
            // Close the modal first
            document.getElementById('editModal').style.display = 'none';
            document.getElementById('editModal').style.opacity = '0';
            document.getElementById('editModal').style.visibility = 'hidden';
            
            // Then show the error message
            Swal.fire({
                title: 'Error!',
                text: 'An error occurred while updating the product',
                icon: 'error',
                confirmButtonText: 'OK'
            });
        });
    });

    // Add this to ensure charts update when theme changes
    document.getElementById('theme-toggle').addEventListener('click', function() {
        // Add transition class
        document.body.classList.add('theme-transitioning');
        
        // Destroy existing charts
        Chart.helpers.each(Chart.instances, (instance) => {
            instance.destroy();
        });
        
        // Wait for theme transition to complete
        setTimeout(() => {
            // Recreate charts with new theme colors
            createPieChart();
            // Remove transition class
            document.body.classList.remove('theme-transitioning');
        }, 300);
    });

    // Inventory search bar functionality
    const inventorySearchInput = document.getElementById('inventory-search');
    if (inventorySearchInput) {
        inventorySearchInput.addEventListener('input', function() {
            const filter = this.value.toLowerCase();
            const table = document.querySelector('.available-products-table table');
            if (!table) return;
            const rows = table.querySelectorAll('tbody tr');
            rows.forEach(row => {
                const text = row.textContent.toLowerCase();
                row.style.display = text.includes(filter) ? '' : 'none';
            });
        });
    }

    // Section references
    const sections = {
        dashboard: document.getElementById('dashboard-summary'),
        analytics: document.getElementById('analytics'),
        inventory: document.getElementById('inventory'),
        itemManagement: document.getElementById('item-management'),
        orderHistory: document.getElementById('order-history'),
        user: document.getElementById('user')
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
    if (sections.analytics) sections.analytics.style.display = 'none';
    if (sections.inventory) sections.inventory.style.display = 'none';
    if (sections.itemManagement) sections.itemManagement.style.display = 'none';
    if (sections.orderHistory) sections.orderHistory.style.display = 'none';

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
                case 'Order History':
                    switchSection('orderHistory');
                    break;
                case 'User':
                    switchSection('user');
                    break;
                default:
                    break;
            }
        });
    });

    // Move openOrderModal to global scope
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
                    const match = item.match(/^(.*?)\s*\(/);
                    if (match) {
                        const name = match[1].trim();
                        const row = document.createElement('tr');
                        row.innerHTML = `<td>${name}</td>`;
                        productList.appendChild(row);
                    } else {
                        // fallback: show the whole string in one cell
                        const row = document.createElement('tr');
                        row.innerHTML = `<td>${item.trim()}</td>`;
                        productList.appendChild(row);
                    }
                });
            } else if (data.productName) {
                // If productName exists, show it as a single row
                const row = document.createElement('tr');
                row.innerHTML = `<td>${data.productName}</td>`;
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
                    row.innerHTML = `<td>${product.productName || product.productname || 'N/A'}</td>`;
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

    // Order Summary Modal Functionality
    document.addEventListener('DOMContentLoaded', function() {
        // Get the modal
        const modal = document.getElementById('orderSummaryModal');
        const closeBtn = document.querySelector('.close');
        const viewButtons = document.querySelectorAll('.view-btn');

        // Add click event to all view buttons
        viewButtons.forEach(button => {
            button.addEventListener('click', function() {
                const orderData = this.getAttribute('data-order');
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
            });
        });

        // Close modal when clicking the close button
        closeBtn.addEventListener('click', function() {
            modal.style.display = 'none';
        });

        // Close modal when clicking outside
        window.addEventListener('click', function(event) {
            if (event.target == modal) {
                modal.style.display = 'none';
            }
        });

        // Handle status dropdown changes
        const statusDropdowns = document.querySelectorAll('.status-dropdown');
        statusDropdowns.forEach(dropdown => {
            dropdown.addEventListener('change', function() {
                const orderId = this.getAttribute('data-order-id');
                const newStatus = this.value;
                
                // Send AJAX request to update status
                fetch('update_order_status.php', {
                    method: 'POST',
                    headers: {
                        'Content-Type': 'application/x-www-form-urlencoded',
                    },
                    body: `orderId=${orderId}&status=${newStatus}`
                })
                .then(response => response.json())
                .then(data => {
                    if (data.status === 'success') {
                        Swal.fire({
                            title: 'Success!',
                            text: 'Order status updated successfully',
                            icon: 'success',
                            confirmButtonText: 'OK'
                        });
                    } else {
                        Swal.fire({
                            title: 'Error!',
                            text: 'Failed to update order status',
                            icon: 'error',
                            confirmButtonText: 'OK'
                        });
                    }
                })
                .catch(error => {
                    console.error('Error:', error);
                    Swal.fire({
                        title: 'Error!',
                        text: 'An error occurred while updating the status',
                        icon: 'error',
                        confirmButtonText: 'OK'
                    });
                });
            });
        });
    });

    document.addEventListener('click', function(e) {
        if (e.target.closest('.view-btn')) {
            const button = e.target.closest('.view-btn');
            const orderData = button.getAttribute('data-order');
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
