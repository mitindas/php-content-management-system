document.addEventListener('DOMContentLoaded', function() {
    
    function createRipple(event) {
        const button = event.currentTarget;
        
        if (button.disabled) return;
        
        const circle = document.createElement('span');
        const diameter = Math.max(button.clientWidth, button.clientHeight);
        const radius = diameter / 2;
        
        circle.style.width = circle.style.height = `${diameter}px`;
        circle.style.left = `${event.clientX - button.offsetLeft - radius}px`;
        circle.style.top = `${event.clientY - button.offsetTop - radius}px`;
        circle.classList.add('ripple');
        
        const ripple = button.getElementsByClassName('ripple')[0];
        if (ripple) {
            ripple.remove();
        }
        
        button.appendChild(circle);
    }
    
    // Add ripple effect to all buttons
    const buttons = document.querySelectorAll('.btn');
    buttons.forEach(button => {
        button.addEventListener('click', createRipple);
    });
    
    // Auto-hide alerts with smooth animation
    const alerts = document.querySelectorAll('.alert');
    alerts.forEach(alert => {
        setTimeout(() => {
            alert.style.transition = 'opacity 0.5s ease, transform 0.5s ease';
            alert.style.opacity = '0';
            alert.style.transform = 'translateY(-20px)';
            setTimeout(() => alert.remove(), 500);
        }, 5000);
    });
    
    // Password confirmation validation with Material Design feedback
    const passwordForm = document.querySelector('form[action*="register"]');
    if (passwordForm) {
        const password = document.getElementById('password');
        const confirmPassword = document.getElementById('confirm_password');
        
        if (password && confirmPassword) {
            // Real-time password match validation
            confirmPassword.addEventListener('input', function() {
                if (password.value !== confirmPassword.value && confirmPassword.value !== '') {
                    confirmPassword.style.borderColor = 'var(--error)';
                    confirmPassword.style.boxShadow = '0 0 0 2px rgba(244, 67, 54, 0.2)';
                } else {
                    confirmPassword.style.borderColor = 'var(--success)';
                    confirmPassword.style.boxShadow = '0 0 0 2px rgba(76, 175, 80, 0.2)';
                }
            });
            
            passwordForm.addEventListener('submit', function(e) {
                if (password.value !== confirmPassword.value) {
                    e.preventDefault();
                    showMaterialSnackbar('Passwords do not match!', 'error');
                    confirmPassword.focus();
                    return false;
                }
                
                if (password.value.length < 6) {
                    e.preventDefault();
                    showMaterialSnackbar('Password must be at least 6 characters long!', 'error');
                    password.focus();
                    return false;
                }
            });
        }
    }
    
    // Material Design Snackbar Notification
    function showMaterialSnackbar(message, type = 'info') {
        // Remove existing snackbar if any
        const existingSnackbar = document.querySelector('.material-snackbar');
        if (existingSnackbar) {
            existingSnackbar.remove();
        }
        
        const snackbar = document.createElement('div');
        snackbar.className = 'material-snackbar';
        snackbar.textContent = message;
        
        // Set color based on type
        if (type === 'error') {
            snackbar.style.background = '#F44336';
        } else if (type === 'success') {
            snackbar.style.background = '#4CAF50';
        } else if (type === 'warning') {
            snackbar.style.background = '#FF9800';
        } else {
            snackbar.style.background = '#323232';
        }
        
        document.body.appendChild(snackbar);
        
        // Trigger animation
        setTimeout(() => snackbar.classList.add('show'), 10);
        
        // Auto-hide after 4 seconds
        setTimeout(() => {
            snackbar.classList.remove('show');
            setTimeout(() => snackbar.remove(), 300);
        }, 4000);
    }
    
    // Add snackbar styles dynamically
    if (!document.getElementById('snackbar-style')) {
        const style = document.createElement('style');
        style.id = 'snackbar-style';
        style.textContent = `
            .material-snackbar {
                visibility: hidden;
                min-width: 250px;
                background-color: #323232;
                color: #fff;
                text-align: center;
                border-radius: 4px;
                padding: 16px;
                position: fixed;
                z-index: 2000;
                left: 50%;
                bottom: 30px;
                transform: translateX(-50%) translateY(100px);
                font-size: 14px;
                box-shadow: 0 3px 5px -1px rgba(0,0,0,.2), 0 6px 10px 0 rgba(0,0,0,.14), 0 1px 18px 0 rgba(0,0,0,.12);
                transition: all 0.3s cubic-bezier(0.4, 0, 0.2, 1);
            }
            
            .material-snackbar.show {
                visibility: visible;
                transform: translateX(-50%) translateY(0);
            }
        `;
        document.head.appendChild(style);
    }
    
    // Enhanced image preview with Material Design
    const imageInput = document.getElementById('image');
    if (imageInput) {
        imageInput.addEventListener('change', function(e) {
            const file = e.target.files[0];
            if (file) {
                // Check file size (max 5MB)
                if (file.size > 5 * 1024 * 1024) {
                    showMaterialSnackbar('Image size must be less than 5MB!', 'error');
                    imageInput.value = '';
                    return;
                }
                
                // Check file type
                const validTypes = ['image/jpeg', 'image/jpg', 'image/png', 'image/gif'];
                if (!validTypes.includes(file.type)) {
                    showMaterialSnackbar('Please select a valid image file (JPG, PNG, or GIF)!', 'error');
                    imageInput.value = '';
                    return;
                }
                
                // Preview image with Material Design card
                const reader = new FileReader();
                reader.onload = function(e) {
                    let preview = document.querySelector('.image-preview');
                    if (!preview) {
                        preview = document.createElement('div');
                        preview.className = 'image-preview';
                        preview.style.cssText = 'margin-top: 16px; animation: fadeIn 0.5s ease;';
                        imageInput.parentNode.appendChild(preview);
                    }
                    preview.innerHTML = `
                        <div style="position: relative; display: inline-block;">
                            <img src="${e.target.result}" style="max-width: 100%; max-height: 300px; border-radius: 8px; box-shadow: 0 2px 4px -1px rgba(0,0,0,.2), 0 4px 5px 0 rgba(0,0,0,.14), 0 1px 10px 0 rgba(0,0,0,.12);">
                            <div style="margin-top: 8px; color: var(--text-secondary); font-size: 14px;">
                                <strong>${file.name}</strong> (${(file.size / 1024).toFixed(2)} KB)
                            </div>
                        </div>
                    `;
                };
                reader.readAsDataURL(file);
                showMaterialSnackbar('Image loaded successfully!', 'success');
            }
        });
    }
    
    // Character counter for content textarea with Material Design
    const contentTextarea = document.getElementById('content');
    if (contentTextarea) {
        const counter = document.createElement('div');
        counter.className = 'char-counter';
        counter.style.cssText = 'text-align: right; font-size: 12px; color: var(--text-secondary); margin-top: 8px; font-weight: 500;';
        contentTextarea.parentNode.appendChild(counter);
        
        function updateCounter() {
            const length = contentTextarea.value.length;
            counter.textContent = `${length} characters`;
            
            // Change color based on length
            if (length > 5000) {
                counter.style.color = 'var(--error)';
            } else if (length > 4000) {
                counter.style.color = 'var(--warning)';
            } else {
                counter.style.color = 'var(--text-secondary)';
            }
        }
        
        contentTextarea.addEventListener('input', updateCounter);
        updateCounter();
    }
    
    // Enhanced delete confirmation with Material Design
    const deleteLinks = document.querySelectorAll('a[href*="delete_blog"]');
    deleteLinks.forEach(link => {
        link.addEventListener('click', function(e) {
            e.preventDefault();
            const href = this.getAttribute('href');
            
            // Create Material Design dialog
            const overlay = document.createElement('div');
            overlay.style.cssText = 'position: fixed; top: 0; left: 0; right: 0; bottom: 0; background: rgba(0,0,0,0.5); z-index: 1999; display: flex; align-items: center; justify-content: center; animation: fadeIn 0.3s ease;';
            
            const dialog = document.createElement('div');
            dialog.style.cssText = 'background: white; padding: 24px; border-radius: 8px; max-width: 400px; box-shadow: 0 11px 15px -7px rgba(0,0,0,.2), 0 24px 38px 3px rgba(0,0,0,.14), 0 9px 46px 8px rgba(0,0,0,.12); animation: scaleIn 0.3s cubic-bezier(0.4, 0, 0.2, 1);';
            dialog.innerHTML = `
                <h3 style="margin: 0 0 16px 0; font-size: 20px; font-weight: 500; color: var(--text-primary);">Delete Blog?</h3>
                <p style="margin: 0 0 24px 0; color: var(--text-secondary); font-size: 14px;">Are you sure you want to delete this blog? This action cannot be undone.</p>
                <div style="display: flex; justify-content: flex-end; gap: 8px;">
                    <button class="btn-dialog-cancel" style="padding: 8px 16px; background: transparent; color: var(--primary); border: none; border-radius: 4px; cursor: pointer; font-weight: 500; text-transform: uppercase; font-size: 14px; letter-spacing: 1.25px;">Cancel</button>
                    <button class="btn-dialog-delete" style="padding: 8px 16px; background: var(--error); color: white; border: none; border-radius: 4px; cursor: pointer; font-weight: 500; text-transform: uppercase; font-size: 14px; letter-spacing: 1.25px; box-shadow: 0 2px 4px -1px rgba(0,0,0,.2), 0 4px 5px 0 rgba(0,0,0,.14), 0 1px 10px 0 rgba(0,0,0,.12);">Delete</button>
                </div>
            `;
            
            overlay.appendChild(dialog);
            document.body.appendChild(overlay);
            
            // Add ripple effect to dialog buttons
            const dialogButtons = dialog.querySelectorAll('button');
            dialogButtons.forEach(btn => {
                btn.addEventListener('click', createRipple);
                btn.addEventListener('mouseenter', function() {
                    this.style.background = this.classList.contains('btn-dialog-cancel') ? 'rgba(25, 118, 210, 0.08)' : '#D32F2F';
                });
                btn.addEventListener('mouseleave', function() {
                    this.style.background = this.classList.contains('btn-dialog-cancel') ? 'transparent' : 'var(--error)';
                });
            });
            
            // Handle cancel
            dialog.querySelector('.btn-dialog-cancel').addEventListener('click', function() {
                overlay.style.opacity = '0';
                dialog.style.transform = 'scale(0.9)';
                setTimeout(() => overlay.remove(), 300);
            });
            
            // Handle delete
            dialog.querySelector('.btn-dialog-delete').addEventListener('click', function() {
                window.location.href = href;
            });
            
            // Close on overlay click
            overlay.addEventListener('click', function(e) {
                if (e.target === overlay) {
                    overlay.style.opacity = '0';
                    dialog.style.transform = 'scale(0.9)';
                    setTimeout(() => overlay.remove(), 300);
                }
            });
        });
    });
    
    // Smooth scroll for anchor links
    document.querySelectorAll('a[href^="#"]').forEach(anchor => {
        anchor.addEventListener('click', function(e) {
            e.preventDefault();
            const target = document.querySelector(this.getAttribute('href'));
            if (target) {
                target.scrollIntoView({
                    behavior: 'smooth',
                    block: 'start'
                });
            }
        });
    });
    
    // Add loading state to forms
    const forms = document.querySelectorAll('form');
    forms.forEach(form => {
        form.addEventListener('submit', function() {
            const submitButton = this.querySelector('button[type="submit"]');
            if (submitButton) {
                submitButton.disabled = true;
                submitButton.style.opacity = '0.6';
                submitButton.innerHTML = '<span style="display: inline-block; width: 16px; height: 16px; border: 2px solid white; border-top-color: transparent; border-radius: 50%; animation: spin 1s linear infinite;"></span> Processing...';
            }
        });
    });
    
    // Staggered animation for cards
    const observerOptions = {
        threshold: 0.1,
        rootMargin: '0px 0px -50px 0px'
    };
    
    const observer = new IntersectionObserver(function(entries) {
        entries.forEach(entry => {
            if (entry.isIntersecting) {
                entry.target.style.opacity = '1';
                entry.target.style.transform = 'translateY(0)';
                observer.unobserve(entry.target);
            }
        });
    }, observerOptions);
    
    // Observe blog cards for scroll animations
    const blogCards = document.querySelectorAll('.blog-card');
    blogCards.forEach((card, index) => {
        card.style.opacity = '0';
        card.style.transform = 'translateY(20px)';
        card.style.transition = `all 0.6s cubic-bezier(0.4, 0, 0.2, 1) ${index * 0.1}s`;
        observer.observe(card);
    });
    
    // Add focus styles for accessibility
    document.addEventListener('keydown', function(e) {
        if (e.key === 'Tab') {
            document.body.classList.add('keyboard-nav');
        }
    });
    
    document.addEventListener('mousedown', function() {
        document.body.classList.remove('keyboard-nav');
    });
    
    // Add keyboard navigation style
    if (!document.getElementById('keyboard-nav-style')) {
        const style = document.createElement('style');
        style.id = 'keyboard-nav-style';
        style.textContent = `
            body.keyboard-nav *:focus {
                outline: 2px solid var(--primary) !important;
                outline-offset: 2px;
            }
        `;
        document.head.appendChild(style);
    }
    
    console.log('Material Design Blog Website - JavaScript Loaded ✓');
});
