/*
    Custom JavaScript for Maa Tara Store
    Author: Gemini
*/

document.addEventListener("DOMContentLoaded", function() {

    const getCsrfToken = () => {
        const tokenElement = document.querySelector('meta[name="csrf-token"]');
        return tokenElement ? tokenElement.getAttribute('content') : '';
    };

    // --- Navbar Active Class Handler ---
    // Sets the 'active' class on the current page's navigation link.
    const setActiveNavLink = () => {
        const navLinks = document.querySelectorAll('.navbar-nav .nav-link');
        const currentPage = window.location.pathname.split('/').pop();

        // If on the homepage (e.g., '', 'index.php'), target 'index.php' link
        const targetPage = (currentPage === '' || currentPage === 'index.php') ? 'index.php' : currentPage;

        navLinks.forEach(link => {
            const linkPage = link.getAttribute('href').split('/').pop();

            // Exclude the home page from getting the 'active' class
            if (targetPage !== 'index.php' && linkPage === targetPage) {
                link.classList.add('active');
            } else {
                link.classList.remove('active');
            }
        });
    };

    // --- Form Submission Handler (for Contact & Inquiry Forms) ---
    // Uses AJAX to submit form data without a page reload.
    const handleAjaxFormSubmit = () => {
        const ajaxForms = document.querySelectorAll('.ajax-form');
        ajaxForms.forEach(form => {
            form.addEventListener('submit', function(event) {
                event.preventDefault();

                const submitButton = form.querySelector('button[type="submit"]');
                const originalButtonText = submitButton.innerHTML;
                submitButton.disabled = true;
                submitButton.innerHTML = '<span class="spinner-border spinner-border-sm" role="status" aria-hidden="true"></span> Sending...';

                const formData = new FormData(form);
                formData.append('csrf_token', getCsrfToken());
                const action = form.getAttribute('action');

                fetch(action, {
                    method: 'POST',
                    body: formData
                })
                .then(response => response.json())
                .then(data => {
                    const alertContainer = form.querySelector('.form-messages');
                    let alertClass = 'alert-danger';
                    if (data.success) {
                        alertClass = 'alert-success';
                        form.reset(); // Clear form on success
                    }
                    
                    alertContainer.innerHTML = `<div class="alert ${alertClass}">${data.message}</div>`;
                    alertContainer.style.display = 'block';

                })
                .catch(error => {
                    console.error('Error:', error);
                    const alertContainer = form.querySelector('.form-messages');
                    alertContainer.innerHTML = '<div class="alert alert-danger">An unexpected error occurred. Please try again.</div>';
                    alertContainer.style.display = 'block';
                })
                .finally(() => {
                    submitButton.disabled = false;
                    submitButton.innerHTML = originalButtonText;
                     // Hide the message after 5 seconds
                    setTimeout(() => {
                        const alertContainer = form.querySelector('.form-messages');
                        if (alertContainer) {
                            alertContainer.style.display = 'none';
                        }
                    }, 5000);
                });
            });
        });
    };

    // --- Add to Inquiry Cart Handler ---
    const handleInquiryCart = () => {
        const inquiryButtons = document.querySelectorAll('.btn-inquiry');
        inquiryButtons.forEach(button => {
            button.addEventListener('click', function(e) {
                e.preventDefault();

                const isLoggedIn = this.dataset.isLoggedIn === 'true';

                if (!isLoggedIn) {
                    alert('Please log in to add products to your inquiry cart.');
                    window.location.href = 'login.php';
                    return;
                }

                const productId = this.dataset.productId;
                const currentButton = this;

                // Show loading state
                currentButton.disabled = true;
                currentButton.innerHTML = '<span class="spinner-border spinner-border-sm" role="status" aria-hidden="true"></span> Adding...';

                const formData = new FormData();
                formData.append('action', 'add');
                formData.append('product_id', productId);
                formData.append('quantity', 1); // Always add 1 at a time from product page
                formData.append('csrf_token', getCsrfToken());

                fetch('include/cart_handler.php', {
                    method: 'POST',
                    body: formData
                })
                .then(response => response.json())
                .then(data => {
                    if (data.success) {
                        currentButton.textContent = 'Added!';
                        currentButton.classList.add('btn-success');
                        currentButton.classList.remove('btn-primary');
                        updateCartCounter(data.cart_count);

                        setTimeout(() => {
                            currentButton.textContent = 'Add to Inquiry';
                            currentButton.classList.remove('btn-success');
                            currentButton.classList.add('btn-primary');
                            currentButton.disabled = false;
                        }, 1500);
                    } else {
                        alert(data.message);
                        currentButton.textContent = 'Add to Inquiry';
                        currentButton.classList.remove('btn-success');
                        currentButton.classList.add('btn-primary');
                        currentButton.disabled = false;
                    }
                })
                .catch(error => {
                    console.error('Error:', error);
                    alert('An error occurred while adding to inquiry cart.');
                    currentButton.textContent = 'Add to Inquiry';
                    currentButton.classList.remove('btn-success');
                    currentButton.classList.add('btn-primary');
                    currentButton.disabled = false;
                });
            });
        });
    };

    // --- Update Cart Counter in Header ---
    const updateCartCounter = (count) => {
        const cartCounter = document.getElementById('cart-counter');
        if (cartCounter) {
            cartCounter.textContent = count;
        }
    };

    // --- Initial Cart Count Load ---
    // Fetch initial cart count when the page loads
    const getInitialCartCount = () => {
        const formData = new FormData();
        formData.append('action', 'get_count');
        formData.append('csrf_token', getCsrfToken());
        
        fetch('include/cart_handler.php', {
            method: 'POST',
            body: formData
        })
        .then(response => response.json())
        .then(data => {
            if (data.success) {
                updateCartCounter(data.cart_count);
            }
        })
        .catch(error => {
            console.error('Error fetching initial cart count:', error);
        });
    };
    
    // --- Theme Toggle Handler ---
    const handleThemeToggle = () => {
        const themeToggleButton = document.getElementById('theme-toggle-btn');
        if (!themeToggleButton) return;

        const sunIcon = themeToggleButton.querySelector('.fa-sun');
        const moonIcon = themeToggleButton.querySelector('.fa-moon');
        const body = document.body;
        const themeKey = 'appTheme';

        // Function to apply theme and save to local storage
        const applyTheme = (theme) => {
            if (theme === 'dark') {
                body.classList.add('dark-mode');
                if (sunIcon) sunIcon.classList.add('d-none');
                if (moonIcon) moonIcon.classList.remove('d-none');
                localStorage.setItem(themeKey, 'dark');
            } else {
                body.classList.remove('dark-mode');
                if (sunIcon) sunIcon.classList.remove('d-none');
                if (moonIcon) moonIcon.classList.add('d-none');
                localStorage.setItem(themeKey, 'light');
            }
        };

        // Apply saved theme on load
        const savedTheme = localStorage.getItem(themeKey);
        if (savedTheme) {
            applyTheme(savedTheme);
        } else {
            // Apply default theme (e.g., light) if no preference is saved
            // Or detect system preference: window.matchMedia('(prefers-color-scheme: dark)').matches ? 'dark' : 'light';
            applyTheme('light'); 
        }

        // Add click listener
        themeToggleButton.addEventListener('click', () => {
            let newTheme = body.classList.contains('dark-mode') ? 'light' : 'dark';
            applyTheme(newTheme);
        });
    };

    // --- Password Toggle Handler ---
    const handlePasswordToggle = () => {
        document.querySelectorAll('.password-wrapper').forEach(wrapper => {
            const toggleBtn = wrapper.querySelector('.password-toggle-btn');
            const passwordInput = wrapper.querySelector('input[type="password"], input[type="text"]');
            
            if (toggleBtn && passwordInput) {
                toggleBtn.addEventListener('click', () => {
                    if (passwordInput.type === 'password') {
                        passwordInput.type = 'text';
                        toggleBtn.innerHTML = '<i class="fas fa-eye-slash"></i>';
                    } else {
                        passwordInput.type = 'password';
                        toggleBtn.innerHTML = '<i class="fas fa-eye"></i>';
                    }
                });
            }
        });
    };

    // Initialize all handlers
    setActiveNavLink();
    handleAjaxFormSubmit();
    handleInquiryCart();
    getInitialCartCount(); // Call this to set initial cart count
    handleThemeToggle();
    handlePasswordToggle();

});