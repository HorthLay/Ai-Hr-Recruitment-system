<!DOCTYPE html>
<html class="light" lang="en">

<head>
    <meta charset="utf-8">
    <meta content="width=device-width, initial-scale=1.0" name="viewport">
    <title>@yield('title', 'RecruitAI Dashboard')</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    <script src="https://cdn.tailwindcss.com?plugins=forms,container-queries"></script>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700;800;900&display=swap"
        rel="stylesheet">
    <link
        href="https://fonts.googleapis.com/css2?family=Material+Symbols+Outlined:wght,FILL@100..700,0..1&display=swap"
        rel="stylesheet">
    @livewireStyles
    <!-- Tailwind Theme Config -->
    <script id="tailwind-config">
        tailwind.config = {
            darkMode: "class",
            theme: {
                extend: {
                    "colors": {
                        "secondary-container": "#d0e1fb",
                        "on-secondary": "#ffffff",
                        "secondary-fixed-dim": "#b7c8e1",
                        "tertiary-fixed": "#dbe4ea",
                        "primary": "#006193",
                        "inverse-surface": "#283044",
                        "on-tertiary-fixed": "#141d21",
                        "on-primary-fixed-variant": "#004b73",
                        "on-secondary-container": "#54647a",
                        "inverse-on-surface": "#eef0ff",
                        "on-error-container": "#93000a",
                        "primary-fixed": "#cce5ff",
                        "surface-container-lowest": "#ffffff",
                        "outline": "#6f7881",
                        "on-primary-container": "#fdfcff",
                        "on-secondary-fixed": "#0b1c30",
                        "on-error": "#ffffff",
                        "error": "#ba1a1a",
                        "surface-container-low": "#f2f3ff",
                        "on-tertiary-fixed-variant": "#3f484d",
                        "primary-container": "#007bb9",
                        "secondary-fixed": "#d3e4fe",
                        "surface-dim": "#d2d9f4",
                        "on-primary": "#ffffff",
                        "surface-container-highest": "#dae2fd",
                        "on-tertiary": "#ffffff",
                        "secondary": "#505f76",
                        "surface-container": "#eaedff",
                        "on-secondary-fixed-variant": "#38485d",
                        "tertiary": "#545d62",
                        "on-background": "#131b2e",
                        "on-surface": "#131b2e",
                        "on-primary-fixed": "#001d31",
                        "background": "#faf8ff",
                        "on-surface-variant": "#3f4850",
                        "surface": "#faf8ff",
                        "on-tertiary-container": "#fbfdff",
                        "tertiary-fixed-dim": "#bfc8ce",
                        "outline-variant": "#bfc7d2",
                        "surface-container-high": "#e2e7ff",
                        "surface-tint": "#006497",
                        "tertiary-container": "#6d767b",
                        "error-container": "#ffdad6",
                        "primary-fixed-dim": "#92ccff",
                        "inverse-primary": "#92ccff",
                        "surface-bright": "#faf8ff",
                        "surface-variant": "#dae2fd"
                    },
                    "borderRadius": {
                        "DEFAULT": "0.25rem",
                        "lg": "0.5rem",
                        "xl": "0.75rem",
                        "full": "9999px"
                    },
                    "spacing": {
                        "margin-page": "32px",
                        "stack-md": "16px",
                        "container-max": "1440px",
                        "gutter": "24px",
                        "stack-sm": "8px",
                        "sidebar-width": "260px",
                        "stack-lg": "24px"
                    },
                    "fontFamily": {
                        "body-lg": ["Inter"],
                        "label-sm": ["Inter"],
                        "headline-lg-mobile": ["Inter"],
                        "headline-xl": ["Inter"],
                        "headline-md": ["Inter"],
                        "body-md": ["Inter"],
                        "headline-lg": ["Inter"],
                        "label-md": ["Inter"]
                    },
                    "fontSize": {
                        "body-lg": ["16px", { "lineHeight": "24px", "fontWeight": "400" }],
                        "label-sm": ["11px", { "lineHeight": "14px", "fontWeight": "500" }],
                        "headline-lg-mobile": ["24px", { "lineHeight": "32px", "fontWeight": "600" }],
                        "headline-xl": ["40px", { "lineHeight": "48px", "letterSpacing": "-0.02em", "fontWeight": "700" }],
                        "headline-md": ["20px", { "lineHeight": "28px", "fontWeight": "600" }],
                        "body-md": ["14px", { "lineHeight": "20px", "fontWeight": "400" }],
                        "headline-lg": ["32px", { "lineHeight": "40px", "letterSpacing": "-0.02em", "fontWeight": "600" }],
                        "label-md": ["12px", { "lineHeight": "16px", "letterSpacing": "0.05em", "fontWeight": "600" }]
                    }
                },
            },
        }
    </script>
    <style>
        body {
            font-family: 'Inter', sans-serif;
            background-color: #F8FAFC;
        }

        .material-symbols-outlined {
            font-variation-settings: 'FILL' 0, 'wght' 400, 'GRAD' 0, 'opsz' 24;
        }

        .custom-scrollbar::-webkit-scrollbar {
            width: 6px;
        }

        .custom-scrollbar::-webkit-scrollbar-track {
            background: transparent;
        }

        .custom-scrollbar::-webkit-scrollbar-thumb {
            background: #E2E8F0;
            border-radius: 10px;
        }

        .chart-bar {
            transform-origin: bottom;
            animation: growUp 1s ease-out forwards;
        }

        @keyframes growUp {
            from { transform: scaleY(0); }
            to { transform: scaleY(1); }
        }
    </style>
