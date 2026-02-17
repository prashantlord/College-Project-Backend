// CMS JavaScript - Mobile Navigation and Interactions

document.addEventListener('DOMContentLoaded', function () {
    // Mobile sidebar toggle
    const hamburgerBtn = document.getElementById('hamburger-btn');
    const sidebar = document.getElementById('sidebar');
    const overlay = document.getElementById('sidebar-overlay');

    if (hamburgerBtn && sidebar && overlay) {
        // Toggle sidebar
        hamburgerBtn.addEventListener('click', function () {
            sidebar.classList.toggle('closed');
            sidebar.classList.toggle('open');
            overlay.classList.toggle('hidden');
        });

        // Close sidebar when overlay is clicked
        overlay.addEventListener('click', function () {
            sidebar.classList.add('closed');
            sidebar.classList.remove('open');
            overlay.classList.add('hidden');
        });

        // Close sidebar when navigation link is clicked (mobile)
        const navLinks = sidebar.querySelectorAll('a');
        navLinks.forEach(link => {
            link.addEventListener('click', function () {
                if (window.innerWidth < 768) {
                    sidebar.classList.add('closed');
                    sidebar.classList.remove('open');
                    overlay.classList.add('hidden');
                }
            });
        });
    }

    // Auto-hide flash messages after 5 seconds
    const flashMessages = document.querySelectorAll('[class*="bg-green-100"], [class*="bg-red-100"]');
    flashMessages.forEach(message => {
        setTimeout(() => {
            message.style.transition = 'opacity 0.5s';
            message.style.opacity = '0';
            setTimeout(() => message.remove(), 500);
        }, 5000);
    });
});
