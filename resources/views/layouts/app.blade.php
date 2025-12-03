<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'Laravel SSO Demo')</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    <script>
        tailwind.config = {
            theme: {
                extend: {
                    fontFamily: {
                        sans: ['Inter', 'sans-serif'],
                    },
                    colors: {
                        primary: {
                            50: '#eef2ff',
                            100: '#e0e7ff',
                            200: '#c7d2fe',
                            300: '#a5b4fc',
                            400: '#818cf8',
                            500: '#6366f1',
                            600: '#4f46e5',
                            700: '#4338ca',
                            800: '#3730a3',
                            900: '#312e81',
                        }
                    }
                }
            }
        }
    </script>
    <style>
        body {
            font-family: 'Inter', sans-serif;
        }
        .glass {
            background: rgba(255, 255, 255, 0.8);
            backdrop-filter: blur(10px);
            -webkit-backdrop-filter: blur(10px);
        }
        .gradient-bg {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
        }
        .gradient-text {
            background: linear-gradient(135deg, #6366f1 0%, #8b5cf6 100%);
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
            background-clip: text;
        }
        .card-hover {
            transition: all 0.3s ease;
        }
        .card-hover:hover {
            transform: translateY(-2px);
            box-shadow: 0 20px 25px -5px rgb(0 0 0 / 0.1), 0 8px 10px -6px rgb(0 0 0 / 0.1);
        }
        .btn-primary {
            background: linear-gradient(135deg, #6366f1 0%, #8b5cf6 100%);
            transition: all 0.3s ease;
        }
        .btn-primary:hover {
            transform: translateY(-1px);
            box-shadow: 0 10px 20px -5px rgba(99, 102, 241, 0.4);
        }
        .input-focus:focus {
            border-color: #6366f1;
            box-shadow: 0 0 0 3px rgba(99, 102, 241, 0.1);
        }
    </style>
</head>
<body class="bg-gradient-to-br from-slate-50 to-slate-100 min-h-screen font-sans">
    <!-- Navigation -->
    <nav class="glass border-b border-white/20 sticky top-0 z-50">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="flex justify-between h-16">
                <div class="flex items-center">
                    <a href="/demo/login" class="flex items-center space-x-2">
                        <div class="w-8 h-8 rounded-lg gradient-bg flex items-center justify-center">
                            <svg class="w-5 h-5 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 15v2m-6 4h12a2 2 0 002-2v-6a2 2 0 00-2-2H6a2 2 0 00-2 2v6a2 2 0 002 2zm10-10V7a4 4 0 00-8 0v4h8z"/>
                            </svg>
                        </div>
                        <span class="text-xl font-bold gradient-text">SSO Demo</span>
                    </a>
                </div>
                <div class="flex items-center space-x-4" id="nav-links">
                    <!-- Dynamic navigation -->
                </div>
            </div>
        </div>
    </nav>

    <main class="max-w-7xl mx-auto py-8 px-4 sm:px-6 lg:px-8">
        @yield('content')
    </main>

    <!-- Toast Container -->
    <div id="toast-container" class="fixed top-4 right-4 z-50 space-y-2"></div>

    <script>
        const API_BASE = 'http://localhost:8000/api/v1';

        // Token management
        const TokenManager = {
            get: () => localStorage.getItem('access_token'),
            set: (token) => localStorage.setItem('access_token', token),
            remove: () => localStorage.removeItem('access_token'),
            getUser: () => JSON.parse(localStorage.getItem('user') || 'null'),
            setUser: (user) => localStorage.setItem('user', JSON.stringify(user)),
            removeUser: () => localStorage.removeItem('user')
        };

        // API helper
        async function apiRequest(endpoint, options = {}) {
            const token = TokenManager.get();
            const headers = {
                'Content-Type': 'application/json',
                'Accept': 'application/json',
                ...options.headers
            };

            if (token) {
                headers['Authorization'] = `Bearer ${token}`;
            }

            const response = await fetch(`${API_BASE}${endpoint}`, {
                ...options,
                headers
            });

            const data = await response.json();

            if (!response.ok) {
                throw { status: response.status, ...data };
            }

            return data;
        }

        // Update navigation based on auth state
        function updateNavigation() {
            const navLinks = document.getElementById('nav-links');
            const user = TokenManager.getUser();

            if (user) {
                navLinks.innerHTML = `
                    <a href="/demo/dashboard" class="text-slate-600 hover:text-primary-600 px-3 py-2 text-sm font-medium transition-colors">Dashboard</a>
                    ${user.is_admin ? '<a href="/demo/admin/users" class="text-slate-600 hover:text-primary-600 px-3 py-2 text-sm font-medium transition-colors">Admin</a>' : ''}
                    <div class="h-6 w-px bg-slate-200"></div>
                    <div class="flex items-center space-x-3">
                        ${user.avatar
                            ? `<img src="${user.avatar}" alt="${user.name}" class="w-8 h-8 rounded-full object-cover ring-2 ring-primary-100" referrerpolicy="no-referrer">`
                            : `<div class="w-8 h-8 rounded-full gradient-bg flex items-center justify-center text-white text-sm font-medium">${user.name.charAt(0).toUpperCase()}</div>`
                        }
                        <span class="text-sm font-medium text-slate-700 hidden sm:block">${user.name.split(' ')[0]}</span>
                    </div>
                    <button onclick="logout()" class="ml-2 px-4 py-2 text-sm font-medium text-red-600 hover:text-red-700 hover:bg-red-50 rounded-lg transition-colors">
                        Logout
                    </button>
                `;
            } else {
                navLinks.innerHTML = `
                    <a href="/demo/login" class="text-slate-600 hover:text-primary-600 px-3 py-2 text-sm font-medium transition-colors">Login</a>
                    <a href="/demo/register" class="btn-primary text-white px-4 py-2 rounded-lg text-sm font-medium">
                        Get Started
                    </a>
                `;
            }
        }

        // Logout function
        async function logout() {
            try {
                await apiRequest('/auth/logout', { method: 'POST' });
            } catch (e) {
                console.log('Logout error:', e);
            }
            TokenManager.remove();
            TokenManager.removeUser();
            window.location.href = '/demo/login';
        }

        // Show toast notification
        function showToast(message, type = 'success') {
            const container = document.getElementById('toast-container');
            const toast = document.createElement('div');
            const bgColor = type === 'success' ? 'bg-emerald-500' : 'bg-red-500';
            const icon = type === 'success'
                ? '<svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"/></svg>'
                : '<svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/></svg>';

            toast.className = `${bgColor} text-white px-4 py-3 rounded-xl shadow-lg flex items-center space-x-3 transform translate-x-full transition-transform duration-300`;
            toast.innerHTML = `${icon}<span class="text-sm font-medium">${message}</span>`;
            container.appendChild(toast);

            // Animate in
            setTimeout(() => toast.classList.remove('translate-x-full'), 10);

            // Animate out and remove
            setTimeout(() => {
                toast.classList.add('translate-x-full');
                setTimeout(() => toast.remove(), 300);
            }, 3000);
        }

        // Initialize navigation on page load
        document.addEventListener('DOMContentLoaded', updateNavigation);
    </script>
    @yield('scripts')
</body>
</html>
