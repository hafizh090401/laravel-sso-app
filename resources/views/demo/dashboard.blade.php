@extends('layouts.app')

@section('title', 'Dashboard - SSO Demo')

@section('content')
<div class="max-w-6xl mx-auto">
    <!-- Welcome Header -->
    <div class="mb-8">
        <h1 class="text-3xl font-bold text-slate-800">Welcome back, <span id="welcome-name" class="gradient-text">User</span></h1>
        <p class="text-slate-500 mt-1">Here's your account overview</p>
    </div>

    <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
        <!-- Profile Card -->
        <div class="lg:col-span-2 bg-white rounded-2xl shadow-xl shadow-slate-200/50 overflow-hidden">
            <!-- Profile Header with Cover -->
            <div class="h-32 gradient-bg relative">
                <div class="absolute -bottom-12 left-6">
                    <div id="avatar-container" class="w-24 h-24 rounded-2xl bg-white p-1 shadow-lg">
                        <div class="w-full h-full rounded-xl gradient-bg flex items-center justify-center text-white text-3xl font-bold" id="avatar-placeholder">?</div>
                    </div>
                </div>
            </div>

            <!-- Profile Info -->
            <div class="pt-16 pb-6 px-6">
                <div class="flex items-start justify-between mb-6">
                    <div>
                        <h2 class="text-2xl font-bold text-slate-800" id="user-name">Loading...</h2>
                        <p class="text-slate-500" id="user-email">loading@example.com</p>
                        <div class="flex items-center gap-2 mt-2">
                            <span id="provider-badge" class="inline-flex items-center px-2.5 py-1 rounded-lg text-xs font-medium bg-slate-100 text-slate-600">
                                <svg class="w-3 h-3 mr-1" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 8l7.89 5.26a2 2 0 002.22 0L21 8M5 19h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z"/>
                                </svg>
                                Email
                            </span>
                            <span id="admin-badge" class="hidden inline-flex items-center px-2.5 py-1 rounded-lg text-xs font-medium bg-purple-100 text-purple-700">
                                <svg class="w-3 h-3 mr-1" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m5.618-4.016A11.955 11.955 0 0112 2.944a11.955 11.955 0 01-8.618 3.04A12.02 12.02 0 003 9c0 5.591 3.824 10.29 9 11.622 5.176-1.332 9-6.03 9-11.622 0-1.042-.133-2.052-.382-3.016z"/>
                                </svg>
                                Admin
                            </span>
                        </div>
                    </div>
                </div>

                <!-- User Details Grid -->
                <div class="grid grid-cols-2 gap-4">
                    <div class="bg-slate-50 rounded-xl p-4">
                        <p class="text-xs font-medium text-slate-400 uppercase tracking-wider mb-1">Username</p>
                        <p class="text-slate-800 font-medium" id="user-username">@loading</p>
                    </div>
                    <div class="bg-slate-50 rounded-xl p-4">
                        <p class="text-xs font-medium text-slate-400 uppercase tracking-wider mb-1">Member Since</p>
                        <p class="text-slate-800 font-medium" id="user-created">-</p>
                    </div>
                    <div class="bg-slate-50 rounded-xl p-4">
                        <p class="text-xs font-medium text-slate-400 uppercase tracking-wider mb-1">User ID</p>
                        <p class="text-slate-800 font-medium" id="user-id">-</p>
                    </div>
                    <div class="bg-slate-50 rounded-xl p-4">
                        <p class="text-xs font-medium text-slate-400 uppercase tracking-wider mb-1">Email Verified</p>
                        <p class="text-slate-800 font-medium" id="user-verified">-</p>
                    </div>
                </div>
            </div>
        </div>

        <!-- Quick Actions Card -->
        <div class="space-y-6">
            <!-- Session Card -->
            <div class="bg-white rounded-2xl shadow-xl shadow-slate-200/50 p-6">
                <h3 class="text-lg font-semibold text-slate-800 mb-4">Session</h3>
                <div class="space-y-3">
                    <button onclick="refreshToken()" id="refresh-btn"
                        class="w-full flex items-center justify-center px-4 py-3 bg-emerald-50 text-emerald-700 rounded-xl font-medium hover:bg-emerald-100 transition-colors">
                        <svg class="w-5 h-5 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 4v5h.582m15.356 2A8.001 8.001 0 004.582 9m0 0H9m11 11v-5h-.581m0 0a8.003 8.003 0 01-15.357-2m15.357 2H15"/>
                        </svg>
                        Refresh Token
                    </button>
                    <button onclick="copyToken()"
                        class="w-full flex items-center justify-center px-4 py-3 bg-slate-50 text-slate-700 rounded-xl font-medium hover:bg-slate-100 transition-colors">
                        <svg class="w-5 h-5 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 5H6a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2v-1M8 5a2 2 0 002 2h2a2 2 0 002-2M8 5a2 2 0 012-2h2a2 2 0 012 2m0 0h2a2 2 0 012 2v3m2 4H10m0 0l3-3m-3 3l3 3"/>
                        </svg>
                        Copy Token
                    </button>
                    <button onclick="logout()"
                        class="w-full flex items-center justify-center px-4 py-3 bg-red-50 text-red-600 rounded-xl font-medium hover:bg-red-100 transition-colors">
                        <svg class="w-5 h-5 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 16l4-4m0 0l-4-4m4 4H7m6 4v1a3 3 0 01-3 3H6a3 3 0 01-3-3V7a3 3 0 013-3h4a3 3 0 013 3v1"/>
                        </svg>
                        Sign Out
                    </button>
                </div>
            </div>

            <!-- Token Info Card -->
            <div class="bg-white rounded-2xl shadow-xl shadow-slate-200/50 p-6">
                <h3 class="text-lg font-semibold text-slate-800 mb-4">Access Token</h3>
                <div class="bg-slate-50 rounded-xl p-3">
                    <code class="text-xs text-slate-600 break-all" id="token-display">Loading...</code>
                </div>
            </div>

            <!-- Admin Panel Card (only for admins) -->
            <div id="admin-card" class="hidden bg-white rounded-2xl shadow-xl shadow-slate-200/50 p-6">
                <h3 class="text-lg font-semibold text-slate-800 mb-4">Admin Panel</h3>
                <a href="/demo/admin/users"
                    class="w-full flex items-center justify-center px-4 py-3 bg-purple-50 text-purple-700 rounded-xl font-medium hover:bg-purple-100 transition-colors">
                    <svg class="w-5 h-5 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4.354a4 4 0 110 5.292M15 21H3v-1a6 6 0 0112 0v1zm0 0h6v-1a6 6 0 00-9-5.197M13 7a4 4 0 11-8 0 4 4 0 018 0z"/>
                    </svg>
                    Manage Users
                </a>
            </div>
        </div>
    </div>

    <!-- Update Profile Section -->
    <div class="mt-6 bg-white rounded-2xl shadow-xl shadow-slate-200/50 p-6">
        <h3 class="text-lg font-semibold text-slate-800 mb-6">Update Profile</h3>

        <div id="update-error" class="hidden bg-red-50 border border-red-200 text-red-600 px-4 py-3 rounded-xl mb-6 text-sm"></div>
        <div id="update-success" class="hidden bg-emerald-50 border border-emerald-200 text-emerald-600 px-4 py-3 rounded-xl mb-6 text-sm"></div>

        <form id="update-form" class="grid grid-cols-1 md:grid-cols-3 gap-4">
            <div>
                <label for="update-name" class="block text-sm font-medium text-slate-700 mb-2">Full Name</label>
                <input type="text" id="update-name" name="name"
                    class="w-full px-4 py-3 border border-slate-200 rounded-xl focus:outline-none input-focus transition-all text-slate-800">
            </div>

            <div>
                <label for="update-username" class="block text-sm font-medium text-slate-700 mb-2">Username</label>
                <input type="text" id="update-username" name="username" pattern="[a-zA-Z0-9_-]+"
                    class="w-full px-4 py-3 border border-slate-200 rounded-xl focus:outline-none input-focus transition-all text-slate-800">
            </div>

            <div>
                <label for="update-avatar" class="block text-sm font-medium text-slate-700 mb-2">Avatar URL</label>
                <input type="url" id="update-avatar" name="avatar"
                    class="w-full px-4 py-3 border border-slate-200 rounded-xl focus:outline-none input-focus transition-all text-slate-800"
                    placeholder="https://example.com/avatar.jpg">
            </div>

            <div class="md:col-span-3">
                <button type="submit" id="update-btn"
                    class="btn-primary text-white px-6 py-3 rounded-xl font-medium focus:outline-none focus:ring-2 focus:ring-primary-500 focus:ring-offset-2">
                    Save Changes
                </button>
            </div>
        </form>
    </div>
