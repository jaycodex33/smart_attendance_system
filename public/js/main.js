/**
 * Core Application Javascript
 * Smart Attendance System
 */

document.addEventListener('DOMContentLoaded', function() {
    // --------------------------------------------------------
    // 1. Dark / Light Theme Management
    // --------------------------------------------------------
    const themeToggleBtn = document.getElementById('themeToggleBtn');
    const htmlElement = document.documentElement;
    
    // Check saved theme or default to system dark preference
    const savedTheme = localStorage.getItem('theme');
    if (savedTheme) {
        htmlElement.setAttribute('data-theme', savedTheme);
        updateThemeIcon(savedTheme);
    } else {
        // Default to dark theme as base requirement
        htmlElement.setAttribute('data-theme', 'dark');
        updateThemeIcon('dark');
    }
    
    if (themeToggleBtn) {
        themeToggleBtn.addEventListener('click', function() {
            const currentTheme = htmlElement.getAttribute('data-theme');
            const newTheme = currentTheme === 'light' ? 'dark' : 'light';
            
            htmlElement.setAttribute('data-theme', newTheme);
            localStorage.setItem('theme', newTheme);
            updateThemeIcon(newTheme);
            
            // Dispatch custom event for charts to redraw if they exist
            document.dispatchEvent(new CustomEvent('themeChanged', { detail: { theme: newTheme } }));
        });
    }
    
    function updateThemeIcon(theme) {
        if (!themeToggleBtn) return;
        const icon = themeToggleBtn.querySelector('i');
        if (!icon) return;
        if (theme === 'light') {
            icon.className = 'fas fa-moon';
            themeToggleBtn.title = 'Switch to Dark Mode';
        } else {
            icon.className = 'fas fa-sun';
            themeToggleBtn.title = 'Switch to Light Mode';
        }
    }
    
    // --------------------------------------------------------
    // 2. Sidebar Collapse/Expand Toggle
    // --------------------------------------------------------
    const sidebar = document.getElementById('sidebar');
    const mainWrapper = document.getElementById('mainWrapper');
    const sidebarToggleBtn = document.getElementById('sidebarToggleBtn');
    const sidebarBackdrop = document.getElementById('sidebarBackdrop');

    function initSidebar() {
        if (!sidebar || !mainWrapper || !sidebarToggleBtn) return;

        function openMobileSidebar() {
            sidebar.classList.add('show');
            if (sidebarBackdrop) sidebarBackdrop.classList.add('active');
        }

        function closeMobileSidebar() {
            sidebar.classList.remove('show');
            if (sidebarBackdrop) sidebarBackdrop.classList.remove('active');
        }

        // Expose for HTML onclick attribute (backdrop)
        window.closeMobileSidebar = closeMobileSidebar;

        // Hamburger toggle
        sidebarToggleBtn.addEventListener('click', function(e) {
            e.stopPropagation();
            e.preventDefault();
            if (window.innerWidth > 991) {
                // Desktop toggling
                sidebar.classList.toggle('collapsed');
                mainWrapper.classList.toggle('expanded');
                localStorage.setItem('sidebarCollapsed', sidebar.classList.contains('collapsed'));
            } else {
                // Mobile slide drawer
                if (sidebar.classList.contains('show')) {
                    closeMobileSidebar();
                } else {
                    openMobileSidebar();
                }
            }
        });

        // Restore Desktop sidebar state preference
        if (window.innerWidth > 991) {
            const collapsed = localStorage.getItem('sidebarCollapsed') === 'true';
            if (collapsed) {
                sidebar.classList.add('collapsed');
                mainWrapper.classList.add('expanded');
            }
        }

        // Close sidebar when clicking main content (outside sidebar/hamburger) on mobile
        mainWrapper.addEventListener('click', function(e) {
            if (window.innerWidth <= 991 && sidebar.classList.contains('show')) {
                // Do not close if click is on hamburger, sidebar, or backdrop
                if (sidebarToggleBtn.contains(e.target)) return;
                if (sidebar.contains(e.target)) return;
                if (sidebarBackdrop && sidebarBackdrop.contains(e.target)) return;
                closeMobileSidebar();
            }
        });

        // Smooth animated module transitions on sidebar navigation
        const contentBody = document.querySelector('.content-body');
        document.querySelectorAll('.sidebar-nav-link').forEach(function(link) {
            link.addEventListener('click', function(e) {
                if (window.innerWidth <= 991) {
                    closeMobileSidebar();
                }

                const href = link.getAttribute('href');
                if (!href || href.startsWith('#') || href.includes('action=logout')) {
                    return;
                }
                if (e.ctrlKey || e.metaKey || e.shiftKey || e.altKey || e.button !== 0) {
                    return;
                }

                const targetUrl = new URL(link.href, window.location.href);
                if (targetUrl.href === window.location.href) {
                    return;
                }

                e.preventDefault();

                document.querySelectorAll('.sidebar-nav-item.active').forEach(function(item) {
                    item.classList.remove('active');
                });
                const parentItem = link.closest('.sidebar-nav-item');
                if (parentItem) parentItem.classList.add('active');

                try {
                    sessionStorage.setItem('moduleTransition', '1');
                } catch (err) {}

                if (contentBody) {
                    contentBody.classList.add('is-navigating');
                    setTimeout(function() {
                        window.location.href = link.href;
                    }, 260);
                } else {
                    window.location.href = link.href;
                }
            });
        });

        // Clean up entrance & bfcache transition classes
        setTimeout(function() {
            htmlElement.classList.remove('is-login-entering', 'is-module-entering');
        }, 1400);

        window.addEventListener('pageshow', function() {
            if (contentBody) {
                contentBody.classList.remove('is-navigating');
            }
        });
    }

    // Run immediately if DOM is ready, otherwise wait
    if (document.readyState === 'loading') {
        document.addEventListener('DOMContentLoaded', initSidebar);
    } else {
        initSidebar();
    }

    // Close mobile sidebar on resize to desktop
    window.addEventListener('resize', function() {
        if (window.innerWidth > 991) {
            if (sidebar) sidebar.classList.remove('show');
            if (sidebarBackdrop) sidebarBackdrop.classList.remove('active');
        }
    });
});

