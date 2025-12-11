</main>
        </div>
    </div>

    <!-- Bootstrap JS -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>

    <!-- Custom JavaScript -->
    <script>
        // Sidebar toggle function for mobile
        function toggleSidebar() {
            const sidebar = document.querySelector('.sidebar');
            const overlay = document.querySelector('.sidebar-overlay');

            if (window.innerWidth <= 768) {
                sidebar.classList.toggle('show');
                if (overlay) {
                    overlay.style.display = sidebar.classList.contains('show') ? 'block' : 'none';
                }
            } else {
                sidebar.classList.toggle('collapsed');
            }
        }

        // Close sidebar when clicking outside on mobile
        document.addEventListener('click', function(event) {
            const sidebar = document.querySelector('.sidebar');
            const toggleBtn = document.querySelector('.mobile-menu-toggle');
            const overlay = document.querySelector('.sidebar-overlay');

            if (window.innerWidth <= 768 &&
                !sidebar.contains(event.target) &&
                !toggleBtn.contains(event.target) &&
                sidebar.classList.contains('show')) {
                toggleSidebar();
            }
        });

        // Handle window resize
        window.addEventListener('resize', function() {
            const sidebar = document.querySelector('.sidebar');
            const overlay = document.querySelector('.sidebar-overlay');

            if (window.innerWidth > 768) {
                sidebar.classList.remove('show');
                if (overlay) {
                    overlay.style.display = 'none';
                }
            }
        });

        // Fade in animation for cards
        document.addEventListener('DOMContentLoaded', function() {
            const cards = document.querySelectorAll('.card');
            cards.forEach((card, index) => {
                setTimeout(() => {
                    card.classList.add('fade-in');
                }, index * 100);
            });
        });

        // Button click animation
        document.addEventListener('click', function(event) {
            if (event.target.classList.contains('btn')) {
                event.target.style.transform = 'scale(0.95)';
                setTimeout(() => {
                    event.target.style.transform = '';
                }, 150);
            }
        });

        // Table row hover effect
        document.addEventListener('DOMContentLoaded', function() {
            const tableRows = document.querySelectorAll('tbody tr');
            tableRows.forEach(row => {
                row.addEventListener('mouseenter', function() {
                    this.style.backgroundColor = 'rgba(0, 123, 255, 0.1)';
                });
                row.addEventListener('mouseleave', function() {
                    this.style.backgroundColor = '';
                });
            });
        });

        // Auto-hide alerts
        document.addEventListener('DOMContentLoaded', function() {
            const alerts = document.querySelectorAll('.alert');
            alerts.forEach(alert => {
                setTimeout(() => {
                    alert.style.opacity = '0';
                    setTimeout(() => {
                        alert.remove();
                    }, 300);
                }, 5000);
            });
        });

        // Search input pulse effect
        document.addEventListener('input', function(event) {
            if (event.target.classList.contains('form-control') && event.target.type === 'search') {
                const searchBtn = event.target.parentElement.querySelector('.btn');
                if (searchBtn) {
                    if (event.target.value.trim() !== '') {
                        searchBtn.classList.add('pulse');
                    } else {
                        searchBtn.classList.remove('pulse');
                    }
                }
            }
        });

        // Keyboard shortcuts
        document.addEventListener('keydown', function(event) {
            // Ctrl/Cmd + K for search focus
            if ((event.ctrlKey || event.metaKey) && event.key === 'k') {
                event.preventDefault();
                const searchInput = document.querySelector('input[type="search"]');
                if (searchInput) {
                    searchInput.focus();
                    searchInput.select();
                }
            }

            // Escape to close mobile sidebar
            if (event.key === 'Escape' && window.innerWidth <= 768) {
                const sidebar = document.querySelector('.sidebar');
                if (sidebar.classList.contains('show')) {
                    toggleSidebar();
                }
            }
        });

        // Smooth scrolling for anchor links
        document.addEventListener('click', function(event) {
            if (event.target.tagName === 'A' && event.target.getAttribute('href').startsWith('#')) {
                event.preventDefault();
                const targetId = event.target.getAttribute('href');
                const targetElement = document.querySelector(targetId);
                if (targetElement) {
                    targetElement.scrollIntoView({ behavior: 'smooth', block: 'start' });
                }
            }
        });

        // Tooltips for action buttons
        document.addEventListener('DOMContentLoaded', function() {
            const actionButtons = document.querySelectorAll('.btn-sm i');
            actionButtons.forEach(icon => {
                let tooltipText = '';
                if (icon.classList.contains('fa-eye')) {
                    tooltipText = 'View Details';
                } else if (icon.classList.contains('fa-edit')) {
                    tooltipText = 'Edit';
                } else if (icon.classList.contains('fa-trash')) {
                    tooltipText = 'Delete';
                } else if (icon.classList.contains('fa-plus')) {
                    tooltipText = 'Add';
                }

                if (tooltipText) {
                    icon.setAttribute('title', tooltipText);
                }
            });
        });

        // Form submission loading state
        document.addEventListener('submit', function(event) {
            const form = event.target;
            const submitBtn = form.querySelector('button[type="submit"]');
            if (submitBtn) {
                submitBtn.innerHTML = '<i class="fas fa-spinner fa-spin"></i> Loading...';
                submitBtn.disabled = true;
                form.classList.add('loading');
            }
        });

        // Modal focus management
        document.addEventListener('shown.bs.modal', function(event) {
            const modal = event.target;
            const input = modal.querySelector('input, select, textarea');
            if (input) {
                input.focus();
            }
        });

        // Table responsive scrolling effect
        document.addEventListener('DOMContentLoaded', function() {
            const tables = document.querySelectorAll('.table-responsive');
            tables.forEach(table => {
                table.addEventListener('scroll', function() {
                    if (this.scrollLeft > 0) {
                        this.style.boxShadow = 'inset 10px 0 10px -10px rgba(0,0,0,0.1)';
                    } else {
                        this.style.boxShadow = '';
                    }
                });
            });
        });
    </script>
</body>
</html>