</head>

<body class="bg-background text-on-surface md:overflow-hidden">
    <!-- SideNavBar Anchor -->
    <aside id="sidebar"
        class="h-screen w-sidebar-width fixed left-0 top-0 bg-surface dark:bg-surface flex flex-col p-stack-md border-r border-outline-variant dark:border-outline shadow-sm z-50 transition-transform duration-300 -translate-x-full md:translate-x-0">
        <div class="mb-10 flex items-center justify-between">
            <span class="font-headline-md text-headline-md font-black text-primary">RecruitAI</span>
            <button id="close-sidebar-btn" class="md:hidden text-on-surface-variant p-1 rounded hover:bg-surface-container">
                <span class="material-symbols-outlined">close</span>
            </button>
        </div>
        <div
            class="flex items-center gap-3 p-3 mb-8 rounded-xl bg-surface-container-low border border-outline-variant/30">
            <img class="w-10 h-10 rounded-full object-cover border border-outline-variant"
                alt="Profile photo"
                src="{{ auth()->user()->photo ? asset('storage/' . auth()->user()->photo) : 'https://ui-avatars.com/api/?name=' . urlencode(auth()->user()->name) . '&background=006193&color=fff' }}">
            <div class="flex flex-col">
                <span class="font-label-md text-label-md font-bold text-on-surface">{{ auth()->user()->name }}</span>
                <span class="text-[10px] text-on-surface-variant">{{ auth()->user()->role->name ?? 'User' }}</span>
            </div>
        </div>
        
        <nav class="flex-1 space-y-1 overflow-y-auto custom-scrollbar pr-2">
            @php
                $icons = [
                    'dashboard' => 'dashboard',
                    'reports' => 'bar_chart',
                    'users' => 'group',
                    'settings' => 'settings_accessibility',
                    'role-management' => 'admin_panel_settings',
                    'documents' => 'folder',
                    'pipeline' => 'analytics',
                    'candidates' => 'group',
                    'ai-insights' => 'psychology',
                    'upload-resume' => 'work_history',
                ];
                $currentRouteName = Route::currentRouteName();
            @endphp

            @foreach(auth()->user()->accessibleTabs() as $tab)
                @php
                    $icon = $icons[$tab->slug] ?? 'radio_button_unchecked';
                    $isActive = $currentRouteName === $tab->route;
                    $href = Route::has($tab->route) ? route($tab->route) : '#';
                    
                    $activeClass = $isActive 
                        ? 'bg-secondary-container text-on-secondary-container font-bold' 
                        : 'text-on-surface-variant hover:bg-surface-container-high';
                    
                    $iconFill = $isActive ? "'FILL' 1" : "'FILL' 0";
                @endphp
                <a class="flex items-center gap-3 px-4 py-3 {{ $activeClass }} rounded-lg transition-all duration-200 ease-in-out"
                    href="{{ $href }}">
                    <span class="material-symbols-outlined" style="font-variation-settings: {{ $iconFill }};">{{ $icon }}</span>
                    <span class="font-label-md text-label-md">{{ $tab->name }}</span>
                </a>
            @endforeach
        </nav>
        
        <div class="mt-auto pt-stack-md border-t border-outline-variant space-y-1">
            <button
                class="w-full flex items-center justify-center gap-2 py-3 px-4 bg-primary text-white rounded-lg font-bold mb-4 shadow-sm active:scale-95 transition-transform">
                <span class="material-symbols-outlined text-[18px]">add</span>
                <span class="font-label-md text-label-md">Create New Job</span>
            </button>
            <a class="flex items-center gap-3 px-4 py-2 text-on-surface-variant hover:bg-surface-container-high rounded-lg transition-all"
                href="#">
                <span class="material-symbols-outlined">help</span>
                <span class="font-label-md text-label-md">Support</span>
            </a>
            <form action="{{ route('logout') }}" method="POST" class="inline w-full">
                @csrf
                <button type="submit" class="w-full flex items-center gap-3 px-4 py-2 text-error hover:bg-error-container rounded-lg transition-all">
                    <span class="material-symbols-outlined">logout</span>
                    <span class="font-label-md text-label-md">Log Out</span>
                </button>
            </form>
        </div>
    </aside>

    <!-- Main Content Canvas -->
    <main class="ml-0 md:ml-[260px] min-h-screen transition-all duration-300">
        <!-- Header / Top Bar Area -->
        <header
            class="h-20 px-margin-page flex justify-between items-center bg-background/80 backdrop-blur-md sticky top-0 z-40 border-b border-outline-variant/30">
            <div class="flex items-center gap-4">
                <button id="mobile-menu-btn" class="md:hidden p-2 text-on-surface-variant hover:bg-surface-container rounded-lg flex items-center justify-center">
                    <span class="material-symbols-outlined">menu</span>
                </button>
                <div>
                    <h1 class="font-headline-md text-headline-md text-on-surface">@yield('page_title', 'Dashboard')</h1>
                    <p class="font-body-md text-body-md text-on-surface-variant hidden sm:block">@yield('page_description', 'Overview and metrics')</p>
                </div>
            </div>
            <div class="flex items-center gap-4 relative">
                @yield('header_actions')
                
                <!-- Notification Dropdown Container -->
                <livewire:notification-bell />
            </div>
        </header>

        <!-- Dynamic Content Area -->
        <div class="p-margin-page max-h-[calc(100vh-80px)] overflow-y-auto custom-scrollbar">
            
            @if(session('success'))
                <div class="mb-6 bg-green-50 border-l-4 border-green-500 p-4 rounded-lg shadow-sm">
                    <div class="flex items-center">
                        <span class="material-symbols-outlined text-green-500 mr-3">check_circle</span>
                        <p class="text-green-700 font-medium">{{ session('success') }}</p>
                    </div>
                </div>
            @endif

            @yield('content')
            
            <div class="mt-12 text-center pb-8">
                <p class="text-xs text-on-surface-variant">AI Insights generated by RecruitAI neural engine v4.2</p>
            </div>
        </div>
    </main>

    <script>
        const sidebar = document.getElementById('sidebar');
        const mobileMenuBtn = document.getElementById('mobile-menu-btn');
        let isSidebarOpen = false;

        function toggleSidebar() {
            isSidebarOpen = !isSidebarOpen;
            if (isSidebarOpen) {
                sidebar.classList.remove('-translate-x-full');
            } else {
                sidebar.classList.add('-translate-x-full');
            }
        }

        if (mobileMenuBtn) {
            mobileMenuBtn.addEventListener('click', toggleSidebar);
        }
        
        const closeSidebarBtn = document.getElementById('close-sidebar-btn');
        if (closeSidebarBtn) {
            closeSidebarBtn.addEventListener('click', toggleSidebar);
        }
    </script>

    <!-- Global Toast Notification Container -->
    <div id="toast-container" class="fixed top-24 right-4 z-50 flex flex-col gap-2"></div>
    
    <!-- Sound effect audio element -->
    <audio id="notification-sound" src="https://cdn.freesound.org/previews/415/415082_5121236-lq.mp3" preload="auto"></audio>

    <!-- Notification Detail Modal -->
    <div id="notification-modal" class="fixed inset-0 z-[100] hidden flex items-center justify-center bg-black/50 backdrop-blur-sm transition-opacity opacity-0">
        <div class="bg-surface rounded-2xl shadow-xl w-full max-w-md mx-4 transform scale-95 transition-transform duration-300">
            <div class="flex justify-between items-center px-6 py-4 border-b border-outline-variant">
                <div class="flex items-center gap-2 text-primary">
                    <span class="material-symbols-outlined">notifications_active</span>
                    <h2 class="font-headline-sm text-on-surface">Notification Detail</h2>
                </div>
                <button id="close-notification-modal" class="text-on-surface-variant hover:text-on-surface p-1 rounded-full hover:bg-surface-container transition-colors focus:outline-none">
                    <span class="material-symbols-outlined">close</span>
                </button>
            </div>
            <div class="px-6 py-6">
                <p id="notification-modal-message" class="text-body-lg text-on-surface whitespace-pre-wrap"></p>
                <div class="mt-4 pt-4 border-t border-outline-variant/50">
                    <p id="notification-modal-time" class="text-sm text-on-surface-variant"></p>
                </div>
            </div>
            <div class="px-6 py-4 bg-surface-container-lowest rounded-b-2xl border-t border-outline-variant text-right">
                <button id="close-notification-modal-btn" class="px-4 py-2 bg-primary text-on-primary rounded-lg font-medium hover:bg-primary/90 transition-colors">
                    Close
                </button>
            </div>
        </div>
    </div>

    <meta name="user-id" content="{{ auth()->id() }}">
    <meta name="csrf-token" content="{{ csrf_token() }}">

    <script>
        document.addEventListener('DOMContentLoaded', () => {
            const btn = document.getElementById('notification-btn');
            const menu = document.getElementById('notification-menu');
            const badge = document.getElementById('notification-badge');
            
            // Modal Elements
            const modal = document.getElementById('notification-modal');
            const modalInner = modal.querySelector('div.bg-surface');
            const closeBtn = document.getElementById('close-notification-modal');
            const closeBtnAlt = document.getElementById('close-notification-modal-btn');
            const modalMessage = document.getElementById('notification-modal-message');
            const modalTime = document.getElementById('notification-modal-time');

            function openModal(message, time) {
                modalMessage.innerText = message;
                modalTime.innerText = time;
                modal.classList.remove('hidden');
                // trigger animation
                requestAnimationFrame(() => {
                    modal.classList.remove('opacity-0');
                    modalInner.classList.remove('scale-95');
                });
            }

            function closeModal() {
                modal.classList.add('opacity-0');
                modalInner.classList.add('scale-95');
                setTimeout(() => {
                    modal.classList.add('hidden');
                }, 300);
            }

            if (closeBtn) closeBtn.addEventListener('click', closeModal);
            if (closeBtnAlt) closeBtnAlt.addEventListener('click', closeModal);
            if (modal) {
                modal.addEventListener('click', (e) => {
                    if (e.target === modal) closeModal();
                });
            }

            // Expose openModal globally so echo.js can use it
            window.openNotificationModal = openModal;
            
            // Legacy Vanilla JS toggle for notifications has been replaced by Livewire/AlpineJS

            // Mark as read click
            const notificationItems = document.querySelectorAll('.notification-item');
            notificationItems.forEach(item => {
                item.addEventListener('click', function() {
                    const id = this.getAttribute('data-id');
                    const isRead = this.getAttribute('data-read') === 'true';
                    const msgText = this.querySelector('p').innerText;
                    const timeText = this.querySelector('span.text-xs').innerText;
                    
                    // Open modal
                    openModal(msgText, timeText);
                    
                    if (!isRead) {
                        fetch(`/notifications/${id}/mark-as-read`, {
                            method: 'POST',
                            headers: {
                                'Content-Type': 'application/json',
                                'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content')
                            }
                        }).then(res => res.json()).then(data => {
                            if (data.success) {
                                this.setAttribute('data-read', 'true');
                                this.classList.remove('bg-primary/5');
                                
                                const icon = this.querySelector('.material-symbols-outlined');
                                if (icon) icon.classList.remove('filled');
                                
                                const text = this.querySelector('p');
                                if (text) text.classList.remove('font-semibold');
                                
                                const dot = this.querySelector('.notification-dot');
                                if (dot) dot.remove();

                                // Update badge
                                if (badge) {
                                    let count = parseInt(badge.innerText.replace('+', ''));
                                    if (count > 0) {
                                        count--;
                                        if (count === 0) {
                                            badge.classList.add('hidden');
                                        } else {
                                            badge.innerText = count;
                                        }
                                    }
                                }
                            }
                        });
                    }
                });
            });
        });
    </script>
    @livewireScripts
</body>

</html>
