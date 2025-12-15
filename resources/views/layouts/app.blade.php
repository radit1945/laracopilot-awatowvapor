<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'Modern Business')</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
    <script>
        tailwind.config = {
            theme: {
                extend: {
                    colors: {
                        primary: {
                            50: '#f0f9ff',
                            100: '#e0f2fe',
                            200: '#bae6fd',
                            300: '#7dd3fc',
                            400: '#38bdf8',
                            500: '#0ea5e9',
                            600: '#0284c7',
                            700: '#0369a1',
                            800: '#075985',
                            900: '#0c4a6e',
                        },
                        secondary: {
                            50: '#f8fafc',
                            100: '#f1f5f9',
                            200: '#e2e8f0',
                            300: '#cbd5e1',
                            400: '#94a3b8',
                            500: '#64748b',
                            600: '#475569',
                            700: '#334155',
                            800: '#1e293b',
                            900: '#0f172a',
                        },
                    },
                    animation: {
                        'fade-in': 'fadeIn 0.5s ease-in-out',
                        'slide-up': 'slideUp 0.6s ease-out',
                        'bounce-gentle': 'bounceGentle 2s infinite'
                    },
                    backdropBlur: {
                        'xs': '2px'
                    }
                }
            }
        }
    </script>
    <style>
        @keyframes fadeIn {
            from { opacity: 0; }
            to { opacity: 1; }
        }
        @keyframes slideUp {
            from { transform: translateY(20px); opacity: 0; }
            to { transform: translateY(0); opacity: 1; }
        }
        @keyframes bounceGentle {
            0%, 100% { transform: translateY(0); }
            50% { transform: translateY(-10px); }
        }
    </style>