</div>
@endsection

@section('scripts')
<script>
    // Check for token from OAuth redirect
    const urlParams = new URLSearchParams(window.location.search);
    const oauthToken = urlParams.get('token');
    if (oauthToken) {
        TokenManager.set(oauthToken);
        window.history.replaceState({}, document.title, '/demo/dashboard');
        showToast('Login successful!');
    }

    // Check authentication
    if (!TokenManager.get()) {
        window.location.href = '/demo/login';
    }

    // Load user profile
    async function loadProfile() {
        try {
            const data = await apiRequest('/users/profile');
            const user = data.user || data;

            // Update stored user
            TokenManager.setUser(user);
            updateNavigation();

            // Update welcome message
            document.getElementById('welcome-name').textContent = user.name.split(' ')[0];

            // Update profile display
            document.getElementById('user-name').textContent = user.name;
            document.getElementById('user-email').textContent = user.email;
            document.getElementById('user-username').textContent = '@' + user.username;
            document.getElementById('user-id').textContent = '#' + user.id;
            document.getElementById('user-created').textContent = new Date(user.created_at).toLocaleDateString('en-US', {
                year: 'numeric',
                month: 'short',
                day: 'numeric'
            });
            document.getElementById('user-verified').textContent = user.email_verified_at ? 'Yes' : 'No';

            // Provider badge
            const providerBadge = document.getElementById('provider-badge');
            if (user.provider === 'google') {
                providerBadge.innerHTML = `
                    <svg class="w-3 h-3 mr-1" viewBox="0 0 24 24">
                        <path fill="currentColor" d="M22.56 12.25c0-.78-.07-1.53-.2-2.25H12v4.26h5.92c-.26 1.37-1.04 2.53-2.21 3.31v2.77h3.57c2.08-1.92 3.28-4.74 3.28-8.09z"/>
                    </svg>
                    Google Account
                `;
                providerBadge.className = 'inline-flex items-center px-2.5 py-1 rounded-lg text-xs font-medium bg-red-50 text-red-700';
            } else if (user.provider === 'facebook') {
                providerBadge.innerHTML = `
                    <svg class="w-3 h-3 mr-1" fill="currentColor" viewBox="0 0 24 24">
                        <path d="M24 12.073c0-6.627-5.373-12-12-12s-12 5.373-12 12c0 5.99 4.388 10.954 10.125 11.854v-8.385H7.078v-3.47h3.047V9.43c0-3.007 1.792-4.669 4.533-4.669 1.312 0 2.686.235 2.686.235v2.953H15.83c-1.491 0-1.956.925-1.956 1.874v2.25h3.328l-.532 3.47h-2.796v8.385C19.612 23.027 24 18.062 24 12.073z"/>
                    </svg>
                    Facebook Account
                `;
                providerBadge.className = 'inline-flex items-center px-2.5 py-1 rounded-lg text-xs font-medium bg-blue-50 text-blue-700';
            }

            // Avatar
            const avatarContainer = document.getElementById('avatar-container');
            if (user.avatar) {
                avatarContainer.innerHTML = `<img src="${user.avatar}" alt="${user.name}" class="w-full h-full rounded-xl object-cover" referrerpolicy="no-referrer">`;
            } else {
                document.getElementById('avatar-placeholder').textContent = user.name.charAt(0).toUpperCase();
            }

            // Admin badge and admin card
            if (user.is_admin) {
                document.getElementById('admin-badge').classList.remove('hidden');
                document.getElementById('admin-card').classList.remove('hidden');
            }

            // Fill update form
            document.getElementById('update-name').value = user.name;
            document.getElementById('update-username').value = user.username;
            document.getElementById('update-avatar').value = user.avatar || '';

            // Token display
            const token = TokenManager.get();
            document.getElementById('token-display').textContent = token.substring(0, 40) + '...';

        } catch (error) {
            if (error.status === 401) {
                TokenManager.remove();
                TokenManager.removeUser();
                window.location.href = '/demo/login';
            } else {
                showToast('Failed to load profile', 'error');
            }
        }
    }

    // Update profile
    document.getElementById('update-form').addEventListener('submit', async (e) => {
        e.preventDefault();
        const btn = document.getElementById('update-btn');
        const errorDiv = document.getElementById('update-error');
        const successDiv = document.getElementById('update-success');

        btn.disabled = true;
        btn.innerHTML = '<svg class="animate-spin -ml-1 mr-2 h-4 w-4 text-white inline" fill="none" viewBox="0 0 24 24"><circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"></circle><path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4zm2 5.291A7.962 7.962 0 014 12H0c0 3.042 1.135 5.824 3 7.938l3-2.647z"></path></svg> Saving...';
        errorDiv.classList.add('hidden');
        successDiv.classList.add('hidden');

        try {
            const body = {
                name: document.getElementById('update-name').value,
                username: document.getElementById('update-username').value
            };

            const avatar = document.getElementById('update-avatar').value;
            if (avatar) {
                body.avatar = avatar;
            }

            const data = await apiRequest('/users/profile', {
                method: 'PUT',
                body: JSON.stringify(body)
            });

            TokenManager.setUser(data.user || data);
            successDiv.textContent = 'Profile updated successfully!';
            successDiv.classList.remove('hidden');
            loadProfile();
            updateNavigation();
            showToast('Profile updated!');

        } catch (error) {
            if (error.errors) {
                errorDiv.innerHTML = Object.values(error.errors).flat().join('<br>');
            } else {
                errorDiv.textContent = error.error || error.message || 'Update failed';
            }
            errorDiv.classList.remove('hidden');
        }

        btn.disabled = false;
        btn.textContent = 'Save Changes';
    });

    // Refresh token
    async function refreshToken() {
        const btn = document.getElementById('refresh-btn');
        btn.disabled = true;
        btn.innerHTML = '<svg class="animate-spin h-5 w-5 text-emerald-700" fill="none" viewBox="0 0 24 24"><circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"></circle><path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4zm2 5.291A7.962 7.962 0 014 12H0c0 3.042 1.135 5.824 3 7.938l3-2.647z"></path></svg>';

        try {
            const data = await apiRequest('/auth/token/refresh', { method: 'POST' });
            TokenManager.set(data.access_token);
            TokenManager.setUser(data.user);
            document.getElementById('token-display').textContent = data.access_token.substring(0, 40) + '...';
            showToast('Token refreshed!');
        } catch (error) {
            showToast('Failed to refresh token', 'error');
            if (error.status === 401) {
                TokenManager.remove();
                TokenManager.removeUser();
                window.location.href = '/demo/login';
            }
        }

        btn.disabled = false;
        btn.innerHTML = '<svg class="w-5 h-5 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 4v5h.582m15.356 2A8.001 8.001 0 004.582 9m0 0H9m11 11v-5h-.581m0 0a8.003 8.003 0 01-15.357-2m15.357 2H15"/></svg> Refresh Token';
    }

    // Copy token
    function copyToken() {
        navigator.clipboard.writeText(TokenManager.get());
        showToast('Token copied!');
    }

    // Load profile on page load
    document.addEventListener('DOMContentLoaded', loadProfile);
</script>
@endsection
