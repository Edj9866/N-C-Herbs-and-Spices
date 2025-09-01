document.addEventListener("DOMContentLoaded", function () {
    // Add this at the very start
    window.scrollTo(0, 0); // Scroll to top of page on load
    
    const learnMoreBtn = document.getElementById("learn-more-btn");
    const searchBar = document.querySelector(".search-bar input");

    // ℹ️ Learn More Button - Scroll to Section
    if (learnMoreBtn) {
        learnMoreBtn.addEventListener("click", function () {
            const aboutSection = document.getElementById("about");
            if (aboutSection) {
                aboutSection.scrollIntoView({ behavior: "smooth" });
            }
        });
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

    // Navigation scroll functionality
    function scrollToSection(sectionId) {
        const targetSection = document.getElementById(sectionId);
        if (targetSection) {
            window.scrollTo({
                top: targetSection.offsetTop - 50,
                behavior: "smooth"
            });
        }
    }

    // Learn more button click handler
    const learnMoreButton = document.getElementById("learn-more-btn");
    if (learnMoreButton) {
        learnMoreButton.addEventListener("click", function () {
            scrollToSection("about");
        });
    }

    // Navigation links click handler
    document.querySelectorAll('.navbar a').forEach(anchor => {
        anchor.addEventListener('click', function (event) {
            event.preventDefault();
            const targetId = this.getAttribute('href').substring(1);
            scrollToSection(targetId);
        });
    });

    
});