/**
 * Toast Notification Utility
 * Displays a sleek glassmorphic popup in the top-right
 * @param {string} message 
 * @param {string} type - 'success', 'danger', 'warning', 'info'
 * @param {number} duration - Time in milliseconds before disappearing
 */
function showToast(message, type = 'info', duration = 4000) {
    // Create toast container if not exists
    let container = document.getElementById('toastContainer');
    if (!container) {
        container = document.createElement('div');
        container.id = 'toastContainer';
        container.style.cssText = `
            position: fixed;
            top: 24px;
            right: 24px;
            z-index: 9999;
            display: flex;
            flex-direction: column;
            gap: 12px;
            max-width: 380px;
            width: calc(100% - 48px);
            pointer-events: none;
        `;
        document.body.appendChild(container);
    }

    // Create toast card
    const toast = document.createElement('div');
    toast.className = 'glass-card';
    
    // Border indicators based on alert level
    let borderClr = 'var(--accent)';
    let iconClass = 'fas fa-info-circle';
    let textClr = 'var(--text-primary)';
    
    if (type === 'success') {
        borderClr = 'var(--success)';
        iconClass = 'fas fa-check-circle';
    } else if (type === 'danger') {
        borderClr = 'var(--danger)';
        iconClass = 'fas fa-exclamation-circle';
    } else if (type === 'warning') {
        borderClr = 'var(--warning)';
        iconClass = 'fas fa-exclamation-triangle';
    }
    
    toast.style.cssText = `
        display: flex;
        align-items: center;
        gap: 14px;
        padding: 16px 20px;
        border-left: 5px solid ${borderClr};
        transform: translateX(120%);
        transition: transform 0.35s cubic-bezier(0.175, 0.885, 0.32, 1.275), opacity 0.3s;
        pointer-events: auto;
        box-shadow: 0 10px 25px rgba(0,0,0,0.2);
    `;

    toast.innerHTML = `
        <i class="${iconClass}" style="font-size: 18px; color: ${borderClr}; flex-shrink: 0;"></i>
        <div style="font-size: 13px; font-weight: 500; color: ${textClr}; flex-grow: 1; line-height: 1.4;">${message}</div>
        <i class="fas fa-times" style="font-size: 12px; color: var(--text-secondary); cursor: pointer; flex-shrink: 0;" onclick="this.parentElement.remove()"></i>
    `;

    container.appendChild(toast);
    
    // Animate in
    setTimeout(() => {
        toast.style.transform = 'translateX(0)';
    }, 50);

    // Auto remove
    let autoRemove = setTimeout(() => {
        toast.style.transform = 'translateX(120%)';
        toast.style.opacity = '0';
        setTimeout(() => toast.remove(), 300);
    }, duration);

    // Stop auto-remove timer on hover
    toast.addEventListener('mouseenter', () => clearTimeout(autoRemove));
    toast.addEventListener('mouseleave', () => {
        autoRemove = setTimeout(() => {
            toast.style.transform = 'translateX(120%)';
            toast.style.opacity = '0';
            setTimeout(() => toast.remove(), 300);
        }, 2000);
    });
}
