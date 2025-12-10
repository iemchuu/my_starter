import './bootstrap';
import '@tabler/core/dist/js/tabler.min.js';

// Modal enhancements
document.addEventListener('DOMContentLoaded', function() {
    // Fix scrollbar compensation issue
    const originalBodyPadding = document.body.style.paddingRight;
    const scrollbarWidth = window.innerWidth - document.documentElement.clientWidth;
    
    // Listen for modal events
    document.addEventListener('show.bs.modal', function(event) {
        // Prevent body shift by maintaining consistent padding
        if (scrollbarWidth > 0) {
            document.body.style.paddingRight = '0px';
            
            // Also fix navbar if present
            const navbar = document.querySelector('.navbar');
            if (navbar) {
                navbar.style.paddingRight = '0px';
            }
        }
    });
    
    document.addEventListener('hidden.bs.modal', function(event) {
        // Restore original padding
        document.body.style.paddingRight = originalBodyPadding;
        
        // Restore navbar padding
        const navbar = document.querySelector('.navbar');
        if (navbar) {
            navbar.style.paddingRight = '';
        }
    });
    
    // Enhanced backdrop click handling
    document.addEventListener('click', function(event) {
        if (event.target.classList.contains('modal')) {
            const modal = bootstrap.Modal.getInstance(event.target);
            if (modal) {
                if (event.target.getAttribute('data-bs-backdrop') === 'static') {
                    // Add shake animation for persistent modals
                    const dialog = event.target.querySelector('.modal-dialog');
                    dialog.classList.add('shake');
                    setTimeout(() => {
                        dialog.classList.remove('shake');
                    }, 500);
                } else {
                    modal.hide();
                }
            }
        }
    });
    
    // Handle ESC key for persistent modals
    document.addEventListener('keydown', function(event) {
        if (event.key === 'Escape') {
            const openModals = document.querySelectorAll('.modal.show[data-bs-backdrop="static"]');
            openModals.forEach(modal => {
                const dialog = modal.querySelector('.modal-dialog');
                dialog.classList.add('shake');
                setTimeout(() => {
                    dialog.classList.remove('shake');
                }, 500);
            });
        }
    });
});