</head>
<body class="bg-gradient-to-br from-secondary-50 to-primary-50 min-h-screen flex flex-col">
    <header class="bg-white/80 backdrop-blur-md border-b border-secondary-200/50 shadow-sm sticky top-0 z-50">
        <div class="container mx-auto px-4 py-4">
            <div class="flex justify-between items-center">
                <a href="/" class="text-2xl font-bold text-primary-700 flex items-center">
                    <svg class="w-8 h-8 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8c1.657 0 3-.895 3-2s-1.343-2-3-2-3 .895-3 2 1.343 2 3 2zm0 2c-1.657 0-3 .895-3 2s1.343 2 3 2 3-.895 3-2-1.343-2-3-2zm0 6c-1.657 0-3 .895-3 2s1.343 2 3 2 3-.895 3-2-1.343-2-3-2z"></path>
                    </svg>
                    <span>Modern Business</span>
                </a>
                <nav class="hidden md:flex space-x-8">
                    <a href="/" class="text-secondary-700 hover:text-primary-600 font-medium transition-colors duration-200">Home</a>
                    <a href="#features" class="text-secondary-700 hover:text-primary-600 font-medium transition-colors duration-200">Features</a>
                    <a href="#about" class="text-secondary-700 hover:text-primary-600 font-medium transition-colors duration-200">About</a>
                    <a href="#services" class="text-secondary-700 hover:text-primary-600 font-medium transition-colors duration-200">Services</a>
                    <a href="#testimonials" class="text-secondary-700 hover:text-primary-600 font-medium transition-colors duration-200">Testimonials</a>
                    <a href="#contact" class="text-secondary-700 hover:text-primary-600 font-medium transition-colors duration-200">Contact</a>
                    <a href="/admin/login" class="text-secondary-700 hover:text-primary-600 font-medium transition-colors duration-200">Admin Panel</a>
                </nav>
                <button class="md:hidden text-secondary-700 focus:outline-none" id="mobile-menu-button">
                    <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 12h16M4 18h16"></path>
                    </svg>
                </button>
            </div>
        </div>
        <div class="md:hidden hidden" id="mobile-menu">
            <div class="px-2 pt-2 pb-3 space-y-1 sm:px-3">
                <a href="/" class="block px-3 py-2 rounded-md text-base font-medium text-secondary-700 hover:text-primary-600 hover:bg-primary-50 transition-colors duration-200">Home</a>
                <a href="#features" class="block px-3 py-2 rounded-md text-base font-medium text-secondary-700 hover:text-primary-600 hover:bg-primary-50 transition-colors duration-200">Features</a>
                <a href="#about" class="block px-3 py-2 rounded-md text-base font-medium text-secondary-700 hover:text-primary-600 hover:bg-primary-50 transition-colors duration-200">About</a>
                <a href="#services" class="block px-3 py-2 rounded-md text-base font-medium text-secondary-700 hover:text-primary-600 hover:bg-primary-50 transition-colors duration-200">Services</a>
                <a href="#testimonials" class="block px-3 py-2 rounded-md text-base font-medium text-secondary-700 hover:text-primary-600 hover:bg-primary-50 transition-colors duration-200">Testimonials</a>
                <a href="#contact" class="block px-3 py-2 rounded-md text-base font-medium text-secondary-700 hover:text-primary-600 hover:bg-primary-50 transition-colors duration-200">Contact</a>
                <a href="/admin/login" class="block px-3 py-2 rounded-md text-base font-medium text-secondary-700 hover:text-primary-600 hover:bg-primary-50 transition-colors duration-200">Admin Panel</a>
            </div>
        </div>
    </header>

    <main class="flex-grow">
        @yield('content')
    </main>

    <footer class="bg-gradient-to-r from-secondary-800 to-secondary-900 text-white">
        <div class="container mx-auto px-4 py-12">
            <div class="grid grid-cols-1 md:grid-cols-4 gap-8">
                <div class="space-y-4">
                    <h3 class="text-xl font-bold text-primary-400">Company Info</h3>
                    <p class="text-secondary-300">We are a modern business solution provider dedicated to helping companies grow and succeed in the digital age.</p>
                    <div class="flex space-x-4">
                        <a href="#" class="text-white hover:text-primary-400 transition-colors duration-200">
                            <svg class="w-6 h-6" fill="currentColor" viewBox="0 0 24 24" aria-hidden="true">
                                <path fill-rule="evenodd" d="M22 12c0-5.523-4.477-10-10-10S2 6.477 2 12c0 4.991 3.657 9.128 8.438 9.878v-6.987h-2.54V12h2.54V9.797c0-2.506 1.492-3.89 3.777-3.89 1.094 0 2.238.195 2.238.195v2.46h-1.26c-1.243 0-1.63.771-1.63 1.562V12h2.773l-.443 2.89h-2.33v6.988C18.343 21.128 22 16.991 22 12z" clip-rule="evenodd" />
                            </svg>
                        </a>
                        <a href="#" class="text-white hover:text-primary-400 transition-colors duration-200">
                            <svg class="w-6 h-6" fill="currentColor" viewBox="0 0 24 24" aria-hidden="true">
                                <path fill-rule="evenodd" d="M22.673 0h-21.346c-.734 0-1.327.593-1.327 1.327v21.346c0 .734.593 1.327 1.327 1.327h11.495v-9.294h-3.128v-3.622h3.128v-2.671c0-3.1 1.893-4.789 4.659-4.789 1.325 0 2.463.099 2.795.143v3.24l-1.918.001c-1.504 0-1.795.715-1.795 1.763v2.313h3.587l-.467 3.622h-3.12v9.293h6.116c.73 0 1.323-.593 1.323-1.327v-21.346c0-.734-.593-1.327-1.327-1.327z" clip-rule="evenodd" />
                            </svg>
                        </a>
                        <a href="#" class="text-white hover:text-primary-400 transition-colors duration-200">
                            <svg class="w-6 h-6" fill="currentColor" viewBox="0 0 24 24" aria-hidden="true">
                                <path d="M8.29 20.251c7.547 0 11.675-6.253 11.675-11.675 0-.178 0-.355-.012-.53A8.348 8.348 0 0022 5.92a8.19 8.19 0 01-2.357.646 4.118 4.118 0 001.804-2.27 8.224 8.224 0 01-2.605.996 4.107 4.107 0 00-6.993 3.743 11.65 11.65 0 01-8.457-4.287 4.106 4.106 0 001.27 5.477A4.072 4.072 0 012.8 9.713v.052a4.105 4.105 0 003.292 4.022 4.095 4.095 0 01-1.853.07 4.108 4.108 0 003.834 2.85A8.233 8.233 0 012 18.407a11.616 11.616 0 006.29 1.84" />
                            </svg>
                        </a>
                    </div>
                </div>
                <div class="space-y-4">
                    <h3 class="text-xl font-bold text-primary-400">Quick Links</h3>
                    <ul class="space-y-2">
                        <li><a href="/" class="text-secondary-300 hover:text-primary-400 transition-colors duration-200">Home</a></li>
                        <li><a href="#features" class="text-secondary-300 hover:text-primary-400 transition-colors duration-200">Features</a></li>
                        <li><a href="#about" class="text-secondary-300 hover:text-primary-400 transition-colors duration-200">About Us</a></li>
                        <li><a href="#services" class="text-secondary-300 hover:text-primary-400 transition-colors duration-200">Services</a></li>
                        <li><a href="#contact" class="text-secondary-300 hover:text-primary-400 transition-colors duration-200">Contact</a></li>
                    </ul>
                </div>
                <div class="space-y-4">
                    <h3 class="text-xl font-bold text-primary-400">Services</h3>
                    <ul class="space-y-2">
                        <li><a href="#" class="text-secondary-300 hover:text-primary-400 transition-colors duration-200">Consulting</a></li>
                        <li><a href="#" class="text-secondary-300 hover:text-primary-400 transition-colors duration-200">Development</a></li>
                        <li><a href="#" class="text-secondary-300 hover:text-primary-400 transition-colors duration-200">Marketing</a></li>
                        <li><a href="#" class="text-secondary-300 hover:text-primary-400 transition-colors duration-200">Design</a></li>
                        <li><a href="#" class="text-secondary-300 hover:text-primary-400 transition-colors duration-200">Support</a></li>
                    </ul>
                </div>
                <div class="space-y-4">
                    <h3 class="text-xl font-bold text-primary-400">Contact Us</h3>
                    <ul class="space-y-2">
                        <li class="flex items-center">
                            <svg class="w-5 h-5 mr-2 text-primary-400" fill="none" stroke="currentColor" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.244-4.243a8 8 0 1111.314 0z"></path>
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 11a3 3 0 11-6 0 3 3 0 016 0z"></path>
                            </svg>
                            <span class="text-secondary-300">123 Business Street, City, Country</span>
                        </li>
                        <li class="flex items-center">
                            <svg class="w-5 h-5 mr-2 text-primary-400" fill="none" stroke="currentColor" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 5a2 2 0 012-2h3.28a1 1 0 01.948.684l1.498 4.493a1 1 0 01-.502 1.21l-2.257 1.13a11.042 11.042 0 005.516 5.516l1.13-2.257a1 1 0 011.21-.502l4.493 1.498a1 1 0 01.684.949V19a2 2 0 01-2 2h-1C9.716 21 3 14.284 3 6V5z"></path>
                            </svg>
                            <span class="text-secondary-300">+1 (123) 456-7890</span>
                        </li>
                        <li class="flex items-center">
                            <svg class="w-5 h-5 mr-2 text-primary-400" fill="none" stroke="currentColor" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 8l7.89 5.26a2 2 0 002.22 0L21 8M5 19h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z"></path>
                            </svg>
                            <span class="text-secondary-300">info@modernbusiness.com</span>
                        </li>
                    </ul>
                </div>
            </div>
            <div class="mt-12 pt-8 border-t border-secondary-700/50 flex flex-col md:flex-row justify-between items-center">
                <p class="text-secondary-300 text-sm">&copy; {{ date('Y') }} Modern Business. All rights reserved.</p>
                <p class="text-secondary-300 text-sm mt-4 md:mt-0">Made with ❤️ by LaraCopilot</p>
            </div>
        </div>
    </footer>

    <script>
        $(document).ready(function() {
            // Mobile menu toggle
            $('#mobile-menu-button').click(function() {
                $('#mobile-menu').toggleClass('hidden');
            });

            // Smooth scrolling for anchor links
            $('a[href*="#"]:not([href="#"])').click(function() {
                if (location.pathname.replace(/^\//,'') == this.pathname.replace(/^\//,'') && location.hostname == this.hostname) {
                    var target = $(this.hash);
                    target = target.length ? target : $('[name=' + this.hash.slice(1) +']');
                    if (target.length) {
                        $('html, body').animate({
                            scrollTop: target.offset().top - 80
                        }, 1000);
                        return false;
                    }
                }
            });

            // Add animation classes to elements when they come into view
            function checkVisibility() {
                $('.animate-fade-in, .animate-slide-up, .animate-bounce-gentle').each(function() {
                    var elementTop = $(this).offset().top;
                    var viewportBottom = $(window).scrollTop() + $(window).height();

                    if (elementTop < viewportBottom - 50) {
                        $(this).addClass('animate');
                    }
                });
            }

            // Run on page load and scroll
            checkVisibility();
            $(window).scroll(checkVisibility);

            // Initialize animations
            $('.animate-fade-in').addClass('opacity-0');
            $('.animate-slide-up').addClass('opacity-0');
            $('.animate-bounce-gentle').addClass('animate-bounce-gentle');
        });
    </script>
</body>
</html>