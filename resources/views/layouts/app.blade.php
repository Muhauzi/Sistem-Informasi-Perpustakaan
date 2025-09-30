<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">

    <title>{{ config('app.name', 'Laravel') }}@isset($title) | {{ $title }} @endisset</title>
    @stack('head')

    <!-- Fonts -->
    <link rel="preconnect" href="https://fonts.bunny.net">
    <link href="https://fonts.bunny.net/css?family=figtree:400,500,600&display=swap" rel="stylesheet" />

    <!-- Scripts -->
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>

<body class="font-sans antialiased">
    <div class="min-h-screen flex flex-col bg-gray-100 dark:bg-gray-900 dark:text-gray-100 transition-colors">
        <!-- Dark mode bootstrap (executes ASAP) -->
        <script>
            (function() {
                const k = 'theme';
                const root = document.documentElement;

                function apply(t) {
                    if (t === 'dark') root.classList.add('dark');
                    else root.classList.remove('dark');
                }
                let saved = localStorage.getItem(k);
                if (!saved)
                    saved = window.matchMedia('(prefers-color-scheme: dark)').matches ? 'dark' : 'light';
                apply(saved);
                document.addEventListener('DOMContentLoaded', () => {
                    const btn = document.getElementById('themeToggle');
                    btn && btn.addEventListener('click', () => {
                        saved = saved === 'dark' ? 'light' : 'dark';
                        localStorage.setItem(k, saved);
                        apply(saved);
                    });
                });
            })();
        </script>

        <!-- Top Navbar -->
        <nav class="h-14 flex items-center justify-between bg-white dark:bg-gray-800 border-b border-gray-200 dark:border-gray-700 px-4">
            <div class="flex items-center space-x-3">
                <button id="sidebarToggle" class="md:hidden inline-flex items-center p-2 rounded hover:bg-gray-100 dark:hover:bg-gray-700 focus:outline-none focus:ring">
                    <svg class="w-6 h-6" fill="none" stroke="currentColor" stroke-width="2"
                        viewBox="0 0 24 24" stroke-linecap="round" stroke-linejoin="round">
                        <path d="M4 6h16M4 12h16M4 18h16" />
                    </svg>
                </button>
                <span class="font-semibold text-lg text-gray-800 dark:text-gray-100">{{ config('app.name') }}</span>
            </div>
            <div class="flex items-center space-x-3">
                <button id="themeToggle" class="inline-flex items-center p-2 rounded hover:bg-gray-100 dark:hover:bg-gray-700 focus:outline-none focus:ring transition-colors">
                    <svg class="w-5 h-5 dark:hidden" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"
                        stroke-linecap="round" stroke-linejoin="round">
                        <path d="M12 3v2m0 14v2m9-9h-2M5 12H3m15.364 6.364-1.414-1.414M8.05 8.05 6.636 6.636m0 10.728 1.414-1.414M17.95 8.05l1.414-1.414" />
                        <circle cx="12" cy="12" r="5" />
                    </svg>
                    <svg class="w-5 h-5 hidden dark:block" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"
                        stroke-linecap="round" stroke-linejoin="round">
                        <path d="M21 12.79A9 9 0 0 1 11.21 3 7 7 0 1 0 21 12.79Z" />
                    </svg>
                    <span class="sr-only">Toggle theme</span>
                </button>
                @auth
                <span class="text-sm text-gray-600 dark:text-gray-300">{{ auth()->user()->name }}</span>
                <form method="POST" action="{{ route('logout') }}">
                    @csrf
                    <button class="text-sm text-red-600 dark:text-red-400 hover:underline">Logout</button>
                </form>
                @endauth
            </div>
        </nav>

        <div class="flex flex-1 overflow-hidden">
            <!-- Sidebar -->
            <aside id="sidebar"
                class="absolute md:static top-14 md:top-0 left-0 h-[calc(100vh-3.5rem)] md:h-screen w-64 bg-white dark:bg-gray-800 border-r border-gray-200 dark:border-gray-700 overflow-y-auto transform md:transform-none transition-transform duration-200 ease-in-out -translate-x-full md:translate-x-0 z-40">
                <div class="p-4">
                    <h2 class="text-xs font-semibold text-gray-500 dark:text-gray-400 uppercase tracking-wider mb-4">Navigation</h2>
                    <nav class="space-y-1 text-sm">
                        <a href="#"
                            class="flex items-center px-3 py-2 rounded hover:bg-gray-100 dark:hover:bg-gray-700 text-gray-700 dark:text-gray-200">
                            <svg class="w-5 h-5 mr-3 text-gray-400" fill="none" stroke="currentColor" stroke-width="2"
                                viewBox="0 0 24 24" stroke-linecap="round" stroke-linejoin="round">
                                <path d="M3 12l9-9 9 9" />
                                <path d="M9 21V9h6v12" />
                            </svg>
                            <span>Dashboard</span>
                        </a>
                        <a href="#"
                            class="flex items-center px-3 py-2 rounded hover:bg-gray-100 dark:hover:bg-gray-700 text-gray-700 dark:text-gray-200">
                            <svg class="w-5 h-5 mr-3 text-gray-400" fill="none" stroke="currentColor" stroke-width="2"
                                viewBox="0 0 24 24" stroke-linecap="round" stroke-linejoin="round">
                                <path d="M4 19h16M4 5h16M8 5v14M16 5v14" />
                            </svg>
                            <span>Books</span>
                        </a>
                        <a href="#"
                            class="flex items-center px-3 py-2 rounded hover:bg-gray-100 dark:hover:bg-gray-700 text-gray-700 dark:text-gray-200">
                            <svg class="w-5 h-5 mr-3 text-gray-400" fill="none" stroke="currentColor" stroke-width="2"
                                viewBox="0 0 24 24" stroke-linecap="round" stroke-linejoin="round">
                                <path d="M17 21v-2a4 4 0 0 0-4-4H7a4 4 0 0 0-4 4v2" />
                                <circle cx="9" cy="7" r="4" />
                                <path d="M23 21v-2a4 4 0 0 0-3-3.87" />
                                <path d="M16 3.13a4 4 0 0 1 0 7.75" />
                            </svg>
                            <span>Members</span>
                        </a>
                        <a href="#"
                            class="flex items-center px-3 py-2 rounded hover:bg-gray-100 dark:hover:bg-gray-700 text-gray-700 dark:text-gray-200">
                            <svg class="w-5 h-5 mr-3 text-gray-400" fill="none" stroke="currentColor" stroke-width="2"
                                viewBox="0 0 24 24" stroke-linecap="round" stroke-linejoin="round">
                                <rect x="8" y="2" width="8" height="4" rx="1" />
                                <path d="M6 6h12v14a2 2 0 0 1-2 2H8a2 2 0 0 1-2-2V6Z" />
                                <path d="M10 10h4" />
                                <path d="M10 14h4" />
                            </svg>
                            <span>Loans</span>
                        </a>
                        <a href="#"
                            class="flex items-center px-3 py-2 rounded hover:bg-gray-100 dark:hover:bg-gray-700 text-gray-700 dark:text-gray-200">
                            <svg class="w-5 h-5 mr-3 text-gray-400" fill="none" stroke="currentColor" stroke-width="2"
                                viewBox="0 0 24 24" stroke-linecap="round" stroke-linejoin="round">
                                <path d="M3 3v18h18" />
                                <path d="M7 13l3-3 4 4 5-8" />
                            </svg>
                            <span>Reports</span>
                        </a>
                    </nav>

                    <h2 class="mt-8 text-xs font-semibold text-gray-500 dark:text-gray-400 uppercase tracking-wider mb-4">System</h2>
                    <nav class="space-y-1 text-sm">
                        <a href="#"
                            class="flex items-center px-3 py-2 rounded hover:bg-gray-100 dark:hover:bg-gray-700 text-gray-700 dark:text-gray-200">
                            <svg class="w-5 h-5 mr-3 text-gray-400" fill="none" stroke="currentColor" stroke-width="2"
                                viewBox="0 0 24 24" stroke-linecap="round" stroke-linejoin="round">
                                <circle cx="12" cy="12" r="3" />
                                <path d="M19.4 15a1.65 1.65 0 0 0 .33 1.82l.06.06a2 2 0 0 1-2.83 2.83l-.06-.06a1.65 1.65 0 0 0-1.82-.33 1.65 1.65 0 0 0-1 1.51V21a2 2 0 0 1-4 0v-.09a1.65 1.65 0 0 0-1-1.51 1.65 1.65 0 0 0-1.82.33l-.06.06a2 2 0 1 1-2.83-2.83l.06-.06a1.65 1.65 0 0 0 .33-1.82 1.65 1.65 0 0 0-1.51-1H3a2 2 0 0 1 0-4h.09c.7 0 1.31-.4 1.51-1a1.65 1.65 0 0 0-.33-1.82l-.06-.06a2 2 0 1 1 2.83-2.83l.06.06c.46.46 1.12.61 1.82.33H9a1.65 1.65 0 0 0 1-1.51V3a2 2 0 0 1 4 0v.09c0 .7.4 1.31 1 1.51.7.28 1.36.13 1.82-.33l.06-.06a2 2 0 1 1 2.83 2.83l-.06.06a1.65 1.65 0 0 0-.33 1.82V9c0 .7.81 1 1.51 1H21a2 2 0 0 1 0 4h-.09c-.7 0-1.31.4-1.51 1Z" />
                            </svg>
                            <span>Settings</span>
                        </a>
                        <a href="#"
                            class="flex items-center px-3 py-2 rounded hover:bg-gray-100 dark:hover:bg-gray-700 text-gray-700 dark:text-gray-200">
                            <svg class="w-5 h-5 mr-3 text-gray-400" fill="none" stroke="currentColor" stroke-width="2"
                                viewBox="0 0 24 24" stroke-linecap="round" stroke-linejoin="round">
                                <path d="M17 21v-2a4 4 0 0 0-4-4H7a4 4 0 0 0-4 4v2" />
                                <circle cx="9" cy="7" r="4" />
                                <path d="M23 21v-2a4 4 0 0 0-3-3.87" />
                                <path d="M16 3.13a4 4 0 0 1 0 7.75" />
                            </svg>
                            <span>Users</span>
                        </a>
                    </nav>
                </div>
            </aside>

            <!-- Main Content -->
            <main class="flex-1 overflow-y-auto bg-gray-50 dark:bg-gray-900">
                <div class="p-6">
                    {{ $slot }}
                </div>
            </main>
        </div>
    </div>

    <script>
        document.getElementById('sidebarToggle')?.addEventListener('click', () => {
            const el = document.getElementById('sidebar');
            el.classList.toggle('-translate-x-full');
        });
    </script>
    <script>
        function searchTable() {
            const input = document.getElementById('table-search');
            const filter = input.value.toLowerCase();
            const tbody = document.querySelector('tbody');
            const rows = tbody.getElementsByTagName('tr');

            for (let i = 0; i < rows.length; i++) {
                const cells = rows[i].getElementsByTagName('td');
                const titleCell = rows[i].getElementsByTagName('th')[0];
                let txtValue = '';

                if (titleCell) {
                    txtValue += titleCell.textContent || titleCell.innerText;
                }

                for (let j = 0; j < cells.length - 1; j++) {
                    txtValue += ' ' + (cells[j].textContent || cells[j].innerText);
                }

                if (txtValue.toLowerCase().indexOf(filter) > -1) {
                    rows[i].style.display = '';
                } else {
                    rows[i].style.display = 'none';
                }
            }
        }
    </script>
</body>

</html>