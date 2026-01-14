<!DOCTYPE html>
<html lang="id" class="h-full">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('title', 'Dashboard') - {{ config('app.name') }}</title>

    {{-- Preload critical resources --}}
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@300;400;500;600;700;800&display=swap"
        rel="stylesheet" media="print" onload="this.media='all'">
    <noscript>
        <link
            href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@300;400;500;600;700;800&display=swap"
            rel="stylesheet">
    </noscript>

    @vite(['resources/css/app.css'])

    {{-- Defer JS loading for better page load performance --}}
    @vite(['resources/js/app.js'])

    <script>
        // Check localStorage or system preference on load
        if (localStorage.theme === 'dark' || (!('theme' in localStorage) && '{{ auth()->user()->theme }}' === 'dark')) {
            document.documentElement.classList.add('dark')
        } else {
            document.documentElement.classList.remove('dark')
        }
    </script>

    <style>
        * {
            font-family: 'Plus Jakarta Sans', sans-serif;
        }

        :root {
            --primary: #0ea5e9;
            --primary-dark: #0284c7;
            --success: #10b981;
            --warning: #f59e0b;
            --danger: #ef4444;
            --bg-light: #f8fafc;
            --bg-dark: #0f172a;
            --card-light: #ffffff;
            --card-dark: #1e293b;
            --text-light: #1e293b;
            --text-dark: #f1f5f9;
            --border-light: #e2e8f0;
            --border-dark: #334155;

            /* Default to Light Theme */
            --bg: var(--bg-light);
            --card: var(--card-light);
            --text: var(--text-light);
            --border: var(--border-light);
        }

        .dark {
            --bg: var(--bg-dark);
            --card: var(--card-dark);
            --text: var(--text-dark);
            --border: var(--border-dark);
        }

        @keyframes fadeInUp {
            from {
                opacity: 0;
                transform: translateY(20px);
            }

            to {
                opacity: 1;
                transform: translateY(0);
            }
        }

        @keyframes slideInLeft {
            from {
                opacity: 0;
                transform: translateX(-20px);
            }

            to {
                opacity: 1;
                transform: translateX(0);
            }
        }

        .animate-fade-in-up {
            animation: fadeInUp 0.5s ease-out forwards;
        }

        .animate-slide-in-left {
            animation: slideInLeft 0.3s ease-out forwards;
        }

        .info-card {
            transition: all 0.3s cubic-bezier(0.4, 0, 0.2, 1);
        }

        .info-card:hover {
            transform: translateY(-4px);
            box-shadow: 0 20px 25px -5px rgba(0, 0, 0, 0.1), 0 10px 10px -5px rgba(0, 0, 0, 0.04);
        }

        .sidebar-item {
            transition: all 0.2s ease;
        }

        .sidebar-item:hover {
            background: rgba(14, 165, 233, 0.1);
        }

        .sidebar-item.active {
            background: linear-gradient(90deg, rgba(14, 165, 233, 0.2), transparent);
            border-left: 3px solid #0ea5e9;
        }

        .btn-primary {
            background: linear-gradient(135deg, #0ea5e9, #0284c7);
            transition: all 0.3s ease;
        }

        .btn-primary:hover {
            transform: translateY(-2px);
            box-shadow: 0 10px 20px -5px rgba(14, 165, 233, 0.4);
        }

        .toast {
            animation: slideInLeft 0.3s ease-out;
        }

        .table-row {
            transition: background 0.2s ease;
        }

        .table-row:hover {
            background: rgba(14, 165, 233, 0.05);
        }

        .scrollbar-thin::-webkit-scrollbar {
            width: 6px;
        }

        .scrollbar-thin::-webkit-scrollbar-track {
            background: transparent;
        }

        .scrollbar-thin::-webkit-scrollbar-thumb {
            background: #cbd5e1;
            border-radius: 3px;
        }

        .dark .scrollbar-thin::-webkit-scrollbar-thumb {
            background: #475569;
        }

        .chart-container {
            position: relative;
            height: 300px;
        }

        /* Flash message styling */
        .flash-message {
            max-width: 56rem; /* 896px */
            width: calc(100% - 2rem);
            margin: 0.25rem auto 1rem auto;
            padding: 0.5rem 0.75rem;
            border-radius: 12px;
            display: flex;
            align-items: center;
            gap: 0.75rem;
            box-shadow: 0 8px 20px rgba(2,6,23,0.08);
            font-size: 0.95rem;
            line-height: 1.2;
        }

        .flash-message .content {
            flex: 1 1 auto;
            display: flex;
            align-items: center;
            gap: 0.6rem;
        }

        .flash-close {
            background: transparent;
            border: none;
            color: rgba(255,255,255,0.95);
            font-size: 1.1rem;
            padding: 6px;
            border-radius: 8px;
            cursor: pointer;
            transition: transform 0.12s ease, opacity 0.12s ease;
            display: inline-flex;
            align-items: center;
            justify-content: center;
        }

        .flash-close:hover {
            transform: scale(1.06);
            opacity: 1;
        }

        .tab-btn {
            transition: all 0.2s ease;
        }

        .tab-btn.active {
            background: rgba(14, 165, 233, 0.1);
            color: #0ea5e9;
        }

        .tab-btn:not(.active):hover {
            background: rgba(100, 116, 139, 0.1);
        }

        .modal-backdrop {
            background: rgba(0, 0, 0, 0.5);
            backdrop-filter: blur(4px);
        }

        /* Optimize animations */
        * {
            -webkit-font-smoothing: antialiased;
            -moz-osx-font-smoothing: grayscale;
        }

        /* Will-change optimization for frequently animated elements */
        .sidebar-item,
        .info-card,
        .btn-primary,
        .table-row {
            will-change: transform;
        }
    </style>
</head>

<body class="h-full">
    <div id="app" class="h-full flex overflow-hidden" style="background: var(--bg);">

        {{-- Sidebar --}}
        @include('layouts.sidebar')

        {{-- Mobile Sidebar Overlay --}}
        <div id="sidebar-overlay" class="fixed inset-0 bg-black/50 z-20 hidden md:hidden" onclick="closeSidebar()">
        </div>

        {{-- Main Content --}}
        <main class="flex-1 h-full overflow-hidden flex flex-col">
            {{-- Header --}}
            @include('layouts.header')

            {{-- Page Content --}}
            <div class="flex-1 overflow-y-auto p-4 md:p-6 scrollbar-thin">
                {{-- Flash Messages --}}
                @if(session('success'))
                    <div class="mb-4 p-4 rounded-xl animate-fade-in-up flash-message" data-autohide="5000"
                        style="background: #10B981; border: 1px solid #059669;">
                        <div class="content">
                            <svg class="w-5 h-5 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7" />
                            </svg>
                            <p class="text-white font-medium">{{ session('success') }}</p>
                        </div>
                        <button class="flash-close" aria-label="Tutup pesan">&times;</button>
                    </div>
                @endif

                @if(session('error'))
                    <div class="mb-4 p-4 rounded-xl animate-fade-in-up flash-message" data-autohide="7000"
                        style="background: #EF4444; border: 1px solid #DC2626;">
                        <div class="content">
                            <svg class="w-5 h-5 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                    d="M6 18L18 6M6 6l12 12" />
                            </svg>
                            <p class="text-white font-medium">{{ session('error') }}</p>
                        </div>
                        <button class="flash-close" aria-label="Tutup pesan">&times;</button>
                    </div>
                @endif

                @if($errors->any())
                    <div class="mb-4 p-4 rounded-xl animate-fade-in-up flash-message" data-autohide="8000"
                        style="background: #EF4444; border: 1px solid #DC2626;">
                        <div class="content">
                            <ul class="list-disc list-inside text-white font-medium">
                                @foreach($errors->all() as $error)
                                    <li>{{ $error }}</li>
                                @endforeach
                            </ul>
                        </div>
                        <button class="flash-close" aria-label="Tutup pesan">&times;</button>
                    </div>
                @endif

                @yield('content')
            </div>
        </main>
    </div>

    {{-- Toast Container --}}
    <div id="toast-container" class="fixed top-4 right-4 z-50"></div>

    <script>
        // Toggle Sidebar for Mobile
        function toggleSidebar() {
            const sidebar = document.getElementById('sidebar');
            const overlay = document.getElementById('sidebar-overlay');
            sidebar.classList.toggle('-translate-x-full');
            overlay.classList.toggle('hidden');
            // Persist state for desktop and mobile
            const isOpen = !sidebar.classList.contains('-translate-x-full');
            try { localStorage.setItem('sidebarOpen', isOpen ? '1' : '0'); } catch (e) { }
        }

        function closeSidebar() {
            const sidebar = document.getElementById('sidebar');
            const overlay = document.getElementById('sidebar-overlay');
            sidebar.classList.add('-translate-x-full');
            overlay.classList.add('hidden');
            try { localStorage.setItem('sidebarOpen', '0'); } catch (e) { }
        }

        // Save sidebar scroll position before page unload
        let sidebarNav = null;

        function saveSidebarScroll() {
            if (sidebarNav) {
                try {
                    localStorage.setItem('sidebarScrollPos', sidebarNav.scrollTop);
                } catch (e) { }
            }
        }

        function restoreSidebarScroll() {
            if (sidebarNav) {
                try {
                    const scrollPos = localStorage.getItem('sidebarScrollPos');
                    if (scrollPos !== null) {
                        sidebarNav.scrollTop = parseInt(scrollPos);
                    }
                } catch (e) { }
            }
        }

        // Restore sidebar state on load (respect mobile overlay visibility)
        document.addEventListener('DOMContentLoaded', function () {
            // Get sidebar navigation element
            sidebarNav = document.querySelector('#sidebar nav');

            // Restore scroll position
            restoreSidebarScroll();

            // Save scroll position on any scroll
            if (sidebarNav) {
                sidebarNav.addEventListener('scroll', saveSidebarScroll);
            }

            // Save scroll position before navigation
            document.querySelectorAll('#sidebar a').forEach(link => {
                link.addEventListener('click', saveSidebarScroll);
            });

            // Save scroll position on form submit
            document.querySelectorAll('form').forEach(form => {
                form.addEventListener('submit', saveSidebarScroll);
            });

            // Restore sidebar open/close state
            try {
                const val = localStorage.getItem('sidebarOpen');
                const sidebar = document.getElementById('sidebar');
                const overlay = document.getElementById('sidebar-overlay');
                if (val !== null && sidebar) {
                    if (val === '1') {
                        sidebar.classList.remove('-translate-x-full');
                        // Show overlay only on small screens
                        if (overlay) {
                            if (window.innerWidth < 768) overlay.classList.remove('hidden');
                            else overlay.classList.add('hidden');
                        }
                    } else {
                        sidebar.classList.add('-translate-x-full');
                        if (overlay) overlay.classList.add('hidden');
                    }
                }
            } catch (e) { }
        });

        // Save scroll position before page unload
        window.addEventListener('beforeunload', saveSidebarScroll);

        // Dark Mode Toggle
        // Dark Mode Toggle
        function toggleDarkMode() {
            const html = document.documentElement;
            const body = document.body;
            const sunIcon = document.getElementById('sun-icon');
            const moonIcon = document.getElementById('moon-icon');

            if (html.classList.contains('dark')) {
                html.classList.remove('dark');
                body.classList.remove('dark');
                body.classList.add('light'); // Ensure app.css variables work
                localStorage.theme = 'light';
                sunIcon.classList.add('hidden');
                moonIcon.classList.remove('hidden');
            } else {
                html.classList.add('dark');
                body.classList.remove('light');
                body.classList.add('dark'); // Ensure app.css variables work
                localStorage.theme = 'dark';
                sunIcon.classList.remove('hidden');
                moonIcon.classList.add('hidden');
            }

            // Save to server
            fetch('{{ route('settings.theme') }}', {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/json',
                    'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content
                }
            }).catch(e => console.error('Failed to sync theme:', e));
        }

        // Modal Functions
        function openModal(modalId) {
            const modal = document.getElementById(modalId);
            if (modal) {
                modal.classList.remove('hidden');
                document.body.style.overflow = 'hidden';
            }
        }

        function closeModal(modalId) {
            const modal = document.getElementById(modalId);
            if (modal) {
                modal.classList.add('hidden');
                document.body.style.overflow = 'auto';
            }
        }

        // Close modal on backdrop click
        document.addEventListener('click', function (e) {
            if (e.target.classList.contains('modal-backdrop')) {
                e.target.classList.add('hidden');
                document.body.style.overflow = 'auto';
            }
        });

        // Period Dropdown Functions
        function togglePeriodDropdown() {
            const dropdown = document.getElementById('period-dropdown');
            if (dropdown) {
                dropdown.classList.toggle('hidden');
            }
        }

        // Close dropdown when clicking outside
        document.addEventListener('click', function (e) {
            const dropdown = document.getElementById('period-dropdown');
            const button = e.target.closest('[onclick="togglePeriodDropdown()"]');

            if (dropdown && !dropdown.contains(e.target) && !button) {
                dropdown.classList.add('hidden');
            }
        });

        function changePeriod(period, label) {
            // Close dropdown
            document.getElementById('period-dropdown').classList.add('hidden');

            // Reload page with new period parameter for full data refresh
            const url = new URL(window.location.href);
            url.searchParams.set('period', period);
            window.location.href = url.toString();
        }

        // Auto-dismiss flash messages with a smooth fade/slide
        function initFlashAutoDismiss() {
            document.querySelectorAll('.flash-message').forEach(el => {
                const timeout = parseInt(el.dataset.autohide) || 5000;

                // Close button handler
                const closeBtn = el.querySelector('.flash-close');
                if (closeBtn) {
                    closeBtn.addEventListener('click', () => {
                        el.style.transition = 'opacity 0.25s ease, transform 0.25s ease';
                        el.style.opacity = '0';
                        el.style.transform = 'translateY(-6px)';
                        setTimeout(() => {
                            if (el && el.parentNode) el.parentNode.removeChild(el);
                        }, 300);
                    });
                }

                // Auto-dismiss
                setTimeout(() => {
                    el.style.transition = 'opacity 0.45s ease, transform 0.45s ease';
                    el.style.opacity = '0';
                    el.style.transform = 'translateY(-8px)';
                    setTimeout(() => {
                        if (el && el.parentNode) el.parentNode.removeChild(el);
                    }, 500);
                }, timeout);
            });
        }

        if (document.readyState === 'loading') {
            document.addEventListener('DOMContentLoaded', initFlashAutoDismiss);
        } else {
            initFlashAutoDismiss();
        }
    </script>

    @stack('scripts')
</body>

</html>