/**
 * ============================================
 * ISFT SAMARQAND FILIALI - ADMIN DASHBOARD
 * Production Ready - All Features Included
 * Version: 3.0
 * ============================================
 */

(() => {
    'use strict';

    // ============================================
    // GLOBAL CONFIGURATION
    // ============================================
    const prefersReduced = window.matchMedia('(prefers-reduced-motion: reduce)').matches;
    
    let charts = {
        logins: null,
        enrollment: null,
        attendance: null,
        gender: null
    };
    
    let sparkCharts = {};
    let currentRange = '7d';

    // ============================================
    // MOCK DATA RANGES
    // ============================================
    const ranges = {
        '7d': { 
            points: 7, 
            labels: ['Dush', 'Sesh', 'Chor', 'Pay', 'Jum', 'Shan', 'Yak']
        },
        '30d': { 
            points: 30, 
            labels: Array.from({length: 30}, (_, i) => `${i + 1}`)
        },
        '90d': { 
            points: 90, 
            labels: Array.from({length: 90}, (_, i) => `${i + 1}`)
        }
    };

    // ============================================
    // UTILITY FUNCTIONS
    // ============================================
    
    /**
     * Random number generator for mock data
     */
    function rand(base = 100, variance = 30) {
        return Math.max(0, Math.round(base + (Math.random() * variance - variance / 2)));
    }

    /**
     * Debounce function
     */
    function debounce(func, wait) {
        let timeout;
        return function executedFunction(...args) {
            const later = () => {
                clearTimeout(timeout);
                func(...args);
            };
            clearTimeout(timeout);
            timeout = setTimeout(later, wait);
        };
    }

    /**
     * CSV generator from chart dataset
     */
    function csvFromDataset(labels, datasets) {
        const header = ['Label', ...datasets.map(d => d.label || 'Series')].join(',');
        const rows = labels.map((lab, i) => {
            const vals = datasets.map(d => (Array.isArray(d.data) ? d.data[i] : ''));
            return [lab, ...vals].join(',');
        });
        return [header, ...rows].join('\n');
    }

    /**
     * File download helper
     */
    function download(filename, content, type = 'text/plain') {
        const blob = new Blob([content], { type });
        const url = URL.createObjectURL(blob);
        const a = document.createElement('a');
        a.href = url;
        a.download = filename;
        document.body.appendChild(a);
        a.click();
        document.body.removeChild(a);
        setTimeout(() => URL.revokeObjectURL(url), 500);
    }

    /**
     * Toast notification system
     */
    function showToast(message = 'Success!', type = 'success') {
        const toastEl = document.getElementById('globalToast');
        if (!toastEl || !window.bootstrap) {
            console.warn('⚠️ Toast element or Bootstrap not found');
            return;
        }

        const toastBody = toastEl.querySelector('.toast-body');
        if (toastBody) {
            toastBody.textContent = message;
        }

        // Update toast color based on type
        toastEl.className = `toast align-items-center text-bg-${type} border-0`;

        const toast = bootstrap.Toast.getOrCreateInstance(toastEl, { 
            delay: 5000,
            autohide: true 
        });
        toast.show();
        
        console.log('📢 Toast shown:', message);
    }

    // Expose globally
    window.showToast = showToast;

    // ============================================
    // SIDEBAR FUNCTIONALITY
    // ============================================
    function initSidebar() {
        const sidebar = document.getElementById('sidebar');
        const toggleBtn = document.getElementById('sidebarToggle');
        
        if (!sidebar || !toggleBtn) {
            console.warn('⚠️ Sidebar elements not found');
            return;
        }

        // Load saved state
        const savedState = localStorage.getItem('sidebarCollapsed');
        if (savedState === 'false') {
            sidebar.classList.remove('collapsed');
            toggleBtn.setAttribute('aria-expanded', 'true');
        }

        // Toggle handler
        toggleBtn.addEventListener('click', (e) => {
            e.stopPropagation();
            const collapsed = sidebar.classList.toggle('collapsed');
            toggleBtn.setAttribute('aria-expanded', String(!collapsed));
            localStorage.setItem('sidebarCollapsed', collapsed);
            
            // Reinit tooltips after animation
            setTimeout(initTooltips, 300);
        });

        // Mobile: close on outside click
        document.addEventListener('click', (e) => {
            if (window.innerWidth <= 1024) {
                if (!sidebar.contains(e.target) && !e.target.closest('.mobile-toggle')) {
                    sidebar.classList.remove('open');
                }
            }
        });

        // Handle window resize
        let resizeTimer;
        window.addEventListener('resize', () => {
            clearTimeout(resizeTimer);
            resizeTimer = setTimeout(() => {
                if (window.innerWidth > 1024) {
                    sidebar.classList.remove('open');
                }
            }, 250);
        });

        console.log('✅ Sidebar initialized');
    }

    // ============================================
    // TOOLTIPS
    // ============================================
    function initTooltips() {
        if (!window.bootstrap) {
            console.warn('⚠️ Bootstrap not loaded');
            return;
        }

        // Destroy existing
        document.querySelectorAll('[data-bs-toggle="tooltip"]').forEach(el => {
            const tooltip = bootstrap.Tooltip.getInstance(el);
            if (tooltip) tooltip.dispose();
        });

        // Initialize new
        document.querySelectorAll('[data-bs-toggle="tooltip"]').forEach(el => {
            new bootstrap.Tooltip(el, {
                trigger: 'hover',
                delay: { show: 300, hide: 100 }
            });
        });

        console.log('✅ Tooltips initialized');
    }

    // ============================================
    // HASH-BASED NAVIGATION
    // ============================================
    function initNavigation() {
        const sections = document.querySelectorAll('.section');
        const navLinks = document.querySelectorAll('.sidebar__item, [data-target]');

        /**
         * Activate specific section
         */
        function activateSection(id) {
            if (!id) id = 'dashboard';
            
            console.log('📍 Navigating to:', id);

            // Hide all sections
            sections.forEach(s => {
                s.classList.add('d-none');
                s.setAttribute('aria-hidden', 'true');
            });

            // Show target section
            const targetSection = document.getElementById(id);
            if (targetSection) {
                targetSection.classList.remove('d-none');
                targetSection.setAttribute('aria-hidden', 'false');
                
                // Scroll to top
                window.scrollTo({ top: 0, behavior: prefersReduced ? 'auto' : 'smooth' });
                
                // Reinit charts if dashboard
                if (id === 'dashboard') {
                    setTimeout(() => {
                        initCharts(currentRange);
                        initSparklines();
                    }, 100);
                }
            } else {
                console.error('❌ Section not found:', id);
            }

            // Update active nav
            navLinks.forEach(a => a.classList.remove('active'));
            const activeLink = Array.from(navLinks).find(a => {
                const target = (a.getAttribute('data-target') || '').trim();
                return target === id;
            });
            if (activeLink) activeLink.classList.add('active');

            // Close mobile sidebar
            if (window.innerWidth <= 1024) {
                const sidebar = document.getElementById('sidebar');
                if (sidebar) sidebar.classList.remove('open');
            }
        }

        // Click handlers
        navLinks.forEach(link => {
            link.addEventListener('click', (e) => {
                const target = link.getAttribute('data-target');
                if (target) {
                    e.preventDefault();
                    location.hash = encodeURIComponent(target);
                }
            });
        });

        // Hash change handler
        function handleHash() {
            const id = decodeURIComponent(location.hash.replace(/^#/, '') || 'dashboard');
            activateSection(id);
        }

        window.addEventListener('hashchange', handleHash);
        document.addEventListener('DOMContentLoaded', handleHash);

        console.log('✅ Navigation initialized');
    }

    // ============================================
    // ALERTS AUTO-HIDE
    // ============================================
    function initAlerts() {
        setTimeout(() => {
            const success = document.getElementById('successMessage');
            if (success) {
                success.style.transition = 'opacity 0.5s ease-out, transform 0.5s ease-out';
                success.style.opacity = '0';
                success.style.transform = 'translateY(-20px)';
                setTimeout(() => success.remove(), 500);
            }
        }, 5000);

        console.log('✅ Alerts initialized');
    }

    // ============================================
    // MAIN CHARTS
    // ============================================
    function initCharts(rangeKey = '7d') {
        if (!window.Chart) {
            console.warn('⚠️ Chart.js not loaded');
            return;
        }

        console.log('📊 Initializing charts for range:', rangeKey);

        const { points, labels } = ranges[rangeKey] || ranges['7d'];
        const lineData = Array.from({length: points}, () => rand(150, 80));
        const attendData = Array.from({length: points}, () => rand(85, 20));

        // Destroy previous charts
        Object.values(charts).forEach(c => c?.destroy());
        charts = {};

        const commonOptions = {
            responsive: true,
            maintainAspectRatio: false,
            animation: prefersReduced ? false : { duration: 250 },
            plugins: {
                legend: { display: false },
                tooltip: {
                    backgroundColor: 'rgba(15, 21, 34, 0.95)',
                    titleColor: '#ffd700',
                    bodyColor: '#ffffff',
                    borderColor: 'rgba(255, 215, 0, 0.3)',
                    borderWidth: 1,
                    padding: 12,
                    cornerRadius: 8
                }
            },
            scales: {
                x: { 
                    grid: { color: 'rgba(255, 255, 255, 0.06)' },
                    ticks: { color: '#6b7280' }
                },
                y: { 
                    grid: { color: 'rgba(255, 255, 255, 0.06)' },
                    ticks: { color: '#6b7280' }
                }
            }
        };

        // Login Chart
        const ctxLogins = document.getElementById('chartLogins');
        if (ctxLogins) {
            charts.logins = new Chart(ctxLogins, {
                type: 'line',
                data: {
                    labels,
                    datasets: [{
                        label: 'Tizimga kirishlar',
                        data: lineData,
                        tension: 0.4,
                        fill: true,
                        backgroundColor: 'rgba(255, 215, 0, 0.1)',
                        borderColor: '#ffd700',
                        borderWidth: 3,
                        pointBackgroundColor: '#ffd700',
                        pointBorderColor: '#fff',
                        pointBorderWidth: 2,
                        pointRadius: 4,
                        pointHoverRadius: 6
                    }]
                },
                options: commonOptions
            });
            console.log('✅ Login chart created');
        }

        // Enrollment Chart
        const ctxEnroll = document.getElementById('chartEnrollment');
        if (ctxEnroll) {
            charts.enrollment = new Chart(ctxEnroll, {
                type: 'bar',
                data: {
                    labels: ['IT', 'Iqtisodiyot', 'Moliya', 'Pedagogika', 'Dizayn'],
                    datasets: [{
                        label: 'Talabalar',
                        data: [rand(280), rand(340), rand(220), rand(190), rand(150)],
                        backgroundColor: [
                            'rgba(185, 28, 46, 0.7)',
                            'rgba(255, 215, 0, 0.7)',
                            'rgba(34, 197, 94, 0.7)',
                            'rgba(59, 130, 246, 0.7)',
                            'rgba(168, 85, 247, 0.7)'
                        ],
                        borderColor: ['#b91c2e', '#ffd700', '#22c55e', '#3b82f6', '#a855f7'],
                        borderWidth: 2,
                        borderRadius: 8
                    }]
                },
                options: commonOptions
            });
            console.log('✅ Enrollment chart created');
        }

        // Attendance Chart
        const ctxAttend = document.getElementById('chartAttendance');
        if (ctxAttend) {
            charts.attendance = new Chart(ctxAttend, {
                type: 'line',
                data: {
                    labels,
                    datasets: [{
                        label: 'Davomat (%)',
                        data: attendData,
                        tension: 0.4,
                        fill: true,
                        backgroundColor: 'rgba(34, 197, 94, 0.2)',
                        borderColor: '#22c55e',
                        borderWidth: 3,
                        pointBackgroundColor: '#22c55e',
                        pointBorderColor: '#fff',
                        pointBorderWidth: 2,
                        pointRadius: 4
                    }]
                },
                options: {
                    ...commonOptions,
                    scales: {
                        ...commonOptions.scales,
                        y: {
                            ...commonOptions.scales.y,
                            max: 100,
                            ticks: {
                                color: '#6b7280',
                                callback: (value) => value + '%'
                            }
                        }
                    }
                }
            });
            console.log('✅ Attendance chart created');
        }

        // Gender Chart
        const ctxGender = document.getElementById('chartGender');
        if (ctxGender) {
            charts.gender = new Chart(ctxGender, {
                type: 'doughnut',
                data: {
                    labels: ['Erkak', 'Ayol'],
                    datasets: [{
                        data: [58, 42],
                        backgroundColor: [
                            'rgba(59, 130, 246, 0.7)',
                            'rgba(236, 72, 153, 0.7)'
                        ],
                        borderColor: ['#3b82f6', '#ec4899'],
                        borderWidth: 2
                    }]
                },
                options: {
                    responsive: true,
                    maintainAspectRatio: false,
                    animation: prefersReduced ? false : { duration: 250 },
                    plugins: {
                        legend: {
                            position: 'bottom',
                            labels: {
                                color: '#ffffff',
                                padding: 15,
                                font: { size: 13, weight: '600', family: 'Poppins' }
                            }
                        },
                        tooltip: {
                            backgroundColor: 'rgba(15, 21, 34, 0.95)',
                            titleColor: '#ffd700',
                            bodyColor: '#ffffff',
                            borderColor: 'rgba(255, 215, 0, 0.3)',
                            borderWidth: 1,
                            padding: 12,
                            cornerRadius: 8,
                            callbacks: {
                                label: (context) => context.label + ': ' + context.parsed + '%'
                            }
                        }
                    }
                }
            });
            console.log('✅ Gender chart created');
        }

        console.log('✅ All charts initialized');
    }

    // ============================================
    // KPI SPARKLINES
    // ============================================
    function initSparklines() {
        if (!window.Chart) return;

        console.log('✨ Initializing sparklines...');

        document.querySelectorAll('.kpi-spark').forEach((canvas) => {
            const series = JSON.parse(canvas.getAttribute('data-series') || '[]');
            if (series.length === 0) return;

            const chartId = canvas.id || 'spark_' + Math.random().toString(36).substr(2, 9);
            
            if (sparkCharts[chartId]) {
                sparkCharts[chartId].destroy();
            }

            sparkCharts[chartId] = new Chart(canvas, {
                type: 'line',
                data: {
                    labels: series.map((_, i) => i + 1),
                    datasets: [{
                        data: series,
                        borderWidth: 2,
                        borderColor: 'rgba(255, 215, 0, 0.6)',
                        backgroundColor: 'rgba(255, 215, 0, 0.1)',
                        pointRadius: 0,
                        tension: 0.4,
                        fill: true
                    }]
                },
                options: {
                    responsive: true,
                    maintainAspectRatio: false,
                    plugins: { legend: { display: false }, tooltip: { enabled: false } },
                    scales: { x: { display: false }, y: { display: false } },
                    animation: prefersReduced ? false : { duration: 200 }
                }
            });
        });

        console.log('✅ Sparklines initialized:', Object.keys(sparkCharts).length);
    }

    // ============================================
    // RANGE SWITCH
    // ============================================
    function initRangeSwitch() {
        document.querySelectorAll('.range-btn').forEach(btn => {
            btn.addEventListener('click', () => {
                document.querySelectorAll('.range-btn').forEach(b => b.classList.remove('active'));
                btn.classList.add('active');
                
                const range = btn.dataset.range || '7d';
                currentRange = range;
                
                console.log('📅 Switching to range:', range);
                initCharts(range);
                showToast(`Davr ${range} ga o'zgartirildi`, 'success');
            });
        });

        console.log('✅ Range switch initialized');
    }

    // ============================================
    // EXPORT FUNCTIONALITY
    // ============================================
    function initExportButtons() {
        console.log('💾 Initializing export buttons...');

        // PNG Export
        document.querySelectorAll('.export-png').forEach(btn => {
            btn.addEventListener('click', () => {
                const id = btn.dataset.target;
                const canvas = document.getElementById(id);
                
                if (!canvas) {
                    showToast('Xatolik: Grafik topilmadi', 'danger');
                    return;
                }

                try {
                    const link = document.createElement('a');
                    link.download = `${id}_${Date.now()}.png`;
                    link.href = canvas.toDataURL('image/png', 1.0);
                    document.body.appendChild(link);
                    link.click();
                    document.body.removeChild(link);
                    
                    showToast('✓ Grafik PNG formatda yuklandi!', 'success');
                    console.log('✅ PNG exported:', id);
                } catch (error) {
                    console.error('❌ PNG export failed:', error);
                    showToast('Xatolik: PNG yuklab olishda muammo', 'danger');
                }
            });
        });

        // CSV Export
        document.querySelectorAll('.export-csv').forEach(btn => {
            btn.addEventListener('click', () => {
                const id = btn.dataset.target;
                const chart = id === 'chartLogins' ? charts.logins
                            : id === 'chartEnrollment' ? charts.enrollment
                            : id === 'chartAttendance' ? charts.attendance
                            : id === 'chartGender' ? charts.gender
                            : null;

                if (!chart) {
                    showToast('Xatolik: Grafik topilmadi', 'danger');
                    return;
                }

                try {
                    const labels = chart.data.labels || [];
                    const datasets = Array.isArray(chart.data.datasets) ? chart.data.datasets : [];
                    const csv = csvFromDataset(labels, datasets);
                    
                    download(`${id}_${Date.now()}.csv`, csv, 'text/csv;charset=utf-8;');
                    showToast('✓ Ma\'lumotlar CSV formatda yuklandi!', 'success');
                    console.log('✅ CSV exported:', id);
                } catch (error) {
                    console.error('❌ CSV export failed:', error);
                    showToast('Xatolik: CSV yuklab olishda muammo', 'danger');
                }
            });
        });

        console.log('✅ Export buttons initialized');
    }

    // ============================================
    // FORM VALIDATION
    // ============================================
    function initFormValidation() {
        const forms = document.querySelectorAll('.premium-form');
        
        forms.forEach(form => {
            form.addEventListener('submit', function(e) {
                if (!form.checkValidity()) {
                    e.preventDefault();
                    e.stopPropagation();
                    showToast('Iltimos, barcha majburiy maydonlarni to\'ldiring', 'danger');
                }
                form.classList.add('was-validated');
            }, false);
        });

        console.log('✅ Form validation initialized');
    }

    // ============================================
    // SCROLL TO TOP
    // ============================================
    function initScrollToTop() {
        const scrollBtn = document.createElement('button');
        scrollBtn.className = 'scroll-to-top';
        scrollBtn.innerHTML = '<i class="bi bi-arrow-up"></i>';
        scrollBtn.setAttribute('aria-label', 'Tepaga chiqish');
        scrollBtn.style.cssText = `
            position: fixed;
            bottom: 20px;
            right: 20px;
            width: 48px;
            height: 48px;
            border-radius: 50%;
            background: #ffd700;
            color: #0b0f17;
            border: none;
            cursor: pointer;
            opacity: 0;
            visibility: hidden;
            transition: all 0.3s ease;
            z-index: 1000;
            box-shadow: 0 4px 12px rgba(255, 215, 0, 0.3);
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 1.25rem;
        `;
        
        document.body.appendChild(scrollBtn);

        window.addEventListener('scroll', () => {
            if (window.pageYOffset > 300) {
                scrollBtn.style.opacity = '1';
                scrollBtn.style.visibility = 'visible';
            } else {
                scrollBtn.style.opacity = '0';
                scrollBtn.style.visibility = 'hidden';
            }
        });

        scrollBtn.addEventListener('click', () => {
            window.scrollTo({
                top: 0,
                behavior: prefersReduced ? 'auto' : 'smooth'
            });
        });

        console.log('✅ Scroll to top initialized');
    }

    // ============================================
    // KEYBOARD SHORTCUTS
    // ============================================
    function initKeyboardShortcuts() {
        document.addEventListener('keydown', (e) => {
            // Ctrl/Cmd + K: Focus search
            if ((e.ctrlKey || e.metaKey) && e.key === 'k') {
                e.preventDefault();
                const searchInput = document.querySelector('.topbar__search input');
                if (searchInput) {
                    searchInput.focus();
                    console.log('⌨️ Search focused');
                }
            }
            
            // Ctrl/Cmd + B: Toggle sidebar
            if ((e.ctrlKey || e.metaKey) && e.key === 'b') {
                e.preventDefault();
                const toggle = document.getElementById('sidebarToggle');
                if (toggle) {
                    toggle.click();
                    console.log('⌨️ Sidebar toggled');
                }
            }
            
            // Escape: Close dropdowns
            if (e.key === 'Escape') {
                document.querySelectorAll('.dropdown-menu.show').forEach(dropdown => {
                    const toggle = dropdown.previousElementSibling;
                    if (toggle && window.bootstrap) {
                        const bsDropdown = bootstrap.Dropdown.getInstance(toggle);
                        if (bsDropdown) bsDropdown.hide();
                    }
                });
            }
        });
        
        console.log('✅ Keyboard shortcuts initialized');
    }

    // ============================================
    // SEARCH FUNCTIONALITY
    // ============================================
    function initSearchFunctionality() {
        const searchInput = document.querySelector('.topbar__search input');
        
        if (searchInput) {
            searchInput.addEventListener('input', debounce((e) => {
                const query = e.target.value.toLowerCase().trim();
                if (query.length < 2) return;
                
                console.log('🔍 Searching for:', query);
                // Add your search logic here
            }, 500));
        }
    }

    // ============================================
    // IMAGE ERROR HANDLING
    // ============================================
    function initImageErrorHandling() {
        document.querySelectorAll('img').forEach(img => {
            img.addEventListener('error', function() {
                console.warn('⚠️ Image failed to load:', this.src);
                this.src = 'data:image/svg+xml,%3Csvg xmlns="http://www.w3.org/2000/svg" width="100" height="100"%3E%3Crect fill="%23ddd" width="100" height="100"/%3E%3Ctext fill="%23999" x="50%25" y="50%25" text-anchor="middle" dy=".3em"%3ENo Image%3C/text%3E%3C/svg%3E';
                this.alt = 'Rasm yuklanmadi';
            });
        });
    }

    // ============================================
    // NETWORK STATUS
    // ============================================
    function initNetworkStatus() {
        window.addEventListener('online', () => {
            console.log('✅ Internet connection restored');
            showToast('Internet aloqasi qayta tiklandi', 'success');
        });

        window.addEventListener('offline', () => {
            console.warn('⚠️ Internet connection lost');
            showToast('Internet aloqasi uzildi', 'warning');
        });
    }

    // ============================================
    // DROPDOWN HANDLERS
    // ============================================
    function initDropdownHandlers() {
        document.querySelectorAll('.dropdown-menu [data-target]').forEach(item => {
            item.addEventListener('click', function() {
                const dropdown = this.closest('.dropdown');
                if (dropdown && window.bootstrap) {
                    const toggle = dropdown.querySelector('[data-bs-toggle="dropdown"]');
                    const bsDropdown = bootstrap.Dropdown.getInstance(toggle);
                    if (bsDropdown) bsDropdown.hide();
                }
            });
        });
    }

    // ============================================
    // MAIN INITIALIZATION
    // ============================================
    document.addEventListener('DOMContentLoaded', () => {
        console.log('🚀 ISFT Dashboard Initializing...');
        
        initSidebar();
        initNavigation();
        initTooltips();
        initAlerts();
        initCharts(currentRange);
        initSparklines();
        initRangeSwitch();
        initExportButtons();
        initFormValidation();
        initScrollToTop();
        initKeyboardShortcuts();
        initSearchFunctionality();
        initImageErrorHandling();
        initNetworkStatus();
        initDropdownHandlers();
        
        console.log('✅ ISFT Dashboard Ready!');
    });

    // ============================================
    // EXPOSE PUBLIC API
    // ============================================
    window.ISFT = {
        toast: showToast,
        goto: (id) => { 
            location.hash = encodeURIComponent(id); 
        },
        reloadCharts: () => {
            initCharts(currentRange);
            initSparklines();
        },
        exportPNG: (id) => {
            document.querySelector(`[data-target="${id}"].export-png`)?.click();
        },
        exportCSV: (id) => {
            document.querySelector(`[data-target="${id}"].export-csv`)?.click();
        }
    };

    window.ISFTDashboard = window.ISFT; // Alias

    console.log('✅ ISFT Dashboard API exposed globally');

    // ============================================
    // CONSOLE WELCOME
    // ============================================
    console.log('%c🎓 ISFT Samarqand Filiali', 'color: #ffd700; font-size: 24px; font-weight: bold;');
    console.log('%cAdmin Dashboard v3.0', 'color: #b91c2e; font-size: 16px;');
    console.log('%cPowered by Laravel + Bootstrap + Chart.js', 'color: #6b7280; font-size: 12px;');
    console.log('---');

    // Development helpers
    if (window.location.hostname === 'localhost' || window.location.hostname === '127.0.0.1') {
        console.log('%c🛠️ Development Mode Active', 'color: #22c55e; font-size: 14px; font-weight: bold;');
        
        window.dev = {
            showAllSections: () => {
                document.querySelectorAll('.section').forEach(s => s.classList.remove('d-none'));
            },
            hideAllSections: () => {
                document.querySelectorAll('.section').forEach(s => s.classList.add('d-none'));
            },
            clearStorage: () => {
                localStorage.clear();
                sessionStorage.clear();
                console.log('✅ Storage cleared');
            },
            reloadDashboard: () => {
                window.location.reload();
            }
        };
        
        console.log('💡 Dev helpers available: window.dev');
    }

})();