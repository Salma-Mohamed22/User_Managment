<!DOCTYPE html>
<html lang="en" dir="ltr" data-theme="auto">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>User Management</title>
    <script src="https://cdn.tailwindcss.com"></script>

</head>
<body>
    <nav class="bg-white dark:bg-gray-800 shadow-lg transition-colors duration-300 fade-in">
        <div class="max-w-7xl mx-auto px-4">
            <div class="flex justify-between items-center h-16 gap-2">
                <!-- Mobile toggle -->
                <div class="flex items-center md:hidden">
                    <button id="mobileMenuButton" class="text-gray-700 dark:text-gray-300 hover:text-blue-600 dark:hover:text-blue-400 p-2 pt-3 rounded-md">
                        <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 12h16M4 18h16"></path>
                        </svg>
                    </button>
                </div>

                <!-- Logo and Project Name -->
                <div class="flex items-center space-x-2 rtl:space-x-reverse flex-1 justify-start">
                      <!-- Logo -->
                        <div class="flex-shrink-0">
                            <img src="{{ Vite::asset('resources/assets/images/logo.png') }}" alt="Logo" class="h-8 w-auto pr-3">
                        </div>

                        <!-- Divider -->
                        <div class="h-6 border-l border-gray-200 dark:border-gray-700 mx-3"></div>

                        <!-- Project Name -->
                        <div>
                            <span class="text-xl font-bold text-gray-800 dark:text-white pl-3">User Management</span>
                        </div>
                </div>



                <!-- Desktop Navigation -->
                <div class="hidden md:flex items-center justify-center gap-2 rtl:space-x-reverse">
                    <a href="/" class="nav-link py-1 font-bold w-max relative after:content-[''] after:absolute after:left-0 after:-bottom-1 after:w-0 after:h-[2px] after:bg-blue-600 after:transition-all after:duration-300 hover:after:w-full  {{ request()->routeIs('home') ? 'active' : '' }}">Home</a>
                    <a href="/users" class="nav-link py-1 font-bold w-max relative after:content-[''] after:absolute after:left-0 after:-bottom-1 after:w-0 after:h-[2px] after:bg-blue-600 after:transition-all after:duration-300 hover:after:w-full {{ request()->routeIs('users.*') ? 'active' : '' }}">Users</a>

                </div>

                <!-- Desktop Right Controls -->
                <div class="hidden md:flex items-center space-x-4 rtl:space-x-reverse justify-end flex-1">
                    <!-- Language Toggle -->
                    <button id="languageToggle" class="text-gray-700 dark:text-gray-300 hover:text-blue-600 dark:hover:text-blue-400 p-2 rounded-full transition-colors duration-200">
                        <span class="lang-ar">EN</span>
                        <span class="lang-en hidden">AR</span>
                    </button>

                    <!-- Theme Toggle -->
                    <button id="themeToggle" class="theme-toggle text-gray-700 dark:text-gray-300 hover:text-blue-600 dark:hover:text-blue-400 transition-colors duration-200" title="Toggles light & dark" aria-label="auto" aria-live="polite">
                        <span class="icon theme-toggle__sun">
                            <svg class="icon__svg" aria-labelledby="sun-title" role="img">
                                <title id="sun-title">Switch to dark mode</title>
                                <use href="#sun"></use>
                            </svg>
                        </span>
                        <span class="icon theme-toggle__moon">
                            <svg class="icon__svg" aria-labelledby="moon-title" role="img">
                                <title id="moon-title">Switch to light mode</title>
                                <use href="#moon"></use>
                            </svg>
                        </span>
                    </button>
                </div>
            </div>
        </div>

        <!-- Mobile Menu -->
        <div id="mobileMenu" class="md:hidden hidden absolute top-16 left-0 w-full bg-white dark:bg-gray-800 shadow-lg z-10">
            <div class="flex flex-col px-4 py-3 space-y-2">
                <!-- Links -->
                <a href="/" class="block px-3 py-2 rounded-md text-gray-800 dark:text-gray-100 hover:bg-gray-100 dark:hover:bg-gray-700 active">Home</a>
                <a href="/users" class="block px-3 py-2 rounded-md text-gray-800 dark:text-gray-100 hover:bg-gray-100 dark:hover:bg-gray-700">Users</a>

                <!-- Language & Theme -->
                <div class="flex items-center gap-2 pt-2 border-t border-gray-200 dark:border-gray-700 mt-2">
                    <button id="mobileLanguageToggle" class="flex-1 text-gray-700 dark:text-gray-300 hover:text-blue-600 dark:hover:text-blue-400 p-2 rounded-md">
                        <span class="lang-ar">EN</span>
                        <span class="lang-en hidden">AR</span>
                    </button>
                    <button id="mobileThemeToggle" class="theme-toggle flex-1 text-gray-700 dark:text-gray-300 hover:text-blue-600 dark:hover:text-blue-400 p-2 rounded-md" title="Toggles light & dark" aria-label="auto" aria-live="polite">
                        <span class="icon theme-toggle__sun">
                            <svg class="icon__svg" aria-labelledby="sun-title" role="img">
                                <title id="sun-title">Switch to dark mode</title>
                                <use href="#sun"></use>
                            </svg>
                        </span>
                        <span class="icon theme-toggle__moon">
                            <svg class="icon__svg" aria-labelledby="moon-title" role="img">
                                <title id="moon-title">Switch to light mode</title>
                                <use href="#moon"></use>
                            </svg>
                        </span>
                    </button>
                </div>
            </div>
        </div>
    </nav>

    <!-- SVG Icons -->
    <svg xmlns="http://www.w3.org/2000/svg" style="display: none;">
        <symbol id="sun" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
            <circle cx="12" cy="12" r="5"></circle>
            <line x1="12" y1="1" x2="12" y2="3"></line>
            <line x1="12" y1="21" x2="12" y2="23"></line>
            <line x1="4.22" y1="4.22" x2="5.64" y2="5.64"></line>
            <line x1="18.36" y1="18.36" x2="19.78" y2="19.78"></line>
            <line x1="1" y1="12" x2="3" y2="12"></line>
            <line x1="21" y1="12" x2="23" y2="12"></line>
            <line x1="4.22" y1="19.78" x2="5.64" y2="18.36"></line>
            <line x1="18.36" y1="5.64" x2="19.78" y2="4.22"></line>
        </symbol>
        <symbol id="moon" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
            <path d="M21 12.79A9 9 0 1 1 11.21 3 7 7 0 0 0 21 12.79z"></path>
        </symbol>
    </svg>

    <script>
        // Theme Toggle Functionality
        function setTheme(theme) {
            document.documentElement.setAttribute('data-theme', theme);
            localStorage.setItem('theme', theme);
        }

        function toggleTheme() {
            const currentTheme = document.documentElement.getAttribute('data-theme');
            const newTheme = currentTheme === 'light' ? 'dark' : 'light';
            setTheme(newTheme);
        }

        // Initialize theme
        const savedTheme = localStorage.getItem('theme') || 'auto';
        setTheme(savedTheme);

        // Mobile Menu Functionality
        const mobileMenuButton = document.getElementById('mobileMenuButton');
        const mobileMenu = document.getElementById('mobileMenu');

        mobileMenuButton.addEventListener('click', () => {
            mobileMenu.classList.toggle('hidden');
        });

        // Language Toggle Functionality
        function toggleLanguage() {
            const langAr = document.querySelectorAll('.lang-ar');
            const langEn = document.querySelectorAll('.lang-en');
            
            langAr.forEach(el => el.classList.toggle('hidden'));
            langEn.forEach(el => el.classList.toggle('hidden'));
            
            // Toggle RTL/LTR
            document.documentElement.dir = document.documentElement.dir === 'rtl' ? 'ltr' : 'rtl';
        }

        // Event Listeners
        document.getElementById('themeToggle').addEventListener('click', toggleTheme);
        document.getElementById('mobileThemeToggle').addEventListener('click', toggleTheme);
        document.getElementById('languageToggle').addEventListener('click', toggleLanguage);
        document.getElementById('mobileLanguageToggle').addEventListener('click', toggleLanguage);

        // Close mobile menu when clicking outside
        document.addEventListener('click', (e) => {
            if (!mobileMenu.contains(e.target) && !mobileMenuButton.contains(e.target)) {
                mobileMenu.classList.add('hidden');
            }
        });
    </script>
</body>
</html>